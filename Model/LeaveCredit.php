<?php

class LeaveCredit extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );
  
  public $hasMany = array(

    'LeaveCreditType' => array(

      'foreignKey' => 'leave_credit_id'

    ),

    'LeaveCreditComputation' => array(

      'foreignKey' => 'leave_credit_id'

    ),

    'LeaveCreditComputationCoc' => array(

      'className'  => 'LeaveCreditComputation',

      'foreignKey' => 'leave_credit_id'

    ),

  );

  public function getAllLeaveCredit($conditions=array()) {

    $date = @$conditions['date'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        LeaveCredit.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation,

        Employee.employeeNumber,

        LeaveCreditComputation.vl,

        LeaveCreditComputation.sl

      FROM

        leave_credits as LeaveCredit LEFT JOIN

        employees as Employee ON Employee.id = LeaveCredit.employee_id LEFT JOIN 

        ( 

          SELECT

            LeaveCreditComputation.leave_credit_id,

            IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - (IFNULL(SUM(LeaveCreditComputation.vl_applied),0) + IFNULL(SUM(LeaveCreditComputation.vl_wp),0) + IFNULL(SUM(LeaveCreditComputation.vl_wop),0)) as vl,

            IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - (IFNULL(SUM(LeaveCreditComputation.sl_applied),0) + IFNULL(SUM(LeaveCreditComputation.sl_wp),0) + IFNULL(SUM(LeaveCreditComputation.sl_wop),0)) as sl

          FROM

            leave_credit_computations as LeaveCreditComputation

          WHERE

            LeaveCreditComputation.visible = true

          GROUP BY

            LeaveCreditComputation.leave_credit_id
 
        ) as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        ( 

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE

            PlantillaOffice.visible = true
 
        ) as PlantillaOffice ON PlantillaOffice.id = Employee.officeId

      WHERE

        LeaveCredit.visible = true $date $position_id $office_id AND

        Employee.visible = true AND

        (

          LeaveCredit.code LIKE '%$search%' OR 

          LeaveCredit.employee_name LIKE '%$search%' OR

          LeaveCredit.number_of_credits LIKE '%$search%'

        )

      GROUP BY

        LeaveCredit.id
        
      ORDER BY

        LeaveCredit.employee_name ASC

    ";

  }

  public function countAllLeaveCredit($conditions=array()) {

    $date = @$conditions['date'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        leave_credits as LeaveCredit LEFT JOIN

        employees as Employee ON Employee.id = LeaveCredit.employee_id LEFT JOIN 

        ( 

          SELECT

            LeaveCreditType.leave_credit_id,
            
            IFNULL(SUM(LeaveCreditType.no_of_leave),0) as credit

          FROM

            leave_credit_types as LeaveCreditType

          WHERE

            LeaveCreditType.visible = true

          GROUP BY

            LeaveCreditType.leave_credit_id
 
        ) as LeaveCreditType ON LeaveCreditType.leave_credit_id = LeaveCredit.id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        ( 

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE

            PlantillaOffice.visible = true
 
        ) as PlantillaOffice ON PlantillaOffice.id = Employee.officeId

      WHERE

        LeaveCredit.visible = true $date $position_id $office_id AND

        Employee.visible = true AND

        (

          LeaveCredit.code LIKE '%$search%' OR 

          LeaveCredit.employee_name LIKE '%$search%' OR

          LeaveCredit.number_of_credits LIKE '%$search%'

        )
    ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLeaveCredit($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLeaveCredit($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}