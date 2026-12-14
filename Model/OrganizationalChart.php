<?php

class OrganizationalChart extends AppModel {

  public $actsAs = array('Containable');

  public function getAllOrgChart($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        OrganizationalChart.*

      FROM

        organizational_charts as OrganizationalChart 

      WHERE

        OrganizationalChart.visible = true $date AND

        (

          OrganizationalChart.reference LIKE '%$search%' OR 

          OrganizationalChart.date LIKE '%$search%' OR 

          OrganizationalChart.description LIKE '%$search%'

        )

      ORDER BY

        OrganizationalChart.id DESC

    ";

  }

  public function countAllOrgChart($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        organizational_charts as OrganizationalChart 

      WHERE

        OrganizationalChart.visible = true $date AND

        (

          OrganizationalChart.reference LIKE '%$search%' OR 

          OrganizationalChart.date LIKE '%$search%' OR 

          OrganizationalChart.description LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllOrgChart($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllOrgChart($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}