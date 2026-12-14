<?php

class OfficialTravelRequest extends AppModel
{

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $validate = array(
    'approval_status' => array(
      'numeric' => array(
        'rule' => array('numeric'),
        'message' => 'Approval status must be a number',
        'allowEmpty' => true
      )
    )
  );

  public function getAllOfficialTravelRequest($conditions = array())
  {

    $date        = isset($conditions['date']) ? $conditions['date'] : '';
    $search      = isset($conditions['search']) ? addslashes($conditions['search']) : '';
    $employeeId  = isset($conditions['employeeId']) ? $conditions['employeeId'] : '';
    $status      = isset($conditions['status']) ? $conditions['status'] : '';
    $position_id = isset($conditions['position_id']) ? $conditions['position_id'] : '';
    $office_id   = isset($conditions['office_id']) ? $conditions['office_id'] : '';
    $roles       = isset($conditions['roles']) ? $conditions['roles'] : '';


    return "SELECT

        OfficialTravelRequest.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.*

      FROM

        official_travel_requests as OfficialTravelRequest LEFT JOIN

        employees as Employee ON Employee.id = OfficialTravelRequest.employee_id LEFT JOIN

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

        OfficialTravelRequest.visible = true $date $status $employeeId $position_id $office_id $roles AND

        (Employee.visible = true OR Employee.id IS NULL) AND

        (

          OfficialTravelRequest.reference LIKE '%$search%'

        )

      ORDER BY

        OfficialTravelRequest.reference DESC

    ";
  }

  public function countAllOfficialTravelRequest($conditions = array())
  {

    $date        = isset($conditions['date']) ? $conditions['date'] : '';
    $search      = isset($conditions['search']) ? addslashes($conditions['search']) : '';
    $employeeId  = isset($conditions['employeeId']) ? $conditions['employeeId'] : '';
    $status      = isset($conditions['status']) ? $conditions['status'] : '';
    $position_id = isset($conditions['position_id']) ? $conditions['position_id'] : '';
    $office_id   = isset($conditions['office_id']) ? $conditions['office_id'] : '';
    $roles       = isset($conditions['roles']) ? $conditions['roles'] : '';


    return "SELECT

        count(*) as total

      FROM

        official_travel_requests as OfficialTravelRequest LEFT JOIN

        employees as Employee ON Employee.id = OfficialTravelRequest.employee_id LEFT JOIN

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

        OfficialTravelRequest.visible = true $date $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          OfficialTravelRequest.reference LIKE '%$search%'

        )

      ORDER BY

        OfficialTravelRequest.reference DESC

    ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
  {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllOfficialTravelRequest($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;
  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array())
  {

    $sql = '';

    $sql .= $this->countAllOfficialTravelRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];
  }
}
