<?php

App::Import('ConnectionManager');

$ds  = ConnectionManager::getDataSource('default');
$dsc = $ds->config;

$connect = mysqli_connect($dsc['host'], $dsc['login'], $dsc['password'], $dsc['database']);

$output = '';

/* ─────────────────────────────────────────────
   HELPERS
───────────────────────────────────────────── */
function mapBiometricToEhris($emp)
{
    // 🔥 ONLY for biometric mismatches
    $map = [
        '1' => '171',
        '3' => '284',
        '4' => '290'
    ];
    return isset($map[$emp]) ? $map[$emp] : $emp;
}

function normalizeEmployeeNumber($emp)
{
    $emp = strtoupper(trim($emp));
    $emp = str_replace('EMP-', '', $emp);
    $emp = ltrim($emp, '0');
    return $emp;
}

function getFinalEmployeeNumber($emp)
{
    $normalized = normalizeEmployeeNumber($emp);
    return mapBiometricToEhris($normalized);
}

function findEmployee($connect, $employeeNumber)
{
    $employeeNumber = getFinalEmployeeNumber($employeeNumber);
    $res = mysqli_query($connect, "
        SELECT id, employeeNumber
        FROM employees
        WHERE CAST(REPLACE(employeeNumber, 'EMP-', '') AS UNSIGNED) = $employeeNumber AND visible = true
        LIMIT 1
    ");
    return ($res && mysqli_num_rows($res) > 0)
        ? mysqli_fetch_assoc($res)
        : null;
}

function groupLogs($logs, $date)
{
    sort($logs);

    $am_in  = null;
    $am_out = null;
    $pm_in  = null;
    $pm_out = null;

    foreach ($logs as $time) {
        $hm = substr($time, 0, 5); // HH:MM from H:i:s

        if ($hm >= '05:00' && $hm <= '10:00') {
            if (!$am_in) $am_in = $date . ' ' . $time;
        }
        if ($hm > '10:00' && $hm <= '12:45') {
            $am_out = $date . ' ' . $time;
        }
        if ($hm > '12:45' && $hm <= '15:00') {
            if (!$pm_in) $pm_in = $date . ' ' . $time;
        }
        if ($hm > '15:00') {
            $pm_out = $date . ' ' . $time;
        }
    }

    return compact('am_in', 'am_out', 'pm_in', 'pm_out');
}

function insertSubLogSafe($connect, $dtrId, $dtrEmpId, $grouped, $date)
{
    $am_in  = $grouped['am_in']  ? "'{$grouped['am_in']}'"  : 'NULL';
    $am_out = $grouped['am_out'] ? "'{$grouped['am_out']}'" : 'NULL';
    $pm_in  = $grouped['pm_in']  ? "'{$grouped['pm_in']}'"  : 'NULL';
    $pm_out = $grouped['pm_out'] ? "'{$grouped['pm_out']}'" : 'NULL';

    // Check if a sub record already exists for this dtr + employee + date
    $check = mysqli_query($connect, "
        SELECT id FROM daily_time_record_subs
        WHERE daily_time_record_id = $dtrId
        AND daily_time_record_employee_id = $dtrEmpId
        AND date = '$date'
        LIMIT 1
    ");

    if ($check && mysqli_num_rows($check) > 0) {
        // Update existing record
        $existing = mysqli_fetch_assoc($check);
        mysqli_query($connect, "
            UPDATE daily_time_record_subs
            SET date   = '$date',
                am_in  = $am_in,
                daily_time_record_id = $dtrId,
                daily_time_record_employee_id = $dtrEmpId,
                am_out = $am_out,
                pm_in  = $pm_in,
                pm_out = $pm_out,
                modified = NOW()
            WHERE id = {$existing['id']}
        ");
        return 'updated';
    } else {
        // Insert new record
        mysqli_query($connect, "
            INSERT INTO daily_time_record_subs
            (daily_time_record_id, daily_time_record_employee_id, date, am_in, am_out, pm_in, pm_out, created, modified)
            VALUES
            ($dtrId, $dtrEmpId, '$date', $am_in, $am_out, $pm_in, $pm_out, NOW(), NOW())
        ");
        return 'created';
    }
}

function insertDTR($connect, $employeeNumber, $date, $logs, $dtrId)
{
    $mappedNumber = getFinalEmployeeNumber($employeeNumber);
    $emp          = findEmployee($connect, $employeeNumber);

    if (!$emp) return [
        'status'         => 'ERROR',
        'msg'            => 'Employee not found',
        'raw_emp'        => $employeeNumber,
        'mapped_emp'     => $mappedNumber,
        'employee_found' => false,
        'employee_id'    => null,
        'employee_number'=> null,
        'dtr_id'         => $dtrId,
        'dtr_action'     => 'from URL',
        'dtr_emp_id'     => null,
        'dtr_emp_action' => null,
        'sub_action'     => null,
        'grouped'        => null,
    ];

    $employeeId     = (int)$emp['id'];
    $employeeNumber = $emp['employeeNumber'];

    // DTR EMPLOYEE — find or create
    $res = mysqli_query($connect, "
        SELECT id FROM daily_time_record_employees
        WHERE daily_time_record_id = $dtrId
        AND employee_id = $employeeId
        LIMIT 1
    ");

    if ($res && mysqli_num_rows($res) > 0) {
        $dtrEmpId     = (int)mysqli_fetch_assoc($res)['id'];
        $dtrEmpAction = 'existing';
    } else {
        mysqli_query($connect, "
            INSERT INTO daily_time_record_employees
            (daily_time_record_id, employee_id, created, modified)
            VALUES ($dtrId, $employeeId, NOW(), NOW())
        ");
        $dtrEmpId     = mysqli_insert_id($connect);
        $dtrEmpAction = 'created';
    }

    // GROUP LOGS
    $grouped = groupLogs($logs, $date);

    // INSERT/UPDATE SUB LOG (single row per employee per DTR)
    $subAction = insertSubLogSafe($connect, $dtrId, $dtrEmpId, $grouped, $date);

    return [
        'status'         => 'SUCCESS',
        'msg'            => 'OK',
        'raw_emp'        => $employeeNumber,
        'mapped_emp'     => $mappedNumber,
        'employee_found' => true,
        'employee_id'    => $employeeId,
        'employee_number'=> $employeeNumber,
        'dtr_id'         => $dtrId,
        'dtr_action'     => 'from URL',
        'dtr_emp_id'     => $dtrEmpId,
        'dtr_emp_action' => $dtrEmpAction,
        'sub_action'     => $subAction,
        'grouped'        => $grouped,
    ];
}

/* ─────────────────────────────────────────────
   IMPORT PROCESS
───────────────────────────────────────────── */

if (isset($_POST["import"])) {

    date_default_timezone_set('Asia/Manila');

    $dtrId = isset($this->params['pass'][0]) ? (int)$this->params['pass'][0] : 0;

    // Get the DTR period month and year to filter logs
    $dtrRes = mysqli_query($connect, "SELECT startDate, endDate FROM daily_time_records WHERE id = $dtrId LIMIT 1");
    $dtrMonth = null;
    $dtrYear  = null;
    $dtrStart = null;
    $dtrEnd   = null;
    if ($dtrRes && mysqli_num_rows($dtrRes) > 0) {
        $dtrRow   = mysqli_fetch_assoc($dtrRes);
        $dtrStart = $dtrRow['startDate'];
        $dtrEnd   = $dtrRow['endDate'];
        $dtrMonth = date('m', strtotime($dtrStart));
        $dtrYear  = date('Y', strtotime($dtrStart));
    }

    $tmp       = explode('.', $_FILES["excel"]["name"]);
    $extension = end($tmp);

    if (in_array($extension, array("xls", "xlsx", "csv"))) {

        include("PHPExcel-1.8/Classes/PHPExcel/IOFactory.php");

        $file        = $_FILES["excel"]["tmp_name"];
        $objPHPExcel = PHPExcel_IOFactory::load($file);

        $data     = [];
        $output  .= "<table class='table table-bordered table-sm' style='font-size:12px;'>
        <tr>
            <th>#</th>
            <th>Raw Emp</th>
            <th>Mapped Emp</th>
            <th>Employee Match</th>
            <th>Date</th>
            <th>DTR ID</th>
            <th>DTR Emp ID</th>
            <th>Sub Log</th>
            <th>AM In</th>
            <th>AM Out</th>
            <th>PM In</th>
            <th>PM Out</th>
            <th>Logs Count</th>
            <th>Status</th>
        </tr>";

        // Only process the sheet named 'employee logs'
        $worksheet = $objPHPExcel->getSheetByName('employee logs');

        if (!$worksheet) {
            $output = "<label class='text-danger'>Sheet named 'employee logs' not found in the uploaded file.</label>";
        } else {

            $highestRow = $worksheet->getHighestRow();

            // STEP 1: COLLECT RAW LOGS
            for ($row = 2; $row <= $highestRow; $row++) {

                $emp      = trim($worksheet->getCellByColumnAndRow(0, $row)->getValue());
                $datetime = $worksheet->getCellByColumnAndRow(1, $row)->getValue();

                if (!$emp || !$datetime) continue;

                if (is_numeric($datetime)) {
                    $dateObj = PHPExcel_Shared_Date::ExcelToPHPObject($datetime);
                    $dateObj->setTimezone(new DateTimeZone('Asia/Manila'));
                    $date = $dateObj->format('Y-m-d');
                    $time = $dateObj->format('H:i:s');
                } else {
                    $ts = strtotime($datetime);
                    if (!$ts) continue;
                    $dateObj = new DateTime('@' . $ts);
                    $dateObj->setTimezone(new DateTimeZone('Asia/Manila'));
                    $date = $dateObj->format('Y-m-d');
                    $time = $dateObj->format('H:i:s');
                }

                if (!$date) continue;

                // Skip logs that don't fall within the DTR's startDate - endDate range
                if ($dtrStart && $dtrEnd) {
                    if ($date < $dtrStart || $date > $dtrEnd) {
                        continue;
                    }
                }

                $key  = getFinalEmployeeNumber($emp) . '_' . $date;

                if (!isset($data[$key])) {
                    $data[$key] = [
                        'employee' => $emp,
                        'date'     => $date,
                        'logs'     => []
                    ];
                }

                if (!in_array($time, $data[$key]['logs'])) {
                    $data[$key]['logs'][] = $time;
                }
            }

            // STEP 2: PROCESS GROUPED DATA
            $count = 0;

            foreach ($data as $row) {

                $count++;

                $res = insertDTR(
                    $connect,
                    $row['employee'],
                    $row['date'],
                    $row['logs'],
                    $dtrId
                );

                $color      = $res['status'] == 'SUCCESS' ? 'success' : 'danger';
                $empFound   = $res['employee_found']
                    ? "<span class='text-success'>&#10003; YES (Emp#: {$res['employee_number']})</span>"
                    : "<span class='text-danger'>&#10007; NO</span>";
                $dtrIdDisp    = $res['dtr_id']     ? "{$res['dtr_id']} <small class='text-muted'>({$res['dtr_action']})</small>"         : '-';
                $dtrEmpIdDisp = $res['dtr_emp_id'] ? "{$res['dtr_emp_id']} <small class='text-muted'>({$res['dtr_emp_action']})</small>"  : '-';
                $subDisp      = $res['sub_action']  ? "<small class='text-muted'>{$res['sub_action']}</small>"                           : '-';
                $amIn         = ($res['grouped']['am_in']  ?? null) ?: '-';
                $amOut        = ($res['grouped']['am_out'] ?? null) ?: '-';
                $pmIn         = ($res['grouped']['pm_in']  ?? null) ?: '-';
                $pmOut        = ($res['grouped']['pm_out'] ?? null) ?: '-';

                $output .= "<tr>
                    <td>$count</td>
                    <td>{$res['raw_emp']}</td>
                    <td>{$res['mapped_emp']}</td>
                    <td>$empFound</td>
                    <td>{$row['date']}</td>
                    <td>$dtrIdDisp</td>
                    <td>$dtrEmpIdDisp</td>
                    <td>$subDisp</td>
                    <td>$amIn</td>
                    <td>$amOut</td>
                    <td>$pmIn</td>
                    <td>$pmOut</td>
                    <td>" . count($row['logs']) . "</td>
                    <td class='text-$color'><strong>{$res['status']}</strong></td>
                </tr>";
            }

            $output .= "</table>";
        }

    } else {
        $output = "<label class='text-danger'>Invalid file</label>";
    }
}
?>

<html>

<head>
    <title>BIOTIME IMPORT</title>
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
</head>

<body>

    <div class="container" style="margin-top:50px;">
        <h3>BIOTIME LOG IMPORT</h3>

        <form method="post" enctype="multipart/form-data">
            <input type="file" name="excel" required />
            <br><br>
            <input type="submit" name="import" class="btn btn-primary" value="Import Logs" />
        </form>

        <br>
        <?php echo $output; ?>
    </div>

</body>

</html>
