<?php 
class DailyTimeRecordSub extends AppModel {

  public $recursive = -1;
 
  public $actsAs = array('Containable');

  public $belongsTo = array(
 
    'DailyTimeRecord' => array(
 
      'foreignKey' => 'daily_time_record_id'
   
    )
 
  );
  
}
