<?php
class PurchaseOrder extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PurchaseOrderSub' => array(

      'foreignKey' => 'purchase_order_id'

    )

  );

  public function getAllPurchaseOrder($conditions=array()) {

    $search = @$conditions['search'];

    $status = @$conditions['status'];

    $date = @$conditions['date'];

    return "SELECT

        PurchaseOrder.*,

        DATEDIFF(PurchaseOrder.delivery_date,CURDATE()) as intervals

      FROM

        purchase_orders as PurchaseOrder

      WHERE

        PurchaseOrder.visible = true $date $status AND

        (

          PurchaseOrder.po_no          LIKE '%$search%' OR

          PurchaseOrder.supplier_name  LIKE '%$search%' OR

          PurchaseOrder.remarks        LIKE '%$search%' 

        )

      GROUP BY 

        PurchaseOrder.id

      ORDER BY

        PurchaseOrder.po_no DESC

        
    ";

  }

  public function countAllPurchaseOrder($conditions=array()) {

    $search = @$conditions['search'];

    $status = @$conditions['status'];

    $date = @$conditions['date'];

    return "SELECT

       count(*) as total

      FROM

        purchase_orders as PurchaseOrder 

      WHERE

        PurchaseOrder.visible = true $date $status AND

        (

          PurchaseOrder.po_no          LIKE '%$search%' OR

          PurchaseOrder.supplier_name  LIKE '%$search%' OR

          PurchaseOrder.remarks        LIKE '%$search%' 

        )
        
    ";

  }


  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPurchaseOrder($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPurchaseOrder($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
  
}
