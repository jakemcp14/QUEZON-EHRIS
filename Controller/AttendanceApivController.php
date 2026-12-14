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
    // RECEIVE ATTLOG  (saves to tmp_logs_biometrics + auto-processes to DTR)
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

        // Track which (employee_pin, date) combos got new punches
        // so we can re-process those days end-to-end after the inserts.
        $touched = array();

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

                    // Mark this (pin, date) for re-processing
                    $key = $pin . '|' . $punch_date;
                    $touched[$key] = array('pin' => $pin, 'date' => $punch_date);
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

        // ── AUTO-PROCESS into DTR for each (pin, date) we just touched ──
        foreach ($touched as $t) {
            $this->_autoProcessDay($t['pin'], $t['date']);
        }

        echo "OK";
    }

    // =========================================================================
    // AUTO-PROCESS A SINGLE EMPLOYEE-DAY INTO DTR
    //
    // Re-evaluates ALL punches for (pin, date) and writes the resolved
    // first/last values into am_in, am_out, pm_in, pm_out. Out fields
    // are allowed to be overwritten so later OUT punches replace earlier ones.
    // =========================================================================

    private function _autoProcessDay($pin, $date)
    {
        $db = $this->Employee->getDataSource();

        $this->_log("AUTO_PROCESS pin=$pin date=$date");

        // 1. Resolve employee
        $employee = $this->_findEmployee($pin);
        if (!$employee) {
            $this->_log("  AUTO_PROCESS skip: employee not found for pin=$pin");
            return;
        }
        $empNumber = $employee['Employee']['employeeNumber'];

        // 2. Get DTR record for that day
        $dtr = $this->getDtrByDate($empNumber, $date);
        if (!$dtr) {
            $this->_log("  AUTO_PROCESS skip: no DTR record for emp=$empNumber date=$date");
            return;
        }
        $sub_id = $dtr[0]['sub_id'];

        // 3. Pull all punches for the day, in order
        $rows = $db->query("
            SELECT punch_time, TIME(punch_time) AS time_only, id
            FROM tmp_logs_biometrics
            WHERE employee_pin = " . $db->value($pin,  'string') . "
            AND   punch_date   = " . $db->value($date, 'string') . "
            ORDER BY punch_time ASC
        ");

        if (empty($rows)) {
            $this->_log("  AUTO_PROCESS no rows in tmp table");
            return;
        }

        // 4. Bucket each punch into a window
        $windows = array(
            'am_in'  => array('05:00:00', '10:00:00', 'first', null, null),
            'am_out' => array('10:00:00', '12:45:00', 'last',  null, null),
            'pm_in'  => array('12:45:00', '15:00:00', 'first', null, null),
            'pm_out' => array('15:00:00', '23:59:59', 'last',  null, null),
        );

        foreach ($rows as $r) {
            $row       = $r[0];
            $punch     = $row['punch_time'];
            $time_only = $row['time_only'];
            $log_id    = $row['id'];

            foreach ($windows as $field => &$w) {
                list($start, $end, $pick, $current_time, $current_id) = $w;

                if ($time_only < $start || $time_only > $end) continue;

                if ($pick === 'first') {
                    if ($current_time === null || $punch < $current_time) {
                        $w[3] = $punch;
                        $w[4] = $log_id;
                    }
                } else { // last
                    if ($current_time === null || $punch > $current_time) {
                        $w[3] = $punch;
                        $w[4] = $log_id;
                    }
                }
            }
            unset($w); // break reference
        }

        // 5. Decide which fields to write. IN fields only fill if empty.
        //    OUT fields always reflect the latest qualifying punch (overwrite).
        $existing = $dtr[0];
        $update   = array();

        foreach ($windows as $field => $w) {
            list(, , $pick, $time_val, ) = $w;
            if ($time_val === null) continue;

            $isOutField = ($field === 'am_out' || $field === 'pm_out');
            $alreadySet = !empty($existing[$field]);

            if ($isOutField) {
                // OUT field: only update if value differs (avoid pointless writes)
                if (!$alreadySet || $existing[$field] !== $time_val) {
                    $update[$field] = $time_val;
                }
            } else {
                // IN field: only fill if currently empty
                if (!$alreadySet) {
                    $update[$field] = $time_val;
                }
            }
        }

        if (empty($update)) {
            $this->_log("  AUTO_PROCESS no DTR changes needed for emp=$empNumber date=$date");
        } else {
            // 6. Build a single UPDATE for daily_time_record_subs
            $sets = array();
            foreach ($update as $f => $v) {
                $sets[] = "$f = " . $db->value($v, 'string');
            }
            $sql = "UPDATE daily_time_record_subs
                    SET " . implode(', ', $sets) . "
                    WHERE id = " . (int)$sub_id;

            try {
                $db->query($sql);
                $this->_log("  AUTO_PROCESS UPDATED sub_id=$sub_id fields=" . json_encode($update));
            } catch (Exception $e) {
                $this->_log("  AUTO_PROCESS UPDATE ERROR: " . $e->getMessage());
                return;
            }
        }

        // 7. Mark the qualifying tmp_logs rows as processed (and the rest as ignored)
        $qualifyingIds = array();
        foreach ($windows as $field => $w) {
            if ($w[4] !== null) {
                $qualifyingIds[$w[4]] = $field;
            }
        }

        foreach ($rows as $r) {
            $row    = $r[0];
            $log_id = (int)$row['id'];

            if (isset($qualifyingIds[$log_id])) {
                $field = $qualifyingIds[$log_id];
                $db->query("
                    UPDATE tmp_logs_biometrics
                    SET processed      = 1,
                        processed_date = NOW(),
                        dtr_field      = " . $db->value($field, 'string') . ",
                        dtr_sub_id     = " . (int)$sub_id . "
                    WHERE id = $log_id
                ");
            } else {
                // Not a first/last punch — mark as IGNORED so we don't keep retrying
                $db->query("
                    UPDATE tmp_logs_biometrics
                    SET processed      = 1,
                        processed_date = NOW(),
                        dtr_field      = 'IGNORED',
                        dtr_sub_id     = " . (int)$sub_id . "
                    WHERE id = $log_id
                ");
            }
        }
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
            echo json_encode(array('success' => false, 'message' => 'Invalid date. Use YYYY-MM-DD.'));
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

        $logs = array();
        foreach ($rows as $row) {
            $logs[] = $row['tmp_logs_biometrics'];
        }

        echo json_encode(array(
            'success'    => true,
            'date_range' => "$from to $to",
            'total'      => $total,
            'page'       => $page,
            'limit'      => $limit,
            'pages'      => $total > 0 ? (int)ceil($total / $limit) : 1,
            'data'       => $logs,
        ));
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
            $data = array();
            foreach ($rows as $r) {
                $data[] = $r[0];
            }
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
            $data = !empty($rows) ? $rows[0][0] : array();
        }

        echo json_encode(array(
            'success'    => true,
            'type'       => $summary ? 'summary' : 'stats',
            'date_range' => "$from to $to",
            'data'       => $data,
        ));
    }

    // =========================================================================
    // API: processLogs  (manual / cron — re-runs auto-processing for a range)
    // =========================================================================

    public function processLogs()
    {
        header('Content-Type: application/json');

        $date = isset($this->request->query['date']) ? $this->request->query['date'] : null;
        $from = isset($this->request->query['from']) ? $this->request->query['from'] : null;
        $to   = isset($this->request->query['to'])   ? $this->request->query['to']   : null;
        $pin  = isset($this->request->query['pin'])  ? $this->request->query['pin']  : null;

        $db = $this->Employee->getDataSource();

        if ($date) {
            $dateWhere = "AND punch_date = " . $db->value($date, 'string');
            $range     = $date;
        } elseif ($from && $to) {
            $dateWhere = "AND punch_date BETWEEN " . $db->value($from, 'string') . " AND " . $db->value($to, 'string');
            $range     = "$from to $to";
        } else {
            $today     = date('Y-m-d');
            $dateWhere = "AND punch_date = " . $db->value($today, 'string');
            $range     = $today;
        }

        $pinWhere = $pin ? "AND employee_pin = " . $db->value($pin, 'string') : "";

        // Find unique (pin, date) combos that have ANY punches in range
        // (we re-process these so OUT fields can be updated even if previously processed).
        $combos = $db->query("
            SELECT DISTINCT employee_pin, punch_date
            FROM tmp_logs_biometrics
            WHERE 1=1
            $dateWhere
            $pinWhere
        ");

        $count = 0;
        foreach ($combos as $c) {
            $row = $c['tmp_logs_biometrics'];
            $this->_autoProcessDay($row['employee_pin'], $row['punch_date']);
            $count++;
        }

        echo json_encode(array(
            'success'           => true,
            'range'             => $range,
            'days_reprocessed'  => $count,
        ));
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
        $sn = isset($this->request->query['sn'])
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
                echo "  id={$r['id']} pin={$r['employee_pin']} time={$r['punch_time']} device={$r['device_id']} processed={$r['processed']} dtr_field={$r['dtr_field']}\n";
            }
        }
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

        $variants = array_unique(array(
            str_pad($pin, 4, '0', STR_PAD_LEFT),
            str_pad($pin, 5, '0', STR_PAD_LEFT),
            'EMP-' . $pin,
            ltrim($pin, '0'),
        ));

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

        return !empty($result) ? $result : null;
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