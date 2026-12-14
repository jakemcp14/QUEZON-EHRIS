<?php

App::uses('AppController', 'Controller');

class DisbursementVouchersController extends AppController
{

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'Loan',

    'AccountingEntry',

    'AccountingEntrySub',

    'AccountingBook',

    'UserLog',

    'Session',

    'Department',

    'Account'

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

      $conditions['date'] = "AND AccountingEntry.date = '$date'";

      $conditionsPrint .= '&date=' . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND AccountingEntry.date >= '$start' AND AccountingEntry.date <= '$end'";

      $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    $this->paginate = array('AccountingEntry' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('AccountingEntry');

    // transform accounting entry data

    $entries = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $k => $entry) {

        $accountingEntry = $entry['AccountingEntry'];

        $explanation = ucwords(mb_strtolower(is_null($accountingEntry['name']) ? $accountingEntry['explanation'] : $accountingEntry['explanation'] . ' - ' . $accountingEntry['name']));

        $entries[] = array(

          'id'          => $accountingEntry['id'],

          'code'        => $accountingEntry['code'],

          'pay_code'    => @$entry['PayrollGeneration']['code'],

          'name'        => $accountingEntry['name'],

          'transaction' => $accountingEntry['transaction'],

          'type_of_remmitance' => $accountingEntry['type_of_remmitance'],

          'explanation' => $explanation,

          'amount'      => floatval($accountingEntry['amount']),

          'date'        => fdate($accountingEntry['date'], 'm/d/Y'),

        );
      }
    }

    $response = array(

      'ok'       => true,

      'data'     => $entries,

      'conditionsPrint' => $conditionsPrint,

      'paginator'  => $this->request->params['paging']['AccountingEntry']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null)
  {

    $data = array();

    $data = $this->AccountingEntry->find('first', array(

      'contain' => array(

        'PayrollRequest' => array(

          'conditions' => array(

            'PayrollRequest.visible' => true

          )

        ),

        'PayrollRecord' => array(

          'PayrollRecordSub' => array(

            'PayrollRecordDeduction' => array(

              'conditions' => array(

                'PayrollRecordDeduction.visible' => true

              ),

            ),

            'Employee' => array(

              'PlantillaOffice' => array(

                'conditions' => array(

                  'PlantillaOffice.visible' => true

                ),

              ),

              'BankAccount' => array(

                'conditions' => array(

                  'BankAccount.visible' => true

                ),

              ),

            ),

            'conditions' => array(

              'PayrollRecordSub.visible' => true,

              'PayrollRecordSub.selected' => true,

            ),

          ),

        ),

        'AccountingEntrySub' => array(

          'Account' => array('name', 'code', 'code2', 'code3'),

          'conditions' => array(

            'AccountingEntrySub.visible' => true

          )

        ),

      ),

      'conditions'    => array(

        'AccountingEntry.id'       => $id,

        'AccountingEntry.visible'  => true

      )

    ));

    $data['AccountingEntry']['date'] = !is_null($data['AccountingEntry']['date']) ? date('m/d/Y', strtotime($data['AccountingEntry']['date'])) : null;

    if (!empty($data['AccountingEntrySub'])) {

      foreach ($data['AccountingEntrySub'] as $key => $value) {

        $data['AccountingEntrySub'][$key]['name'] = @$value['Account']['name'];
      }
    }

    $total = array();

    $data['PayrollRecord']['tardiness'] = 0;

    if (!empty($data['PayrollRecord']['PayrollRecordSub'])) {

      $total['tax'] = 0;

      $total['gsis'] = 0;

      $total['pag_ibig'] = 0;

      $total['philhealth'] = 0;

      $total['Totalgsis_policy_loan'] = 0;

      $total['Totalgsis_gfal'] = 0;

      $total['Totalgsis_conso_loan'] = 0;

      $total['Totalgsis_cl_el'] = 0;

      $total['Totalgsis_eal'] = 0;

      $total['Totalgsis_mpl'] = 0;

      $total['Totalpagibig_mpl'] = 0;

      $total['Totalpagibig_two'] = 0;

      $total['Totalprovident_loan'] = 0;

      $total['Totalprovident_fund'] = 0;

      $total['Totalicabea_loan'] = 0;

      $total['Totaldeduction'] = 0;

      $total['Totalnet_income'] = 0;

      $total['Totalgsis_cl'] = 0;

      $total['Totalicabea_mdues'] = 0;

      $total['Totalload_disallowance'] = 0;

      $total['Totalinsular_life'] = 0;

      $total['lbp_salary_loan'] = 0;

      $total['firstweek'] = 0;

      $total['secondweek'] = 0;

      foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $value) {

        $gsis_policy_loan = 0;

        $gsis_gfal = 0;

        $gsis_conso_loan = 0;

        $gsis_cl_el = 0;

        $gsis_eal = 0;

        $gsis_mpl = 0;

        $lbp_salary_loan = 0;

        $pagibig_mpl = 0;

        $pagibig_two = 0;

        $provident_loan = 0;

        $provident_fund = 0;

        $icabea_loan = 0;

        $gsis_cl = 0;

        $icabea_mdues = 0;

        $load_disallowance = 0;

        $insular_life = 0;

        if (!empty($value['PayrollRecordDeduction'])) {

          foreach ($value['PayrollRecordDeduction'] as $keys => $values) {

            if ($values['loan']) {

              $loanData = $this->Loan->findById($values['loan_id']);

              if (@$loanData['Loan']['loan_type_id'] == 65) {

                $gsis_policy_loan += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 71) {

                $gsis_gfal += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 66) {

                $gsis_conso_loan += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 67) {

                $gsis_cl_el += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 68) {

                $gsis_eal += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 72) {

                $gsis_mpl += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 69) {

                $pagibig_mpl += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 70) {

                $provident_loan += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 76) {

                $lbp_salary_loan += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 77) {

                $gsis_cl += $values['amount'];
              } else if (@$loanData['Loan']['loan_type_id'] == 75) {

                $icabea_loan += $values['amount'];
              }
            }

            if (!is_null(@$values['type_id'])) {

              if ($values['type_id'] == 4) {

                $insular_life += $values['amount'];
              }
            }

            if (!is_null(@$values['type_id'])) {

              if ($values['type_id'] == 5) {

                $pagibig_two += $values['amount'];
              }
            }

            if (!is_null(@$values['type_id'])) {

              if ($values['type_id'] == 8) {

                $provident_fund += $values['amount'];
              }
            }

            if (!is_null(@$values['type_id'])) {

              if ($values['type_id'] == 9) {

                $icabea_mdues += $values['amount'];
              }
            }

            if (!is_null(@$values['type_id'])) {

              if ($values['type_id'] == 13) {

                $load_disallowance += $values['amount'];
              }
            }
          }
        }

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_policy_loan'] = $gsis_policy_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_gfal'] = $gsis_gfal;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_conso_loan'] = $gsis_conso_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_cl_el'] = $gsis_cl_el;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_eal'] = $gsis_eal;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_mpl'] = $gsis_mpl;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['pagibig_mpl'] = $pagibig_mpl;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['pagibig_two'] = $pagibig_two;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['provident_loan'] = $provident_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['provident_fund'] = $provident_fund;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['icabea_loan'] = $icabea_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_cl'] = $gsis_cl;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['icabea_mdues'] = $icabea_mdues;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['load_disallowance'] = $load_disallowance;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['insular_life'] = $insular_life;

        $first = $value['net_income'] / 2;

        $first = round($first, 2);

        $second = floatval($value['net_income'] - $first);

        $second = round($second, 2);

        $data['PayrollRecord']['PayrollRecordSub'][$key]['first'] = $first;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['second'] = $second;


        //land bank salary loan

        if ($lbp_salary_loan > 0) {

          $data['PayrollRecord']['PayrollRecordSubLb'][] = array(

            'mfo_pap' => @$value['Employee']['PlantillaOffice']['mfo_pap'],

            'abreviation' => @$value['Employee']['PlantillaOffice']['abreviation'],

            'office' => @$value['Employee']['PlantillaOffice']['name'],

            'office_id' => $value['Employee']['officeId'],

            'groupBy' => @$value['Employee']['PlantillaOffice']['groupBy'],

            'employee_id' => $value['employee_id'],

            'employee_name' => $value['full_name'],

            'amount' => $lbp_salary_loan

          );
        }

        //SALARY

        if ($value['rate_per_month'] > 0) {

          $data['PayrollRecord']['PayrollRecordSubSalary'][] = array(

            'mfo_pap' => @$value['Employee']['PlantillaOffice']['mfo_pap'],

            'abreviation' => @$value['Employee']['PlantillaOffice']['abreviation'],

            'office' => @$value['Employee']['PlantillaOffice']['name'],

            'office_id' => @$value['Employee']['officeId'],

            'groupBy' => @$value['Employee']['PlantillaOffice']['groupBy'],

            'amount' => $value['rate_per_month'] - $value['tardiness'],

            'net_income' => $value['net_income']

          );
        }

        //ALLOWANCES

        if ($value['allowances'] > 0 || $value['allowance_2'] > 0) {

          $data['PayrollRecord']['PayrollRecordSubAllowances'][] = array(

            'mfo_pap' => @$value['Employee']['PlantillaOffice']['mfo_pap'],

            'abreviation' => @$value['Employee']['PlantillaOffice']['abreviation'],

            'office' => @$value['Employee']['PlantillaOffice']['name'],

            'office_id' => @$value['Employee']['officeId'],

            'groupBy' => @$value['Employee']['PlantillaOffice']['groupBy'],

            'amount'    => floatval($value['allowances']),

            'amount1'    => floatval($value['allowances']),

            'amount2'    => floatval($value['allowance_2']),

            'net_income' => $value['net_income'],

            'uacs1'      => '50102020   00',

            'uacs2'      => '50102030   01'

          );
        }

        //NOSI

        if ($value['basic'] > 0) {

          $data['PayrollRecord']['PayrollRecordSubStep'][] = array(

            'mfo_pap' => @$value['Employee']['PlantillaOffice']['mfo_pap'],

            'abreviation' => @$value['Employee']['PlantillaOffice']['abreviation'],

            'office' => @$value['Employee']['PlantillaOffice']['name'],

            'office_id' => @$value['Employee']['officeId'],

            'groupBy' => @$value['Employee']['PlantillaOffice']['groupBy'],

            'amount' => $value['basic'],

            'net_income' => $value['net_income']

          );
        }


        //MONETIZATION

        if ($value['net_income'] > 0) {

          $data['PayrollRecord']['PayrollRecordSubMonetization'][] = array(

            'mfo_pap' => @$value['Employee']['PlantillaOffice']['mfo_pap'],

            'abreviation' => @$value['Employee']['PlantillaOffice']['abreviation'],

            'office' => @$value['Employee']['PlantillaOffice']['name'],

            'office_id' => @$value['Employee']['officeId'],

            'groupBy' => @$value['Employee']['PlantillaOffice']['groupBy'],

            'amount' => $value['net_income'],

          );
        }

        //for total

        $total['tax'] += floatval($value['tax']);

        $total['gsis'] += floatval($value['gsis']);

        $total['pag_ibig'] += floatval($value['pag_ibig']);

        $total['philhealth'] += floatval($value['philhealth']);

        $total['Totalgsis_policy_loan'] += floatval($gsis_policy_loan);

        $total['Totalgsis_gfal'] += floatval($gsis_gfal);

        $total['Totalgsis_conso_loan'] += floatval($gsis_conso_loan);

        $total['Totalgsis_cl_el'] += floatval($gsis_cl_el);

        $total['Totalgsis_eal'] += floatval($gsis_eal);

        $total['Totalgsis_mpl'] += floatval($gsis_mpl);

        $total['Totalpagibig_mpl'] += floatval($pagibig_mpl);

        $total['Totalpagibig_two'] += floatval($pagibig_two);

        $total['Totalgsis_cl'] += floatval($gsis_cl);

        $total['lbp_salary_loan'] += floatval($lbp_salary_loan);

        $total['Totalprovident_loan'] += floatval($provident_loan);

        $total['Totalprovident_fund'] += floatval($provident_fund);

        $total['Totalicabea_loan'] += floatval($icabea_loan);

        $total['Totalicabea_mdues'] += floatval($icabea_mdues);

        $total['Totalload_disallowance'] += floatval($load_disallowance);

        $total['Totalinsular_life'] += floatval($insular_life);

        $total['Totaldeduction'] += floatval($value['deduction']);

        $total['Totalnet_income'] += floatval($value['net_income']);

        $total['firstweek'] += (float)($first);

        $total['secondweek'] += (float)($second);
      }
    }

    $response = array(

      'ok'    => true,

      'total' => $total,

      'msg'   => 'view',

      'data'  => $data,

    );

    $this->set(array(

      'response'    => $response,

      '_serialize'  => 'response'

    ));

    return $response;
  }

  public function add()
  {

    $entry = $this->request->data['AccountingEntry'];

    $entrySub = $this->request->data['AccountingEntrySub'];

    $curr_user = $this->Session->read('Auth.User.id');

    $entry['user_id'] = $curr_user;

    $entry['date'] = fdate($entry['date'], 'Y-m-d');

    if ($this->AccountingEntry->save($entry)) {

      $accountingEntryId = $this->AccountingEntry->getLastInsertId();

      if (!empty($entrySub)) {

        foreach ($entrySub as $key => $value) {

          $entrySub[$key]['accounting_entry_id'] = $accountingEntryId;
        }

        $this->AccountingEntrySub->create();

        $this->AccountingEntrySub->saveMany($entrySub);
      }

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Disbursement Voucher', 'Add', $entry['code']);

      $response = array(

        'ok'   => true,

        'data' => $this->request->data

      );
    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function edit($id = null)
  {

    $entry = $this->request->data['AccountingEntry'];

    $entrySub = $this->request->data['AccountingEntrySub'];

    $entry['date'] = fdate($entry['date'], 'Y-m-d');

    if ($this->AccountingEntry->save($entry)) {

      $this->AccountingEntrySub->updateAll(

        array('AccountingEntrySub.visible' => 0),

        array('AccountingEntrySub.accounting_entry_id' => $id)

      );

      $accountingEntryId = $id;

      if (!empty($entrySub)) {

        foreach ($entrySub as $key => $value) {

          $entrySub[$key]['accounting_entry_id'] = $accountingEntryId;
        }

        $this->AccountingEntrySub->create();

        $this->AccountingEntrySub->saveMany($entrySub);
      }

      $response = array(

        'ok'   => true,

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Disbursement Voucher', 'Edit', $entry['code']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data

      );
    }

    $response = array(

      'ok'   => true,

      'msg' => 'edit',

      'data' => $this->request->data

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    $datax = $this->AccountingEntry->findById($id);

    $entry = $this->AccountingEntry->hide($id);

    // find and delete subs

    if ($entry) {

      $this->AccountingEntrySub->updateAll(

        array('AccountingEntrySub.visible' => 0),

        array('AccountingEntrySub.accounting_entry_id' => $id)

      );

      $response = array(

        'response' => true,

        'message' => 'Disbursement Voucher has been deleted.'

      );

      $this->UserLog->addLogs('Disbursement Voucher', 'Delete', $datax['AccountingEntry']['code'], @$id);
    } else {

      $response = array(

        'response' => false,

        'message' => 'Disbursement Voucher can not be deleted.'

      );
    }

    // . end delete subs  

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
