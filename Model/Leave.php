<?php
class Leave extends AppModel {

	public $recursive = -1;

  public $actsAs = array('Containable');
	
	public $belongsTo = array(

	  'Department',

	  'Employee' => array(

      'foreignKey' => 'employeeId',

    ),

	 );
  
	public function validSave($data) {

    $result = array();

    // transform data
    $data['name']  = properCase(@$data['name']);


    $existingConditions = array();

      $existingConditions['name'] = $data['name'];

      $existingConditions['visible']   = true;

    
      if ($this->save($data)) {

        $result = array(

          'ok'  => true,

          'msg' => 'Leave has been saved.'

        );

      }

    return $result;
  
  }

  public function getAllLeaveRequest($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $leavestatus = @$conditions['leavestatus'];

    $leavetype = @$conditions['leavetype'];

    return "SELECT

        Leaves.id,
    
        Leaves.date,

        Leaves.endDate,

        Leaves.approved,

        Leaves.leave_type,

        Employee.firstName,

        Employee.lastName

      FROM

        leaves as Leaves LEFT join

        employees as Employee ON Employee.id = Leaves.employeeId

      WHERE

        Leaves.visible = true $date $leavetype $leavestatus AND

        (

           CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

           CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

           CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )
        
        
    ";

  }

  public function countAllLeaveRequest($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $leavestatus = @$conditions['leavestatus'];

    $leavetype = @$conditions['leavetype'];
    
    return "SELECT

        count(*) as total

       FROM

        leaves as Leaves LEFT join

        employees as Employee ON Employee.id = Leaves.employeeId

       WHERE

        Leaves.visible = true $date $leavetype $leavestatus AND

        (

           CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

           CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

           CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )
        
      ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLeaveRequest($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLeaveRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
	
}
