<?php

class Report extends AppModel {

  public $recursive = -1;

  public $useTable = false;

  public function getAllEmployee($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        EmploymentStatus.name as statusName,

        PlantillaPosition.name as position_name,

        PlantillaPersonnel.sg

      FROM

        employees as Employee  LEFT JOIN

        employment_statuses as EmploymentStatus ON Employee.employmentStatusId = EmploymentStatus.id LEFT JOIN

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

            PlantillaPersonnel.employee_id,

            CONCAT(PlantillaPersonnel.salary_grade, '-', PlantillaPersonnel.step) as sg

          FROM

            plantilla_personnels as PlantillaPersonnel

          WHERE

            PlantillaPersonnel.visible = true

        ) as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id

      WHERE

        Employee.visible = true $date $position_id $office_id AND

        EmploymentStatus.visible = true AND 

        (

        Employee.lastName LIKE '%$search%' OR 

        Employee.firstName LIKE '%$search%' OR 

        Employee.middleName LIKE '%$search%' OR 

        EmploymentStatus.name LIKE '%$search%'

        )

      GROUP BY

        Employee.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllEmployee($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Employee.id

      FROM

        employees as Employee  LEFT JOIN

        employment_statuses as EmploymentStatus ON Employee.employmentStatusId = EmploymentStatus.id LEFT JOIN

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

            PlantillaPersonnel.employee_id,

            CONCAT(PlantillaPersonnel.salary_grade, '-', PlantillaPersonnel.step) as sg

          FROM

            plantilla_personnels as PlantillaPersonnel

          WHERE

            PlantillaPersonnel.visible = true

        ) as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id

      WHERE

        Employee.visible = true $date $position_id $office_id AND

        EmploymentStatus.visible = true AND 

