<?php

App::uses('CakeEmail', 'Network/Email');

class LawopController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(


    'Employee',

    'LawopRequest',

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

      $conditions['date'] = "AND LawopRequest.date_requested = '$date'";

      $conditionsPrint .= "&date=" . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LawopRequest.date_requested >= '$start' AND LawopRequest.date_requested <= '$end'";

      $conditionsPrint .= "&startDate=" . $start . "&endDate=" . $end;
    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND LawopRequest.approve = $status";

      $conditionsPrint .= '&status=' . $this->request->query['status'];
    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];

      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND LawopRequest.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee=' . $per_employee;
    }

    $this->paginate = array('LawopRequest' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('LawopRequest');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'               => $data['LawopRequest']['id'],

          'control_no'       => $data['LawopRequest']['control_no'],

          'employee_number'  => $data['LawopRequest']['employee_number'],

          'employee_name'    => $data['LawopRequest']['employee_name'],

          'office'           => $data['LawopRequest']['office'],

          'position'         => $data['LawopRequest']['position'],

          'date_requested'   => fdate($data['LawopRequest']['date_requested'], 'm/d/Y'),

          'status'           => $data['LawopRequest']['approve']

        );
      }
    }

    $response = array(

      'ok'        => true,

      'data'      => $datas,

      'conditionsPrint'      => $conditionsPrint,

      'paginator' => $this->request->params['paging']['LawopRequest']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {

    $main = $this->request->data['LawopRequest'];

    // debug($main);
    // die;

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

    if ($this->LawopRequest->save($main)) {

      $id = $this->LawopRequest->getLastInsertId();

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

                $Email->template('employment-lawop', 'mytemplate');

                $_SESSION['name'] = @$name;

                $_SESSION['reference'] = $main['control_no'];

                $_SESSION['emp_num'] = $main['employee_number'];

                $_SESSION['employee_name'] = $main['employee_name'];

                $_SESSION['id'] = $id;

                $Email->to($email, $name);

                $Email->subject('Employment Lawop Request');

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

        'msg' => 'Employment Lawop  Request has been successfully saved.',

        'data' =>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Lawop Request', 'Add', $main['control_no']);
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

    $data = $this->LawopRequest->find('first', array(

      'conditions' => array(

        'LawopRequest.visible' => true,

        'LawopRequest.id' => $id

      )

    ));


    $data['LawopRequest']['date_requested'] = isset($data['LawopRequest']['date_requested']) ? fdate($data['LawopRequest']['date_requested'], 'm/d/Y') : null;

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

    $main = $this->request->data['LawopRequest'];

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

    if ($this->LawopRequest->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Lawop  Request has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Lawop  Request', 'Edit', $main['control_no']);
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

    $main = $this->LawopRequest->findById($id);

    if ($this->LawopRequest->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Employment Lawop Request has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Lawop Request', 'Delete', @$main['LawopRequest']['control_no']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Lawop Request cannot be deleted this time.',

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

    $main = $this->request->data['LawopRequest'];

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

    if ($this->LawopRequest->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Amount details has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Lawop Request', 'Amount details', @$main['control_no']);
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

    $app = $this->LawopRequest->findById($id);


    // debug($app);
    // die();

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    if ($this->LawopRequest->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['LawopRequest']['employee_id']);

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

                $Email->template('employment-lawop-endorse', 'mytemplate');

                $_SESSION['name'] = @$name;

                $_SESSION['reference'] = $app['LawopRequest']['control_no'];

                $_SESSION['emp_num'] = $app['LawopRequest']['employee_number'];

                $_SESSION['employee_name'] = $app['LawopRequest']['employee_name'];

                $_SESSION['id'] = $id;

                $Email->to($email, $name);

                $Email->subject('Employment LawopRequest Request');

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

        'msg'  => 'Employment Lawop Request  has been successfully endorsed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment Lawop Request', 'Endorse', @$app['LawopRequest']['control_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Employment Lawop Request coudln\'t endorsed this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_approve($id = null)
  {
    $app = $this->LawopRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    if ($this->LawopRequest->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['LawopRequest']['employee_id']);

      $name = @$requestor['Employee']['proper_name'];

      $email = @$requestor['Employee']['personal_email'];



      if (isset($requestor)) {

        if (isset($email)) {

          if ($email != '') {

            $Email = new CakeEmail();

            $Email->emailFormat('html');

            $Email->template('employment-lawop-approve', 'mytemplate');

            $_SESSION['name'] = @$name;

            $_SESSION['reference'] = $app['LawopRequest']['control_no'];

            $_SESSION['emp_num'] = $app['LawopRequest']['employee_number'];

            $_SESSION['employee_name'] = $app['LawopRequest']['employee_name'];

            $_SESSION['id'] = $id;

            $Email->to($email, $name);

            $Email->subject('Employment LawopRequest Request');

            $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

            $Email->send();
          }
        }
      }
      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Employment Lawop Request has been successfully approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employment LawopRequest', 'Approved', @$app['LawopRequest']['control_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Employment LawopRequest coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
  
  public function api_disapprove($id = null)
  {
      $app = $this->LawopRequest->findById($id);

      $data['id'] = $id;
      $data['approve'] = 3; // was hardcoded to 2 — duplicates "approve" status, should be disapprove
      $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');
      $data['disapproved_reason'] = @$this->request->data['explanation'];

      if ($this->LawopRequest->save($data)) {

          $response = array(
              'ok'   => true,
              'data' => $data,
              'msg'  => 'Employment Lawop Request has been disapproved.'
          );

          $this->loadModel('UserLog');
          $this->UserLog->addLogs('Employment Lawop Request', 'Disapproved', @$app['LawopRequest']['control_no']);
      } else {
          $response = array(
              'ok'   => false,
              'data' => $data,
              'msg'  => 'Employment Lawop Request couldn\'t be disapproved this time.'
          );
      }

      $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
      ));
  }

  public function api_cancel($id = null)
  {
      $app = $this->LawopRequest->findById($id);

      $data['id'] = $id;
      $data['approve'] = 4; // matches CANCELLED status shown in your view (approve == 4)
      $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');
      $data['cancelled_reason'] = @$this->request->data['explanation'];

      if ($this->LawopRequest->save($data)) {

          $response = array(
              'ok'   => true,
              'data' => $data,
              'msg'  => 'Employment Lawop Request has been cancelled.'
          );

          $this->loadModel('UserLog');
          $this->UserLog->addLogs('Employment Lawop Request', 'Cancelled', @$app['LawopRequest']['control_no']);
      } else {
          $response = array(
              'ok'   => false,
              'data' => $data,
              'msg'  => 'Employment Lawop Request couldn\'t be cancelled this time.'
          );
      }

      $this->set(array(
          'response' => $response,
          '_serialize' => 'response'
      ));
  }

  // public function api_disapprove($id = null)
  // {

  //   $app = $this->LeaveApplication->findById($id);

  //   $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

  //   $user = $this->LeaveApplication->findById($this->Session->read('Auth.User.id'));

  //   $data['id'] = $id;

  //   $data['half_day'] = $app['LeaveApplication']['half_day'];

  //   $data['approve'] = 2;

  //   $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

  //   $data['disapproved_reason'] = @$this->request->data['explanation'];

  //   $this->LeaveApplication->create();

  //   if ($this->LeaveApplication->save($data)) {

  //     $this->LeaveCreditComputation->updateAll(

  //       array('LeaveCreditComputation.visible' => 0),

  //       array('LeaveCreditComputation.leave_id' => $id)

  //     );

  //     $response = array(

  //       'ok'   => true,

  //       'data' => $data,

  //       'msg'  => 'Application has been disapproved.'

  //     );

  //     $this->loadModel('UserLog');

  //     $this->UserLog->addLogs('Leave Application', 'Disapproved', @$app['LeaveApplication']['reference']);
  //   } else {

  //     $response = array(

  //       'ok'   => false,

  //       'data' => $data,

  //       'msg'  => 'Leave Application coudln\'t disapprove this time.'

  //     );
  //   }

  //   $this->set(array(

  //     'response' => $response,

  //     '_serialize' => 'response'

  //   ));
  // }

  // public function api_cancel($id = null)
  // {

  //   $app = $this->LeaveApplication->findById($id);

  //   $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

  //   $user = $this->LeaveApplication->findById($this->Session->read('Auth.User.id'));

  //   $data['id'] = $id;

  //   $data['half_day'] = $app['LeaveApplication']['half_day'];

  //   $data['approve'] = 3;

  //   $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

  //   $data['cancelled_reason'] = @$this->request->data['explanation'];

  //   $this->LeaveApplication->create();

  //   if ($this->LeaveApplication->save($data)) {

  //     $this->LeaveCreditComputation->updateAll(

  //       array('LeaveCreditComputation.visible' => 0),

  //       array('LeaveCreditComputation.leave_id' => $id)

  //     );

  //     $response = array(

  //       'ok'   => true,

  //       'data' => $data,

  //       'msg'  => 'Application has been cancelled.'

  //     );

  //     $this->loadModel('UserLog');

  //     $this->UserLog->addLogs('Leave Application', 'Cancelled', @$app['LeaveApplication']['reference']);
  //   } else {

  //     $response = array(

  //       'ok'   => false,

  //       'data' => $data,

  //       'msg'  => 'Leave Application coudln\'t cancel this time.'

  //     );
  //   }

  //   $this->set(array(

  //     'response' => $response,

  //     '_serialize' => 'response'

  //   ));
  // }
}
