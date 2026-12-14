<?php
App::uses('CakeEmail', 'Network/Email');

class OfficialTravelRequestsController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses  = array(

    'OfficialTravelRequest',

    'PlantillaPosition',

    'PlantillaOffice',

    'Employee',

    'User',

    'UserLog'

  );

  public function index()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditionsPrint = '';

    $conditions['search'] = '';

    if ($this->Session->read('Auth.User.roleId') == '12') {

      $employee = $this->Employee->findById($this->Session->read('Auth.User.employeeId'));

      // Only build the office condition if we successfully found an employee record
      if (!empty($employee) && !empty($employee['Employee']['id'])) {
        $employeeId = (int)$employee['Employee']['id'];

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

        $officeId = !empty($office[0]['PlantillaOffice']['id']) ? $office[0]['PlantillaOffice']['id'] : null;

        if (!is_null($officeId)) {
          $conditions['roles'] = "AND Employee.officeId = $officeId";
        }
      }
    }

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search=' . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND OfficialTravelRequest.date_filed = '$date'";

      $conditionsPrint .= '&date=' . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND OfficialTravelRequest.date_filed >= '$start' AND OfficialTravelRequest.date_filed <= '$end'";

      $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionsPrint .= '&position_id=' . $position_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionsPrint .= '&office_id=' . $office_id;
    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND OfficialTravelRequest.approve = $status";

      $conditionsPrint .= '&status=' . $this->request->query['status'];
    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {
      $per_employee = $this->request->query['per_employee'];

      // If current user is roleId 12 (approver), don't limit to their own employee_id
      // because approvers should see office-level requests (handled earlier).
      if ($this->Session->read('Auth.User.roleId') != '12') {
        $employee_id = $this->Session->read('Auth.User.employeeId');
        $conditions['employeeId'] = "AND OfficialTravelRequest.employee_id = $employee_id";
      }

      $conditionsPrint .= '&per_employee=' . $per_employee;
    }

    $this->paginate = array('OfficialTravelRequest' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('OfficialTravelRequest');

    // For debugging: generate the SQL used by the model so we can inspect it when no results
    $debugSql = $this->OfficialTravelRequest->getAllOfficialTravelRequest($conditions);

    // Execute the generated SQL (without LIMIT) to get a server-side row count for debugging
    try {
      $debugResult = $this->OfficialTravelRequest->query($debugSql);
      $debugCount = is_array($debugResult) ? count($debugResult) : 0;
    } catch (Exception $e) {
      $debugResult = array();
      $debugCount = 0;
    }

    // Also return a simple count of visible official_travel_requests and visible employees
    try {
      $simple = $this->OfficialTravelRequest->query("SELECT COUNT(*) AS total FROM official_travel_requests WHERE visible = true");
      $debugSimpleCount = isset($simple[0][0]['total']) ? (int)$simple[0][0]['total'] : 0;
    } catch (Exception $e) {
      $debugSimpleCount = 0;
    }

    try {
      $emp = $this->OfficialTravelRequest->query("SELECT COUNT(*) AS total FROM employees WHERE visible = true");
      $debugEmployeesVisible = isset($emp[0][0]['total']) ? (int)$emp[0][0]['total'] : 0;
    } catch (Exception $e) {
      $debugEmployeesVisible = 0;
    }

    // Return a small sample of visible official_travel_requests for inspection
    try {
      $sample = $this->OfficialTravelRequest->query("SELECT id, reference, employee_id, approve, visible FROM official_travel_requests WHERE visible = true ORDER BY id DESC LIMIT 20");
      $debugRows = array();
      foreach ($sample as $r) {
        $row = isset($r[0]) ? $r[0] : $r;
        $debugRows[] = array(
          'id' => isset($row['id']) ? $row['id'] : null,
          'reference' => isset($row['reference']) ? $row['reference'] : null,
          'employee_id' => isset($row['employee_id']) ? $row['employee_id'] : null,
          'approve' => isset($row['approve']) ? $row['approve'] : null,
        );
      }
    } catch (Exception $e) {
      $debugRows = array();
    }

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'            => $data['OfficialTravelRequest']['id'],

          'reference'     => $data['OfficialTravelRequest']['reference'],

          'status'        => $data['OfficialTravelRequest']['approve'],

          'name'          => $data['OfficialTravelRequest']['employee_name'],

          'emp_num'       => $data['OfficialTravelRequest']['emp_num'],

          'instruction'   => $data['OfficialTravelRequest']['instruction'],

          'position_name' => $data['PlantillaPosition']['name'],

          'office_name'   => $data['PlantillaOffice']['name'],

          'date_filed'    => date('m/d/Y', strtotime($data['OfficialTravelRequest']['date_filed'])),

          'file_upload'   => isset($data['OfficialTravelRequest']['file_upload']) ? $data['OfficialTravelRequest']['file_upload'] : null,
          'approval_image'=> isset($data['OfficialTravelRequest']['approval_image']) ? $data['OfficialTravelRequest']['approval_image'] : null,
          'has_uploads'   => (!empty($data['OfficialTravelRequest']['file_upload']) || !empty($data['OfficialTravelRequest']['approval_image'])) ? true : false,

        );
      }
    }

    $response = array(
      'ok' => true,
      'msg' => 'index',
      'data' => @$datas,
      'debugSql' => $debugSql,
      'debugCount' => $debugCount,
      'debugSimpleCount' => $debugSimpleCount,
      'debugEmployeesVisible' => $debugEmployeesVisible,
      'debugRows' => $debugRows,
      'conditionsPrint' => $conditionsPrint,
      'paginator' => $this->request->params['paging']['OfficialTravelRequest']
    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {
    $main = $this->request->data['OfficialTravelRequest'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['etd_date'] = isset($main['etd_date']) ? date('Y-m-d', strtotime($main['etd_date'])) : null;

    $main['eta_date'] = isset($main['eta_date']) ? date('Y-m-d', strtotime($main['eta_date'])) : null;

    $main['date_return'] = isset($main['date_return']) ? date('Y-m-d', strtotime($main['date_return'])) : null;

    $main['etd_time'] = isset($main['etd_time']) && $main['etd_time'] != 'NULL' ? fdate($main['etd_time'], 'H:i') : NULL;

    $main['eta_time'] = isset($main['eta_time']) && $main['eta_time'] != 'NULL' ? fdate($main['eta_time'], 'H:i') : NULL;

    // Handle file upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
      $upload_dir = WWW_ROOT . 'files' . DS . 'official_travel' . DS;

      // Create directory if it doesn't exist
      if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
      }

      // Get file extension
      $file_extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);

      // Generate unique filename
      $file_name = time() . '_' . uniqid() . '.' . $file_extension;
      $file_path = $upload_dir . $file_name;

      // Validate file type
      $allowed_types = array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png');
      if (!in_array(strtolower($file_extension), $allowed_types)) {
        $response = array(
          'ok'  => false,
          'msg' => 'Invalid file type. Allowed types: PDF, DOC, DOCX, JPG, PNG',
          'data' => $this->request->data,
        );

        $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
        ));
        return;
      }

      // Validate file size (5MB max)
      if ($_FILES['file']['size'] > 5242880) {
        $response = array(
          'ok'  => false,
          'msg' => 'File size must not exceed 5MB',
          'data' => $this->request->data,
        );

        $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
        ));
        return;
      }

      // Move uploaded file
      if (move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
        $main['file_upload'] = $file_name;
      } else {
        $response = array(
          'ok'  => false,
          'msg' => 'Failed to upload file.',
          'data' => $this->request->data,
        );

        $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
        ));
        return;
      }
    }

    if ($this->OfficialTravelRequest->save($main)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($main['employee_id']);

      if (!empty($requestor) && !empty($requestor['Employee'])) {
        $officeId = !empty($requestor['Employee']['officeId']) ? $requestor['Employee']['officeId'] : null;
        $office = $officeId ? $this->PlantillaOffice->findById($officeId) : null;

        if (!empty($office) && !empty($office['PlantillaOffice'])) {
          $approverId = !empty($office['PlantillaOffice']['approver_id']) ? $office['PlantillaOffice']['approver_id'] : null;
          $approver = $approverId ? $this->Employee->getEmployee($approverId) : null;

          if (!empty($approver) && !empty($approver['Employee'])) {
            $name = !empty($approver['Employee']['proper_name']) ? $approver['Employee']['proper_name'] : null;
            $email = !empty($approver['Employee']['personal_email']) ? $approver['Employee']['personal_email'] : null;

            if (!empty($email)) {
              $Email = new CakeEmail();
              $Email->emailFormat('html');
              $Email->template('official-travel-request', 'mytemplate');

              $_SESSION['name'] = $name;
              $_SESSION['reference'] = !empty($main['reference']) ? $main['reference'] : null;
              $_SESSION['emp_num'] = !empty($main['emp_num']) ? $main['emp_num'] : null;
              $_SESSION['employee_name'] = !empty($main['employee_name']) ? $main['employee_name'] : null;
              $_SESSION['id'] = $this->OfficialTravelRequest->getLastInsertId();

              $Email->to($email, $name);

              $Email->subject('Official Travel Instruction Sheet Authorization');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  => true,

        'msg' => 'Official Travel Instruction Sheet Authorization has been Saved!.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Official Travel Instruction Sheet Authorization', 'Add', $main['reference']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Official Travel Instruction Sheet Authorization cannot be save this time.',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null)
  {

    $data = $this->OfficialTravelRequest->find('first', array(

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

        'OfficialTravelRequest.id'    => $id,

        'OfficialTravelRequest.visible' => true,

      )

    ));

    $data['OfficialTravelRequest']['date_filed'] = !is_null($data['OfficialTravelRequest']['date_filed']) ? date('m/d/Y', strtotime($data['OfficialTravelRequest']['date_filed'])) : null;

    $data['OfficialTravelRequest']['etd_date'] = !is_null($data['OfficialTravelRequest']['etd_date']) ? date('m/d/Y', strtotime($data['OfficialTravelRequest']['etd_date'])) : null;

    $data['OfficialTravelRequest']['eta_date'] = !is_null($data['OfficialTravelRequest']['eta_date']) ? date('m/d/Y', strtotime($data['OfficialTravelRequest']['eta_date'])) : null;

    $data['OfficialTravelRequest']['etd_time'] = !is_null($data['OfficialTravelRequest']['etd_time']) ? fdate($data['OfficialTravelRequest']['etd_time'], 'h:iA') : null;

    $data['OfficialTravelRequest']['eta_time'] = !is_null($data['OfficialTravelRequest']['eta_time']) ? fdate($data['OfficialTravelRequest']['eta_time'], 'h:iA') : null;

    $data['OfficialTravelRequest']['approved_by_name'] = '';

    if (isset($data['OfficialTravelRequest']['approved_by_id']) && ($data['OfficialTravelRequest']['approve'] == 1 || $data['OfficialTravelRequest']['approve'] == 4)) {

      $user = $this->User->findById($data['OfficialTravelRequest']['approved_by_id']);

      $data['OfficialTravelRequest']['approved_by_name'] = @$user['User']['name'];
    }

    $data['OfficialTravelRequest']['confirmed_by_name'] = '';

    if (isset($data['OfficialTravelRequest']['confirmed_by_id']) && ($data['OfficialTravelRequest']['approve'] == 1 || $data['OfficialTravelRequest']['approve'] == 4)) {

      $user = $this->User->findById($data['OfficialTravelRequest']['confirmed_by_id']);

      $data['OfficialTravelRequest']['confirmed_by_name'] = @$user['User']['name'];
    }

    $data['OfficialTravelRequest']['disapproved_by_name'] = '';

    if (isset($data['OfficialTravelRequest']['disapproved_by_id']) && $data['OfficialTravelRequest']['approve'] == 2) {

      $user = $this->User->findById($data['OfficialTravelRequest']['disapproved_by_id']);

      $data['OfficialTravelRequest']['disapproved_by_name'] = @$user['User']['name'];
    }

    $data['OfficialTravelRequest']['cancelled_by_name'] = '';

    if (isset($data['OfficialTravelRequest']['cancelled_by_id']) && $data['OfficialTravelRequest']['approve'] == 3) {

      $user = $this->User->findById($data['OfficialTravelRequest']['cancelled_by_id']);

      $data['OfficialTravelRequest']['cancelled_by_name'] = @$user['User']['name'];
    }

    $response = array(
      'ok'    => true,
      'msg'   => 'View!.',
      'data'  => $data,
    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function edit($id = null)
  {
    $main = $this->request->data['OfficialTravelRequest'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['etd_date'] = isset($main['etd_date']) ? date('Y-m-d', strtotime($main['etd_date'])) : null;

    $main['eta_date'] = isset($main['eta_date']) ? date('Y-m-d', strtotime($main['eta_date'])) : null;

    $main['date_return'] = isset($main['date_return']) ? date('Y-m-d', strtotime($main['date_return'])) : null;

    $main['etd_time'] = isset($main['etd_time']) && $main['etd_time'] != 'NULL' ? fdate($main['etd_time'], 'H:i') : NULL;

    $main['eta_time'] = isset($main['eta_time']) && $main['eta_time'] != 'NULL' ? fdate($main['eta_time'], 'H:i') : NULL;

    // Get existing record to check for old file and preserve approval status when only approval_status is updated
    $existing = $this->OfficialTravelRequest->findById($id);
    $old_file = isset($existing['OfficialTravelRequest']['file_upload']) ? $existing['OfficialTravelRequest']['file_upload'] : null;

    if (!isset($main['approved_by_id'])) {
      $main['approved_by_id'] = isset($existing['OfficialTravelRequest']['approved_by_id']) ? $existing['OfficialTravelRequest']['approved_by_id'] : null;
    }

    if (!isset($main['confirmed_by_id'])) {
      $main['confirmed_by_id'] = isset($existing['OfficialTravelRequest']['confirmed_by_id']) ? $existing['OfficialTravelRequest']['confirmed_by_id'] : null;
    }

    if (!isset($main['disapproved_by_id'])) {
      $main['disapproved_by_id'] = isset($existing['OfficialTravelRequest']['disapproved_by_id']) ? $existing['OfficialTravelRequest']['disapproved_by_id'] : null;
    }

    if (!isset($main['cancelled_by_id'])) {
      $main['cancelled_by_id'] = isset($existing['OfficialTravelRequest']['cancelled_by_id']) ? $existing['OfficialTravelRequest']['cancelled_by_id'] : null;
    }

    if (!isset($main['approve'])) {
      $main['approve'] = isset($existing['OfficialTravelRequest']['approve']) ? $existing['OfficialTravelRequest']['approve'] : 0;
    }

    // Handle file deletion
    if (isset($main['delete_file']) && $main['delete_file'] == true && $old_file) {
      $file_path = WWW_ROOT . 'files/official_travel/' . $old_file;
      if (file_exists($file_path)) {
        unlink($file_path);
      }
      $main['file_upload'] = null;
    }

    // Handle new file upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
      $upload_dir = WWW_ROOT . 'files/official_travel/';

      // Create directory if it doesn't exist
      if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
      }

      // Get file extension
      $file_extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);

      // Generate unique filename
      $file_name = time() . '_' . uniqid() . '.' . $file_extension;
      $file_path = $upload_dir . $file_name;

      // Validate file type
      $allowed_types = array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png');
      if (!in_array(strtolower($file_extension), $allowed_types)) {
        $response = array(
          'ok'  => false,
          'msg' => 'Invalid file type. Allowed types: PDF, DOC, DOCX, JPG, PNG',
          'data' => $this->request->data,
        );

        $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
        ));
        return;
      }

      // Validate file size (5MB max)
      if ($_FILES['file']['size'] > 5242880) {
        $response = array(
          'ok'  => false,
          'msg' => 'File size must not exceed 5MB',
          'data' => $this->request->data,
        );

        $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
        ));
        return;
      }

      // Move uploaded file
      if (move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
        // Delete old file if exists and new file uploaded successfully
        if ($old_file) {
          $old_file_path = $upload_dir . $old_file;
          if (file_exists($old_file_path)) {
            unlink($old_file_path);
          }
        }
        $main['file_upload'] = $file_name;
      } else {
        $response = array(
          'ok'  => false,
          'msg' => 'Failed to upload file.',
          'data' => $this->request->data,
        );

        $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
        ));
        return;
      }
    }

    // Remove temporary fields that shouldn't be saved
    unset($main['delete_file']);
    unset($main['new_file_upload']);
    unset($main['new_file_upload_name']);

    if (empty($main['reference']) && !empty($existing['OfficialTravelRequest']['reference'])) {
      $main['reference'] = $existing['OfficialTravelRequest']['reference'];
    }

    if ($this->OfficialTravelRequest->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Official Travel Instruction Sheet Authorization has been Successfully Updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Official Travel Instruction Sheet Authorization', 'Edit', $main['reference']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Official Travel Instruction Sheet Authorization cannot be updated this time.',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    $main = $this->OfficialTravelRequest->findById($id);

    if ($this->OfficialTravelRequest->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Official Travel Instruction Sheet Authorization has been Successfully Deleted!.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Official Travel Instruction Sheet Authorization', 'Delete', $main['OfficialTravelRequest']['reference']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Official Travel Instruction Sheet Authorization cannot be deleted this time.',

        'data' => $id,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_approve($id = null)
  {

    $app = $this->OfficialTravelRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->OfficialTravelRequest->create();

    if ($this->OfficialTravelRequest->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['OfficialTravelRequest']['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $confirmee = $this->Employee->getEmployee($office['PlantillaOffice']['confirmee_id']);

          if (isset($confirmee)) {

            $name = @$confirmee['Employee']['proper_name'];

            $email = @$confirmee['Employee']['personal_email'];

            if (isset($email)) {

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('official-travel-request-approve', 'mytemplate');

              $_SESSION['name'] = @$name;

              $_SESSION['ref_no'] = @$app['OfficialTravelRequest']['reference'];

              $_SESSION['emp_num'] = @$app['OfficialTravelRequest']['emp_num'];

              $_SESSION['employee_name'] = @$app['OfficialTravelRequest']['employee_name'];

              $_SESSION['id'] = $id;

              $Email->to($email, $name);

              $Email->subject('Official Travel Instruction Sheet Authorization');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Official Travel Instruction Sheet Authorization has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Official Travel Instruction Sheet Authorization', 'Approve', @$app['OfficialTravelRequest']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Official Travel Instruction Sheet Authorization coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_confirm($id = null)
  {

    $app = $this->OfficialTravelRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $data['vehicle_use'] = isset($this->request->data['explanation']) ? $this->request->data['explanation'] : null;

    $this->OfficialTravelRequest->create();

    if ($this->OfficialTravelRequest->save($data)) {

      //EMAIL VERIFICATION

      $employeeData = $this->Employee->getEmployee($app['OfficialTravelRequest']['employee_id']);

      if (isset($employeeData)) {

        $name = @$employeeData['Employee']['proper_name'];

        $email = @$employeeData['Employee']['personal_email'];

        if (isset($email)) {

          $Email = new CakeEmail();

          $Email->emailFormat('html');

          $Email->template('official-travel-request-confirm', 'mytemplate');

          $_SESSION['name'] = @$name;

          $_SESSION['reference'] = @$app['OfficialTravelRequest']['reference'];

          $_SESSION['emp_num'] = @$app['OfficialTravelRequest']['emp_num'];

          $_SESSION['employee_name'] = @$app['OfficialTravelRequest']['employee_name'];

          $_SESSION['id'] = $id;

          $Email->to($email, $name);

          $Email->subject('Official Travel Instruction Sheet Authorization');

          $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

          $Email->send();
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Official Travel Instruction Sheet Authorization has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Official Travel Instruction Sheet Authorization', 'Confirm', @$app['OfficialTravelRequest']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Official Travel Instruction Sheet Authorization coudln\'t confirmed this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_disapprove($id = null)
  {

    $app = $this->OfficialTravelRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->OfficialTravelRequest->create();

    if ($this->OfficialTravelRequest->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Official Travel Instruction Sheet Authorization has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Official Travel Instruction Sheet Authorization', 'Disapproved', @$app['OfficialTravelRequest']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Official Travel Instruction Sheet Authorization coudln\'t disapprove this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_cancel($id = null)
  {

    $app = $this->OfficialTravelRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->OfficialTravelRequest->create();

    if ($this->OfficialTravelRequest->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Official Travel Instruction Sheet Authorization has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Official Travel Instruction Sheet Authorization', 'Cancel', @$app['OfficialTravelRequest']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Official Travel Instruction Sheet Authorization coudln\'t cancel this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }


  public function api_uploadApprovalImage($id = null)
  {
    $data = array();
    $data['id'] = $id;

    // Handle file upload
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
      $upload_dir = WWW_ROOT . 'files' . DS . 'official_travel' . DS;

      // Create directory if it doesn't exist
      if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
      }

      // Get file extension
      $file_extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);

      // Generate unique filename
      $file_name = $id . '_' . time() . '.' . $file_extension;
      $file_path = $upload_dir . $file_name;

      // Validate file type - allow image files
      $allowed_types = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx');
      if (!in_array(strtolower($file_extension), $allowed_types)) {
        $response = array(
          'ok'  => false,
          'msg' => 'Invalid file type. Allowed types: JPG, PNG, GIF, PDF, DOC, DOCX',
          'data' => $id,
        );
        $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
        ));
        return;
      }

      // Validate file size (5MB max)
      if ($_FILES['file']['size'] > 5242880) {
        $response = array(
          'ok'  => false,
          'msg' => 'File size must not exceed 5MB',
          'data' => $id,
        );
        $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
        ));
        return;
      }

      // Move uploaded file
      if (move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
        $data['approval_image'] = $file_name;
        $data['approval_status'] = 0;
        $data['visible'] = 1;

        $this->OfficialTravelRequest->id = $id;
        if ($this->OfficialTravelRequest->save($data)) {
          $response = array(
            'ok'  => true,
            'msg' => 'Approval image has been uploaded successfully.',
            'data' => $file_name,
          );

          $this->loadModel('UserLog');
          $this->UserLog->addLogs('Official Travel Instruction Sheet Authorization', 'Upload Approval Image', $id);
        } else {
          $response = array(
            'ok'  => false,
            'msg' => 'Failed to save file information to database.',
            'data' => $id,
          );
        }
      } else {
        $response = array(
          'ok'  => false,
          'msg' => 'Failed to upload file.',
          'data' => $id,
        );
      }
    } else {
      $response = array(
        'ok'  => false,
        'msg' => 'No file selected or upload error occurred.',
        'data' => $id,
      );
    }

    $this->set(array(
      'response' => $response,
      '_serialize' => 'response'
    ));
  }
}
