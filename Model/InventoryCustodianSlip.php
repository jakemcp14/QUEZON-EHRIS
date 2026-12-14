<?php

class InventoryCustodianSlip extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'InventoryCustodianSlipSub' => array(

      'foreignKey' => 'ics_id'

    )

  );

  public $belongsTo = array(

    'PurchaseOrder' => array(

      'foreignKey' => 'po_id'

    )

  );

  public function getAllInventoryCustodianSlip($conditions=array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "

      SELECT

        InventoryCustodianSlip.*


      FROM

        inventory_custodian_slips as InventoryCustodianSlip

      WHERE

        InventoryCustodianSlip.visible = true $date AND

        (

          InventoryCustodianSlip.ics_no  LIKE  '%$search%' OR

          InventoryCustodianSlip.entity_name  LIKE  '%$search%' OR

          InventoryCustodianSlip.cluster  LIKE  '%$search%'

        )

      ORDER BY 

        InventoryCustodianSlip.ics_no DESC
        
    ";

  }

  public function countAllInventoryCustodianSlip($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        count(*) as total

      FROM

        inventory_custodian_slips as InventoryCustodianSlip

      WHERE

        InventoryCustodianSlip.visible = true $date AND

        (

          InventoryCustodianSlip.ics_no  LIKE  '%$search%' OR

          InventoryCustodianSlip.entity_name  LIKE  '%$search%' OR

          InventoryCustodianSlip.cluster  LIKE  '%$search%'

        )
    
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllInventoryCustodianSlip($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllInventoryCustodianSlip($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}