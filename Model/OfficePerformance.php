<?php

class OfficePerformance extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'OfficePerformanceSub' => array(

      'foreignKey' => 'op_id'

    ),

  );

  public function getAllData($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        OfficePerformance.*

      FROM

        office_performances as OfficePerformance LEFT JOIN

        (

          SELECT

            OfficePerformanceSub.*

          FROM

            office_performance_subs as OfficePerformanceSub

          WHERE 

            OfficePerformanceSub.visible = true

        )as OfficePerformanceSub ON OfficePerformanceSub.op_id =  OfficePerformance.id

      WHERE

        OfficePerformance.visible = true $date AND

        (

          OfficePerformance.mfo LIKE '%$search%' OR

          OfficePerformanceSub.performance_measure LIKE '%$search%' OR

          OfficePerformanceSub.success_indicators LIKE '%$search%' OR 

          OfficePerformanceSub.division LIKE '%$search%' OR 

          OfficePerformanceSub.outcome LIKE '%$search%'

        )

      GROUP BY

        OfficePerformance.id

      ORDER BY

        OfficePerformance.id ASC

    ";

  }

  public function countAllData($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        OfficePerformance.id

      FROM

        office_performances as OfficePerformance LEFT JOIN

        (

          SELECT

            OfficePerformanceSub.*

          FROM

            office_performance_subs as OfficePerformanceSub

          WHERE 

            OfficePerformanceSub.visible = true

        )as OfficePerformanceSub ON OfficePerformanceSub.op_id =  OfficePerformance.id

      WHERE

        OfficePerformance.visible = true $date AND

        (

          OfficePerformance.mfo LIKE '%$search%' OR

          OfficePerformanceSub.performance_measure LIKE '%$search%' OR

          OfficePerformanceSub.success_indicators LIKE '%$search%' OR 

          OfficePerformanceSub.division LIKE '%$search%' OR 

          OfficePerformanceSub.outcome LIKE '%$search%'

        )

      GROUP BY

        OfficePerformance.id

    ) as OfficePerformance ";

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