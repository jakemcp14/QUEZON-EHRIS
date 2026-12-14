<?php

App::uses('CakeEmail', 'Network/Email');

class EmploymentClearanceController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(


    'Employee',

    'EmploymentClearance',

    'PlantillaOffice'

  );

  public function index($id = null)
  {

    // default page 1

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND EmploymentClearance.date_requested = '$date'";

      $conditionsPrint .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND EmploymentClearance.date_requested >= '$start' AND EmploymentClearance.date_requested <= '$end'";

      $conditionsPrint .= "&startDate=" . $start . "&endDate=" . $end;
    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND EmploymentClearance.approve = $status";

      $conditionsPrint .= '&status=' . $this->request->query['status'];
    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];

      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND EmploymentClearance.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee=' . $per_employee;
    }

    $this->paginate = array('EmploymentClearance' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('EmploymentClearance');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'               => $data['EmploymentClearance']['id'],

          'control_no'       => $data['EmploymentClearance']['control_no'],

          'employee_number'  => $data['EmploymentClearance']['employee_number'],

          'employee_name'    => $data['EmploymentClearance']['employee_name'],

          'office'           => $data['EmploymentClearance']['office'],

          'position'         => $data['EmploymentClearance']['position'],

          'date_requested'   => fdate($data['EmploymentClearance']['date_requested'], 'm/d/Y'),

          'status'           => $data['EmploymentClearance']['approve']

        );
      }
    }

    $response = array(

      'ok'        => true,

      'data'      => $datas,

      'conditionsPrint'      => $conditionsPrint,

      'paginator' => $this->request->params['paging']['EmploymentClearance']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {

    $main = $this->request->data['EmploymentClearance'];

    // debug($main);
    // die;

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;
    if (!isset($main['approve']) || $main['approve'] === '') {
      $main['approve'] = 0;
    }
    if (!isset($main['visible']) || $main['visible'] === '') {
      $main['visible'] = 1;
    }

    if ($this->EmploymentClearance->save($main)) {

      $id = $this->EmploymentClearance->getLastInsertId();

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($main['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $approver = $this->Employee->getEmployee($office['PlantillaOffice']['certify_id']);

          if (isset($approver)) {

            $name = @$approver['Employee']['proper_name'];

            $email = @$approver['Employee']['personal_email'];

            if (isset($email)) {

              if ($email != '') {

                $Email = new CakeEmail();

                $Email->emailFormat('html');

                $Email->template('employment-clearance', 'mytemplate');

                $_SESSION['name'] = @$name;

                $_SESSION['reference'] = $main['control_no'];

                $_SESSION['emp_num'] = $main['employee_number'];

                $_SESSION['employee_name'] = $main['employee_name'];

                $_SESSION['id'] = $id;

                $Email->to($email, $name);

                $Email->subject('Employment Clearance Request');

                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                $Email->send();
              }
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  =>  true,

        'msg' => 'Employment Clearance Request has been successfully saved.',

        'data' =>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Clearance', 'Add', $main['control_no']);
    } else {

      $response = array(

        'ok'  =>  false,

        'msg' => 'Not saved!',

        'data' =>  $this->request->data,

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null)
  {

    // debug($id);

    $data = $this->EmploymentClearance->find('first', array(

      'conditions' => array(

        'EmploymentClearance.visible' => true,

        'EmploymentClearance.id' => $id

      )

    ));


    $data['EmploymentClearance']['date_requested'] = isset($data['EmploymentClearance']['date_requested']) ? fdate($data['EmploymentClearance']['date_requested'], 'm/d/Y') : null;

    $response = array(

      'ok'   => true,

      'data' => $data,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));
  }

  public function edit($id = null)
  {

    $main = $this->request->data['EmploymentClearance'];

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

    if ($this->EmploymentClearance->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Employment Clearance has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Clearance', 'Edit', $main['control_no']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Not updated!',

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

    $main = $this->EmploymentClearance->findById($id);

    if ($this->EmploymentClearance->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Employment Clearance has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Clearance', 'Delete', @$main['EmploymentClearance']['control_no']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Loan cannot be deleted this time.',

        'data' => $id,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_save_amount($id = null)
  {

    $main = $this->request->data['EmploymentClearance'];

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

    if ($this->EmploymentClearance->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Amount details has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Clearance', 'Amount details', $main['control_no']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Not updated!',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_endorse($id = null)
  {

    $app = $this->EmploymentClearance->findById($id);


    // debug($app);
    // die();

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    if ($this->EmploymentClearance->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['EmploymentClearance']['employee_id']);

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

                $Email->template('employment-clearance-endorse', 'mytemplate');

                $_SESSION['name'] = @$name;

                $_SESSION['reference'] = $app['EmploymentClearance']['control_no'];

                $_SESSION['emp_num'] = $app['EmploymentClearance']['employee_number'];

                $_SESSION['employee_name'] = $app['EmploymentClearance']['employee_name'];

                $_SESSION['id'] = $id;

                $Email->to($email, $name);

                $Email->subject('Employment Clearance Request');

                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                $Email->send();
              }
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Employment Clearance Request has been successfully endorsed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Clearance', 'Endorse', $app['EmploymentClearance']['control_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Employment Clearance coudln\'t endorsed this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_approve($id = null)
  {

    $app = $this->EmploymentClearance->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    if ($this->EmploymentClearance->save($data)) {

      $msg = 'Employment Clearance has been successfully approved.';

      try {
        $requestor = $this->Employee->findById($app['EmploymentClearance']['employee_id']);
        $name = @$requestor['Employee']['proper_name'];
        $email = @$requestor['Employee']['personal_email'];

        if (!empty($email)) {
          $Email = new CakeEmail();
          $Email->emailFormat('html');
          $Email->template('employment-clearance-approve', 'mytemplate');

          $_SESSION['name'] = $name;
          $_SESSION['reference'] = $app['EmploymentClearance']['control_no'];
          $_SESSION['emp_num'] = $app['EmploymentClearance']['employee_number'];
          $_SESSION['employee_name'] = $app['EmploymentClearance']['employee_name'];
          $_SESSION['id'] = $id;

          $Email->to($email, $name);
          $Email->subject('Employment Clearance Request');
          $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));
          $Email->send();
        }
      } catch (Exception $exception) {
        CakeLog::write(
          'error',
          'Employment clearance approval was saved, but the notification email failed for record ' . $id . ': ' . $exception->getMessage()
        );
        $msg = 'Employment Clearance was approved, but the notification email could not be sent.';
      }

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => $msg

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Clearance', 'Approved', $app['EmploymentClearance']['control_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Employment Clearance coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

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
