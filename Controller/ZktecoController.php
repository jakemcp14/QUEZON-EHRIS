<?php
class ZktecoController extends AppController {
    public $uses = array('AttendanceLog');
    public $components = array('RequestHandler');
    
    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('push');
        
        // Disable CSRF and Security for ZKTeco posts
        if (isset($this->Security)) {
            $this->Security->csrfCheck = false;
            $this->Security->validatePost = false;
            $this->Security->unlockedActions = array('push');
        }
        
        $this->autoRender = false;
        $this->layout = false;
    }
    
    public function push() {
        // Log everything
        $logFile = TMP . 'logs' . DS . 'zkteco_push.log';
        $logData = "\n" . str_repeat('=', 50) . "\n";
        $logData .= date('Y-m-d H:i:s') . "\n";
        $logData .= "Request URI: " . $_SERVER['REQUEST_URI'] . "\n";
        $logData .= "Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
        $logData .= "User Agent: " . (isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'N/A') . "\n";
        
        // Get raw input
        $rawInput = file_get_contents('php://input');
        $logData .= "Raw Input: " . $rawInput . "\n";
        
        // Try multiple ways to get data
        $data = array();
        
        // Method 1: CakePHP request data
        if (!empty($this->request->data)) {
            $data = $this->request->data;
            $logData .= "Data Source: CakePHP request->data\n";
        }
        // Method 2: $_POST
        elseif (!empty($_POST)) {
            $data = $_POST;
            $logData .= "Data Source: PHP \$_POST\n";
        }
        // Method 3: Parse raw input
        elseif (!empty($rawInput)) {
            parse_str($rawInput, $data);
            $logData .= "Data Source: Parsed raw input\n";
        }
        // Method 4: $_GET (some devices use GET)
        elseif (!empty($_GET)) {
            $data = $_GET;
            $logData .= "Data Source: PHP \$_GET\n";
        }
        
        $logData .= "Parsed Data: " . print_r($data, true) . "\n";
        file_put_contents($logFile, $logData, FILE_APPEND);
        
        // Process data
        $sn = isset($data['SN']) ? $data['SN'] : (isset($data['sn']) ? $data['sn'] : null);
        $table = isset($data['table']) ? $data['table'] : null;
        $row = isset($data['Data']) ? $data['Data'] : (isset($data['data']) ? $data['data'] : null);
        
        $logData = "Extracted - SN: " . var_export($sn, true) . ", Table: " . var_export($table, true) . ", Row: " . var_export($row, true) . "\n";
        file_put_contents($logFile, $logData, FILE_APPEND);
        
        // Save attendance log
        if ($table === "ATTLOG" && !empty($row)) {
            $parts = explode(",", $row);
            if (count($parts) >= 2) {
                $employeeId = trim($parts[0]);
                $timestamp = trim($parts[1]);
                
                $saveData = array(
                    'AttendanceLog' => array(
                        'device_sn' => $sn,
                        'employee_id' => $employeeId,
                        'timestamp' => $timestamp
                    )
                );
                
                $this->AttendanceLog->create();
                $saved = $this->AttendanceLog->save($saveData);
                
                if ($saved) {
                    $logData = "✓ SUCCESS: Saved - Employee: $employeeId, Time: $timestamp\n";
                } else {
                    $logData = "✗ ERROR: Save failed - " . print_r($this->AttendanceLog->validationErrors, true) . "\n";
                }
                file_put_contents($logFile, $logData, FILE_APPEND);
            }
        }
        
        // Return OK response for device
        $this->response->statusCode(200);
        $this->response->type('text/plain');
        $this->response->body("OK");
        return $this->response;
    }
}