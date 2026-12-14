<?php

class Opcr extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'OpcrStrategy' => array(

      'foreignKey' => 'opcr_id'

    ),

    'OpcrDevelopment' => array(

      'foreignKey' => 'organization_plan_id'

    ),

    'OpcrRecord' => array(

      'foreignKey' => 'opcr_id'

    ),

    'OpcrSupport' => array(

      'foreignKey' => 'opcr_id'

    ),


  );

  public function getAllPlan($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Opcr.*,

        PlantillaPosition.name,

        OpcrRecord.totalA2,

        OpcrRecord.count,

        (CASE WHEN IFNULL(OpcrRecord.totalA2 / OpcrRecord.count,0) > 4 THEN 'OUTSTANDING' WHEN IFNULL(OpcrRecord.totalA2 / OpcrRecord.count,0) > 3 AND IFNULL(OpcrRecord.totalA2 / OpcrRecord.count,0) <= 4 THEN 'VERY SATISFACTORY' WHEN IFNULL(OpcrRecord.totalA2 / OpcrRecord.count,0) > 2 AND IFNULL(OpcrRecord.totalA2 / OpcrRecord.count,0) <= 3 THEN 'SATISFACTORY' WHEN IFNULL(OpcrRecord.totalA2 / OpcrRecord.count,0) > 1 AND IFNULL(OpcrRecord.totalA2 / OpcrRecord.count,0) <= 2 THEN 'UNSATISFACTORY' WHEN IFNULL(OpcrRecord.totalA2 / OpcrRecord.count,0) <= 1 THEN 'POOR' ELSE 'N/A' END) as ratings

      FROM

        opcrs as Opcr LEFT JOIN

        employees as Employee ON Opcr.employee_id = Employee.id LEFT JOIN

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

            OpcrRecordSub.opcr_id,

            IFNULL(SUM(OpcrRecordSub.a2),0) as totalA2,

            SUM(1) as count

          FROM 

            opcr_record_subs as OpcrRecordSub

          WHERE

            OpcrRecordSub.visible = true AND 

            OpcrRecordSub.a2 > 0

          GROUP BY

            OpcrRecordSub.opcr_id

        ) as OpcrRecord ON OpcrRecord.opcr_id = Opcr.id 

      WHERE

        Employee.visible = true AND

        Opcr.visible = true $date AND

        (

          Opcr.code LIKE '%$search%' OR 

          Opcr.date LIKE '%$search%' OR 

          Opcr.remarks LIKE '%$search%'

        )

      ORDER BY

        Opcr.id DESC

    ";

  }

  public function countAllPlan($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        opcrs as Opcr LEFT JOIN

        employees as Employee ON Opcr.employee_id = Employee.id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId

      WHERE

        Employee.visible = true AND

        Opcr.visible = true $date AND

        (

          Opcr.code LIKE '%$search%' OR 

          Opcr.date LIKE '%$search%' OR 

          Opcr.remarks LIKE '%$search%'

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