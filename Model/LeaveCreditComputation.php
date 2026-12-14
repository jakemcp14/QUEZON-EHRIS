<?php

class LeaveCreditComputation extends AppModel {
  public $actsAs = array('Containable');

  public $belongsTo = array(
    'LeaveCredit' => array(
      'foreignKey' => 'leave_credit_id'
    ),
    'LeaveApplication' => array(
      'className' => 'LeaveApplication',
      'foreignKey' => 'leave_id'
    )
  );
}
