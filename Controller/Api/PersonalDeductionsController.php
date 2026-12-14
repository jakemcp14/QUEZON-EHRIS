<?php

class PersonalDeductionsController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'PersonalDeduction',

    'PersonalDeductionSub'

  );

  public function index()
  {
    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $search = strtolower($search);
      $conditions['search'] = $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {
      $date = date('Y-m-d', strtotime($this->request->query['date']));
      $conditions['date'] = "AND DATE(PersonalDeduction.date) = '$date'";
    }

    if (isset($this->request->query['startDate'])) {
      $start = date('Y-m-d', strtotime($this->request->query['startDate']));
      $end = date('Y-m-d', strtotime($this->request->query['endDate']));
      $conditions['date'] = "AND DATE(PersonalDeduction.date) >= '$start' AND DATE(PersonalDeduction.date) <= '$end'";
    }

    // Add status_tab filter
    $conditions['status_tab'] = '';
    if (isset($this->request->query['status_tab'])) {
      $status_tab = $this->request->query['status_tab'];
      $conditions['status_tab'] = "AND PersonalDeduction.status_tab = '$status_tab'";
    }

    $this->paginate = array('PersonalDeduction' => array(
      'conditions' => $conditions,
      'limit' => 25,
      'page'  => $page,
      'extra' => array('conditions' => $conditions)
    ));

    $tmpData = $this->paginate('PersonalDeduction');

    //transform data
    $datas = array();

    foreach ($tmpData as $data) {//startss
      $employeeNumber = isset($data['Employee']['employeeNumber']) && !empty($data['Employee']['employeeNumber'])
        ? $data['Employee']['employeeNumber']
        : $data['PersonalDeduction']['employee_number'];

      $employeeName = isset($data[0]['full_name']) && !empty($data[0]['full_name'])
        ? $data[0]['full_name']
        : $data['PersonalDeduction']['employee_name'];
//endss
      $datas[] = array(
        'id'                    => $data['PersonalDeduction']['id'],
        'status_tab'            => $data['PersonalDeduction']['status_tab'],
        'employee_number'       => $employeeNumber,
        'employee_name'         => $employeeName,
        'deduction'             => $data['PersonalDeduction']['deduction'],
        'description'           => $data['PersonalDeduction']['description'],
        'date'                  => date('m/d/Y', strtotime($data['PersonalDeduction']['date'])),
      );
    }

    $response = array(
      'ok' => true,
      'msg' => 'index',
      'data' => @$datas,
      'paginator' => $this->request->params['paging']['PersonalDeduction']
    );

    $this->set(array(
      'response' => $response,
      '_serialize' => 'response'
    ));
  }

  public function add()
  {

    $main = $this->request->data['PersonalDeduction'];

    $sub = $this->request->data['PersonalDeductionSub'];

    $main['date'] = isset($main['date']) ? date('Y/m/d', strtotime($main['date'])) : null;
//starts
    $main['status_tab'] = isset($main['status_tab']) && $main['status_tab'] !== null
      ? $main['status_tab']
      : '1';

    $main['visible'] = isset($main['visible']) ? $main['visible'] : 1;
//end
    $numericFields = array(
      'bir_bracket',
      'bir_bracket_two',
      'pagibig_bracket',
      'philhealth_bracket',
      'sss_bracket',
      'basic_salary',
      'gsis_personal_share',
      'gsis_government_share'
    );
    foreach ($numericFields as $field) {
      $main[$field] = isset($main[$field]) && $main[$field] !== ''
        ? (float) str_replace(',', '', $main[$field])
        : null;
    }

    if ($this->PersonalDeduction->save($main)) {

      $id = $this->PersonalDeduction->getLastInsertId();

      if (!empty($sub)) {

        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date']) ? date('Y/m/d', strtotime($value['date'])) : null;

          $sub[$key]['deduction_id'] = $this->PersonalDeduction->getLastInsertId();
        }

        $this->PersonalDeductionSub->savemany($sub);
      }

      $response = array(

        'ok'  => true,

        'msg' => 'Data has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $employeeNumber = isset($main['employee_number'])
        ? $main['employee_number']
        : (isset($main['employee_id']) ? $main['employee_id'] : '');

      $this->UserLog->addLogs('Personal Deduction', 'Add', $employeeNumber);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Data cannot be save this time.',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null)
  {

    $data = $this->PersonalDeduction->find('first', array(

      'contain' => array(

        'PersonalDeductionSub' => array(

          'conditions' => array(

            'PersonalDeductionSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PersonalDeduction.id'    => $id,

        'PersonalDeduction.visible' => true,

      )

    ));

    if (!empty($data['PersonalDeductionSub'])) {

      foreach ($data['PersonalDeductionSub'] as $key => $value) {

        $data['PersonalDeductionSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
      }
    }


    $data['PersonalDeduction']['date'] = !is_null($data['PersonalDeduction']['date']) ? date('m/d/Y', strtotime($data['PersonalDeduction']['date'])) : null;

    $response = array(

      'ok'    => true,

      'msg'   => 'View!.',

      'data'  => $data,

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function edit($id = null)
  {

    $main = $this->request->data['PersonalDeduction'];

    $sub = $this->request->data['PersonalDeductionSub'];

    $main['date'] = isset($main['date']) ? date('Y/m/d', strtotime($main['date'])) : null;

    $numericFields = array(
      'bir_bracket',
      'bir_bracket_two',
      'pagibig_bracket',
      'philhealth_bracket',
      'sss_bracket',
      'basic_salary',
      'gsis_personal_share',
      'gsis_government_share'
    );
    foreach ($numericFields as $field) {
      $main[$field] = isset($main[$field]) && $main[$field] !== ''
        ? (float) str_replace(',', '', $main[$field])
        : null;
    }

    if ($this->PersonalDeduction->save($main)) {

      $this->PersonalDeductionSub->updateAll(

        array('PersonalDeductionSub.visible' => 0),

        array('PersonalDeductionSub.deduction_id' => $id)

      );

      if (!empty($sub)) {

        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date']) ? date('Y/m/d', strtotime($value['date'])) : null;

          $sub[$key]['deduction_id'] = $id;
        }

        $this->PersonalDeductionSub->savemany($sub);
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Data has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $employeeNumber = isset($main['employee_number'])
        ? $main['employee_number']
        : (isset($main['employee_id']) ? $main['employee_id'] : '');

      $this->UserLog->addLogs('Personal Deduction', 'Edit', $employeeNumber);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Data cannot be updated this time.',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    $main = $this->PersonalDeduction->findById($id);

    if ($this->PersonalDeduction->hide($id)) {

      $this->PersonalDeductionSub->updateAll(

        array('PersonalDeductionSub.visible' => 0),

        array('PersonalDeductionSub.deduction_id' => $id)

      );

      $response = array(

        'ok'  => true,

        'msg' => 'Data has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $employeeNumber = '';
      if (!empty($main['PersonalDeduction']['employee_number'])) {
        $employeeNumber = $main['PersonalDeduction']['employee_number'];
      } elseif (!empty($main['Employee']['employeeNumber'])) {
        $employeeNumber = $main['Employee']['employeeNumber'];
      } elseif (!empty($main['PersonalDeduction']['employee_id'])) {
        $employeeNumber = $main['PersonalDeduction']['employee_id'];
      }

      $this->UserLog->addLogs('Personal Deduction', 'Delete', $employeeNumber);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Data cannot be deleted this time.',

        'data' => $id,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_multiple($id = null)
  {
    $main = $this->request->data['PersonalDeduction'];
    $subs = $this->request->data['PersonalDeductionSub'];
    $employee = $this->request->data['PersonalDeductionEmployee'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    // Get status_tab from the main data, default to '1' if not set
    $status_tab = isset($main['status_tab']) ? $main['status_tab'] : '1';

    if (!empty($employee)) {
      foreach ($employee as $key => $value) {
        if ($value['selected']) {
          $employee_id = $value['id'];

          $deductions = $this->PersonalDeduction->find('first', array(
            'conditions' => array(
              'PersonalDeduction.visible' => true,
              'PersonalDeduction.employee_id' => $employee_id,
              'PersonalDeduction.status_tab' => $status_tab // Add this condition
            ),
          ));

          if (!empty($deductions)) {
            $deduction_id = $deductions['PersonalDeduction']['id'];

            if (!empty($subs)) {
              foreach ($subs as $keys => $values) {
                $subs[$keys]['date'] = isset($values['date']) ? date('Y-m-d', strtotime($values['date'])) : null;
                $subs[$keys]['deduction_id'] = $deduction_id;
              }

              $this->PersonalDeductionSub->create();
              $this->PersonalDeductionSub->savemany($subs);
            }
          } else {
            $this->PersonalDeduction->create();

            // Save with status_tab
            $this->PersonalDeduction->save(array(
              'employee_id'    => $employee_id,
              'employee_number' => $value['employeeNumber'],
              'employee_name'  => $value['employee_name'],
              'date'           => $main['date'],
              'description'    => $main['description'],
              'status_tab'     => $status_tab, // Add status_tab here
            ));

            $deduction_id = $this->PersonalDeduction->getLastInsertId();

            if (!empty($subs)) {
              foreach ($subs as $keys => $values) {
                $subs[$keys]['date'] = isset($values['date']) ? date('Y-m-d', strtotime($values['date'])) : null;
                $subs[$keys]['deduction_id'] = $deduction_id;
              }

              $this->PersonalDeductionSub->create();
              $this->PersonalDeductionSub->savemany($subs);
            }
          }
        }
      }
    }

    $response = array(
      'ok'   => true,
      'data' => $main,
      'sub'  => $subs,
      'employee'  => $employee,
      'msg'  => 'Deductions has been saved.'
    );

    $this->set(array(
      'response' => $response,
      '_serialize' => 'response'
    ));
  }
}
