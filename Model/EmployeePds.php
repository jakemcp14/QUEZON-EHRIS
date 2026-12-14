<?php
class EmployeePds extends AppModel {
 
  public $actsAs = array('Containable');

  public $belongsTo = array(
    'Employee' => array(
      'foreignKey' => 'employeeId'
    )
  );
}