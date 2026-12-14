<?php

class OtherIncomeRegistrySub extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'OtherIncomeRegistry' => array(

      'foreignKey' => 'income_id'

    )

  );

}
