<?php

App::uses('CakeEmail', 'Network/Email');

use PHPMailer\PHPMailer\PHPMailer;

use PHPMailer\PHPMailer\SMTP;

use PHPMailer\PHPMailer\Exception;

include 'PHPMailer/Exception.php';

include 'PHPMailer/PHPMailer.php';

include 'PHPMailer/SMTP.php';

class LeaveApplicationsController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'LeaveApplication',

    'LeaveCredit',

    'LeaveCreditComputation',

    'Employee',

    'PlantillaOffice',

    'User',

    'UserLog',

    'LeaveApplicationCaregiver'

  );

  public function index()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['employeeId'] = '';

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $conditions['employeeId'] = "AND LeaveApplication.employee_id = '$employeeId'";

    $conditions['search'] = '';

    if ($this->Session->read('Auth.User.roleId') == '12') {

      $employee = $this->Employee->findById($this->Session->read('Auth.User.employeeId'));

      $employeeId = $employee['Employee']['id'];

      $office = $this->PlantillaOffice->query("

        SELECT 

          PlantillaOffice.id

        FROM 

          plantilla_offices as PlantillaOffice

        WHERE 

          PlantillaOffice.visible = true AND 

          (PlantillaOffice.approver_id = $employeeId OR PlantillaOffice.confirmee_id = $employeeId OR PlantillaOffice.certify_id = $employeeId)

        LIMIT 

          1

      ");

      $officeId = @$office[0]['PlantillaOffice']['id'];

      if (!is_null($officeId)) {

        $conditions['roles'] = "AND Employee.officeId = $officeId";
      }
    }

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search=' . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND LeaveApplication.date_filed = '$date'";

      $conditionsPrint .= '&date=' . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LeaveApplication.date_filed >= '$start' AND LeaveApplication.date_filed <= '$end'";

      $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionPrint .= '&position_id=' . $position_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionPrint .= '&office_id=' . $office_id;
    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND LeaveApplication.approve = $status";

      $conditionsPrint .= '&status=' . $this->request->query['status'];
    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];

      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND LeaveApplication.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee=' . $per_employee;
    }

    $this->paginate = array('LeaveApplication' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('LeaveApplication');

    // var_dump($tmpData);

    //transform data

    $leave_application = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $leave_application[] = array(

          'id'             => $data['LeaveApplication']['id'],

          'refference'     => $data['LeaveApplication']['reference'],

          'name'           => $data['LeaveApplication']['employee_name'],

          'emp_num'        => $data['LeaveApplication']['emp_num'],

          'contact'        => $data['LeaveApplication']['contact'],

          'reason'         => $data['LeaveApplication']['reason'],

          'status'         => @$data['LeaveApplication']['approve'],

          'other_reason'   => $data['LeaveApplication']['other_reason'],

          'designation'        => $data['Employee']['designation'],

          'position_name'      => $data['PlantillaPosition']['name'],

          'office_name'        => $data['PlantillaOffice']['name'],

          'date_filed'     => date('m/d/Y', strtotime($data['LeaveApplication']['date_filed'])),

          'date_from'      => date('m/d/Y', strtotime($data['LeaveApplication']['date_from'])),

          'date_to'        => date('m/d/Y', strtotime($data['LeaveApplication']['date_to']))

        );
      }
    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $leave_application,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['LeaveApplication']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {
    $leaveapplication = $this->request->data['LeaveApplication'];

    $leaveapplication['employee_id'] = isset($leaveapplication['employee_id']) ? $leaveapplication['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $leaveapplication['date_filed'] = isset($leaveapplication['date_filed']) ? date('Y-m-d', strtotime($this->request->data['LeaveApplication']['date_filed'])) : null;

    $leaveapplication['date_from'] = isset($leaveapplication['date_from']) ? date('Y-m-d', strtotime($this->request->data['LeaveApplication']['date_from'])) : null;

    $leaveapplication['date_to'] = isset($leaveapplication['date_to']) ? date('Y-m-d', strtotime($this->request->data['LeaveApplication']['date_to'])) : null;

    $leaveapplication['date_halfday'] = isset($leaveapplication['date_halfday']) ? date('Y-m-d', strtotime($this->request->data['LeaveApplication']['date_halfday'])) : null;



    // ensure a new record is created
    $this->LeaveApplication->create();

    // Save uploaded attachment (if provided via multipart upload)
    if (!empty($_FILES) && isset($_FILES['leave_attachment']) && $_FILES['leave_attachment']['error'] == UPLOAD_ERR_OK) {
      $uploadDir = WWW_ROOT . 'uploads' . DS . 'leave_attachments' . DS;
      if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
      }
      $tmpName = $_FILES['leave_attachment']['tmp_name'];
      $origName = basename($_FILES['leave_attachment']['name']);
      $ext = pathinfo($origName, PATHINFO_EXTENSION);
      $safeBase = date('YmdHis') . '_' . mt_rand(1000, 9999);
      $newName = $safeBase . ($ext ? '.' . $ext : '');
      $destPath = $uploadDir . $newName;
      if (move_uploaded_file($tmpName, $destPath)) {
        // store web-accessible relative path in the DB field 'attachment'
        $leaveapplication['attachment'] = 'uploads/leave_attachments/' . $newName;
      }
    } else {
      // If frontend provided only filename in payload, ensure key exists
      if (!isset($leaveapplication['attachment'])) {
        $leaveapplication['attachment'] = null;
      }
    }

    if ($this->LeaveApplication->save($leaveapplication)) {

      $leave_id = $this->LeaveApplication->getLastInsertId();

      $caregiver = isset($leaveapplication['caregiver']) ? $leaveapplication['caregiver'] : null;

      if (!empty($caregiver)) {

        $this->LeaveApplicationCaregiver->create();

        $caregiver['leave_application_id'] = $leave_id;

        $this->LeaveApplicationCaregiver->save($caregiver);
      }


      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($leaveapplication['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $confirmee = $this->Employee->getEmployee($office['PlantillaOffice']['certify_id']);

          $approver = $this->Employee->getEmployee($office['PlantillaOffice']['approver_id']);

          // Check if both approver and confirmee exist before proceeding
          $signatoryIds = array();

          if (isset($approver['Employee']['id']) && !empty($approver['Employee']['id'])) {
            $signatoryIds[] = $approver['Employee']['id'];
          }

          if (isset($confirmee['Employee']['id']) && !empty($confirmee['Employee']['id'])) {
            $signatoryIds[] = $confirmee['Employee']['id'];
          }

          // Only proceed if we have at least one signatory
          if (!empty($signatoryIds)) {
            $signatories = $this->Employee->find('all', array(
              'conditions' => array(
                'Employee.visible' => true,
                'Employee.id' => $signatoryIds,
              ),
              'fields' => array(
                'personal_email',
                'proper_name'
              )
            ));

            if (!empty($signatories)) {

              foreach ($signatories as $signatory) {

                $name = $signatory['Employee']['proper_name'];
                $email = 'laurence@mycreativepanda.ph';

                if (isset($email) && !empty($email)) {

                  $mail = new PHPMailer(true);

                  try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'mycreativepandaii@gmail.com';
                    $mail->Password   = 'tkoahowwnzuzqczy';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    $mail->setFrom('your-email@example.com', 'EHRMIS');
                    $mail->addAddress($email, $name);

                    $mail->isHTML(true);
                    $mail->Subject = 'Leave Application - For Endorsement';

                    $_SESSION['name'] = @$name;
                    $_SESSION['reference'] = @$leaveapplication['reference'];
                    $_SESSION['emp_num'] = @$leaveapplication['emp_num'];
                    $_SESSION['employee_name'] = @$leaveapplication['employee_name'];
                    $_SESSION['id'] = $this->LeaveApplication->getLastInsertId();

                    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                    $host = $_SERVER['HTTP_HOST'];
                    $base_url = $protocol . "://" . $host;
                    $url = $base_url . '/#/';
                    $logo = $base_url . '/assets/img/libi.png';

                    $htmlBody = '
                      <!DOCTYPE html>
                      <html>
                      <head>
                          <title> LEAVE APPLICATION - FOR ENDORSEMENT </title>
                      </head>
                      <body>
                          <h4>Hello there Mr/Mrs <strong>' . $_SESSION['name'] . '</strong>, </h4>
                          <h5>You have a new leave application for endorsement.</h5>
                          <table width="100%" style="border: 3px solid #ffe6f2; border-radius: 20px;">
                              <tr>
                                  <td style="text-align: center;">
                                      <center><img src="' . $logo . '" height="200" width="250"></center>
                                  </td>
                              </tr>
                              <tr>
                                  <td><center><h1 style="background-color:#ffe6f2; color:black;font-family: Poppins;">Leave Application</h1></center></td>
                              </tr>
                              <tr>
                                  <td style="font-family:Poppins; text-align: left;"><strong>REFERENCE NO. :</strong><i> ' . $_SESSION['reference'] . ' </i></td>
                              </tr>
                              <tr>
                                  <td style="font-family:Poppins; text-align: left;"><strong>EMPLOYEE NUMBER :</strong><i> ' . $_SESSION['emp_num'] . ' </i></td>
                              </tr>
                              <tr>
                                  <td style="font-family:Poppins; text-align: left;"><strong>EMPLOYEE NAME :</strong><i> ' . $_SESSION['employee_name'] . ' </i></td>
                              </tr>
                              <tr>
                                  <td style="font-family:Poppins; text-align: left;"><strong>STATUS :</strong><i> FOR ENDORSEMENT </i></td>
                              </tr>
                              <tr>
                                  <td style="text-align: center;font-family:Poppins;">
                                      <center>
                                          <a href="' . $url . 'admin-leave-application/view/' . $_SESSION['id'] . '" target="_blank" 
                                              style="padding: 8px 12px; background-color: #038C8C; border-radius: 2px; font-family: Helvetica, Arial, sans-serif; 
                                              font-size: 14px; color:white; text-decoration: none; font-weight:bold; display: inline-block;">
                                              Click Here
                                          </a>
                                      </center>
                                  </td>
                              </tr>
                          </table>
                      </body>
                      </html>';

                    $mail->Body = $htmlBody;
                    $mail->AltBody = strip_tags($htmlBody);

                    $mail->send();
                  } catch (Exception $e) {
                    // Optionally log the error
                  }
                }
              }
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(
        'ok'  => true,
        'msg' => 'Leave Application has been saved.',
      );

      $this->loadModel('UserLog');
      $this->UserLog->addLogs('Self Leave Application', 'Add', $leaveapplication['reference']);
    } else {

      $errors = array();
      if (!empty($this->LeaveApplication->validationErrors)) {
        $errors = $this->LeaveApplication->validationErrors;
      }

      $response = array(
        'ok'  => false,
        'msg' => 'Leave Application cannot be saved.',
        'errors' => $errors,
        'data' => $leaveapplication
      );
    }

    $this->set(array(
      'response'   => $response,
      '_serialize' => 'response'
    ));
  }
  public function view($id = null)
  {

    $data = $this->LeaveApplication->find('first', array(

      'contain'    => array(

        'Employee' => array(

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

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'LeaveApplication.id'    => $id,

        'LeaveApplication.visible' => true,

      )

    ));


    $data['LeaveApplication']['caregiver'] = Set::extract('LeaveApplicationCaregiver', $this->LeaveApplicationCaregiver->find('first', array(

      'conditions' => array(

        'LeaveApplicationCaregiver.leave_application_id' => $id,

        'LeaveApplicationCaregiver.visible' => true,

      )
    )));

    $half_day = $data['LeaveApplication']['half_day'];
    $data['LeaveApplication']['half_day'] = ($half_day == 1) ? "1/2" : "";

    $data['LeaveApplication']['date_filed'] = !is_null($data['LeaveApplication']['date_filed']) ? date('m/d/Y', strtotime($data['LeaveApplication']['date_filed'])) : null;

    $data['LeaveApplication']['date_from'] = !is_null($data['LeaveApplication']['date_from']) ? date('m/d/Y', strtotime($data['LeaveApplication']['date_from'])) : null;

    $data['LeaveApplication']['date_to'] = !is_null($data['LeaveApplication']['date_to']) ? date('m/d/Y', strtotime($data['LeaveApplication']['date_to'])) : null;

    $data['LeaveApplication']['date_halfday'] = !is_null($data['LeaveApplication']['date_halfday']) ? date('m/d/Y', strtotime($data['LeaveApplication']['date_halfday'])) : null;

    $data['LeaveApplication']['approved_by_name'] = '';

    if (isset($data['LeaveApplication']['approved_by_id'])) {

      $user = $this->User->findById($data['LeaveApplication']['approved_by_id']);

      $data['LeaveApplication']['approved_by_name'] = @$user['User']['name'];
    }

    $data['LeaveApplication']['disapproved_by_name'] = '';

    if (isset($data['LeaveApplication']['disapproved_by_id']) && $data['LeaveApplication']['approve'] == 2) {

      $user = $this->User->findById($data['LeaveApplication']['disapproved_by_id']);

      $data['LeaveApplication']['disapproved_by_name'] = @$user['User']['name'];
    }

    $data['LeaveApplication']['cancelled_by_name'] = '';

    if (isset($data['LeaveApplication']['cancelled_by_id']) && $data['LeaveApplication']['approve'] == 3) {

      $user = $this->User->findById($data['LeaveApplication']['cancelled_by_id']);

      $data['LeaveApplication']['cancelled_by_name'] = @$user['User']['name'];
    }

    $data['LeaveApplication']['certify_by_name'] = '';

    if (isset($data['LeaveApplication']['certify_by_id'])) {

      $user = $this->User->findById($data['LeaveApplication']['certify_by_id']);

      $data['LeaveApplication']['certify_by_name'] = @$user['User']['name'];
    }

    $data['LeaveApplication']['confirmed_by_name'] = '';

    if (isset($data['LeaveApplication']['confirmed_by_id'])) {

      $user = $this->User->findById($data['LeaveApplication']['confirmed_by_id']);

      $data['LeaveApplication']['confirmed_by_name'] = @$user['User']['name'];
    }

    if (!empty($data['LeaveApplication']['attachment'])) {
      $attachment = trim($data['LeaveApplication']['attachment'], "/\\ ");
      $basename = basename($attachment);
      $data['LeaveApplication']['attachment'] = 'uploads/leave_attachments/' . $basename;
      $data['LeaveApplication']['attachment_url'] = 'uploads/leave_attachments/' . $basename;
      $data['LeaveApplication']['attachment_name'] = $basename;
    }

    // debug($data);
    // die;

    $current_leave_computation = $this->LeaveCreditComputation->find('first', array(
      'conditions' => array(
        'LeaveCreditComputation.leave_id' => $id,
        'LeaveCreditComputation.visible' => true,
      )
    ));

    $exclude_current_leave = empty($current_leave_computation);

    $leave_balance_join = "AND LeaveCreditComputation.visible = true";

    if ($exclude_current_leave) {
      $leave_balance_join .= " AND (LeaveCreditComputation.leave_id IS NULL OR LeaveCreditComputation.leave_id != {$id})";
    }

    $leave_balance = $this->LeaveCredit->query("SELECT
        IFNULL(SUM(LeaveCreditComputation.vl_earned),0) as vacation_earned,
        IFNULL(SUM(LeaveCreditComputation.sl_earned),0) as sick_earned,
        IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vacation_balance,
        IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_wp),0) - IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as sick_balance
      FROM
        leave_credits as LeaveCredit LEFT JOIN
        leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id {$leave_balance_join}
      WHERE
        LeaveCredit.visible = true AND
        LeaveCredit.employee_id = {$data['LeaveApplication']['employee_id']}
      GROUP BY
        LeaveCredit.employee_id");

    $no_of_days = ($data['LeaveApplication']['half_day'] == 1) ? ($data['LeaveApplication']['no_of_days'] - 0.5) : $data['LeaveApplication']['no_of_days'];
    $vacation_less = isset($data['LeaveApplication']['vacation_less']) ? floatval($data['LeaveApplication']['vacation_less']) : null;
    $sick_less = isset($data['LeaveApplication']['sick_less']) ? floatval($data['LeaveApplication']['sick_less']) : null;

    if ($vacation_less === null && $sick_less === null) {
      if (isset($data['LeaveApplication']['reason_id'])) {
        if ($data['LeaveApplication']['reason_id'] == 1 || $data['LeaveApplication']['reason_id'] == 2) {
          $vacation_less = $no_of_days;
        } else if ($data['LeaveApplication']['reason_id'] == 3) {
          $sick_less = $no_of_days;
        }
      }
    }

    if ($vacation_less === null) {
      $vacation_less = 0;
    }
    if ($sick_less === null) {
      $sick_less = 0;
    }

    // If a leave computation already exists for this application, use the deduction values from
    // that ledger entry to keep "Less this application" accurate in the view.
    if (!empty($current_leave_computation)) {
      $computed_vacation_less = floatval(@$current_leave_computation['LeaveCreditComputation']['vl_wp']) + floatval(@$current_leave_computation['LeaveCreditComputation']['vl_wop']);
      $computed_sick_less = floatval(@$current_leave_computation['LeaveCreditComputation']['sl_wp']) + floatval(@$current_leave_computation['LeaveCreditComputation']['sl_wop']);

      if ($vacation_less === 0 && $computed_vacation_less > 0) {
        $vacation_less = $computed_vacation_less;
      }
      if ($sick_less === 0 && $computed_sick_less > 0) {
        $sick_less = $computed_sick_less;
      }
    }

    $earned_vacation = isset($leave_balance[0][0]['vacation_earned']) ? floatval($leave_balance[0][0]['vacation_earned']) : 0;
    $earned_sick = isset($leave_balance[0][0]['sick_earned']) ? floatval($leave_balance[0][0]['sick_earned']) : 0;
    $current_vacation_balance = isset($leave_balance[0][0]['vacation_balance']) ? floatval($leave_balance[0][0]['vacation_balance']) : 0;
    $current_sick_balance = isset($leave_balance[0][0]['sick_balance']) ? floatval($leave_balance[0][0]['sick_balance']) : 0;

    // Display current ledger balances in the form's Total Earned fields.
    // When the current application already has a computation row, the ledger balance already
    // includes the deduction. Add it back so the table still shows the pre-deduction earned total.
    if ($exclude_current_leave) {
      $display_vacation_earned = $current_vacation_balance;
      $display_sick_earned = $current_sick_balance;
      $display_vacation_balance = $current_vacation_balance - $vacation_less;
      $display_sick_balance = $current_sick_balance - $sick_less;
    } else {
      $display_vacation_earned = $current_vacation_balance + $vacation_less;
      $display_sick_earned = $current_sick_balance + $sick_less;
      $display_vacation_balance = $current_vacation_balance;
      $display_sick_balance = $current_sick_balance;
    }

    $data['Leave'] = array(
      'id'               => $data['LeaveApplication']['id'],
      'date_filed'       => $data['LeaveApplication']['date_filed'],
      'vacation_earned'  => $display_vacation_earned,
      'sick_earned'      => $display_sick_earned,
      'vacation_less'    => $vacation_less,
      'sick_less'        => $sick_less,
      'vacation_balance' => $display_vacation_balance,
      'sick_balance'     => $display_sick_balance,
    );

    $data['LeaveApplication']['vacation_earned'] = $display_vacation_earned;
    $data['LeaveApplication']['sick_earned'] = $display_sick_earned;
    $data['LeaveApplication']['vacation_less'] = $vacation_less;
    $data['LeaveApplication']['sick_less'] = $sick_less;
    $data['LeaveApplication']['vacation_balance'] = $display_vacation_balance;
    $data['LeaveApplication']['sick_balance'] = $display_sick_balance;

    // debug($data);
    // die;

    $response = array(

      'ok'    =>  true,

      'msg'   =>  'view',

      'data'  =>  $data,

    );


    $this->set(array(

      'response'  =>  $response,

      '_serialize' =>  'response'

    ));
  }

  public function edit($id = null)
  {

    $leaveapplication = $this->request->data['LeaveApplication'];

    $leaveapplication['employee_id'] = isset($leaveapplication['employee_id']) ? $leaveapplication['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $leaveapplication['date_filed'] = isset($leaveapplication['date_filed']) ? date('Y-m-d', strtotime($this->request->data['LeaveApplication']['date_filed'])) : null;

    $leaveapplication['date_from'] = isset($leaveapplication['date_from']) ? date('Y-m-d', strtotime($this->request->data['LeaveApplication']['date_from'])) : null;

    $leaveapplication['date_to'] = isset($leaveapplication['date_to']) ? date('Y-m-d', strtotime($this->request->data['LeaveApplication']['date_to'])) : null;

    $leaveapplication['date_halfday'] = isset($leaveapplication['date_halfday']) ? date('Y-m-d', strtotime($this->request->data['LeaveApplication']['date_halfday'])) : null;

    $leaveapplication['approved_by_id'] = NULL;

    $leaveapplication['disapproved_by_id'] = NULL;

    $leaveapplication['cancelled_by_id'] = NULL;

    $leaveapplication['approve'] = 0;

    if ($this->LeaveApplication->save($leaveapplication)) {




      $this->LeaveApplicationCaregiver->updateAll(

        array('LeaveApplicationCaregiver.visible' => 0),

        array('LeaveApplicationCaregiver.leave_application_id' => $id)

      );

      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.leave_credit_id' => $id)

      );

      $leave_id = $this->LeaveApplication->getLastInsertId();

      $caregiver = isset($leaveapplication['caregiver']) ? $leaveapplication['caregiver'] : null;

      if (!empty($caregiver)) {

        $this->LeaveApplicationCaregiver->create();

        $caregiver['leave_application_id'] = $leave_id;

        $this->LeaveApplicationCaregiver->save($caregiver);
      }

      $response = array(

        'ok'  => true,

        'msg' => 'Leave Application has been updated.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Self Leave Application', 'Add', $leaveapplication['reference']);
    } else {

      $response = array(

        'ok' => false,

        'msg' => 'Leave Application cannot be updated!',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize' =>  'response'

    ));
  }

  public function delete($id = null)
  {

    $main = $this->LeaveApplication->findById($id);

    if ($this->LeaveApplication->hide($id)) {

      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.leave_id' => $id)

      );

      $response = array(

        'ok' => true,

        'msg' => 'Leave Application has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Application', 'Delete', @$main['LeaveApplication']['reference']);
    } else {

      $response = array(

        'ok' => false,

        'msg' => 'not deleted!',

        'data' => $id,

      );
    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize' =>  'response'

    ));
  }

  public function api_certify($id = null)
  {

    $app = $this->LeaveApplication->findById($id);

    $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['half_day'] = $app['LeaveApplication']['half_day'];

    $data['approve'] = 4;

    $data['certify_by_id'] = $this->Session->read('Auth.User.id');

    // Persist endorse form values if provided so the application record reflects the user's edits
    $data['vacation_earned'] = isset($this->request->data['vacation_earned']) ? floatval($this->request->data['vacation_earned']) : (isset($app['LeaveApplication']['vacation_earned']) ? floatval($app['LeaveApplication']['vacation_earned']) : 0);
    $data['sick_earned'] = isset($this->request->data['sick_earned']) ? floatval($this->request->data['sick_earned']) : (isset($app['LeaveApplication']['sick_earned']) ? floatval($app['LeaveApplication']['sick_earned']) : 0);
    $data['vacation_less'] = isset($this->request->data['vacation_less']) ? floatval($this->request->data['vacation_less']) : (isset($app['LeaveApplication']['vacation_less']) ? floatval($app['LeaveApplication']['vacation_less']) : 0);
    $data['sick_less'] = isset($this->request->data['sick_less']) ? floatval($this->request->data['sick_less']) : (isset($app['LeaveApplication']['sick_less']) ? floatval($app['LeaveApplication']['sick_less']) : 0);
    $data['vacation_balance'] = isset($this->request->data['vacation_balance']) ? floatval($this->request->data['vacation_balance']) : (isset($app['LeaveApplication']['vacation_balance']) ? floatval($app['LeaveApplication']['vacation_balance']) : 0);
    $data['sick_balance'] = isset($this->request->data['sick_balance']) ? floatval($this->request->data['sick_balance']) : (isset($app['LeaveApplication']['sick_balance']) ? floatval($app['LeaveApplication']['sick_balance']) : 0);

    $this->LeaveApplication->create();

    if ($this->LeaveApplication->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['LeaveApplication']['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $confirmee = $this->Employee->getEmployee($office['PlantillaOffice']['approver_id']);

          if (isset($confirmee)) {

            $name = $confirmee['Employee']['proper_name'] ?? 'Unknown Employee';

            $email = $confirmee['Employee']['personal_email'] ?? '';
             
            if (isset($email)) {

              if ($email != '') {

                $Email = new CakeEmail();

                $Email->emailFormat('html');

                $Email->template('leave-application-approve', 'mytemplate');

                $_SESSION['name'] = @$name;

                $_SESSION['reference'] = @$app['LeaveApplication']['reference'];

                $_SESSION['emp_num'] = @$app['LeaveApplication']['emp_num'];

                $_SESSION['employee_name'] = @$app['LeaveApplication']['employee_name'];

                $_SESSION['id'] = $id;

                $Email->to($email, $name);

                $Email->subject('Leave Application');

                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                $Email->send();
              }
            }
          }
        }
      }

      //EMAIL VERIFICATION

      // Include computation debug info to help trace deductions
      $computation_result = isset($computation) ? $computation : null;
      $computation_saved = false;
      if (isset($existing) && !empty($existing)) {
        // if existing was present and we saved/updated above, assume saved when $hasDeduction true
        $computation_saved = !empty($hasDeduction);
      } else if (isset($leave_credit) && !empty($leave_credit)) {
        $computation_saved = !empty($hasDeduction);
      }

      $response = array(
        'ok'   => true,
        'data' => $data,
        'msg'  => 'Application has been endorsed.',
        'computation' => $computation_result,
        'computation_saved' => $computation_saved,
        'leave_credit' => isset($leave_credit) ? $leave_credit : null,
        'existing_computation' => isset($existing) ? $existing : null
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Application', 'Certify', @$app['LeaveApplication']['reference']);

      //====== LEAVE CREDIT DEDUCTION LOGIC ======
      // SYSTEM LOGIC: When a leave application is certified (endorsed), immediately create a ledger entry 
      // that deducts the leave days from the employee's leave credit balance.
      // 
      // STEP 1: Fetch the employee's active leave credit record from the database.
      // STEP 2: Calculate the number of days being deducted (accounting for half-day leaves).
      // STEP 3: Check if a computation entry already exists for this leave_id.
      //         (This prevents duplicate deductions if the same leave is processed multiple times.)
      // STEP 4: If no existing computation, create a new LeaveCreditComputation row based on leave reason:
      //         - Reason 1 or 2 (VL with Pay):     deduct from 'vl_wp'
      //         - Reason 3 (SL with Pay):          deduct from 'sl_wp'
      //         - Reason 17 (VL without Pay):      deduct from 'vl_wop'
      //         - Reason 6 (Special Leave):        deduct from 'spl_wp'
      //
      // RESULT: The ledger entry reduces the employee's leave balance. When the form reloads or 
      //         the view() method is called, the computed balance = earned - sum(deductions).
      //
      // EXAMPLE: ABASOLA, JENICA RUTH B.
      //         Earned VL: 9.865 days
      //         Application deduction: 2 days
      //         After certification: Ledger shows -2 days, Balance = 9.865 - 2 = 7.865 days

      // $leave_credit = $this->LeaveCredit->find('first', array(
      //   'conditions' => array(
      //     'LeaveCredit.employee_id' => $app['LeaveApplication']['employee_id'],
      //     'LeaveCredit.visible' => true
      //   )
      // ));

      // // If there is no LeaveCredit record for this employee, create a default one
      // if (empty($leave_credit)) {
      //   $this->LeaveCredit->create();
      //   $defaultLeaveCredit = array(
      //     'employee_id' => $app['LeaveApplication']['employee_id'],
      //     'date' => date('Y-m-d'),
      //     'visible' => true
      //   );
      //   $this->LeaveCredit->save($defaultLeaveCredit);
      //   $leave_credit = $this->LeaveCredit->findById($this->LeaveCredit->id);
      // }


      // // Days requested in application (original value)
      // $no_of_days = $app['LeaveApplication']['half_day'] == 1 ? ($app['LeaveApplication']['no_of_days'] - 0.5) : $app['LeaveApplication']['no_of_days'];

      // // Use request values only when they are not blank. If the endorser leaves the field empty,
      // // fallback to application values or to the full number of days requested.
      // $request_vacation_less = isset($this->request->data['vacation_less']) && trim((string)$this->request->data['vacation_less']) !== '' ? floatval($this->request->data['vacation_less']) : null;
      // $request_sick_less = isset($this->request->data['sick_less']) && trim((string)$this->request->data['sick_less']) !== '' ? floatval($this->request->data['sick_less']) : null;
      // $app_vacation_less = isset($app['LeaveApplication']['vacation_less']) && trim((string)$app['LeaveApplication']['vacation_less']) !== '' ? floatval($app['LeaveApplication']['vacation_less']) : null;
      // $app_sick_less = isset($app['LeaveApplication']['sick_less']) && trim((string)$app['LeaveApplication']['sick_less']) !== '' ? floatval($app['LeaveApplication']['sick_less']) : null;

      // $deduct_vacation = $request_vacation_less !== null ? $request_vacation_less : ($app_vacation_less !== null ? $app_vacation_less : $no_of_days);
      // $deduct_sick = $request_sick_less !== null ? $request_sick_less : ($app_sick_less !== null ? $app_sick_less : $no_of_days);

      // if (!empty($leave_credit)) {
      //   // Check if a computation entry already exists for this leave_id to prevent duplicate deductions
      //   $existing = $this->LeaveCreditComputation->find('first', array(
      //     'conditions' => array(
      //       'LeaveCreditComputation.leave_id' => $id,
      //       'LeaveCreditComputation.visible' => true,
      //     )
      //   ));

      //   $computation = array(
      //     'leave_credit_id' => @$leave_credit['LeaveCredit']['id'],
      //     'period'          => date('Y-m-d'),
      //     'particulars'     => 'LEAVE APPLICATION - ' . $app['LeaveApplication']['reference'],
      //     'vl_wp'           => 0,
      //     'vl_wop'          => 0,
      //     'sl_wp'           => 0,
      //     'spl_wp'          => 0,
      //     'leave_id'        => $id,
      //     'visible'         => true
      //   );

      //   if ($app['LeaveApplication']['reason_id'] == 1 || $app['LeaveApplication']['reason_id'] == 2) {
      //     $computation['vl_wp'] = $deduct_vacation;
      //   } else if ($app['LeaveApplication']['reason_id'] == 3) {
      //     $computation['sl_wp'] = $deduct_sick;
      //   } else if ($app['LeaveApplication']['reason_id'] == 17) {
      //     $computation['vl_wop'] = $deduct_vacation;
      //   } else if ($app['LeaveApplication']['reason_id'] == 6) {
      //     $computation['spl_wp'] = $deduct_vacation;
      //   }

      //   $deduct_vl = floatval(@$computation['vl_wp']);
      //   $deduct_sl = floatval(@$computation['sl_wp']);
      //   $deduct_vl_wop = floatval(@$computation['vl_wop']);
      //   $deduct_spl = floatval(@$computation['spl_wp']);
      //   $hasDeduction = ($deduct_vl > 0 || $deduct_sl > 0 || $deduct_vl_wop > 0 || $deduct_spl > 0);

      //   if (!empty($existing)) {
      //     $computation['id'] = $existing['LeaveCreditComputation']['id'];
      //     $this->LeaveCreditComputation->save($computation);
      //   } else {
      //     // If no computation row exists, create one so the application deduction
      //     // is recorded in the ledger even when the computed deduction was 0.
      //     $this->LeaveCreditComputation->create();
      //     $this->LeaveCreditComputation->save($computation);
      //   }
      // }
      // //====== END LEAVE CREDIT DEDUCTION LOGIC ======

      // // Recompute authoritative balances from ledger and update application
      // $updated_balances = null;
      // $leave_balance = $this->LeaveCredit->query("SELECT
      //     IFNULL(SUM(LeaveCreditComputation.vl_earned),0) as vacation_earned,
      //     IFNULL(SUM(LeaveCreditComputation.sl_earned),0) as sick_earned,
      //     IFNULL(SUM(LeaveCreditComputation.vl_earned),0) - IFNULL(SUM(LeaveCreditComputation.vl_wp),0) - IFNULL(SUM(LeaveCreditComputation.vl_wop),0) as vacation_balance,
      //     IFNULL(SUM(LeaveCreditComputation.sl_earned),0) - IFNULL(SUM(LeaveCreditComputation.sl_wp),0) - IFNULL(SUM(LeaveCreditComputation.sl_wop),0) as sick_balance
      //   FROM
      //     leave_credits as LeaveCredit LEFT JOIN
      //     leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id AND LeaveCreditComputation.visible = true
      //   WHERE
      //     LeaveCredit.visible = true AND
      //     LeaveCredit.employee_id = {$app['LeaveApplication']['employee_id']}
      //   GROUP BY
      //     LeaveCredit.employee_id");

      // if (!empty($leave_balance)) {
      //   $updated_balances = array(
      //     'vacation_earned' => floatval($leave_balance[0][0]['vacation_earned']),
      //     'sick_earned' => floatval($leave_balance[0][0]['sick_earned']),
      //     'vacation_balance' => floatval($leave_balance[0][0]['vacation_balance']),
      //     'sick_balance' => floatval($leave_balance[0][0]['sick_balance'])
      //   );

      //   // Update LeaveApplication authoritative fields
      //   $this->LeaveApplication->save(array(
      //     'id' => $id,
      //     'vacation_earned' => $updated_balances['vacation_earned'],
      //     'sick_earned' => $updated_balances['sick_earned'],
      //     'vacation_balance' => $updated_balances['vacation_balance'],
      //     'sick_balance' => $updated_balances['sick_balance']
      //   ));
      // }

      // // Attach updated balances to response
      // if (isset($response) && is_array($response)) {
      //   $response['updated_balances'] = $updated_balances;
      // }


      $leave_credit = $this->LeaveCredit->find('first', array(
    'conditions' => array(
        'LeaveCredit.employee_id' => $app['LeaveApplication']['employee_id'],
        'LeaveCredit.visible' => true
    )
));

if (empty($leave_credit)) {
    $this->LeaveCredit->create();
    $defaultLeaveCredit = array(
        'employee_id' => $app['LeaveApplication']['employee_id'],
        'date' => date('Y-m-d'),
        'visible' => true
    );
    $this->LeaveCredit->save($defaultLeaveCredit);
    $leave_credit = $this->LeaveCredit->findById($this->LeaveCredit->id);
}

// 1. DEDUCTION CALCULATIONS
$no_of_days = $app['LeaveApplication']['half_day'] == 1 ? ($app['LeaveApplication']['no_of_days'] - 0.5) : $app['LeaveApplication']['no_of_days'];

// Extract inputs entered in the UI text/number fields
$request_vacation_less = isset($this->request->data['vacation_less']) && trim((string)$this->request->data['vacation_less']) !== '' ? floatval($this->request->data['vacation_less']) : null;
$request_sick_less     = isset($this->request->data['sick_less']) && trim((string)$this->request->data['sick_less']) !== '' ? floatval($this->request->data['sick_less']) : null;

$app_vacation_less     = isset($app['LeaveApplication']['vacation_less']) && trim((string)$app['LeaveApplication']['vacation_less']) !== '' ? floatval($app['LeaveApplication']['vacation_less']) : null;
$app_sick_less         = isset($app['LeaveApplication']['sick_less']) && trim((string)$app['LeaveApplication']['sick_less']) !== '' ? floatval($app['LeaveApplication']['sick_less']) : null;

// Determine absolute variables to record
$deduct_vacation       = $request_vacation_less !== null ? $request_vacation_less : ($app_vacation_less !== null ? $app_vacation_less : 0);
$deduct_sick           = $request_sick_less !== null ? $request_sick_less : ($app_sick_less !== null ? $app_sick_less : 0);

if (!empty($leave_credit)) {
    $existing = $this->LeaveCreditComputation->find('first', array(
        'conditions' => array(
            'LeaveCreditComputation.leave_id' => $id,
            'LeaveCreditComputation.visible' => true,
        )
    ));

    // FIX: Map values directly from your input boxes so both columns update together
    $computation = array(
        'leave_credit_id' => @$leave_credit['LeaveCredit']['id'],
        'period'          => date('Y-m-d'),
        'particulars'     => 'LEAVE APPLICATION - ' . $app['LeaveApplication']['reference'],
        'vl_wp'           => $deduct_vacation,  // Captures Vacation Leave column change
        'sl_wp'           => $deduct_sick,      // Captures Sick Leave column change
        'vl_wop'          => 0,
        'sl_wop'          => 0, 
        'spl_wp'          => 0,
        'leave_id'        => $id,
        'visible'         => true
    );

    // Keep special secondary classification codes only if necessary
    if ($app['LeaveApplication']['reason_id'] == 17) {
        $computation['vl_wop'] = $deduct_vacation;
        $computation['vl_wp'] = 0;
    } else if ($app['LeaveApplication']['reason_id'] == 6) {
        $computation['spl_wp'] = $deduct_vacation;
        $computation['vl_wp'] = 0;
    }

    if (!empty($existing)) {
        $computation['id'] = $existing['LeaveCreditComputation']['id'];
        $this->LeaveCreditComputation->save($computation);
    } else {
        $this->LeaveCreditComputation->create();
        $this->LeaveCreditComputation->save($computation);
    }
}

// 2. RECOMPUTE AUTHORITATIVE BALANCES (STRICT SUBTRACTION)
$updated_balances = null;
$leave_balance = $this->LeaveCredit->query("SELECT
    IFNULL(SUM(LeaveCreditComputation.vl_earned), 0) as vacation_earned,
    IFNULL(SUM(LeaveCreditComputation.sl_earned), 0) as sick_earned,
    IFNULL(SUM(LeaveCreditComputation.vl_earned), 0) - IFNULL(SUM(LeaveCreditComputation.vl_wp), 0) as vacation_balance,
    IFNULL(SUM(LeaveCreditComputation.sl_earned), 0) - IFNULL(SUM(LeaveCreditComputation.sl_wp), 0) as sick_balance
FROM
    leave_credits as LeaveCredit 
LEFT JOIN
    leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id AND LeaveCreditComputation.visible = true
WHERE
    LeaveCredit.visible = true AND
    LeaveCredit.employee_id = " . intval($app['LeaveApplication']['employee_id']) . "
GROUP BY
    LeaveCredit.employee_id");

if (!empty($leave_balance)) {
    $updated_balances = array(
        'vacation_earned'  => floatval($leave_balance[0][0]['vacation_earned']),
        'sick_earned'      => floatval($leave_balance[0][0]['sick_earned']),
        'vacation_balance' => floatval($leave_balance[0][0]['vacation_balance']),
        'sick_balance'     => floatval($leave_balance[0][0]['sick_balance'])
    );

    $this->LeaveApplication->save(array(
        'id'               => $id,
        'vacation_earned'  => $updated_balances['vacation_earned'],
        'sick_earned'      => $updated_balances['sick_earned'],
        'vacation_balance' => $updated_balances['vacation_balance'],
        'sick_balance'     => $updated_balances['sick_balance']
    ));
}

if (isset($response) && is_array($response)) {
    $response['updated_balances'] = $updated_balances;
}
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Leave Application coudln\'t endorsed this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
public function api_approve($id = null)
  {
    $app = $this->LeaveApplication->findById($id);

    $data['vacation_earned'] = isset($this->request->data['vacation_earned']) ? floatval($this->request->data['vacation_earned']) : (isset($app['LeaveApplication']['vacation_earned']) ? floatval($app['LeaveApplication']['vacation_earned']) : 0);
    $data['sick_earned'] = isset($this->request->data['sick_earned']) ? floatval($this->request->data['sick_earned']) : (isset($app['LeaveApplication']['sick_earned']) ? floatval($app['LeaveApplication']['sick_earned']) : 0);
    $data['vacation_less'] = isset($this->request->data['vacation_less']) ? floatval($this->request->data['vacation_less']) : (isset($app['LeaveApplication']['vacation_less']) ? floatval($app['LeaveApplication']['vacation_less']) : 0);
    $data['sick_less'] = isset($this->request->data['sick_less']) ? floatval($this->request->data['sick_less']) : (isset($app['LeaveApplication']['sick_less']) ? floatval($app['LeaveApplication']['sick_less']) : 0);
    $data['vacation_balance'] = isset($this->request->data['vacation_balance']) ? floatval($this->request->data['vacation_balance']) : (isset($app['LeaveApplication']['vacation_balance']) ? floatval($app['LeaveApplication']['vacation_balance']) : 0);
    $data['sick_balance'] = isset($this->request->data['sick_balance']) ? floatval($this->request->data['sick_balance']) : (isset($app['LeaveApplication']['sick_balance']) ? floatval($app['LeaveApplication']['sick_balance']) : 0);
    $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;
    $data['half_day'] = $app['LeaveApplication']['half_day'];
    $data['approve'] = 5;
    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->LeaveApplication->create();

    if ($this->LeaveApplication->save($data)) {

      //====== LEAVE CREDIT DEDUCTION LOGIC ======
      $leave_credit = $this->LeaveCredit->find('first', array(
        'conditions' => array(
          'LeaveCredit.employee_id' => $app['LeaveApplication']['employee_id'],
          'LeaveCredit.visible' => true
        ),
        'order' => array(
          'LeaveCredit.date' => 'DESC',
          'LeaveCredit.id' => 'DESC'
        )
      ));

      // If there is no LeaveCredit record for this employee, create a default one
      if (empty($leave_credit)) {
        $this->LeaveCredit->create();
        $defaultLeaveCredit = array(
          'employee_id' => $app['LeaveApplication']['employee_id'],
          'date' => date('Y-m-d'),
          'visible' => true
        );
        $this->LeaveCredit->save($defaultLeaveCredit);
        $leave_credit = $this->LeaveCredit->findById($this->LeaveCredit->id);
      }

      $existing = $this->LeaveCreditComputation->find('first', array(
        'conditions' => array(
          'LeaveCreditComputation.leave_id' => $id,
          'LeaveCreditComputation.visible' => true,
        )
      ));

      $no_of_days = $app['LeaveApplication']['half_day'] == 1 ? ($app['LeaveApplication']['no_of_days'] - 0.5) : $app['LeaveApplication']['no_of_days'];

      $request_vacation_less = isset($this->request->data['vacation_less']) && trim((string)$this->request->data['vacation_less']) !== '' ? floatval($this->request->data['vacation_less']) : null;
      $request_sick_less = isset($this->request->data['sick_less']) && trim((string)$this->request->data['sick_less']) !== '' ? floatval($this->request->data['sick_less']) : null;
      $app_vacation_less = isset($app['LeaveApplication']['vacation_less']) && trim((string)$app['LeaveApplication']['vacation_less']) !== '' ? floatval($app['LeaveApplication']['vacation_less']) : null;
      $app_sick_less = isset($app['LeaveApplication']['sick_less']) && trim((string)$app['LeaveApplication']['sick_less']) !== '' ? floatval($app['LeaveApplication']['sick_less']) : null;

      // Map fallbacks safely
      $deduct_vacation = $request_vacation_less !== null ? $request_vacation_less : ($app_vacation_less !== null ? $app_vacation_less : 0);
      $deduct_sick = $request_sick_less !== null ? $request_sick_less : ($app_sick_less !== null ? $app_sick_less : 0);

      // FIX: Bind inputs directly to your ledger columns to preserve manual input values across both categories
      $computation = array(
        'leave_credit_id' => @$leave_credit['LeaveCredit']['id'],
        'period'          => date('Y-m-d'),
        'particulars'     => 'LEAVE APPLICATION - ' . $app['LeaveApplication']['reference'],
        'vl_wp'           => $deduct_vacation,  // Captures Vacation Leave deduction field
        'sl_wp'           => $deduct_sick,      // Captures Sick Leave deduction field
        'vl_wop'          => 0,
        'sl_wop'          => 0,
        'spl_wp'          => 0,
        'leave_id'        => $id,
        'visible'         => true
      );

      // Maintain structural flags for edge-case reasons if needed
      if ($app['LeaveApplication']['reason_id'] == 17) {
        $computation['vl_wop'] = $deduct_vacation;
        $computation['vl_wp'] = 0;
      } else if ($app['LeaveApplication']['reason_id'] == 6) {
        $computation['spl_wp'] = $deduct_vacation;
        $computation['vl_wp'] = 0;
      }

      if (empty($existing)) {
        $this->LeaveCreditComputation->create();
        $this->LeaveCreditComputation->save($computation);
      } else {
        $computation['id'] = $existing['LeaveCreditComputation']['id'];
        $this->LeaveCreditComputation->save($computation);
      }

      // FIX: RECOMPUTE AUTHORITATIVE RUNNING BALANCES VIA LEDGER SUMMATION
      $leave_balance = $this->LeaveCredit->query("SELECT
          IFNULL(SUM(LeaveCreditComputation.vl_earned), 0) as vacation_earned,
          IFNULL(SUM(LeaveCreditComputation.sl_earned), 0) as sick_earned,
          IFNULL(SUM(LeaveCreditComputation.vl_earned), 0) - IFNULL(SUM(LeaveCreditComputation.vl_wp), 0) as vacation_balance,
          IFNULL(SUM(LeaveCreditComputation.sl_earned), 0) - IFNULL(SUM(LeaveCreditComputation.sl_wp), 0) as sick_balance
      FROM
          leave_credits as LeaveCredit 
      LEFT JOIN
          leave_credit_computations as LeaveCreditComputation ON LeaveCredit.id = LeaveCreditComputation.leave_credit_id AND LeaveCreditComputation.visible = true
      WHERE
          LeaveCredit.visible = true AND
          LeaveCredit.employee_id = " . intval($app['LeaveApplication']['employee_id']) . "
      GROUP BY
          LeaveCredit.employee_id");

      if (!empty($leave_balance)) {
          $data['vacation_earned']  = floatval($leave_balance[0][0]['vacation_earned']);
          $data['sick_earned']      = floatval($leave_balance[0][0]['sick_earned']);
          $data['vacation_balance'] = floatval($leave_balance[0][0]['vacation_balance']);
          $data['sick_balance']     = floatval($leave_balance[0][0]['sick_balance']);

          // Update data payload back to parent table row
          $this->LeaveApplication->save($data, false);
      }
      //====== END LEAVE CREDIT DEDUCTION LOGIC ======

      //for DTR purposes
      $startDate = $app['LeaveApplication']['date_from'];
      $endDate = $app['LeaveApplication']['date_to'];
      $employee_id = $app['LeaveApplication']['employee_id'];
      $half_day = $app['LeaveApplication']['half_day'];
      $period = $app['LeaveApplication']['period'];
      $date_halfday = $app['LeaveApplication']['date_halfday'];

      $this->loadModel('DailyTimeRecordSub');

      $query = $this->DailyTimeRecordSub->query("
        UPDATE
          daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN
          daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id
        SET
          DailyTimeRecordSub.leave_id = $id
        WHERE 
          DailyTimeRecordSub.date >= '$startDate' AND
          DailyTimeRecordSub.date <= '$endDate' AND
          DailyTimeRecordEmployee.employee_id = $employee_id AND
          DailyTimeRecordSub.visible = true AND
          DailyTimeRecordEmployee.visible = true
      ");

      if ($half_day == 1) {
        $query = $this->DailyTimeRecordSub->query("
          UPDATE
            daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN
            daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id
          SET
            DailyTimeRecordSub.half_day = $half_day,
            DailyTimeRecordSub.period = '$period'
          WHERE 
            DailyTimeRecordSub.date = '$date_halfday' AND
            DailyTimeRecordEmployee.employee_id = $employee_id AND
            DailyTimeRecordSub.visible = true AND
            DailyTimeRecordEmployee.visible = true
        ");
      }
      //end for DTR purposes

      //EMAIL VERIFICATION
      $approver = $this->Employee->getEmployee($app['LeaveApplication']['employee_id']);
      if (isset($approver)) {
        $name = @$approver['Employee']['proper_name'];
        $email = @$approver['Employee']['personal_email'];
        if (isset($email)) {
          if ($email != '') {
            $Email = new CakeEmail();
            $Email->emailFormat('html');
            $Email->template('leave-application-confirm', 'mytemplate');
            $_SESSION['name'] = @$name;
            $_SESSION['reference'] = @$app['LeaveApplication']['reference'];
            $_SESSION['emp_num'] = @$app['LeaveApplication']['emp_num'];
            $_SESSION['employee_name'] = @$app['LeaveApplication']['employee_name'];
            $_SESSION['id'] = $id;
            $Email->to($email, $name);
            $Email->subject('Leave Application');
            $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));
            $Email->send();
          }
        }
      }
      //EMAIL VERIFICATION

      $response = array(
        'ok'   => true,
        'data' => $data,
        'msg'  => 'Application has been approved.'
      );

      $this->loadModel('UserLog');
      $this->UserLog->addLogs('Leave Application', 'Approved', @$app['LeaveApplication']['reference']);
    } else {
      $response = array(
        'ok'   => false,
        'data' => $data,
        'msg'  => 'Leave Application couldn\'t approved this time.'
      );
    }

    $this->set(array(
      'response' => $response,
      '_serialize' => 'response'
    ));
  }
  // public function api_approve($id = null)
  // {

  //   $app = $this->LeaveApplication->findById($id);

  //   $data['vacation_earned'] = isset($this->request->data['vacation_earned']) ? floatval($this->request->data['vacation_earned']) : (isset($app['LeaveApplication']['vacation_earned']) ? floatval($app['LeaveApplication']['vacation_earned']) : 0);
  //   $data['sick_earned'] = isset($this->request->data['sick_earned']) ? floatval($this->request->data['sick_earned']) : (isset($app['LeaveApplication']['sick_earned']) ? floatval($app['LeaveApplication']['sick_earned']) : 0);
  //   $data['vacation_less'] = isset($this->request->data['vacation_less']) ? floatval($this->request->data['vacation_less']) : (isset($app['LeaveApplication']['vacation_less']) ? floatval($app['LeaveApplication']['vacation_less']) : 0);
  //   $data['sick_less'] = isset($this->request->data['sick_less']) ? floatval($this->request->data['sick_less']) : (isset($app['LeaveApplication']['sick_less']) ? floatval($app['LeaveApplication']['sick_less']) : 0);
  //   $data['vacation_balance'] = isset($this->request->data['vacation_balance']) ? floatval($this->request->data['vacation_balance']) : (isset($app['LeaveApplication']['vacation_balance']) ? floatval($app['LeaveApplication']['vacation_balance']) : 0);
  //   $data['sick_balance'] = isset($this->request->data['sick_balance']) ? floatval($this->request->data['sick_balance']) : (isset($app['LeaveApplication']['sick_balance']) ? floatval($app['LeaveApplication']['sick_balance']) : 0);
  //   $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

  //   $user = $this->User->findById($this->Session->read('Auth.User.id'));

  //   $data['id'] = $id;

  //   $data['half_day'] = $app['LeaveApplication']['half_day'];

  //   $data['approve'] = 5;

  //   $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

  //   $this->LeaveApplication->create();

  //   if ($this->LeaveApplication->save($data)) {

  //     //====== LEAVE CREDIT DEDUCTION LOGIC ======
  //     // On approval: Only create a computation entry if one does NOT already exist for this leave.
  //     // This prevents duplicate deductions if certify already created a computation entry.
  //     // When a computation is created, it records the leave days deducted (vl_wp, sl_wp, vl_wop, spl_wp)
  //     // which automatically reduces the employee's leave balance when aggregated in view().

  //     $leave_credit = $this->LeaveCredit->find('first', array(

  //       'conditions' => array(

  //         'LeaveCredit.employee_id' => $app['LeaveApplication']['employee_id'],

  //         'LeaveCredit.visible' => true

  //       ),
  //       'order' => array(
  //         'LeaveCredit.date' => 'DESC',
  //         'LeaveCredit.id' => 'DESC'
  //       )

  //     ));

  //     // If there is no LeaveCredit record for this employee, create a default one
  //     if (empty($leave_credit)) {
  //       $this->LeaveCredit->create();
  //       $defaultLeaveCredit = array(
  //         'employee_id' => $app['LeaveApplication']['employee_id'],
  //         'date' => date('Y-m-d'),
  //         'visible' => true
  //       );
  //       $this->LeaveCredit->save($defaultLeaveCredit);
  //       $leave_credit = $this->LeaveCredit->findById($this->LeaveCredit->id);
  //     }

  //     $existing = $this->LeaveCreditComputation->find('first', array(
  //       'conditions' => array(
  //         'LeaveCreditComputation.leave_id' => $id,
  //         'LeaveCreditComputation.visible' => true,
  //       )
  //     ));

  //     $no_of_days = $app['LeaveApplication']['half_day'] == 1 ? ($app['LeaveApplication']['no_of_days'] - 0.5) : $app['LeaveApplication']['no_of_days'];

  //     $request_vacation_less = isset($this->request->data['vacation_less']) && trim((string)$this->request->data['vacation_less']) !== '' ? floatval($this->request->data['vacation_less']) : null;
  //     $request_sick_less = isset($this->request->data['sick_less']) && trim((string)$this->request->data['sick_less']) !== '' ? floatval($this->request->data['sick_less']) : null;
  //     $app_vacation_less = isset($app['LeaveApplication']['vacation_less']) && trim((string)$app['LeaveApplication']['vacation_less']) !== '' ? floatval($app['LeaveApplication']['vacation_less']) : null;
  //     $app_sick_less = isset($app['LeaveApplication']['sick_less']) && trim((string)$app['LeaveApplication']['sick_less']) !== '' ? floatval($app['LeaveApplication']['sick_less']) : null;

  //     $deduct_vacation = $request_vacation_less !== null ? $request_vacation_less : ($app_vacation_less !== null ? $app_vacation_less : $no_of_days);
  //     $deduct_sick = $request_sick_less !== null ? $request_sick_less : ($app_sick_less !== null ? $app_sick_less : $no_of_days);

  //     $computation = array(
  //       'leave_credit_id' => @$leave_credit['LeaveCredit']['id'],
  //       'period'          => date('Y-m-d'),
  //       'particulars'     => 'LEAVE APPLICATION - ' . $app['LeaveApplication']['reference'],
  //       'vl_wp'           => 0,
  //       'vl_wop'          => 0,
  //       'sl_wp'           => 0,
  //       'spl_wp'          => 0,
  //       'leave_id'        => $id,
  //       'visible'         => true
  //     );

  //     if ($app['LeaveApplication']['reason_id'] == 1 || $app['LeaveApplication']['reason_id'] == 2) {
  //       $computation['vl_wp'] = $deduct_vacation;
  //     } else if ($app['LeaveApplication']['reason_id'] == 3) {
  //       $computation['sl_wp'] = $deduct_sick;
  //     } else if ($app['LeaveApplication']['reason_id'] == 17) {
  //       $computation['vl_wop'] = $deduct_vacation;
  //     } else if ($app['LeaveApplication']['reason_id'] == 6) {
  //       $computation['spl_wp'] = $deduct_vacation;
  //     }

  //     $deduct_vl = floatval(@$computation['vl_wp']);
  //     $deduct_sl = floatval(@$computation['sl_wp']);
  //     $deduct_vl_wop = floatval(@$computation['vl_wop']);
  //     $deduct_spl = floatval(@$computation['spl_wp']);
  //     $hasDeduction = ($deduct_vl > 0 || $deduct_sl > 0 || $deduct_vl_wop > 0 || $deduct_spl > 0);

  //     if (empty($existing)) {
  //       // Always create a computation row when missing so the ledger records the application.
  //       $this->LeaveCreditComputation->create();
  //       $this->LeaveCreditComputation->save($computation);
  //     } else {
  //       $computation['id'] = $existing['LeaveCreditComputation']['id'];
  //       $this->LeaveCreditComputation->save($computation);
  //     }
  //     // END: If a computation already exists, update it with current approval deduction values.

  //     //====== END LEAVE CREDIT DEDUCTION LOGIC ======

  //     //for DTR purposes

  //     $startDate = $app['LeaveApplication']['date_from'];

  //     $endDate = $app['LeaveApplication']['date_to'];

  //     $employee_id = $app['LeaveApplication']['employee_id'];

  //     $half_day = $app['LeaveApplication']['half_day'];

  //     $period = $app['LeaveApplication']['period'];

  //     $date_halfday = $app['LeaveApplication']['date_halfday'];

  //     $this->loadModel('DailyTimeRecordSub');

  //     $query = $this->DailyTimeRecordSub->query("

  //       UPDATE

  //         daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN

  //         daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id

  //       SET

  //         DailyTimeRecordSub.leave_id = $id

  //       WHERE 

  //         DailyTimeRecordSub.date >= '$startDate' AND

  //         DailyTimeRecordSub.date <= '$endDate' AND

  //         DailyTimeRecordEmployee.employee_id = $employee_id AND

  //         DailyTimeRecordSub.visible = true AND

  //         DailyTimeRecordEmployee.visible = true

  //     ");

  //     if ($half_day == 1) {

  //       $query = $this->DailyTimeRecordSub->query("

  //         UPDATE

  //           daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN

  //           daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id

  //         SET

  //           DailyTimeRecordSub.half_day = $half_day,

  //           DailyTimeRecordSub.period = '$period'

  //         WHERE 

  //           DailyTimeRecordSub.date = '$date_halfday' AND

  //           DailyTimeRecordEmployee.employee_id = $employee_id AND

  //           DailyTimeRecordSub.visible = true AND

  //           DailyTimeRecordEmployee.visible = true

  //       ");
  //     }

  //     //end for DTR purposes

  //     //EMAIL VERIFICATION

  //     $approver = $this->Employee->getEmployee($app['LeaveApplication']['employee_id']);

  //     if (isset($approver)) {

  //       $name = @$approver['Employee']['proper_name'];

  //       $email = @$approver['Employee']['personal_email'];

  //       if (isset($email)) {

  //         if ($email != '') {

  //           $Email = new CakeEmail();

  //           $Email->emailFormat('html');

  //           $Email->template('leave-application-confirm', 'mytemplate');

  //           $_SESSION['name'] = @$name;

  //           $_SESSION['reference'] = @$app['LeaveApplication']['reference'];

  //           $_SESSION['emp_num'] = @$app['LeaveApplication']['emp_num'];

  //           $_SESSION['employee_name'] = @$app['LeaveApplication']['employee_name'];

  //           $_SESSION['id'] = $id;

  //           $Email->to($email, $name);

  //           $Email->subject('Leave Application');

  //           $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

  //           $Email->send();
  //         }
  //       }
  //     }

  //     //EMAIL VERIFICATION

  //     $response = array(

  //       'ok'   => true,

  //       'data' => $data,

  //       'msg'  => 'Application has been approved.'

  //     );

  //     $this->loadModel('UserLog');

  //     $this->UserLog->addLogs('Leave Application', 'Approved', @$app['LeaveApplication']['reference']);
  //   } else {

  //     $response = array(

  //       'ok'   => false,

  //       'data' => $data,

  //       'msg'  => 'Leave Application coudln\'t approved this time.'

  //     );
  //   }

  //   $this->set(array(

  //     'response' => $response,

  //     '_serialize' => 'response'

  //   ));
  // }

  public function api_disapprove($id = null)
  {

    $app = $this->LeaveApplication->findById($id);

    $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

    $user = $this->LeaveApplication->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['half_day'] = $app['LeaveApplication']['half_day'];

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->LeaveApplication->create();

    if ($this->LeaveApplication->save($data)) {

      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.leave_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Application has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Application', 'Disapproved', @$app['LeaveApplication']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Leave Application coudln\'t disapprove this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_cancel($id = null)
  {

    $app = $this->LeaveApplication->findById($id);

    $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

    $user = $this->LeaveApplication->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['half_day'] = $app['LeaveApplication']['half_day'];

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->LeaveApplication->create();

    if ($this->LeaveApplication->save($data)) {

      $this->LeaveCreditComputation->updateAll(

        array('LeaveCreditComputation.visible' => 0),

        array('LeaveCreditComputation.leave_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Application has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Application', 'Cancelled', @$app['LeaveApplication']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Leave Application coudln\'t cancel this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
