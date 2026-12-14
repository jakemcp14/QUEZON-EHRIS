<?php
class DailyTimeRecordSubsController extends AppController {
  
  public function beforeFilter() {
 
    parent::beforeFilter();
 
    $this->RequestHandler->ext = 'json';
 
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

  protected function _formatDailyTimeRecordSubDisplay($data) {
    if (empty($data['DailyTimeRecordSub'])) {
      return $data;
    }

    $sub = $data['DailyTimeRecordSub'];

    $sub['am_in_tmp'] = isset($sub['am_in']) && $sub['am_in'] != 'NULL' ? fdate($sub['am_in'], 'h:iA') : null;
    $sub['am_out_tmp'] = isset($sub['am_out']) && $sub['am_out'] != 'NULL' ? fdate($sub['am_out'], 'h:iA') : null;
    $sub['pm_in_tmp'] = isset($sub['pm_in']) && $sub['pm_in'] != 'NULL' ? fdate($sub['pm_in'], 'h:iA') : null;
    $sub['pm_out_tmp'] = isset($sub['pm_out']) && $sub['pm_out'] != 'NULL' ? fdate($sub['pm_out'], 'h:iA') : null;
    $sub['ot_in_tmp'] = isset($sub['ot_in']) && $sub['ot_in'] != 'NULL' ? fdate($sub['ot_in'], 'h:iA') : null;
    $sub['ot_out_tmp'] = isset($sub['ot_out']) && $sub['ot_out'] != 'NULL' ? fdate($sub['ot_out'], 'h:iA') : null;

    $sub['hours_worked_tmp'] = null;
    $sub['tardiness_tmp'] = 0.000;

    $validTime = function ($value) {
      return isset($value) && $value !== '' && $value !== 'NULL' && strtotime($value) !== false;
    };

    $hasPunch = false;
    foreach (array('am_in', 'am_out', 'pm_in', 'pm_out', 'ot_in', 'ot_out') as $field) {
      if ($validTime(isset($sub[$field]) ? $sub[$field] : null)) {
        $hasPunch = true;
        break;
      }
    }

    $daySeconds = 0;
    if (isset($sub['hours_worked']) && $sub['hours_worked'] !== '') {
      if (is_numeric($sub['hours_worked'])) {
        $daySeconds = (int)round(floatval($sub['hours_worked']) * 3600);
      } elseif ($validTime($sub['hours_worked'])) {
        $daySeconds = strtotime($sub['hours_worked']) - strtotime('TODAY');
      }
    }

    $punchCount = 0;
    foreach (array('am_in', 'am_out', 'pm_in', 'pm_out', 'ot_in', 'ot_out') as $field) {
      if ($validTime(isset($sub[$field]) ? $sub[$field] : null)) {
        $punchCount++;
      }
    }

    if ($daySeconds <= 0 && $hasPunch) {
      $daySeconds = 0;
      $pairs = array(
        array('am_in', 'am_out'),
        array('pm_in', 'pm_out'),
        array('ot_in', 'ot_out'),
      );
      foreach ($pairs as $pair) {
        if ($validTime(isset($sub[$pair[0]]) ? $sub[$pair[0]] : null) && $validTime(isset($sub[$pair[1]]) ? $sub[$pair[1]] : null)) {
          $start = strtotime($sub[$pair[0]]);
          $end = strtotime($sub[$pair[1]]);
          if ($end > $start) {
            $daySeconds += $end - $start;
          }
        }
      }
    }

    $expectedSeconds = 0;
    if ($punchCount == 1) {
      $expectedSeconds = 7200;
    } elseif ($punchCount == 2) {
      $expectedSeconds = 14400;
    } elseif ($punchCount == 3) {
      $expectedSeconds = 21600;
    } elseif ($punchCount >= 4) {
      $expectedSeconds = 28800;
    }

    if ($hasPunch && $expectedSeconds > 0 && $daySeconds < $expectedSeconds) {
      $daySeconds = $expectedSeconds;
    }

    if ($daySeconds > 28800) {
      $daySeconds = 28800;
    }

    if ($daySeconds > 0) {
      $hours = (int)floor($daySeconds / 3600);
      $minutes = (int)floor(($daySeconds % 3600) / 60);
      $sub['hours_worked_tmp'] = sprintf('%02d hour/s %02d minute/s', $hours, $minutes);
    }

    if (!empty($sub['remarks'])) {
      $sub['hours_worked_tmp'] = '08 hour/s 00 minute/s';
      $sub['tardiness_tmp'] = 0.000;
    } elseif (!$hasPunch && $daySeconds <= 0) {
      $sub['hours_worked_tmp'] = null;
      $sub['tardiness_tmp'] = 1.000;
    } else {
      $dayDeduction = 0;
      if (method_exists($this, '_calculateAbsUndFromPunches')) {
        $dayDeduction = $this->_calculateAbsUndFromPunches(isset($sub['am_in']) ? $sub['am_in'] : '', isset($sub['pm_in']) ? $sub['pm_in'] : '');
      }

      if ($daySeconds > 0 && $daySeconds < 28800) {
        $missingMinutes = (int)ceil((28800 - $daySeconds) / 60);
        $dayDeduction += $this->_convertMinutesToAbsUnd($missingMinutes);
      }

      $sub['tardiness_tmp'] = round($dayDeduction, 3);
    }

    $data['DailyTimeRecordSub'] = $sub;
    return $data;
  }

  public $uses = array('DailyTimeRecord','DailyTimeRecordSub','UserLog','CashAdvance');

  public function view($id = null) {
  
    $data = $this->DailyTimeRecordSub->find('first', array(

      'conditions' => array(

        'DailyTimeRecordSub.id' => $id,

        'DailyTimeRecordSub.visible' => true,

      )

    ));
    
    $data = $this->_formatDailyTimeRecordSubDisplay($data);

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
  
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function edit($id = null) {

    $save = array();

    $dtrSub = $this->request->data['DailyTimeRecordSub'];    

    $dtrSub['id'] = $id; 

    // $dtrSub['shift'] = 'NORMAL';
    
    $dtrSub['am_in'] = isset($dtrSub['am_in_tmp']) && $dtrSub['am_in_tmp'] != 'NULL' ? fdate($dtrSub['am_in_tmp'],'H:i') : NULL;
    
    $dtrSub['am_out'] = isset($dtrSub['am_out_tmp']) && $dtrSub['am_out_tmp'] != 'NULL' ? fdate($dtrSub['am_out_tmp'],'H:i') : NULL;
    
    $dtrSub['pm_in'] = isset($dtrSub['pm_in_tmp']) && $dtrSub['pm_in_tmp'] != 'NULL' ? fdate($dtrSub['pm_in_tmp'],'H:i') : NULL;
    
    $dtrSub['pm_out'] = isset($dtrSub['pm_out_tmp']) && $dtrSub['pm_out_tmp'] != 'NULL' ? fdate($dtrSub['pm_out_tmp'],'H:i') : NULL;
    
    $dtrSub['ot_in'] = isset($dtrSub['ot_in_tmp']) && $dtrSub['ot_in_tmp'] != 'NULL' ? fdate($dtrSub['ot_in_tmp'],'H:i') : NULL;
    
    $dtrSub['ot_out'] = isset($dtrSub['ot_out_tmp']) && $dtrSub['ot_out_tmp'] != 'NULL' ? fdate($dtrSub['ot_out_tmp'],'H:i') : NULL;

    // If remarks are filled in, automatically set 8 hours attendance and 0 absence
    if (!empty($dtrSub['remarks'])) {
      $dtrSub['hours_worked'] = 8;
      $dtrSub['tardiness'] = 0;
    }

    $save = $this->DailyTimeRecordSub->save($dtrSub);

    if ($save) {
      $save = $this->_formatDailyTimeRecordSubDisplay($save);
    }

    $response = array(

      'ok'   => true,

      'data' => array('DailyTimeRecordSub' => $save),

      'msg' => 'DailyTimeRecord has been updated'

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Daily Time Record Sub', 'Edit');

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function add() {
 
    if (isset($this->request->query['multiAdd'])) {

      $save = 'saveMany';

      $data = $this->request->data;

    } else {

     $save = 'save';

     $data = $this->request->data['DailyTimeRecordSub'][0];

    }

   if ($this->DailyTimeRecordSub->$save($data)) {

      $response = array (

        'ok'  => true,

        'msg' => 'Record has been saved',

        'data' => $data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Daily Time Record Sub', 'Add');

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Record cannot be save this time',

        'data' => $data

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }  

  public function delete($id = null) {
  
    if ($this->DailyTimeRecordSub->hide($id)) {
  
      $response = array(
  
        'ok'  => true,
  
        'msg' => 'Record has been deleted.',
  
        'id' => $id
  
      );
  
    } else {
  
      $response = array(
  
        'ok'  => false,
  
        'msg' => 'Record cannot deleted this time.'
  
      );
  
    }

    $this->set(array(
  
      'response'   => $response,
  
      '_serialize' => 'response'
  
    ));
  
  }
  
}