        (

        Employee.lastName LIKE '%$search%' OR 

        Employee.firstName LIKE '%$search%' OR 

        Employee.middleName LIKE '%$search%'

        )

    ) as Report ";

  }

  public function getAllPersonnel($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office = @$conditions['office'];

    $division = @$conditions['division'];

    $section = @$conditions['section'];

    $position = @$conditions['position'];

    $grade = @$conditions['grade'];

    $gender = @$conditions['gender'];

    return "SELECT * FROM (

      SELECT

        PlantillaPersonnel.*

      FROM

        plantilla_personnels as PlantillaPersonnel

      WHERE

        PlantillaPersonnel.visible = true $date $office $division $section $position $grade $gender AND

        (

          PlantillaPersonnel.employee_number LIKE '%$search%' OR

          PlantillaPersonnel.employee_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

      ORDER BY

        PlantillaPersonnel.employee_number ASC

    ) as Report ";

  }

  public function countAllPersonnel($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office = @$conditions['office'];

    $division = @$conditions['division'];

    $section = @$conditions['section'];

    $position = @$conditions['position'];

    $grade = @$conditions['grade'];

    $gender = @$conditions['gender'];

    return "SELECT count(*) as total FROM (

      SELECT

        PlantillaPersonnel.id

      FROM

        plantilla_personnels as PlantillaPersonnel

      WHERE

        PlantillaPersonnel.visible = true $date $office $division $section $position $grade $gender AND

        (

          PlantillaPersonnel.employee_number LIKE '%$search%' OR

          PlantillaPersonnel.employee_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

      ORDER BY

        PlantillaPersonnel.employee_number ASC

    ) as Report ";

  }

  public function getAllCasual($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        PlantillaPersonnel.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        PlantillaPersonnel.appointment_status = 'CASUAL' AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR

          Employee.lastName LIKE '%$search%' OR

          Employee.middleName LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllCasual($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        PlantillaPersonnel.*

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        PlantillaPersonnel.appointment_status = 'CASUAL' AND
        
        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR

          Employee.lastName LIKE '%$search%' OR

          Employee.middleName LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

    ) as Report ";

  }

  public function getAllRegular($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        PlantillaPersonnel.*,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension,

        Employee.status as employee_statuses,

        Employee.gender,

        EmployeePds.tin,

        EmploymentStatus.name as status,

        Employee.date_of_birth,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) as salary

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

        plantilla_salary_schedules as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id LEFT JOIN

        employee_pds as EmployeePds ON EmployeePds.employeeId = Employee.id LEFT JOIN

        ( 

          SELECT

            EmploymentStatus.*

          FROM

            employment_statuses as EmploymentStatus

          WHERE

            EmploymentStatus.visible = true
 
        ) as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        Employee.visible = true AND

        PlantillaPersonnel.appointment_status = 'REGULAR' AND

        (

          PlantillaPersonnel.ref_no LIKE '%$search%' OR

          PlantillaPersonnel.employee_name LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllRegular($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        PlantillaPersonnel.*,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension,

        Employee.status as employee_statuses,

        Employee.gender,

        EmployeePds.tin,

        EmploymentStatus.name as status,

        Employee.date_of_birth,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) as salary

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

        plantilla_salary_schedules as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id LEFT JOIN

        employee_pds as EmployeePds ON EmployeePds.employeeId = Employee.id LEFT JOIN

        ( 

          SELECT

            EmploymentStatus.*

          FROM

            employment_statuses as EmploymentStatus

          WHERE

            EmploymentStatus.visible = true
 
        ) as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        Employee.visible = true AND

        PlantillaPersonnel.appointment_status = 'REGULAR' AND

        (

          PlantillaPersonnel.ref_no LIKE '%$search%' OR

          PlantillaPersonnel.employee_name LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

    ) as Report ";

  }

  public function getAllJo($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        PlantillaPersonnel.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        PlantillaPersonnel.appointment_status = 'JOB ORDER' AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR

          Employee.lastName LIKE '%$search%' OR

          Employee.middleName LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllJo($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        PlantillaPersonnel.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        PlantillaPersonnel.appointment_status = 'JOB ORDER' AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR

          Employee.lastName LIKE '%$search%' OR

          Employee.middleName LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

    ) as Report ";

  }

  public function getAllCos($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        PlantillaPersonnel.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        PlantillaPersonnel.appointment_status = 'CONTRACT OF SERVICE' AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR

          Employee.lastName LIKE '%$search%' OR

          Employee.middleName LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllCos($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        PlantillaPersonnel.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        PlantillaPersonnel.appointment_status = 'CONTRACT OF SERVICE' AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR

          Employee.lastName LIKE '%$search%' OR

          Employee.middleName LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

    ) as Report ";

  }

  public function getAllAppointment($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        PlantillaPersonnel.*,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension,

        Employee.status as employee_statuses,

        Employee.gender,

        EmployeePds.tin,

        EmploymentStatus.name as status,

        Employee.date_of_birth,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        (CASE WHEN PlantillaPersonnel.appointment_status = 'REGULAR' THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

        plantilla_salary_schedules as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id LEFT JOIN

        employee_pds as EmployeePds ON EmployeePds.employeeId = Employee.id LEFT JOIN

        ( 

          SELECT

            EmploymentStatus.*

          FROM

            employment_statuses as EmploymentStatus

          WHERE

            EmploymentStatus.visible = true
 
        ) as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        Employee.visible = true AND

        (

          PlantillaPersonnel.ref_no LIKE '%$search%' OR

          PlantillaPersonnel.employee_name LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllAppointment($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        PlantillaPersonnel.*

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN

        plantilla_salary_schedules as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id LEFT JOIN

        employee_pds as EmployeePds ON EmployeePds.employeeId = Employee.id LEFT JOIN

        ( 

          SELECT

            EmploymentStatus.*

          FROM

            employment_statuses as EmploymentStatus

          WHERE

            EmploymentStatus.visible = true
 
        ) as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        Employee.visible = true AND

        (

          PlantillaPersonnel.ref_no LIKE '%$search%' OR

          PlantillaPersonnel.employee_name LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

    ) as Report ";

  }

  public function getAllNosa($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        Nosa.*

      FROM

        generation_salary_adjustments as Nosa 

      WHERE

        Nosa.visible = true $date $position_id $office_id AND 

        Nosa.approved_by_id IS NOT NULL AND 

        Nosa.disapproved_by_id IS NULL AND

        (

        Nosa.employee_name LIKE '%$search%' OR

        Nosa.office LIKE '%$search%' OR

        Nosa.position LIKE '%$search%' 

        )

      ORDER BY 

        Nosa.item_number ASC

    ) as Report ";

  }

  public function countAllNosa($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Nosa.*

      FROM

        generation_salary_adjustments as Nosa 

      WHERE

        Nosa.visible = true $date $position_id $office_id AND 

       

        Nosa.approved_by_id IS NOT NULL AND 

        Nosa.disapproved_by_id IS NULL AND

    

        (

        Nosa.employee_name LIKE '%$search%' OR

        Nosa.office LIKE '%$search%' OR

        Nosa.position LIKE '%$search%' 

        )

    ) as Report ";

  }

  public function getAllPlantillaTemplate($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        PlantillaPersonnel.*,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.gender,

        Employee.date_of_birth,

        EmployeePds.tin,

        EmployeePds.sss,

        Employee.status

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN 

        employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

        employee_pds as EmployeePds ON EmployeePds.employeeId = Employee.id 

      WHERE

        PlantillaPersonnel.visible = true $date $position_id $office_id AND 

        PlantillaPersonnel.appointment_status = 'REGULAR' AND 

        Employee.visible = true AND 

        (

        PlantillaPersonnel.employee_name LIKE '%$search%' OR

        PlantillaPersonnel.position_name LIKE '%$search%' OR

        Employee.firstName LIKE '%$search%' OR

        Employee.middleName LIKE '%$search%' OR

        Employee.lastName LIKE '%$search%' 

        )

    ) as Report ";

  }

  public function countAllPlantillaTemplate($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        PlantillaPersonnel.*

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN 

        employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

        employee_pds as EmployeePds ON EmployeePds.employeeId = Employee.id

      WHERE

        PlantillaPersonnel.visible = true $date $position_id $office_id AND 

        PlantillaPersonnel.appointment_status = 'REGULAR' AND 

        Employee.visible = true AND 

        (

        PlantillaPersonnel.employee_name LIKE '%$search%' OR

        PlantillaPersonnel.position_name LIKE '%$search%' OR

        Employee.firstName LIKE '%$search%' OR

        Employee.middleName LIKE '%$search%' OR

        Employee.lastName LIKE '%$search%' 

        )

    ) as Report ";

  }
  
  public function getAllStepIncrement($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        PlantillaPosition.name as position_name,

        PlantillaPersonnel.item_number,

        PlantillaPersonnel.salary_grade,

        PlantillaPersonnel.step,

        PlantillaOffice.name as office_name,

        (CASE WHEN Employee.employmentStatusId = 4 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary,

        PlantillaPersonnel.date_promotion,

        DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 3 YEAR) as step2,

        DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 6 YEAR) as step3,

        DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 9 YEAR) as step4,

        DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 12 YEAR) as step5,

        DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 15 YEAR) as step6,

        DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 18 YEAR) as step7,

        DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 21 YEAR) as step8,

        IFNULL(LeaveCredit.lwop1,'') as lwop1,

        IFNULL(LeaveCredit.lwop2,'') as lwop2,

        IFNULL(LeaveCredit.lwop3,'') as lwop3,

        IFNULL(LeaveCredit.lwop4,'') as lwop4,

        IFNULL(LeaveCredit.lwop5,'') as lwop5,

        IFNULL(LeaveCredit.lwop6,'') as lwop6,

        IFNULL(LeaveCredit.lwop7,'') as lwop7

      FROM

        employees as Employee  LEFT JOIN

        plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id  LEFT JOIN 

        plantilla_personnels as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN 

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

            PlantillaSalarySchedule.*

          FROM

            plantilla_salary_schedules as PlantillaSalarySchedule

          WHERE

            PlantillaSalarySchedule.visible = true

        ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id LEFT JOIN

        (

          SELECT 

            PlantillaPersonnel.employee_id,

            SUM(IFNULL((CASE WHEN DATE(LeaveCreditComputation.period) >= PlantillaPersonnel.date_promotion AND DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 3 YEAR) THEN (IFNULL(LeaveCreditComputation.vl_wop,0) + IFNULL(LeaveCreditComputation.sl_wop,0)) ELSE 0 END),0)) as lwop1,

            SUM(IFNULL((CASE WHEN DATE(LeaveCreditComputation.period) >= DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 3 YEAR) AND DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 6 YEAR) THEN (IFNULL(LeaveCreditComputation.vl_wop,0) + IFNULL(LeaveCreditComputation.sl_wop,0)) ELSE 0 END),0)) as lwop2,

            SUM(IFNULL((CASE WHEN DATE(LeaveCreditComputation.period) >= DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 6 YEAR) AND DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 9 YEAR) THEN (IFNULL(LeaveCreditComputation.vl_wop,0) + IFNULL(LeaveCreditComputation.sl_wop,0)) ELSE 0 END),0)) as lwop3,

            SUM(IFNULL((CASE WHEN DATE(LeaveCreditComputation.period) >= DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 9 YEAR) AND DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 12 YEAR) THEN (IFNULL(LeaveCreditComputation.vl_wop,0) + IFNULL(LeaveCreditComputation.sl_wop,0)) ELSE 0 END),0)) as lwop4,

            SUM(IFNULL((CASE WHEN DATE(LeaveCreditComputation.period) >= DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 12 YEAR) AND DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 15 YEAR) THEN (IFNULL(LeaveCreditComputation.vl_wop,0) + IFNULL(LeaveCreditComputation.sl_wop,0)) ELSE 0 END),0)) as lwop5,

            SUM(IFNULL((CASE WHEN DATE(LeaveCreditComputation.period) >= DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 15 YEAR) AND DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 18 YEAR) THEN (IFNULL(LeaveCreditComputation.vl_wop,0) + IFNULL(LeaveCreditComputation.sl_wop,0)) ELSE 0 END),0)) as lwop6,

            SUM(IFNULL((CASE WHEN DATE(LeaveCreditComputation.period) >= DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 18 YEAR) AND DATE(LeaveCreditComputation.period) < DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL 21 YEAR) THEN (IFNULL(LeaveCreditComputation.vl_wop,0) + IFNULL(LeaveCreditComputation.sl_wop,0)) ELSE 0 END),0)) as lwop7

          FROM

            leave_credits as LeaveCredit LEFT JOIN

            leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id LEFT JOIN

            plantilla_personnels as PlantillaPersonnel ON PlantillaPersonnel.employee_id = LeaveCredit.employee_id

          WHERE

            PlantillaPersonnel.visible = true AND

            LeaveCreditComputation.visible = true AND

            LeaveCredit.visible = true

          GROUP BY

            LeaveCredit.employee_id

        ) as LeaveCredit ON LeaveCredit.employee_id = Employee.id

      WHERE

        Employee.visible = true $date $position_id $office_id AND
        
        PlantillaPersonnel.visible = true AND

        Employee.employmentStatusId = 4 AND

        PlantillaOffice.visible = true AND

        (

          Employee.lastName LIKE '%$search%' OR 

          Employee.firstName LIKE '%$search%' OR 

          Employee.middleName LIKE '%$search%'

        )

      GROUP BY

        Employee.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllStepIncrement($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Employee.id

      FROM

        employees as Employee  LEFT JOIN

        plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id  LEFT JOIN 

        plantilla_personnels as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN 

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

            PlantillaSalarySchedule.*

          FROM

            plantilla_salary_schedules as PlantillaSalarySchedule

          WHERE

            PlantillaSalarySchedule.visible = true

        ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id

      WHERE

        Employee.visible = true $date $position_id $office_id AND
        
        PlantillaPersonnel.visible = true AND

        Employee.employmentStatusId = 4 AND
        
        PlantillaOffice.visible = true AND

        (

          Employee.lastName LIKE '%$search%' OR 

          Employee.firstName LIKE '%$search%' OR 

          Employee.middleName LIKE '%$search%'

        )

      GROUP BY

        Employee.id

    ) as Report ";

  }
  
  public function getAllStepIncrementPer($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $order = @$conditions['order'];

    return "SELECT * FROM (

      SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        PlantillaPosition.name as position_name,

        PlantillaPersonnel.item_number,

        PlantillaPersonnel.salary_grade,

        PlantillaPersonnel.step,

        PlantillaOffice.name as office_name,

        (CASE WHEN Employee.employmentStatusId = 4 THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary,

        PlantillaPersonnel.date_promotion,

        (PlantillaPersonnel.step - 1) * 3 AS years,

        DATE_ADD(PlantillaPersonnel.date_promotion, INTERVAL ((PlantillaPersonnel.step - 1) * 3) YEAR) as last_step_increment,  

        -- IFNULL(GenerationSalaryAdjustment.last_step_increment,PlantillaPersonnel.date_promotion) as last_step_increment,

        DATE_ADD(IFNULL(GenerationSalaryAdjustment.last_step_increment,PlantillaPersonnel.date_promotion), INTERVAL 3 YEAR) as due_date,

        IFNULL(PlantillaPersonnel.step + 1,0) as due_step

      FROM

        employees as Employee  LEFT JOIN

        plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id  LEFT JOIN 

        plantilla_personnels as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN 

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

            PlantillaSalarySchedule.*

          FROM

            plantilla_salary_schedules as PlantillaSalarySchedule

          WHERE

            PlantillaSalarySchedule.visible = true

        ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id LEFT JOIN
        
        (

          SELECT

            GenerationSalaryAdjustment.id,

            GenerationSalaryAdjustment.employee_id,

            max(GenerationSalaryAdjustment.date) as last_step_increment

          FROM

            generation_salary_adjustments as GenerationSalaryAdjustment

          WHERE

            GenerationSalaryAdjustment.visible = true AND

            GenerationSalaryAdjustment.approve = 1

          GROUP BY

            GenerationSalaryAdjustment.employee_id

          ORDER BY

            GenerationSalaryAdjustment.date DESC

        ) as GenerationSalaryAdjustment on GenerationSalaryAdjustment.employee_id = Employee.id

      WHERE

        Employee.visible = true $date $position_id $office_id AND
        
        PlantillaPersonnel.visible = true AND

        Employee.employmentStatusId = 4 AND

        PlantillaOffice.visible = true AND

        (

          PlantillaPersonnel.item_number LIKE '%$search%' OR 

          Employee.lastName LIKE '%$search%' OR 

          Employee.firstName LIKE '%$search%' OR 

          Employee.middleName LIKE '%$search%'

        )

      GROUP BY

        Employee.id

      $order

    ) as Report ";

  }

  public function countAllStepIncrementPer($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Employee.id

      FROM

        employees as Employee  LEFT JOIN

        plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id  LEFT JOIN 

        plantilla_personnels as PlantillaPersonnel ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN 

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

            PlantillaSalarySchedule.*

          FROM

            plantilla_salary_schedules as PlantillaSalarySchedule

          WHERE

            PlantillaSalarySchedule.visible = true

        ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id

      WHERE

        Employee.visible = true $date $position_id $office_id AND
        
        PlantillaPersonnel.visible = true AND

        Employee.employmentStatusId = 4 AND
        
        PlantillaOffice.visible = true AND

        (

          PlantillaPersonnel.item_number LIKE '%$search%' OR 

          Employee.lastName LIKE '%$search%' OR 

          Employee.firstName LIKE '%$search%' OR 

          Employee.middleName LIKE '%$search%'

        )

      GROUP BY

        Employee.id

    ) as Report ";

  }

  public function getAllJobOrderMonitoring($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        PlantillaPersonnel.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension,

        Employee.employeeNumber,

        Employee.dateHired,

        Employee.date_of_birth,

        (CASE WHEN Employee.gender = 'male' THEN 'M' WHEN Employee.gender = 'female' THEN 'F' ELSE '' END) as gender,

        PlantillaOffice.name as officeName,

        Employee.contact_no,

        Employee.status,

        CONCAT(IFNULL(Employee.permanent_barangay,''),' ',IFNULL(Employee.permanent_city,''),' ',IFNULL(Employee.permanent_province,'')) as address

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN 

        plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id  

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        PlantillaPersonnel.appointment_status = 'CONTRACT OF SERVICE' AND

        PlantillaOffice.visible = true AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR

          Employee.lastName LIKE '%$search%' OR

          Employee.middleName LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllJobOrderMonitoring($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        PlantillaPersonnel.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.firstName,

        Employee.lastName,

        Employee.middleName,

        Employee.extension,

        Employee.employeeNumber,

        Employee.dateHired,

        Employee.date_of_birth,

        (CASE WHEN Employee.gender = 'male' THEN 'M' WHEN Employee.gender = 'female' THEN 'F' ELSE '' END) as gender,

        PlantillaOffice.name as officeName,

        Employee.contact_no,

        Employee.status,

        CONCAT(IFNULL(Employee.permanent_barangay,''),' ',IFNULL(Employee.permanent_city,''),' ',IFNULL(Employee.permanent_province,'')) as address

      FROM

        plantilla_personnels as PlantillaPersonnel LEFT JOIN

        employees as Employee ON PlantillaPersonnel.employee_id = Employee.id LEFT JOIN 

        plantilla_offices as PlantillaOffice ON Employee.officeId = PlantillaOffice.id  

      WHERE

        PlantillaPersonnel.visible = true $date $office_id AND

        PlantillaPersonnel.appointment_status = 'CONTRACT OF SERVICE' AND

        PlantillaOffice.visible = true AND

        Employee.visible = true AND

        (

          Employee.firstName LIKE '%$search%' OR

          Employee.lastName LIKE '%$search%' OR

          Employee.middleName LIKE '%$search%' OR

          PlantillaPersonnel.position_name LIKE '%$search%'

        )

      GROUP BY

        PlantillaPersonnel.id

    ) as Report ";

  }
  


  public function getAllAttendance($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT * FROM (

      SELECT

        DailyTimeRecordRealTime.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        Employee.employeeNumber as empNumber,

        IFNULL(TotalHours.total_hours,0) as total_hours

      FROM

        employees as Employee  LEFT JOIN

        daily_time_record_real_times as DailyTimeRecordRealTime ON DailyTimeRecordRealTime.employee_id = Employee.id LEFT JOIN 

        (

          SELECT 

            DailyTimeRecordRealTime.employee_id,

            SEC_TO_TIME(IFNULL(TIME_TO_SEC(CASE WHEN DailyTimeRecordRealTime.am_out > '12:00' THEN '12:00' ELSE DailyTimeRecordRealTime.am_out END) - TIME_TO_SEC(CASE WHEN DailyTimeRecordRealTime.am_in <= '08:00' THEN '08:00' ELSE DailyTimeRecordRealTime.am_in END),0) + IFNULL(TIME_TO_SEC(CASE WHEN DailyTimeRecordRealTime.pm_out > '17:00' THEN '17:00' ELSE DailyTimeRecordRealTime.pm_out END) - TIME_TO_SEC(CASE WHEN DailyTimeRecordRealTime.pm_in <= '13:00' THEN '13:00' ELSE DailyTimeRecordRealTime.pm_in END),0)) as total_hours

          FROM  

            daily_time_record_real_times as DailyTimeRecordRealTime 

          WHERE 

            DailyTimeRecordRealTime.visible = true $date AND 

            ((DailyTimeRecordRealTime.am_in AND DailyTimeRecordRealTime.am_out) OR 

            (DailyTimeRecordRealTime.pm_in AND DailyTimeRecordRealTime.pm_out))

        ) as TotalHours ON TotalHours.employee_id = Employee.id

      WHERE

        Employee.visible = true $date $position_id $office_id AND

        DailyTimeRecordRealTime.visible = true AND 

        (

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY

        DailyTimeRecordRealTime.id

      ORDER BY

        DailyTimeRecordRealTime.date DESC, DailyTimeRecordRealTime.id DESC

    ) as Report ";

  }

  public function countAllAttendance($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Employee.id

      FROM

        employees as Employee  LEFT JOIN

        daily_time_record_real_times as DailyTimeRecordRealTime ON DailyTimeRecordRealTime.employee_id = Employee.id

      WHERE

        Employee.visible = true $date $position_id $office_id AND

        DailyTimeRecordRealTime.visible = true AND 

        (

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY

        DailyTimeRecordRealTime.id

    ) as Report ";

  }

  public function getAllMonthlyAttendance($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $employee_type_id = @$conditions['employee_type_id'];

    $leave_period = @$conditions['leave_period'];

    return "SELECT * FROM (

      SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

        IFNULL(LeaveCreditBalance.vl,0) as vl_balance,

        IFNULL(LeaveCreditBalance.sl,0) as sl_balance,

        IFNULL(LeaveCredit.lwp,0) as lwp,

        IFNULL(LeaveCredit.lwop,0) as lwop

      FROM

        employees as Employee LEFT JOIN 

        daily_time_record_employees AS DailyTimeRecordEmployee ON DailyTimeRecordEmployee.employee_id = Employee.id LEFT JOIN 

        daily_time_records as DailyTimeRecord ON DailyTimeRecord.id = DailyTimeRecordEmployee.daily_time_record_id LEFT JOIN 

        daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id LEFT JOIN 

        (

          SELECT 

            LeaveCredit.employee_id,

            IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl,

            IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_wp),0) - IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as sl

          FROM 

            leave_credits as LeaveCredit LEFT JOIN 

            leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id 

          WHERE 

            LeaveCredit.visible = true AND 

            LeaveCreditComputation.visible = true

          GROUP BY 

            LeaveCredit.employee_id

        ) LeaveCreditBalance ON LeaveCreditBalance.employee_id = Employee.id LEFT JOIN 

        (

          SELECT 

            LeaveCredit.employee_id,

            IFNULL(SUM(LeaveCreditComputation.vl_wp),0) + IFNULL(SUM(LeaveCreditComputation.sl_wp),0) as lwp,

            IFNULL(SUM(LeaveCreditComputation.vl_wop),0) + IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as lwop

          FROM 

            leave_credits as LeaveCredit LEFT JOIN 

            leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id 

          WHERE 

            LeaveCredit.visible = true $leave_period AND 

            LeaveCreditComputation.visible = true

          GROUP BY 

            LeaveCredit.employee_id

        ) LeaveCredit ON LeaveCredit.employee_id = Employee.id

      WHERE

        Employee.visible = true $date $employee_type_id AND

        DailyTimeRecordEmployee.visible = true AND 

        DailyTimeRecord.visible = true AND 

        DailyTimeRecordEmployee.selected = true AND 

        (

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY 

        Employee.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllMonthlyAttendance($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    $employee_type_id = @$conditions['employee_type_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Employee.id

      FROM

        employees as Employee LEFT JOIN 

        daily_time_record_employees AS DailyTimeRecordEmployee ON DailyTimeRecordEmployee.employee_id = Employee.id LEFT JOIN 

        daily_time_records as DailyTimeRecord ON DailyTimeRecord.id = DailyTimeRecordEmployee.daily_time_record_id LEFT JOIN 

        daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id 

      WHERE

        Employee.visible = true $date $employee_type_id AND

        DailyTimeRecordEmployee.visible = true AND 

        DailyTimeRecord.visible = true AND 

        DailyTimeRecordEmployee.selected = true AND 

        (

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY 

        Employee.id

    ) as Report ";

  }

  public function getTotalLeaveAccrualVl($conditions=array()){

    $search = @$conditions['search'];

    $year = @$conditions['year'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $employee_type_id = @$conditions['employee_type_id'];

    $currentMonth = @$conditions['currentMonth'];

    $current = @$conditions['current'];

    $type = @$conditions['type'];

    $data = $this->query("SELECT

        IFNULL(SUM(IFNULL(LeaveCreditBalance.vl,0) * IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261,2),0)),0) as total

      FROM

        employees as Employee LEFT JOIN 

        (

          SELECT 

            LeaveCredit.employee_id,

            IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - (IFNULL(CurrentMonthUsed.totalUsed,0) + IFNULL(PrevMonthUsed.totalUsed,0)) as vl

          FROM 

            leave_credits as LeaveCredit LEFT JOIN 

            leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id  LEFT JOIN 

            (

              SELECT 

                LeaveCreditComputation.leave_credit_id,

                IFNULL(SUM(LeaveCreditComputation.vl_wp),0) + IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as totalUsed

              FROM  

                leave_credit_computations as LeaveCreditComputation

              WHERE 

                LeaveCreditComputation.visible = true $current

              GROUP BY 

                LeaveCreditComputation.leave_credit_id

            ) as CurrentMonthUsed ON CurrentMonthUsed.leave_credit_id = LeaveCredit.id LEFT JOIN 

            (

              SELECT 

                LeaveCreditComputation.leave_credit_id,

                IFNULL(SUM(LeaveCreditComputation.vl_wp),0) + IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as totalUsed

              FROM  

                leave_credit_computations as LeaveCreditComputation

              WHERE 

                LeaveCreditComputation.visible = true AND 

                LeaveCreditComputation.period < '$currentMonth'

              GROUP BY 

                LeaveCreditComputation.leave_credit_id

            ) as PrevMonthUsed ON PrevMonthUsed.leave_credit_id = LeaveCredit.id

          WHERE 

            LeaveCredit.visible = true AND 

            LeaveCreditComputation.period <= '$currentMonth' AND 

            LeaveCreditComputation.visible = true

          GROUP BY 

            LeaveCredit.employee_id

        ) LeaveCreditBalance ON LeaveCreditBalance.employee_id = Employee.id  LEFT JOIN

        (
          
          SELECT 

            PlantillaPersonnel.employee_id,

            (CASE WHEN Employee.employmentStatusId = 5 OR Employee.employmentStatusId = 12  THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

          FROM 

            plantilla_personnels as PlantillaPersonnel LEFT JOIN

            employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

            (

              SELECT 

                PlantillaSalarySchedule.*

              FROM

                plantilla_salary_schedules as PlantillaSalarySchedule

              WHERE

                PlantillaSalarySchedule.visible = true AND

                YEAR(PlantillaSalarySchedule.schedule) = '$year'

            ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

          WHERE 

            Employee.visible = true AND

            PlantillaPersonnel.visible = true

          ORDER BY

            PlantillaPersonnel.id DESC

        ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id

      WHERE

        Employee.visible = true $employee_type_id $office_id AND

        (

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )
        
    ");

    return $data;

  }

  public function getTotalLeaveAccrualSl($conditions=array()){

    $search = @$conditions['search'];

    $year = @$conditions['year'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $employee_type_id = @$conditions['employee_type_id'];

    $currentMonth = @$conditions['currentMonth'];

    $current = @$conditions['current'];

    $type = @$conditions['type'];

    $data = $this->query("SELECT

        IFNULL(SUM(IFNULL(LeaveCreditBalance.sl,0) * IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261,2),0)),0) as total

      FROM

        employees as Employee LEFT JOIN 

        (

          SELECT 

            LeaveCredit.employee_id,

            IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - (IFNULL(CurrentMonthUsed.totalUsed,0) + IFNULL(PrevMonthUsed.totalUsed,0)) as sl

          FROM 

            leave_credits as LeaveCredit LEFT JOIN 

            leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id  LEFT JOIN 

            (

              SELECT 

                LeaveCreditComputation.leave_credit_id,

                IFNULL(SUM(LeaveCreditComputation.sl_wp),0) + IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as totalUsed

              FROM  

                leave_credit_computations as LeaveCreditComputation

              WHERE 

                LeaveCreditComputation.visible = true $current

              GROUP BY 

                LeaveCreditComputation.leave_credit_id

            ) as CurrentMonthUsed ON CurrentMonthUsed.leave_credit_id = LeaveCredit.id LEFT JOIN 

            (

              SELECT 

                LeaveCreditComputation.leave_credit_id,

                IFNULL(SUM(LeaveCreditComputation.sl_wp),0) + IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as totalUsed

              FROM  

                leave_credit_computations as LeaveCreditComputation

              WHERE 

                LeaveCreditComputation.visible = true AND 

                LeaveCreditComputation.period < '$currentMonth'

              GROUP BY 

                LeaveCreditComputation.leave_credit_id

            ) as PrevMonthUsed ON PrevMonthUsed.leave_credit_id = LeaveCredit.id

          WHERE 

            LeaveCredit.visible = true AND 

            LeaveCreditComputation.period <= '$currentMonth' AND 

            LeaveCreditComputation.visible = true

          GROUP BY 

            LeaveCredit.employee_id

        ) LeaveCreditBalance ON LeaveCreditBalance.employee_id = Employee.id  LEFT JOIN

        (
          
          SELECT 

            PlantillaPersonnel.employee_id,

            (CASE WHEN Employee.employmentStatusId = 5 OR Employee.employmentStatusId = 12  THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

          FROM 

            plantilla_personnels as PlantillaPersonnel LEFT JOIN

            employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

            (

              SELECT 

                PlantillaSalarySchedule.*

              FROM

                plantilla_salary_schedules as PlantillaSalarySchedule

              WHERE

                PlantillaSalarySchedule.visible = true AND

                YEAR(PlantillaSalarySchedule.schedule) = '$year'

            ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

          WHERE 

            Employee.visible = true AND

            PlantillaPersonnel.visible = true

          ORDER BY

            PlantillaPersonnel.id DESC

        ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id

      WHERE

        Employee.visible = true $employee_type_id $office_id AND

        (

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )
        
    ");

    return $data;

  }

  public function getAllMonthlyLeaveCreditsAccrual($conditions = array()) {

    $search = @$conditions['search'];

    $year = @$conditions['year'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $employee_type_id = @$conditions['employee_type_id'];

    $currentMonth = @$conditions['currentMonth'];

    $current = @$conditions['current'];

    $type = @$conditions['type'];

    if($type == 'vl'){

      return "SELECT * FROM (

        SELECT

          Employee.*,

          CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

          IFNULL(LeaveCreditBalance.vl,0) as balance,

          IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261,2),0) as rate_per_day,

          IFNULL(LeaveCreditBalance.vl,0) * IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261,2),0) as total

        FROM

          employees as Employee LEFT JOIN 

          (

            SELECT 

              LeaveCredit.employee_id,

              IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - (IFNULL(CurrentMonthUsed.totalUsed,0) + IFNULL(PrevMonthUsed.totalUsed,0)) as vl

            FROM 

              leave_credits as LeaveCredit LEFT JOIN 

              leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id  LEFT JOIN 

              (

                SELECT 

                  LeaveCreditComputation.leave_credit_id,

                  IFNULL(SUM(LeaveCreditComputation.vl_wp),0) + IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as totalUsed

                FROM  

                  leave_credit_computations as LeaveCreditComputation

                WHERE 

                  LeaveCreditComputation.visible = true $current

                GROUP BY 

                  LeaveCreditComputation.leave_credit_id

              ) as CurrentMonthUsed ON CurrentMonthUsed.leave_credit_id = LeaveCredit.id LEFT JOIN 

              (

                SELECT 

                  LeaveCreditComputation.leave_credit_id,

                  IFNULL(SUM(LeaveCreditComputation.vl_wp),0) + IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as totalUsed

                FROM  

                  leave_credit_computations as LeaveCreditComputation

                WHERE 

                  LeaveCreditComputation.visible = true AND 

                  LeaveCreditComputation.period < '$currentMonth'

                GROUP BY 

                  LeaveCreditComputation.leave_credit_id

              ) as PrevMonthUsed ON PrevMonthUsed.leave_credit_id = LeaveCredit.id

            WHERE 

              LeaveCredit.visible = true AND 

              LeaveCreditComputation.period <= '$currentMonth' AND 

              LeaveCreditComputation.visible = true

            GROUP BY 

              LeaveCredit.employee_id

          ) LeaveCreditBalance ON LeaveCreditBalance.employee_id = Employee.id  LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              (CASE WHEN Employee.employmentStatusId = 5 OR Employee.employmentStatusId = 12  THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id

        WHERE

          Employee.visible = true $employee_type_id $office_id AND

          (

            Employee.employeeNumber   LIKE          '%$search%' OR

            CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

            CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

            CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

            CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

          )

        GROUP BY 

          Employee.id

        ORDER BY

          name ASC

      ) as Report ";

    }else{

      return "SELECT * FROM (

        SELECT

          Employee.*,

          CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name,

          IFNULL(LeaveCreditBalance.sl,0) as balance,

          IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261,2),0) as rate_per_day,

          IFNULL(LeaveCreditBalance.sl,0) * IFNULL(ROUND((IFNULL(PlantillaPersonnel.salary,0) * 12) / 261,2),0) as total

        FROM

          employees as Employee LEFT JOIN 

          (

            SELECT 

              LeaveCredit.employee_id,

              IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - (IFNULL(CurrentMonthUsed.totalUsed,0) + IFNULL(PrevMonthUsed.totalUsed,0)) as sl

            FROM 

              leave_credits as LeaveCredit LEFT JOIN 

              leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id  LEFT JOIN 

              (

                SELECT 

                  LeaveCreditComputation.leave_credit_id,

                  IFNULL(SUM(LeaveCreditComputation.sl_wp),0) + IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as totalUsed

                FROM  

                  leave_credit_computations as LeaveCreditComputation

                WHERE 

                  LeaveCreditComputation.visible = true $current

                GROUP BY 

                  LeaveCreditComputation.leave_credit_id

              ) as CurrentMonthUsed ON CurrentMonthUsed.leave_credit_id = LeaveCredit.id LEFT JOIN 

              (

                SELECT 

                  LeaveCreditComputation.leave_credit_id,

                  IFNULL(SUM(LeaveCreditComputation.sl_wp),0) + IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as totalUsed

                FROM  

                  leave_credit_computations as LeaveCreditComputation

                WHERE 

                  LeaveCreditComputation.visible = true AND 

                  LeaveCreditComputation.period < '$currentMonth'

                GROUP BY 

                  LeaveCreditComputation.leave_credit_id

              ) as PrevMonthUsed ON PrevMonthUsed.leave_credit_id = LeaveCredit.id

            WHERE 

              LeaveCredit.visible = true AND 

              LeaveCreditComputation.period <= '$currentMonth' AND 

              LeaveCreditComputation.visible = true

            GROUP BY 

              LeaveCredit.employee_id

          ) LeaveCreditBalance ON LeaveCreditBalance.employee_id = Employee.id  LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              (CASE WHEN Employee.employmentStatusId = 5 OR Employee.employmentStatusId = 12  THEN (CASE WHEN PlantillaPersonnel.step = 1 THEN PlantillaSalarySchedule.level1 WHEN PlantillaPersonnel.step = 2 THEN PlantillaSalarySchedule.level2 WHEN PlantillaPersonnel.step = 3 THEN PlantillaSalarySchedule.level3 WHEN PlantillaPersonnel.step = 4 THEN PlantillaSalarySchedule.level4 WHEN PlantillaPersonnel.step = 5 THEN PlantillaSalarySchedule.level5 WHEN PlantillaPersonnel.step = 6 THEN PlantillaSalarySchedule.level6 WHEN PlantillaPersonnel.step = 7 THEN PlantillaSalarySchedule.level7 WHEN PlantillaPersonnel.step = 8 THEN PlantillaSalarySchedule.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END)  as salary

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              employees as Employee ON Employee.id = PlantillaPersonnel.employee_id LEFT JOIN

              (

                SELECT 

                  PlantillaSalarySchedule.*

                FROM

                  plantilla_salary_schedules as PlantillaSalarySchedule

                WHERE

                  PlantillaSalarySchedule.visible = true AND

                  YEAR(PlantillaSalarySchedule.schedule) = '$year'

              ) as PlantillaSalarySchedule ON PlantillaSalarySchedule.step = PlantillaPersonnel.salary_grade

            WHERE 

              Employee.visible = true AND

              PlantillaPersonnel.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id

        WHERE

          Employee.visible = true $employee_type_id $office_id AND

          (

            Employee.employeeNumber   LIKE          '%$search%' OR

            CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

            CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

            CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

            CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

          )

        GROUP BY 

          Employee.id

        ORDER BY

          name ASC

      ) as Report ";

    }

  }

  public function countAllMonthlyLeaveCreditsAccrual($conditions = array()) {

    $search = @$conditions['search'];

    $year = @$conditions['year'];

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $employee_type_id = @$conditions['employee_type_id'];

    $currentMonth = @$conditions['currentMonth'];

    $current = @$conditions['current'];

    return "SELECT count(*) as total FROM (

      SELECT

        Employee.id

      FROM

        employees as Employee 

      WHERE

        Employee.visible = true $employee_type_id $office_id AND

        (

          Employee.employeeNumber   LIKE          '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY 

        Employee.id

    ) as Report ";

  }

  public function getAllSalaryTax($conditions = array()) {

    $search = @$conditions['search'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $employee_type_id = @$conditions['employee_type_id'];

    return "SELECT * FROM (

      SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name

      FROM

        employees as Employee 

      WHERE

        Employee.visible = true $employee_type_id $office_id AND

        (

          Employee.employeeNumber   LIKE '%$search%' OR

          Employee.firstName   LIKE '%$search%' OR

          Employee.lastName   LIKE '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY 

        Employee.id

      ORDER BY

        name ASC

    ) as Report ";

  }

  public function countAllSalaryTax($conditions = array()) {

    $search = @$conditions['search'];

    $office_id = @$conditions['office_id'];

    $employee_type_id = @$conditions['employee_type_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Employee.id

      FROM

        employees as Employee 

      WHERE

        Employee.visible = true $employee_type_id $office_id AND

        (

          Employee.employeeNumber   LIKE '%$search%' OR

          Employee.firstName   LIKE '%$search%' OR

          Employee.lastName   LIKE '%$search%' OR

          CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

          CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

          CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

      GROUP BY 

        Employee.id

    ) as Report ";

  }
  
  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    if(@$extra['extra']['type'] == 'employee-masterlist'){

      $sql .= $this->getAllEmployee($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'personnel-lists'){

      $sql .= $this->getAllPersonnel($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'casual-appointments'){

      $sql .= $this->getAllCasual($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'regular-appointments'){

      $sql .= $this->getAllRegular($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'jo-appointments'){

      $sql .= $this->getAllJo($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'all-appointments'){

      $sql .= $this->getAllAppointment($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'cos-appointments'){

      $sql .= $this->getAllCos($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'nosa'){

      $sql .= $this->getAllNosa($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'plantilla-template'){

      $sql .= $this->getAllPlantillaTemplate($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'step-increment-monitoring'){

      $sql .= $this->getAllStepIncrement($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'step-increment-monitoring-per'){

      $sql .= $this->getAllStepIncrementPer($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'job-order-monitoring'){

      $sql .= $this->getAllJobOrderMonitoring($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'attendance-report'){

      $sql .= $this->getAllAttendance($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'monthly-attendance-report'){

      $sql .= $this->getAllMonthlyAttendance($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'monthly-leave-credits-accrual'){

      $sql .= $this->getAllMonthlyLeaveCreditsAccrual($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'salary-tax'){

      $sql .= $this->getAllSalaryTax($extra['extra']['conditions']);

    }

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    if(@$extra['extra']['type'] == 'employee-masterlist'){

      $sql .= $this->countAllEmployee($extra['extra']['conditions']);
      
    }elseif(@$extra['extra']['type'] == 'personnel-lists'){

      $sql .= $this->countAllPersonnel($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'casual-appointments'){

      $sql .= $this->countAllCasual($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'regular-appointments'){

      $sql .= $this->countAllRegular($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'jo-appointments'){

      $sql .= $this->countAllJo($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'all-appointments'){

      $sql .= $this->countAllAppointment($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'cos-appointments'){

      $sql .= $this->countAllCos($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'nosa'){

      $sql .= $this->countAllNosa($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'plantilla-template'){

      $sql .= $this->countAllPlantillaTemplate($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'step-increment-monitoring'){

      $sql .= $this->countAllStepIncrement($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'step-increment-monitoring-per'){

      $sql .= $this->countAllStepIncrementPer($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'job-order-monitoring'){

      $sql .= $this->countAllJobOrderMonitoring($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'attendance-report'){

      $sql .= $this->countAllAttendance($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'monthly-attendance-report'){

      $sql .= $this->countAllMonthlyAttendance($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'monthly-leave-credits-accrual'){

      $sql .= $this->countAllMonthlyLeaveCreditsAccrual($extra['extra']['conditions']);

    }elseif(@$extra['extra']['type'] == 'salary-tax'){

      $sql .= $this->countAllSalaryTax($extra['extra']['conditions']);

    }

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}