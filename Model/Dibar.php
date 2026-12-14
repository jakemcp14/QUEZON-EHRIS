<?php

class Dibar extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'DibarDecision' => array(

      'foreignKey' => 'dibar_id'

    ),

  );

  public function getAllDibar($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Dibar.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.*,

        PlantillaPosition.name

      FROM

        dibars as Dibar LEFT JOIN

        employees as Employee ON Dibar.employee_id = Employee.id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

      WHERE

        Dibar.visible = true $date AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR 

          Employee.middleName LIKE '%$search%' OR 

          Employee.lastName LIKE '%$search%' OR 

          Dibar.date LIKE '%$search%' OR 

          Dibar.remarks LIKE '%$search%'

        )

      GROUP BY

        Dibar.id

      ORDER BY

        name ASC

    ";

  }

  public function countAllDibar($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        dibars as Dibar LEFT JOIN

        employees as Employee ON Dibar.employee_id = Employee.id

      WHERE

        Dibar.visible = true $date AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR 

          Employee.middleName LIKE '%$search%' OR 

          Employee.lastName LIKE '%$search%' OR 

          Dibar.date LIKE '%$search%' OR 

          Dibar.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllDibar($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllDibar($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}