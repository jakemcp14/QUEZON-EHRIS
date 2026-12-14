<?php

class Pcc extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PccSub' => array(

      'foreignKey' => 'pcc_id'
      
    ),

  );

  public function getAllPcc($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Pcc.*

      FROM

        pccs as Pcc 

      WHERE

        Pcc.visible = true $date AND

        (

          Pcc.code LIKE '%$search%' OR

          Pcc.type LIKE '%$search%' OR

          Pcc.startDate LIKE '%$search%' OR 

          Pcc.endDate LIKE '%$search%' OR 

          Pcc.date LIKE '%$search%' OR 

          Pcc.remarks LIKE '%$search%'

        )

      ORDER BY

        Pcc.code DESC

    ";

  }

  public function countAllPcc($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        pccs as Pcc 

      WHERE

        Pcc.visible = true $date AND

        (

          Pcc.code LIKE '%$search%' OR

          Pcc.type LIKE '%$search%' OR

          Pcc.startDate LIKE '%$search%' OR 

          Pcc.endDate LIKE '%$search%' OR 

          Pcc.date LIKE '%$search%' OR 

          Pcc.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPcc($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPcc($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}