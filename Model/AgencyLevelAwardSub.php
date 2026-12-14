<?php

class AgencyLevelAwardSub extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $hasMany = array(

    'AgencyLevelAwardSubImage' => array(

      'foreignKey' => 'nominee_id'

    ),

  );

}

?>