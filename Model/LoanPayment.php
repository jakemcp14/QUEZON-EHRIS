<?php
class LoanPayment extends AppModel {

   public $actsAs = array('Containable');

   public $belongsTo = array(
   
    'Loan'  =>  array(
   
      'foreignKey' => 'loan_id'
   
    )
  
  );
  
}