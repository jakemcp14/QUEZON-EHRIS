<?php 
App::import('Controller', 'SocialSecuritySystems');  // Import the controller
App::import('Controller', 'Philhealths');  // Import the controller
App::import('Controller', 'PagIbigs');  // Import the controller


class PayrollRecordsController extends AppController {

  public $uses  = array(

    'PayrollRecord',

    'PayrollRecordSub',

    'PayrollRecordAllowance',

    'PayrollRecordDeduction',

    'DailyTimeRecord',

    'LeaveCredit',

    'LeaveCreditComputation',

    'LoanPayment',

    'Loan',

    'DailyTimeRecordSub',
    'DailyTimeRecordEmployee',
    'UserLog'

  );

  protected function _convertLeaveCreditMinutes($minutes)
  {
    $totalMinutes = round($minutes);

    if ($totalMinutes <= 0) {
      return 0.000;
    }

    $tableDeduction = array(
      1 => 0.002,2 => 0.004,3 => 0.006,4 => 0.008,5 => 0.010,6 => 0.013,7 => 0.015,8 => 0.017,9 => 0.019,10 => 0.021,
      11 => 0.023,12 => 0.025,13 => 0.027,14 => 0.029,15 => 0.031,16 => 0.033,17 => 0.035,18 => 0.038,19 => 0.040,20 => 0.042,
      21 => 0.044,22 => 0.046,23 => 0.048,24 => 0.050,25 => 0.052,26 => 0.054,27 => 0.056,28 => 0.058,29 => 0.060,30 => 0.063,
      31 => 0.065,32 => 0.067,33 => 0.069,34 => 0.071,35 => 0.073,36 => 0.075,37 => 0.077,38 => 0.079,39 => 0.081,40 => 0.083,
      41 => 0.085,42 => 0.088,43 => 0.090,44 => 0.092,45 => 0.094,46 => 0.096,47 => 0.098,48 => 0.100,49 => 0.102,50 => 0.104,
      51 => 0.106,52 => 0.108,53 => 0.110,54 => 0.113,55 => 0.115,56 => 0.117,57 => 0.119,58 => 0.121,59 => 0.123,60 => 0.125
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


  protected function _createRawTardinessComputation($leaveCreditId, $periodDate, $totalTardiness, $payrollId, $payrollCode = null)
  {
    // Inserts or updates a single `leave_credit_computations` row for the
    // given `leaveCreditId` and `periodDate` with `particulars` set to
    // 'PAYROLL - DEDUCTION'. The function does NOT compute or transform
    // the `totalTardiness` value — it simply stores the provided value.
    //
    // Parameters:
    // - $leaveCreditId (int): target leave credit record id
    // - $periodDate (string): date string for the computation's period
    // - $totalTardiness (float|int): raw tardiness value (minutes or units)
    // - $payrollId (int): optional payroll id to associate with the row
    // - $payrollCode (string|null): payroll record code to store with the computation

    if (empty($leaveCreditId) || empty($periodDate)) {
      CakeLog::write('debug', 'PAYROLL_DEBUG _createRawTardinessComputation missing params leaveCreditId=' . json_encode($leaveCreditId) . ' periodDate=' . json_encode($periodDate));
      return array(
        'success' => false,
        'errors' => array('missing leaveCreditId or periodDate'),
      );
    }

    $period = date('Y-m-d', strtotime($periodDate));
    $raw = floatval($totalTardiness);

    $timestamp = date('Y-m-d H:i:s');
    CakeLog::write('debug', '[' . $timestamp . '] PAYROLL_DEBUG _createRawTardinessComputation params leaveCreditId=' . $leaveCreditId . ' period=' . $period . ' raw=' . $raw . ' payrollId=' . $payrollId . ' payrollCode=' . json_encode($payrollCode));

    // Always insert a new PAYROLL - DEDUCTION row for each payroll save.
    $this->LeaveCreditComputation->create();

    $saved = $this->LeaveCreditComputation->save(array(
      'leave_credit_id' => $leaveCreditId,
      'period' => $period,
      'particulars' => 'PAYROLL - DEDUCTION',
      // Store the raw tardiness value (minutes) in `vl_wp`.
      'vl_wp' => $raw,
      'code' => $payrollCode,
      'visible' => true,
      'payroll_id' => $payrollId,
    ));

    $saveResult = array(
      'success' => (bool)$saved,
      'id' => $this->LeaveCreditComputation->id,
      'errors' => array(),
      'data' => array(
        'leave_credit_id' => $leaveCreditId,
        'period' => $period,
        'particulars' => 'PAYROLL - DEDUCTION',
        'vl_wp' => $raw,
        'code' => $payrollCode,
        'visible' => true,
        'payroll_id' => $payrollId,
      ),
    );

    if (!$saved) {
      $saveResult['errors'] = $this->LeaveCreditComputation->validationErrors;
    }

    CakeLog::write('debug', '[' . date('Y-m-d H:i:s') . '] PAYROLL_DEBUG _createRawTardinessComputation save=' . ($saved ? '1' : '0') . ' id=' . $this->LeaveCreditComputation->id . ' errors=' . print_r($saveResult['errors'], true));

    return $saveResult;
  }

  protected function _getDtrTardinessMinutes($employeeId, $startDate, $endDate, $dailyTimeRecordId = null)
  {
    if (empty($employeeId)) {
      return 0;
    }

    // If a specific daily_time_record_id is provided, prefer that exact row.
    if (!empty($dailyTimeRecordId)) {
      $sql = "
        SELECT IFNULL(DailyTimeRecordEmployee.total_tardiness, 0) as total_tardiness
        FROM daily_time_record_employees as DailyTimeRecordEmployee
        WHERE DailyTimeRecordEmployee.employee_id = %d
          AND DailyTimeRecordEmployee.visible = true
          AND DailyTimeRecordEmployee.daily_time_record_id = %d
        LIMIT 1
      ";

      $tardinessQuery = $this->DailyTimeRecordEmployee->query(sprintf($sql, intval($employeeId), intval($dailyTimeRecordId)));

      if (is_array($tardinessQuery) && !empty($tardinessQuery[0][0]['total_tardiness'])) {
        return floatval($tardinessQuery[0][0]['total_tardiness']);
      }

      return 0;
    }

    // If start/end dates are provided, use them to scope the lookup to the
    // payroll period (previous behavior). Otherwise fall back to the most
    // recent DTR employee row for the given employee.
    if (!empty($startDate) && !empty($endDate)) {
      $startDate = date('Y-m-d', strtotime($startDate));
      $endDate = date('Y-m-d', strtotime($endDate));

      $sql = "
        SELECT IFNULL(DailyTimeRecordEmployee.total_tardiness, 0) as total_tardiness
        FROM daily_time_record_employees as DailyTimeRecordEmployee
        LEFT JOIN daily_time_records as DailyTimeRecord
          ON DailyTimeRecord.id = DailyTimeRecordEmployee.daily_time_record_id
        WHERE DailyTimeRecordEmployee.employee_id = %d
          AND DailyTimeRecordEmployee.visible = true
          AND DailyTimeRecord.visible = true
          AND DailyTimeRecord.date >= '%s'
          AND DailyTimeRecord.date <= '%s'
        ORDER BY DailyTimeRecordEmployee.id DESC LIMIT 1
      ";

      $tardinessQuery = $this->DailyTimeRecordEmployee->query(sprintf($sql, intval($employeeId), $startDate, $endDate));

      if (is_array($tardinessQuery) && !empty($tardinessQuery[0][0]['total_tardiness'])) {
        return floatval($tardinessQuery[0][0]['total_tardiness']);
      }
    }

    // Final fallback: return the latest visible DTR employee row for employee.
    $sql = "
      SELECT IFNULL(DailyTimeRecordEmployee.total_tardiness, 0) as total_tardiness
      FROM daily_time_record_employees as DailyTimeRecordEmployee
      LEFT JOIN daily_time_records as DailyTimeRecord
        ON DailyTimeRecord.id = DailyTimeRecordEmployee.daily_time_record_id
      WHERE DailyTimeRecordEmployee.employee_id = %d
        AND DailyTimeRecordEmployee.visible = true
        AND DailyTimeRecord.visible = true
      ORDER BY DailyTimeRecordEmployee.id DESC LIMIT 1
    ";

    $tardinessQuery = $this->DailyTimeRecordEmployee->query(sprintf($sql, intval($employeeId)));

    if (is_array($tardinessQuery) && !empty($tardinessQuery[0][0]['total_tardiness'])) {
      return floatval($tardinessQuery[0][0]['total_tardiness']);
    }

    return 0;
  }

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index() {
      
    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PayrollRecord.date = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PayrollRecord.date >= '$start' AND PayrollRecord.date <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PayrollRecord' => array(

      'limit' => 25,

      'page' => $page,

      'conditions' => $conditions

    ));

    $tmpData = $this->paginate('PayrollRecord');

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $payrollRecord = $data['PayrollRecord'];

        $datas[] = array(

          'id'            => $payrollRecord['id'],

          'code'          => $payrollRecord['code'],

          'dtr_code'      => $payrollRecord['daily_time_record_code'],

          'pay_type'      => $payrollRecord['pay_type'],

          'selectPeriod'  => $payrollRecord['selectPeriod'],

          'e_type'        => $data['EmploymentStatus']['name'],

          'type'          => $payrollRecord['type'],

          'month'         => fdate($payrollRecord['month'],'F'),

          'period'        => $payrollRecord['period'],

          'startDate'     => date('m/d/Y',strtotime($payrollRecord['startDate'])),

          'endDate'       => date('m/d/Y',strtotime($payrollRecord['endDate'])),

        );  

      }

    }
      
    $response = array(

      'ok'        =>true,

      'data'      => $datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PayrollRecord']
    );

		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response',

		));

    return $response['data'];

  }
    
  public function add()
  {

      $pr = $this->request->data['PayrollRecord'];

      $sub = $this->request->data['PayrollRecordSub'];

      $debugInfo = array();
      
      $pr['startDate'] = isset($pr['startDate']) ? date('Y-m-d', strtotime($pr['startDate'])) : null;

      $pr['endDate'] = isset($pr['endDate']) ? date('Y-m-d', strtotime($pr['endDate'])) : null;

      $pr['date'] = isset($pr['date']) ? date('Y-m-d', strtotime($pr['date'])) : null;

      if ($this->PayrollRecord->save($pr)) {

        $payrollId = $this->PayrollRecord->getLastInsertId();

        if (isset($pr['daily_time_record_id'])) {

          $this->DailyTimeRecord->create();

          $this->DailyTimeRecord->save(array(

            'id'         => $pr['daily_time_record_id'],

            'payroll_id' => $payrollId

          ));
        }


        if (!empty($sub)) {

          foreach ($sub as $key => $data) {

            $employeeId = isset($data['employee_id']) ? $data['employee_id'] : null;

            // Fetch total tardiness from DTR rows for this employee and payroll period
            $totalTardiness = $this->_getDtrTardinessMinutes(
              $employeeId,
              isset($pr['startDate']) ? $pr['startDate'] : null,
              isset($pr['endDate']) ? $pr['endDate'] : null,
              isset($pr['daily_time_record_id']) ? $pr['daily_time_record_id'] : null
            );

            $debugInfo[] = array(
              'employee_id' => $employeeId,
              'startDate' => isset($pr['startDate']) ? $pr['startDate'] : null,
              'endDate' => isset($pr['endDate']) ? $pr['endDate'] : null,
              'daily_time_record_id' => isset($pr['daily_time_record_id']) ? $pr['daily_time_record_id'] : null,
              'total_tardiness' => $totalTardiness,
            );

            // Debug: log the fetched tardiness for each employee
            CakeLog::write('debug', '[' . date('Y-m-d H:i:s') . '] PAYROLL_DEBUG total_tardiness employee=' . $employeeId . ' tardiness=' . $totalTardiness);

            // Only save total tardiness in PayrollRecordSub.tardiness.

            $sub[$key]['payroll_record_id'] = $payrollId;

            $sub[$key]['date_appointment'] = isset($data['date_appointment']) ? date('Y-m-d', strtotime($data['date_appointment'])) : null;

            $this->PayrollRecordSub->create();

            $this->PayrollRecord->PayrollRecordSub->save($sub[$key]);

            $payrollsubId = $this->PayrollRecordSub->getLastInsertId();

            $allowance = @$data['PayrollRecordAllowance'];

            if (!empty($allowance)) {

              foreach ($allowance as $keys => $datas) {

                $allowance[$keys]['payroll_record_id'] = $payrollId;

                $allowance[$keys]['payroll_record_sub_id'] = $payrollsubId;
              }

              $this->PayrollRecordAllowance->create();

              $this->PayrollRecordAllowance->saveMany($allowance);
            }

            $deduction = @$data['PayrollRecordDeduction'];

            $loanPayment = array();

            if (!empty($deduction)) {

              foreach ($deduction as $keys => $datas) {

                $deduction[$keys]['payroll_record_id'] = $payrollId;

                $deduction[$keys]['payroll_record_sub_id'] = $payrollsubId;

                //posting of loan payment

                if (@$datas['loan']) {

                  if ($datas['amount'] > 0) {

                    $loanPayment[] = array(

                      'loan_id' => $datas['loan_id'],

                      'reference' => $pr['code'],

                      'date_paid' => $pr['date'],

                      'payAmount' => $datas['amount'],

                      'payroll_record_id' => $payrollId

                    );
                  }
                }

                //end posting of loan payment

              }

              $this->PayrollRecordDeduction->create();

              $this->PayrollRecordDeduction->saveMany($deduction);

              $this->LoanPayment->create();

              $this->LoanPayment->saveMany($loanPayment);
            }

            // leave index card: use computed arrays from the saved sub entry
            $savedSub = isset($sub[$key]) ? $sub[$key] : $data;

            $employeeId = isset($savedSub['employee_id']) ? $savedSub['employee_id'] : null;
            if (!empty($employeeId)) {
              $leaveCredit = $this->LeaveCredit->find('first', array(
                'conditions' => array(
                  'LeaveCredit.employee_id' => $employeeId,
                  'LeaveCredit.visible' => true
                ),
                'recursive' => -1
              ));

              if (empty($leaveCredit)) {
                $tmp = $this->LeaveCredit->find('count');
                $code = 'LC-' . str_pad($tmp + 1, 6, '0', STR_PAD_LEFT);
                $this->LeaveCredit->create();
                $this->LeaveCredit->save(array(
                  'code' => $code,
                  'employee_id' => $employeeId,
                  'employee_name' => isset($savedSub['full_name']) ? $savedSub['full_name'] : '',
                  'number_of_credits' => 0,
                  'date' => $pr['date'],
                  'remarks' => 'NA',
                  'visible' => true
                ));
                $leaveCreditId = $this->LeaveCredit->getLastInsertId();
              } else {
                $leaveCreditId = $leaveCredit['LeaveCredit']['id'];
              }

              if (!empty($leaveCreditId)) {
                // Prefer the payroll period start date for the computation period.
                // Fallback to payroll end date, then payroll transaction date.
                $periodDate = !empty($pr['startDate']) ? $pr['startDate'] : null;

                if (empty($periodDate) && !empty($pr['endDate'])) {
                  $periodDate = $pr['endDate'];
                }

                if (empty($periodDate) && !empty($pr['date'])) {
                  $periodDate = $pr['date'];
                }

                if (empty($periodDate) && !empty($pr['daily_time_record_id'])) {
                  $dtrRow = $this->DailyTimeRecord->find('first', array(
                    'conditions' => array('DailyTimeRecord.id' => $pr['daily_time_record_id']),
                    'recursive' => -1
                  ));
                  if (!empty($dtrRow['DailyTimeRecord']['date'])) {
                    $periodDate = $dtrRow['DailyTimeRecord']['date'];
                  }
                }

                if (empty($periodDate)) {
                  $periodDate = date('Y-m-d');
                }

                // Always create the PAYROLL - DEDUCTION row even if tardiness is 0 or missing.
                $computationResult = $this->_createRawTardinessComputation(
                  $leaveCreditId,
                  $periodDate,
                  $totalTardiness,
                  $payrollId,
                  isset($pr['code']) ? $pr['code'] : null
                );

                $debugInfo[] = array(
                  'employee_id' => $employeeId,
                  'leave_credit_id' => $leaveCreditId,
                  'payroll_id' => $payrollId,
                  'period' => $periodDate,
                  'total_tardiness' => $totalTardiness,
                  'computation_result' => $computationResult,
                );

                CakeLog::write('debug', 'PAYROLL_DEBUG _createRawTardinessComputation returned=' . ($computationResult['success'] ? '1' : '0') . ' employee=' . $employeeId . ' tardiness=' . $totalTardiness . ' period=' . $periodDate . ' errors=' . print_r($computationResult['errors'], true));
              }
            }

            if (!empty($savedSub['vl_array'])) {

              $vlToSave = array();

              foreach ($savedSub['vl_array'] as $k => $v) {

                $row = array(
                  'leave_credit_id' => isset($v['leave_credit_id']) ? $v['leave_credit_id'] : null,
                  'period'          => isset($v['period']) ? $v['period'] : null,
                  'particulars'     => isset($v['particulars']) ? $v['particulars'] : null,
                  'code'     => isset($v['code']) ? $v['code'] : null,
                  'payroll_id'      => $payrollId,
                );

                if (array_key_exists('vl_wp', $v)) {
                  $row['vl_wp'] = $v['vl_wp'];
                }
                if (array_key_exists('vl_wop', $v)) {
                  $row['vl_wop'] = $v['vl_wop'];
                }
                if (array_key_exists('vl_applied', $v)) {
                  $row['vl_applied'] = $v['vl_applied'];
                }

                $vlToSave[$k] = $row;
              }

              $this->LeaveCreditComputation->create();
              $savedVl = $this->LeaveCreditComputation->saveMany($vlToSave);
              CakeLog::write('debug', 'PAYROLL_DEBUG saved_vl_rows=' . count($vlToSave) . ' saveMany=' . ($savedVl ? '1' : '0'));

              $vlComputationLastId = $this->LeaveCreditComputation->getLastInsertId();
            }

            if (!empty($savedSub['sl_array'])) {

              $slToSave = array();

              foreach ($savedSub['sl_array'] as $k => $v) {

                $row = array(
                  'leave_credit_id' => isset($v['leave_credit_id']) ? $v['leave_credit_id'] : null,
                  'period'          => isset($v['period']) ? $v['period'] : null,
                  'particulars'     => isset($v['particulars']) ? $v['particulars'] : null,
                  'payroll_id'      => $payrollId,
                );

                if (array_key_exists('sl_wp', $v)) {
                  $row['sl_wp'] = $v['sl_wp'];
                }
                if (array_key_exists('sl_wop', $v)) {
                  $row['sl_wop'] = $v['sl_wop'];
                }
                if (array_key_exists('sl_applied', $v)) {
                  $row['sl_applied'] = $v['sl_applied'];
                }

                $slToSave[$k] = $row;
              }

              $this->LeaveCreditComputation->create();
              $savedSl = $this->LeaveCreditComputation->saveMany($slToSave);
              CakeLog::write('debug', 'PAYROLL_DEBUG saved_sl_rows=' . count($slToSave) . ' saveMany=' . ($savedSl ? '1' : '0'));

              $slComputationLastId = $this->LeaveCreditComputation->getLastInsertId();
            }

            // end leave index card

          }

        }

        $response = array(

          'ok'  =>  true,

          'msg' => 'Saved!',

          'id'  => $payrollId,

          'data' =>  $this->request->data,

          'debug' => $debugInfo,

        );

        CakeLog::write('debug', 'PAYROLL_DEBUG add_response_debug=' . print_r($debugInfo, true));

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Payroll Processing', 'Add', $pr['code']);
      } else {

        $response = array(

          'ok'  =>  false,

          'msg' => 'Not Saved!',

          'data' =>  $this->request->data,

          'debug' => $debugInfo,

        );
      }

      $this->set(array(

        'response'   => $response,

        '_serialize' => 'response'

      ));
  }

	public function view($id = null) {

    $sssController = new SocialSecuritySystemsController();

    $PHController = new PhilhealthsController();

    $PGController = new PagIbigsController();

    // $sss->viewSSSDetails();
    
    $data = $this->PayrollRecordSub->get_sub($id);


    // compute contributions (SSS / PhilHealth / Pag-IBIG) based on monthly rate
    // use full monthly rate for second period and prorated (half) for first period
    foreach ($data['PayrollRecordSub'] as $key => $value) {
      $monthlyRate = isset($value['rate_per_month']) ? floatval($value['rate_per_month']) : 0.0;
      if ($data['PayrollRecord']['selectPeriod'] === 'first') {
        $computeRate = $monthlyRate / 2.0;
      } else {
        $computeRate = $monthlyRate;
      }

      $sssDeduction = $sssController->viewSSSDetails($computeRate);
      $philhealthDeduction = $PHController->viewPhilHealthDetails($computeRate);
      $pagibigDeduction = $PGController->viewPIdetails($computeRate);

      $data['PayrollRecordSub'][$key]['sss'] = $sssDeduction;
      $data['PayrollRecordSub'][$key]['philhealth'] = $philhealthDeduction;
      $data['PayrollRecordSub'][$key]['pag_ibig'] = $pagibigDeduction;
    }


    $response = array(

      'ok'   => true,

      'data' => $data

    );


    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

	}
    
  public function edit($id=null){

    $pr = $this->request->data['PayrollRecord'];

    $sub = $this->request->data['PayrollRecordSub'];

    $pr['startDate'] = isset($pr['startDate'])? date('Y-m-d', strtotime($pr['startDate'])):null;

    $pr['endDate'] = isset($pr['endDate'])? date('Y-m-d', strtotime($pr['endDate'])):null;

    $pr['date'] = isset($pr['date'])? date('Y-m-d', strtotime($pr['date'])):null;

    if ($this->PayrollRecord->save($pr)) {

      $payrollId = $id;

      // delete all subs first

      $this->PayrollRecord->PayrollRecordSub->create();

      $this->PayrollRecord->PayrollRecordSub->deleteAll(array('PayrollRecordSub.payroll_record_id' => $id), false);

      $this->PayrollRecordAllowance->updateAll(

        // array('PayrollRecordAllowance.visible' => 0),

        array('PayrollRecordAllowance.payroll_record_id' => $id)

      );

      $this->PayrollRecordDeduction->updateAll(

        // array('PayrollRecordDeduction.visible' => 0),

        array('PayrollRecordDeduction.payroll_record_id' => $id)

      );

      $this->LoanPayment->updateAll(

        // array('LoanPayment.visible' => 0),

        array('LoanPayment.payroll_record_id' => $id)

      );

      $this->LeaveCreditComputation->updateAll(

        // array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.payroll_id' => $id)

      );

      if(isset($pr['daily_time_record_id_old'])){
        
        $this->DailyTimeRecord->create();
   
        $this->DailyTimeRecord->save(array(
   
          'id'         => $pr['daily_time_record_id_old'],
   
          'payroll_id' => NULL
   
        ));

      }

      //REMOVING DTR UPON ADDING IN DROPDOWN

      if(isset($pr['daily_time_record_id'])){
        
        $this->DailyTimeRecord->create();
   
        $this->DailyTimeRecord->save(array(
   
          'id'         => $pr['daily_time_record_id'],
   
          'payroll_id' => $payrollId
   
        ));

      }

      //END REMOVING DTR UPON ADDING IN DROPDOWN

      $this->PayrollRecord->PayrollRecordSub->create();

      if (!empty($sub)) {

        foreach ($sub as $key => $data) {

          $sub[$key]['payroll_record_id'] = $payrollId;

          $sub[$key]['date_appointment'] = isset($data['date_appointment'])? date('Y-m-d', strtotime($data['date_appointment'])):null;

          $this->PayrollRecordSub->create();

          $this->PayrollRecord->PayrollRecordSub->save($sub[$key]);

          $payrollsubId = $this->PayrollRecordSub->getLastInsertId();

          $allowance = @$data['PayrollRecordAllowance'];

          if (!empty($allowance)) {

            foreach ($allowance as $keys => $datas) {

              $allowance[$keys]['payroll_record_id'] = $payrollId;

              $allowance[$keys]['payroll_record_sub_id'] = $payrollsubId;

            }

            $this->PayrollRecordAllowance->create();

            $this->PayrollRecordAllowance->saveMany($allowance);

          }

          $deduction = @$data['PayrollRecordDeduction'];

          $loanPayment = array();

          if (!empty($deduction)) {

            foreach ($deduction as $keys => $datas) {

              $deduction[$keys]['payroll_record_id'] = $payrollId;

              $deduction[$keys]['payroll_record_sub_id'] = $payrollsubId;

              //posting of loan payment

              if(@$datas['loan']){

                if($datas['amount'] > 0){

                  $loanPayment [] = array(

                    'loan_id' => $datas['loan_id'],

                    'reference' => $pr['code'],

                    'date_paid' => $pr['date'],

                    'payAmount' => $datas['amount'],

                    'payroll_record_id' => $payrollId

                  );

                }

              }

              //end posting of loan payment

            }

            $this->PayrollRecordDeduction->create();

            $this->PayrollRecordDeduction->saveMany($deduction);

            $this->LoanPayment->create();

            $this->LoanPayment->saveMany($loanPayment);

          }

        }

      }

      // leave index card

        if(!empty($data['vl_array'])){

          foreach ($data['vl_array'] as $key => $value) {

            $data['vl_array'][$key]['payroll_id'] = $payrollId;

          }

          $this->LeaveCreditComputation->create();

          $this->LeaveCreditComputation->saveMany($data['vl_array']);

        }

        if(!empty($data['sl_array'])){

          foreach ($data['sl_array'] as $key => $value) {

            $data['sl_array'][$key]['payroll_id'] = $payrollId;

          }

          $this->LeaveCreditComputation->create();

          $this->LeaveCreditComputation->saveMany($data['sl_array']);

        }


      // end leave index card


      $response = array(

        'ok'  =>  true,

        'msg' => 'Saved!',

        'id'  => $payrollId,

        'data'=>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payroll Processing', 'Edit',$pr['code']); 

    } else {

      $response = array(

        'ok'  =>  false,

        'msg' => 'Not Saved!',

        'data'=>  $this->request->data,

      );        
      
    }

    $this->set(array(

      'response'  =>$response,

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PayrollRecord->findById($id);

    if($this->PayrollRecord->hide($id)){

      $this->PayrollRecord->PayrollRecordSub->deleteAll(array('PayrollRecordSub.payroll_record_id' => $id), false);

      $this->PayrollRecordAllowance->updateAll(

        array('PayrollRecordAllowance.visible' => 0),

        array('PayrollRecordAllowance.payroll_record_id' => $id)

      );

      $this->PayrollRecordDeduction->updateAll(

        array('PayrollRecordDeduction.visible' => 0),

        array('PayrollRecordDeduction.payroll_record_id' => $id)

      );

      $this->LoanPayment->updateAll(

        array('LoanPayment.visible' => 0),

        array('LoanPayment.payroll_record_id' => $id)

      );

      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.payroll_id' => $id)

      );

      if(isset($main['PayrollRecord']['daily_time_record_id'])){
        
        $this->DailyTimeRecord->create();
   
        $this->DailyTimeRecord->save(array(
   
          'id'         => $main['PayrollRecord']['daily_time_record_id'],
   
          'payroll_id' => NULL
   
        ));

      }

      $response = array(

        'ok'  => true,

        'msg' => 'Deleted!',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payroll Processing', 'Delete',$main['PayrollRecord']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Not Deleted!',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'
      
    ));
    
  }   

}