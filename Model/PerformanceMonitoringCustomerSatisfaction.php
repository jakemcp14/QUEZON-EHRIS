<?php

class PerformanceMonitoringCustomerSatisfaction extends AppModel {

  public $actsAs = array('Containable');

  public function getAllData($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PerformanceMonitoringCustomerSatisfaction.*

      FROM

        performance_monitoring_customer_satisfactions as PerformanceMonitoringCustomerSatisfaction 

      WHERE

        PerformanceMonitoringCustomerSatisfaction.visible = true $date AND

        (

          PerformanceMonitoringCustomerSatisfaction.date_from LIKE '%$search%' OR

          PerformanceMonitoringCustomerSatisfaction.date_to LIKE '%$search%' OR

          PerformanceMonitoringCustomerSatisfaction.services LIKE '%$search%' OR

          PerformanceMonitoringCustomerSatisfaction.no_clients LIKE '%$search%' OR 

          PerformanceMonitoringCustomerSatisfaction.no_retrieved_feedback LIKE '%$search%' OR 

          PerformanceMonitoringCustomerSatisfaction.ratings LIKE '%$search%' OR 

          PerformanceMonitoringCustomerSatisfaction.comments LIKE '%$search%' OR 

          PerformanceMonitoringCustomerSatisfaction.action_taken LIKE '%$search%'

        )

      GROUP BY

        PerformanceMonitoringCustomerSatisfaction.id

      ORDER BY

        PerformanceMonitoringCustomerSatisfaction.id ASC

    ";

  }

  public function countAllData($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        PerformanceMonitoringCustomerSatisfaction.*

      FROM

        performance_monitoring_customer_satisfactions as PerformanceMonitoringCustomerSatisfaction 

      WHERE

        PerformanceMonitoringCustomerSatisfaction.visible = true $date AND

        (

          PerformanceMonitoringCustomerSatisfaction.date_from LIKE '%$search%' OR

          PerformanceMonitoringCustomerSatisfaction.date_to LIKE '%$search%' OR

          PerformanceMonitoringCustomerSatisfaction.services LIKE '%$search%' OR

          PerformanceMonitoringCustomerSatisfaction.no_clients LIKE '%$search%' OR 

          PerformanceMonitoringCustomerSatisfaction.no_retrieved_feedback LIKE '%$search%' OR 

          PerformanceMonitoringCustomerSatisfaction.ratings LIKE '%$search%' OR 

          PerformanceMonitoringCustomerSatisfaction.comments LIKE '%$search%' OR 

          PerformanceMonitoringCustomerSatisfaction.action_taken LIKE '%$search%'

        )

      GROUP BY

        PerformanceMonitoringCustomerSatisfaction.id

    ) as PerformanceMonitoringCustomerSatisfaction ";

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