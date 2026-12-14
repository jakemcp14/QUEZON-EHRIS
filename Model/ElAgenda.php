<?php

class ElAgenda extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'ElAgendaSub' => array(


      'foreignKey' => 'ela_id'
      
    ),

  );

  public function getAllEla($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        ElAgenda.*

      FROM

        el_agendas as ElAgenda 

      WHERE

        ElAgenda.visible = true $date AND

        (

          ElAgenda.code LIKE '%$search%' OR

          ElAgenda.lce LIKE '%$search%' OR

          ElAgenda.startDate LIKE '%$search%' OR 

          ElAgenda.endDate LIKE '%$search%' OR 

          ElAgenda.date LIKE '%$search%' OR 

          ElAgenda.remarks LIKE '%$search%'

        )

      ORDER BY

        ElAgenda.code DESC

    ";

  }

  public function countAllEla($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        el_agendas as ElAgenda 

      WHERE

        ElAgenda.visible = true $date AND

        (

          ElAgenda.code LIKE '%$search%' OR

          ElAgenda.lce LIKE '%$search%' OR

          ElAgenda.startDate LIKE '%$search%' OR 

          ElAgenda.endDate LIKE '%$search%' OR 

          ElAgenda.date LIKE '%$search%' OR 

          ElAgenda.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEla($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEla($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}