<?php

class OpcrStrategy extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'OpcrStrategySub' => array(

      'foreignKey' => 'strategy_id'

    ),

  );

}

?>