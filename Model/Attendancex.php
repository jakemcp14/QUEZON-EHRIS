<?php
// Model/Attendance.php

App::uses('AppModel', 'Model');

class Attendance extends AppModel
{
    public $name = 'Attendance';
    
    public $validate = array(
        'user_id' => array(
            'rule' => 'notBlank',
            'message' => 'User ID is required'
        ),
        'timestamp' => array(
            'rule' => 'notBlank',
            'message' => 'Timestamp is required'
        )
    );
}
