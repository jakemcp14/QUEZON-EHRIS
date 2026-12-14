<?php
class Employee extends AppModel
{

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'EmploymentStatus' => array(

      'foreignKey' => 'employmentStatusId'

    ),

    'EmployeePosition' => array(

      'foreignKey' => 'employeePositionId'

    ),

    'Category' => array(

      'foreignKey' => 'catId'

    ),

    'EmployeeType' => array(

      'foreignKey' => 'employeeTypeId'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

    'PlantillaPosition' => array(

      'foreignKey' => 'PlantillaPositionId'

    ),



  );

  public $hasMany = array(

    'User' => array(

      'foreignKey' => 'employeeId',

    ),

    'DailyTimeRecord' => array(

      'foreignKey' => 'employeeId'

    ),

    'Allowance' => array(
        'foreignKey' => 'employee_id'
    ),

    'EmployeePerformance' => array(

      'foreignKey' => 'employee_id'

    ),

    'PayrollRequest' => array(

      'foreignKey' => 'employee_id'

    ),

    'Seminar' => array(

      'foreignKey' => 'employeeId'

    ),

    'Training' => array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeSeminar' => array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeTraining' => array(

      'foreignKey' => 'employeeId'

    ),

    'Leave' => array(

      'foreignKey' => 'employeeId'

    ),

    'MaterialRequest' => array(

      'foreignKey' => 'employeeId'

    ),

    // 'ProjectPersonel' => array(

    //   'foreignKey' => 'employeeId'

    // ),

    'Employee' => array(

      'foreignKey' => 'Appointment.id'

    ),


    'MaterialRequestItem' => array(

      'foreignKey' => 'employeeId'

    ),

    'RequestSlip' => array(

      'foreignKey' => 'requestedBy'

    ),

    'OvertimeRequest' => array(

      'foreignKey' => 'employeeId'

    ),

    'Payroll' => array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeChildren'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeePreviousEmployer'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeSalary'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeBonus'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeService'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeVoluntary'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeLearning'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeOther'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'EmployeeReference'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'CashAdvance'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'Vale'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'Meal'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'Store'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'Loan'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    // 'PersonalPropertyEquipment'  =>  array(

    //   'foreignKey' => 'employee_id'

    // ),   

    'SocialSecurityPayment'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'PhilHealthPayment'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'TaxPayment'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    // 'EmployeeFileImage' => array(

    //   'foreignKey' => 'employee_file_id'

    // ), 

    'EmployeeFileAppointment' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileAssumption' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileEligibility' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileDiploma' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileDisciplinary' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileMarriage' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileDesignation' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileMedical' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileNbi' => array(

      'foreignKey' => 'employee_file_id'

    ),
    'EmployeeFileService' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileAdjustment' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileIncrement' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileOath' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileDescription' => array(

      'foreignKey' => 'employee_file_id'

    ),

    'EmployeeFileOther' => array(

      'foreignKey' => 'employee_file_id'

    ),

  );

