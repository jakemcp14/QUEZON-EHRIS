<?php

class SpmsCalendar extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'SpmsCalendarSub' => array(

      'foreignKey' => 'spms_id'

    ),

  );

  public function getAllData($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        SpmsCalendar.*

      FROM

        spms_calendars as SpmsCalendar LEFT JOIN

        (

          SELECT

            SpmsCalendarSub.*

          FROM

            spms_calendar_subs as SpmsCalendarSub

          WHERE 

            SpmsCalendarSub.visible = true

        )as SpmsCalendarSub ON SpmsCalendarSub.spms_id =  SpmsCalendar.id

      WHERE

        SpmsCalendar.visible = true $date AND

        (

          SpmsCalendar.activity LIKE '%$search%' OR

          SpmsCalendarSub.activity LIKE '%$search%' OR

          SpmsCalendarSub.responsible LIKE '%$search%' OR

          SpmsCalendarSub.submit_to LIKE '%$search%'

        )

      GROUP BY

        SpmsCalendar.id

      ORDER BY

        SpmsCalendar.id ASC

    ";

  }

  public function countAllData($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        SpmsCalendar.id

      FROM

        spms_calendars as SpmsCalendar LEFT JOIN

        (

          SELECT

            SpmsCalendarSub.*

          FROM

            spms_calendar_subs as SpmsCalendarSub

          WHERE 

            SpmsCalendarSub.visible = true

        )as SpmsCalendarSub ON SpmsCalendarSub.spms_id =  SpmsCalendar.id

      WHERE

        SpmsCalendar.visible = true $date AND

        (

          SpmsCalendar.activity LIKE '%$search%' OR

          SpmsCalendarSub.activity LIKE '%$search%' OR

          SpmsCalendarSub.responsible LIKE '%$search%' OR

          SpmsCalendarSub.submit_to LIKE '%$search%'

        )

      GROUP BY

        SpmsCalendar.id

    ) as SpmsCalendar ";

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