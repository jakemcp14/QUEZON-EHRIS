<?php

class Ipcr extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );
  
  public $hasMany = array(

    'IpcrRecord' => array(

      'foreignKey' => 'ipcr_id'

    ),

    'IpcrSupport' => array(

      'foreignKey' => 'ipcr_id'

    ),

  );

  public function getAllPlan($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $employeeId = @$conditions['employeeId'];

    return "

      SELECT

        Ipcr.*,

        PlantillaPosition.name,

        IpcrRecord.totalA2,

        IpcrRecord.count,

        (CASE WHEN IFNULL(IpcrRecord.totalA2 / IpcrRecord.count,0) > 4 THEN 'OUTSTANDING' WHEN IFNULL(IpcrRecord.totalA2 / IpcrRecord.count,0) > 3 AND IFNULL(IpcrRecord.totalA2 / IpcrRecord.count,0) <= 4 THEN 'VERY SATISFACTORY' WHEN IFNULL(IpcrRecord.totalA2 / IpcrRecord.count,0) > 2 AND IFNULL(IpcrRecord.totalA2 / IpcrRecord.count,0) <= 3 THEN 'SATISFACTORY' WHEN IFNULL(IpcrRecord.totalA2 / IpcrRecord.count,0) > 1 AND IFNULL(IpcrRecord.totalA2 / IpcrRecord.count,0) <= 2 THEN 'UNSATISFACTORY' WHEN IFNULL(IpcrRecord.totalA2 / IpcrRecord.count,0) <= 1 THEN 'POOR' ELSE 'N/A' END) as ratings

      FROM

        ipcrs as Ipcr LEFT JOIN

        employees as Employee ON Ipcr.employee_id = Employee.id LEFT JOIN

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

            IpcrRecordSub.ipcr_id,

            IFNULL(SUM(IpcrRecordSub.a2),0) as totalA2,

            SUM(1) as count

          FROM 

            ipcr_record_subs as IpcrRecordSub

          WHERE

            IpcrRecordSub.visible = true AND 

            IpcrRecordSub.a2 > 0

          GROUP BY

            IpcrRecordSub.ipcr_id

        ) as IpcrRecord ON IpcrRecord.ipcr_id = Ipcr.id 

      WHERE

        Employee.visible = true AND

        Ipcr.visible = true $date $employeeId AND

        (

          Ipcr.code LIKE '%$search%' OR 

          Ipcr.date LIKE '%$search%' OR 

          Ipcr.remarks LIKE '%$search%'

        )

      ORDER BY

        Ipcr.id DESC

    ";

  }

  public function countAllPlan($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    return "

      SELECT

        count(*) as total

      FROM

        ipcrs as Ipcr LEFT JOIN

        employees as Employee ON Ipcr.employee_id = Employee.id LEFT JOIN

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

        Ipcr.visible = true $date $employeeId AND

        (

          Ipcr.code LIKE '%$search%' OR 

          Ipcr.date LIKE '%$search%' OR 

          Ipcr.remarks LIKE '%$search%'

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