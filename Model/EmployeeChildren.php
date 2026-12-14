<?php
class EmployeeChildren extends AppModel {

  public $actsAs = array('Containable');
  
  // public $actsAs = array('Containable');
  
  public $belongsTo = array(
    'Employee'  =>  array(
      'foreignKey' => 'employeeId'
    )
  );
   
}