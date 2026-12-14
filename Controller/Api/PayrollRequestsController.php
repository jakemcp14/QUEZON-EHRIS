<?php

class PayrollRequestsController extends AppController
{

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses  = array(

    'PayrollRequest',

    'PayrollRecord',

    'Account',

    'Loan',

    'PlantillaPosition',

    'Employee',

    'PlantillaOffice',

  );

  public function index()
  {

    // default page 1

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search=' . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PayrollRequest.date = '$date'";

      $conditionsPrint .= '&date=' . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PayrollRequest.date >= '$start' AND PayrollRecord.date <= '$end'";

      $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    $this->paginate = array('PayrollRequest' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('PayrollRequest');

    // transform data

    $payrollRequests = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $payrollRequest = $data['PayrollRequest'];

        $payrollRequests[] = array(

          'id'            => $payrollRequest['id'],

          'code'          => $payrollRequest['code'],

          'payroll_type'  => $data['PayrollRecord']['pay_type'],

          'payroll_code'  => $data['PayrollRecord']['payroll_code'],

          'amount'        => $payrollRequest['amount'],

          'period'        => fdate($data['PayrollRecord']['startDate'], 'F d-') . '' . fdate($data['PayrollRecord']['endDate'], 'd, Y'),

          'date'          => fdate($payrollRequest['date'], 'm/d/Y'),

          'approved_by_id' => $payrollRequest['approved_by_id'],

          'disapproved_by_id' => $payrollRequest['disapproved_by_id'],

          'employee_name' => $data[0]['full_name']

        );
      }
    }

