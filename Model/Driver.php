<?php

class Driver extends AppModel {

  public $actsAs = array('Containable');

  public function getAllDriver($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Driver.*

      FROM

        drivers as Driver

      WHERE

        Driver.visible = true $date AND

        (

          Driver.name LIKE '%$search%' 

        )

      ORDER BY

        Driver.id DESC

    ";

  }

  public function countAllDriver($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        drivers as Driver

      WHERE

        Driver.visible = true $date AND

        (

          Driver.name LIKE '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllDriver($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllDriver($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}