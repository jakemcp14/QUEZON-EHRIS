<?php

class DpcrStrategy extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'DpcrStrategySub' => array(

      'foreignKey' => 'dpcr_record_id'

    ),

  );

}

?>