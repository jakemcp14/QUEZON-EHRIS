<?php

class Per extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PerSub' => array(

      'foreignKey' => 'per_id'
      
    ),

  );

  public function getAllPer($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Per.*

      FROM

        pers as Per 

      WHERE

        Per.visible = true $date AND

        (

          Per.code LIKE '%$search%' OR

          Per.type LIKE '%$search%' OR

          Per.startDate LIKE '%$search%' OR 

          Per.endDate LIKE '%$search%' OR 

          Per.date LIKE '%$search%' OR 

          Per.remarks LIKE '%$search%'

        )

      ORDER BY

        Per.code DESC

    ";

  }

  public function countAllPer($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        pccs as Per 

      WHERE

        Per.visible = true $date AND

        (

          Per.code LIKE '%$search%' OR

          Per.type LIKE '%$search%' OR

          Per.startDate LIKE '%$search%' OR 

          Per.endDate LIKE '%$search%' OR 

          Per.date LIKE '%$search%' OR 

          Per.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPer($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPer($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}