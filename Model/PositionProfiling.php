<?php

class PositionProfiling extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'PositionProfilingSub' => array(

      'foreignKey' => 'position_profiling_id'

    ),

  );

  public function getAllPosition($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PositionProfiling.*

      FROM

        position_profilings as PositionProfiling 

      WHERE

        PositionProfiling.visible = true $date AND

        (

          PositionProfiling.position_name LIKE '%$search%' OR 

          PositionProfiling.date LIKE '%$search%' OR 

          PositionProfiling.remarks LIKE '%$search%'

        )

      ORDER BY

        PositionProfiling.id DESC

    ";

  }

  public function countAllPosition($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        position_profilings as PositionProfiling 

      WHERE

        PositionProfiling.visible = true $date AND

        (

          PositionProfiling.position_name LIKE '%$search%' OR 

          PositionProfiling.date LIKE '%$search%' OR 

          PositionProfiling.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPosition($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPosition($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}