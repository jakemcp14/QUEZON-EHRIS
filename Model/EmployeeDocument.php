<?php
App::uses('AppModel', 'Model');

class EmployeeDocument extends AppModel {

  public $recursive = -1;
  
  public $actsAs = array('Containable');

  public function getAllEmployeeDocuments($conditions=array()) {

    $condition = @$conditions['condition'];

    $search = addslashes(@$conditions['searching']);

    return "SELECT

        EmployeeDocument.*

      FROM

        employee_documents as EmployeeDocument

      WHERE

        EmployeeDocument.visible = true $condition AND

        (EmployeeDocument.name LIKE '%$search%' OR

        EmployeeDocument.date LIKE '%$search%')

      ORDER BY

        EmployeeDocument.name ASC
        
    ";

  }

  public function countAllEmployeeDocuments($conditions=array()) {

    $condition = @$conditions['condition'];

    $search = addslashes(@$conditions['searching']);

    return "SELECT

        count(*) as total

      FROM

        employee_documents as EmployeeDocument

      WHERE

        EmployeeDocument.visible = true $condition AND

        (EmployeeDocument.name LIKE '%$search%' OR

        EmployeeDocument.date LIKE '%$search%')

        ORDER BY

        EmployeeDocument.name ASC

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