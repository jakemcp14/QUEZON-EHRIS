<?php
class AttendanceApiController extends AppController
{
    public $uses = array(
        'AttendanceLog',
        'Employee',
        'SkeletalCrew',
        'DailyTimeRecord',
        'DailyTimeRecordSub',
        'DailyTimeRecordEmployee',
    );
    public $components = array('RequestHandler');

    public function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow(
            'iclock',
            'getTmpLogs',
            'getLogs',
            'processLogs',
            'collectLogs',
            'resetDeviceStamp',
            'debugTable'
        );
        $this->autoRender = false;

        // Ensure tmp table exists
        $this->_createTmpTable();
    }

    // =========================================================================
    // TABLE SETUP
    // =========================================================================

    private function _createTmpTable()
    {
        $db = $this->Employee->getDataSource();
        $db->query("
            CREATE TABLE IF NOT EXISTS tmp_logs_biometrics (
                id                  INT(11)       NOT NULL AUTO_INCREMENT,
                employee_pin        VARCHAR(50)   NOT NULL,
                employee_number     VARCHAR(50)   DEFAULT NULL,
                employee_name       VARCHAR(100)  DEFAULT NULL,
                punch_time          DATETIME      NOT NULL,
                punch_date          DATE          NOT NULL,
                punch_time_only     TIME          NOT NULL,
                device_id           VARCHAR(50)   DEFAULT NULL,
                verify_type         VARCHAR(20)   DEFAULT NULL,
                status              VARCHAR(20)   DEFAULT NULL,
                punch_state         VARCHAR(20)   DEFAULT NULL,
                processed           TINYINT(1)    DEFAULT 0,
                processed_date      DATETIME      DEFAULT NULL,
                dtr_field           VARCHAR(20)   DEFAULT NULL,
                dtr_sub_id          INT(11)       DEFAULT NULL,
                remarks             TEXT,
                created             DATETIME      NOT NULL,
                PRIMARY KEY (id),
                KEY idx_employee_pin  (employee_pin),
                KEY idx_punch_date    (punch_date),
                KEY idx_processed     (processed),
                KEY idx_device        (device_id),
                KEY idx_emp_date      (employee_pin, punch_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    // =========================================================================
    // ICLOCK DEVICE ENDPOINT
    // =========================================================================

    public function iclock()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $_SERVER['REQUEST_URI'];
        $table  = isset($_GET['table']) ? $_GET['table'] : null;
        $sn     = isset($_GET['SN']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['SN']) : 'UNKNOWN';
        $stamp  = isset($_GET['Stamp']) ? $_GET['Stamp'] : 'none';

        $this->_log("===== ICLOCK ===== METHOD=$method SN=$sn TABLE=" . ($table ?: 'none') . " STAMP=$stamp");

        // 1. Device polling for commands
        if ($method === 'GET' && strpos($uri, 'getrequest') !== false) {
            $this->_log("GETREQUEST from $sn");
            echo "OK";
            return;
        }

        // 2. Handshake (GET with no table)
        if ($method === 'GET' && empty($table)) {
            $this->_handshake($sn);
            return;
        }

        // 3. Attendance data push
        if ($method === 'POST' && $table === 'ATTLOG') {
            $this->_receiveAttlog($sn);
            return;
        }

        // 4. Options
        if ($method === 'POST' && $table === 'options') {
            echo "OK";
            return;
        }

        // 5. Device command acknowledgement
        if ($method === 'POST' && strpos($uri, 'devicecmd') !== false) {
            echo "OK";
            return;
        }

        $this->_log("UNHANDLED: $method $uri");
        echo "OK";
    }

    // =========================================================================
    // HANDSHAKE
    // =========================================================================

    private function _handshake($sn)
    {
        $this->_log("HANDSHAKE sn=$sn");
        $stamp = $this->_getDeviceStamp($sn);

        $response  = "GET OPTION FROM: $sn\n";
        $response .= "ATTLOGStamp=$stamp\n";
        $response .= "OPERLOGStamp=9999999999\n";
        $response .= "ATTPHOTOStamp=9999999999\n";
        $response .= "ErrorDelay=30\n";
        $response .= "Delay=10\n";
        $response .= "TransInterval=1\n";
        $response .= "TransFlag=TransData AttLog\n";
        $response .= "TimeZone=8\n";
        $response .= "Realtime=1\n";
        $response .= "Encrypt=0\n";

        header('Content-Type: text/plain');
        echo $response;
    }

    // =========================================================================
    // RECEIVE ATTLOG
    // =========================================================================

    private function _receiveAttlog($sn)
    {
        $rawBody = file_get_contents('php://input');

        $this->_log("==============================");
        $this->_log("ATTLOG FROM: $sn");
        $this->_log("SIZE: " . strlen($rawBody) . " bytes");
        $this->_log("RAW (first 200): " . substr($rawBody, 0, 200));
        $this->_log("==============================");

        if (empty(trim($rawBody))) {
            $this->_log("WARNING: empty body");
            echo "OK";
            return;
        }

        $lines  = explode("\n", trim($rawBody));
        $db     = $this->Employee->getDataSource();
        $saved  = 0;
        $errors = 0;

        foreach ($lines as $i => $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Tab-separated: PIN  DATETIME  VERIFIED  STATUS  ...
            $parts = explode("\t", $line);

            if (count($parts) < 2) {
                $this->_log("LINE " . ($i + 1) . ": not enough fields — skipping [$line]");
                $errors++;
                continue;
            }

            $pin      = trim($parts[0]);
            $datetime = trim($parts[1]);
            $verified = isset($parts[2]) ? trim($parts[2]) : '0';
            $status   = isset($parts[3]) ? trim($parts[3]) : '0';

            if (empty($pin) || empty($datetime)) {
                $this->_log("LINE " . ($i + 1) . ": empty pin or datetime — skipping");
                $errors++;
                continue;
            }

            $punch_ts = strtotime($datetime);
            if ($punch_ts === false || $punch_ts <= 0) {
                $this->_log("LINE " . ($i + 1) . ": bad datetime '$datetime' — skipping");
                $errors++;
                continue;
            }

            $punch_date      = date('Y-m-d',       $punch_ts);
            $punch_time      = date('Y-m-d H:i:s', $punch_ts);
            $punch_time_only = date('H:i:s',        $punch_ts);

            // Enrich with employee info if found
            $employee   = $this->_findEmployee($pin);
            $emp_number = $employee ? $employee['Employee']['employeeNumber'] : null;
            $emp_name   = $employee ? (isset($employee['Employee']['name']) ? $employee['Employee']['name'] : null) : null;

            $this->_log("LINE " . ($i + 1) . ": pin=$pin dt=$punch_time emp=" . ($emp_number ?: 'NOT FOUND'));

            // Duplicate check: same pin + exact same datetime already saved
            $dup = $db->query("
                SELECT id FROM tmp_logs_biometrics
                WHERE employee_pin = " . $db->value($pin,        'string') . "
                AND   punch_time   = " . $db->value($punch_time, 'string') . "
                LIMIT 1
            ");

            if (!empty($dup)) {
                $this->_log("  DUPLICATE — already saved, skipping");
                continue;
            }

            $sql = "INSERT INTO tmp_logs_biometrics
                        (employee_pin, employee_number, employee_name,
                         punch_time, punch_date, punch_time_only,
                         device_id, verify_type, status,
                         processed, created)
                    VALUES (
                        " . $db->value($pin,             'string') . ",
                        " . $db->value($emp_number,      'string') . ",
                        " . $db->value($emp_name,        'string') . ",
                        " . $db->value($punch_time,      'string') . ",
                        " . $db->value($punch_date,      'string') . ",
                        " . $db->value($punch_time_only, 'string') . ",
                        " . $db->value($sn,              'string') . ",
                        " . $db->value($verified,        'string') . ",
                        " . $db->value($status,          'string') . ",
                        0,
                        NOW()
                    )";

            try {
                $db->query($sql);
                $newId = $db->lastInsertId();
                if ($newId > 0) {
                    $saved++;
                    $this->_log("  SAVED id=$newId");
                } else {
                    $errors++;
                    $this->_log("  INSERT ran but returned no id");
                }
            } catch (Exception $e) {
                $errors++;
                $this->_log("  INSERT ERROR: " . $e->getMessage());
            }
        }

        if ($saved > 0) {
            $this->_setDeviceStamp($sn, time());
        }

        $this->_log("ATTLOG DONE sn=$sn saved=$saved errors=$errors total_lines=" . count($lines));
        echo "OK";
    }

    // =========================================================================
    // API: getTmpLogs
    // GET /attendance_api/getTmpLogs
    // Params: from, to, pin, processed, limit, page
    // =========================================================================

    public function getTmpLogs()
    {
        header('Content-Type: application/json');

        $from      = isset($this->request->query['from'])      ? $this->request->query['from']      : date('Y-m-d');
        $to        = isset($this->request->query['to'])        ? $this->request->query['to']        : date('Y-m-d');
        $pin       = isset($this->request->query['pin'])       ? $this->request->query['pin']       : null;
        $processed = isset($this->request->query['processed']) ? $this->request->query['processed'] : null;
        $limit     = isset($this->request->query['limit'])     ? max(1, (int)$this->request->query['limit']) : 1000;
        $page      = isset($this->request->query['page'])      ? max(1, (int)$this->request->query['page'])  : 1;

        if (!$this->_validDate($from) || !$this->_validDate($to)) {
            echo json_encode(['success' => false, 'message' => 'Invalid date. Use YYYY-MM-DD.']);
            return;
        }

        $db    = $this->Employee->getDataSource();
        $where = "WHERE punch_date BETWEEN " . $db->value($from, 'string') . " AND " . $db->value($to, 'string');

        if ($pin !== null) {
            $where .= " AND employee_pin = " . $db->value($pin, 'string');
        }
        if ($processed !== null) {
            $where .= " AND processed = " . (int)$processed;
        }

        $total_res = $db->query("SELECT COUNT(*) as total FROM tmp_logs_biometrics $where");
        $total     = !empty($total_res) ? (int)$total_res[0][0]['total'] : 0;

        $offset = ($page - 1) * $limit;
        $rows   = $db->query("
            SELECT * FROM tmp_logs_biometrics
            $where
            ORDER BY punch_date DESC, punch_time_only DESC
            LIMIT $offset, $limit
        ");

        $logs = [];
        foreach ($rows as $row) {
            $logs[] = $row['tmp_logs_biometrics'];
        }

        echo json_encode([
            'success'    => true,
            'date_range' => "$from to $to",
            'total'      => $total,
            'page'       => $page,
            'limit'      => $limit,
            'pages'      => $total > 0 ? (int)ceil($total / $limit) : 1,
            'data'       => $logs,
        ]);
    }

    // =========================================================================
    // API: getLogs (summary / stats)
    // =========================================================================

    public function getLogs()
    {
        header('Content-Type: application/json');

        $from    = isset($this->request->query['from']) ? $this->request->query['from'] : date('Y-m-d', strtotime('-30 days'));
        $to      = isset($this->request->query['to'])   ? $this->request->query['to']   : date('Y-m-d');
        $summary = isset($this->request->query['summary']);

        $db     = $this->Employee->getDataSource();
        $from_s = $db->value($from, 'string');
        $to_s   = $db->value($to,   'string');

        if ($summary) {
            $rows = $db->query("
                SELECT
                    punch_date,
                    COUNT(*)                                        AS total_logs,
                    SUM(CASE WHEN processed=1 THEN 1 ELSE 0 END)   AS processed_logs,
                    SUM(CASE WHEN processed=0 THEN 1 ELSE 0 END)   AS unprocessed_logs,
                    COUNT(DISTINCT employee_pin)                    AS unique_employees,
                    MIN(punch_time)                                 AS first_punch,
                    MAX(punch_time)                                 AS last_punch
                FROM tmp_logs_biometrics
                WHERE punch_date BETWEEN $from_s AND $to_s
                GROUP BY punch_date
                ORDER BY punch_date DESC
            ");
            $data = array_map(function($r) { return $r[0]; }, $rows);
        } else {
            $rows = $db->query("
                SELECT
                    COUNT(*)                                        AS total_logs,
                    SUM(CASE WHEN processed=1 THEN 1 ELSE 0 END)   AS processed_logs,
                    SUM(CASE WHEN processed=0 THEN 1 ELSE 0 END)   AS unprocessed_logs,
                    COUNT(DISTINCT employee_pin)                    AS unique_employees,
                    MIN(punch_date)                                 AS earliest_date,
                    MAX(punch_date)                                 AS latest_date
                FROM tmp_logs_biometrics
                WHERE punch_date BETWEEN $from_s AND $to_s
            ");
            $data = !empty($rows) ? $rows[0][0] : [];
        }

        echo json_encode([
            'success'    => true,
            'type'       => $summary ? 'summary' : 'stats',
            'date_range' => "$from to $to",
            'data'       => $data,
        ]);
    }

    // =========================================================================
    // API: processLogs
    // GET /attendance_api/processLogs?date=2026-04-06
    // GET /attendance_api/processLogs?from=...&to=...&dry_run=1
    // =========================================================================

    public function processLogs()
    {
        header('Content-Type: application/json');

        $date   = isset($this->request->query['date'])    ? $this->request->query['date']    : null;
        $from   = isset($this->request->query['from'])    ? $this->request->query['from']    : null;
        $to     = isset($this->request->query['to'])      ? $this->request->query['to']      : null;
        $pin    = isset($this->request->query['pin'])     ? $this->request->query['pin']     : null;
        $dryRun = !empty($this->request->query['dry_run']);

        $db = $this->Employee->getDataSource();

        if ($date) {
            $dateWhere = "AND punch_date = " . $db->value($date, 'string');
        } elseif ($from && $to) {
            $dateWhere = "AND punch_date BETWEEN " . $db->value($from, 'string') . " AND " . $db->value($to, 'string');
        } else {
            $dateWhere = "AND punch_date = " . $db->value(date('Y-m-d'), 'string');
        }

        $pinWhere = $pin ? "AND employee_pin = " . $db->value($pin, 'string') : "";

        $rows = $db->query("
            SELECT * FROM tmp_logs_biometrics
            WHERE processed = 0
            $dateWhere
            $pinWhere
            ORDER BY punch_date ASC, punch_time ASC
        ");

        $processed = 0;
        $failed    = 0;
        $ignored   = 0;
        $details   = [];

        foreach ($rows as $row) {
            $log    = $row['tmp_logs_biometrics'];
            $result = $this->_processSingleLog($log, $dryRun);

            if ($result['ignored']) {
                $ignored++;
            } elseif ($result['success']) {
                $processed++;
                if (!$dryRun) {
                    $this->_markLogAsProcessed($log['id'], $result['field']);
                }
            } else {
                $failed++;
            }

            $details[] = $result;
        }

        echo json_encode([
            'success'    => true,
            'dry_run'    => $dryRun,
            'total_logs' => count($rows),
            'processed'  => $processed,
            'ignored'    => $ignored,
            'failed'     => $failed,
            'details'    => $details,
        ]);
    }

    // Alias
    public function collectLogs()
    {
        $this->getTmpLogs();
    }

    // =========================================================================
    // UTILITY: resetDeviceStamp
    // =========================================================================

    public function resetDeviceStamp()
    {
        $sn   = isset($this->request->query['sn'])
            ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $this->request->query['sn'])
            : 'HWM4241200166';
        $file = $this->_stampFile($sn);

        if (file_exists($file)) {
            unlink($file);
            echo "Device stamp reset for: $sn";
        } else {
            echo "No stamp file found for: $sn (nothing to reset)";
        }
    }

    // =========================================================================
    // UTILITY: debugTable
    // =========================================================================

    public function debugTable()
    {
        header('Content-Type: text/plain');
        $db = $this->Employee->getDataSource();

        $tables = $db->query("SHOW TABLES LIKE 'tmp_logs_biometrics'");
        echo "Table exists: " . (empty($tables) ? "NO" : "YES") . "\n\n";

        $structure = $db->query("DESCRIBE tmp_logs_biometrics");
        echo "Columns:\n";
        foreach ($structure as $row) {
            echo sprintf("  %-25s %s\n", $row['COLUMNS']['Field'], $row['COLUMNS']['Type']);
        }

        $count = $db->query("SELECT COUNT(*) as total FROM tmp_logs_biometrics");
        echo "\nTotal records: " . $count[0][0]['total'] . "\n";

        $recent = $db->query("SELECT * FROM tmp_logs_biometrics ORDER BY id DESC LIMIT 10");
        echo "\nLast 10 records:\n";
        if (empty($recent)) {
            echo "  (none)\n";
        } else {
            foreach ($recent as $row) {
                $r = $row['tmp_logs_biometrics'];
                echo "  id={$r['id']} pin={$r['employee_pin']} time={$r['punch_time']} device={$r['device_id']} processed={$r['processed']}\n";
            }
        }
    }

    // =========================================================================
    // PRIVATE: _processSingleLog
    // =========================================================================

    private function _processSingleLog($log, $dryRun = false)
    {
        $result = [
            'id'           => $log['id'],
            'employee_pin' => $log['employee_pin'],
            'punch_time'   => $log['punch_time'],
            'success'      => false,
            'ignored'      => false,
            'field'        => null,
            'message'      => '',
        ];

        // Resolve employee number
        if (!empty($log['employee_number'])) {
            $empNumber = $log['employee_number'];
        } else {
            $employee = $this->_findEmployee($log['employee_pin']);
            if (!$employee) {
                $result['message'] = "Employee not found for pin={$log['employee_pin']}";
                return $result;
            }
            $empNumber = $employee['Employee']['employeeNumber'];
        }

        // Determine which DTR field this punch maps to (time-window + first/last logic)
        $field = $this->_resolveDtrField($log['employee_pin'], $log['punch_date'], $log['punch_time']);

        if ($field === null) {
            $result['ignored'] = true;
            $result['message'] = "Punch {$log['punch_time']} is not the first/last in its window — ignored";
            return $result;
        }

        $dtr = $this->getDtrByDate($empNumber, $log['punch_date']);
        if (!$dtr) {
            $result['message'] = "No DTR record for emp=$empNumber date={$log['punch_date']}";
            return $result;
        }

        // Do not overwrite an already-filled field
        if (!empty($dtr['dtrs'][$field])) {
            $result['ignored'] = true;
            $result['message'] = "$field already filled ({$dtr['dtrs'][$field]})";
            return $result;
        }

        if (!$dryRun) {
            $this->DailyTimeRecordSub->id = $dtr['dtrs']['sub_id'];
            $saved = $this->DailyTimeRecordSub->saveField($field, $log['punch_time']);

            if ($saved) {
                $result['success'] = true;
                $result['field']   = $field;
                $result['message'] = "Saved to $field";
            } else {
                $result['message'] = "saveField() failed for $field";
            }
        } else {
            $result['success'] = true;
            $result['field']   = $field;
            $result['message'] = "[DRY RUN] Would save to $field";
        }

        return $result;
    }

    // =========================================================================
    // PRIVATE: _resolveDtrField
    //
    // Time windows and rules:
    //   am_in  → FIRST punch of the day between 05:00 – 09:59
    //   am_out → LAST  punch of the day between 10:00 – 12:44
    //   pm_in  → FIRST punch of the day between 12:45 – 14:59
    //   pm_out → LAST  punch of the day from  15:00 onwards
    //
    // Returns the field name if this punch is the qualifying one,
    // or null if it should be ignored.
    // =========================================================================

    private function _resolveDtrField($pin, $date, $punch_time)
    {
        $db        = $this->Employee->getDataSource();
        $pin_s     = $db->value($pin,        'string');
        $date_s    = $db->value($date,        'string');
        $time_only = date('H:i:s', strtotime($punch_time));

        $windows = [
            // [ field,    window_start, window_end (exclusive), pick  ]
            ['am_in',  '05:00:00', '10:00:00', 'first'],
            ['am_out', '10:00:00', '12:45:00', 'last' ],
            ['pm_in',  '12:45:00', '15:00:00', 'first'],
            ['pm_out', '15:00:00', '23:59:59', 'last' ],
        ];

        foreach ($windows as $w) {
            list($field, $start, $end, $pick) = $w;

            // Is this punch inside the window?
            if ($time_only < $start || $time_only > $end) {
                continue;
            }

            // Find the qualifying punch (first = MIN, last = MAX) in this window
            $order  = ($pick === 'first') ? 'ASC' : 'DESC';
            $start_s = $db->value($start, 'string');
            $end_s   = $db->value($end,   'string');

            $rows = $db->query("
                SELECT punch_time
                FROM tmp_logs_biometrics
                WHERE employee_pin    = $pin_s
                AND   punch_date      = $date_s
                AND   TIME(punch_time) >= $start_s
                AND   TIME(punch_time) <= $end_s
                ORDER BY punch_time $order
                LIMIT 1
            ");

            if (empty($rows)) {
                continue;
            }

            $qualifying_time = $rows[0][0]['punch_time'];

            if ($qualifying_time === $punch_time) {
                return $field;
            }

            // Punch is inside the window but is not the first/last — ignore
            return null;
        }

        // Outside all defined windows
        return null;
    }

    private function _markLogAsProcessed($log_id, $field)
    {
        $db = $this->Employee->getDataSource();
        $db->query("
            UPDATE tmp_logs_biometrics
            SET processed      = 1,
                processed_date = NOW(),
                dtr_field      = " . $db->value($field, 'string') . "
            WHERE id = " . (int)$log_id . "
        ");
    }

    // =========================================================================
    // PRIVATE: employee lookup
    // =========================================================================

    private function _findEmployee($pin)
    {
        $employee = $this->Employee->find('first', array(
            'conditions' => array(
                'Employee.visible'        => true,
                'Employee.employeeNumber' => $pin,
            )
        ));

        if ($employee) return $employee;

        $variants = array_unique([
            str_pad($pin, 4, '0', STR_PAD_LEFT),
            str_pad($pin, 5, '0', STR_PAD_LEFT),
            'EMP-' . $pin,
            ltrim($pin, '0'),
        ]);

        return $this->Employee->find('first', array(
            'conditions' => array(
                'Employee.visible'        => true,
                'Employee.employeeNumber' => $variants,
            )
        ));
    }

    public function getDtrByDate($empNumber, $date)
    {
        $db        = $this->DailyTimeRecord->getDataSource();
        $empNumber = $db->value($empNumber, 'string');
        $date      = $db->value($date,      'string');

        $result = $this->DailyTimeRecord->query("
            SELECT
                dtre.id  AS employee_id,
                dtrs.id  AS sub_id,
                dtrs.am_in,  dtrs.am_out,
                dtrs.pm_in,  dtrs.pm_out,
                dtrs.ot_in,  dtrs.ot_out
            FROM daily_time_record_employees dtre
            INNER JOIN daily_time_record_subs dtrs
                ON dtre.id = dtrs.daily_time_record_employee_id
            WHERE dtre.visible        = 1
            AND   dtre.selected       = 1
            AND   dtre.employeeNumber = $empNumber
            AND   dtrs.visible        = 1
            AND   dtrs.date           = $date
            LIMIT 1
        ");

        return !empty($result) ? $result[0] : null;
    }

    // =========================================================================
    // DEVICE STAMP
    // =========================================================================

    private function _getDeviceStamp($sn)
    {
        $file = $this->_stampFile($sn);
        return file_exists($file) ? (int)file_get_contents($file) : 0;
    }

    private function _setDeviceStamp($sn, $stamp)
    {
        file_put_contents($this->_stampFile($sn), (int)$stamp);
    }

    private function _stampFile($sn)
    {
        $safe = preg_replace('/[^a-zA-Z0-9_\-]/', '', $sn);
        return TMP . 'biometric_stamp_' . $safe . '.txt';
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    private function _validDate($date)
    {
        if (empty($date)) return false;
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    private function _log($msg) 
    {
        file_put_contents(
            LOGS . 'biometric.log',
            date('Y-m-d H:i:s') . ' ' . $msg . PHP_EOL,
            FILE_APPEND
        );
    }
}