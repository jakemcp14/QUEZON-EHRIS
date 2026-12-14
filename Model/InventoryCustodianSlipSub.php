<?php

class InventoryCustodianSlipSub extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'StockSub' => array(

      'foreignKey' => 'ics_sub_id'

    )

  );

}