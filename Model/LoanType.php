<?php
class LoanType extends AppModel {

  public $recursive = -1;
  public $actsAs = array('Containable');
  
  public $hasMany = array(
    'Loan' => array(
      'foreignKey' => 'loan_type_id'
    ),
  );
  
}  