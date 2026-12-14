<?php
App::uses('CakeEmail', 'Network/Email');

App::uses('AppController', 'Controller');

class DashboardController extends AppController
{

  public $uses = array(

    'Dashboard',

    'Employee',


    'LoyaltyRequest',
    'OfficialTravelRequest',
    'LoanRequest',
    'CompensatoryTimeOff',
    'PassSlip',
    'LeaveApplication',
    'DtrManualEntryRequest',
    'LeaveCancellationRequest',
    'EmploymentCertificate',
    'EmploymentClearance',


  );

  public $components = array('Global');

  public $layout = null;

  public function index()
  {

    $colors = array(

      '#C91F37',
      '#4D8FAC',
      '#F7CA18',
      '#26A65B',
      '#875F9A',
      '#DC3023',
      '#5D8CAE',
      '#F3C13A',
      '#26C281',
      '#5D3F6A',

      '#9D2933',
      '#22A7F0',
      '#D9B611',
      '#03A678',
      '#89729E',
      '#CF000F',
      '#19B5FE',
      '#E2B13C',
      '#4DAF7C',
      '#763568',

      '#E68364',
      '#59ABE3',
      '#A17917',
      '#87D37C',
      '#8D608C',
      '#F22613',
      '#F5D76E',
      '#36D7B7',
      '#A87CA0',
      '#CF3A24',

      '#317589',
      '#F4D03F',
      '#16A085',
      '#5B3256',
      '#C3272B',
      '#89C4F4',
      '#FFA400',
      '#2ABB9B',
      '#8E44AD',
      '#8F1D21',

      '#4B77BE',
      '#E08A1E',
      '#049372',
      '#BF55EC',
      '#D24D57',
      '#1F4788',
      '#FFB61E',
      '#006442',
      '#9B59B6',
      '#F9690E',

    );

    $this->set(compact('colors'));

    $count_employees = $this->Dashboard->count_employees();

    $employees = Set::extract('{n}.employees', $this->Dashboard->query("

      SELECT * FROM ($count_employees) as employees  

    "));

    $employees = !is_null($employees) ? $employees : array();

    $this->set(compact('employees'));

    $jobOrderContracts = $this->Dashboard->query("

      SELECT

        Employee.id,

        Employee.firstName,

        Employee.middleName,

        Employee.lastName,

        Employee.display_name,

        Employee.designation,

        PlantillaPosition.name,

        PlantillaOffice.name,

        JobOrderContract.date_to

      FROM

        employees as Employee LEFT JOIN

        employment_statuses as EmploymentStatus ON EmploymentStatus.id = Employee.employmentStatusId LEFT JOIN

        (
          SELECT
            employee_id,
            COALESCE(
              MIN(CASE WHEN date_to >= CURDATE() THEN date_to ELSE NULL END),
              MAX(date_to)
            ) AS date_to
          FROM plantilla_personnels
          WHERE visible = true AND appointment_status = 'CONTRACT OF SERVICE'
          GROUP BY employee_id
        ) as JobOrderContract ON JobOrderContract.employee_id = Employee.id LEFT JOIN

        plantilla_positions as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = Employee.officeId

      WHERE

        Employee.visible = true AND

        (
          UPPER(TRIM(COALESCE(Employee.status, ''))) = 'JOB ORDER' OR
          UPPER(TRIM(COALESCE(Employee.type, ''))) = 'JOB ORDER' OR
          UPPER(TRIM(COALESCE(EmploymentStatus.name, ''))) = 'JOB ORDER' OR
          JobOrderContract.employee_id IS NOT NULL
        )

      ORDER BY

        CASE
          WHEN JobOrderContract.date_to IS NULL THEN 2
          WHEN JobOrderContract.date_to < CURDATE() THEN 1
          ELSE 0
        END ASC,

        JobOrderContract.date_to ASC,

        Employee.lastName ASC,

        Employee.firstName ASC

    ");

    $jobOrderMonitoring = array();
    $today = strtotime(date('Y-m-d'));

    if (!empty($jobOrderContracts)) {
      foreach ($jobOrderContracts as $contract) {
        $employee = isset($contract['Employee']) ? $contract['Employee'] : array();
        $contractDetails = isset($contract['JobOrderContract']) ? $contract['JobOrderContract'] : array();
        $dateTo = isset($contractDetails['date_to']) ? $contractDetails['date_to'] : null;
        $daysRemaining = null;
        $daysLabel = 'Contract end date not recorded';
        $formattedEndDate = null;

        if (!empty($dateTo)) {
          $endDate = strtotime($dateTo);
          if ($endDate !== false) {
            $daysRemaining = (int) floor(($endDate - $today) / 86400);
            $formattedEndDate = fdate($dateTo, 'F d, Y');

            if ($daysRemaining < 0) {
              $daysLabel = 'Ended ' . abs($daysRemaining) . ' ' . (abs($daysRemaining) === 1 ? 'day' : 'days') . ' ago';
            } elseif ($daysRemaining === 0) {
              $daysLabel = 'Ends today';
            } else {
              $daysLabel = 'Ends in ' . $daysRemaining . ' ' . ($daysRemaining === 1 ? 'day' : 'days');
            }
          }
        }

        $firstName = isset($employee['firstName']) ? trim($employee['firstName']) : '';
        $middleName = isset($employee['middleName']) ? trim($employee['middleName']) : '';
        $lastName = isset($employee['lastName']) ? trim($employee['lastName']) : '';
        $employeeName = trim(
          $lastName . ($firstName !== '' ? ', ' : '') . $firstName .
          ($middleName !== '' ? ' ' . $middleName : '')
        );

        if ($employeeName === '' && !empty($employee['display_name'])) {
          $employeeName = $employee['display_name'];
        }

        $jobOrderMonitoring[] = array(
          'employee_name' => $employeeName,
          'position_name' => !empty($contract['PlantillaPosition']['name'])
            ? $contract['PlantillaPosition']['name']
            : (isset($employee['designation']) ? $employee['designation'] : ''),
          'office_name' => isset($contract['PlantillaOffice']['name']) ? $contract['PlantillaOffice']['name'] : '',
          'date_to' => $formattedEndDate,
          'days_remaining' => $daysRemaining,
          'days_label' => $daysLabel
        );
      }
    }

    $this->set(compact('jobOrderMonitoring'));



    $total_male = $this->Employee->find('count', array(

      'conditions' => array(

        'Employee.visible' => true,

        'Employee.gender' => 'male'

      )

    ));

    $total_female = $this->Employee->find('count', array(

      'conditions' => array(

        'Employee.visible' => true,

        'Employee.gender' => 'female'

      )

    ));





    $this->set(compact('total_female', 'total_male'));

    // $this->loadModel();
    $currentYear = date('Y');
    $targetYear  = $currentYear - 3;

    $get_nosi = $this->Employee->find('all', [
      'conditions' => [
        'Employee.visible' => true,
        'YEAR(Employee.dateHired) <=' => $targetYear
      ]
    ]);

    $this->set(compact('get_nosi'));

    $month = date('m');

    $genders = $this->Employee->find('all', array(
      'fields' => array(
        'Employee.gender',
        'COUNT(Employee.id) AS total'
      ),
      'conditions' => array(
        'Employee.visible' => true
      ),
      'group' => array('Employee.gender')
    ));

    $this->set(compact('genders'));

    $ageDistributionData = $this->Employee->getAgeDistribution();
    $ageDistribution = $ageDistributionData['datas'];
    $ageDistributionTotal = $ageDistributionData['total'];
    $ageDistributionMaxCount = $ageDistributionData['maxCount'];
    $this->set(compact('ageDistribution', 'ageDistributionTotal', 'ageDistributionMaxCount'));

    $bday = $this->Employee->query("

      SELECT

        Employee.*,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

      FROM 

        employees as Employee

      WHERE

        Employee.visible = true AND

        DATE_FORMAT(Employee.date_of_birth,'%m') = '$month'

      ORDER BY

        DAY(Employee.date_of_birth) ASC,

        Employee.lastName ASC,

        Employee.firstName ASC

    ");

    $bday_list = array();

    if (!empty($bday)) {

      foreach ($bday as $key => $value) {

        $image = $value['Employee']['image'];

        $id = $value['Employee']['id'];

        if (!is_null($image) && file_exists("uploads/employees/$id/$image")) {

          $imageSrc = $this->serverUrl() . 'webroot/uploads/employees/' . $id . '/' . $value['Employee']['image'];
        } else {

          $imageSrc = $this->serverUrl() . 'webroot/assets/img/user.jpg';
        }

        $bday_list[] = array(

          'id'            => $value['Employee']['id'],

          'image'         => $imageSrc,

          'name'          => strtoupper($value[0]['full_name']),

          'date_of_birth' => fdate($value['Employee']['date_of_birth'], 'm/d/Y')

        );
      }
    }

    $this->set(compact('bday_list'));


    $headcountDistributions = $this->Dashboard->getEmployeeHeadcountDistributions();
    $totalEmployees = $headcountDistributions['total'];
    $headcountByCategory = $headcountDistributions['byCategory'];
    $headcountBySalaryGrade = $headcountDistributions['bySalaryGrade'];
    $headcountBySalaryRange = $headcountDistributions['bySalaryRange'];
    $this->set(compact(
      'totalEmployees',
      'headcountByCategory',
      'headcountBySalaryGrade',
      'headcountBySalaryRange'
    ));


    // Simpler syntax without array wrapper
    $pendingLoyaltyRequests = $this->LoyaltyRequest->find('count', [
      'conditions' => ['LoyaltyRequest.approve' => 0, 'LoyaltyRequest.visible' => true]
    ]);
    $pendingOfficialTravelRequests = $this->OfficialTravelRequest->find('count', [
      'joins' => [
        [
          'table' => 'employees',
          'alias' => 'Employee',
          'type' => 'INNER',
          'conditions' => [
            'Employee.id = OfficialTravelRequest.employee_id'
          ]
        ]
      ],
      'conditions' => [
        'OfficialTravelRequest.approve' => 0,
        'OfficialTravelRequest.visible' => true,
        'Employee.visible' => true
      ]
    ]);
    $pendingLoanRequests = $this->LoanRequest->find('count', [
      'conditions' => ['LoanRequest.visible' => true]
    ]);
    $pendingCompensatoryTimeOffs = $this->CompensatoryTimeOff->find('count', [
      'conditions' => ['CompensatoryTimeOff.approve' => 0, 'CompensatoryTimeOff.visible' => true]
    ]);
    $pendingPassSlips = $this->PassSlip->find('count', [
      'conditions' => ['PassSlip.approve' => 0, 'PassSlip.visible' => true]
    ]);
    $pendingLeaveApplications = $this->LeaveApplication->find('count', [
      'contain' => ['Employee'],
      'conditions' => [
        'LeaveApplication.approve' => 0,
        'LeaveApplication.visible' => true,
        'Employee.visible' => true
      ]
    ]);
    $pendingDtrManualEntryRequests = $this->DtrManualEntryRequest->find('count', [
      'joins' => [
        [
          'table' => 'employees',
          'alias' => 'Employee',
          'type' => 'INNER',
          'conditions' => [
            'Employee.id = DtrManualEntryRequest.employee_id'
          ]
        ]
      ],
      'conditions' => [
        'DtrManualEntryRequest.approve' => 0,
        'DtrManualEntryRequest.visible' => true,
        'Employee.visible' => true
      ]
    ]);
    $pendingLeaveCancellationRequests = $this->LeaveCancellationRequest->find('count', [
      'conditions' => ['LeaveCancellationRequest.approve' => 0, 'LeaveCancellationRequest.visible' => true]
    ]);
    $pendingEmploymentCertificates = $this->EmploymentCertificate->find('count', [
      'conditions' => ['EmploymentCertificate.approve' => 0, 'EmploymentCertificate.visible' => true]
    ]);
    $pendingEmploymentClearances = $this->EmploymentClearance->find('count', [
      'conditions' => ['EmploymentClearance.approve' => 0, 'EmploymentClearance.visible' => true]
    ]);

    // Create an array for the dashboard display
    $pendingRequests = [
      ['type' => 'Loyalty Requests', 'count' => $pendingLoyaltyRequests],
      ['type' => 'Official Travel Requests', 'count' => $pendingOfficialTravelRequests],
      ['type' => 'Loan Requests', 'count' => $pendingLoanRequests],
      ['type' => 'Compensatory Time Offs', 'count' => $pendingCompensatoryTimeOffs],
      ['type' => 'Pass Slips', 'count' => $pendingPassSlips],
      ['type' => 'Leave Applications', 'count' => $pendingLeaveApplications],
      ['type' => 'DTR Manual Entry Requests', 'count' => $pendingDtrManualEntryRequests],
      ['type' => 'Leave Cancellation Requests', 'count' => $pendingLeaveCancellationRequests],
      ['type' => 'Employment Certificates', 'count' => $pendingEmploymentCertificates],
      ['type' => 'Employment Clearances', 'count' => $pendingEmploymentClearances]
    ];

    // Calculate total
    $totalPendingRequests = 0;
    foreach ($pendingRequests as $request) {
      $totalPendingRequests += $request['count'];
    }

    $this->set(compact('pendingRequests', 'totalPendingRequests'));


    $loyaltyAward = $this->Dashboard->query("

        SELECT * 
        FROM employees 
        WHERE dateHired <= CURDATE() - INTERVAL 5 YEAR 
          AND dateHired <= CURDATE() - INTERVAL 10 YEAR 
        ORDER BY dateHired DESC;

");

    if (!empty($loyaltyAward)) {
      $email_sended = false; // Default value set to false
      foreach ($loyaltyAward as $award) {
        $i = $award['employees']['loyalty'];

        if ($i == false) {
          $email_sended = true;
          break;
        }
      }

      // if ($email_sended) {
      //   $emails = 'heva@mycreativepanda.ph';

      //   if ($emails != '') {
      //     $Email = new CakeEmail();
      //     $Email->emailFormat('html');
      //     $Email->template('awardee_list', 'mytemplate');

      //     $_SESSION['datas'] = $loyaltyAward;
      //     $_SESSION['date'] = date('Y-m-d');

      //     $Email->to($emails, 'Apo, Divine Grace Sevilla');
      //     $Email->subject('Awardee Lists');

      //     $Email->from(array($this->Global->Settings('email') => 'LIBI'));

      //     if ($Email->send()) {
      //       // Loop through and update the loyalty status for those who had false loyalty
      //       foreach ($loyaltyAward as $loyal) {
      //         $loyal_id = $loyal['employees']['id'];
      //         $this->Dashboard->query("
      //                   UPDATE employees SET loyalty = 1 WHERE id = $loyal_id
      //               ");
      //       }
      //     }
      //   }
      // }
    }


    $this->set(compact('loyaltyAward'));
  }
}
