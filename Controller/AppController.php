<?php
class AppController extends Controller
{

  public $layout = null;

  public $components = array(
    'Session',
    'Auth' => array(
      'loginAction' => array(
        'controller' => 'main',
        'action'     => 'login'
      ),
      'logoutRedirect' => array(
        'controller' => 'main',
        'action'     => 'login'
      ),
      'authenticate' => array(
        'Form' => array(
          'scope' => array(
            'User.verified' => true,
            'User.visible'  => true,
            'User.active'   => true
          )
        ),
      )
    ),
    'Paginator',
    'RequestHandler',
    'Thumbnail',
    'Global'
  );

  public $uses = array(
    'User',
    'Employee',
    'LeaveCredit',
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
    'LawopRequest'
  );

  public function beforeFilter()
  {

    if ($this->name == 'CakeError')
      $this->layout = 'error';

    $serverUrl = $this->serverUrl();
    $currentUser = array();
    $permissionCount = 0;

    // Initialize pending request counts
    $pendingLoyaltyRequests = 0;
    $pendingOfficialTravelRequests = 0;
    $pendingLoanRequests = 0;
    $pendingCompensatoryTimeOffs = 0;
    $pendingPassSlips = 0;
    $pendingLeaveApplications = 0;
    $pendingDtrManualEntryRequests = 0;
    $pendingLeaveCancellationRequests = 0;
    $pendingEmploymentCertificates = 0;
    $pendingEmploymentClearances = 0;
    $pendingLawopRequests = 0;
    $totalPendingRequests = 0;

    if ($this->Session->check('Auth.User.id')) {

      // current user
      $currentUser = $this->User->find('first', array(
        'contain' => array(
          'UserPermission' => array(
            'conditions' => array(
              'UserPermission.visible' => true
            ),
            'Permission'
          ),
          'Role'
        ),
        'conditions' => array(
          'User.id' => $this->Session->read('Auth.User.id')
        )
      ));

      // transform user permission
      if (!empty($currentUser)) {

        foreach ($currentUser['UserPermission'] as $k => $permission) {
          $currentUser['UserPermission'][$k] = $permission['Permission']['module'] .  '/' . $permission['Permission']['action'];
          $permissionCount += 1;
        }

        if ($currentUser['Role']['code'] == 'employee') {
          $employee_id = $currentUser['User']['employeeId'];
          $employee = $this->Employee->find('first', array(
            'contain' => array(
              'PlantillaOffice',
              'PlantillaPosition'
            ),
            'conditions' => array(
              'Employee.visible' => true,
              'Employee.id' => $employee_id
            )
          ));

          if (!isset($currentUser['Employee']) || !is_array($currentUser['Employee'])) {
            $currentUser['Employee'] = array();
          }

          if (!empty($employee) && !empty($employee['Employee'])) {
            $currentUser['Employee']['position'] = properCase(!empty($employee['PlantillaPosition']['name']) ? $employee['PlantillaPosition']['name'] : '');
            $currentUser['Employee']['office'] = properCase(!empty($employee['PlantillaOffice']['name']) ? $employee['PlantillaOffice']['name'] : '');
            $currentUser['Employee']['birthdate'] = !empty($employee['Employee']['date_of_birth']) ? fdate($employee['Employee']['date_of_birth'], 'm/d/Y') : '';
            $currentUser['Employee']['contact_no'] = !empty($employee['Employee']['contact_no']) ? $employee['Employee']['contact_no'] : '';
            $currentUser['Employee']['email'] = !empty($employee['Employee']['personal_email']) ? $employee['Employee']['personal_email'] : '';
            $currentUser['Employee']['employmentStatusId'] = !empty($employee['Employee']['employmentStatusId']) ? $employee['Employee']['employmentStatusId'] : null;
          } else {
            $currentUser['Employee']['position'] = '';
            $currentUser['Employee']['office'] = '';
            $currentUser['Employee']['birthdate'] = '';
            $currentUser['Employee']['contact_no'] = '';
            $currentUser['Employee']['email'] = '';
            $currentUser['Employee']['employmentStatusId'] = null;
          }

          $balances = $this->LeaveCredit->query("
            SELECT 
              IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vl,
              IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_wp),0) - IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as sl 
            FROM 
              leave_credits as LeaveCredit LEFT JOIN 
              leave_credit_computations as LeaveCreditComputation ON LeaveCreditComputation.leave_credit_id = LeaveCredit.id 
            WHERE 
              LeaveCredit.visible = true AND 
              LeaveCredit.employee_id = $employee_id AND 
              LeaveCreditComputation.visible = true
            GROUP BY 
              LeaveCredit.employee_id
          ");

          // Modified: check that $employee exists before accessing nested keys
          if (!empty($employee) && !empty($employee['Employee']['employmentStatusId']) && $employee['Employee']['employmentStatusId'] == 5) {
            $currentUser['Employee']['vl'] = !empty($balances[0][0]['vl']) ? $balances[0][0]['vl'] : 0;
            $currentUser['Employee']['sl'] = !empty($balances[0][0]['sl']) ? $balances[0][0]['sl'] : 0;
            $currentUser['Employee']['slp'] = '';
          } else {
            $currentUser['Employee']['vl'] = 0;
            $currentUser['Employee']['sl'] = 0;
            $currentUser['Employee']['slp'] = '';
          }
        }

        // Count pending requests (only for logged-in users)
        $pendingLoyaltyRequests = $this->LoyaltyRequest->find('count', [
          'conditions' => ['LoyaltyRequest.approve' => 0, 'LoyaltyRequest.visible' => true]
        ]);

        $pendingOfficialTravelRequests = $this->OfficialTravelRequest->find('count', [
          'contain' => ['Employee'],
          'conditions' => [
            'OfficialTravelRequest.approve' => 0,
            'OfficialTravelRequest.visible' => true,
            'Employee.visible' => true
          ]
        ]);

        $pendingLoanRequests = $this->LoanRequest->find('count', [
          'conditions' => [
            'LoanRequest.visible' => true
          ]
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
          'contain' => ['Employee'],
          'conditions' => [
            'DtrManualEntryRequest.approve' => 0,
            'DtrManualEntryRequest.visible' => true,
            'Employee.visible' => true
          ]
        ]);
        $pendingLawopRequests = $this->LawopRequest->find('count', [
          'contain' => ['Employee'],
          'conditions' => [
            'LawopRequest.approve' => 0,
            'LawopRequest.visible' => true,
            'Employee.visible' => true
          ]
        ]);


        $user = $this->Session->read('Auth.User.employeeId');
        // debug($user);

        // if (!empty($user)) {
        //   $leaveCancelData = $this->LeaveCancellationRequest->find('count', [
        //     'conditions' => [
        //       'LeaveCancellationRequest.visible' => true,
        //       'LeaveCancellationRequest.employee_id' => $user,
        //     ]
        //   ]);
        // }

        // debug($leaveCancelData);

        if (!empty($user)) {

          $pendingLeaveCancellationRequests = $this->LeaveCancellationRequest->find('count', [
            'conditions' => ['LeaveCancellationRequest.approve' => 0, 'LeaveCancellationRequest.visible' => true, 'LeaveCancellationRequest.employee_id' => $user]
          ]);
        } else {

          $pendingLeaveCancellationRequests = $this->LeaveCancellationRequest->find('count', [
            'conditions' => ['LeaveCancellationRequest.approve' => 0, 'LeaveCancellationRequest.visible' => true]
          ]);
        }


        // $pendingLeaveCancellationRequests = $this->LeaveCancellationRequest->find('count', [
        //   'conditions' => ['LeaveCancellationRequest.approve' => 0, 'LeaveCancellationRequest.visible' => true]
        // ]);

        $pendingEmploymentCertificates = $this->EmploymentCertificate->find('count', [
          'conditions' => ['EmploymentCertificate.approve' => 0, 'EmploymentCertificate.visible' => true]
        ]);

        $pendingEmploymentClearances = $this->EmploymentClearance->find('count', [
          'conditions' => ['EmploymentClearance.approve' => 0, 'EmploymentClearance.visible' => true]
        ]);

        // Calculate total
        $totalPendingRequests = $pendingLoyaltyRequests + $pendingOfficialTravelRequests +
          $pendingLoanRequests + $pendingCompensatoryTimeOffs +
          $pendingPassSlips + $pendingLeaveApplications +
          $pendingDtrManualEntryRequests + $pendingLeaveCancellationRequests +
          $pendingEmploymentCertificates + $pendingEmploymentClearances + $pendingLawopRequests;
      }
    }

