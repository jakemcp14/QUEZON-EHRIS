<?php 
class SelfDailyTimeRecordsController extends AppController {
  
  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'Leave',

    'DailyTimeRecord',

    'DailyTimeRecordSub',

    'DailyTimeRecordEmployee',

    'DailyTimeRecordImport'

  );

  public function beforeFilter () {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  protected function _convertMinutesToLeaveCredit($minutes) {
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

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(DailyTimeRecord.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(DailyTimeRecord.date) >= '$start' AND DATE(DailyTimeRecord.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }
    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND DailyTimeRecordEmployee.employee_id = '$employeeId'"; 

    $this->paginate = array('DailyTimeRecord' => array(

      'limit' => 25,

      'page' => $page,

      'conditions' => $conditions,

      'extra' => array('type' => 'self-dtr')

    ));

    $tmpData = $this->paginate('DailyTimeRecord');
    
    $late_and_undertime = 0;
    
    // transform data

    $records = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $dtr = $data['DailyTimeRecord'];
        
        $records[] = array(

          'id'            => $dtr['id'],

          'code'          => $dtr['code'], 

          'type'          => @$data['EmploymentStatus']['name'],

          'period'        => $dtr['period'], 

          'month'         => fdate($dtr['month'],'F'),

          'date'          => fdate($dtr['date'],'m/d/Y'),

          'startDate'     => fdate($dtr['startDate'],'m/d/Y'),

          'endDate'       => fdate($dtr['endDate'],'m/d/Y')

        );

      }

    }
    
    $response = array(

      'ok'        => true,

      'data'      => $records,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['DailyTimeRecord']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function view($id = null) {

    // default conditions

    $conditions = array();

    $conditions['DailyTimeRecord.visible'] = true;

    $conditions['DailyTimeRecord.id'] = $id;
    
    $year = date('Y');;

    // load data

    $datas = $this->DailyTimeRecord->find('first',array(

      'contain'   => array(

        'PlantillaOffice',  

        'EmploymentStatus',  

        'DailyTimeRecordEmployee' => array(

          'conditions' => array(

            'DailyTimeRecordEmployee.visible'=> true,

            'DailyTimeRecordEmployee.selected'=> true,

            'DailyTimeRecordEmployee.employee_id'=> $this->Session->read('Auth.User.employeeId')

          ),

          'order' => array(

            'DailyTimeRecordEmployee.full_name' => 'ASC',

          ),

        ),

      ),

      'conditions'=> $conditions,

      'order' => array(

        'DailyTimeRecord.date' => 'DESC',

      ) 

    ));

    // $datas['DailyTimeRecord']['month'] = isset($datas['DailyTimeRecord']['month']) ? fdate($datas['DailyTimeRecord']['month'],'F') : null;

    $datas['DailyTimeRecord']['date'] = isset($datas['DailyTimeRecord']['date']) ? fdate($datas['DailyTimeRecord']['date'],'m/d/Y') : null;

    $datas['DailyTimeRecord']['startDate'] = isset($datas['DailyTimeRecord']['startDate']) ? fdate($datas['DailyTimeRecord']['startDate'],'m/d/Y') : null;

    $datas['DailyTimeRecord']['endDate'] = isset($datas['DailyTimeRecord']['endDate']) ? fdate($datas['DailyTimeRecord']['endDate'],'m/d/Y') : null;
    
    // Leave deduction is computed directly from total tardiness/undertime minutes.
    // 480 minutes = 1 leave credit.
    $holidays = array();

    $holidays = array(
      array(
        'id' => 1,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-01-01')),
        'title' => 'New Years Day',
        'details' => 'N/A'),
      array(
        'id' => 2,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-04-09')),
        'title' => 'Araw ng Kagitingan',
        'details' => 'N/A'),
      array(
        'id' => 3,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-04-13')),
        'title' => 'Maundy Thursday',
        'details' => 'N/A'),
      array(
        'id' => 4,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-04-14')),
        'title' => 'Good Friday',
        'details' => 'N/A'),
      array(
        'id' => 5,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-05-01')),
        'title' => 'Labor Day',
        'details' => 'N/A'),
      array(
        'id' => 6,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-06-12')),
        'title' => 'Independence Day',
        'details' => 'N/A'),
      array(
        'id' => 7,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-08-28')),
        'title' => 'National Heroes Day',
        'details' => 'N/A'),
      array(
        'id' => 8,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-11-30')),
        'title' => 'Bonifacio Day',
        'details' => 'N/A'),
      array(
        'id' => 9,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-12-30')),
        'title' => 'Rizal Day',
        'details' => 'N/A'),
      array(
        'id' => 10,
        'typeId' => 'regular',
        'date' => date('m/d/Y',strtotime($year.'-12-25')),
        'title' => 'Christmas Day',
        'details' => 'N/A'),
      array(
        'id' => 11,
        'typeId' => 'special (non-working)',
        'date' => date('m/d/Y',strtotime($year.'-01-28')),
        'title' => 'Chinese New Year',
        'details' => 'N/A'),
      array(
        'id' => 12,
        'typeId' => 'special (non-working)',
        'date' => date('m/d/Y',strtotime($year.'-02-25')),
        'title' => 'EDSA People Power Revolution Anniversary',
        'details' => 'N/A'),
      array(
        'id' => 13,
        'typeId' => 'special (non-working)',
        'date' => date('m/d/Y',strtotime($year.'-04-15')),
        'title' => 'Black Saturday',
        'details' => 'N/A'),
      array(
        'id' => 14,
        'typeId' => 'special (non-working)',
        'date' => date('m/d/Y',strtotime($year.'-08-21')),
        'title' => 'Ninoy Aquino Day',
        'details' => 'N/A'),
      array(
        'id' => 15,
        'typeId' => 'special (non-working)',
        'date' => date('m/d/Y',strtotime($year.'-11-01')),
        'title' => 'All Saints Day',
        'details' => 'N/A'),
      array(
        'id' => 16,
        'typeId' => 'special (non-working)',
        'date' => date('m/d/Y',strtotime($year.'-05-28')),
        'title' => 'Last Day of the Year',
        'details' => 'N/A'),
      array(
        'id' => 17,
        'typeId' => 'special (non-working)',
        'date' => date('m/d/Y',strtotime($year.'-05-27')),
        'title' => 'Additional special (non-working) day',
        'details' => 'N/A')
    );

    $Holidays = array();

    foreach($holidays as $tmpHolidays){

      if($tmpHolidays['date'] >= $datas['DailyTimeRecord']['startDate'] && $tmpHolidays['date'] <= $datas['DailyTimeRecord']['endDate']){ 

        $Holidays[] = $tmpHolidays;

      }

    }

    if(!empty($datas['DailyTimeRecordEmployee'])){

      foreach ($datas['DailyTimeRecordEmployee'] as $key => $value) {

        $totalHours = 0;

        $tardiness = 0;

        $dtr_employee_id = $value['id'];

        $dtr = Set::extract('{}.DailyTimeRecordSub',$this->DailyTimeRecordSub->query("SELECT * FROM(

          SELECT

            DailyTimeRecordSub.*,

            TIME_FORMAT(DailyTimeRecordSub.am_in, '%h:%i%p') as am_in_tmp,

            TIME_FORMAT(DailyTimeRecordSub.am_out, '%h:%i%p') as am_out_tmp,

            TIME_FORMAT(DailyTimeRecordSub.pm_in, '%h:%i%p') as pm_in_tmp,

            TIME_FORMAT(DailyTimeRecordSub.pm_out, '%h:%i%p') as pm_out_tmp,

            TIME_FORMAT(DailyTimeRecordSub.ot_in, '%h:%i%p') as ot_in_tmp,

            TIME_FORMAT(DailyTimeRecordSub.ot_out, '%h:%i%p') as ot_out_tmp,

            (CASE WHEN TIME_FORMAT(DailyTimeRecordSub.hours_worked, '%H') > 0 OR TIME_FORMAT(DailyTimeRecordSub.hours_worked,'%i') > 0  THEN TIME_FORMAT(DailyTimeRecordSub.hours_worked, '%H hour/s %i minute/s') ELSE NULL END) as hours_worked_tmp,

            ((TIME_TO_SEC(DailyTimeRecordSub.hours_worked) / 60) / 60) / 8 as totalHours

          FROM

            daily_time_record_subs as DailyTimeRecordSub 

          WHERE

            DailyTimeRecordSub.daily_time_record_employee_id = $dtr_employee_id AND

            DailyTimeRecordSub.visible = true AND

            DailyTimeRecordSub.daily_time_record_id = $id

        ) as DailyTimeRecordSub "));

        
        // debug($dtr);
        if(!empty($dtr)){

          foreach ($dtr as $i => $val) {
            
            $weekend = $val['tardiness'] > 0 ? $val['tardiness'] : 0;
            
            $monday = $val['tardiness_m'] > 0 ? $val['tardiness_m'] : 0;

            $undertime = $val['undertime'] > 0 ? $val['undertime'] : 0;

            $tardi = floatval($weekend) + floatval($monday) + floatval($undertime);

            $dayDeduction = 0;
            if ($tardi > 0) {
              $dayDeduction = $this->_convertMinutesToLeaveCredit($tardi);
            }

            if($dayDeduction > 0){

              $dtr[$i]['tardiness_tmp'] = $dayDeduction;

            }

            $totalHours += floatval($val['totalHours']);
            
            $tardiness += floatval($dayDeduction);

          }

        }

        $datas['DailyTimeRecordEmployee'][$key]['DailyTimeRecordSub'] = !empty($dtr) ? $dtr : array();

        $datas['DailyTimeRecordEmployee'][$key]['hours_worked'] = $totalHours;

        $datas['DailyTimeRecordEmployee'][$key]['tardiness'] = $tardiness;

      }

    }

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditions['id'] = $id;

    $this->paginate = array('DailyTimeRecordImport' => array(

      'limit' => 25,

      'page' => $page,

      'conditions' => $conditions

    ));

    $datas['DailyTimeRecordImport'] = Set::extract('{}.DailyTimeRecordImport',$this->paginate('DailyTimeRecordImport'));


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

}
  


