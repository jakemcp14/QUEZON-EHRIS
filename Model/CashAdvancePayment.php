<?php
class CashAdvancePayment extends AppModel {

   public $actsAs = array('Containable');

   public $belongsTo = array(
   
    'CashAdvance'  =>  array(
   
      'foreignKey' => 'cash_advanceId'
   
    )
  
  );

}