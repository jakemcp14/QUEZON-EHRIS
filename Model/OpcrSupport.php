<?php

class OpcrSupport extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'OpcrSupportSub' => array(

      'foreignKey' => 'opcr_support_id'

    ),

  );

}

?>