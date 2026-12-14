<?php

class IpcrSupport extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'IpcrSupportSub' => array(

      'foreignKey' => 'Ipcr_support_id'

    ),

  );

}

?>