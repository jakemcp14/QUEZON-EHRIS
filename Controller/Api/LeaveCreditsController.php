<?php

class LeaveCreditsController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses  = array(

    'LeaveCredit',

    'LeaveCreditType',

    'LeaveApplication',

    'Employee',

    'UserLog',

    'TypeOfLeave',

    'LeaveCreditComputation',

    'DailyTimeRecord',

    'DailyTimeRecordEmployee',

    'DailyTimeRecordSub'

  );

  protected function _convertLeaveCreditMinutes($minutes)
  {
    $totalMinutes = round($minutes);

    if ($totalMinutes <= 0) {
      return 0.000;
    }

    $tableDeduction = array(
      1 => 0.002,
      2 => 0.004,
      3 => 0.006,
      4 => 0.008,
      5 => 0.010,
      6 => 0.013,
      7 => 0.015,
      8 => 0.017,
      9 => 0.019,
      10 => 0.021,
      11 => 0.023,
      12 => 0.025,
      13 => 0.027,
      14 => 0.029,
      15 => 0.031,
      16 => 0.033,
      17 => 0.035,
      18 => 0.038,
      19 => 0.040,
      20 => 0.042,
      21 => 0.044,
      22 => 0.046,
      23 => 0.048,
      24 => 0.050,
      25 => 0.052,
      26 => 0.054,
      27 => 0.056,
      28 => 0.058,
      29 => 0.060,
      30 => 0.063,
      31 => 0.065,
      32 => 0.067,
      33 => 0.069,
      34 => 0.071,
      35 => 0.073,
      36 => 0.075,
      37 => 0.077,
      38 => 0.079,
      39 => 0.081,
      40 => 0.083,
      41 => 0.085,
      42 => 0.088,
      43 => 0.090,
      44 => 0.092,
      45 => 0.094,
      46 => 0.096,
      47 => 0.098,
      48 => 0.100,
      49 => 0.102,
      50 => 0.104,
      51 => 0.106,
      52 => 0.108,
      53 => 0.110,
      54 => 0.113,
      55 => 0.115,
      56 => 0.117,
      57 => 0.119,
      58 => 0.121,
      59 => 0.123,
      60 => 0.125
    );

    $dayDeduction = 0;

    while ($totalMinutes >= 60) {
      $dayDeduction += 0.125;
      $totalMinutes -= 60;
    }

    if ($totalMinutes > 0) {
      $lookup = min((int)round($totalMinutes), 60);
      if (isset($tableDeduction[$lookup])) {
        $dayDeduction += $tableDeduction[$lookup];
      }
    }

    return round($dayDeduction, 3);
  }


  public function index()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionPrint = "";

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionPrint .= '&search=' . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND LeaveCredit.date = '$date'";

      $conditionPrint .= '&date=' . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LeaveCredit.date >= '$start' AND LeaveCredit.date <= '$end'";

      $conditionPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionPrint .= '&position_id=' . $position_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionPrint .= '&office_id=' . $office_id;
    }

    $this->paginate = array('LeaveCredit' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('LeaveCredit');

    $leaves_credits = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $datas) {

        $leaves_credits[] = array(

          'id'       => $datas['LeaveCredit']['id'],

          'name'     => $datas['LeaveCredit']['employee_name'],

          'code'     => $datas['LeaveCredit']['code'],

          'credits'  => $datas['LeaveCredit']['number_of_credits'],

          'remarks'      => $datas['LeaveCredit']['remarks'],

          'date'          => date('m/d/Y', strtotime($datas['LeaveCredit']['date'])),

          'employeeNumber' => $datas['Employee']['employeeNumber'],

          'designation'   => $datas['Employee']['designation'],

          'position_name' => $datas['PlantillaPosition']['name'],

          'office_name'   => $datas['PlantillaOffice']['name'],

          'vl'        => round($datas['LeaveCreditComputation']['vl'], 3),

          'sl'        => round($datas['LeaveCreditComputation']['sl'], 3),

        );
      }
    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$leaves_credits,

      'conditionPrint' => @$conditionPrint,

      'paginator' => $this->request->params['paging']['LeaveCredit']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {

    $main = $this->request->data['LeaveCredit'];

    $sub = $this->request->data['LeaveCreditType'];

    // default date to today when not provided so initial index-card uses current month/year
    $main['date'] = isset($main['date']) && $main['date'] ? date('Y-m-d', strtotime($main['date'])) : date('Y-m-d');

    if ($this->LeaveCredit->save($main)) {

      $id = $this->LeaveCredit->getLastInsertId();

      // NOTE: do NOT create payroll deductions here. Deductions are created
      // when a payroll is added (PayrollRecordsController::add).
      // Previously this controller auto-created deductions from tardiness;
      // that behavior was moved to payroll processing to avoid duplicate
      // or premature deductions.

      if (!empty($sub)) {

        $vl = 0;

        $sl = 0;

        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date']) ? date('Y-m-d', strtotime($value['date'])) : null;

          $sub[$key]['leave_credit_id'] = $id;

          if ($value['leave_id'] == 3) {

            $sl += $value['no_of_leave'];
          } else if ($value['leave_id'] == 1) {

            $vl += $value['no_of_leave'];
          }
        }

        $this->LeaveCreditType->savemany($sub);

        // generation of index card

        $this->LeaveCreditComputation->create();

        $this->LeaveCreditComputation->save(array(

          'leave_credit_id' => $id,

          'period'          => $main['date'],

          'particulars'     => 'BEGINNING BALANCE',

          'vl_earned'       => $vl,

          'sl_earned'       => $sl,

          'beginning_balance' => 1

        ));

        // generation of index card

      }

      $response = array(

        'ok'  => true,

        'msg' => 'Leave Credits has been saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Credit Build-Up', 'Add', $main['code']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Leave Credits cannot be save this time.',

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

    $data = $this->LeaveCredit->find('first', array(

      'contain' => array(

        'Employee' => array(

          'PlantillaOffice' => array('name'),

          'EmploymentStatus' => array('name'),

          'PlantillaPosition' => array('name'),

          'EmployeePds' => array(

            'conditions' => array(

              'EmployeePds.visible' => true

            )

          ),

        ),

        'LeaveCreditComputationCoc' => array(

          'conditions' => array(

            'LeaveCreditComputationCoc.visible' => true,

            'LeaveCreditComputationCoc.cto_id !=' => NULL,

            'LeaveCreditComputationCoc.coc' => true,

          ),

          'order' => array('LeaveCreditComputationCoc.period' => 'ASC'),

        ),

        'LeaveCreditType' => array(

          'conditions' => array(

            'LeaveCreditType.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'LeaveCredit.id'    => $id,

        'LeaveCredit.visible' => true,

      )

    ));

    if (!empty($data['LeaveCreditType'])) {

      foreach ($data['LeaveCreditType'] as $key => $value) {

        $data['LeaveCreditType'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;

        $data['LeaveCreditType'][$key]['balance'] = (int)($value['no_of_leave']);
        $data['LeaveCreditType'][$key]['leave_type'] = $this->TypeOfLeave->find('first', array(
          'conditions' => array(
            'TypeOfLeave.id' => $value['leave_id'],
            'TypeOfLeave.visible' => true
          )
        ))['TypeOfLeave']['name'];
      }
    }

    $data['LeaveCredit']['date'] = !is_null($data['LeaveCredit']['date']) ? date('m/d/Y', strtotime($data['LeaveCredit']['date'])) : null;


    //LEAVE CREDIT YEARLY

    $computations = Set::extract('{}.LeaveCreditComputation', $this->LeaveCreditComputation->find('all', array(

      'conditions' => array(

        'LeaveCreditComputation.leave_credit_id' => $id,

        'LeaveCreditComputation.visible' => true

      ),

      'order' => array(

        'LeaveCreditComputation.period' => 'ASC'

      )

    )));


    $flatComputations = array();
    $yearGroups = array();
    $vl_balance = 0;
    $sl_balance = 0;
    $currentYear = null;
    $spl_balance = 0;

    if (!empty($computations)) {
      foreach ($computations as $values) {
        $year = date('Y', strtotime($values['period']));

        if ($year !== $currentYear) {
          $currentYear = $year;
          $spl_balance = 0;
          $yearGroups[$year] = array(
            'year' => $year,
            'bf_vl_balance' => $vl_balance,
            'bf_sl_balance' => $sl_balance,
            'LeaveCreditComputation' => array(),
          );
        }

        $row = $values;
        if (!empty($values['particulars']) && preg_match('/^DTR\s*-\s*(.+)$/i', $values['particulars'], $matches)) {
          $row['code'] = trim($matches[1]);
        }
        $row['period'] = isset($values['period']) ? fdate($values['period'], 'F d, Y') : null;

        $vl_balance += (float)($values['vl_earned']);
        if ($values['vl_applied'] > 0) {
          $vl_balance -= (float)($values['vl_applied']);
        }
        if ($values['vl_wp'] > 0) {
          $vl_balance -= (float)($values['vl_wp']);
        }
        $row['vl_balance'] = (float)($vl_balance);

        $sl_balance += (float)($values['sl_earned']);
        if ($values['sl_applied'] > 0) {
          $sl_balance -= (float)($values['sl_applied']);
        }
        if ($values['sl_wp'] > 0) {
          $sl_balance -= (float)($values['sl_wp']);
        }
        $row['sl_balance'] = (float)($sl_balance);

        if ($values['spl_wp'] > 0) {
          $spl_balance += (float)($values['spl_wp']);
          $row['action'] = $spl_balance . ' - SPL';
        }

        if ($values['spl_used'] > 0) {
          $spl_balance -= (float)($values['spl_used']);
          $row['action'] = $spl_balance . ' - SPL' . ' (' . $values['spl_used'] . ' used)';
        }

        $yearGroups[$year]['LeaveCreditComputation'][] = $row;
        $yearGroups[$year]['bc_vl_balance'] = $vl_balance;
        $yearGroups[$year]['bc_sl_balance'] = $sl_balance;
        $flatComputations[] = $row;
      }
    }

    $lcYears = array_values($yearGroups);
    $lcYears = !empty($lcYears) ? $lcYears : array();
    if (!empty($lcYears)) {
      $keys = array_column($lcYears, 'year');
      array_multisort($keys, SORT_DESC, $lcYears);
    }

    $data['LeaveCreditComputation'] = $lcYears;
    $data['LeaveCreditComputationFlat'] = $flatComputations;

    //END LEAVE CREDIT YEARLY

    //COC

    if (!empty($data['LeaveCreditComputationCoc'])) {

      $vl_balance = 0;

      $decimalPartBalance = 0;

      $decimalPartEarned = 0;

      $wholePartBalance = 0;

      $wholePartEarned = 0;

      $tmpDecimalBalance = 0;

      $tmpWholeBalance = 0;

      foreach ($data['LeaveCreditComputationCoc'] as $key => $value) {

        $data['LeaveCreditComputationCoc'][$key]['period'] = isset($value['period']) ? fdate($value['period'], 'F d, Y') : null;

        // $vl_balance += (float)($value['vl_earned']);

        //CHECKING OF DECIMAL 

        $wholePartBalance = floor($vl_balance);

        $wholePartEarned = floor((float)($value['vl_earned']));

        $decimalPartBalance = number_format(($vl_balance - floor($vl_balance)) * 100, 2);

        $decimalPartEarned = number_format(((float)($value['vl_earned']) - floor((float)($value['vl_earned']))) * 100, 2);

        if (($decimalPartBalance + $decimalPartEarned) >= 60) { // DECIMAL POINT MUST NOT EXCEED TO 60

          $tmpDecimalBalance = ($decimalPartBalance + $decimalPartEarned) - 60; // GET THE EXCESS FROM THE 60 

          $vl_balance = ($wholePartBalance + $wholePartEarned + 1); // ADD 1 TO WHOLE NUMBER FROM FROM THE EXCESS

          $vl_balance += ($tmpDecimalBalance / 100);
        } else {

          $vl_balance += (float)($value['vl_earned']);
        }

        //END

        if ($value['vl_applied'] > 0) {

          $vl_balance -= (float)($value['vl_applied']);
        }

        if ($value['vl_wp'] > 0) {

          $vl_balance -= (float)($value['vl_wp']);
        }

        $data['LeaveCreditComputationCoc'][$key]['vl_balance'] = (float)($vl_balance);
      }
    }

    $leaves = Set::extract('{}.LeaveApplication', $this->LeaveApplication->find('all', array(

      'conditions' => array(

        'LeaveApplication.employee_id' => $data['LeaveCredit']['employee_id'],

        'LeaveApplication.visible' => true,

        'LeaveApplication.approve' => 5

      )

    )));

    if (!empty($leaves)) {

      foreach ($leaves as $key => $value) {

        $leaves[$key]['date_filed'] = isset($value['date_filed']) ? fdate($value['date_filed'], 'm/d/Y') : null;

        $leaves[$key]['date_from'] = isset($value['date_from']) ? fdate($value['date_from'], 'm/d/Y') : null;

        $leaves[$key]['date_to'] = isset($value['date_to']) ? fdate($value['date_to'], 'm/d/Y') : null;

        if (!empty($data['LeaveCreditType'])) {

          foreach ($data['LeaveCreditType'] as $keys => $values) {

            if ($values['leave_id'] == $value['reason_id']) {

              $data['LeaveCreditType'][$keys]['balance'] -= (int)($value['no_of_days']);
            }
          }
        }
      }
    }

    $data['LeaveApplication'] = !empty($leaves) ? $leaves : array();

    $data['LeaveCreditComputation'] = !empty($data['LeaveCreditComputation']) ? $data['LeaveCreditComputation'] : array();

    $data['LeaveCreditComputationCoc'] = !empty($data['LeaveCreditComputationCoc']) ? $data['LeaveCreditComputationCoc'] : array();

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

    $main = $this->request->data['LeaveCredit'];
    $append = false;
    if (isset($main['append'])) {
      $append = (bool)$main['append'];
      unset($main['append']);
    }

    $sub = isset($this->request->data['LeaveCreditType']) ? $this->request->data['LeaveCreditType'] : array();

    $computations = isset($this->request->data['LeaveCreditComputation']) ? $this->request->data['LeaveCreditComputation'] : array();

    $currentYear = isset($main['current_year']) ? $main['current_year'] : null;
    unset($main['current_year']);

    if (array_key_exists('date', $main)) {
      $main['date'] = $main['date'] ? date('Y/m/d', strtotime($main['date'])) : null;
    } else {
      unset($main['date']);
    }

    if ($this->LeaveCredit->save($main)) {

      // NOTE: do NOT create payroll deductions here. Deductions are created
      // when a payroll is added (PayrollRecordsController::add).
      // Previously this controller auto-created deductions from tardiness;
      // that behavior was moved to payroll processing to avoid duplicate
      // or premature deductions.

      if (!empty($sub)) {

        $this->LeaveCreditType->updateAll(

          array('LeaveCreditType.visible' => 0),

          array('LeaveCreditType.leave_credit_id' => $id)

        );

        $this->LeaveCreditComputation->updateAll(

          array('LeaveCreditComputation.visible' => 0),

          array('LeaveCreditComputation.leave_credit_id' => $id, 'LeaveCreditComputation.beginning_balance' => 1)

        );

        $vl = 0;

        $sl = 0;

        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date']) ? date('Y-m-d', strtotime($value['date'])) : null;

          $sub[$key]['leave_credit_id'] = $id;

          if ($value['leave_id'] == 3) {

            $sl += $value['no_of_leave'];
          } else if ($value['leave_id'] == 1) {

            $vl += $value['no_of_leave'];
          }
        }

        $this->LeaveCreditType->savemany($sub);

        // generation of index card

        $this->LeaveCreditComputation->create();

        $this->LeaveCreditComputation->save(array(

          'leave_credit_id'   => $id,

          'period'            => $main['date'],

          'particulars'       => 'BEGINNING BALANCE',

          'vl_earned'         => $vl,

          'sl_earned'         => $sl,

          'beginning_balance' => 1

        ));

        // generation of index card

      }

      if (!$append && ($currentYear !== null || !empty($computations))) {

        $year = $currentYear;

        if (empty($year) && !empty($computations) && isset($computations[0]['period'])) {

          $year = date('Y', strtotime($computations[0]['period']));
        }

        if (!empty($year)) {

          $this->LeaveCreditComputation->updateAll(

            array('LeaveCreditComputation.visible' => 0),

            array(

              'LeaveCreditComputation.leave_credit_id' => $id,

              "YEAR(LeaveCreditComputation.period) = $year"

            )

          );
        }
      }

      if (!empty($computations)) {
        foreach ($computations as $key => $value) {

          // normalize period: ensure a valid Y-m-d date is saved; default to today if invalid
          if (isset($value['period']) && !empty($value['period'])) {
            $p = strtotime($value['period']);
            if ($p === false) {
              $value['period'] = date('Y-m-d');
            } else {
              $value['period'] = date('Y-m-d', $p);
            }
          } else {
            $value['period'] = date('Y-m-d');
          }

          unset($value['id']);

          $value['leave_credit_id'] = $id;

          $value['visible'] = 1;

          $value['beginning_balance'] = 0;

          $this->LeaveCreditComputation->create();

          $this->LeaveCreditComputation->save($value);
        }
      }

      $response = array(

        'ok'  => true,

        'msg' => 'Leave Credit has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $logCode = isset($main['code']) ? $main['code'] : $this->LeaveCredit->field('code', array('LeaveCredit.id' => $id));

      $this->UserLog->addLogs('Leave Credit Build-Up', 'Edit', $logCode);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Leave Credit cannot be updated this time.',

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

    $main = $this->LeaveCredit->findById($id);

    if ($this->LeaveCredit->hide($id)) {

      $this->LeaveCreditType->updateAll(

        array('LeaveCreditType.visible' => 0),

        array('LeaveCreditType.leave_credit_id' => $id)

      );

      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.leave_credit_id' => $id)

      );

      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.leave_credit_id' => $id, 'LeaveCreditComputation.coc' => true)

      );

      $response = array(

        'ok'  => true,

        'msg' => 'Leave Credit has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Credit Build-Up', 'Delete', @$main['LeaveCredit']['code']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Leave Credit cannot be deleted this time.',

        'data' => $id,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
