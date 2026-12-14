<?php
App::uses('CakeEmail', 'Network/Email');

class LeaveCancellationRequestsController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses  = array(

    'LeaveCancellationRequest',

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

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search=' . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND LeaveCancellationRequest.date_filed = '$date'";

      $conditionsPrint .= '&date=' . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LeaveCancellationRequest.date_filed >= '$start' AND LeaveCancellationRequest.date_filed <= '$end'";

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

      $conditions['status'] = "AND LeaveCancellationRequest.approve = $status";

      $conditionsPrint .= '&status=' . $this->request->query['status'];
    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];

      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND LeaveCancellationRequest.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee=' . $per_employee;
    }

    $this->paginate = array('LeaveCancellationRequest' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('LeaveCancellationRequest');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'            => $data['LeaveCancellationRequest']['id'],

          'reference'     => $data['LeaveCancellationRequest']['reference'],

          'status'        => $data['LeaveCancellationRequest']['approve'],

          'name'          => $data['LeaveCancellationRequest']['employee_name'],

          'emp_num'       => $data['LeaveCancellationRequest']['emp_num'],

          'reason'        => $data['LeaveCancellationRequest']['reason'],

          'position_name' => $data['PlantillaPosition']['name'],

          'office_name'   => $data['PlantillaOffice']['name'],

          'date_filed'    => date('m/d/Y', strtotime($data['LeaveCancellationRequest']['date_filed'])),

        );
      }
    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['LeaveCancellationRequest']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {

    $main = $this->request->data['LeaveCancellationRequest'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    if ($this->LeaveCancellationRequest->save($main)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($main['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $approver = $this->Employee->getEmployee($office['PlantillaOffice']['approver_id']);

          if (isset($approver)) {

            $name = @$approver['Employee']['proper_name'];

            $email = @$approver['Employee']['personal_email'];

            if (isset($email)) {

              if ($email != '') {

                $Email = new CakeEmail();

                $Email->emailFormat('html');

                $Email->template('leave-cancellation-endorse', 'mytemplate');

                $_SESSION['name'] = @$name;

                $_SESSION['reference'] = @$main['reference'];

                $_SESSION['emp_num'] = @$main['emp_num'];

                $_SESSION['employee_name'] = @$main['employee_name'];

                $_SESSION['id'] = $this->LeaveCancellationRequest->getLastInsertId();

                $Email->to($email, $name);

                $Email->subject('Leave Cancellation Request');

                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                $Email->send();
              }
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  => true,

        'msg' => 'Leave Cancellation Request has been Saved!.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Cancellation Request', 'Add', $main['reference']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Leave Cancellation Request cannot be save this time.',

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

    $data = $this->LeaveCancellationRequest->find('first', array(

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

        'LeaveCancellationRequest.id'    => $id,

        'LeaveCancellationRequest.visible' => true,

      )

    ));

    $data['LeaveCancellationRequest']['date_filed'] = !is_null($data['LeaveCancellationRequest']['date_filed']) ? date('m/d/Y', strtotime($data['LeaveCancellationRequest']['date_filed'])) : null;

    $data['LeaveCancellationRequest']['approved_by_name'] = '';

    if (isset($data['LeaveCancellationRequest']['approved_by_id']) && ($data['LeaveCancellationRequest']['approve'] == 1 || $data['LeaveCancellationRequest']['approve'] == 4)) {

      $user = $this->User->findById($data['LeaveCancellationRequest']['approved_by_id']);

      $data['LeaveCancellationRequest']['approved_by_name'] = @$user['User']['name'];
    }

    $data['LeaveCancellationRequest']['confirmed_by_name'] = '';

    if (isset($data['LeaveCancellationRequest']['confirmed_by_id']) && ($data['LeaveCancellationRequest']['approve'] == 1 || $data['LeaveCancellationRequest']['approve'] == 4)) {

      $user = $this->User->findById($data['LeaveCancellationRequest']['confirmed_by_id']);

      $data['LeaveCancellationRequest']['confirmed_by_name'] = @$user['User']['name'];
    }

    $data['LeaveCancellationRequest']['disapproved_by_name'] = '';

    if (isset($data['LeaveCancellationRequest']['disapproved_by_id']) && $data['LeaveCancellationRequest']['approve'] == 2) {

      $user = $this->User->findById($data['LeaveCancellationRequest']['disapproved_by_id']);

      $data['LeaveCancellationRequest']['disapproved_by_name'] = @$user['User']['name'];
    }

    $data['LeaveCancellationRequest']['cancelled_by_name'] = '';

    if (isset($data['LeaveCancellationRequest']['cancelled_by_id']) && $data['LeaveCancellationRequest']['approve'] == 3) {

      $user = $this->User->findById($data['LeaveCancellationRequest']['cancelled_by_id']);

      $data['LeaveCancellationRequest']['cancelled_by_name'] = @$user['User']['name'];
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

    $main = $this->request->data['LeaveCancellationRequest'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

    if ($this->LeaveCancellationRequest->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Leave Cancellation Requestt has been Successfully Updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Cancellation Request', 'Edit', $main['reference']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Leave Cancellation Request cannot be updated this time.',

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

    $main = $this->LeaveCancellationRequest->findById($id);

    if ($this->LeaveCancellationRequest->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Leave Cancellation Request has been Successfully Deleted!.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Cancellation Request', 'Delete', $main['LeaveCancellationRequest']['reference']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Leave Cancellation Request cannot be deleted this time.',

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

    $app = $this->LeaveCancellationRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->LeaveCancellationRequest->create();

    if ($this->LeaveCancellationRequest->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['LeaveCancellationRequest']['employee_id']);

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

              $Email->template('leave-cancellation-request-approve', 'mytemplate');

              $_SESSION['name'] = @$name;

              $_SESSION['ref_no'] = @$app['LeaveCancellationRequest']['reference'];

              $_SESSION['emp_num'] = @$app['LeaveCancellationRequest']['emp_num'];

              $_SESSION['employee_name'] = @$app['LeaveCancellationRequest']['employee_name'];

              $_SESSION['id'] = $id;

              $Email->to($email, $name);

              $Email->subject('Leave Cancellation Request');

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

        'msg'  => 'Leave cancellation request has been approved!'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Cancellation Request', 'Approve', @$app['LeaveCancellationRequest']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Leave Cancellation Request coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_confirm($id = null)
  {

    $app = $this->LeaveCancellationRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $data['vehicle_use'] = @$this->request->data['explanation'];

    $this->LeaveCancellationRequest->create();

    if ($this->LeaveCancellationRequest->save($data)) {

      //EMAIL VERIFICATION

      $employeeData = $this->Employee->getEmployee($app['LeaveCancellationRequest']['employee_id']);

      if (isset($employeeData)) {

        $name = @$employeeData['Employee']['proper_name'];

        $email = @$employeeData['Employee']['personal_email'];

        if (isset($email)) {

          $Email = new CakeEmail();

          $Email->emailFormat('html');

          $Email->template('dtr-manual-entry-request-confirm', 'mytemplate');

          $_SESSION['name'] = @$name;

          $_SESSION['reference'] = @$app['LeaveCancellationRequest']['reference'];

          $_SESSION['emp_num'] = @$app['LeaveCancellationRequest']['emp_num'];

          $_SESSION['employee_name'] = @$app['LeaveCancellationRequest']['employee_name'];

          $_SESSION['id'] = $id;

          $Email->to($email, $name);

          $Email->subject('Leave Cancellation Request');

          $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

          $Email->send();
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Leave cancellation request has been approved!'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Cancellation Request', 'Confirm', @$app['LeaveCancellationRequest']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Leave Cancellation Request coudln\'t confirmed this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_disapprove($id = null)
  {

    $app = $this->LeaveCancellationRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->LeaveCancellationRequest->create();

    if ($this->LeaveCancellationRequest->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Leave Cancellation Request has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Cancellation Request', 'Disapproved', @$app['LeaveCancellationRequest']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Leave Cancellation Request coudln\'t disapprove this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_cancel($id = null)
  {

    $app = $this->LeaveCancellationRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->LeaveCancellationRequest->create();

    if ($this->LeaveCancellationRequest->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Leave Cancellation Request has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave Cancellation Request', 'Cancel', @$app['LeaveCancellationRequest']['reference']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Leave Cancellation Request coudln\'t cancel this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
