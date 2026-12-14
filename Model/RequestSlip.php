<?php
class RequestSlip extends AppModel {

  public $belongsTo = array(
    'Employee' => array(
      'foreignKey' => 'requestedBy'
    ),
    'Project' => array(
      'foreignKey' => 'projectId'
    ),    
  );

  public $hasMany = array(
    'RequestSlipSub' => array(
      'foreignKey' => 'request_slip_id'
    ),
  );
  
}