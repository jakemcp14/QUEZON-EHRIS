<?php

class PerformanceMonitoringWrittenTask extends AppModel {

  public $actsAs = array('Containable');

  public function getAllData($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PerformanceMonitoringWrittenTask.*

      FROM

        performance_monitoring_written_tasks as PerformanceMonitoringWrittenTask 

      WHERE

        PerformanceMonitoringWrittenTask.visible = true $date AND

        (

          PerformanceMonitoringWrittenTask.date LIKE '%$search%' OR

          PerformanceMonitoringWrittenTask.success_indicator LIKE '%$search%' OR

          PerformanceMonitoringWrittenTask.required_output LIKE '%$search%' OR 

          PerformanceMonitoringWrittenTask.date_assigned LIKE '%$search%' OR 

          PerformanceMonitoringWrittenTask.date_submitted LIKE '%$search%'

        )

      GROUP BY

        PerformanceMonitoringWrittenTask.id

      ORDER BY

        PerformanceMonitoringWrittenTask.id ASC

    ";

  }

  public function countAllData($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        PerformanceMonitoringWrittenTask.*

      FROM

        performance_monitoring_written_tasks as PerformanceMonitoringWrittenTask 

      WHERE

        PerformanceMonitoringWrittenTask.visible = true $date AND

        (

          PerformanceMonitoringWrittenTask.date LIKE '%$search%' OR

          PerformanceMonitoringWrittenTask.success_indicator LIKE '%$search%' OR

          PerformanceMonitoringWrittenTask.required_output LIKE '%$search%' OR 

          PerformanceMonitoringWrittenTask.date_assigned LIKE '%$search%' OR 

          PerformanceMonitoringWrittenTask.date_submitted LIKE '%$search%'

        )

      GROUP BY

        PerformanceMonitoringWrittenTask.id

    ) as PerformanceMonitoringWrittenTask ";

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