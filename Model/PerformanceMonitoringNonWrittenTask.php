<?php

class PerformanceMonitoringNonWrittenTask extends AppModel {

  public $actsAs = array('Containable');

  public function getAllData($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PerformanceMonitoringNonWrittenTask.*

      FROM

        performance_monitoring_non_written_tasks as PerformanceMonitoringNonWrittenTask 

      WHERE

        PerformanceMonitoringNonWrittenTask.visible = true $date AND

        (

          PerformanceMonitoringNonWrittenTask.date LIKE '%$search%' OR

          PerformanceMonitoringNonWrittenTask.success_indicator LIKE '%$search%' OR

          PerformanceMonitoringNonWrittenTask.remarks LIKE '%$search%' OR 

          PerformanceMonitoringNonWrittenTask.date_assigned LIKE '%$search%' OR 

          PerformanceMonitoringNonWrittenTask.status LIKE '%$search%'

        )

      GROUP BY

        PerformanceMonitoringNonWrittenTask.id

      ORDER BY

        PerformanceMonitoringNonWrittenTask.id ASC

    ";

  }

  public function countAllData($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        PerformanceMonitoringNonWrittenTask.*

      FROM

        performance_monitoring_non_written_tasks as PerformanceMonitoringNonWrittenTask 

      WHERE

        PerformanceMonitoringNonWrittenTask.visible = true $date AND

        (

          PerformanceMonitoringNonWrittenTask.date LIKE '%$search%' OR

          PerformanceMonitoringNonWrittenTask.success_indicator LIKE '%$search%' OR

          PerformanceMonitoringNonWrittenTask.remarks LIKE '%$search%' OR 

          PerformanceMonitoringNonWrittenTask.date_assigned LIKE '%$search%' OR 

          PerformanceMonitoringNonWrittenTask.status LIKE '%$search%'

        )

      GROUP BY

        PerformanceMonitoringNonWrittenTask.id

    ) as PerformanceMonitoringNonWrittenTask ";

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