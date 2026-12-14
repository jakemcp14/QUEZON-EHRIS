<?php
/**
 * BioTime Attendance Controller
 * Handles attendance import from ZKTeco BioTime Software via API
 */
class BiotimeAttendancesController extends AppController
{
    public $components = array('RequestHandler');
    
    public $uses = array(
        'DailyTimeRecord',
        'DailyTimeRecordEmployee',
        'DailyTimeRecordImport',
        'Employee',
        'UserLog',
        'DailyTimeRecordSub'
    );

    // BioTime API Configuration
    private $biotime_url = 'http://192.168.1.100:4370';
    private $biotime_username = 'mcpadmin';
    private $biotime_password = 'admin101';
    private $jwt_token = null;

    public function beforeFilter()
    {
        parent::beforeFilter();
        $this->RequestHandler->ext = 'json';
        // Allow AJAX requests from frontend
        $this->Auth->allow('sync_transactions', 'poll_biotime');
    }

    /**
     * Login to BioTime and get JWT token
     */
    private function biotime_login()
    {
        $ch = curl_init($this->biotime_url . '/jwt-api-token-auth/');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'username' => $this->biotime_username,
            'password' => $this->biotime_password
        ]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            $data = json_decode($response, true);
            $this->jwt_token = $data['token'] ?? null;
            return $this->jwt_token;
        }

        $this->log("BioTime login failed: $response", 'error');
        return false;
    }

    /**
     * Get transactions from BioTime API
     */
    private function biotime_get_transactions($token, $start_date = null, $end_date = null, $emp_number = null)
    {
        $url = $this->biotime_url . '/iclock/api/transactions/';
        $params = ['page_size' => 1000];

        if ($start_date) {
            $params['start_time'] = $start_date . ' 00:00:00';
        }
        if ($end_date) {
            $params['end_time'] = $end_date . ' 23:59:59';
        }
        if ($emp_number) {
            $params['emp_code'] = $emp_number;
        }

        $query = http_build_query($params);
        $ch = curl_init($url . '?' . $query);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: JWT ' . $token,
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            $data = json_decode($response, true);
            return $data['data'] ?? $data;
        }

        $this->log("Failed to fetch transactions: $response", 'error');
        return [];
    }

    /**
     * Traditional sync method (daily batch)
     */
    public function sync()
    {
        // Initialize database connection
        $cloud_db = new mysqli(
            Configure::read('Database.host'),
            Configure::read('Database.username'),
            Configure::read('Database.password'),
            Configure::read('Database.database')
        );

        if ($cloud_db->connect_error) {
            $this->log("Database connection failed: " . $cloud_db->connect_error, 'error');
            die(json_encode(['success' => false, 'message' => 'Database connection failed']));
        }

        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        // Login to BioTime
        $token = $this->biotime_login();
        if (!$token) {
            die(json_encode(['success' => false, 'message' => 'Authentication failed']));
        }

        $begin = new DateTime($yesterday);
        $end = new DateTime($today);
        $processed = 0;

        for ($i = clone $begin; $i <= $end; $i->modify('+1 day')) {
            $date = $i->format('Y-m-d');
            $this->log("Processing date: $date", 'info');

            // Get all employees for this date
            $select = "
                SELECT
                    e.employeeNumber AS emp_number,
                    e.id AS employee_id,
                    s.id as sub_id,
                    s.am_in,
                    s.am_out,
                    s.pm_in,
                    s.pm_out,
                    s.ot_in,
                    s.ot_out
                FROM daily_time_record_employees AS e
                LEFT JOIN daily_time_record_subs AS s
                    ON e.id = s.daily_time_record_employee_id
                WHERE e.visible = 1 
                    AND e.selected = 1 
                    AND s.visible = 1 
                    AND s.date = '$date'
                ORDER BY e.employeeNumber ASC
            ";

            $result = $cloud_db->query($select);
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $emp_number = $row['emp_number'];
                    $sub_id = $row['sub_id'];

                    // Fetch transactions for this employee on this date
                    $transactions = $this->biotime_get_transactions($token, $date, $date, $emp_number);

                    if (empty($transactions)) {
                        continue;
                    }

                    // Sort transactions by time
                    usort($transactions, function($a, $b) {
                        return strtotime($a['punch_time']) - strtotime($b['punch_time']);
                    });

                    // Process and update attendance
                    $this->process_transactions($cloud_db, $sub_id, $row, $transactions);
                    $processed++;
                }
            }
        }

        $cloud_db->close();

        echo json_encode([
            'success' => true,
            'message' => "Sync completed successfully!",
            'processed' => $processed
        ]);
    }

    /**
     * Real-time sync endpoint called from frontend
     */
    public function sync_transactions()
    {
        $this->autoRender = false;
        header('Content-Type: application/json');

        if (!$this->request->is('post')) {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $transactions = $data['transactions'] ?? [];

        if (empty($transactions)) {
            echo json_encode(['success' => false, 'message' => 'No transactions provided']);
            return;
        }

        // Initialize database
        $cloud_db = new mysqli(
            Configure::read('Database.host'),
            Configure::read('Database.username'),
            Configure::read('Database.password'),
            Configure::read('Database.database')
        );

        if ($cloud_db->connect_error) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            return;
        }

        $processed = 0;
        $errors = [];

        // Group transactions by employee and date
        $grouped = [];
        foreach ($transactions as $txn) {
            $emp_code = $txn['emp_code'];
            $date = date('Y-m-d', strtotime($txn['punch_time']));
            $grouped[$emp_code][$date][] = $txn;
        }

        foreach ($grouped as $emp_code => $dates) {
            foreach ($dates as $date => $txns) {
                // Find the employee record
                $select = "
                    SELECT
                        e.id AS employee_id,
                        s.id as sub_id,
                        s.am_in,
                        s.am_out,
                        s.pm_in,
                        s.pm_out,
                        s.ot_in,
                        s.ot_out
                    FROM daily_time_record_employees AS e
                    LEFT JOIN daily_time_record_subs AS s
                        ON e.id = s.daily_time_record_employee_id
                    WHERE e.employeeNumber = '$emp_code'
                        AND e.visible = 1 
                        AND e.selected = 1 
                        AND s.visible = 1 
                        AND s.date = '$date'
                    LIMIT 1
                ";

                $result = $cloud_db->query($select);
                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    
                    // Sort transactions by time
                    usort($txns, function($a, $b) {
                        return strtotime($a['punch_time']) - strtotime($b['punch_time']);
                    });

                    // Process transactions
                    $this->process_transactions($cloud_db, $row['sub_id'], $row, $txns);
                    $processed++;
                } else {
                    $errors[] = "Employee $emp_code not found for date $date";
                }
            }
        }

        $cloud_db->close();

        echo json_encode([
            'success' => true,
            'message' => "Processed $processed employee records",
            'processed' => $processed,
            'errors' => $errors
        ]);
    }

    /**
     * Helper function to process transactions and update database
     */
    private function process_transactions($db, $sub_id, $current_data, $transactions)
    {
        $fields = ['am_in', 'am_out', 'pm_in', 'pm_out', 'ot_in', 'ot_out'];
        $updates = [];

        $count = 0;
        foreach ($transactions as $txn) {
            $time = date('H:i:s', strtotime($txn['punch_time']));
            $hour = (int)date('H', strtotime($time));

            // Smart field assignment based on time
            $field = null;
            
            if ($count == 0) {
                // First punch
                if ($hour < 12) {
                    $field = 'am_in';
                } else {
                    $field = 'pm_in';
                }
            } elseif ($count == 1) {
                // Second punch
                if (empty($current_data['am_in'])) {
                    $field = 'am_out';
                } elseif ($hour < 13) {
                    $field = 'am_out';
                } else {
                    $field = 'pm_out';
                }
            } else {
                // Subsequent punches - fill in order
                $field = $fields[$count] ?? null;
            }

            // Only update if field is empty
            if ($field && empty($current_data[$field])) {
                $updates[] = "$field = '$time'";
                $current_data[$field] = $time; // Update local copy
            }

            $count++;
        }

        // Execute update if there are changes
        if (!empty($updates)) {
            $update_sql = "UPDATE daily_time_record_subs SET " . 
                          implode(', ', $updates) . 
                          " WHERE id = $sub_id";
            
            if (!$db->query($update_sql)) {
                $this->log("Update failed for sub_id $sub_id: " . $db->error, 'error');
            }
        }
    }

    /**
     * Direct polling endpoint (alternative to frontend polling)
     */
    public function poll_biotime()
    {
        $this->autoRender = false;
        header('Content-Type: application/json');

        $last_timestamp = $this->request->query('last_timestamp');
        
        $token = $this->biotime_login();
        if (!$token) {
            echo json_encode(['success' => false, 'message' => 'Authentication failed']);
            return;
        }

        $start_date = $last_timestamp ? date('Y-m-d H:i:s', strtotime($last_timestamp)) : null;
        $end_date = date('Y-m-d H:i:s');

        $transactions = $this->biotime_get_transactions($token, $start_date, $end_date);

        echo json_encode([
            'success' => true,
            'transactions' => $transactions,
            'count' => count($transactions),
            'last_timestamp' => !empty($transactions) ? end($transactions)['punch_time'] : $last_timestamp
        ]);
    }
}