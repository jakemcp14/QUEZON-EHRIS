<?php

class Purchase extends AppModel {

  public $actsAs = array('Containable');

  public function getAllPurchase($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $type = @$conditions['type'];

    return "

      SELECT

        Purchase.*

      FROM

        purchases as Purchase 

      WHERE

        Purchase.visible = true $type AND

        (

          Purchase.item_no LIKE '%$search%' OR

          Purchase.unit_id LIKE '%$search%' OR

          Purchase.item_name LIKE '%$search%' OR 

          Purchase.description LIKE '%$search%'

        )

      ORDER BY

        Purchase.id DESC

    ";

  }

  public function countAllPurchase($conditions = array()) {

    $search = strtolower(@$conditions['search']);

    $type = @$conditions['type'];

    return "

      SELECT

        count(*) as total

      FROM

        purchases as Purchase 

      WHERE

        Purchase.visible = true $type AND

        (

          Purchase.item_no LIKE '%$search%' OR

          Purchase.unit_id LIKE '%$search%' OR

          Purchase.item_name LIKE '%$search%' OR 

          Purchase.description LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPurchase($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPurchase($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}