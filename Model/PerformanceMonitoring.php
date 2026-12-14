<?php

class PerformanceMonitoring extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PerformanceMonitoringSub' => array(

      'foreignKey' => 'pm_id'

    ),

  );

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public function getAllData($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PerformanceMonitoring.*,

        PlantillaOffice.name as office,

        Employee.employeeNumber,

        CONCAT(Employee.lastName, ', ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name

      FROM

        performance_monitorings as PerformanceMonitoring LEFT JOIN

        employees as Employee ON Employee.id = PerformanceMonitoring.employee_id LEFT JOIN

        (

          SELECT

            PerformanceMonitoringSub.*

          FROM

            performance_monitoring_subs as PerformanceMonitoringSub

          WHERE 

            PerformanceMonitoringSub.visible = true

        )as PerformanceMonitoringSub ON PerformanceMonitoringSub.pm_id =  PerformanceMonitoring.id LEFT JOIN

        ( 

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE

            PlantillaOffice.visible = true
 
        ) as PlantillaOffice ON PlantillaOffice.id = PerformanceMonitoring.office_id

      WHERE

        PerformanceMonitoring.visible = true $date AND

        Employee.visible = true AND

        (

          PerformanceMonitoring.reference LIKE '%$search%' OR

          PerformanceMonitoringSub.date LIKE '%$search%' OR

          PerformanceMonitoringSub.incidence LIKE '%$search%' OR 

          PerformanceMonitoringSub.output LIKE '%$search%' OR 

          PerformanceMonitoringSub.impact LIKE '%$search%'

        )

      GROUP BY

        PerformanceMonitoring.id

      ORDER BY

        PerformanceMonitoring.id DESC

    ";

  }

  public function countAllData($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        PerformanceMonitoring.*

      FROM

        performance_monitorings as PerformanceMonitoring LEFT JOIN

        employees as Employee ON Employee.id = PerformanceMonitoring.employee_id LEFT JOIN

        (

          SELECT

            PerformanceMonitoringSub.*

          FROM

            performance_monitoring_subs as PerformanceMonitoringSub

          WHERE 

            PerformanceMonitoringSub.visible = true

        )as PerformanceMonitoringSub ON PerformanceMonitoringSub.pm_id =  PerformanceMonitoring.id 

      WHERE

        PerformanceMonitoring.visible = true $date AND

        Employee.visible = true AND

        (

          PerformanceMonitoring.reference LIKE '%$search%' OR

          PerformanceMonitoringSub.date LIKE '%$search%' OR

          PerformanceMonitoringSub.incidence LIKE '%$search%' OR 

          PerformanceMonitoringSub.output LIKE '%$search%' OR 

          PerformanceMonitoringSub.impact LIKE '%$search%'

        )

      GROUP BY

        PerformanceMonitoring.id

    ) as PerformanceMonitoring ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllData($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllData($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}