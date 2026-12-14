<?php
class LeaveWithoutPay extends AppModel {

  public $actsAs = array('Containable');

    public $belongsTo = array(

    'PlantillaOffice' => array(

    'foreignKey' => 'officeId'
 
    )

  );

  public function getAllLeaveWithoutPay($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        LeaveWithoutPay.*, PlantillaOffice.*

      FROM

      leave_without_pays as LeaveWithoutPay

      LEFT JOIN

      plantilla_offices as PlantillaOffice ON LeaveWithoutPay.officeId = PlantillaOffice.id

      WHERE

        LeaveWithoutPay.visible = true $condition AND

       (LeaveWithoutPay.code LIKE '%$search%')
     
      ORDER BY

        LeaveWithoutPay.id DESC
    ";

  }

  public function countAllLeaveWithoutPay($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

      leave_without_pays as LeaveWithoutPay

      LEFT JOIN

      plantilla_offices as PlantillaOffice ON LeaveWithoutPay.officeId = PlantillaOffice.id

      WHERE

         LeaveWithoutPay.visible = true $condition AND

        (LeaveWithoutPay.code LIKE '%$search%')
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLeaveWithoutPay($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLeaveWithoutPay($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}