<?php
/**
 * Attendance Model
 * 
 * Place this file in: app/Model/Attendance.php
 */

App::uses('AppModel', 'Model');

class Attendance extends AppModel {

    public $name = 'Attendance';
    
    /**
     * Database table name
     */
    public $useTable = 'attendances';

    /**
     * Validation rules
     */
    public $validate = array(
        'user_id' => array(
            'required' => array(
                'rule' => 'notBlank',
                'message' => 'User ID is required'
            )
        ),
        'timestamp' => array(
            'required' => array(
                'rule' => 'notBlank',
                'message' => 'Timestamp is required'
            ),
            'valid' => array(
                'rule' => 'datetime',
                'message' => 'Invalid timestamp format'
            )
        )
    );

    /**
     * Associations
     * Uncomment and modify if you have a Users table
     */
    // public $belongsTo = array(
    //     'User' => array(
    //         'className' => 'User',
    //         'foreignKey' => 'user_id'
    //     )
    // );

    /**
     * Get attendance records for a specific user
     */
    public function getByUser($userId, $limit = 100) {
        return $this->find('all', array(
            'conditions' => array('Attendance.user_id' => $userId),
            'order' => array('Attendance.timestamp' => 'DESC'),
            'limit' => $limit
        ));
    }

    /**
     * Get attendance records for a date range
     */
    public function getByDateRange($startDate, $endDate, $userId = null) {
        $conditions = array(
            'Attendance.timestamp >=' => $startDate,
            'Attendance.timestamp <=' => $endDate
        );

        if ($userId) {
            $conditions['Attendance.user_id'] = $userId;
        }

        return $this->find('all', array(
            'conditions' => $conditions,
            'order' => array('Attendance.timestamp' => 'ASC')
        ));
    }

    /**
     * Get today's attendance
     */
    public function getToday($userId = null) {
        $today = date('Y-m-d');
        return $this->getByDateRange($today . ' 00:00:00', $today . ' 23:59:59', $userId);
    }
}