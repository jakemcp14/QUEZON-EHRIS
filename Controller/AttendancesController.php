<?php
/**
 * Attendances Controller
 * API endpoint to receive attendance data from ZKTeco device
 * 
 * Place this file in: app/Controller/AttendancesController.php
 */

App::uses('AppController', 'Controller');

class AttendancesController extends AppController {

    public $components = array('RequestHandler');
    
    /**
     * Before filter - setup API response type
     */
    public function beforeFilter() {
        parent::beforeFilter();
        
        // Allow API access without authentication (adjust as needed)
        $this->Auth->allow('receive');
        
        // Set response type to JSON
        $this->RequestHandler->respondAs('json');
        $this->response->type('application/json');
    }

    /**
     * API Endpoint: Receive attendance data from sync script
     * POST /attendances/receive
     */
    public function receive() {
        // Only accept POST requests
        if (!$this->request->is('post')) {
            $this->set(array(
                'success' => false,
                'message' => 'Only POST requests are allowed',
                '_serialize' => array('success', 'message')
            ));
            $this->response->statusCode(405);
            return;
        }

        // Get JSON data from request
        $data = $this->request->input('json_decode', true);
        
        // Validate required fields
        if (empty($data['user_id']) || empty($data['timestamp'])) {
            $this->set(array(
                'success' => false,
                'message' => 'Missing required fields: user_id and timestamp',
                '_serialize' => array('success', 'message')
            ));
            $this->response->statusCode(400);
            return;
        }

        // Prepare data for saving
        $attendanceData = array(
            'Attendance' => array(
                'user_id' => $data['user_id'],
                'timestamp' => $data['timestamp'],
                'status' => isset($data['status']) ? $data['status'] : 0,
                'punch' => isset($data['punch']) ? $data['punch'] : 0,
                'created' => date('Y-m-d H:i:s')
            )
        );

        // Check if this attendance already exists (prevent duplicates)
        $exists = $this->Attendance->find('first', array(
            'conditions' => array(
                'Attendance.user_id' => $data['user_id'],
                'Attendance.timestamp' => $data['timestamp']
            )
        ));

        if ($exists) {
            $this->set(array(
                'success' => true,
                'message' => 'Attendance record already exists',
                'duplicate' => true,
                '_serialize' => array('success', 'message', 'duplicate')
            ));
            return;
        }

        // Save the attendance record
        $this->Attendance->create();
        if ($this->Attendance->save($attendanceData)) {
            $this->set(array(
                'success' => true,
                'message' => 'Attendance record saved successfully',
                'id' => $this->Attendance->id,
                '_serialize' => array('success', 'message', 'id')
            ));
            $this->response->statusCode(201);
        } else {
            $this->set(array(
                'success' => false,
                'message' => 'Failed to save attendance record',
                'errors' => $this->Attendance->validationErrors,
                '_serialize' => array('success', 'message', 'errors')
            ));
            $this->response->statusCode(500);
        }
    }

    /**
     * API Endpoint: Receive multiple attendance records at once
     * POST /attendances/receive_batch
     */
    public function receive_batch() {
        if (!$this->request->is('post')) {
            $this->set(array(
                'success' => false,
                'message' => 'Only POST requests are allowed',
                '_serialize' => array('success', 'message')
            ));
            $this->response->statusCode(405);
            return;
        }

        $data = $this->request->input('json_decode', true);
        
        if (empty($data['attendances']) || !is_array($data['attendances'])) {
            $this->set(array(
                'success' => false,
                'message' => 'Invalid data format. Expected: {"attendances": [...]}',
                '_serialize' => array('success', 'message')
            ));
            $this->response->statusCode(400);
            return;
        }

        $savedCount = 0;
        $duplicateCount = 0;
        $errorCount = 0;

        foreach ($data['attendances'] as $record) {
            if (empty($record['user_id']) || empty($record['timestamp'])) {
                $errorCount++;
                continue;
            }

            // Check for duplicates
            $exists = $this->Attendance->find('count', array(
                'conditions' => array(
                    'Attendance.user_id' => $record['user_id'],
                    'Attendance.timestamp' => $record['timestamp']
                )
            ));

            if ($exists) {
                $duplicateCount++;
                continue;
            }

            // Prepare and save
            $attendanceData = array(
                'Attendance' => array(
                    'user_id' => $record['user_id'],
                    'timestamp' => $record['timestamp'],
                    'status' => isset($record['status']) ? $record['status'] : 0,
                    'punch' => isset($record['punch']) ? $record['punch'] : 0,
                    'created' => date('Y-m-d H:i:s')
                )
            );

            $this->Attendance->create();
            if ($this->Attendance->save($attendanceData)) {
                $savedCount++;
            } else {
                $errorCount++;
            }
        }

        $this->set(array(
            'success' => true,
            'message' => 'Batch processing complete',
            'saved' => $savedCount,
            'duplicates' => $duplicateCount,
            'errors' => $errorCount,
            'total' => count($data['attendances']),
            '_serialize' => array('success', 'message', 'saved', 'duplicates', 'errors', 'total')
        ));
    }

    /**
     * Optional: Get recent attendance records
     * GET /attendances/recent
     */
    public function recent() {
        $this->Auth->allow('recent');
        
        $limit = isset($this->request->query['limit']) ? $this->request->query['limit'] : 50;
        
        $attendances = $this->Attendance->find('all', array(
            'limit' => $limit,
            'order' => array('Attendance.timestamp' => 'DESC')
        ));

        $this->set(array(
            'success' => true,
            'attendances' => $attendances,
            '_serialize' => array('success', 'attendances')
        ));
    }
}