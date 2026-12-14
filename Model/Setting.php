<?php
App::uses('AppModel', 'Model');
class Setting extends AppModel {

  public $actsAs = array('Containable');
  
  public $hasMany = array(
    'BranchSetting' => array(
      'foreignKey' => 'settingId'
    )
  );

}
