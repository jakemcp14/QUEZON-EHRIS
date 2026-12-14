<?php

class FilledUnfilledPosition extends AppModel {

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllData($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $status = @$conditions['status'];

    $office_id = @$conditions['office_id'];

    $position_id = @$conditions['position_id'];

    return "

      SELECT

        PlantillaPosition.*,

        PlantillaSalarySchedule.*,

        PlantillaItem.*,

        PlantillaOffice.*,

        PlantillaPersonnel.*

      FROM

        plantilla_positions as PlantillaPosition LEFT JOIN

        (

          SELECT

            PlantillaSalarySchedule.*

          FROM

            plantilla_salary_schedules as PlantillaSalarySchedule

          WHERE 

            PlantillaSalarySchedule.visible = true
        
        ) as PlantillaSalarySchedule ON PlantillaPosition.salary_grade_id = PlantillaSalarySchedule.id LEFT JOIN

        (

          SELECT

            PlantillaItem.*

          FROM

            plantilla_items as PlantillaItem

          WHERE 

            PlantillaItem.visible = true
        
        ) as PlantillaItem ON PlantillaPosition.item_number_id = PlantillaItem.id LEFT JOIN

        (

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE 

            PlantillaOffice.visible = true
        
        ) as PlantillaOffice ON PlantillaPosition.office_id = PlantillaOffice.id LEFT JOIN

        (

          SELECT 

            PlantillaPersonnel.position_id,

            Employee.lastName,

            Employee.firstName,

            Employee.middleName,

            Employee.extension,
          
            count(*) as total

          FROM 

            plantilla_personnels as PlantillaPersonnel LEFT JOIN

            employees as Employee ON Employee.id = PlantillaPersonnel.employee_id

          WHERE

            Employee.visible = true AND

            PlantillaPersonnel.visible = true

          GROUP BY

            PlantillaPersonnel.position_id

        )as PlantillaPersonnel ON PlantillaPersonnel.position_id = PlantillaPosition.id

      WHERE

        PlantillaPosition.visible = true $date $status $office_id $position_id AND

        (

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaPersonnel.lastName LIKE '%$search%' OR

          PlantillaPersonnel.firstName LIKE '%$search%' OR

          PlantillaPersonnel.middleName LIKE '%$search%' OR

          PlantillaPersonnel.extension LIKE '%$search%' OR

          PlantillaPosition.place_assignment LIKE '%$search%' OR

          PlantillaPosition.education LIKE '%$search%' OR

          PlantillaPosition.training LIKE '%$search%' OR

          PlantillaPosition.experience LIKE '%$search%' OR

          PlantillaPosition.eligibility LIKE '%$search%' OR

          PlantillaPosition.competency LIKE '%$search%'

        )

      ORDER BY

        PlantillaPosition.name ASC

    ";

  }

  public function countAllData($conditions = array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $status = @$conditions['status'];

    $office_id = @$conditions['office_id'];

    $position_id = @$conditions['position_id'];

    return "

      SELECT

        count(*) as total

      FROM

        plantilla_positions as PlantillaPosition LEFT JOIN

        (

          SELECT

            PlantillaSalarySchedule.*

          FROM

            plantilla_salary_schedules as PlantillaSalarySchedule

          WHERE 

            PlantillaSalarySchedule.visible = true
        
        ) as PlantillaSalarySchedule ON PlantillaPosition.salary_grade_id = PlantillaSalarySchedule.id LEFT JOIN

        (

          SELECT

            PlantillaItem.*

          FROM

            plantilla_items as PlantillaItem

          WHERE 

            PlantillaItem.visible = true
        
        ) as PlantillaItem ON PlantillaPosition.item_number_id = PlantillaItem.id LEFT JOIN

        (

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE 

            PlantillaOffice.visible = true
        
        ) as PlantillaOffice ON PlantillaPosition.office_id = PlantillaOffice.id LEFT JOIN

        (

          SELECT 

            PlantillaPersonnel.position_id,

            Employee.lastName,

            Employee.firstName,

            Employee.middleName,

            Employee.extension,
          
            count(*) as total

          FROM 

            plantilla_personnels as PlantillaPersonnel LEFT JOIN

            employees as Employee ON Employee.id = PlantillaPersonnel.employee_id

          WHERE

            Employee.visible = true AND

            PlantillaPersonnel.visible = true

          GROUP BY

            PlantillaPersonnel.position_id

        )as PlantillaPersonnel ON PlantillaPersonnel.position_id = PlantillaPosition.id

      WHERE

        PlantillaPosition.visible = true $date $status $office_id $position_id AND

        (

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaPersonnel.lastName LIKE '%$search%' OR

          PlantillaPersonnel.firstName LIKE '%$search%' OR

          PlantillaPersonnel.middleName LIKE '%$search%' OR

          PlantillaPersonnel.extension LIKE '%$search%' OR

          PlantillaPosition.place_assignment LIKE '%$search%' OR

          PlantillaPosition.education LIKE '%$search%' OR

          PlantillaPosition.training LIKE '%$search%' OR

          PlantillaPosition.experience LIKE '%$search%' OR

          PlantillaPosition.eligibility LIKE '%$search%' OR

          PlantillaPosition.competency LIKE '%$search%'

        )

    ";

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