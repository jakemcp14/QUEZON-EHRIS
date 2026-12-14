<?php

class ReportsController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'Report',

    'Employee',

    'EmployeeDemographic',

    'GovernmentService',

    'PersonalDeduction',

    'Loan',

    'DailyTimeRecord',

    'LeaveApplication',

    'SalaryTaxSub'

  );

  public function api_headcounts()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Employee.dateHired = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND Employee.dateHired >= '$startDate' AND Employee.dateHired <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['job_status'] = '';

    if (isset($this->request->query['job_status'])) {

      $job_status = $this->request->query['job_status'];

      $conditions['job_status'] = "AND Employee.status = '$job_status'";

      $printCondition .= "&job_status=" . $job_status;
    }

    $conditions['statusName'] = '';

    if (isset($this->request->query['statusName'])) {

      $statusName = $this->request->query['statusName'];

      $conditions['statusName'] = "AND Employee.employmentStatusId = '$statusName'";

      $printCondition .= "&statusName=" . $statusName;
    }

    $conditions['departmentName'] = '';

    if (isset($this->request->query['departmentName'])) {

      $departmentName = $this->request->query['departmentName'];

      $conditions['departmentName'] = "AND Employee.departmentId = '$departmentName'";

      $printCondition .= "&departmentName=" . $departmentName;
    }

    $conditions['gender'] = '';

    if (isset($this->request->query['gender'])) {

      $gender = $this->request->query['gender'];

      $conditions['gender'] = "AND Employee.gender = '$gender'";

      $printCondition .= "&gender=" . $gender;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'headcount'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'             => $data['Report']['id'],

          'employeeNumber' => $data['Report']['employeeNumber'],

          'name'           => $data['Report']['name'],

          'status'         => $data['Report']['status'],

          'statusName'     => $data['Report']['statusName'],

          'designation'    => $data['Report']['designation'],

          'departmentName' => $data['Report']['departmentName'],

          'gender'         => $data['Report']['gender'],

          'rate'           => $data['Report']['salary']

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_employee_masterlists()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Employee.dateHired = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND Employee.dateHired >= '$startDate' AND Employee.dateHired <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $printCondition .= '&position_id=' . $position_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $printCondition .= '&office_id=' . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'employee-masterlist'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'             => $data['Report']['id'],

          'lastName'       => $data['Report']['lastName'],

          'firstName'      => $data['Report']['firstName'],

          'extension'      => $data['Report']['extension'],

          'middleName'     => $data['Report']['middleName'],

          'statusName'     => $data['Report']['statusName'],

          'position_name'  => $data['Report']['position_name'],

          'statusName'     => $data['Report']['statusName'],

          'sg'             => $data['Report']['sg'],

          'civilStatus'    => $data['Report']['civilStatus'],

          'dateHired'      => fdate($data['Report']['dateHired'], 'm/d/Y')

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_employee_demographics()
  {

    $conditions = array('Employee.visible' => true);

    $printCondition = '';

    $employeeType = 'All';

    if (isset($this->request->query['status_id']) && $this->request->query['status_id'] !== '') {

      $statusId = (int) $this->request->query['status_id'];

      $conditions['Employee.employmentStatusId'] = $statusId;

      $printCondition .= "&status_id=" . $statusId;
    }

    if (isset($this->request->query['employee_type']) && is_scalar($this->request->query['employee_type'])) {

      $employeeType = trim((string) $this->request->query['employee_type']);

      if ($employeeType !== '') {
        $conditions['Employee.type'] = $employeeType;
        $printCondition .= "&employee_type=" . rawurlencode($employeeType);
      } else {
        $employeeType = 'All';
      }
    }

    $male = $this->Employee->find('count', array(

      'conditions' => $conditions + array('Employee.gender' => 'male')

    ));

    $female = $this->Employee->find('count', array(

      'conditions' => $conditions + array('Employee.gender' => 'female')

    ));

    $total = $this->Employee->find('count', array(

      'conditions' => $conditions

    ));

    $other = max(0, (int) $total - (int) $male - (int) $female);

    $allEmployeeConditions = array('Employee.visible' => true);
    $allMale = (int) $this->Employee->find('count', array(
      'conditions' => $allEmployeeConditions + array('Employee.gender' => 'male')
    ));
    $allFemale = (int) $this->Employee->find('count', array(
      'conditions' => $allEmployeeConditions + array('Employee.gender' => 'female')
    ));
    $allTotal = (int) $this->Employee->find('count', array(
      'conditions' => $allEmployeeConditions
    ));

    $typeRows = $this->Employee->find('all', array(
      'fields' => array('Employee.type'),
      'conditions' => array(
        'Employee.visible' => true,
        'Employee.type !=' => ''
      ),
      'group' => array('Employee.type'),
      'order' => array('Employee.type' => 'ASC'),
      'recursive' => -1
    ));
    $employeeTypes = array();
    foreach ($typeRows as $typeRow) {
      $employeeTypes[] = $typeRow['Employee']['type'];
    }

    $storedSummary = $this->EmployeeDemographic->find('first', array(
      'fields' => array('EmployeeDemographic.id', 'EmployeeDemographic.created'),
      'order' => array('EmployeeDemographic.id' => 'ASC'),
      'recursive' => -1
    ));
    $now = date('Y-m-d H:i:s');
    $summaryRecord = array(
      'male' => $allMale,
      'female' => $allFemale,
      'total' => $allTotal,
      'visible' => true,
      'modified' => $now
    );

    if (!empty($storedSummary)) {
      $summaryRecord['id'] = (int) $storedSummary['EmployeeDemographic']['id'];
      $summaryRecord['created'] = $storedSummary['EmployeeDemographic']['created'];
      $this->EmployeeDemographic->id = $summaryRecord['id'];
    } else {
      $this->EmployeeDemographic->create();
      $summaryRecord['created'] = $now;
    }

    if (!$this->EmployeeDemographic->save($summaryRecord, false)) {
      CakeLog::error('Failed to save employee demographics summary: ' . json_encode($this->EmployeeDemographic->validationErrors));
      $this->response->statusCode(500);
      $this->set(array(
        'response' => array(
          'ok' => false,
          'message' => 'Employee demographics summary could not be saved.'
        ),
        '_serialize' => 'response'
      ));
      return;
    }

    $datas = array(

      'male'          => (int) $male,

      'female'        => (int) $female,

      'other'         => $other,

      'total'         => (int) $total,

      'employee_type' => $employeeType,

      'employeeTypes' => $employeeTypes

    );

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_personnel_lists()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(PlantillaPersonnel.birth_date) = '$date'";
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(PlantillaPersonnel.birth_date) >= '$startDate' AND DATE(PlantillaPersonnel.birth_date) <= '$endDate'";
    }

    $conditions['office'] = '';

    if (isset($this->request->query['office'])) {

      $office = $this->request->query['office'];

      $conditions['office'] = "AND PlantillaPersonnel.office_id = '$office'";
    }

    $conditions['division'] = '';

    if (isset($this->request->query['division'])) {

      $division = $this->request->query['division'];

      $conditions['division'] = "AND PlantillaPersonnel.division_id = '$division'";
    }

    $conditions['section'] = '';

    if (isset($this->request->query['section'])) {

      $section = $this->request->query['section'];

      $conditions['section'] = "AND PlantillaPersonnel.section_id = '$section'";
    }

    $conditions['position'] = '';

    if (isset($this->request->query['position'])) {

      $position = $this->request->query['position'];

      $conditions['position'] = "AND PlantillaPersonnel.position_name = '$position'";
    }

    $conditions['grade'] = '';

    if (isset($this->request->query['grade'])) {

      $grade = $this->request->query['grade'];

      $conditions['grade'] = "AND PlantillaPersonnel.grade = '$grade'";
    }

    $conditions['gender'] = '';

    if (isset($this->request->query['gender'])) {

      $gender = $this->request->query['gender'];

      $conditions['gender'] = "AND PlantillaPersonnel.gender = '$gender'";
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'personnel-lists'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        if (strpos($data['Report']['employee_name'], 'null') !== false) {

          $data['Report']['employee_name'] = str_replace('null', '', $data['Report']['employee_name']);
        }

        $datas[] = array(

          'id'                => $data['Report']['id'],

          'employee_number'   => $data['Report']['employee_number'],

          'employee_name'     => $data['Report']['employee_name'],

          'employee_status'   => $data['Report']['employee_status'],

          'gender'            => $data['Report']['gender'],

          'birth_date'        => date('m/d/Y', strtotime($data['Report']['birth_date'])),

          'office_name'       => $data['Report']['office_name'],

          'division_name'     => $data['Report']['division_name'],

          'section_name'      => $data['Report']['section_name'],

          'position_name'     => $data['Report']['position_name'],

          'salary_grade'      => $data['Report']['salary_grade']

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_casual_appointments()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) >= '$startDate' AND DATE(PlantillaPersonnel.date_appointment) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND PlantillaPersonnel.office_id = '$office_id'";

      $printCondition .= "&office_id=" . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'casual-appointments'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'                    =>  $data['Report']['id'],

          'ref_no'                =>  $data['Report']['ref_no'],

          'first_name'            =>  $data['Report']['firstName'],

          'middle_name'           =>  $data['Report']['middleName'],

          'last_name'             =>  $data['Report']['lastName'],

          'name_extension'        =>  $data['Report']['extension'],

          'position_name'         =>  $data['Report']['position_name'],

          'office_name'           =>  $data['Report']['office_name'],

          'salary_grade'          =>  $data['Report']['salary_grade'],

          'daily_wage'            =>  $data['Report']['daily_wage'],

          'from'                  =>  date('m/d/Y', strtotime($data['Report']['date_from'])),

          'to'                    =>  date('m/d/Y', strtotime($data['Report']['date_to'])),

          'appointment_nature'    =>  $data['Report']['appointment_nature']

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_regular_appointments()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) >= '$startDate' AND DATE(PlantillaPersonnel.date_appointment) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND PlantillaPersonnel.office_id = '$office_id'";

      $printCondition .= "&office_id=" . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'regular-appointments'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'                    => $data['Report']['id'],

          'ref_no'                => $data['Report']['ref_no'],

          'item_number'           => $data['Report']['item_number'],

          'employee_name'         => $data['Report']['employee_name'],

          'firstName'             => $data['Report']['firstName'],

          'lastName'              => $data['Report']['lastName'],

          'middleName'            => $data['Report']['middleName'],

          'extension'             => $data['Report']['extension'],

          'position_salaryGrade'  => $data['Report']['position_name'] . ' - ' . $data['Report']['salary_grade'],

          'office_name'           => $data['Report']['office_name'],

          'authorized'            => $data['Report']['authorized'],

          'actual'                => $data['Report']['actual'],

          'type'                  => $data['Report']['type'],

          'code'                  => $data['Report']['code'],

          'step'                  => $data['Report']['step'],

          'level'                 => $data['Report']['level'],

          'attribution'           => $data['Report']['attribution'],

          'gender'                => $data['Report']['gender'],

          'tin'                   => $data['Report']['tin'],

          'status'                => $data['Report']['status'],

          'eligibility'           => $data['Report']['eligibility'],

          'position_name'         => $data['Report']['position_name'],

          'item_number'           => $data['Report']['item_number'],

          'salary'                => $data['Report']['salary'],

          'employee_status'       => $data['Report']['employee_statuses'],

          'date_appointment'      => fdate($data['Report']['date_appointment'], 'm/d/Y'),

          'date_promotion'        => fdate($data['Report']['date_promotion'], 'm/d/Y'),

          'birth_date'            => fdate($data['Report']['date_of_birth'], 'm/d/Y'),

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_jo_appointments()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) >= '$startDate' AND DATE(PlantillaPersonnel.date_appointment) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND PlantillaPersonnel.office_id = '$office_id'";

      $printCondition .= "&office_id=" . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'jo-appointments'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'                =>  $data['Report']['id'],

          'ref_no'            =>  $data['Report']['ref_no'],

          'employee_name'     =>  $data['Report']['employee_name'],

          'position_name'     =>  $data['Report']['position_name'],

          'funding_charges'   =>  $data['Report']['funding_charges'],

          'daily_wage'        =>  $data['Report']['daily_wage'],

          'from'              =>  date('m/d/Y', strtotime($data['Report']['date_from'])),

          'to'                =>  date('m/d/Y', strtotime($data['Report']['date_to'])),

          'office_name'       =>  $data['Report']['office_name']

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_cos_appointments()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) >= '$startDate' AND DATE(PlantillaPersonnel.date_appointment) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND PlantillaPersonnel.office_id = '$office_id'";

      $printCondition .= "&office_id=" . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'cos-appointments'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'                =>  $data['Report']['id'],

          'ref_no'            =>  $data['Report']['ref_no'],

          'employee_name'     =>  $data['Report']['employee_name'],

          'position_name'     =>  $data['Report']['position_name'],

          'funding_charges'   =>  $data['Report']['funding_charges'],

          'daily_wage'        =>  $data['Report']['daily_wage'],

          'from'              =>  date('m/d/Y', strtotime($data['Report']['date_from'])),

          'to'                =>  date('m/d/Y', strtotime($data['Report']['date_to'])),

          'office_name'       =>  $data['Report']['office_name']

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_all_appointments()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) >= '$startDate' AND DATE(PlantillaPersonnel.date_appointment) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate + "&endDate=" . $endDate;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND PlantillaPersonnel.office_id = '$office_id'";

      $printCondition .= "&office_id=" . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'all-appointments'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'                    => $data['Report']['id'],

          'ref_no'                => $data['Report']['ref_no'],

          'item_number'           => $data['Report']['item_number'],

          'employee_name'         => $data['Report']['employee_name'],

          'firstName'             => $data['Report']['firstName'],

          'lastName'              => $data['Report']['lastName'],

          'middleName'            => $data['Report']['middleName'],

          'extension'             => $data['Report']['extension'],

          'position_salaryGrade'  => $data['Report']['position_name'] . ' - ' . $data['Report']['salary_grade'],

          'office_name'           => $data['Report']['office_name'],

          'authorized'            => $data['Report']['authorized'],

          'actual'                => $data['Report']['actual'],

          'type'                  => $data['Report']['type'],

          'code'                  => $data['Report']['code'],

          'step'                  => $data['Report']['step'],

          'level'                 => $data['Report']['level'],

          'attribution'           => $data['Report']['attribution'],

          'gender'                => $data['Report']['gender'],

          'tin'                   => $data['Report']['tin'],

          'status'                => $data['Report']['status'],

          'eligibility'           => $data['Report']['eligibility'],

          'position_name'         => $data['Report']['position_name'],

          'item_number'           => $data['Report']['item_number'],

          'salary'                => $data['Report']['salary'],

          'employee_status'       => $data['Report']['employee_statuses'],

          'appointment_status'    => $data['Report']['appointment_status'],

          'appointment_nature'    => $data['Report']['appointment_nature'],

          'date_appointment'      => fdate($data['Report']['date_appointment'], 'm/d/Y'),

          'date_promotion'        => fdate($data['Report']['date_promotion'], 'm/d/Y'),

          'birth_date'            => fdate($data['Report']['date_of_birth'], 'm/d/Y'),

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_nosa()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Nosa.date = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND Nosa.date >= '$startDate' AND Nosa.date <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    if (isset($this->request->query['year'])) {

      $startDate = $this->request->query['year'] . '-01-01';

      $endDate = $this->request->query['year'] . '-12-31';

      $conditions['date'] = "AND Nosa.date >= '$startDate' AND Nosa.date <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND PlantillaPosition.id = $position_id";

      $printCondition .= '&position_id=' . $position_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND PlantillaOffice.id = $office_id";

      $printCondition .= '&office_id=' . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'nosa'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'     => $data['Report']['id'],

          'full_name' => $data['Report']['employee_name'],

          'item_number' => $data['Report']['item_number'],

          'position' => $data['Report']['position'],

          'old_salary' => $data['Report']['monthly_salary'],

          'new_salary' => $data['Report']['new_monthly_salary'],

          'sg_step' => $data['Report']['new_salary_grade'] . '/' . $data['Report']['new_step'],

          'increase' => $data['Report']['new_monthly_salary'] - $data['Report']['monthly_salary'],

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_plantilla_template()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PlantillaPersonnel.date = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) >= '$startDate' AND DATE(PlantillaPersonnel.date_appointment) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND PlantillaPersonnel.position_id = $position_id";

      $printCondition .= '&position_id=' . $position_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND PlantillaPersonnel.office_id = $office_id";

      $printCondition .= '&office_id=' . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'plantilla-template'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    $sg = '';

    $step = '';

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $data['Report']['middleName'] = !is_null($data['Report']['middleName']) ? $data['Report']['middleName'] : 'N/A';

        $data['Report']['gender'] = !is_null($data['Report']['gender']) ? $data['Report']['gender'] : 'N/A';

        $data['Report']['date_of_birth'] = !is_null($data['Report']['date_of_birth']) ? $data['Report']['date_of_birth'] : 'N/A';

        $data['Report']['tin'] = !is_null($data['Report']['tin']) ? $data['Report']['tin'] : 'N/A';

        $data['Report']['sss'] = !is_null($data['Report']['sss']) ? $data['Report']['sss'] : 'N/A';

        $data['Report']['code'] = !is_null($data['Report']['code']) ? $data['Report']['code'] : 'N/A';

        $data['Report']['level'] = !is_null($data['Report']['level']) ? $data['Report']['level'] : 'N/A';

        $data['Report']['eligibility'] = !is_null($data['Report']['eligibility']) ? $data['Report']['eligibility'] : 'N/A';

        $datas[] = array(

          'id'     => $data['Report']['id'],

          'lastName' => $data['Report']['lastName'],

          'firstName' => $data['Report']['firstName'],

          'middleName' => $data['Report']['middleName'],

          'office_name' => $data['Report']['office_name'],

          'item_number' => $data['Report']['item_number'],

          'position_name' => $data['Report']['position_name'],

          'gender' => $data['Report']['gender'],

          'status' => $data['Report']['status'],

          'date_of_birth' => date('m/d/Y', strtotime($data['Report']['date_of_birth'])),

          'tin' => $data['Report']['tin'],

          'sss' => $data['Report']['sss'],

          'code' => $data['Report']['code'],

          'level' => $data['Report']['level'],

          'date_appointment' => date('m/d/Y', strtotime($data['Report']['date_appointment'])),

          'date_promotion' => date('m/d/Y', strtotime($data['Report']['date_promotion'])),

          'eligibility' => $data['Report']['eligibility'],

          'sg' => $data['Report']['salary_grade'],

          'step' => $data['Report']['step'],

          'authorized' => $data['Report']['authorized'],

          'actual' => $data['Report']['actual'],

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_step_increment_monitoring()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Employee.dateHired = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(Employee.dateHired) >= '$startDate' AND DATE(Employee.dateHired) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $printCondition .= '&office_id=' . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'step-increment-monitoring'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'             => $data['Report']['id'],

          'name'           => $data['Report']['name'],

          'office_name'    => $data['Report']['office_name'],

          'position_name'  => $data['Report']['position_name'],

          'item_number'    => $data['Report']['item_number'],

          'salary_grade'   => $data['Report']['salary_grade'],

          'step'           => $data['Report']['step'],

          'salary'         => $data['Report']['salary'],

          'dateHired'      => fdate($data['Report']['dateHired'], 'm/d/Y'),

          'date_promotion' => fdate($data['Report']['date_promotion'], 'm/d/Y'),

          'lwop1'          => $data['Report']['lwop1'] > 0 ? fnumber($data['Report']['lwop1'], 3) : '',

          'step2'          => fdate($data['Report']['step2'], 'm/d/Y'),

          'lwop2'          => $data['Report']['lwop2'] > 0 ? fnumber($data['Report']['lwop2'], 3) : '',

          'step3'          => fdate($data['Report']['step3'], 'm/d/Y'),

          'lwop3'          => $data['Report']['lwop3'] > 0 ? fnumber($data['Report']['lwop3'], 3) : '',

          'step4'          => fdate($data['Report']['step4'], 'm/d/Y'),

          'lwop4'          => $data['Report']['lwop4'] > 0 ? fnumber($data['Report']['lwop4'], 3) : '',

          'step5'          => fdate($data['Report']['step5'], 'm/d/Y'),

          'lwop5'          => $data['Report']['lwop5'] > 0 ? fnumber($data['Report']['lwop5'], 3) : '',

          'step6'          => fdate($data['Report']['step6'], 'm/d/Y'),

          'lwop6'          => $data['Report']['lwop6'] > 0 ? fnumber($data['Report']['lwop6'], 3) : '',

          'step7'          => fdate($data['Report']['step7'], 'm/d/Y'),

          'lwop7'          => $data['Report']['lwop7'] > 0 ? fnumber($data['Report']['lwop7'], 3) : '',

          'step8'          => fdate($data['Report']['step8'], 'm/d/Y'),

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_step_increment_monitoring_per()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Employee.dateHired = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(Employee.dateHired) >= '$startDate' AND DATE(Employee.dateHired) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $printCondition .= '&office_id=' . $office_id;
    }

    $conditions['order'] = '';

    if (isset($this->request->query['order'])) {

      $order = $this->request->query['order'];

      $conditions['order'] = $order;

      $printCondition .= '&order=' . $order;
    } else {

      $conditions['order'] = "ORDER BY name ASC";
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'step-increment-monitoring-per'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'             => $data['Report']['id'],

          'name'           => $data['Report']['name'],

          'office_name'    => $data['Report']['office_name'],

          'position_name'  => $data['Report']['position_name'],

          'item_number'    => $data['Report']['item_number'],

          'salary_grade'   => $data['Report']['salary_grade'],

          'step'           => $data['Report']['step'],

          'salary'         => $data['Report']['salary'],

          'dateHired'      => fdate($data['Report']['dateHired'], 'm/d/Y'),

          'date_promotion' => fdate($data['Report']['date_promotion'], 'm/d/Y'),

          'due_date'       => fdate($data['Report']['due_date'], 'm/d/Y'),

          'years'          => $data['Report']['years'],

          'last_step_increment' => fdate($data['Report']['last_step_increment'], 'm/d/Y'),

          'due_step'       => $data['Report']['due_step'],

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_job_order_monitoring()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DATE(PlantillaPersonnel.date_appointment) >= '$startDate' AND DATE(PlantillaPersonnel.date_appointment) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND PlantillaPersonnel.office_id = '$office_id'";

      $printCondition .= "&office_id=" . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'job-order-monitoring'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'                =>  $data['Report']['id'],

          'ref_no'            =>  $data['Report']['ref_no'],

          'employee_name'     =>  $data['Report']['employee_name'],

          'position'          =>  $data['Report']['position_name'],

          'division'          =>  $data['Report']['officeName'],

          'employeeNumber'    =>  $data['Report']['employeeNumber'],

          'dateHired'         =>  fdate($data['Report']['dateHired'], 'm/d/Y'),

          'date_of_birth'     =>  fdate($data['Report']['date_of_birth'], 'm/d/Y'),

          'daily_wage'        =>  $data['Report']['daily_wage'],

          'gender'            =>  $data['Report']['gender'],

          'status'            =>  $data['Report']['status'],

          'contact_no'        =>  $data['Report']['contact_no'],

          'address'           =>  $data['Report']['address'],

          'period'            =>  fdate($data['Report']['date_from'], 'F d') . ' - ' . fdate($data['Report']['date_to'], 'F d, Y'),

          'office_name'       =>  $data['Report']['office_name']

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_pay_register()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $search = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $date = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $date = "AND DATE(Employee.dateHired) = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $date = "AND DATE(Employee.dateHired) >= '$startDate' AND DATE(Employee.dateHired) <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $office = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $office = "AND Employee.officeId = '$office_id'";

      $printCondition .= "&office_id=" . $office_id;
    }

    $tmpData = $this->Employee->query("

      SELECT * FROM(

        SELECT 

          Employee.*,

          CONCAT(Employee.lastName, ', ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

          (CASE WHEN Employee.employmentStatusId = 5 THEN (CASE WHEN PlantillaPersonnel.emp_step = 1 THEN PlantillaPersonnel.level1 WHEN PlantillaPersonnel.emp_step = 2 THEN PlantillaPersonnel.level2 WHEN PlantillaPersonnel.emp_step = 3 THEN PlantillaPersonnel.level3 WHEN PlantillaPersonnel.emp_step = 4 THEN PlantillaPersonnel.level4 WHEN PlantillaPersonnel.emp_step = 5 THEN PlantillaPersonnel.level5 WHEN PlantillaPersonnel.emp_step = 6 THEN PlantillaPersonnel.level6 WHEN PlantillaPersonnel.emp_step = 7 THEN PlantillaPersonnel.level7 WHEN PlantillaPersonnel.emp_step = 8 THEN PlantillaPersonnel.level8 ELSE 0 END) ELSE PlantillaPersonnel.daily_wage END) as salary

        FROM

          employees as Employee LEFT JOIN

          (
            
            SELECT 

              PlantillaPersonnel.employee_id,

              PlantillaPersonnel.daily_wage,

              PlantillaPersonnel.step as emp_step,

              PlantillaSalarySchedule.*

            FROM 

              plantilla_personnels as PlantillaPersonnel LEFT JOIN

              plantilla_salary_schedules as PlantillaSalarySchedule ON PlantillaSalarySchedule.id = PlantillaPersonnel.salary_grade_id

            WHERE 

              PlantillaPersonnel.visible = true AND

              PlantillaSalarySchedule.visible = true

            ORDER BY

              PlantillaPersonnel.id DESC

          ) as PlantillaPersonnel on PlantillaPersonnel.employee_id = Employee.id

        WHERE

          Employee.visible = true $date $office AND

          Employee.employmentStatusId = 5 AND 

          (

            Employee.lastName LIKE '%$search%' OR 

            Employee.firstName LIKE '%$search%' OR 

            Employee.middleName LIKE '%$search%'

          )

        ORDER BY

          full_name ASC

      ) as Report

    ");

    $datas = array();

    $total['salary'] = 0;

    $total['tax'] = 0;

    $total['gsis'] = 0;

    $total['pagibig'] = 0;

    $total['philhealth'] = 0;

    $total['gsis_uoli'] = 0;

    $total['gsis_conso_loan'] = 0;

    $total['gsis_policy'] = 0;

    $total['gsis_mpl'] = 0;

    $total['gsis_eal'] = 0;

    $total['gsis_el'] = 0;

    $total['gsis_uoli_loan'] = 0;

    $total['gsis_housing_loan'] = 0;

    $total['gsis_computer_loan'] = 0;

    $total['ee_share'] = 0;

    $total['first'] = 0;

    $total['second'] = 0;

    $total['third'] = 0;

    $total['forth'] = 0;

    $total['otherTotal'] = 0;

    $total['lbp_salary_loan'] = 0;

    $total['hdmf_calamity_loan'] = 0;

    $total['hdmf_housing_loan'] = 0;

    $total['hdmf_mpl_loan'] = 0;

    $total['refund'] = 0;

    $total['tnlea_mdues'] = 0;

    $total['tnlea_stl'] = 0;

    $total['tnlea_other'] = 0;

    $total['tnlea_total'] = 0;

    $total['tnleco_mpl'] = 0;

    $total['tnleco_el'] = 0;

    $total['tnleco_al'] = 0;

    $total['tnleco_total_loan'] = 0;

    $total['tnleco_cai'] = 0;

    $total['tnleco_savings'] = 0;

    $total['tnleco_eload'] = 0;

    $total['tnleco_canteen'] = 0;

    $total['tnleco_gc'] = 0;

    $total['tnleco_others'] = 0;

    $total['tnleco_total_deductions'] = 0;

    $total['net'] = 0;

    $total['computed_net'] = 0;

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $report = $data['Report'];

        $rate_per_month = $report['salary'];

        $gsis = 0;

        $gsis_conso_loan = 0;

        $gsis_mpl = 0;

        $gsis_eal = 0;

        $gsis_el = 0;

        $gsis_policy = 0;

        $gsis_uoli = 0;

        $gsis_uoli_loan = 0;

        $gsis_housing_loan = 0;

        $gsis_computer_loan = 0;

        $ee_share = 0;

        $hdmf_mpl_loan = 0;

        $hdmf_calamity_loan = 0;

        $hdmf_housing_loan = 0;

        $tnlea_mdues = 0;

        $tnlea_stl = 0;

        $tnlea_other = 0;

        $tnlea_total = 0;

        $refund = 0;

        $lbp_salary_loan = 0;

        $tnleco_mpl = 0;

        $tnleco_el = 0;

        $tnleco_al = 0;

        $tnleco_total_loan = 0;

        $tnleco_cai = 0;

        $tnleco_savings = 0;

        $tnleco_eload = 0;

        $tnleco_canteen = 0;

        $tnleco_gc = 0;

        $tnleco_others = 0;

        $tnleco_total_deductions = 0;

        $totalDeduction = 0;

        if ($report['gsis_yes']) {

          $gsis = $this->GovernmentService->get_range(floatval($rate_per_month));
        }

        //LOANS

        $employeeId = $report['id'];

        $loans = Set::extract('{}.Loan', $this->Loan->query("SELECT * FROM (

          SELECT

            Loan.id,

            Loan.loan_type_id,
        
            Loan.deduct,

            IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0) as balance

          FROM

            loans as Loan LEFT JOIN 

            employees as Employee ON Employee.id = Loan.employee_id LEFT JOIN

            (

              SELECT 

                LoanPayment.loan_id,

                IFNULL(SUM(LoanPayment.payAmount),0) as totalPaid

              FROM

                loan_payments as LoanPayment  

              WHERE

                LoanPayment.visible  = true

              GROUP BY

                LoanPayment.loan_id

            ) as LoanPayment ON LoanPayment.loan_id = Loan.id

          WHERE

            Employee.visible = true AND

            Loan.visible = true AND

            Loan.closed = false AND

            Loan.hold = false AND

            Employee.id = $employeeId AND

            IFNULL(Loan.amount,0) - IFNULL(LoanPayment.totalPaid,0) > 0

        ) as Loan "));

        if (!empty($loans)) {

          foreach ($loans as $keys => $values) {

            //GSIS - CONSO LOAN

            if ($values['loan_type_id'] == 66) {

              $gsis_conso_loan += $values['deduct'];
            }

            //GSIS - MPL

            if ($values['loan_type_id'] == 72) {

              $gsis_mpl += $values['deduct'];
            }

            //GSIS - EAL

            if ($values['loan_type_id'] == 68) {

              $gsis_eal += $values['deduct'];
            }

            //GSIS - EL

            if ($values['loan_type_id'] == 67) {

              $gsis_el += $values['deduct'];
            }

            //GSIS - POLICY LOAN

            if ($values['loan_type_id'] == 65) {

              $gsis_policy += $values['deduct'];
            }

            //GSIS - POLICY LOAN

            if ($values['loan_type_id'] == 89) {

              $gsis_uoli_loan += $values['deduct'];
            }

            //GSIS - HOUSING LOAN

            if ($values['loan_type_id'] == 90) {

              $gsis_housing_loan += $values['deduct'];
            }

            //GSIS - HOUSING LOAN

            if ($values['loan_type_id'] == 77) {

              $gsis_computer_loan += $values['deduct'];
            }

            //HDMF - MPL

            if ($values['loan_type_id'] == 69) {

              $hdmf_mpl_loan += $values['deduct'];
            }

            //HDMF - CALAMITY LOAN

            if ($values['loan_type_id'] == 92) {

              $hdmf_calamity_loan += $values['deduct'];
            }

            //HDMF - HOUSING LOAN

            if ($values['loan_type_id'] == 91) {

              $hdmf_housing_loan += $values['deduct'];
            }

            //LBP - SALARY LOAN

            if ($values['loan_type_id'] == 78) {

              $lbp_salary_loan += $values['deduct'];
            }

            //TNLECO Multi-Purpose Loans

            if ($values['loan_type_id'] == 79) {

              $tnleco_mpl += $values['deduct'];
            }

            //TNLECO Emergency Loans

            if ($values['loan_type_id'] == 80) {

              $tnleco_el += $values['deduct'];
            }

            //TNLECO Appliance Loans

            if ($values['loan_type_id'] == 81) {

              $tnleco_al += $values['deduct'];
            }

            $totalDeduction += floatval($values['deduct']);
          }
        }

        //END LOANS

        //for deductions

        $ded = $this->PersonalDeduction->find('first', array(

          'contain' => array(

            'PersonalDeductionSub' => array(

              'conditions' => array(

                'PersonalDeductionSub.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'PersonalDeduction.visible' => true,

            'PersonalDeduction.employee_id' => $employeeId

          ),

          'order' => array('PersonalDeduction.date' => 'DESC')

        ));

        if (!empty($ded['PersonalDeductionSub'])) {

          foreach ($ded['PersonalDeductionSub'] as $keys => $values) {

            //GSIS UOLI PREMIUM

            if (!is_null($values['type_id'])) {

              if ($values['type_id'] == 1) {

                $gsis_uoli += $values['amount'];
              }

              if ($values['type_id'] == 2 || $values['type_id'] == 3) {

                $tnlea_mdues += $values['amount'];
              }

              if ($values['type_id'] == 4) {

                $tnlea_stl += $values['amount'];
              }

              if ($values['type_id'] == 5) {

                $tnlea_other += $values['amount'];
              }

              if ($values['type_id'] == 12) {

                $ee_share += $values['amount'];
              }

              if ($values['type_id'] == 13) {

                $refund += $values['amount'];
              }

              //TNLECO Cash Assistance + Interest

              if ($values['type_id'] == 6) {

                $tnleco_cai += $values['amount'];
              }

              //TNLECO Savings

              if ($values['type_id'] == 7) {

                $tnleco_savings += $values['amount'];
              }

              //TNLECO eLoad

              if ($values['type_id'] == 8) {

                $tnleco_eload += $values['amount'];
              }

              //TNLECO Canteen

              if ($values['type_id'] == 9) {

                $tnleco_canteen += $values['amount'];
              }

              //TNLECO Gift Certificates

              if ($values['type_id'] == 10) {

                $tnleco_gc += $values['amount'];
              }

              //TNLECO Others

              if ($values['type_id'] == 11) {

                $tnleco_others += $values['amount'];
              }

              $totalDeduction += floatval($values['amount']);
            }
          }
        }

        $tnlea_total = floatval($tnlea_mdues) + floatval($tnlea_stl) + floatval($tnlea_other);

        $tnleco_total_loan = floatval($tnleco_mpl) + floatval($tnleco_el) + floatval($tnleco_al);

        $tnleco_total_deductions = floatval($tnleco_total_loan) + floatval($tnleco_cai) + floatval($tnleco_savings) + floatval($tnleco_eload) + floatval($tnleco_canteen) + floatval($tnleco_gc) + floatval($tnleco_others);

        // end for deductions

        $net = floatval($report['salary']) - (floatval($totalDeduction) + floatval($report['bir_bracket']) + floatval($report['philhealth_bracket']) + floatval($gsis) + floatval($report['pagibig_bracket']));

        $computed_net = $net / 4;

        $whole = substr($computed_net, 0, strpos($computed_net, '.'));

        $decimal = substr($computed_net, strpos($computed_net, '.'), strlen($computed_net));

        $first = $whole;

        $second = $whole;

        $third = $whole;

        if ($net > 0) {

          $forth = floatval($whole) + floatval($decimal * 4);
        } else {

          $forth = floatval($whole) - floatval($decimal * 4);
        }

        // FOR TOTAL

        //for total

        $total['salary'] += floatval($report['salary']);

        $total['tax'] += floatval($report['bir_bracket']);

        $total['gsis'] += floatval($gsis);

        $total['pagibig'] += floatval($report['pagibig_bracket']);

        $total['philhealth'] += floatval($report['philhealth_bracket']);

        $total['gsis_uoli'] += floatval($gsis_uoli);

        $total['gsis_conso_loan'] += floatval($gsis_conso_loan);

        $total['gsis_policy'] += floatval($gsis_policy);

        $total['gsis_mpl'] += floatval($gsis_mpl);

        $total['gsis_eal'] += floatval($gsis_eal);

        $total['gsis_el'] += floatval($gsis_el);

        $total['gsis_uoli_loan'] += floatval($gsis_uoli_loan);

        $total['gsis_housing_loan'] += floatval($gsis_housing_loan);

        $total['gsis_computer_loan'] += floatval($gsis_computer_loan);

        $total['ee_share'] += floatval($ee_share);

        $total['lbp_salary_loan'] += floatval($lbp_salary_loan);

        $total['hdmf_calamity_loan'] += floatval($hdmf_calamity_loan);

        $total['hdmf_housing_loan'] += floatval($hdmf_housing_loan);

        $total['hdmf_mpl_loan'] += floatval($hdmf_mpl_loan);

        $total['refund'] += floatval($refund);

        $total['first'] += floatval($first);

        $total['second'] += floatval($second);

        $total['third'] += floatval($third);

        $total['forth'] += floatval($forth);

        $total['tnlea_mdues'] += floatval($tnlea_mdues);

        $total['tnlea_stl'] += floatval($tnlea_stl);

        $total['tnlea_other'] += floatval($tnlea_other);

        $total['tnlea_total'] += floatval($tnlea_total);

        $total['tnleco_mpl'] += floatval($tnleco_mpl);

        $total['tnleco_el'] += floatval($tnleco_el);

        $total['tnleco_al'] += floatval($tnleco_al);

        $total['tnleco_total_loan'] += floatval($tnleco_total_loan);

        $total['tnleco_cai'] += floatval($tnleco_cai);

        $total['tnleco_savings'] += floatval($tnleco_savings);

        $total['tnleco_eload'] += floatval($tnleco_eload);

        $total['tnleco_canteen'] += floatval($tnleco_canteen);

        $total['tnleco_gc'] += floatval($tnleco_gc);

        $total['tnleco_others'] += floatval($tnleco_others);

        $total['tnleco_total_deductions'] += floatval($tnleco_total_deductions);

        $total['net'] += floatval($net);

        $total['computed_net'] += floatval($computed_net);

        // END TOTAL

        $datas[] = array(

          'id'                => $report['id'],

          'employeeNumber'    => $report['employeeNumber'],

          'name'              => $report['full_name'],

          'salary'            => $report['salary'],

          'tax'               => $report['bir_bracket'],

          'philhealth'        => $report['philhealth_bracket'],

          'gsis'              => $gsis,

          'gsis_conso_loan'   => $gsis_conso_loan > 0 ? fnumber($gsis_conso_loan, 2) : '-',

          'gsis_mpl'          => $gsis_mpl > 0 ? fnumber($gsis_mpl, 2) : '-',

          'gsis_eal'          => $gsis_eal > 0 ? fnumber($gsis_eal, 2) : '-',

          'gsis_el'           => $gsis_el > 0 ? fnumber($gsis_el, 2) : '-',

          'gsis_policy'       => $gsis_policy > 0 ? fnumber($gsis_policy, 2) : '-',

          'gsis_uoli'         => $gsis_uoli > 0 ? fnumber($gsis_uoli, 2) : '-',

          'gsis_uoli_loan'    => $gsis_uoli > 0 ? fnumber($gsis_uoli, 2) : '-',

          'gsis_housing_loan' => $gsis_housing_loan > 0 ? fnumber($gsis_housing_loan, 2) : '-',

          'gsis_computer_loan' => $gsis_computer_loan > 0 ? fnumber($gsis_computer_loan, 2) : '-',

          'ee_share'          => $ee_share > 0 ? fnumber($ee_share, 2) : '-',

          'pagibig'           => $report['pagibig_bracket'],

          'hdmf_calamity_loan' => $hdmf_calamity_loan > 0 ? fnumber($hdmf_calamity_loan, 2) : '-',

          'hdmf_housing_loan' => $hdmf_housing_loan > 0 ? fnumber($hdmf_housing_loan, 2) : '-',

          'hdmf_mpl_loan'     => $hdmf_mpl_loan > 0 ? fnumber($hdmf_mpl_loan, 2) : '-',

          'tnlea_mdues'       => $tnlea_mdues > 0 ? fnumber($tnlea_mdues, 2) : '-',

          'tnlea_stl'         => $tnlea_stl > 0 ? fnumber($tnlea_stl, 2) : '-',

          'tnlea_other'       => $tnlea_other > 0 ? fnumber($tnlea_other, 2) : '-',

          'refund'            => $refund > 0 ? fnumber($refund, 2) : '-',

          'lbp_salary_loan'   => $lbp_salary_loan > 0 ? fnumber($lbp_salary_loan, 2) : '-',

          'tnleco_mpl'        => $tnleco_mpl > 0 ? fnumber($tnleco_mpl, 2) : '-',

          'tnleco_el'         => $tnleco_el > 0 ? fnumber($tnleco_el, 2) : '-',

          'tnleco_al'         => $tnleco_al > 0 ? fnumber($tnleco_al, 2) : '-',

          'tnleco_total_loan' => $tnleco_total_loan > 0 ? fnumber($tnleco_total_loan, 2) : '-',

          'tnleco_cai'        => $tnleco_cai > 0 ? fnumber($tnleco_cai, 2) : '-',

          'tnleco_savings'    => $tnleco_savings > 0 ? fnumber($tnleco_savings, 2) : '-',

          'tnleco_eload'      => $tnleco_eload > 0 ? fnumber($tnleco_eload, 2) : '-',

          'tnleco_canteen'    => $tnleco_canteen > 0 ? fnumber($tnleco_canteen, 2) : '-',

          'tnleco_gc'         => $tnleco_gc > 0 ? fnumber($tnleco_gc, 2) : '-',

          'tnleco_others'     => $tnleco_others > 0 ? fnumber($tnleco_others, 2) : '-',

          'tnleco_total_deductions' => $tnleco_total_deductions > 0 ? fnumber($tnleco_total_deductions, 2) : '-',

          'tnlea_total'       => $tnlea_total > 0 ? fnumber($tnlea_total, 2) : '-',

          'net'               => $net > 0 ? fnumber($net, 2) : '-',

          'computed_net'      => $computed_net > 0 ? fnumber($computed_net, 2) : '-',

          'first'             => $first > 0 ? fnumber($first, 2) : '-',

          'second'            => $second > 0 ? fnumber($second, 2) : '-',

          'third'             => $third > 0 ? fnumber($third, 2) : '-',

          'forth'             => $forth > 0 ? fnumber($forth, 2) : '-',

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'total' => $total

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_attendance_report()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $date = date('Y-m-d');

    $conditions['date'] = "AND DailyTimeRecordRealTime.date = '$date'";

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DailyTimeRecordRealTime.date = '$date'";

      $printCondition .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $conditions['date'] = "AND DailyTimeRecordRealTime.date >= '$startDate' AND DailyTimeRecordRealTime.date <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $printCondition .= '&position_id=' . $position_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $printCondition .= '&office_id=' . $office_id;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'attendance-report'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $report = $data['Report'];

        $datas[] = array(

          'id'       => $report['id'],

          'date'     => fdate($report['date'], 'm/d/Y'),

          'employeeNumber' => $report['empNumber'],

          'name'      => $report['name'],

          'time_in'     => $report['am_in'] != null ? fdate($report['am_in'], 'h:i') : fdate($report['pm_in'], 'h:i'),

          'time_out'    => $report['pm_out'] != null ? fdate($report['pm_out'], 'h:i') : $report['am_out'],

          'total_hours' => fdate($report['total_hours'], 'h:i'),

          'address'    => $report['address'],

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_monthly_attendance_report()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $currentMonth = strtoupper(date('F Y'));

    $startDate = date('Y-m') . '-01';

    $endDate = date('Y-m-t');

    $month = date('Y-m');

    $conditions['date'] = "AND DailyTimeRecord.month = '$month'";

    $conditions['leave_period'] = "AND LeaveCreditComputation.period >= '$startDate' AND LeaveCreditComputation.period <= '$endDate'";

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $month = fdate($endDate, 'Y-m');

      $conditions['date'] = "AND DailyTimeRecord.month = '$month'";

      $conditions['leave_period'] = "AND LeaveCreditComputation.period >= '$startDate' AND LeaveCreditComputation.period <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['employee_type_id'] = '';

    if (isset($this->request->query['employee_type_id'])) {

      $employee_type_id = $this->request->query['employee_type_id'];

      $conditions['employee_type_id'] = "AND Employee.employmentStatusId = $employee_type_id";

      $printCondition .= '&employee_type_id=' . $employee_type_id;
    }

    //table header

    $first_half = array();

    $second_half = array();

    for ($i = 1; $i <= 15; $i++) {

      $first_half[] = array(

        'first_half' => $i

      );
    }

    for ($i = 16; $i <= fdate($endDate, 't'); $i++) {

      $second_half[] = array(

        'second_half' => $i

      );
    }

    if (count($second_half) > count($first_half)) {

      $diff = count($second_half) - count($first_half);

      for ($i = 1; $i <= $diff; $i++) {

        $first_half[] = array(

          'first_half' => ''

        );
      }
    } elseif (count($first_half) > count($second_half)) {

      $diff = count($first_half) - count($second_half);

      for ($i = 1; $i <= $diff; $i++) {

        $second_half[] = array(

          'second_half' => ''

        );
      }
    }

    //end table header

    $this->paginate = array('Report' => array(

      'limit' => 20,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'monthly-attendance-report'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $first = array();

        $second = array();

        $report = $data['Report'];

        $employee_id = $report['id'];

        $count_tardy = 0;

        $count_undertime = 0;

        $count_absent = 0;

        $total_tardy = 0;

        $total_undertime = 0;

        $total_absent = 0;

        for ($i = 1; $i <= 2; $i++) {

          if ($i == 1) {

            $rangeStart = 1;

            $rangeEnd = 15;
          } else {

            $rangeStart = 16;

            $rangeEnd = (int)(fdate($month, 't'));
          }

          for ($c = $rangeStart; $c <= $rangeEnd; $c++) {

            $date = fdate($month, 'Y-m-') . $c;

            $dtr = $this->DailyTimeRecord->query("

              SELECT 

                IF(DailyTimeRecordSub.tardiness > 0, DailyTimeRecordSub.tardiness, '') as tardiness,

                DailyTimeRecordSub.date

              FROM 

                daily_time_records as DailyTimeRecord LEFT JOIN 

                daily_time_record_employees as DailyTimeRecordEmployee ON DailyTimeRecordEmployee.daily_time_record_id = DailyTimeRecord.id LEFT JOIN 

                daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordSub.daily_time_record_employee_id = DailyTimeRecordEmployee.id

              WHERE 

                DailyTimeRecord.visible = true AND 

                DailyTimeRecordEmployee.visible = true AND 

                DailyTimeRecordSub.visible = true AND 

                DailyTimeRecordEmployee.employee_id = $employee_id AND 

                DailyTimeRecordSub.date = '$date'

            ");

            $vl = $this->LeaveApplication->query("

              SELECT 

                LeaveApplication.*

              FROM 

                leave_applications as LeaveApplication LEFT JOIN 

                leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_id = LeaveApplication.id 

              WHERE 

                LeaveApplication.visible = true AND 

                LeaveCreditComputation.visible = true AND 

                LeaveApplication.confirmed_by_id IS NOT NULL AND 

                LeaveApplication.employee_id = $employee_id AND 

                LeaveApplication.date_from <= '$date' AND 

                LeaveApplication.date_to >= '$date'

            ");

            $sl = $this->LeaveApplication->query("

              SELECT 

                LeaveApplication.*

              FROM 

                leave_applications as LeaveApplication LEFT JOIN 

                leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_id = LeaveApplication.id 

              WHERE 

                LeaveApplication.visible = true AND 

                LeaveCreditComputation.visible = true AND 

                LeaveApplication.confirmed_by_id IS NOT NULL AND 

                LeaveApplication.reason_id = 3 AND 

                LeaveApplication.employee_id = $employee_id AND 

                LeaveApplication.date_from <= '$date' AND 

                LeaveApplication.date_to >= '$date'

            ");

            if (!empty($vl)) {

              @$dtr[0][0]['tardiness'] = 'VL';
            }

            if (!empty($sl)) {

              @$dtr[0][0]['tardiness'] = 'SL';
            }

            if ($i == 1) {

              $first[] = array(

                'first' => is_numeric(@$dtr[0][0]['tardiness']) ? fnumber(@$dtr[0][0]['tardiness'], 0) : @$dtr[0][0]['tardiness']

              );
            } else {

              $second[] = array(

                'second' => is_numeric(@$dtr[0][0]['tardiness']) ? fnumber(@$dtr[0][0]['tardiness'], 0) : @$dtr[0][0]['tardiness']

              );
            }

            if (@$dtr[0][0]['tardiness'] == 480) {

              $count_tardy += 1;

              $total_tardy += @$dtr[0][0]['tardiness'];
            } elseif (@$dtr[0][0]['tardiness'] > 0 && @$dtr[0][0]['tardiness'] < 480) {

              $count_undertime += 1;

              $total_undertime += @$dtr[0][0]['tardiness'];
            }
          }
        }

        //adjust number of days

        if (count($second) > count($first)) {

          $diff = count($second) - count($first);

          for ($i = 1; $i <= $diff; $i++) {

            $first[] = array(

              'first' => ''

            );
          }
        } elseif (count($first) > count($second)) {

          $diff = count($first) - count($second);

          for ($i = 1; $i <= $diff; $i++) {

            $second[] = array(

              'second' => ''

            );
          }
        }

        if (fdate($endDate, 't') == 31 && (count($first) == 15 || count($second) == 15)) {

          $first[] = array(

            'first' => ''

          );

          $second[] = array(

            'second' => ''

          );
        }

        //end adjust number of days

        $datas[] = array(

          'id'               => $report['id'],

          'employee_name'    => $report['name'],

          'first'            => $first,

          'second'           => $second,

          'count_tardy'      => $count_tardy > 0 ? fnumber($count_tardy, 0) : '',

          'count_undertime'  => $count_undertime > 0 ? fnumber($count_undertime, 0) : '',

          'total_tardy'      => $total_tardy > 0 ? fnumber($total_tardy, 0) : '',

          'total_undertime'  => $total_undertime > 0 ? fnumber($total_undertime, 0) : '',

          'lwp'              => $report['lwp'] > 0 ? $report['lwp'] . ' day(s)' : '',

          'lwop'             => $report['lwop'] > 0 ? $report['lwop'] . ' day(s)' : '',

          'sl_balance'       => $report['sl_balance'] > 0 ? fnumber($report['sl_balance'], 3) . '' : '',

          'vl_balance'       => $report['vl_balance'] > 0 ? fnumber($report['vl_balance'], 3) . '' : '',

        );
      }
    }

    $response = array(

      'ok' => true,

      'first_half' => $first_half,

      'second_half' => $second_half,

      'currentMonth' => $currentMonth,

      'printCondition' => $printCondition,

      'data' => $datas,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_monthly_leave_credits_accrual()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $currentMonth = strtoupper(date('F Y'));

    $startDate = date('Y-m') . '-01';

    $endDate = date('Y-m-t');

    $month = date('Y-m');

    $conditions['year'] = date('Y');

    $conditions['currentMonth'] = $startDate;

    $conditions['current'] = "AND LeaveCreditComputation.period >= '$startDate' AND LeaveCreditComputation.period <= '$endDate'";

    if (isset($this->request->query['startDate']) && isset($this->request->query['endDate'])) {

      $startDate = $this->request->query['startDate'];

      $endDate = $this->request->query['endDate'];

      $month = fdate($endDate, 'Y-m');

      $currentMonth = strtoupper(fdate($startDate, 'F Y'));

      $conditions['year'] = fdate($startDate, 'Y');

      $conditions['currentMonth'] = $startDate;

      $conditions['current'] = "AND LeaveCreditComputation.period >= '$startDate' AND LeaveCreditComputation.period <= '$endDate'";

      $printCondition .= "&startDate=" . $startDate . "&endDate=" . $endDate;
    }

    $conditions['employee_type_id'] = '';

    if (isset($this->request->query['employee_type_id'])) {

      $employee_type_id = $this->request->query['employee_type_id'];

      $conditions['employee_type_id'] = "AND Employee.employmentStatusId = $employee_type_id";

      $printCondition .= '&employee_type_id=' . $employee_type_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $printCondition .= '&office_id=' . $office_id;
    }

    $conditions['type'] = '';

    if (isset($this->request->query['type'])) {

      $type = $this->request->query['type'];

      $conditions['type'] = $type;
    }

    $this->paginate = array('Report' => array(

      'limit' => 25,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'monthly-leave-credits-accrual'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $report = $data['Report'];

        $datas[] = array(

          'id'               => $report['id'],

          'employee_name'    => $report['name'],

          'balance'       => $report['balance'],

          'rate'             => $report['rate_per_day'],

          'total'            => $report['total'],

        );
      }
    }

    $response = array(

      'ok' => true,

      'currentMonth' => $currentMonth,

      'printCondition' => $printCondition,

      'data' => $datas,

      'totalVl' => Set::extract('0.0.total', $this->Report->getTotalLeaveAccrualVl($conditions)),

      'totalSl' => Set::extract('0.0.total', $this->Report->getTotalLeaveAccrualSl($conditions)),

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_salaries_tax()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $startDate = date('Y-m') . '-01';

    $endDate = date('Y-m-t');

    $month = date('Y-m');

    $conditions['employee_type_id'] = '';

    if (isset($this->request->query['employee_type_id'])) {

      $employee_type_id = $this->request->query['employee_type_id'];

      $conditions['employee_type_id'] = "AND Employee.employmentStatusId = $employee_type_id";

      $printCondition .= '&employee_type_id=' . $employee_type_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $printCondition .= '&office_id=' . $office_id;
    }


    $years = array(

      'previousYear' => date('Y', strtotime('-1 year')),

      'currentYear' => date('Y')

    );

    $months = array();

    $period = array();

    for ($i = 1; $i <= 11; $i++) {

      $months[] = array(

        'month' => strtoupper(date('M', strtotime(date('Y-') . $i . '-1')))

      );

      $period[] = array(

        'period' => '01-15'

      );

      $period[] = array(

        'period' => '16-' . date('t', strtotime(date('Y-') . $i . '-1'))

      );
    }

    $this->paginate = array('Report' => array(

      'limit' => 15,

      'page' => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'salary-tax'

      )

    ));

    $tmpData = $this->paginate('Report');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $sub = $this->SalaryTaxSub->find('all', array(

          'conditions' => array(

            'SalaryTaxSub.visible' => true,

            'SalaryTaxSub.employee_id' => $data['Report']['id']

          )

        ));

        if (empty($sub)) {

          for ($i = 0; $i < 5; $i++) {

            $type = 'Basic';

            if ($i == 1) $type = 'w/tax';

            if ($i == 2) $type = 'SSS';

            if ($i == 3) $type = 'Med.';

            if ($i == 4) $type = 'HDMF';

            $this->SalaryTaxSub->create();

            $this->SalaryTaxSub->save(array(

              'employee_id' => $data['Report']['id'],

              'type' => $type

            ));
          }

          $sub = $this->SalaryTaxSub->find('all', array(

            'conditions' => array(

              'SalaryTaxSub.visible' => true,

              'SalaryTaxSub.employee_id' => $data['Report']['id']

            )

          ));
        }

        $datas[] = array(

          'id'    => $data['Report']['id'],

          'name'  => properCase($data['Report']['name']),

          'sub'   => @$sub

        );
      }
    }

    $response = array(

      'ok' => true,

      'printCondition' => $printCondition,

      'data' => $datas,

      'months' => $months,

      'period' => $period,

      'year' => $years,

      'paginator' => $this->request->params['paging']['Report']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_salaries_tax_save($id = null)
  {

    $data = $this->request->data;

    if (!empty($data['sub'])) {

      foreach ($data['sub'] as $key => $values) {

        $this->SalaryTaxSub->savemany($values);
      }
    }

    $response = array(

      'ok'   => true,

      'data' => $data,

      'msg'  => 'Salary Tax has been updated'

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
