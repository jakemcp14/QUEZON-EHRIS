<?php
App::uses('AppModel', 'Model');

class EmployeeDemographic extends AppModel {

  public $recursive = -1;
  
  public $actsAs = array('Containable');

  public function getAllEmployeeDemographics($conditions=array()) {

    $condition = isset($conditions['condition']) ? $conditions['condition'] : '';

    return "SELECT

        EmployeeDemographic.*

      FROM

        employee_demographics as EmployeeDemographic

      WHERE

        EmployeeDemographic.visible = true $condition 

      ORDER BY

        EmployeeDemographic.name ASC
        
    ";

  }

  public function countAllEmployeeDemographics($conditions=array()) {

    $condition = isset($conditions['condition']) ? $conditions['condition'] : '';

    return "SELECT

        count(*) as total

      FROM

        employee_demographics as EmployeeDemographic

      WHERE

        EmployeeDemographic.visible = true $condition 


        ORDER BY

        EmployeeDemographic.name ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmployeeDocuments($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEmployeeDocuments($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}