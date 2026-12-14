<?php
class StorePayment extends AppModel {

   public $actsAs = array('Containable');

   public $belongsTo = array(
    'Store'  =>  array(
      'foreignKey' => 'store_id'
    )
  );
   

}