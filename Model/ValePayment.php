<?php
class ValePayment extends AppModel {

   public $actsAs = array('Containable');

   public $belongsTo = array(
    'Vale'  =>  array(
      'foreignKey' => 'vale_id'
    )
  );
   

}