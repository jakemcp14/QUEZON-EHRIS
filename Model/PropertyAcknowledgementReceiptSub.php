<?php

class PropertyAcknowledgementReceiptSub extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'StockSub' => array(

      'foreignKey' => 'par_sub_id'

    )

  );

}