<?php
class TaxPayment extends AppModel {

   public $actsAs = array('Containable');

   public $belongsTo = array(
    'Employee'  =>  array(
      'foreignKey' => 'employee_id'
    )
  );
   

}