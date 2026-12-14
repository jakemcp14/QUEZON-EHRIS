<?php

class OpcrRecord extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'OpcrRecordSub' => array(

      'foreignKey' => 'opcr_record_id'

    ),

  );

}

?>