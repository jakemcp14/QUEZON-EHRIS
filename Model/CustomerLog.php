<?php 
class CustomerLog extends AppModel {

  public $recursive = 0;
  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Branch' => array(
      'foreignKey' => 'branchId'
    )
  );

}  