<?php

class TrainingNominationSub extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $hasMany = array(

    'TrainingNominationSubImage' => array(

      'foreignKey' => 'nominee_id'

    ),

  );

}

?>