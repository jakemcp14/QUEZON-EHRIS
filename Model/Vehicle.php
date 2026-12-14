<?php

class Vehicle extends AppModel {

  public $actsAs = array('Containable');

  public function getAllVehicle($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Vehicle.*

      FROM

        vehicles as Vehicle

      WHERE

        Vehicle.visible = true $date AND

        (

          Vehicle.plate_no LIKE '%$search%' 

        )

      ORDER BY

        Vehicle.id DESC

    ";

  }

  public function countAllVehicle($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        vehicles as Vehicle

      WHERE

        Vehicle.visible = true $date AND

        (

          Vehicle.plate_no LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllVehicle($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllVehicle($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}