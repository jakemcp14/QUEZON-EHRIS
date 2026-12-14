<?php

class IpcrRecord extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'IpcrRecordSub' => array(

      'foreignKey' => 'ipcr_record_id'

    ),

  );

}

?>