<?php

class BuildOpcr extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'dept_head_id'

    )

  );

  public $hasMany = array(

    'BuildOpcrStrategy' => array(

      'foreignKey' => 'organization_plan_id'

    ),

    'BuildOpcrRecord' => array(

      'foreignKey' => 'opcr_id'

    ),

    'BuildOpcrSupport' => array(

      'foreignKey' => 'opcr_id'

    ),

  );

  public function getAllPlan($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        BuildOpcr.*,

        PlantillaPosition.name

      FROM

        build_opcrs as BuildOpcr LEFT JOIN

        (

          SELECT

            Employee.id,

            PlantillaPosition.name

          FROM

            employees as Employee LEFT JOIN

            plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

          WHERE

            Employee.visible = true AND

            PlantillaPosition.visible = true
         
        ) as PlantillaPosition ON PlantillaPosition.id = BuildOpcr.dept_head_id

      WHERE

        BuildOpcr.visible = true $date AND

        (

          BuildOpcr.code LIKE '%$search%' OR 

          BuildOpcr.date LIKE '%$search%' OR 

          PlantillaPosition.name LIKE '%$search%' OR

          BuildOpcr.remarks LIKE '%$search%'

        )

      ORDER BY

        BuildOpcr.id DESC

    ";

  }

  public function countAllPlan($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        build_opcrs as BuildOpcr LEFT JOIN

        (

          SELECT

            Employee.id,

            PlantillaPosition.name

          FROM

            employees as Employee LEFT JOIN

            plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

          WHERE

            Employee.visible = true AND

            PlantillaPosition.visible = true
         
        ) as PlantillaPosition ON PlantillaPosition.id = BuildOpcr.dept_head_id

      WHERE

        BuildOpcr.visible = true $date AND

        (

          BuildOpcr.code LIKE '%$search%' OR 

          BuildOpcr.date LIKE '%$search%' OR 

          PlantillaPosition.name LIKE '%$search%' OR

          BuildOpcr.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlan($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlan($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}