<?php 
class DailyTimeRecordEmployee extends AppModel {

  public $recursive = -1;
 
  public $actsAs = array('Containable');

  public $hasMany = array(
 
    'DailyTimeRecordSub' => array(
 
      'foreignKey' => 'daily_time_record_employee_id'
   
    )
 
  );

  public $belongsTo = array(
 
    'Employee' => array(
 
      'foreignKey' => 'employee_id'
   
    ),

    'OfficialTravelRequest' => array(

      'foreignKey' => 'travel_id'

    )
 
  );
  
}
