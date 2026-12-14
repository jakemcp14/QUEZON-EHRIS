<?php
class DailyTimeRecordsController extends AppController
{

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'Leave',

    'DailyTimeRecord',

    'DailyTimeRecordSub',

    'DailyTimeRecordEmployee',

    'DailyTimeRecordImport',

    'DailyTimeRecordRealTime',

    'Employee',

    'UserLog',

    'RealTime',

    'OfficialTravelRequest',

    'LeaveCredit',

    'LeaveCreditComputation',

  );

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  protected function _convertMinutesToLeaveCredit($minutes)
  {
    return round(floatval($minutes) / 480, 3);
  }

  protected function _convertMinutesToAbsUnd($minutes)
  {
    $minutes = max(0, (int)round(floatval($minutes)));

    if ($minutes <= 0) {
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
      60 => 0.125,
    );

    $dayDeduction = 0;

    while ($minutes >= 60) {
      $dayDeduction += 0.125;
      $minutes -= 60;
    }

    if ($minutes > 0) {
      $lookup = min((int)round($minutes), 60);
      if (isset($tableDeduction[$lookup])) {
        $dayDeduction += $tableDeduction[$lookup];
      }
    }

    return round($dayDeduction, 3);
  }

  protected function _parseTimeToMinutes($value)
  {
    $value = trim((string)$value);

    if ($value === '') {
      return null;
    }

    $value = preg_replace('/\s+/', '', $value);
    $isPm = false;

    if (preg_match('/(am|pm)$/i', $value, $matches)) {
      $isPm = stripos($matches[1], 'p') === 0;
      $value = preg_replace('/(am|pm)$/i', '', $value);
    }

    $value = str_replace(array('.', '-'), ':', $value);

    if (preg_match('/^(\d{1,2})(?::(\d{1,2})(?::(\d{1,2}))?)?$/', $value, $matches)) {
      $hour = (int)$matches[1];
      $minute = isset($matches[2]) ? (int)$matches[2] : 0;
      $second = isset($matches[3]) ? (int)$matches[3] : 0;

      if ($hour < 0 || $hour > 24 || $minute < 0 || $minute > 59 || $second < 0 || $second > 59) {
        return null;
      }

      if ($hour === 12) {
        $hour = $isPm ? 12 : 0;
      } elseif ($isPm) {
        $hour += 12;
      }

      return ($hour * 60) + $minute;
    }

    $timestamp = strtotime($value);
    if ($timestamp !== false) {
      return ((int)date('H', $timestamp) * 60) + (int)date('i', $timestamp);
    }

    return null;
  }

  protected function _calculateAbsUndFromPunches($amIn, $pmIn)
  {
    $amIn = trim((string)$amIn);
    $pmIn = trim((string)$pmIn);

    $hasAnyPunch = $amIn !== '' || $pmIn !== '';

    if (!$hasAnyPunch) {
      return 1.000;
    }

    $deduction = 0.000;

    if ($amIn !== '') {
      $amMinutes = $this->_parseTimeToMinutes($amIn);
      if ($amMinutes !== null) {
        $lateMinutes = max(0, $amMinutes - 480);
        $deduction += $this->_convertMinutesToAbsUnd($lateMinutes);
      }
    }

    if ($pmIn !== '') {
      $pmMinutes = $this->_parseTimeToMinutes($pmIn);
      if ($pmMinutes !== null) {
        $lateMinutes = max(0, $pmMinutes - 780);
        $deduction += $this->_convertMinutesToAbsUnd($lateMinutes);
      }
    }

    return round($deduction, 3);
  }

  // public function index()
  // {

  //   $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

  //   $conditions = array();

  //   $conditionsPrint = '';

  //   $conditions['roles'] = '';

  //   if ($this->Session->read('Auth.User.roleId') != '1' && $this->Session->read('Auth.User.roleId') != '4' && $this->Session->read('Auth.User.roleId') != '5') {

  //     $officeId = $this->Session->read('Auth.User.officeId');

  //     if (!is_null($officeId)) {

  //       $conditions['roles'] = "AND PlantillaOffice.id = $officeId";
  //     }
  //   }

  //   $conditions['search'] = '';

  //   if (isset($this->request->query['search'])) {

  //     $search = $this->request->query['search'];

  //     $search = strtolower($search);

  //     $conditions['search'] = $search;

  //     $conditionsPrint .= '&search=' . $search;
  //   }

  //   $conditions['date'] = '';

  //   if (isset($this->request->query['date'])) {

  //     $search_date = $this->request->query['date'];

  //     $conditions['date'] = " AND DATE(DailyTimeRecord.date) = '$search_date'";

  //     $dates['date'] = $search_date;

  //     $conditionsPrint .= '&date=' . $search_date;
  //   }

  //   //advance search

  //   if (isset($this->request->query['startDate'])) {

  //     $start = $this->request->query['startDate'];

  //     $end = $this->request->query['endDate'];

  //     $conditions['date'] = " AND DATE(DailyTimeRecord.date) >= '$start' AND DATE(DailyTimeRecord.date) <= '$end'";

  //     $dates['startDate'] = $start;

  //     $dates['endDate']   = $end;

  //     $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
  //   }

  //   $this->paginate = array('DailyTimeRecord' => array(

  //     'limit' => 25,

  //     'page' => $page,

  //     'conditions' => $conditions

  //   ));

  //   $tmpData = $this->paginate('DailyTimeRecord');

  //   $late_and_undertime = 0;

  //   // transform data

  //   $records = array();

  //   if (!empty($tmpData)) {

  //     foreach ($tmpData as $data) {

  //       $dtr = $data['DailyTimeRecord'];

  //       $status = $data['EmploymentStatus'];

  //       $records[] = array(

  //         'id'            => $dtr['id'],

  //         'code'          => $dtr['code'],

  //         'officeId'          => $dtr['officeId'],

  //         'period'        => $dtr['period'],

  //         'selectPeriod'  => $dtr['selectPeriod'],

  //         'remarks'       => $dtr['remarks'],

  //         'month'         => fdate($dtr['month'], 'F'),

  //         'date'          => fdate($dtr['date'], 'm/d/Y'),

  //         'startDate'     => fdate($dtr['startDate'], 'm/d/Y'),

  //         'endDate'       => fdate($dtr['endDate'], 'm/d/Y'),

  //         'type'          => $status['name'],

  //       );
  //     }
  //   }

  //   $response = array(

  //     'ok'        => true,

  //     'data'      => $records,

  //     'conditionsPrint' => $conditionsPrint,

  //     'paginator' => $this->request->params['paging']['DailyTimeRecord']

  //   );

  //   $this->set(array(

  //     'response'   => $response,

  //     '_serialize' => 'response'

  //   ));
  // }

  public function index()
  {
    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();
    $conditionsPrint = '';
    $conditions['roles'] = '';

    if ($this->Session->read('Auth.User.roleId') != '1' && $this->Session->read('Auth.User.roleId') != '4' && $this->Session->read('Auth.User.roleId') != '5') {
      $officeId = $this->Session->read('Auth.User.officeId');
      if (!is_null($officeId)) {
        $conditions['roles'] = "AND DailyTimeRecord.officeId = $officeId";
      }
    }

    $conditions['search'] = '';
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $search = strtolower($search);
      $conditions['search'] = $search;
      $conditionsPrint .= '&search=' . $search;
    }

    $conditions['date'] = '';
    if (isset($this->request->query['date'])) {
      $search_date = $this->request->query['date'];
      $conditions['date'] = " AND DATE(DailyTimeRecord.date) = '$search_date'";
      $dates['date'] = $search_date;
      $conditionsPrint .= '&date=' . $search_date;
    }

    // Advance search
    if (isset($this->request->query['startDate'])) {
      $start = $this->request->query['startDate'];
      $end = $this->request->query['endDate'];
      $conditions['date'] = " AND DATE(DailyTimeRecord.date) >= '$start' AND DATE(DailyTimeRecord.date) <= '$end'";
      $dates['startDate'] = $start;
      $dates['endDate'] = $end;
      $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    // **NEW: Office filter**
    if (isset($this->request->query['officeId']) && !empty($this->request->query['officeId'])) {
      $officeId = $this->request->query['officeId'];
      $conditions['office'] = " AND DailyTimeRecord.officeId = '$officeId'";
      $conditionsPrint .= '&officeId=' . $officeId;
    } else {
      $conditions['office'] = '';
    }

    $this->paginate = array('DailyTimeRecord' => array(
      'limit' => 25,
      'page' => $page,
      'conditions' => $conditions,
      'order' => array('DailyTimeRecord.id' => 'DESC')
    ));

    $tmpData = $this->paginate('DailyTimeRecord');
    $late_and_undertime = 0;


    // Transform data
    $records = array();
    if (!empty($tmpData)) {
      foreach ($tmpData as $data) {
        $dtr = $data['DailyTimeRecord'];
        $status = $data['EmploymentStatus'];

        $records[] = array(
          'id' => $dtr['id'],
          'code' => $dtr['code'],
          'officeId' => $dtr['officeId'],
          'period' => $dtr['period'],
          'selectPeriod' => $dtr['selectPeriod'],
          'remarks' => $dtr['remarks'],
          'month' => fdate($dtr['month'], 'F'),
          'date' => fdate($dtr['date'], 'm/d/Y'),
          'startDate' => fdate($dtr['startDate'], 'm/d/Y'),
          'endDate' => fdate($dtr['endDate'], 'm/d/Y'),
          'type' => $status['name'],
        );
      }
    }

    $response = array(
      'ok' => true,
      'data' => $records,
      'conditionsPrint' => $conditionsPrint,
      'paginator' => $this->request->params['paging']['DailyTimeRecord']
    );

    $this->set(array(
      'response' => $response,
      '_serialize' => 'response'
    ));
  }

  public function view($id = null)
  {

    // default conditions

    $conditions = array();

    $conditions['DailyTimeRecord.visible'] = true;

    $conditions['DailyTimeRecord.id'] = $id;

    $year = date('Y');;

    // load data

    $datas = $this->DailyTimeRecord->find('first', array(

      'contain'   => array(

        'PlantillaOffice',

        'EmploymentStatus',

        'DailyTimeRecordEmployee' => array(

          'conditions' => array(

            'DailyTimeRecordEmployee.visible' => true,

            'DailyTimeRecordEmployee.selected' => true

          ),

          'order' => array(

            'DailyTimeRecordEmployee.full_name' => 'ASC',

          ),

          'OfficialTravelRequest' => array()

        ),

      ),

      'conditions' => $conditions,

      'order' => array(

        'DailyTimeRecord.date' => 'DESC',

      )

    ));



    // $datas['DailyTimeRecord']['month'] = isset($datas['DailyTimeRecord']['month']) ? fdate($datas['DailyTimeRecord']['month'],'F') : null;

    $datas['DailyTimeRecord']['date'] = isset($datas['DailyTimeRecord']['date']) ? fdate($datas['DailyTimeRecord']['date'], 'm/d/Y') : null;

    $datas['DailyTimeRecord']['startDate'] = isset($datas['DailyTimeRecord']['startDate']) ? fdate($datas['DailyTimeRecord']['startDate'], 'm/d/Y') : null;

    $datas['DailyTimeRecord']['endDate'] = isset($datas['DailyTimeRecord']['endDate']) ? fdate($datas['DailyTimeRecord']['endDate'], 'm/d/Y') : null;

    // Leave deduction is computed directly from total tardiness/undertime minutes.
    // 480 minutes = 1 leave credit.

    // Load holidays from HolidayManagement so new holidays reflect immediately
    $rawHolidays = array();
    if ($this->loadModel) {
      $this->loadModel('HolidayManagement');
      $rawHolidays = $this->HolidayManagement->find('all', array(
        'conditions' => array('HolidayManagement.visible' => true),
        'order' => array('HolidayManagement.date' => 'ASC')
      ));
    }

    $holidays = array();
    if (!empty($rawHolidays)) {
      foreach ($rawHolidays as $h) {
        $holidays[] = array(
          'id' => $h['HolidayManagement']['id'],
          'typeId' => isset($h['HolidayManagement']['type']) ? strtolower($h['HolidayManagement']['type']) : 'regular',
          'date' => fdate($h['HolidayManagement']['date'], 'm/d/Y'),
          'title' => isset($h['HolidayManagement']['name']) ? $h['HolidayManagement']['name'] : '',
          'details' => isset($h['HolidayManagement']['details']) ? $h['HolidayManagement']['details'] : ''
        );
      }
    }

    $Holidays = array();
    // Normalize start/end for robust comparison
    $startYmd = date('Y-m-d', strtotime($datas['DailyTimeRecord']['startDate']));
    $endYmd = date('Y-m-d', strtotime($datas['DailyTimeRecord']['endDate']));
    foreach ($holidays as $tmpHolidays) {
      $tmpDateYmd = date('Y-m-d', strtotime($tmpHolidays['date']));
      if ($tmpDateYmd >= $startYmd && $tmpDateYmd <= $endYmd) {
        $Holidays[] = $tmpHolidays;
      }
    }

    if (!empty($datas['DailyTimeRecordEmployee'])) {

      foreach ($datas['DailyTimeRecordEmployee'] as $key => $value) {

        if (!is_null($value['approved_by_id'])) {

          $datas['DailyTimeRecordEmployee'][$key]['check'] = true;
        }

        $totalSeconds = 0;

        $tardiness = 0;

        $dtr_employee_id = $value['id'];

        // debug($value);

        $get_travel_order = $this->OfficialTravelRequest->find('all', [
          'conditions' => [
            'OfficialTravelRequest.visible' => true,
            'OfficialTravelRequest.emp_num' => $value['employeeNumber'],
          ]
        ]);
        // debug($get_travel_order);

        $dtr = Set::extract('{}.DailyTimeRecordSub', $this->DailyTimeRecordSub->query(
          "SELECT * FROM(
            SELECT
              DailyTimeRecordSub.*,
              TIME_FORMAT(DailyTimeRecordSub.am_in, '%h:%i%p') as am_in_tmp,
              TIME_FORMAT(DailyTimeRecordSub.am_out, '%h:%i%p') as am_out_tmp,
              TIME_FORMAT(DailyTimeRecordSub.pm_in, '%h:%i%p') as pm_in_tmp,
              TIME_FORMAT(DailyTimeRecordSub.pm_out, '%h:%i%p') as pm_out_tmp,
              TIME_FORMAT(DailyTimeRecordSub.ot_in, '%h:%i%p') as ot_in_tmp,
              TIME_FORMAT(DailyTimeRecordSub.ot_out, '%h:%i%p') as ot_out_tmp,
              (CASE WHEN TIME_FORMAT(DailyTimeRecordSub.hours_worked, '%H') > 0 OR TIME_FORMAT(DailyTimeRecordSub.hours_worked,'%i') > 0  THEN TIME_FORMAT(DailyTimeRecordSub.hours_worked, '%H hour/s %i minute/s') ELSE NULL END) as hours_worked_tmp,
              COALESCE(NULLIF(TIME_TO_SEC(DailyTimeRecordSub.hours_worked), 0), 
                COALESCE(TIME_TO_SEC(TIMEDIFF(DailyTimeRecordSub.am_out, DailyTimeRecordSub.am_in)), 0) +
                COALESCE(TIME_TO_SEC(TIMEDIFF(DailyTimeRecordSub.pm_out, DailyTimeRecordSub.pm_in)), 
                  CASE WHEN DailyTimeRecordSub.pm_in IS NOT NULL THEN 7200 ELSE 0 END) +
                COALESCE(TIME_TO_SEC(TIMEDIFF(DailyTimeRecordSub.ot_out, DailyTimeRecordSub.ot_in)), 
                  CASE WHEN DailyTimeRecordSub.ot_in IS NOT NULL THEN 7200 ELSE 0 END)
              ) as totalSeconds
            FROM
              daily_time_record_subs as DailyTimeRecordSub 
            WHERE
              DailyTimeRecordSub.daily_time_record_employee_id = $dtr_employee_id AND
              DailyTimeRecordSub.visible = true AND
              DailyTimeRecordSub.daily_time_record_id = $id
          ) as DailyTimeRecordSub "
        )) ?: array();

        if (!empty($dtr)) {
          foreach ($dtr as &$dtrRecord) {
            $dtrRecord['tardiness_tmp'] = $dtrRecord['tardiness_tmp'] ?? 0;
          }
          unset($dtrRecord);
        }

        if (!empty($get_travel_order) && is_array($dtr)) {
          foreach ($get_travel_order as $travel) {
            $travelId = $travel['OfficialTravelRequest']['id'];
            $etdDate = $travel['OfficialTravelRequest']['etd_date'];
            $etaDate = $travel['OfficialTravelRequest']['eta_date'];
            $approvalStatus = $travel['OfficialTravelRequest']['approval_status'];

            $dateMatched = false;

            foreach ($dtr as &$dtrRecord) {
              $dtrDate = $dtrRecord['date'];
              $dtrRecord['tardiness_tmp'] = round($dtrRecord['tardiness_tmp'] ?? 0, 3);
              // $dtrRecord['tardiness_tmp'] = round(@$dtrRecord['tardiness_tmp'], 3);

              if ($dtrDate >= $etdDate && $dtrDate <= $etaDate) {
                $dateMatched = true;

                $this->DailyTimeRecordSub->id = $dtrRecord['id'];
                $this->DailyTimeRecordSub->saveField('travel_id', $travelId);

                $dtrRecord['travel_id'] = $travelId;
                $dtrRecord['travel_approval_status'] = $approvalStatus;
              }
            }

            // If any DTR date matched this travel order, attach the travel request data to the employee record
            if ($dateMatched) {
              $datas['DailyTimeRecordEmployee'][$key]['OfficialTravelRequest'] = $travel['OfficialTravelRequest'];
              // Also mark the employee row with travel id and approval status so the main DTR table can reflect approval
              $datas['DailyTimeRecordEmployee'][$key]['travel_id'] = $travelId;
              $datas['DailyTimeRecordEmployee'][$key]['travel_approval_status'] = $approvalStatus;
            }
          }
        }

        // debug($dtr);


        // Ensure $dtr is an array before proceeding
        if (!is_array($dtr)) {
            $dtr = array();
        }

        if (!empty($dtr) && is_array($dtr)) {
    // FIX 1: Explicitly initialize global counters to prevent "Undefined variable" fatal crashes
    if (!isset($totalSeconds)) {
        $totalSeconds = 0;
    }
    if (!isset($tardiness)) {
        $tardiness = 0.000;
    }

    // FIX 2: Define the time validation helper as a standard variable/closure safely
    $isTime = function($t) {
        $t = trim((string)$t);
        return preg_match('/^\d{1,2}:\d{2}(?::\d{2})?\s*(?:AM|PM)?$/i', $t);
    };

    foreach ($dtr as $i => $val) {
        $dtr[$i]['tardiness_tmp'] = 0.000;
        $dtr[$i]['hours_worked_tmp'] = null;
        $dtr[$i]['totalHours'] = 0;

        // Treat Saturday and Sunday as non-working days unless marked otherwise.
        $isWeekend = isset($val['day']) && in_array($val['day'], array('Saturday', 'Sunday'));
        $isHoliday = !empty($val['holiday_id']);
        $hasLeave = !empty($val['leave_id']);
        $hasWorkSuspension = !empty($val['work_suspension_id']);
        $hasTravel = !empty($val['travel_id']);

        if ($isWeekend && empty($isHoliday) && empty($hasLeave) && empty($hasWorkSuspension) && empty($hasTravel)) {
            continue;
        }

        if ($isHoliday) {
            $dtr[$i]['hours_worked_tmp'] = '08 hour/s 00 minute/s';
            $dtr[$i]['tardiness_tmp'] = 0.000;
            $dtr[$i]['totalHours'] = 8;
            $totalSeconds += 28800;
            continue;
        }

        if ($hasLeave || $hasWorkSuspension) {
            continue;
        }

        if ($hasTravel) {
            $dtr[$i]['hours_worked_tmp'] = '08 hour/s 00 minute/s';
            $dtr[$i]['tardiness_tmp'] = 0.000;
            $dtr[$i]['totalHours'] = 8;
            $totalSeconds += 28800;
            continue;
        }

        if (!empty($val['remarks'])) {
            $dtr[$i]['hours_worked_tmp'] = '08 hour/s 00 minute/s';
            $dtr[$i]['tardiness_tmp'] = 0.000;
            $dtr[$i]['totalHours'] = 8;
            $totalSeconds += 28800;
            continue;
        }

        $amIn  = isset($val['am_in'])  ? trim($val['am_in'])  : '';
        $amOut = isset($val['am_out']) ? trim($val['am_out']) : '';
        $pmIn  = isset($val['pm_in'])  ? trim($val['pm_in'])  : '';
        $pmOut = isset($val['pm_out']) ? trim($val['pm_out']) : '';
        $otIn  = isset($val['ot_in'])  ? trim($val['ot_in'])  : '';
        $otOut = isset($val['ot_out']) ? trim($val['ot_out']) : '';

        $hasAnyPunch = $isTime($amIn) || $isTime($amOut) || $isTime($pmIn) || $isTime($pmOut) || $isTime($otIn) || $isTime($otOut);

        $punchCount = 0;
        if ($isTime($amIn))  $punchCount++;
        if ($isTime($amOut)) $punchCount++;
        if ($isTime($pmIn))  $punchCount++;
        if ($isTime($pmOut)) $punchCount++;
        if ($isTime($otIn))  $punchCount++;
        if ($isTime($otOut)) $punchCount++;

        // FIX 3: Safe numeric fallback translation if 'totalSeconds' from database is null/string
        $daySeconds = isset($val['totalSeconds']) ? (int)$val['totalSeconds'] : 0;

        if ($hasAnyPunch) {
            $expectedSeconds = 0;
            if ($punchCount == 1) {
                $expectedSeconds = 7200;
            } elseif ($punchCount == 2) {
                $expectedSeconds = 14400;
            } elseif ($punchCount == 3) {
                $expectedSeconds = 21600;
            } elseif ($punchCount == 4) {
                $expectedSeconds = 28800;
            }

            if ($daySeconds <= 0 || ($expectedSeconds > 0 && $daySeconds < $expectedSeconds)) {
                $daySeconds = $expectedSeconds;
            }

            $hasFourMainPunches = $isTime($amIn) && $isTime($amOut) && $isTime($pmIn) && $isTime($pmOut);
            if ($hasFourMainPunches) {
                $daySeconds = 28800;
            }
        }

        if ($daySeconds > 28800) {
            $daySeconds = 28800;
        }

        if ($daySeconds > 0) {
            // FIX 4: Secure safe mathematical calculations matching explicit integers
            $hours = (int)floor($daySeconds / 3600);
            $minutes = (int)floor(($daySeconds % 3600) / 60);
            $dtr[$i]['hours_worked_tmp'] = sprintf('%02d hour/s %02d minute/s', $hours, $minutes);
            $dtr[$i]['totalHours'] = round($daySeconds / 3600, 3);
            $totalSeconds += $daySeconds;
        } else {
            if (!$hasAnyPunch) {
                $dtr[$i]['hours_worked_tmp'] = null;
                $dtr[$i]['tardiness_tmp'] = 1.000;
                $dtr[$i]['totalHours'] = 0;
                $tardiness += 1.000;
                continue;
            }
        }

        // FIX 5: Fallback safety to check if the framework method actually exists on this object scope
        $dayDeduction = 0;
        if (method_exists($this, '_calculateAbsUndFromPunches')) {
            $dayDeduction = $this->_calculateAbsUndFromPunches($amIn, $pmIn);
        }

        if ($daySeconds > 0 && $daySeconds < 28800) {
            $missingMinutes = (int)ceil((28800 - $daySeconds) / 60);
            $dayDeduction += $this->_convertMinutesToAbsUnd($missingMinutes);
        }

        if ($dayDeduction > 0) {
            $dtr[$i]['tardiness_tmp'] = round($dayDeduction, 3);
        }

        $tardiness += floatval($dayDeduction);
    }
}


        // if (!empty($dtr)) {

        //   foreach ($dtr as $i => $val) {
        //     $dtr[$i]['tardiness_tmp'] = 0.000;
        //     $dtr[$i]['hours_worked_tmp'] = null;
        //     $dtr[$i]['totalHours'] = 0;

        //     // Treat Saturday and Sunday as non-working days (no hours) unless marked otherwise.
        //     $isWeekend = isset($val['day']) && in_array($val['day'], array('Saturday', 'Sunday'));
        //     $isHoliday = !empty($val['holiday_id']);
        //     $hasLeave = !empty($val['leave_id']);
        //     $hasWorkSuspension = !empty($val['work_suspension_id']);
        //     $hasTravel = !empty($val['travel_id']);

        //     if ($isWeekend && empty($isHoliday) && empty($hasLeave) && empty($hasWorkSuspension) && empty($hasTravel)) {
        //       continue;
        //     }

        //     if ($isHoliday) {
        //       $dtr[$i]['hours_worked_tmp'] = '08 hour/s 00 minute/s';
        //       $dtr[$i]['tardiness_tmp'] = 0.000;
        //       $dtr[$i]['totalHours'] = 8;
        //       $totalSeconds += 28800;
        //       continue;
        //     }

        //     if ($hasLeave || $hasWorkSuspension) {
        //       continue;
        //     }

        //     if ($hasTravel) {
        //       $dtr[$i]['hours_worked_tmp'] = '08 hour/s 00 minute/s';
        //       $dtr[$i]['tardiness_tmp'] = 0.000;
        //       $dtr[$i]['totalHours'] = 8;
        //       $totalSeconds += 28800;
        //       continue;
        //     }

        //     // If remarks are filled in, treat as full present day (like holiday/travel)
        //     if (!empty($val['remarks'])) {
        //       $dtr[$i]['hours_worked_tmp'] = '08 hour/s 00 minute/s';
        //       $dtr[$i]['tardiness_tmp'] = 0.000;
        //       $dtr[$i]['totalHours'] = 8;
        //       $totalSeconds += 28800;
        //       continue;
        //     }

        //     // Normalize punch values and require a valid time format so remarks or
        //     // stray text won't be treated as punches.
        //     $amIn = isset($val['am_in']) ? trim($val['am_in']) : '';
        //     $amOut = isset($val['am_out']) ? trim($val['am_out']) : '';
        //     $pmIn = isset($val['pm_in']) ? trim($val['pm_in']) : '';
        //     $pmOut = isset($val['pm_out']) ? trim($val['pm_out']) : '';
        //     $otIn = isset($val['ot_in']) ? trim($val['ot_in']) : '';
        //     $otOut = isset($val['ot_out']) ? trim($val['ot_out']) : '';

        //     // Only consider a field a punch if it matches HH:MM or H:MM(:SS) time format.
        //     $isTime = function($t) {
        //       return is_string($t) && preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $t);
        //     };

        //     $hasAnyPunch = $isTime($amIn) || $isTime($amOut) || $isTime($pmIn) || $isTime($pmOut) || $isTime($otIn) || $isTime($otOut);

        //     // Count how many valid time punches exist
        //     $punchCount = 0;
        //     if ($isTime($amIn)) $punchCount++;
        //     if ($isTime($amOut)) $punchCount++;
        //     if ($isTime($pmIn)) $punchCount++;
        //     if ($isTime($pmOut)) $punchCount++;
        //     if ($isTime($otIn)) $punchCount++;
        //     if ($isTime($otOut)) $punchCount++;

        //     $daySeconds = 0;

        //     if ($hasAnyPunch) {
        //       $daySeconds = (int)$val['totalSeconds'];
        //       // If computed seconds are zero, infer hours from punch count:
        //       // 1 punch => 2 hours, 2 punches => 4 hours, 3 punches => 6 hours
        //       if ($daySeconds <= 0) {
        //         if ($punchCount == 1) {
        //           $daySeconds = 7200;  // 2 hours in seconds
        //         } elseif ($punchCount == 2) {
        //           $daySeconds = 14400; // 4 hours
        //         } elseif ($punchCount == 3) {
        //           $daySeconds = 21600; // 6 hours
        //         }
        //       }
        //       // Only assume a full 8-hour day when all four main punches are
        //       // present and valid time formats. This prevents non-time remarks
        //       // from triggering an 8-hour attendance.
        //       if ($daySeconds <= 0 && $isTime($amIn) && $isTime($amOut) && $isTime($pmIn) && $isTime($pmOut)) {
        //         $daySeconds = 28800;
        //       }
        //     }

        //     // Cap any computed total hours to a maximum of 8 hours.
        //     if ($daySeconds > 28800) {
        //       $daySeconds = 28800;
        //     }

        //     if ($daySeconds > 0) {
        //       // Calculate hours and minutes from seconds
        //       $hours = (int)($daySeconds / 3600);
        //       $minutes = (int)(($daySeconds % 3600) / 60);
        //       $dtr[$i]['hours_worked_tmp'] = sprintf('%02d hour/s %02d minute/s', $hours, $minutes);
        //       $dtr[$i]['totalHours'] = round($daySeconds / 3600, 3);
        //       $totalSeconds += $daySeconds;
        //     } else {
        //       // If there are no punches on a normal workday, mark it as absence.
        //       if (!$hasAnyPunch) {
        //         $dtr[$i]['hours_worked_tmp'] = null;
        //         $dtr[$i]['tardiness_tmp'] = 1.000;
        //         $dtr[$i]['totalHours'] = 0;
        //         $tardiness += 1.000;
        //         continue;
        //       }
        //     }

        //     $dayDeduction = $this->_calculateAbsUndFromPunches($amIn, $pmIn);

        //     if ($dayDeduction > 0) {
        //       $dtr[$i]['tardiness_tmp'] = $dayDeduction;
        //     }

        //     $tardiness += floatval($dayDeduction);
        //   }
        // }

        // Mark holiday_id and HolidayManagement name on DTR sub rows (for UI highlighting)
        if (!empty($dtr) && !empty($Holidays)) {
          foreach ($dtr as $i => &$dtrRecord) {
            $recordDate = date('Y-m-d', strtotime($dtrRecord['date']));
            foreach ($Holidays as $h) {
              $hDate = date('Y-m-d', strtotime($h['date']));
              if ($recordDate == $hDate) {
                $dtrRecord['holiday_id'] = $h['id'];
                $dtrRecord['HolidayManagement'] = array('name' => $h['title']);
                break;
              }
            }
          }
          unset($dtrRecord);
        }

        $datas['DailyTimeRecordEmployee'][$key]['DailyTimeRecordSub'] = !empty($dtr) ? $dtr : array();

        $hours = floor($totalSeconds / 3600);
        $minutes = floor(($totalSeconds % 3600) / 60);

        $datas['DailyTimeRecordEmployee'][$key]['hours_worked'] =
          round($totalSeconds / 3600, 3);

        $datas['DailyTimeRecordEmployee'][$key]['tardiness'] = $tardiness;
      }
    }

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $conditions['id'] = $id;

    $this->paginate = array('DailyTimeRecordImport' => array(

      'limit' => 25,

      'page' => $page,

      'conditions' => $conditions

    ));

    $datas['DailyTimeRecordImport'] = Set::extract('{}.DailyTimeRecordImport', $this->paginate('DailyTimeRecordImport'));


    $response = array(

      'ok'        => true,

      'data'      => $datas,

      'paginator' => $this->request->params['paging']['DailyTimeRecordImport'],

      'holidays'  => $Holidays,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }


  public function add()
  {

    $dtr = $this->request->data['DailyTimeRecord'];

    $employee = $this->request->data['DailyTimeRecordEmployee'];

    $dtr['date'] = isset($dtr['date']) ? date('Y-m-d', strtotime($dtr['date'])) : null;

    $dtr['startDate'] = isset($dtr['startDate']) ? date('Y-m-d', strtotime($dtr['startDate'])) : null;

    $dtr['endDate'] = isset($dtr['endDate']) ? date('Y-m-d', strtotime($dtr['endDate'])) : null;

    if ($this->DailyTimeRecord->save($dtr)) {

      $id = $this->DailyTimeRecord->getLastInsertId();

      if (!empty($employee)) {

        foreach ($employee as $key => $data) {

          if ($data['selected']) {

            $employee[$key]['daily_time_record_id'] = $id;

            $this->DailyTimeRecordEmployee->create();

            $this->DailyTimeRecordEmployee->save($employee[$key]);

            $daily_time_record_employee_id = $this->DailyTimeRecordEmployee->getLastInsertId();

            //savings date for cut off

            if (!empty($data['DailyTimeRecordSub'])) {

              foreach ($data['DailyTimeRecordSub'] as $keys => $sub) {

                $employeeData = $this->Employee->findById($data['employee_id']);

                if (@$employeeData['Employee']['on_field'] == 'YES') {

                  if (fdate($sub['date'], 'l') != 'Saturday' && fdate($sub['date'], 'l') != 'Sunday') {

                    // Auto-populated default times removed - allow manual entry
                    $data['DailyTimeRecordSub'][$keys]['am_in'] = '08:00';
                    $data['DailyTimeRecordSub'][$keys]['am_out'] = '12:00';
                    $data['DailyTimeRecordSub'][$keys]['pm_in'] = '13:00';
                    $data['DailyTimeRecordSub'][$keys]['pm_out'] = '17:00';
                    $data['DailyTimeRecordSub'][$keys]['shift'] = 'NORMAL';
                    // $data['DailyTimeRecordSub'][$keys]['hours_worked'] = '08:00:00';
                  }
                }

                $data['DailyTimeRecordSub'][$keys]['day'] = fdate($sub['date'], 'l');

                $data['DailyTimeRecordSub'][$keys]['daily_time_record_id'] = $id;

                $data['DailyTimeRecordSub'][$keys]['daily_time_record_employee_id'] = $daily_time_record_employee_id;
              }

              $this->DailyTimeRecordSub->create();

              $this->DailyTimeRecordSub->saveMany($data['DailyTimeRecordSub']);
            }
          }
        }
      }

      $response = array(

        'ok'  => true,

        'id'  => $this->DailyTimeRecord->getLastInsertId(),

        'msg' => 'Daily Time Record has been saved.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Daily Time Record', 'Add', @$dtr['code']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Daily Time Record cannot be saved this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function edit($id = null)
  {

    $dtr = $this->request->data['DailyTimeRecord'];

    $employee = $this->request->data['DailyTimeRecordEmployee'];

    $dtr['date'] = isset($dtr['date']) ? date('Y-m-d', strtotime($dtr['date'])) : null;

    $dtr['startDate'] = isset($dtr['startDate']) ? date('Y-m-d', strtotime($dtr['startDate'])) : null;

    $dtr['endDate'] = isset($dtr['endDate']) ? date('Y-m-d', strtotime($dtr['endDate'])) : null;

    if ($this->DailyTimeRecord->save($dtr)) {

      $dtr_sub = $this->DailyTimeRecordSub->query("

        SELECT 

          DailyTimeRecordSub.*,

          DailyTimeRecordEmployee.employee_id

        FROM  

          daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN 

          daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

        WHERE 

          DailyTimeRecordEmployee.visible = true AND 

          DailyTimeRecordEmployee.selected = true AND 

          DailyTimeRecordEmployee.daily_time_record_id = $id AND 

          DailyTimeRecordSub.visible = true

      ");

      $this->DailyTimeRecordSub->updateAll(

        array('DailyTimeRecordSub.visible' => 0),

        array('DailyTimeRecordSub.daily_time_record_id' => $id)

      );

      $this->DailyTimeRecordEmployee->updateAll(

        array('DailyTimeRecordEmployee.visible' => 0),

        array('DailyTimeRecordEmployee.daily_time_record_id' => $id)

      );

      if (!empty($employee)) {

        foreach ($employee as $key => $data) {

          if ($data['selected']) {

            $employee_id = $data['employee_id'];

            $employee[$key]['daily_time_record_id'] = $id;

            $this->DailyTimeRecordEmployee->create();

            $this->DailyTimeRecordEmployee->save($employee[$key]);

            $daily_time_record_employee_id = $this->DailyTimeRecordEmployee->getLastInsertId();

            //savings date for cut off

            if (!empty($data['DailyTimeRecordSub'])) {

              foreach ($data['DailyTimeRecordSub'] as $keys => $sub) {

                $employeeData = $this->Employee->findById($data['employee_id']);

                if (@$employeeData['Employee']['on_field'] == 'YES') {

                  if (fdate($sub['date'], 'l') != 'Saturday' && fdate($sub['date'], 'l') != 'Sunday') {

                    // Auto-populated default times removed - allow manual entry
                    // $data['DailyTimeRecordSub'][$keys]['am_in'] = '08:00';
                    // $data['DailyTimeRecordSub'][$keys]['am_out'] = '12:00';
                    // $data['DailyTimeRecordSub'][$keys]['pm_in'] = '13:00';
                    // $data['DailyTimeRecordSub'][$keys]['pm_out'] = '17:00';
                    $data['DailyTimeRecordSub'][$keys]['shift'] = 'NORMAL';
                    // $data['DailyTimeRecordSub'][$keys]['hours_worked'] = '08:00:00';
                  }
                }

                $data['DailyTimeRecordSub'][$keys]['day'] = fdate($sub['date'], 'l');

                $data['DailyTimeRecordSub'][$keys]['daily_time_record_id'] = $id;

                $data['DailyTimeRecordSub'][$keys]['daily_time_record_employee_id'] = $daily_time_record_employee_id;

                if (!empty($dtr_sub)) {

                  foreach ($dtr_sub as $index => $value) {

                    if ($value['DailyTimeRecordEmployee']['employee_id'] == $employee_id && $value['DailyTimeRecordSub']['date'] == $data['DailyTimeRecordSub'][$keys]['date']) {

                      $data['DailyTimeRecordSub'][$keys]['am_in'] = $value['DailyTimeRecordSub']['am_in'];

                      $data['DailyTimeRecordSub'][$keys]['am_out'] = $value['DailyTimeRecordSub']['am_out'];

                      $data['DailyTimeRecordSub'][$keys]['pm_in'] = $value['DailyTimeRecordSub']['pm_in'];

                      $data['DailyTimeRecordSub'][$keys]['pm_out'] = $value['DailyTimeRecordSub']['pm_out'];

                      $data['DailyTimeRecordSub'][$keys]['ot_in'] = $value['DailyTimeRecordSub']['ot_in'];

                      $data['DailyTimeRecordSub'][$keys]['ot_out'] = $value['DailyTimeRecordSub']['ot_out'];

                      $data['DailyTimeRecordSub'][$keys]['hours_worked'] = $value['DailyTimeRecordSub']['hours_worked'];

                      $data['DailyTimeRecordSub'][$keys]['tardiness'] = $value['DailyTimeRecordSub']['tardiness'];

                      $data['DailyTimeRecordSub'][$keys]['tardiness_m'] = $value['DailyTimeRecordSub']['tardiness_m'];

                      $data['DailyTimeRecordSub'][$keys]['leave_id'] = $value['DailyTimeRecordSub']['leave_id'];
                    }
                  }
                }
              }

              $this->DailyTimeRecordSub->create();

              $this->DailyTimeRecordSub->saveMany($data['DailyTimeRecordSub']);
            }
          }
        }
      }

      $response = array(

        'ok'   => true,

        'id'   => $id,

        'msg'  => 'Daily Time Record has been updated.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Daily Time Record', 'Edit', @$dtr['code']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'DailyTimeRecord cannot be saved this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    $main = $this->DailyTimeRecord->findById($id);

    if ($this->DailyTimeRecord->hide($id)) {

      $this->DailyTimeRecordSub->updateAll(

        array('DailyTimeRecordSub.visible' => 0),

        array('DailyTimeRecordSub.daily_time_record_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'data' => $id,

        'msg'  => 'Daily Time Record has been deleted.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Daily Time Record', 'Delete', @$main['DailyTimeRecord']['code']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

        'msg'  => 'DailyTimeRecord cannot be deleted this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_sync($id = null)
  {

    $update = Set::extract('{}.DailyTimeRecordImport', $this->DailyTimeRecordImport->query("

      SELECT 

        DailyTimeRecordImport.*

      FROM

        daily_time_record_imports as DailyTimeRecordImport

      WHERE 

        DailyTimeRecordImport.visible = true AND

        DailyTimeRecordImport.daily_time_record_id = $id

    "));

    if (!empty($update)) {

      foreach ($update as $key => $value) {

        $employee_id = $value['employee_id'];

        $date = $value['date'];

        $am_in = isset($value['am_in']) && $value['am_in'] != 'NULL' ? fdate($value['am_in'], 'H:i') : NULL;

        $am_out = isset($value['am_out']) && $value['am_out'] != 'NULL' ? fdate($value['am_out'], 'H:i') : NULL;

        $pm_in = isset($value['pm_in']) && $value['pm_in'] != 'NULL' ? fdate($value['pm_in'], 'H:i') : NULL;

        $pm_out = isset($value['pm_out']) && $value['pm_out'] != 'NULL' ? fdate($value['pm_out'], 'H:i') : NULL;

        $ot_in = isset($value['ot_in']) && $value['ot_in'] != 'NULL' ? fdate($value['ot_in'], 'H:iA') : NULL;

        $ot_out = isset($value['ot_out']) && $value['ot_out'] != 'NULL' ? fdate($value['ot_out'], 'H:i') : NULL;

        $employeeData = $this->Employee->findById($value['employee_id']);

        $query = $this->DailyTimeRecordSub->query("

          UPDATE

            daily_time_record_subs as DailyTimeRecordSub LEFT JOIN

            daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

          SET

            DailyTimeRecordSub.am_in = '$am_in',

            DailyTimeRecordSub.am_out = '$am_out',

            DailyTimeRecordSub.pm_in = '$pm_in',

            DailyTimeRecordSub.pm_out = '$pm_out',

            DailyTimeRecordSub.ot_in = '$ot_in',

            DailyTimeRecordSub.ot_out = '$ot_out'

          WHERE 

            DailyTimeRecordEmployee.visible = true AND

            DailyTimeRecordSub.visible = true AND

            DailyTimeRecordSub.daily_time_record_id = $id AND

            DailyTimeRecordEmployee.employee_id = $employee_id AND

            DailyTimeRecordSub.date = '$date'

        ");
      }
    }

    $query = $this->DailyTimeRecordSub->query("

      UPDATE

        daily_time_record_imports as DailyTimeRecordImport

      SET

        DailyTimeRecordImport.visible = 0

      WHERE 

        DailyTimeRecordImport.visible = true AND

        DailyTimeRecordImport.daily_time_record_id = $id
    
    ");

    // After syncing, recompute DTR with remarks-based logic
    // This ensures records with remarks show 8 hours + 0 absence
    $this->DailyTimeRecordSub->query("

      UPDATE daily_time_record_subs

      SET 

        hours_worked = 8,

        tardiness = 0

      WHERE 

        daily_time_record_id = $id AND

        remarks IS NOT NULL AND

        remarks != '' AND

        visible = 1

    ");

    $response = array(

      'ok'   => true,

      'data' => $id,

      'msg'  => 'Daily Time Record has been synced and attendance recalculated.',

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }
  public function api_sync_logs($id = null)
  {
    // Recompute DTR with remarks-based logic
    // This ensures records with remarks show 8 hours + 0 absence
    $this->DailyTimeRecordSub->query("

      UPDATE daily_time_record_subs

      SET 

        hours_worked = 8,

        tardiness = 0

      WHERE 

        daily_time_record_id = $id AND

        remarks IS NOT NULL AND

        remarks != '' AND

        visible = 1

    ");

    $response = array(

      'ok'   => true,

      'data' => $id,

      'msg'  => 'Daily Time Record logs have been synced and attendance recalculated.',

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  protected function _saveTotalTardinessForEmployee($dailyTimeRecordEmployeeId)
  {
    $dailyTimeRecordEmployeeId = (int)$dailyTimeRecordEmployeeId;
    if (!$dailyTimeRecordEmployeeId) {
      return 0;
    }

    $result = $this->DailyTimeRecordSub->query(
      "SELECT IFNULL(SUM(DailyTimeRecordSub.tardiness), 0) AS total_tardiness " .
      "FROM daily_time_record_subs AS DailyTimeRecordSub " .
      "WHERE DailyTimeRecordSub.daily_time_record_employee_id = {$dailyTimeRecordEmployeeId} " .
      "AND DailyTimeRecordSub.visible = 1"
    );

    $totalTardiness = isset($result[0][0]['total_tardiness']) ? floatval($result[0][0]['total_tardiness']) : 0.0;

    // Ensure a stable decimal notation when embedding into SQL
    $value = str_replace(',', '.', (string)$totalTardiness);

    $this->DailyTimeRecordEmployee->query(
      "UPDATE daily_time_record_employees " .
      "SET total_tardiness = {$value} " .
      "WHERE id = {$dailyTimeRecordEmployeeId}"
    );

    return $totalTardiness;
  }

  public function api_approved_all($id)
  {

    $main = $this->DailyTimeRecord->findById($id);

    $dtrs = $this->request->data;

    if (!empty($dtrs)) {

      foreach ($dtrs as $key => $value) {

        $daily_time_record_employee_id = @$value['daily_time_record_employee_id'];

        $approved_by_id = $this->Session->read('Auth.User.id');

        $this->DailyTimeRecordEmployee->create();

        // If the client posted a precomputed tardiness for this employee, save it directly.
        $postedTardiness = isset($value['tardiness']) ? $value['tardiness'] : null;
        if ($postedTardiness !== null) {
          $t = str_replace(',', '.', (string)floatval($postedTardiness));
          $this->DailyTimeRecordEmployee->query(
            "UPDATE daily_time_record_employees AS DailyTimeRecordEmployee " .
            "SET DailyTimeRecordEmployee.approved_by_id = $approved_by_id, DailyTimeRecordEmployee.total_tardiness = {$t} " .
            "WHERE DailyTimeRecordEmployee.id = {$daily_time_record_employee_id}"
          );
        } else {
          $this->DailyTimeRecordEmployee->query(
            "UPDATE daily_time_record_employees as DailyTimeRecordEmployee " .
            "SET DailyTimeRecordEmployee.approved_by_id = $approved_by_id " .
            "WHERE DailyTimeRecordEmployee.id = $daily_time_record_employee_id"
          );

          $this->_saveTotalTardinessForEmployee($daily_time_record_employee_id);
        }
      }
    }

      // Bulk-update total_tardiness for all employees in this DTR (saves the SUM of subs)
      $this->DailyTimeRecordEmployee->query(
        "UPDATE daily_time_record_employees e " .
        "LEFT JOIN (" .
        "  SELECT daily_time_record_employee_id, IFNULL(SUM(tardiness),0) AS total_tardiness " .
        "  FROM daily_time_record_subs " .
        "  WHERE visible = 1 " .
        "  GROUP BY daily_time_record_employee_id" .
        ") s ON s.daily_time_record_employee_id = e.id " .
        "SET e.total_tardiness = CASE WHEN s.daily_time_record_employee_id IS NULL THEN e.total_tardiness ELSE s.total_tardiness END " .
        "WHERE e.daily_time_record_id = {$id}"
      );

      // Reapply any client-posted tardiness values to ensure they fully replace existing totals
      if (!empty($dtrs)) {
        foreach ($dtrs as $key => $value) {
          $daily_time_record_employee_id = @$value['daily_time_record_employee_id'];
          $postedTardiness = isset($value['tardiness']) ? $value['tardiness'] : null;
          if ($postedTardiness !== null) {
            $t = str_replace(',', '.', (string)floatval($postedTardiness));
            // Debug: log before/after values to help trace unexpected additions
            $before = $this->DailyTimeRecordEmployee->query(
              "SELECT total_tardiness FROM daily_time_record_employees WHERE id = {$daily_time_record_employee_id} LIMIT 1"
            );
            $beforeVal = isset($before[0][0]['total_tardiness']) ? $before[0][0]['total_tardiness'] : 'NULL';
            error_log("DTR_REAPPLY_DEBUG before id={$daily_time_record_employee_id} total_tardiness={$beforeVal} posted={$t}");

            $this->DailyTimeRecordEmployee->query(
              "UPDATE daily_time_record_employees AS DailyTimeRecordEmployee " .
              "SET DailyTimeRecordEmployee.total_tardiness = {$t} " .
              "WHERE DailyTimeRecordEmployee.id = {$daily_time_record_employee_id}"
            );

            $after = $this->DailyTimeRecordEmployee->query(
              "SELECT total_tardiness FROM daily_time_record_employees WHERE id = {$daily_time_record_employee_id} LIMIT 1"
            );
            $afterVal = isset($after[0][0]['total_tardiness']) ? $after[0][0]['total_tardiness'] : 'NULL';
            error_log("DTR_REAPPLY_DEBUG after id={$daily_time_record_employee_id} total_tardiness={$afterVal}");
          }
        }
      }

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Daily Time Record', 'Approved', $main['DailyTimeRecord']['code']);

    $response = array(

      'ok' => true,

      'msg' => 'Daily Time Record has been approved'

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_approved($id)
  {

    $data['id'] = $id;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $main = $this->DailyTimeRecordEmployee->findById($id);

    $dtr_id = $main['DailyTimeRecordEmployee']['daily_time_record_id'];

    // If the client sent a tardiness value, persist it to total_tardiness as well.
    if (isset($this->request->data['tardiness'])) {
      $posted = str_replace(',', '.', (string)floatval($this->request->data['tardiness']));
      $data['total_tardiness'] = $posted;
    }

    if ($this->DailyTimeRecordEmployee->save($data)) {
      if (isset($this->request->data['tardiness'])) {
        $before = $this->DailyTimeRecordEmployee->query("SELECT total_tardiness FROM daily_time_record_employees WHERE id = {$id} LIMIT 1");
        $beforeVal = isset($before[0][0]['total_tardiness']) ? $before[0][0]['total_tardiness'] : 'NULL';
        error_log("DTR_SINGLE_APPROVE_DEBUG before id={$id} total_tardiness={$beforeVal} posted={$data['total_tardiness']}");
        $after = $this->DailyTimeRecordEmployee->query("SELECT total_tardiness FROM daily_time_record_employees WHERE id = {$id} LIMIT 1");
        $afterVal = isset($after[0][0]['total_tardiness']) ? $after[0][0]['total_tardiness'] : 'NULL';
        error_log("DTR_SINGLE_APPROVE_DEBUG after id={$id} total_tardiness={$afterVal}");
      }
      // If no posted value, recompute and save from subs as a fallback.
      if (!isset($this->request->data['tardiness'])) {
        $this->_saveTotalTardinessForEmployee($id);
      }

      $response = array(

        'ok' => true,

        'msg' => 'Daily Time Record has been approved'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Daily Time Record', 'Approved', $main['DailyTimeRecordEmployee']['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'     => 'Daily Time Record cant be approve this time'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_change_type()
  {

    $type = $this->request->data['type'];

    $this->User->query("

      UPDATE settings SET value = '$type' WHERE id = 24

    ");

    $response = array(

      'ok'   => true,

      'msg'  => 'Type has been set.'

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
  
  public function api_compute($id = null) {
    $id = (int)$id;

    // Fixed shift: 08:00-12:00 (AM), 13:00-17:00 (PM). Break 12:00-13:00.
    // Seconds: 08:00=28800, 12:00=43200, 13:00=46800, 17:00=61200
    $amSeconds = "IFNULL(GREATEST(
        LEAST(TIME_TO_SEC(DailyTimeRecordSub.am_out), 43200) -
        GREATEST(TIME_TO_SEC(DailyTimeRecordSub.am_in), 28800), 0), 0)";

    $pmSeconds = "IFNULL(GREATEST(
        LEAST(TIME_TO_SEC(DailyTimeRecordSub.pm_out), 61200) -
        GREATEST(TIME_TO_SEC(DailyTimeRecordSub.pm_in), 46800), 0), 0)";

    $sql = "
      UPDATE
        daily_time_records AS DailyTimeRecord
        INNER JOIN daily_time_record_employees AS DailyTimeRecordEmployee
          ON DailyTimeRecordEmployee.daily_time_record_id = DailyTimeRecord.id
        INNER JOIN daily_time_record_subs AS DailyTimeRecordSub
          ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id
      SET
        DailyTimeRecordSub.hours_worked = SEC_TO_TIME($amSeconds + $pmSeconds),

        DailyTimeRecordSub.tardiness = (
          CASE
            WHEN DailyTimeRecordSub.shift = 'NORMAL'
            AND DailyTimeRecordSub.leave_id IS NULL
            AND DailyTimeRecordSub.holiday_id IS NULL
            THEN 480 - (($amSeconds + $pmSeconds) / 60)
            ELSE 0
          END
        ),

        DailyTimeRecordSub.tardiness_m = (
          CASE
            WHEN DailyTimeRecordSub.day = 'Monday'
            AND DailyTimeRecordSub.shift = 'NORMAL'
            AND DailyTimeRecordSub.leave_id IS NULL
            AND DailyTimeRecordSub.holiday_id IS NULL
            THEN GREATEST(IFNULL((TIME_TO_SEC(DailyTimeRecordSub.am_in) - 28800) / 60, 0), 0)
            ELSE 0
          END
        )
      WHERE
        DailyTimeRecord.visible = true
        AND DailyTimeRecordSub.visible = true
        AND DailyTimeRecordEmployee.visible = true
        AND DailyTimeRecordEmployee.selected = true
        AND DailyTimeRecord.id = $id
    ";

    $dataSource = $this->DailyTimeRecord->getDataSource();
    $dataSource->begin();

    if ($this->DailyTimeRecord->query($sql) === false) {
      $dataSource->rollback();
      return $this->respond(array(
        'ok'  => false,
        'msg' => 'Unable to compute daily time records.'
      ));
    }

    $dataSource->commit();

    $this->set(array(
      'response' => array(
        'ok'   => true,
        'data' => $id,
        'msg'  => 'Daily Time Record has been computed.'
      ),
      '_serialize' => 'response'
    ));
  }

  public function api_in_out($id = null)
  {

    $data = $this->request->data;

    // $time = date('H:i');

    $time = fdate($data['time'], 'H:i');

    $dtr_id = $data['id'];

    if ($data['type'] == 'am_in') {

      $this->DailyTimeRecordSub->save(array(

        'id'    => $dtr_id,

        'am_in' => $time

      ));
    } elseif ($data['type'] == 'am_out') {

      $this->DailyTimeRecordSub->save(array(

        'id'     => $dtr_id,

        'am_out' => $time

      ));
    } elseif ($data['type'] == 'pm_in') {

      $this->DailyTimeRecordSub->save(array(

        'id'    => $dtr_id,

        'pm_in' => $time

      ));
    } elseif ($data['type'] == 'pm_out') {

      $this->DailyTimeRecordSub->save(array(

        'id'     => $dtr_id,

        'pm_out' => $time

      ));
    }

    $real = $this->DailyTimeRecordRealTime->find('first', array(

      'conditions' => array(

        'DailyTimeRecordRealTime.visible' => true,

        'DailyTimeRecordRealTime.date' => date('Y-m-d'),

        'DailyTimeRecordRealTime.employee_id' => $data['employee_id']

      ),

    ));

    $dtr_id = !empty($real) ? $real['DailyTimeRecordRealTime']['id'] : null;

    //INSERT DATA TO real_times TABLE

    //REMOVE EMP- AND LEADING ZEROS

    $employee_number = preg_replace('/^EMP-0*(\d+)$/', '$1', $data['employee_number']);

    $this->RealTime->create();

    $this->RealTime->save(array(

      'employee_number' => $employee_number,

      'attendance' => date('Y-m-d') . ' ' . $time,

      'visible' => 1

    ));

    //END 

    $address = null;
    // var_dump(getHostByName(php_uname('n')));

    if (is_null($dtr_id)) {

      if ($data['type'] == 'am_in') {

        $this->DailyTimeRecordRealTime->create();

        $this->DailyTimeRecordRealTime->save(array(

          'id' => $dtr_id,

          'employee_id' => $data['employee_id'],

          'date' => date('Y-m-d'),

          'am_in' => $time,

          'address' => $address

        ));
      } elseif ($data['type'] == 'am_out') {

        $this->DailyTimeRecordRealTime->create();

        $this->DailyTimeRecordRealTime->save(array(

          'id' => $dtr_id,

          'employee_id' => $data['employee_id'],

          'date' => date('Y-m-d'),

          'am_out' => $time,

          'address' => $address

        ));
      } elseif ($data['type'] == 'pm_in') {

        $this->DailyTimeRecordRealTime->create();

        $this->DailyTimeRecordRealTime->save(array(

          'id' => $dtr_id,

          'employee_id' => $data['employee_id'],

          'date' => date('Y-m-d'),

          'pm_in' => $time,

          'address' => $address

        ));
      } elseif ($data['type'] == 'pm_out') {

        $this->DailyTimeRecordRealTime->create();

        $this->DailyTimeRecordRealTime->save(array(

          'id' => $dtr_id,

          'employee_id' => $data['employee_id'],

          'date' => date('Y-m-d'),

          'pm_out' => $time,

          'address' => $address

        ));
      }
    } else {

      if ($data['type'] == 'am_in') {

        if (is_null($real['DailyTimeRecordRealTime']['am_in'])) {

          $this->DailyTimeRecordRealTime->create();

          $this->DailyTimeRecordRealTime->save(array(

            'id' => $dtr_id,

            'am_in' => $time,

            'address' => $address

          ));
        }
      } elseif ($data['type'] == 'am_out') {

        if (is_null($real['DailyTimeRecordRealTime']['am_out'])) {

          $this->DailyTimeRecordRealTime->create();

          $this->DailyTimeRecordRealTime->save(array(

            'id' => $dtr_id,

            'am_out' => $time,

            'address' => $address

          ));
        }
      } elseif ($data['type'] == 'pm_in') {

        if (is_null($real['DailyTimeRecordRealTime']['pm_in'])) {

          $this->DailyTimeRecordRealTime->create();

          $this->DailyTimeRecordRealTime->save(array(

            'id' => $dtr_id,

            'pm_in' => $time,

            'address' => $address

          ));
        }
      } elseif ($data['type'] == 'pm_out') {

        if (is_null($real['DailyTimeRecordRealTime']['pm_out'])) {

          $this->DailyTimeRecordRealTime->create();

          $this->DailyTimeRecordRealTime->save(array(

            'id' => $dtr_id,

            'pm_out' => $time,

            'address' => $address

          ));
        }
      }
    }

    $response = array(

      'ok'   => true,

      'data' => $data,

      'msg'  => 'Successfully timed '

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_remove_import($id = null)
  {

    $main = $this->DailyTimeRecordImport->findById($id);

    if ($this->DailyTimeRecordImport->hide($id)) {

      $response = array(

        'ok'   => true,

        'data' => $id,

        'msg'  => 'Imported DTR has been deleted.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Daily Time Record Import', 'Delete', @$main['DailyTimeRecordImport']['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

        'msg'  => 'Daily Time Record cannot be deleted this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }
}
