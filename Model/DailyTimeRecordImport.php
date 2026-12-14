<?php

class DailyTimeRecordImport extends AppModel {
  
  public function getAllImport($conditions = array()) {

    $id = @$conditions['id'];

    return "SELECT

        DailyTimeRecordImport.*

      FROM

        daily_time_record_imports as DailyTimeRecordImport

      WHERE

        DailyTimeRecordImport.visible = true AND

        DailyTimeRecordImport.daily_time_record_id = $id

      ORDER BY

        DailyTimeRecordImport.employeeNumber DESC

    ";

  }

  public function countAllImport($conditions = array()) {

    $id = @$conditions['id'];

    return "SELECT count(*) as total FROM(

      SELECT

        DailyTimeRecordImport.*

      FROM

        daily_time_record_imports as DailyTimeRecordImport

      WHERE

        DailyTimeRecordImport.visible = true AND

        DailyTimeRecordImport.daily_time_record_id = $id

    ) as DailyTimeRecord ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    
    $sql = '';

    $sql .= $this->getAllImport($conditions);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllImport($conditions);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}