  public $hasOne = array(

    'EmployeePds'  =>  array(

      'foreignKey' => 'employeeId'

    ),

    'BankAccount'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'PlantillaPersonnel'  =>  array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $virtualFields = array(

    'full_name' => 'CONCAT(Employee.lastName, " ", Employee.firstName,IFNULL(CONCAT(" ",Employee.middleName),""))',

    'proper_name1' => 'CONCAT(Employee.firstName," ",IFNULL(CONCAT(" ",SUBSTRING(Employee.middleName,1,1),"."),"")," ",Employee.lastName)',

    'proper_name' => 'CONCAT(Employee.firstName," ",IFNULL(CONCAT(" ",Employee.middleName,"."),"")," ",Employee.lastName)',

    'residential_address' => 'CONCAT(IFNULL(Employee.residential_house_no,"")," ",IFNULL(Employee.residential_street,"")," ",IFNULL(Employee.residential_subdivision,"")," ",IFNULL(Employee.residential_barangay,"")," ",IFNULL(Employee.residential_city,"")," ",IFNULL(Employee.residential_province,"")," ",IFNULL(Employee.residential_zip,""))',

    'permanent_address' => 'CONCAT(IFNULL(Employee.permanent_house_no,"")," ",IFNULL(Employee.permanent_street,"")," ",IFNULL(Employee.permanent_subdivision,"")," ",IFNULL(Employee.permanent_barangay,"")," ",IFNULL(Employee.permanent_city,"")," ",IFNULL(Employee.permanent_province,"")," ",IFNULL(Employee.permanent_zip,""))',

    // 'spouseName' => 'CONCAT(IFNULL(EmployeePds.spouselastName,""), " ", IFNULL(EmployeePds.spousefirstName,""),IFNULL(CONCAT(" ",EmployeePds.spousemiddleName),""))',

    // 'fatherName' => 'CONCAT(IFNULL(EmployeePds.fatherlastName,""), " ", IFNULL(EmployeePds.fatherfirstName,""),IFNULL(CONCAT(" ",EmployeePds.fathermiddleName),""))',

    // 'motherName' => 'CONCAT(IFNULL(EmployeePds.motherlastName,""), " ", IFNULL(EmployeePds.motherfirstName,""),IFNULL(CONCAT(" ",EmployeePds.mothermiddleName),""))',

  );

  public function validSave($data)
  {

    $result = array();

    // validate username
    if (validate(@$data['lastName'])) {

      $result = array(

        'ok'  => false,

        'msg' => 'lastName is required.'

      );
    } else {

      $existingConditions = array();

      $existingConditions['lastName LIKE'] = $data['lastName'];

      $existingConditions['firstName LIKE'] = $data['firstName'];

      $existingConditions['visible'] = true;

      if (isset($data['id']))

        $existingConditions['id !='] = $data['id'];

      $existing = $this->existing($existingConditions);

      if ($existing) {

        $result = array(

          'ok'  => false,

          'msg' => 'Employee has already exists.'

        );
      } else {

        if ($this->save($data)) {

          $result = array(

            'ok'  => true,

            'msg' => 'Employee has been saved.'

          );
        }
      }
    }

    return $result;
  }

  public function getEmployee($id = null)
  {

    $data = $this->Employee->find('first', array(

      'contain' => array(

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true

          ),

        ),

        'PlantillaPosition' => array(

          'conditions' => array(

            'PlantillaPosition.visible' => true

          ),

        ),

        'EmployeeChildren' => array(

          'conditions' => array(

            'EmployeeChildren.visible' => true

          )

        ),

        'EmployeeService' => array(

          'conditions' => array(

            'EmployeeService.visible' => true

          )

        ),

        'EmployeeVoluntary' => array(

          'conditions' => array(

            'EmployeeVoluntary.visible' => true

          )

        ),

        'EmployeeLearning' => array(

          'conditions' => array(

            'EmployeeLearning.visible' => true

          )

        ),

        'EmployeeOther' => array(

          'conditions' => array(

            'EmployeeOther.visible' => true

          )

        ),

        'EmployeeReference' => array(

          'conditions' => array(

            'EmployeeReference.visible' => true

          )

        ),

        'EmployeePreviousEmployer' => array(

          'conditions' => array(

            'EmployeePreviousEmployer.visible' => true

          )

        ),

        'EmployeeSalary' => array(

          'conditions' => array(

            'EmployeeSalary.visible' => true

          )

        ),

        'EmployeeBonus' => array(

          'conditions' => array(

            'EmployeeBonus.visible' => true

          )

        ),

        'EmployeePds' => array(

          'conditions' => array(

            'EmployeePds.visible' => true

          )

        ),

        'EmploymentStatus' => array('name'),

      ),

      'conditions' => array(

        'Employee.id' => $id

      ),


    ));

