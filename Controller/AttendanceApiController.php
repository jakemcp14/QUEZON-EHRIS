<?php
class AttendanceApiController extends AppController
{
    public $uses = array(
        'AttendanceLog',
        'Employee',
        'DailyTimeRecord',
        'DailyTimeRecordSub',
        'DailyTimeRecordEmployee',
    );
    public $components = array('RequestHandler');

    public function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow('iclock');
        $this->Auth->allow('debug_log');
        $this->autoRender = false;
    }

    // =========================================================================
    // DEBUG LOG VIEWER  —  /iclock/debug_log
    // =========================================================================

    public function debug_log()
    {
        $log = LOGS . 'biometric.log';
        if (!file_exists($log)) {
            echo "No biometric.log file found at: " . $log;
            return;
        }

        // Show last 200 lines
        $lines = file($log);
        $lines = array_slice($lines, -200);

        header('Content-Type: text/html; charset=utf-8');
        echo '<html><head>';
        echo '<style>
            body { background:#111; color:#0f0; font-family:monospace; font-size:12px; padding:10px; }
            .err  { color:#f55; }
            .ok   { color:#0f0; }
            .warn { color:#ff0; }
            .info { color:#8cf; }
            hr { border-color:#333; }
        </style>';
        echo '<meta http-equiv="refresh" content="10">';
        echo '</head><body>';
        echo '<b style="color:#fff">biometric.log — last ' . count($lines) . ' lines (auto-refresh 10s)</b><hr>';

        foreach (array_reverse($lines) as $line) {
            $line = htmlspecialchars(trim($line));
            if (empty($line)) continue;

            if (strpos($line, 'FAILED') !== false || strpos($line, 'ERROR') !== false || strpos($line, 'NOT_FOUND') !== false) {
                echo '<span class="err">' . $line . '</span><br>';
            } elseif (strpos($line, 'SAVED') !== false || strpos($line, 'SUCCESS') !== false || strpos($line, 'result=OK') !== false) {
                echo '<span class="ok">' . $line . '</span><br>';
            } elseif (strpos($line, 'BLOCKED') !== false || strpos($line, 'WARN') !== false || strpos($line, 'SKIP') !== false) {
                echo '<span class="warn">' . $line . '</span><br>';
            } elseif (strpos($line, 'HANDSHAKE') !== false || strpos($line, 'ATTLOG') !== false || strpos($line, 'REQUEST') !== false) {
                echo '<span class="info">' . $line . '</span><br>';
            } else {
                echo $line . '<br>';
            }
        }

        echo '</body></html>';
    }

    // =========================================================================
    // ICLOCK — ADMS DEVICE ENDPOINT
    // =========================================================================

    public function iclock()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $_SERVER['REQUEST_URI'];
        $table  = isset($_GET['table']) ? $_GET['table'] : null;
        $sn     = isset($_GET['SN'])    ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['SN']) : 'UNKNOWN';

        // Log every single incoming request
        $this->_log("─────────────────────────────────────────");
        $this->_log("REQUEST method=$method uri=$uri sn=$sn table=" . ($table ?: 'none'));
        $this->_log("GET_PARAMS=" . json_encode($_GET));
        $this->_log("HEADERS=" . json_encode($this->_getRequestHeaders()));

        // 1. Handshake
        if ($method === 'GET' && empty($table)) {
            $this->_handshake($sn);
            return;
        }

        // // 2a. Device posts its own options/capabilities after handshake — just ACK it
        // if ($method === 'POST' && $table === 'options') {
        //     $body = file_get_contents('php://input');
        //     $this->_log("OPTIONS_POST sn=$sn body=" . substr($body, 0, 500));
        //     echo "OK";
        //     return;
        // }

        // // 2b. Attendance push
        // if ($method === 'POST' && $table === 'ATTLOG') {
        //     $this->_receiveAttlog($sn);
        //     return;
        // }


        // 2a. Device posts its own options/capabilities after handshake — just ACK it
        if ($method === 'POST' && $table === 'options') {
            $body = file_get_contents('php://input');
            $this->_log("OPTIONS_POST sn=$sn body=" . substr($body, 0, 500));
            echo "OK";
            return;
        }

        // 2b. Device posts operation log — just ACK it        ← ADD THIS
        if ($method === 'POST' && $table === 'OPERLOG') {
            $body = file_get_contents('php://input');
            $this->_log("OPERLOG_POST sn=$sn body=" . substr($body, 0, 500));
            echo "OK";
            return;
        }

        // 2c. Attendance push
        if ($method === 'POST' && $table === 'ATTLOG') {
            $this->_receiveAttlog($sn);
            return;
        }

        // 3. Device polls for commands
        if ($method === 'GET' && strpos($uri, 'getrequest') !== false) {
            $this->_log("GETREQUEST sn=$sn");
            echo "OK";
            return;
        }

        // 4. Device ACKs a command
        if ($method === 'POST' && strpos($uri, 'devicecmd') !== false) {
            $this->_log("DEVICECMD sn=$sn");
            echo "OK";
            return;
        }

        // Fallthrough
        $this->_log("WARN_UNKNOWN_HIT method=$method uri=$uri sn=$sn table=" . ($table ?: 'none'));
        http_response_code(400);
        echo "INVALID REQUEST";
    }

    // =========================================================================
    // PRIVATE — ADMS PROTOCOL
    // =========================================================================

    // private function _handshake($sn)
    // {
    //     $stamp = $this->_getDeviceStamp($sn);

    //     $this->_log("HANDSHAKE sn=$sn stamp=$stamp");

    //     $response  = "GET OPTION FROM: $sn\n";
    //     $response .= "ATTLOGStamp=$stamp\n";
    //     $response .= "OPERLOGStamp=9999999999\n";
    //     $response .= "ATTPHOTOStamp=9999999999\n";
    //     $response .= "ErrorDelay=30\n";
    //     $response .= "Delay=10\n";
    //     $response .= "TransTimes=00:00;14:05\n";
    //     $response .= "TransInterval=1\n";
    //     $response .= "TransFlag=TransData AttLog\n";
    //     $response .= "TimeZone=8\n";
    //     $response .= "Realtime=1\n";
    //     $response .= "Encrypt=0\n";

    //     $this->_log("HANDSHAKE_RESPONSE sn=$sn " . str_replace("\n", "|", trim($response)));

    //     header('Content-Type: text/plain');
    //     echo $response;
    // }

    private function _handshake($sn)
    {
        $stamp = $this->_getDeviceStamp($sn);

        // If stamp is 0 or unset, seed it to now so the device
        // doesn't replay its entire history on next sync
        if ($stamp <= 0) {
            $stamp = time();
            $this->_setDeviceStamp($sn, $stamp);
            $this->_log("HANDSHAKE_STAMP_SEEDED sn=$sn stamp=$stamp (" . date('Y-m-d H:i:s', $stamp) . ")");
        }

        $this->_log("HANDSHAKE sn=$sn stamp=$stamp stamp_human=" . date('Y-m-d H:i:s', $stamp));

        $response  = "GET OPTION FROM: $sn\n";
        $response .= "ATTLOGStamp=$stamp\n";
        $response .= "OPERLOGStamp=9999999999\n";
        $response .= "ATTPHOTOStamp=9999999999\n";
        $response .= "ErrorDelay=30\n";
        $response .= "Delay=10\n";
        $response .= "TransTimes=00:00;14:05\n";
        $response .= "TransInterval=1\n";
        $response .= "TransFlag=TransData AttLog\n";
        $response .= "TimeZone=8\n";
        $response .= "Realtime=1\n";
        $response .= "Encrypt=0\n";

        $this->_log("HANDSHAKE_RESPONSE sn=$sn " . str_replace("\n", "|", trim($response)));

        header('Content-Type: text/plain');
        echo $response;
    }

    private function _receiveAttlog($sn)
    {
        $rawBody = file_get_contents('php://input');

        $this->_log("ATTLOG_RECEIVED sn=$sn");
        $this->_log("ATTLOG_RAW_LENGTH=" . strlen($rawBody));
        $this->_log("ATTLOG_RAW_BODY=" . substr($rawBody, 0, 1000));

        if (empty(trim($rawBody))) {
            $this->_log("ATTLOG_WARN raw body empty, checking _POST");
            $this->_log("ATTLOG_POST_DUMP=" . json_encode($_POST));
        }

        if (empty(trim($rawBody))) {
            $this->_log("ATTLOG_EMPTY nothing to process, sending OK");
            echo "OK";
            return;
        }

        $lines = explode("\n", trim($rawBody));
        $this->_log("ATTLOG_LINE_COUNT=" . count($lines));

        $saved       = 0;
        $latestStamp = 0;   // ← track furthest punch timestamp in this batch

        foreach ($lines as $i => $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $this->_log("ATTLOG_LINE[$i] raw=$line");

            $parts = preg_split('/\t/', $line);
            $this->_log("ATTLOG_LINE[$i] parts=" . json_encode($parts) . " count=" . count($parts));

            if (count($parts) < 2) {
                $this->_log("ATTLOG_LINE[$i] SKIP_TOO_FEW_PARTS");
                continue;
            }

            $rawPin   = trim($parts[0]);
            $datetime = trim($parts[1]);
            $verified = isset($parts[2]) ? trim($parts[2]) : '0';
            $status   = isset($parts[3]) ? trim($parts[3]) : '0';

            // Keep numeric PINs as-is (e.g. "171" stays "171").
            // Normalize only EMP-prefixed values so "EMP-00171" becomes "171".
            $pin      = preg_replace('/^EMP-0*(\d+)$/', '$1', $rawPin);
            if ($pin === '') {
                $pin = $rawPin;
            }

            $this->_log("ATTLOG_LINE[$i] rawPin=$rawPin pin=$pin datetime=$datetime verified=$verified status=$status");

            if (empty($pin) || empty($datetime)) {
                $this->_log("ATTLOG_LINE[$i] SKIP_EMPTY_PIN_OR_DATETIME");
                continue;
            }

            // Track the latest punch timestamp seen in this batch
            $punch_ts = strtotime($datetime);
            if ($punch_ts && $punch_ts > $latestStamp) {
                $latestStamp = $punch_ts;
            }

            // Deduplicate — skip if this exact punch already exists in attendance_logs
            // $existing = $this->AttendanceLog->find('first', array(
            //     'conditions' => array(
            //         'AttendanceLog.employee_id' => $pin,
            //         'AttendanceLog.punch_time'  => $datetime,
            //         'AttendanceLog.device_id'   => $sn,
            //     ),
            // ));

            // if (!empty($existing)) {
            //     $this->_log("ATTLOG_LINE[$i] SKIP_DUPLICATE pin=$pin datetime=$datetime existing_id=" . $existing['AttendanceLog']['id']);
            //     continue;
            // }

            // // Save raw punch to attendance_logs
            // $this->AttendanceLog->create();
            // $logSaved = $this->AttendanceLog->save(array(
            //     'employee_id' => $pin,
            //     'punch_time'  => $datetime,
            //     'device_id'   => $sn,
            //     'verify_type' => $verified,
            //     'status'      => $status,
            // ));

            $searchPins = array_unique(array(
                $pin,
                ltrim($pin, '0'),
                str_pad($pin, 4, '0', STR_PAD_LEFT),
                str_pad($pin, 5, '0', STR_PAD_LEFT),
                'EMP-' . ltrim($pin, '0'),
                'EMP-' . str_pad(ltrim($pin, '0'), 5, '0', STR_PAD_LEFT),
            ));
            $searchPins = array_values(array_filter($searchPins));

            try {
                $existing = $this->AttendanceLog->find('first', array(
                    'conditions' => array(
                        'AttendanceLog.employee_id' => $searchPins,
                        'AttendanceLog.punch_time'  => $datetime,
                        'AttendanceLog.device_id'   => $sn,
                    ),
                ));

                if (!empty($existing)) {
                    $this->_log("ATTLOG_LINE[$i] SKIP_DUPLICATE pin=$pin datetime=$datetime existing_id=" . $existing['AttendanceLog']['id'] . " searchPins=" . json_encode($searchPins));
                    continue;
                }

                $this->AttendanceLog->create();
                $logSaved = $this->AttendanceLog->save(array(
                    'employee_id' => $pin,
                    'punch_time'  => $datetime,
                    'device_id'   => $sn,
                    'verify_type' => $verified,
                    'status'      => $status,
                ));
                $this->_log("ATTLOG_LINE[$i] raw_log_save=" . ($logSaved ? 'OK id=' . $this->AttendanceLog->id : 'FAILED'));
            } catch (Exception $e) {
                $this->_log("ATTLOG_LINE[$i] EXCEPTION=" . $e->getMessage() . " trace=" . $e->getTraceAsString());
                continue;
            }
            $this->_log("ATTLOG_LINE[$i] raw_log_save=" . ($logSaved ? 'OK id=' . $this->AttendanceLog->id : 'FAILED'));

            // Process into DTR
            $result = $this->_processPunch($pin, $datetime);
            $this->_log("ATTLOG_LINE[$i] dtr_result=" . json_encode($result));

            if ($result['success']) $saved++;
        }

        // Advance stamp to the latest punch time seen — not server time
        // This tells the device "I have everything up to this point, don't resend"
        if ($latestStamp > 0) {
            $this->_setDeviceStamp($sn, $latestStamp);
            $this->_log("STAMP_ADVANCED sn=$sn to=$latestStamp (" . date('Y-m-d H:i:s', $latestStamp) . ")");
        } else {
            $this->_log("STAMP_UNCHANGED sn=$sn no valid timestamps in batch");
        }

        $this->_log("ATTLOG_DONE sn=$sn saved=$saved total_lines=" . count($lines));
        echo "OK";
    }

    // private function _receiveAttlog($sn)
    // {
    //     $rawBody = file_get_contents('php://input');

    //     $this->_log("ATTLOG_RECEIVED sn=$sn");
    //     $this->_log("ATTLOG_RAW_LENGTH=" . strlen($rawBody));
    //     $this->_log("ATTLOG_RAW_BODY=" . substr($rawBody, 0, 1000));

    //     // Fallback: some ZKTeco firmware sends as form POST
    //     if (empty(trim($rawBody))) {
    //         $this->_log("ATTLOG_WARN raw body empty, checking _POST");
    //         $this->_log("ATTLOG_POST_DUMP=" . json_encode($_POST));
    //     }

    //     if (empty(trim($rawBody))) {
    //         $this->_log("ATTLOG_EMPTY nothing to process, sending OK");
    //         echo "OK";
    //         return;
    //     }

    //     $lines = explode("\n", trim($rawBody));
    //     $this->_log("ATTLOG_LINE_COUNT=" . count($lines));

    //     $saved = 0;

    //     foreach ($lines as $i => $line) {
    //         $line = trim($line);
    //         if (empty($line)) continue;

    //         $this->_log("ATTLOG_LINE[$i] raw=$line");

    //         $parts = preg_split('/\t/', $line);
    //         $this->_log("ATTLOG_LINE[$i] parts=" . json_encode($parts) . " count=" . count($parts));

    //         if (count($parts) < 2) {
    //             $this->_log("ATTLOG_LINE[$i] SKIP_TOO_FEW_PARTS");
    //             continue;
    //         }

    //         $pin      = trim($parts[0]);
    //         $datetime = trim($parts[1]);
    //         $verified = isset($parts[2]) ? trim($parts[2]) : '0';
    //         $status   = isset($parts[3]) ? trim($parts[3]) : '0';

    //         $this->_log("ATTLOG_LINE[$i] pin=$pin datetime=$datetime verified=$verified status=$status");

    //         if (empty($pin) || empty($datetime)) {
    //             $this->_log("ATTLOG_LINE[$i] SKIP_EMPTY_PIN_OR_DATETIME");
    //             continue;
    //         }

    //         // Save raw punch to attendance_logs
    //         $this->AttendanceLog->create();
    //         $logSaved = $this->AttendanceLog->save(array(
    //             'employee_id' => $pin,
    //             'punch_time'  => $datetime,
    //             'device_id'   => $sn,
    //             'verify_type' => $verified,
    //             'status'      => $status,
    //         ));
    //         $this->_log("ATTLOG_LINE[$i] raw_log_save=" . ($logSaved ? 'OK id=' . $this->AttendanceLog->id : 'FAILED'));

    //         // Process into DTR
    //         $result = $this->_processPunch($pin, $datetime);
    //         $this->_log("ATTLOG_LINE[$i] dtr_result=" . json_encode($result));

    //         if ($result['success']) $saved++;
    //     }

    //     $this->_setDeviceStamp($sn, time());
    //     $this->_log("ATTLOG_DONE sn=$sn saved=$saved total_lines=" . count($lines));

    //     // echo "OK";
    // //     $saved       = 0;
    // // $lastStamp   = $this->_getDeviceStamp($sn); // keep old stamp as fallback
    // // $latestPunch = $lastStamp;                   // track furthest punch timestamp

    // // foreach ($lines as $i => $line) {
    // //     $line = trim($line);
    // //     if (empty($line)) continue;

    // //     $parts    = preg_split('/\t/', $line);
    // //     $pin      = trim($parts[0]);
    // //     $datetime = trim($parts[1]);

    // //     // Track the latest punch timestamp seen in this batch
    // //     $punch_ts = strtotime($datetime);
    // //     if ($punch_ts && $punch_ts > $latestPunch) {
    // //         $latestPunch = $punch_ts;
    // //     }

    // //       // Save raw log
    // //     $this->AttendanceLog->create();
    // //     $logSaved = $this->AttendanceLog->save([...]);

    // //     // Process into DTR
    // //     $result = $this->_processPunch($pin, $datetime);
    // //     if ($result['success']) $saved++;
    // // }

    // // // ✅ Only advance stamp if we actually processed something
    // // // ✅ Use the latest PUNCH timestamp, not server time
    // // if ($saved > 0) {
    // //     $this->_setDeviceStamp($sn, $latestPunch);
    // //     $this->_log("STAMP_ADVANCED sn=$sn to=$latestPunch (from punch timestamps)");
    // // } else {
    // //     $this->_log("STAMP_UNCHANGED sn=$sn no punches saved, device will resend");
    // // }

    // // $this->_log("ATTLOG_DONE sn=$sn saved=$saved total_lines=" . count($lines));
    // // echo "OK";
    // }

    // =========================================================================
    // PRIVATE — DTR PROCESSING CORE
    // =========================================================================

    // private function _processPunch($pin, $datetime)
    // {
    //     $this->_log("PROCESS_START pin=$pin datetime=$datetime");

    //     // 1. Find employee
    //     $employee = $this->Employee->find('first', array(
    //         'conditions' => array(
    //             'Employee.visible'        => true,
    //             'Employee.employeeNumber' => $pin,
    //         ),
    //     ));

    //     $this->_log("PROCESS_FIND_EMP pin=$pin found=" . (!empty($employee) ? 'YES id=' . $employee['Employee']['id'] : 'NO'));

    //     if (empty($employee)) {
    //         $padded = array_unique(array_filter(array(
    //             str_pad($pin, 2, '0', STR_PAD_LEFT),
    //             str_pad($pin, 3, '0', STR_PAD_LEFT),
    //             str_pad($pin, 4, '0', STR_PAD_LEFT),
    //             str_pad($pin, 5, '0', STR_PAD_LEFT),
    //         ), function ($v) use ($pin) { return $v !== $pin; }));

    //         $this->_log("PROCESS_FIND_EMP_PADDED trying=" . json_encode(array_values($padded)));

    //         $employee = $this->Employee->find('first', array(
    //             'conditions' => array(
    //                 'Employee.visible'        => true,
    //                 'Employee.employeeNumber' => array_values($padded),
    //             ),
    //         ));

    //         $this->_log("PROCESS_FIND_EMP_PADDED found=" . (!empty($employee) ? 'YES id=' . $employee['Employee']['id'] : 'NO'));
    //     }

    //     if (empty($employee)) {
    //         $this->_log("PROCESS_ERROR EMPLOYEE_NOT_FOUND pin=$pin");
    //         return ['success' => false, 'message' => "Employee not found for PIN=$pin"];
    //     }

    //     $employee_id = (int)$employee['Employee']['id'];
    //     $empNumber   = $employee['Employee']['employeeNumber'];

    //     $this->_log("PROCESS_EMP_OK empNumber=$empNumber id=$employee_id");

    //     // 2. Parse datetime
    //     $punch_ts   = strtotime($datetime);
    //     $punch_date = date('Y-m-d', $punch_ts);
    //     $punch_time = date('Y-m-d H:i', $punch_ts);

    //     $this->_log("PROCESS_DATETIME raw=$datetime parsed_ts=$punch_ts date=$punch_date time=$punch_time");

    //     if ($punch_ts === false || $punch_ts <= 0) {
    //         $this->_log("PROCESS_ERROR INVALID_DATETIME=$datetime");
    //         return ['success' => false, 'message' => "Invalid datetime=$datetime"];
    //     }

    //     // 3. Get DTR sub for today
    //     $this->_log("PROCESS_DTR_LOOKUP empNumber=$empNumber date=$punch_date");
    //     $sub = $this->_getDtrSub($empNumber, $punch_date);
    //     $this->_log("PROCESS_DTR_SUB=" . json_encode($sub));

    //     if (empty($sub)) {
    //         $this->_log("PROCESS_ERROR NO_DTR empNumber=$empNumber date=$punch_date");
    //         return ['success' => false, 'message' => "No DTR record found for empNumber=$empNumber date=$punch_date"];
    //     }

    //     $sub_id = (int)$sub['id'];
    //     $this->_log("PROCESS_DTR_FIELDS sub_id=$sub_id am_in=" . ($sub['am_in'] ?: 'empty')
    //         . " am_out=" . ($sub['am_out'] ?: 'empty')
    //         . " pm_in="  . ($sub['pm_in']  ?: 'empty')
    //         . " pm_out=" . ($sub['pm_out'] ?: 'empty')
    //         . " ot_in="  . ($sub['ot_in']  ?: 'empty')
    //         . " ot_out=" . ($sub['ot_out'] ?: 'empty'));

    //     // 4. Find next empty field in sequence
    //     $sequence    = ['am_in', 'am_out', 'pm_in', 'pm_out', 'ot_in', 'ot_out'];
    //     $targetField = null;

    //     foreach ($sequence as $field) {
    //         if (empty($sub[$field])) {
    //             $targetField = $field;
    //             $this->_log("PROCESS_TARGET_FIELD=$field");
    //             break;
    //         }
    //         $this->_log("PROCESS_FIELD_FILLED $field=" . $sub[$field]);
    //     }

    //     if (is_null($targetField)) {
    //         $this->_log("PROCESS_ERROR ALL_FIELDS_FILLED sub_id=$sub_id");
    //         return ['success' => false, 'message' => "All punch fields already filled for sub_id=$sub_id"];
    //     }

    //     // 5. Save
    //     $this->_log("PROCESS_SAVING sub_id=$sub_id field=$targetField value=$punch_time");

    //     // Floor to nearest 5 min only for IN punches
    //     $inFields   = ['am_in', 'pm_in', 'ot_in'];
    //     $save_time  = in_array($targetField, $inFields)
    //         ? date('Y-m-d H:i', $this->_floorToFiveMinutes(strtotime($punch_time)))
    //         : $punch_time;

    //     $this->_log("PROCESS_SAVE_TIME field=$targetField raw=$punch_time saved=$save_time");

    //     $saved = $this->DailyTimeRecordSub->save(
    //         array('DailyTimeRecordSub' => array(
    //             'id'         => $sub_id,
    //             $targetField => $save_time,
    //         )),
    //         array('validate' => false, 'callbacks' => true)
    //     );

    //     $this->_log("PROCESS_SAVE_RESULT=" . ($saved ? 'OK' : 'FAILED'));

    //     if (!$saved) {
    //         $this->_log("PROCESS_ERROR SAVE_FAILED sub_id=$sub_id field=$targetField");
    //         return ['success' => false, 'message' => "Failed to save $targetField for sub_id=$sub_id"];
    //     }

    //     // 6. Update employee last_log
    //     $empSaved = $this->Employee->save(
    //         array('Employee' => array(
    //             'id'       => $employee_id,
    //             'last_log' => $punch_time,
    //         )),
    //         array('validate' => false, 'callbacks' => false)
    //     );
    //     $this->_log("PROCESS_EMP_UPDATE last_log=$punch_time save=" . ($empSaved ? 'OK' : 'FAILED'));

    //     $this->_log("PROCESS_SUCCESS empNumber=$empNumber field=$targetField punch=$punch_time");

    //     return [
    //         'success'    => true,
    //         'message'    => "Saved → $targetField for employee=$empNumber date=$punch_date",
    //         'field'      => $targetField,
    //         'punch_time' => $punch_time,
    //     ];
    // }

    //     private function _processPunch($pin, $datetime)
    // {
    //     $this->_log("PROCESS_START pin=$pin datetime=$datetime");

    //     // 1. Find employee
    //     $employee = $this->Employee->find('first', array(
    //         'conditions' => array(
    //             'Employee.visible'        => true,
    //             'Employee.employeeNumber' => $pin,
    //         ),
    //     ));

    //     $this->_log("PROCESS_FIND_EMP pin=$pin found=" . (!empty($employee) ? 'YES id=' . $employee['Employee']['id'] : 'NO'));

    //     if (empty($employee)) {
    //         $padded = array_unique(array_filter(array(
    //             str_pad($pin, 2, '0', STR_PAD_LEFT),
    //             str_pad($pin, 3, '0', STR_PAD_LEFT),
    //             str_pad($pin, 4, '0', STR_PAD_LEFT),
    //             str_pad($pin, 5, '0', STR_PAD_LEFT),
    //         ), function ($v) use ($pin) { return $v !== $pin; }));

    //         $this->_log("PROCESS_FIND_EMP_PADDED trying=" . json_encode(array_values($padded)));

    //         $employee = $this->Employee->find('first', array(
    //             'conditions' => array(
    //                 'Employee.visible'        => true,
    //                 'Employee.employeeNumber' => array_values($padded),
    //             ),
    //         ));

    //         $this->_log("PROCESS_FIND_EMP_PADDED found=" . (!empty($employee) ? 'YES id=' . $employee['Employee']['id'] : 'NO'));
    //     }

    //     if (empty($employee)) {
    //         $this->_log("PROCESS_ERROR EMPLOYEE_NOT_FOUND pin=$pin");
    //         return ['success' => false, 'message' => "Employee not found for PIN=$pin"];
    //     }

    //     $employee_id = (int)$employee['Employee']['id'];
    //     $empNumber   = $employee['Employee']['employeeNumber'];

    //     $this->_log("PROCESS_EMP_OK empNumber=$empNumber id=$employee_id");

    //     // 2. Parse datetime
    //     $punch_ts   = strtotime($datetime);
    //     $punch_date = date('Y-m-d', $punch_ts);
    //     $punch_time = date('Y-m-d H:i', $punch_ts);

    //     $this->_log("PROCESS_DATETIME raw=$datetime parsed_ts=$punch_ts date=$punch_date time=$punch_time");

    //     if ($punch_ts === false || $punch_ts <= 0) {
    //         $this->_log("PROCESS_ERROR INVALID_DATETIME=$datetime");
    //         return ['success' => false, 'message' => "Invalid datetime=$datetime"];
    //     }

    //     // 3. Get DTR sub for today
    //     $this->_log("PROCESS_DTR_LOOKUP empNumber=$empNumber date=$punch_date");
    //     $sub = $this->_getDtrSub($empNumber, $punch_date);
    //     $this->_log("PROCESS_DTR_SUB=" . json_encode($sub));

    //     if (empty($sub)) {
    //         $this->_log("PROCESS_ERROR NO_DTR empNumber=$empNumber date=$punch_date");
    //         return ['success' => false, 'message' => "No DTR record found for empNumber=$empNumber date=$punch_date"];
    //     }

    //     $sub_id = (int)$sub['id'];
    //     $this->_log("PROCESS_DTR_FIELDS sub_id=$sub_id am_in=" . ($sub['am_in'] ?: 'empty')
    //         . " am_out=" . ($sub['am_out'] ?: 'empty')
    //         . " pm_in="  . ($sub['pm_in']  ?: 'empty')
    //         . " pm_out=" . ($sub['pm_out'] ?: 'empty')
    //         . " ot_in="  . ($sub['ot_in']  ?: 'empty')
    //         . " ot_out=" . ($sub['ot_out'] ?: 'empty'));

    //     // 4. Find next empty field in sequence
    //     $sequence    = ['am_in', 'am_out', 'pm_in', 'pm_out', 'ot_in', 'ot_out'];
    //     $targetField = null;

    //     foreach ($sequence as $field) {
    //         if (empty($sub[$field])) {
    //             $targetField = $field;
    //             $this->_log("PROCESS_TARGET_FIELD=$field");
    //             break;
    //         }
    //         $this->_log("PROCESS_FIELD_FILLED $field=" . $sub[$field]);
    //     }

    //     if (is_null($targetField)) {
    //         $this->_log("PROCESS_ERROR ALL_FIELDS_FILLED sub_id=$sub_id");
    //         return ['success' => false, 'message' => "All punch fields already filled for sub_id=$sub_id"];
    //     }

    //     // 5. Save — floor to nearest 5 min only for IN punches
    //     $this->_log("PROCESS_SAVING sub_id=$sub_id field=$targetField value=$punch_time");

    //     $inFields  = ['am_in', 'pm_in', 'ot_in'];
    //     $save_time = in_array($targetField, $inFields)
    //         ? date('Y-m-d H:i', $this->_floorToFiveMinutes(strtotime($punch_time)))
    //         : $punch_time;

    //     $this->_log("PROCESS_SAVE_TIME field=$targetField raw=$punch_time saved=$save_time");

    //     $saved = $this->DailyTimeRecordSub->save(
    //         array('DailyTimeRecordSub' => array(
    //             'id'         => $sub_id,
    //             $targetField => $save_time,
    //         )),
    //         array('validate' => false, 'callbacks' => true)
    //     );

    //     $this->_log("PROCESS_SAVE_RESULT=" . ($saved ? 'OK' : 'FAILED'));

    //     if (!$saved) {
    //         $this->_log("PROCESS_ERROR SAVE_FAILED sub_id=$sub_id field=$targetField");
    //         return ['success' => false, 'message' => "Failed to save $targetField for sub_id=$sub_id"];
    //     }

    //     // 6. Update employee last_log
    //     $empSaved = $this->Employee->save(
    //         array('Employee' => array(
    //             'id'       => $employee_id,
    //             'last_log' => $punch_time,
    //         )),
    //         array('validate' => false, 'callbacks' => false)
    //     );
    //     $this->_log("PROCESS_EMP_UPDATE last_log=$punch_time save=" . ($empSaved ? 'OK' : 'FAILED'));

    //     $this->_log("PROCESS_SUCCESS empNumber=$empNumber field=$targetField punch=$punch_time");

    //     return [
    //         'success'    => true,
    //         'message'    => "Saved → $targetField for employee=$empNumber date=$punch_date",
    //         'field'      => $targetField,
    //         'punch_time' => $punch_time,
    //     ];
    // }

    //     private function _processPunch($pin, $datetime)
    // {
    //     $this->_log("PROCESS_START pin=$pin datetime=$datetime");

    //     // 1. Find employee
    //     $employee = $this->Employee->find('first', array(
    //         'conditions' => array(
    //             'Employee.visible'        => true,
    //             'Employee.employeeNumber' => $pin,
    //         ),
    //     ));

    //     $this->_log("PROCESS_FIND_EMP pin=$pin found=" . (!empty($employee) ? 'YES id=' . $employee['Employee']['id'] : 'NO'));

    //     if (empty($employee)) {
    //         $padded = array_unique(array_filter(array(
    //             str_pad($pin, 2, '0', STR_PAD_LEFT),
    //             str_pad($pin, 3, '0', STR_PAD_LEFT),
    //             str_pad($pin, 4, '0', STR_PAD_LEFT),
    //             str_pad($pin, 5, '0', STR_PAD_LEFT),
    //         ), function ($v) use ($pin) { return $v !== $pin; }));

    //         $this->_log("PROCESS_FIND_EMP_PADDED trying=" . json_encode(array_values($padded)));

    //         $employee = $this->Employee->find('first', array(
    //             'conditions' => array(
    //                 'Employee.visible'        => true,
    //                 'Employee.employeeNumber' => array_values($padded),
    //             ),
    //         ));

    //         $this->_log("PROCESS_FIND_EMP_PADDED found=" . (!empty($employee) ? 'YES id=' . $employee['Employee']['id'] : 'NO'));
    //     }

    //     if (empty($employee)) {
    //         $this->_log("PROCESS_ERROR EMPLOYEE_NOT_FOUND pin=$pin");
    //         return ['success' => false, 'message' => "Employee not found for PIN=$pin"];
    //     }

    //     $employee_id = (int)$employee['Employee']['id'];
    //     $empNumber   = $employee['Employee']['employeeNumber'];

    //     $this->_log("PROCESS_EMP_OK empNumber=$empNumber id=$employee_id");

    //     // 2. Parse datetime
    //     $punch_ts   = strtotime($datetime);
    //     $punch_date = date('Y-m-d', $punch_ts);
    //     $punch_time = date('Y-m-d H:i', $punch_ts);

    //     $this->_log("PROCESS_DATETIME raw=$datetime parsed_ts=$punch_ts date=$punch_date time=$punch_time");

    //     if ($punch_ts === false || $punch_ts <= 0) {
    //         $this->_log("PROCESS_ERROR INVALID_DATETIME=$datetime");
    //         return ['success' => false, 'message' => "Invalid datetime=$datetime"];
    //     }

    //     // 3. Get DTR sub for today
    //     $this->_log("PROCESS_DTR_LOOKUP empNumber=$empNumber date=$punch_date");
    //     $sub = $this->_getDtrSub($empNumber, $punch_date);
    //     $this->_log("PROCESS_DTR_SUB=" . json_encode($sub));

    //     if (empty($sub)) {
    //         $this->_log("PROCESS_ERROR NO_DTR empNumber=$empNumber date=$punch_date");
    //         return ['success' => false, 'message' => "No DTR record found for empNumber=$empNumber date=$punch_date"];
    //     }

    //     $sub_id = (int)$sub['id'];
    //     $this->_log("PROCESS_DTR_FIELDS sub_id=$sub_id am_in=" . ($sub['am_in'] ?: 'empty')
    //         . " am_out=" . ($sub['am_out'] ?: 'empty')
    //         . " pm_in="  . ($sub['pm_in']  ?: 'empty')
    //         . " pm_out=" . ($sub['pm_out'] ?: 'empty')
    //         . " ot_in="  . ($sub['ot_in']  ?: 'empty')
    //         . " ot_out=" . ($sub['ot_out'] ?: 'empty'));

    //     // 4. Determine target field using time windows
    //     //
    //     //  AM_IN  window : 08:30 – 12:59  (first punch of the day, AM zone)
    //     //  AM_OUT window : 13:00 – 13:58
    //     //  PM_IN  window : 14:00 – 17:59  (first punch of the PM zone)
    //     //  PM_OUT window : 18:00 – 18:04
    //     //  OT_IN  window : 18:05 – 18:30  (≥18:06 per spec, using 18:05 as safe floor)
    //     //  OT_OUT window : 18:31+

    //     $punch_hhmm = (int)date('Hi', $punch_ts);   // e.g. 0830, 1300, 1801

    //     $this->_log("PROCESS_WINDOW_CHECK punch_hhmm=$punch_hhmm");

    //     $targetField = $this->_resolveTargetField($sub, $punch_hhmm);

    //     $this->_log("PROCESS_TARGET_FIELD resolved=" . ($targetField ?: 'NULL'));

    //     if (is_null($targetField)) {
    //         $this->_log("PROCESS_ERROR NO_TARGET_FIELD sub_id=$sub_id punch_hhmm=$punch_hhmm");
    //         return ['success' => false, 'message' => "No matching punch window or field already filled for sub_id=$sub_id at time=$punch_time"];
    //     }

    //     // 5. Floor to nearest 5 min only for IN punches, then save
    //     $inFields  = ['am_in', 'pm_in', 'ot_in'];
    //     $save_time = in_array($targetField, $inFields)
    //         ? date('Y-m-d H:i', $this->_floorToFiveMinutes(strtotime($punch_time)))
    //         : $punch_time;

    //     $this->_log("PROCESS_SAVE_TIME field=$targetField raw=$punch_time saved=$save_time");

    //     $saved = $this->DailyTimeRecordSub->save(
    //         array('DailyTimeRecordSub' => array(
    //             'id'         => $sub_id,
    //             $targetField => $save_time,
    //         )),
    //         array('validate' => false, 'callbacks' => true)
    //     );

    //     $this->_log("PROCESS_SAVE_RESULT=" . ($saved ? 'OK' : 'FAILED'));

    //     if (!$saved) {
    //         $this->_log("PROCESS_ERROR SAVE_FAILED sub_id=$sub_id field=$targetField");
    //         return ['success' => false, 'message' => "Failed to save $targetField for sub_id=$sub_id"];
    //     }

    //     // 6. Update employee last_log
    //     $empSaved = $this->Employee->save(
    //         array('Employee' => array(
    //             'id'       => $employee_id,
    //             'last_log' => $punch_time,
    //         )),
    //         array('validate' => false, 'callbacks' => false)
    //     );
    //     $this->_log("PROCESS_EMP_UPDATE last_log=$punch_time save=" . ($empSaved ? 'OK' : 'FAILED'));

    //     $this->_log("PROCESS_SUCCESS empNumber=$empNumber field=$targetField punch=$punch_time");

    //     return [
    //         'success'    => true,
    //         'message'    => "Saved → $targetField for employee=$empNumber date=$punch_date",
    //         'field'      => $targetField,
    //         'punch_time' => $punch_time,
    //     ];
    // }

    // /**
    //  * Resolve which DTR field should receive this punch based on the
    //  * punch time window AND whether the field is still empty.
    //  *
    //  * Time windows (HHMM integer comparison):
    //  *  AM_IN  :  0830 – 1259   first punch of the day
    //  *  AM_OUT :  1300 – 1358
    //  *  PM_IN  :  1400 – 1759   first punch of the PM block
    //  *  PM_OUT :  1800 – 1804
    //  *  OT_IN  :  1805 – 1830
    //  *  OT_OUT :  1831+
    //  *
    //  * Special rule – if am_in is still empty and the punch falls in the
    //  * AM_OUT/PM_IN/PM_OUT windows, we treat it as am_in (late IN punch)
    //  * so the first log of the day is never skipped.
    //  */
    // private function _resolveTargetField(array $sub, $punch_hhmm)
    // {
    //     // ── Window definitions ──────────────────────────────────────────
    //     // Each entry: [field, window_start (HHMM), window_end (HHMM)]
    //     $windows = [
    //         ['am_in',  830,  1259],
    //         ['am_out', 1300, 1358],
    //         ['pm_in',  1400, 1759],
    //         ['pm_out', 1800, 1804],
    //         ['ot_in',  1805, 1830],
    //         ['ot_out', 1831, 9999],
    //     ];

    //     // ── Find which window the punch falls into ───────────────────────
    //     $windowField = null;
    //     foreach ($windows as list($field, $start, $end)) {
    //         if ($punch_hhmm >= $start && $punch_hhmm <= $end) {
    //             $windowField = $field;
    //             break;
    //         }
    //     }

    //     $this->_log("RESOLVE_WINDOW punch_hhmm=$punch_hhmm windowField=" . ($windowField ?: 'NONE'));

    //     // Punch is outside every defined window (e.g. before 08:30)
    //     if ($windowField === null) {
    //         return null;
    //     }

    //     // ── Special rule: first log of the day must fill am_in ───────────
    //     // If am_in is empty and the window says am_out / pm_in / pm_out,
    //     // redirect to am_in so the employee's arrival is always recorded.
    //     if (empty($sub['am_in']) && in_array($windowField, ['am_out', 'pm_in', 'pm_out'])) {
    //         $this->_log("RESOLVE_REDIRECT windowField=$windowField → am_in (am_in still empty)");
    //         $windowField = 'am_in';
    //     }

    //     // ── If the window field is already filled, try the next logical ──
    //     // field in the IN→OUT pairing for that block so a duplicate punch
    //     // in the same window is gracefully handled.
    //     $fallback = [
    //         'am_in'  => 'am_out',
    //         'am_out' => null,       // no fallback; can't overwrite pm
    //         'pm_in'  => 'pm_out',
    //         'pm_out' => null,
    //         'ot_in'  => 'ot_out',
    //         'ot_out' => null,
    //     ];

    //     if (!empty($sub[$windowField])) {
    //         $next = isset($fallback[$windowField]) ? $fallback[$windowField] : null;
    //         $this->_log("RESOLVE_FIELD_FILLED windowField=$windowField next=" . ($next ?: 'NULL'));

    //         if ($next !== null && empty($sub[$next])) {
    //             $this->_log("RESOLVE_USE_FALLBACK $windowField → $next");
    //             return $next;
    //         }

    //         // Both window field and fallback are filled – nothing to do
    //         $this->_log("RESOLVE_BOTH_FILLED windowField=$windowField");
    //         return null;
    //     }

    //     return $windowField;
    // }










    private function _processPunch($pin, $datetime)
    {
        $this->_log("PROCESS_START pin=$pin datetime=$datetime");

        // Normalize PIN variants so "171" can match "EMP-00171", "00171", etc.
        $pin = preg_replace('/^EMP-0*(\d+)$/', '$1', $pin);
        $this->_log("PROCESS_NORMALIZE pin=$pin");

        // 1. Find employee
        $employee = $this->Employee->find('first', array(
            'conditions' => array(
                'Employee.visible'        => true,
                'Employee.employeeNumber' => $pin,
            ),
        ));

        $this->_log("PROCESS_FIND_EMP pin=$pin found=" . (!empty($employee) ? 'YES id=' . $employee['Employee']['id'] : 'NO'));

        if (empty($employee)) {
            $variants = array_unique(array(
                $pin,
                ltrim($pin, '0'),
                str_pad($pin, 4, '0', STR_PAD_LEFT),
                str_pad($pin, 5, '0', STR_PAD_LEFT),
                'EMP-' . ltrim($pin, '0'),
                'EMP-' . str_pad(ltrim($pin, '0'), 5, '0', STR_PAD_LEFT),
            ));

            $variants = array_values(array_filter($variants));

            $this->_log("PROCESS_FIND_EMP_VARIANTS trying=" . json_encode($variants));

            $employee = $this->Employee->find('first', array(
                'conditions' => array(
                    'Employee.visible'        => true,
                    'Employee.employeeNumber' => $variants,
                ),
            ));

            $this->_log("PROCESS_FIND_EMP_VARIANTS found=" . (!empty($employee) ? 'YES id=' . $employee['Employee']['id'] : 'NO'));
        }

        if (empty($employee)) {
            $this->_log("PROCESS_ERROR EMPLOYEE_NOT_FOUND pin=$pin");
            return ['success' => false, 'message' => "Employee not found for PIN=$pin"];
        }

        $employee_id = (int)$employee['Employee']['id'];
        $empNumber   = $employee['Employee']['employeeNumber'];

        $this->_log("PROCESS_EMP_OK empNumber=$empNumber id=$employee_id");

        // 2. Parse datetime
        $punch_ts   = strtotime($datetime);
        $punch_date = date('Y-m-d', $punch_ts);
        $punch_time = date('Y-m-d H:i', $punch_ts);

        $this->_log("PROCESS_DATETIME raw=$datetime parsed_ts=$punch_ts date=$punch_date time=$punch_time");

        if ($punch_ts === false || $punch_ts <= 0) {
            $this->_log("PROCESS_ERROR INVALID_DATETIME=$datetime");
            return ['success' => false, 'message' => "Invalid datetime=$datetime"];
        }

        // 3. Get DTR sub for today
        $this->_log("PROCESS_DTR_LOOKUP empNumber=$empNumber date=$punch_date");
        $sub = $this->_getDtrSub($empNumber, $punch_date);
        $this->_log("PROCESS_DTR_SUB=" . json_encode($sub));

        if (empty($sub)) {
            $this->_log("PROCESS_ERROR NO_DTR empNumber=$empNumber date=$punch_date");
            return ['success' => false, 'message' => "No DTR record found for empNumber=$empNumber date=$punch_date"];
        }

        $sub_id = (int)$sub['id'];
        $this->_log("PROCESS_DTR_FIELDS sub_id=$sub_id am_in=" . ($sub['am_in'] ?: 'empty')
            . " am_out=" . ($sub['am_out'] ?: 'empty')
            . " pm_in="  . ($sub['pm_in']  ?: 'empty')
            . " pm_out=" . ($sub['pm_out'] ?: 'empty')
            . " ot_in="  . ($sub['ot_in']  ?: 'empty')
            . " ot_out=" . ($sub['ot_out'] ?: 'empty'));

        // 4. Resolve target field via time-window
        //
        //  AM_IN  : 08:30 – 12:59
        //  AM_OUT : 13:00 – 13:58
        //  PM_IN  : 14:00 – 17:59
        //  PM_OUT : 18:00 – 18:04
        //  OT_IN  : 18:05 – 18:30
        //  OT_OUT : 18:31+

        // $punch_hhmm = (int)date('Hi', $punch_ts);
        // $this->_log("PROCESS_WINDOW_CHECK punch_hhmm=$punch_hhmm");

        // $targetField = $this->_resolveTargetField($sub, $punch_hhmm);
        // $this->_log("PROCESS_TARGET_FIELD resolved=" . ($targetField ?: 'NULL'));

        // 4. Resolve target field via first/last-in-window check against attendance_logs
        $sn = isset($_GET['SN']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['SN']) : 'UNKNOWN';
        $this->_log("PROCESS_RESOLVE pin=$pin datetime=$datetime");

        $targetField = $this->_resolveDtrField($pin, $sn, $datetime);
        $this->_log("PROCESS_TARGET_FIELD resolved=" . ($targetField ?: 'NULL'));

        if (is_null($targetField)) {
            $this->_log("PROCESS_ERROR NO_TARGET_FIELD sub_id=$sub_id punch_hhmm=$punch_hhmm");
            return ['success' => false, 'message' => "No matching window or all fields filled for sub_id=$sub_id at time=$punch_time"];
        }

        // 5. Save — floor to nearest 5 min only for IN punches
        $inFields  = ['am_in', 'pm_in', 'ot_in'];
        $save_time = in_array($targetField, $inFields)
            ? date('Y-m-d H:i', $this->_floorToFiveMinutes(strtotime($punch_time)))
            : $punch_time;

        $this->_log("PROCESS_SAVE_TIME field=$targetField raw=$punch_time saved=$save_time");

        $saved = $this->DailyTimeRecordSub->save(
            array('DailyTimeRecordSub' => array(
                'id'         => $sub_id,
                $targetField => $save_time,
            )),
            array('validate' => false, 'callbacks' => true)
        );

        $this->_log("PROCESS_SAVE_RESULT=" . ($saved ? 'OK' : 'FAILED'));

        if (!$saved) {
            $this->_log("PROCESS_ERROR SAVE_FAILED sub_id=$sub_id field=$targetField");
            return ['success' => false, 'message' => "Failed to save $targetField for sub_id=$sub_id"];
        }

        // 6. Update employee last_log
        $empSaved = $this->Employee->save(
            array('Employee' => array(
                'id'       => $employee_id,
                'last_log' => $punch_time,
            )),
            array('validate' => false, 'callbacks' => false)
        );
        $this->_log("PROCESS_EMP_UPDATE last_log=$punch_time save=" . ($empSaved ? 'OK' : 'FAILED'));

        $this->_log("PROCESS_SUCCESS empNumber=$empNumber field=$targetField punch=$punch_time");

        return [
            'success'    => true,
            'message'    => "Saved → $targetField for employee=$empNumber date=$punch_date",
            'field'      => $targetField,
            'punch_time' => $punch_time,
        ];
    }

    /**
     * Resolve target DTR field by time window.
     *
     * Windows (HHMM):
     *   am_in  :  830 – 1259   AM arrival
     *   am_out : 1300 – 1358   lunch out
     *   pm_in  : 1400 – 1759   PM arrival
     *   pm_out : 1800 – 1804   end of day
     *   ot_in  : 1805 – 1830   OT start
     *   ot_out : 1831+          OT end
     *
     * Rules:
     *  - If am_in is empty and punch lands in am_out/pm_in/pm_out → redirect to am_in (late arrival)
     *  - If am_in is empty and punch lands in ot_in/ot_out → still redirect to am_in
     *  - If window field already filled → try its paired fallback (in→out)
     *  - If both filled → reject
     *  - Outside all windows (before 08:30) → reject
     */
    // private function _resolveTargetField(array $sub, $punch_hhmm)
    // {
    //     $windows = [
    //         ['am_in',   830, 1259],
    //         ['am_out', 1300, 1358],
    //         ['pm_in',  1400, 1759],
    //         ['pm_out', 1800, 1804],
    //         ['ot_in',  1805, 1830],
    //         ['ot_out', 1831, 9999],
    //     ];

    //     // Find window
    //     $windowField = null;
    //     foreach ($windows as $w) {
    //         if ($punch_hhmm >= $w[1] && $punch_hhmm <= $w[2]) {
    //             $windowField = $w[0];
    //             break;
    //         }
    //     }

    //     $this->_log("RESOLVE_WINDOW punch_hhmm=$punch_hhmm windowField=" . ($windowField ?: 'NONE'));

    //     if ($windowField === null) {
    //         $this->_log("WINDOW_REJECT punch_hhmm=$punch_hhmm reason=OUTSIDE_ALL_WINDOWS");
    //         return null;
    //     }

    //     // First punch of the day — always redirect to am_in
    //     if (empty($sub['am_in'])) {
    //         $this->_log("WINDOW_ACCEPT punch_hhmm=$punch_hhmm field=am_in reason=FIRST_PUNCH_OF_DAY (redirected from $windowField)");
    //         return 'am_in';
    //     }

    //     // If window field already filled, try paired OUT fallback
    //     $fallback = [
    //         'am_in'  => 'am_out',
    //         'am_out' => null,
    //         'pm_in'  => 'pm_out',
    //         'pm_out' => null,
    //         'ot_in'  => 'ot_out',
    //         'ot_out' => null,
    //     ];

    //     if (!empty($sub[$windowField])) {
    //         $next = isset($fallback[$windowField]) ? $fallback[$windowField] : null;
    //         $this->_log("RESOLVE_FIELD_FILLED windowField=$windowField fallback=" . ($next ?: 'NULL'));

    //         if ($next !== null && empty($sub[$next])) {
    //             $this->_log("WINDOW_ACCEPT punch_hhmm=$punch_hhmm field=$next reason=FALLBACK_FROM_$windowField");
    //             return $next;
    //         }

    //         $this->_log("WINDOW_REJECT punch_hhmm=$punch_hhmm reason=BOTH_FILLED windowField=$windowField fallback=" . ($next ?: 'NULL'));
    //         return null;
    //     }

    //     $this->_log("WINDOW_ACCEPT punch_hhmm=$punch_hhmm field=$windowField reason=WINDOW_MATCH");
    //     return $windowField;
    // }

    /**
 * Resolve target DTR field by checking if THIS punch is the first/last
 * in its time window (based on all punches in attendance_logs for that day).
 *
 * Windows:
 *   am_in  : 05:00 – 09:59  → FIRST punch in window
 *   am_out : 10:00 – 12:44  → LAST  punch in window
 *   pm_in  : 12:45 – 14:59  → FIRST punch in window
 *   pm_out : 15:00 – 23:59  → LAST  punch in window
 *
 * Returns the field name if this punch qualifies, or null if not.
 */
private function _resolveDtrField($pin, $sn, $datetime)
{
    $db        = $this->AttendanceLog->getDataSource();
    $pin_s     = $db->value($pin, 'string');
    $sn_s      = $db->value($sn,  'string');
    $punch_ts  = strtotime($datetime);
    $date      = date('Y-m-d',       $punch_ts);
    $date_s    = $db->value($date, 'string');
    $time_only = date('H:i:s', $punch_ts);
    $punch_dt  = date('Y-m-d H:i:s', $punch_ts);

    $windows = array(
        // [ field,    window_start, window_end,  pick  ]
        array('am_in',  '05:00:00', '09:59:59', 'first'),
        array('am_out', '10:00:00', '12:44:59', 'last'),
        array('pm_in',  '12:45:00', '14:59:59', 'first'),
        array('pm_out', '15:00:00', '23:59:59', 'last'),
    );

    foreach ($windows as $w) {
        list($field, $start, $end, $pick) = $w;

        // Is this punch inside the window?
        if ($time_only < $start || $time_only > $end) {
            continue;
        }

        $this->_log("RESOLVE_WINDOW_MATCH field=$field range=$start-$end pick=$pick");

        // Find the qualifying punch (first = MIN, last = MAX) in this window
        // for this employee on this day, looking at all punches received so far
        $order   = ($pick === 'first') ? 'ASC' : 'DESC';
        $start_s = $db->value($start, 'string');
        $end_s   = $db->value($end,   'string');

        $rows = $db->query("
            SELECT punch_time
            FROM attendance_logs
            WHERE employee_id      = $pin_s
            AND   DATE(punch_time) = $date_s
            AND   TIME(punch_time) >= $start_s
            AND   TIME(punch_time) <= $end_s
            ORDER BY punch_time $order
            LIMIT 1
        ");

        if (empty($rows)) {
            $this->_log("RESOLVE_NO_PUNCHES_IN_WINDOW field=$field");
            continue;
        }

        // The result key depends on raw query structure — handle both
        $qualifying_time = isset($rows[0]['attendance_logs']['punch_time'])
            ? $rows[0]['attendance_logs']['punch_time']
            : $rows[0][0]['punch_time'];

        // Normalize both sides to YYYY-MM-DD HH:MM:SS for fair comparison
        $qualifying_ts = strtotime($qualifying_time);
        $qualifying_dt = date('Y-m-d H:i:s', $qualifying_ts);

        $this->_log("RESOLVE_QUALIFYING field=$field qualifying=$qualifying_dt vs current=$punch_dt");

        if ($qualifying_dt === $punch_dt) {
            $this->_log("RESOLVE_ACCEPT field=$field reason=" . ($pick === 'first' ? 'FIRST_IN_WINDOW' : 'LAST_IN_WINDOW'));
            return $field;
        }

        // Punch is inside the window but is not the first/last — ignore
        $this->_log("RESOLVE_REJECT field=$field reason=NOT_" . strtoupper($pick) . "_IN_WINDOW");
        return null;
    }

    $this->_log("RESOLVE_REJECT reason=OUTSIDE_ALL_WINDOWS time_only=$time_only");
    return null;
}

    private function _resolveTargetField(array $sub, $punch_hhmm)
    {
        $windows = [
            ['am_in',   830, 1259],
            ['am_out', 1300, 1358],
            ['pm_in',  1400, 1759],
            ['pm_out', 1800, 1804],
            ['ot_in',  1805, 1830],
            ['ot_out', 1831, 9999],
        ];

        // Find window
        $windowField = null;
        foreach ($windows as $w) {
            if ($punch_hhmm >= $w[1] && $punch_hhmm <= $w[2]) {
                $windowField = $w[0];
                break;
            }
        }

        $this->_log("RESOLVE_WINDOW punch_hhmm=$punch_hhmm windowField=" . ($windowField ?: 'NONE'));

        if ($windowField === null) {
            $this->_log("WINDOW_REJECT punch_hhmm=$punch_hhmm reason=OUTSIDE_ALL_WINDOWS");
            return null;
        }

        // First punch redirect — ONLY apply if punch is in AM window (830-1259)
        // If am_in is empty but punch is already in PM/OT range, respect the window
        // so a PM punch doesn't get wrongly saved as am_in
        if (empty($sub['am_in']) && $windowField === 'am_in') {
            $this->_log("WINDOW_ACCEPT punch_hhmm=$punch_hhmm field=am_in reason=FIRST_PUNCH_AM_WINDOW");
            return 'am_in';
        }

        // If window field already filled, try paired OUT fallback
        $fallback = [
            'am_in'  => 'am_out',
            'am_out' => null,
            'pm_in'  => 'pm_out',
            'pm_out' => null,
            'ot_in'  => 'ot_out',
            'ot_out' => null,
        ];

        if (!empty($sub[$windowField])) {
            $next = isset($fallback[$windowField]) ? $fallback[$windowField] : null;
            $this->_log("RESOLVE_FIELD_FILLED windowField=$windowField fallback=" . ($next ?: 'NULL'));

            if ($next !== null && empty($sub[$next])) {
                $this->_log("WINDOW_ACCEPT punch_hhmm=$punch_hhmm field=$next reason=FALLBACK_FROM_$windowField");
                return $next;
            }

            $this->_log("WINDOW_REJECT punch_hhmm=$punch_hhmm reason=BOTH_FILLED windowField=$windowField fallback=" . ($next ?: 'NULL'));
            return null;
        }

        $this->_log("WINDOW_ACCEPT punch_hhmm=$punch_hhmm field=$windowField reason=WINDOW_MATCH");
        return $windowField;
    }
    // =========================================================================
    // PRIVATE — DTR LOOKUP
    // =========================================================================

    /**
     * Round a timestamp DOWN to the nearest 5-minute mark.
     * e.g. 7:58 → 7:55,  8:01 → 8:00,  17:34 → 17:30
     */
    private function _floorToFiveMinutes($timestamp)
    {
        $minutes        = (int)date('i', $timestamp);
        $floored        = floor($minutes / 5) * 5;
        $diff           = $minutes - $floored;
        return $timestamp - ($diff * 60);
    }

    private function _getDtrSub($empNumber, $date)
    {
        $this->_log("DTR_QUERY empNumber=$empNumber date=$date");

        $db        = $this->DailyTimeRecord->getDataSource();
        $empNumber = $db->value($empNumber, 'string');
        $date      = $db->value($date, 'string');

        $result = $this->DailyTimeRecord->query("
            SELECT
                DailyTimeRecordSub.id       AS id,
                DailyTimeRecordSub.date     AS date,
                DailyTimeRecordSub.am_in    AS am_in,
                DailyTimeRecordSub.am_out   AS am_out,
                DailyTimeRecordSub.pm_in    AS pm_in,
                DailyTimeRecordSub.pm_out   AS pm_out,
                DailyTimeRecordSub.ot_in    AS ot_in,
                DailyTimeRecordSub.ot_out   AS ot_out
            FROM daily_time_record_employees AS DailyTimeRecordEmployee
            LEFT JOIN daily_time_record_subs AS DailyTimeRecordSub
                ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id
            WHERE DailyTimeRecordEmployee.visible  = true
            AND   DailyTimeRecordEmployee.selected = true
            AND   DailyTimeRecordEmployee.employeeNumber = $empNumber
            AND   DailyTimeRecordSub.visible = true
            AND   DailyTimeRecordSub.date    = $date
            ORDER BY DailyTimeRecordSub.id DESC
            LIMIT 1
        ");

        $this->_log("DTR_QUERY_RAW=" . json_encode($result));

        if (empty($result)) {
            $this->_log("DTR_QUERY_RESULT=EMPTY");
            return null;
        }

        if (isset($result[0]['DailyTimeRecordSub'])) {
            $this->_log("DTR_QUERY_RESULT=FOUND (keyed by model name)");
            return $result[0]['DailyTimeRecordSub'];
        }

        if (isset($result[0][0])) {
            $this->_log("DTR_QUERY_RESULT=FOUND (keyed by index)");
            return $result[0][0];
        }

        $this->_log("DTR_QUERY_RESULT=WARN unrecognized structure");
        return null;
    }

    // =========================================================================
    // PRIVATE — DEVICE STAMP PERSISTENCE
    // =========================================================================

    private function _getDeviceStamp($sn)
    {
        $file  = $this->_stampFile($sn);
        $stamp = file_exists($file) ? (int)file_get_contents($file) : 0;
        $this->_log("STAMP_GET sn=$sn file=$file stamp=$stamp");
        return $stamp;
    }

    private function _setDeviceStamp($sn, $stamp)
    {
        $file = $this->_stampFile($sn);
        file_put_contents($file, (int)$stamp);
        $this->_log("STAMP_SET sn=$sn stamp=$stamp file=$file");
    }

    private function _stampFile($sn)
    {
        $safe = preg_replace('/[^a-zA-Z0-9_\-]/', '', $sn);
        return TMP . 'biometric_stamp_' . $safe . '.txt';
    }

    // =========================================================================
    // PRIVATE — HELPERS
    // =========================================================================

    private function _getRequestHeaders()
    {
        $headers = array();
        foreach ($_SERVER as $key => $value) {
            if (strpos($key, 'HTTP_') === 0) {
                $header           = str_replace('_', '-', substr($key, 5));
                $headers[$header] = $value;
            }
        }
        return $headers;
    }

    // =========================================================================
    // PRIVATE — LOGGER
    // =========================================================================

    private function _log($msg)
    {
        file_put_contents(
            LOGS . 'biometric.log',
            date('Y-m-d H:i:s') . ' ' . $msg . PHP_EOL,
            FILE_APPEND
        );
    }
}
