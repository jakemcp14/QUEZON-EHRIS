<?php

class OpcrIpcrRequest extends AppModel
{

  public $actsAs = array('Containable');





  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),




  );

  public $hasMany = array(

    'OpcrIpcrImage'

  );



  public function getAllOpcrIpcrRequest($conditions = array())
  {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];
    $type_id = @ $conditions['type_id'];

    return "SELECT

        OpcrIpcrRequest.*

      FROM

        opcr_ipcr_requests as OpcrIpcrRequest

      WHERE

        OpcrIpcrRequest.visible = true $condition $status $employeeId   $type_id  AND

        (

          OpcrIpcrRequest.control_no LIKE '%$search%' OR 

          OpcrIpcrRequest.employee_name LIKE '%$search%' OR 

          OpcrIpcrRequest.employee_number LIKE '%$search%'

        )

      ORDER BY

        OpcrIpcrRequest.control_no DESC

    ";
  }

  public function countAllOpcrIpcrRequest($conditions = array())
  {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $type_id = @ $conditions['type_id'];


    return "SELECT

        count(*) as total

      FROM

        opcr_ipcr_requests as OpcrIpcrRequest

      WHERE

        OpcrIpcrRequest.visible = true $condition $status $employeeId   $type_id  AND

        (

          OpcrIpcrRequest.control_no LIKE '%$search%' OR 

          OpcrIpcrRequest.employee_name LIKE '%$search%' OR 

          OpcrIpcrRequest.employee_number LIKE '%$search%'
          
        )

    ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
  {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllOpcrIpcrRequest($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;
  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array())
  {

    $sql = '';

    $sql .= $this->countAllOpcrIpcrRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];
  }
}