    return $data;
  }

  public function getAllEmployees($conditions = array())
  {

    $date = $conditions['date'] ?? null;

    $search = $conditions['search'] ?? null;

    $position_id = $conditions['position_id'] ?? null;

    $office_id = $conditions['office_id'] ?? null;

    $employmentStatusId = $conditions['employmentStatusId'] ?? null;

    if ($order = $data['order'] ?? null == 'employeeNumberAsc') {

      $order = "ORDER BY Employee.employeeNumber ASC";
    } elseif ($order = $data['order'] ?? null == 'employeeNumberDesc') {

      $order = "ORDER BY Employee.employeeNumber DESC";
    } elseif ($conditions['order'] ?? null == 'employeeNameAsc') {

      $order = "ORDER BY Employee.lastName ASC";
    } elseif ($order = $data['order'] ?? null == 'employeeNameDesc') {

      $order = "ORDER BY Employee.lastName DESC";
    } elseif ($order = $data['order'] ?? null == 'dateAsc') {

      $order = "ORDER BY Employee.dateHired ASC";
    } elseif ($order = $data['order'] ?? null == 'dateDesc') {

      $order = "ORDER BY Employee.dateHired DESC";
    } elseif ($order = $data['order'] ?? null == 'statusAsc') {

      $order = "ORDER BY EmploymentStatus.name ASC";
    } elseif ($order = $data['order'] ?? null == 'statusDesc') {

      $order = "ORDER BY EmploymentStatus.name DESC";
    } elseif ($order = $data['order'] ?? null == 'officeAsc') {

      $order = "ORDER BY PlantillaOffice.name ASC";
    } elseif ($order = $data['order'] ?? null == 'officeDesc') {

      $order = "ORDER BY PlantillaOffice.name DESC";
    } elseif ($order = $data['order'] ?? null == 'positionAsc') {

      $order = "ORDER BY PlantillaPosition.name ASC";
    } elseif ($order = $data['order'] ?? null == 'positionDesc') {

      $order = "ORDER BY PlantillaPosition.name DESC";
    } else {

      $order = "ORDER BY Employee.lastName ASC";
    }

    return "SELECT

        Employee.id,

        Employee.employeeNumber,

        Employee.lastName,

        Employee.firstName,

        Employee.extension,

        Employee.middleName,

        Employee.gender,
        
        Employee.status,

        Employee.date_of_birth,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

        Employee.dateHired,

        Employee.designation,

        EmploymentStatus.name,

        PlantillaPosition.name,

        PlantillaOffice.name,

        PlantillaPosition.salary_grade_id,

        PlantillaPosition.step

      FROM

        employees as Employee LEFT JOIN

        ( 

          SELECT

            EmploymentStatus.*

          FROM

            employment_statuses as EmploymentStatus

          WHERE

            EmploymentStatus.visible = true
 
        ) as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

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

        Employee.visible = true $date $position_id $office_id $employmentStatusId AND

        (

          Employee.employeeNumber   LIKE          '%$search%' OR

           CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

           CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

           CONCAT(IFNULL(Employee.lastName,''),', ',IFNULL(Employee.firstName,'')) LIKE '%$search%' OR 

           CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

           CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

        )

        $order

      -- ORDER BY 

      --   Employee.employeeNumber ASC
        
    ";
  }

  public function countAllEmployees($conditions = array())
  {

    // $date = @$conditions['date'];

    // $search = @$conditions['search'];

    // $position_id = @$conditions['position_id'];

    // $office_id = @$conditions['office_id'];

    // $employmentStatusId = @$conditions['employmentStatusId'];

    $date = isset($conditions['date']) ? $conditions['date'] : null;
    $search = isset($conditions['search']) ? $conditions['search'] : null;
    $position_id = isset($conditions['position_id']) ? $conditions['position_id'] : null;
    $office_id = isset($conditions['office_id']) ? $conditions['office_id'] : null;
    $employmentStatusId = isset($conditions['employmentStatusId']) ? $conditions['employmentStatusId'] : null;


    return "SELECT

      count(*) as total

     FROM

      employees as Employee LEFT JOIN

      ( 

        SELECT

          EmploymentStatus.*

        FROM

          employment_statuses as EmploymentStatus

        WHERE

          EmploymentStatus.visible = true

      ) as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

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

      Employee.visible = true $date $position_id $office_id $employmentStatusId AND

      (

        Employee.employeeNumber   LIKE          '%$search%' OR

         CONCAT(Employee.employeeNumber, ' - ', Employee.lastName, ' ', Employee.firstName, '',IFNULL(CONCAT(', ',Employee.middleName),'')) LIKE '%$search%' OR

         CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

         CONCAT(IFNULL(Employee.lastName,''),', ',IFNULL(Employee.firstName,'')) LIKE '%$search%' OR 

         CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

         CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%'

      )

    ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
  {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmployees($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;
  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array())
  {

    $sql = '';

    $sql .= $this->countAllEmployees($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];
  }

  public function getAgeDistribution()
  {
    $rows = $this->query("
      SELECT
        CASE
          WHEN Employee.date_of_birth IS NULL OR Employee.date_of_birth > CURDATE() THEN 'Not Recorded'
          WHEN TIMESTAMPDIFF(YEAR, Employee.date_of_birth, CURDATE()) < 20 THEN 'Under 20'
          WHEN TIMESTAMPDIFF(YEAR, Employee.date_of_birth, CURDATE()) BETWEEN 20 AND 29 THEN '20-29'
          WHEN TIMESTAMPDIFF(YEAR, Employee.date_of_birth, CURDATE()) BETWEEN 30 AND 39 THEN '30-39'
          WHEN TIMESTAMPDIFF(YEAR, Employee.date_of_birth, CURDATE()) BETWEEN 40 AND 49 THEN '40-49'
          WHEN TIMESTAMPDIFF(YEAR, Employee.date_of_birth, CURDATE()) BETWEEN 50 AND 59 THEN '50-59'
          ELSE '60+'
        END AS age_bracket,
        COUNT(Employee.id) AS total
      FROM employees AS Employee
      WHERE Employee.visible = true
      GROUP BY age_bracket
    ");

    $labels = array('Under 20', '20-29', '30-39', '40-49', '50-59', '60+', 'Not Recorded');
    $counts = array();
    foreach ($labels as $label) {
      $counts[$label] = 0;
    }

    foreach ($rows as $row) {
      $bracket = isset($row[0]['age_bracket'])
        ? $row[0]['age_bracket']
        : (isset($row['Employee']['age_bracket']) ? $row['Employee']['age_bracket'] : null);
      $count = isset($row[0]['total'])
        ? (int) $row[0]['total']
        : (isset($row['Employee']['total']) ? (int) $row['Employee']['total'] : 0);

      if (isset($counts[$bracket])) {
        $counts[$bracket] = $count;
      }
    }

    $total = array_sum($counts);
    $distribution = array();
    foreach ($counts as $label => $count) {
      $distribution[] = array(
        'age_bracket' => $label,
        'employee_count' => $count,
        'percent' => $total > 0
          ? number_format(($count / $total) * 100, 2, '.', '')
          : '0.00'
      );
    }

    return array(
      'datas' => $distribution,
      'total' => $total,
      'maxCount' => max($counts)
    );
  }

}
