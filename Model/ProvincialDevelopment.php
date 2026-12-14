<?php

class ProvincialDevelopment extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'ProvincialDevelopmentSub' => array(

      'foreignKey' => 'pdpfp_id'

    ),

  );

  public function getAllPdpfp($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        ProvincialDevelopment.*

      FROM

        provincial_developments as ProvincialDevelopment 

      WHERE

        ProvincialDevelopment.visible = true $date AND

        (

          ProvincialDevelopment.code LIKE '%$search%' OR

          ProvincialDevelopment.lce LIKE '%$search%' OR

          ProvincialDevelopment.startDate LIKE '%$search%' OR 

          ProvincialDevelopment.endDate LIKE '%$search%' OR 

          ProvincialDevelopment.date LIKE '%$search%' OR 

          ProvincialDevelopment.remarks LIKE '%$search%'

        )

      ORDER BY

        ProvincialDevelopment.code DESC

    ";

  }

  public function countAllPdpfp($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        provincial_developments as ProvincialDevelopment 

      WHERE

        ProvincialDevelopment.visible = true $date AND

        (

          ProvincialDevelopment.code LIKE '%$search%' OR

          ProvincialDevelopment.lce LIKE '%$search%' OR

          ProvincialDevelopment.startDate LIKE '%$search%' OR 

          ProvincialDevelopment.endDate LIKE '%$search%' OR 

          ProvincialDevelopment.date LIKE '%$search%' OR 

          ProvincialDevelopment.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPdpfp($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPdpfp($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}