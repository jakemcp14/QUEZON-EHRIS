<?php
App::uses('AppController', 'Controller');

class TimeLogsController extends AppController
{
    public $components = array('RequestHandler');

    public function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow(array('receive', 'test_connection'));

        // Add this for JSON requests
        $this->RequestHandler->ext = 'json';
    }

    public function receive()
    {
        $this->autoRender = false; // Important for JSON responses

        // Get data regardless of method (for testing)
        if ($this->request->is('post')) {
            $data = $this->request->input('json_decode', true);
        } else {
            $data = $this->request->data;
        }

            debug( $this->request->data);
        // debug( $this->request->input('json_decode', true));
        $this->log('Request method: ' . $this->request->method(), 'debug');
        $this->log('Is POST: ' . ($this->request->is('post') ? 'yes' : 'no'), 'debug');

        $this->loadModel('Attendance');
        $savedCount = 0;
        $errorCount = 0;

        if (isset($data['attendance_data']) && is_array($data['attendance_data'])) {
            foreach ($data['attendance_data'] as $log) {
                $existing = $this->Attendance->find('first', array(
                    'conditions' => array(
                        'user_id' => $log['id'],
                        'timestamp' => $log['timestamp']
                    )
                ));

                if (!$existing) {
                    $attendanceRecord = array(
                        'Attendance' => array(
                            'user_id' => $log['id'],
                            'timestamp' => date('Y-m-d H:i:s', strtotime($log['timestamp'])),
                            'state' => $log['state'],
                            'type' => $log['type'],
                            'synced_at' => date('Y-m-d H:i:s')
                        )
                    );

                    $this->Attendance->create();
                    if ($this->Attendance->save($attendanceRecord)) {
                        $savedCount++;
                    } else {
                        $errorCount++;
                    }
                }
            }
        }

        $this->log("Biometric sync: {$savedCount} saved, {$errorCount} errors", 'info');

        // Return JSON response
        header('Content-Type: application/json');
        echo json_encode(array(
            'message' => "Sync completed: {$savedCount} records saved",
            'status' => 'success',
            'saved' => $savedCount,
            'errors' => $errorCount
        ));
    }
}
