<?php
class Appointment extends AppModel {

  public $actsAs = array('Containable');

  public function validSave($data){

    $result = array();

    // transform data

    $data['reference']       = properCase(@$data['reference']);

    $existingConditions      = array();

    $existingConditions['reference'] = $data['reference'];

    $existingConditions['visible'] = true;

    if (isset($data['id']))

      $existingConditions['id !='] = $data['id'];

    $existing = $this->existing($existingConditions);

    if ($existing) {

      $result = array(

        'ok'  => false,

        'msg' => 'Appointment already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Appointment has been saved.'

        );

      }

    }

    return $result;

  }

  public function getAllAppointments($conditions=array()) {

    $condition = @$conditions['condition'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        Appointment.*, Employee.*

      FROM

        appointments as Appointment LEFT join

        employees as Employee ON Employee.id = Appointment.employeesId

      WHERE

        Appointment.visible = true $condition AND

       (Appointment.reference LIKE '%$search%' OR

        Appointment.employee_name LIKE '%$search%' OR

        Appointment.email LIKE '%$search%' OR

        Appointment.address LIKE '%$search%' OR

        Appointment.purpose LIKE '%$search%')

      ORDER BY

        Appointment.reference ASC
    ";

  }

  public function countAllAppointments($conditions=array()) {

    $condition = @$conditions['condition'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

         appointments as Appointment LEFT join

        employees as Employee ON Employee.id = Appointment.employeesId

      WHERE

        Appointment.visible = true $condition AND

       (Appointment.reference LIKE '%$search%' OR

        Appointment.employee_name LIKE '%$search%' OR

        Appointment.email LIKE '%$search%' OR

        Appointment.address LIKE '%$search%' OR

        Appointment.purpose LIKE '%$search%')

        ORDER BY

        Appointment.reference ASC
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAppointments($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAppointments($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}