    $this->set(compact(
      'serverUrl',
      'currentUser',
      'permissionCount',
      'pendingLoyaltyRequests',
      'pendingOfficialTravelRequests',
      'pendingLoanRequests',
      'pendingCompensatoryTimeOffs',
      'pendingPassSlips',
      'pendingLeaveApplications',
      'pendingDtrManualEntryRequests',
      'pendingLeaveCancellationRequests',
      'pendingEmploymentCertificates',
      'pendingEmploymentClearances',
      'totalPendingRequests',
      'pendingLawopRequests'
    ));
  }

  public function serverUrl()
  {
    // check secure connection
    $secureConnection = false;
    if (isset($_SERVER['HTTPS']))
      if ($_SERVER['HTTPS'] == "on")
        $secureConnection = true;

    $secureConnection = $secureConnection ? 'https' : 'http';
    $server = $secureConnection . '://' . $_SERVER['SERVER_NAME'] . $this->base . '/';

    return $server;
  }

  public function fDate($str)
  {
    if (!empty($str))
      return date('m/d/Y', strtotime($str));
    else
      return null;
  }

  public function mDate($str)
  {
    if (!empty($str))
      return date('Y-m-d', strtotime($str));
    else
      return null;
  }

  public function rrmdir($dir)
  {
    if (is_dir($dir)) {
      $objects = scandir($dir);
      foreach ($objects as $object) {
        if ($object != "." && $object != "..") {
          if (filetype($dir . "/" . $object) == "dir")
            $this->rrmdir($dir . "/" . $object);
          else
            unlink($dir . "/" . $object);
        }
      }
      reset($objects);
      rmdir($dir);
    }
  }
}
