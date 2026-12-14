<?php

class Factor extends AppModel {

  public $actsAs = array('Containable');

  public function getAllFactor($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $roles = @$conditions['roles'];

    return "

      SELECT

        Factor.*

      FROM

        factors as Factor 

      WHERE

        Factor.visible = true AND

        (

          Factor.name LIKE '%$search%'

        )

      ORDER BY

        Factor.id ASC

    ";

  }

  public function countAllFactor($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $roles = @$conditions['roles'];

    return "

      SELECT

        count(*) as total

      FROM

        factors as Factor 

      WHERE

        Factor.visible = true AND

        (

          Factor.name LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllFactor($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllFactor($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}