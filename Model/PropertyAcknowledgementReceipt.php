<?php

class PropertyAcknowledgementReceipt extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'PropertyAcknowledgementReceiptSub' => array(

      'foreignKey' => 'par_id'

    )

  );

  public $belongsTo = array(

    'PurchaseOrder' => array(

      'foreignKey' => 'po_id'

    )

  );

  public function getAllPropertyAcknowledgementReceipt($conditions=array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "

      SELECT

        PropertyAcknowledgementReceipt.*


      FROM

        property_acknowledgement_receipts as PropertyAcknowledgementReceipt

      WHERE

        PropertyAcknowledgementReceipt.visible = true $date AND

        (

          PropertyAcknowledgementReceipt.par_no  LIKE  '%$search%' OR

          PropertyAcknowledgementReceipt.entity_name  LIKE  '%$search%' OR

          PropertyAcknowledgementReceipt.cluster  LIKE  '%$search%'

        )

      ORDER BY 

        PropertyAcknowledgementReceipt.par_no DESC
        
    ";

  }

  public function countAllPropertyAcknowledgementReceipt($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        count(*) as total

      FROM

        property_acknowledgement_receipts as PropertyAcknowledgementReceipt

      WHERE

        PropertyAcknowledgementReceipt.visible = true $date AND

        (

          PropertyAcknowledgementReceipt.par_no  LIKE  '%$search%' OR

          PropertyAcknowledgementReceipt.entity_name  LIKE  '%$search%' OR

          PropertyAcknowledgementReceipt.cluster  LIKE  '%$search%'

        )
    
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPropertyAcknowledgementReceipt($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPropertyAcknowledgementReceipt($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}