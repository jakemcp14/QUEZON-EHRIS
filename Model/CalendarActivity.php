<?php

class CalendarActivity extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'CalendarActivitySub' => array(

      'foreignKey' => 'activity_id'

    ),

  );

  public function getAllActivity($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        CalendarActivity.*

      FROM

        calendar_activities as CalendarActivity 

      WHERE

        CalendarActivity.visible = true $date AND

        (

          CalendarActivity.code LIKE '%$search%' OR

          CalendarActivity.title LIKE '%$search%' OR

          CalendarActivity.startDate LIKE '%$search%' OR 

          CalendarActivity.endDate LIKE '%$search%' OR 

          CalendarActivity.date LIKE '%$search%' OR 

          CalendarActivity.remarks LIKE '%$search%'

        )

      ORDER BY

        CalendarActivity.code DESC

    ";

  }

  public function countAllActivity($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        calendar_activities as CalendarActivity 

      WHERE

        CalendarActivity.visible = true $date AND

        (

          CalendarActivity.code LIKE '%$search%' OR

          CalendarActivity.title LIKE '%$search%' OR

          CalendarActivity.startDate LIKE '%$search%' OR 

          CalendarActivity.endDate LIKE '%$search%' OR 

          CalendarActivity.date LIKE '%$search%' OR 

          CalendarActivity.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllActivity($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllActivity($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}