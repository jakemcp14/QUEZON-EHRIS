<?php

class Dpcr extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'DpcrStrategy' => array(

      'foreignKey' => 'dpcr_id'

    ),

  );

  public function getAllPlan($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Dpcr.*,

        PlantillaPosition.name,

        DpcrStrategy.totalA2,

        DpcrStrategy.count,

        (CASE WHEN IFNULL(DpcrStrategy.totalA2 / DpcrStrategy.count,0) > 4 THEN 'OUTSTANDING' WHEN IFNULL(DpcrStrategy.totalA2 / DpcrStrategy.count,0) > 3 AND IFNULL(DpcrStrategy.totalA2 / DpcrStrategy.count,0) <= 4 THEN 'VERY SATISFACTORY' WHEN IFNULL(DpcrStrategy.totalA2 / DpcrStrategy.count,0) > 2 AND IFNULL(DpcrStrategy.totalA2 / DpcrStrategy.count,0) <= 3 THEN 'SATISFACTORY' WHEN IFNULL(DpcrStrategy.totalA2 / DpcrStrategy.count,0) > 1 AND IFNULL(DpcrStrategy.totalA2 / DpcrStrategy.count,0) <= 2 THEN 'UNSATISFACTORY' WHEN IFNULL(DpcrStrategy.totalA2 / DpcrStrategy.count,0) <= 1 THEN 'POOR' ELSE 'N/A' END) as ratings

      FROM

        dpcrs as Dpcr LEFT JOIN

        employees as Employee ON Dpcr.employee_id = Employee.id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        (

          SELECT 

            DpcrStrategySub.dpcr_id,

            IFNULL(SUM(DpcrStrategySub.a2),0) as totalA2,

            SUM(1) as count

          FROM 

            dpcr_strategy_subs as DpcrStrategySub

          WHERE

            DpcrStrategySub.visible = true AND 

            DpcrStrategySub.a2 > 0

          GROUP BY

            DpcrStrategySub.dpcr_id

        ) as DpcrStrategy ON DpcrStrategy.dpcr_id = Dpcr.id 

      WHERE

        Employee.visible = true AND

        Dpcr.visible = true $date AND

        (

          Dpcr.code LIKE '%$search%' OR 

          Dpcr.date LIKE '%$search%' OR 

          Dpcr.remarks LIKE '%$search%'

        )

      ORDER BY

        Dpcr.id DESC

    ";

  }

  public function countAllPlan($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        dpcrs as Dpcr LEFT JOIN

        employees as Employee ON Dpcr.employee_id = Employee.id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        (

          SELECT 

            DpcrStrategySub.dpcr_id,

            IFNULL(SUM(DpcrStrategySub.a2),0) as totalA2,

            SUM(1) as count

          FROM 

            dpcr_strategy_subs as DpcrStrategySub

          WHERE

            DpcrStrategySub.visible = true AND 

            DpcrStrategySub.a2 > 0

          GROUP BY

            DpcrStrategySub.dpcr_id

        ) as DpcrStrategySub ON DpcrStrategySub.dpcr_id = Dpcr.id 

      WHERE

        Employee.visible = true AND

        Dpcr.visible = true $date AND

        (

          Dpcr.code LIKE '%$search%' OR 

          Dpcr.date LIKE '%$search%' OR 

          Dpcr.remarks LIKE '%$search%'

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