    $response = array(

      'ok'         => true,

      'data'       => $payrollRequests,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PayrollRequest']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null)
  {

    $data = $this->PayrollRequest->find('first', array(

      'contain' => array(

        'Employee',

        'PayrollRecord' => array(

          'PayrollRecordSub' => array(

            'PayrollRecordDeduction' => array(

              'conditions' => array(
                'PayrollRecordDeduction.visible' => true
              ),

            ),

            'Employee' => array(

              'BankAccount' => array(

                'conditions' => array(
                  'BankAccount.visible' => true
                ),

              ),

              'Allowance' => array(

                'conditions' => array(
                  'Allowance.visible' => true
                ),

                'AllowanceSub' => array(

                  'conditions' => array(
                    'AllowanceSub.visible' => true
                  ),

                ),

              ),

            ),

            'conditions' => array(

              'PayrollRecordSub.visible' => true,
              'PayrollRecordSub.selected' => true

            ),

          ),

        ),

      ),

      'conditions' => array(

        'PayrollRequest.id' => $id

      )

    ));

    $total = array(
      'tax' => 0,
      'sss' => 0,
      'pag_ibig' => 0,
      'philhealth' => 0,
      'hdmf_loan' => 0,
      'sss_loan' => 0,
      'coop_loan' => 0,
      'refund' => 0,
      'rate_per_month' => 0,
      'tardiness' => 0,
      'hours' => 0,
      'over_time' => 0,
      'gross_pay' => 0,
      'tax_basis' => 0
    );

    $bank = $this->Account->findById($data['PayrollRequest']['bank']);



    $data['PayrollRequest']['bank_name'] = @$bank['Account']['code'] . ' - ' . @$bank['Account']['name'];

    $data['PayrollRequest']['date'] = isset($data['PayrollRequest']['date']) ? fdate($data['PayrollRequest']['date'], 'm/d/Y') : null;

    $data['PayrollRequest']['check_date'] = isset($data['PayrollRequest']['check_date']) ? fdate($data['PayrollRequest']['check_date'], 'm/d/Y') : null;

    $data['PayrollRequest']['payroll_record_id_old'] = isset($data['PayrollRequest']['payroll_record_id']) ? $data['PayrollRequest']['payroll_record_id'] : null;

    $data['PayrollRecord']['period'] = fdate($data['PayrollRecord']['startDate'], 'F d, Y') . ' - ' . fdate($data['PayrollRecord']['endDate'], 'F d, Y');

    if (!is_null($data['PayrollRequest']['approved_by_id']) && is_null($data['PayrollRequest']['disapproved_by_id'])) {

      $data['PayrollRequest']['approvedStatus'] = true;
    }

    if (!is_null($data['PayrollRequest']['disapproved_by_id']) && is_null($data['PayrollRequest']['approved_by_id'])) {

      $data['PayrollRequest']['disapprovedStatus']  = true;
    }

    if (!empty($data['PayrollRecord']['PayrollRecordSub'])) {

      // Remove the initialization from here since it's now above

      foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $value) {

        $getOfficeID = $this->Employee->find('first', array(
          'fields' => ('Employee.officeId'),
          'conditions' => array(
            'Employee.id' => $value['employee_id']
          )
        ));

        $getOfficeDepartment = $this->PlantillaOffice->find('first', array(
          'fields' => ('PlantillaOffice.name'),
          'conditions' => array(
            'PlantillaOffice.id' => @$getOfficeID['Employee']['officeId']
          )
        ));

        // debug($getOfficeDepartment);


        $data['PayrollRecord']['PayrollRecordSub'][$key]['officeId'] = isset($getOfficeID['Employee']['officeId']) ? $getOfficeID['Employee']['officeId'] : null;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['office_name'] = isset($getOfficeDepartment['PlantillaOffice']['name']) ? $getOfficeDepartment['PlantillaOffice']['name'] : null;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['date_appointment'] = !is_null($value['date_appointment']) ? date('m/d/Y', strtotime($value['date_appointment'])) : null;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['promotion_date'] = !is_null($value['promotion_date']) ? date('m/d/Y', strtotime($value['promotion_date'])) : null;

        $totalOt = floatval($value['totalHoursOt']) + floatval($value['totalHoursOtHoliday']);

        $data['PayrollRecord']['PayrollRecordSub'][$key]['totalOt'] = floatval($totalOt);

        $gross_pay = (floatval($value['rate_per_month']) + floatval($value['over_time'])) - floatval($value['tardiness']);

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gross_pay'] = floatval($gross_pay);

        $tax_basis = floatval($gross_pay) - (floatval($value['tax']) + floatval($value['sss']) + floatval($value['philhealth']) + floatval($value['pag_ibig']));

        $data['PayrollRecord']['PayrollRecordSub'][$key]['tax_basis'] = floatval($tax_basis);

        $hdmf_loan = 0;

        $sss_loan = 0;

        $coop_loan = 0;

        $refund = 0;

        if (!empty($value['PayrollRecordDeduction'])) {

          foreach ($value['PayrollRecordDeduction'] as $keys => $values) {

            if ($values['loan']) {

              $loanData = $this->Loan->findById($values['loan_id']);

              if (@$loanData['Loan']['loan_type_id'] == 69 || @$loanData['Loan']['loan_type_id'] == 78 || @$loanData['Loan']['loan_type_id'] == 79) {

                $hdmf_loan += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 81) {

                $sss_loan += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 80) {

                $coop_loan += $values['amount'];
              }
            }

            if (!is_null(@$values['type_id'])) {

              if ($values['type_id'] == 5) {

                $refund += $values['amount'];
              }
            }
          }
        }

        $data['PayrollRecord']['PayrollRecordSub'][$key]['hdmf_loan'] = $hdmf_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['sss_loan'] = $sss_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['coop_loan'] = $coop_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['refund'] = $refund;


        //for total

        $total['tax'] += floatval($value['tax']);

        $total['sss'] += floatval($value['sss']);

        $total['pag_ibig'] += floatval($value['pag_ibig']);

        $total['philhealth'] += floatval($value['philhealth']);

        $total['hdmf_loan'] += floatval($hdmf_loan);

        $total['sss_loan'] += floatval($sss_loan);

        $total['coop_loan'] += floatval($coop_loan);

        $total['refund'] += floatval($refund);

        $total['rate_per_month'] += floatval($value['rate_per_month']);

        $total['tardiness'] += floatval($value['tardiness']);

        $total['hours'] += floatval($totalOt);

        $total['over_time'] += floatval($value['over_time']);

        $total['gross_pay'] += floatval($gross_pay);

        $total['tax_basis'] += floatval($tax_basis);
      }
    }

    $response = array(

      'ok'   => true,

      'data'  => $data,

      'total'  => $total,

      'msg'  => null,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

    return $response;
  }

  public function add()
  {

    $pr = $this->request->data['PayrollRequest'];

    $pr['date'] = isset($pr['date']) ? date('Y-m-d', strtotime($pr['date'])) : null;

    if ($this->PayrollRequest->save($pr)) {

      //REMOVING PAYROLL UPON ADDING IN DROPDOWN

      if (isset($pr['payroll_record_id'])) {

        $this->PayrollRecord->save(array(

          'id'         => $pr['payroll_record_id'],

          'pay_gen_id' => $this->PayrollRequest->getLastInsertId()

        ));
      }

      //END REMOVING PAYROLL UPON ADDING IN DROPDOWN

      $response = array(

        'ok'  => true,

        'msg' => 'Payroll Request has been saved.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payroll Request', 'Add', $pr['code']);
    }

    $this->set(array(

      'response'    => $response,

      '_serialize'  => 'response'

    ));
  }

  public function edit($id = null)
  {

    $pr = $this->request->data['PayrollRequest'];

    $pr['date'] = isset($pr['date']) ? date('Y-m-d', strtotime($pr['date'])) : null;

    if ($this->PayrollRequest->save($pr)) {

      if (isset($pr['payroll_record_id_old'])) {

        $this->PayrollRecord->save(array(

          'id'         => $pr['payroll_record_id_old'],

          'pay_gen_id' => NULL

        ));
      }

      //REMOVING PAYROLL UPON ADDING IN DROPDOWN

      if (isset($pr['payroll_record_id'])) {

        $this->PayrollRecord->save(array(

          'id'         => $pr['payroll_record_id'],

          'pay_gen_id' => $id

        ));
      }

      //END REMOVING PAYROLL UPON ADDING IN DROPDOWN

      $response = array(

        'ok'   => true,

        'msg'  => 'Payroll Request has been updated.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payroll Request', 'Edit', $pr['code']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Payroll Request cannot be saved this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    if ($this->PayrollRequest->hide($id)) {

      $response = array(

        'ok'   => true,

        'data' => $id

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payroll Request', 'Delete');
    } else {

      $response = array(

        'ok'   => false,

        'data' => $id

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_approve($id = null)
  {

    $request = $this->request->data;

    $data['id'] = $id;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');;

    $data['disapproved_by_id'] = NULL;

    // $data['check_date'] = isset($request['check_date'])? date('Y-m-d', strtotime($request['check_date'])) : null;

    // $data['check_number'] = isset($request['check_number'])? $request['check_number'] : null;

    // $data['bank'] = isset($request['bank'])? $request['bank'] : null;

    $this->PayrollRequest->create();

    if ($this->PayrollRequest->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Request has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payroll Request', 'Approved');
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Request coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_disapprove($id = null)
  {     //approval

    $data['id'] = $id;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');;

    $data['approved_by_id'] = NULL;

    $this->PayrollRequest->create();

    if ($this->PayrollRequest->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Request has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payroll Request', 'Disapproved');
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Request coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
