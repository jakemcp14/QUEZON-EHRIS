<?php

class AgencyLevelAwardNominationSub extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $hasMany = array(

    'AgencyLevelAwardNominationSubImage' => array(

      'foreignKey' => 'nominee_id'

    ),

  );

}

?>