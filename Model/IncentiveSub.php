<?php

class IncentiveSub extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $hasMany = array(

    'IncentiveSubImage' => array(

      'foreignKey' => 'nominee_id'

    ),

  );

}

?>