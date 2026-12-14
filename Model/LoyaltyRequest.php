<?php

class LoyaltyRequest extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );
  
  public function getAllLoyaltyRequest($conditions=array()) {

    $condition = isset($conditions['date']) ? $conditions['date']:'';

    $status = @$conditions['status'];

    $search = addslashes(isset($conditions['search'])) ? $conditions['search']: '';

    $employeeId = isset($conditions['employeeId']) ? $conditions['employeeId']:'';

    return "SELECT

        LoyaltyRequest.*

      FROM

        loyalty_requests as LoyaltyRequest

      WHERE

        LoyaltyRequest.visible = true $condition $status $employeeId AND

        (

          LoyaltyRequest.control_no LIKE '%$search%' OR 

          LoyaltyRequest.employee_name LIKE '%$search%' OR 

          LoyaltyRequest.employee_number LIKE '%$search%'

        )

      ORDER BY

        LoyaltyRequest.control_no DESC

    ";

  }

  public function countAllLoyaltyRequest($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        count(*) as total

      FROM

        loyalty_requests as LoyaltyRequest

      WHERE

        LoyaltyRequest.visible = true $condition $status $employeeId AND

        (

          LoyaltyRequest.control_no LIKE '%$search%' OR 

          LoyaltyRequest.employee_name LIKE '%$search%' OR 

          LoyaltyRequest.employee_number LIKE '%$search%'
          
        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLoyaltyRequest($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLoyaltyRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);
    
    return $result[0][0]['total'];

  }
}

