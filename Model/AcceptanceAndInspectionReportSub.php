<?php

class AcceptanceAndInspectionReportSub extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'StockSub' => array(

      'foreignKey' => 'air_sub_id'

    )

  );

}