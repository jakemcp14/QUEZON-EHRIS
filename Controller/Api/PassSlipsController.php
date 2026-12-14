<?php

App::uses('CakeEmail', 'Network/Email');

class PassSlipsController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses  = array(

    'Employee',

    'PlantillaOffice',

    'PassSlip',

    'Employee',

    'UserLog'

  );

  public function index()
  {

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search=' . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PassSlip.date_filed = '$date'";

      $conditionsPrint .= '&date=' . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PassSlip.date_filed >= '$start' AND PassSlip.date_filed <= '$end'";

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

      $conditions['status'] = "AND PassSlip.approve = $status";

      $conditionsPrint .= '&status=' . $this->request->query['status'];
    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];

      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND PassSlip.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee=' . $per_employee;
    }

    $this->paginate = array('PassSlip' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PassSlip');

    //transform data

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(

          'id'              =>  $data['PassSlip']['id'],

          'ref_no'          =>  $data['PassSlip']['ref_no'],

          'employee_number' =>  $data['PassSlip']['emp_num'],

          'employee_name'   =>  $data['PassSlip']['employee_name'],

          'reaon'           =>  $data['PassSlip']['reason'],

          'purpose'         =>  $data['PassSlip']['purpose'],

          'designation'     => $data['Employee']['designation'],

          'position_name'   => $data['PlantillaPosition']['name'],

          'office_name'     => $data['PlantillaOffice']['name'],

          'date_filed'      =>  date('m/d/Y', strtotime($data['PassSlip']['date_filed'])),

          'leave_date'      =>  date('m/d/Y h:i:s A', strtotime($data['PassSlip']['leave_date'])),

          'return_date'     =>  date('m/d/Y h:i:s A', strtotime($data['PassSlip']['return_date'])),

          'status'          =>  $data['PassSlip']['approve'],

        );
      }
    }


    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PassSlip']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {

    $main = $this->request->data['PassSlip'];

    $main['date_filed'] = date('Y/m/d', strtotime($main['date_filed']));

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['leave_date'] = date('Y/m/d', strtotime($main['leave_date'])) . ' ' . date('H:i:s A', strtotime($main['leave_time']));

    $main['return_date'] = date('Y/m/d', strtotime($main['return_date'])) . ' ' . date('H:i:s A', strtotime($main['return_time']));

    if ($this->PassSlip->save($main)) {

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

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('pass-slip', 'mytemplate');

              $_SESSION['name'] = @$name;

              $_SESSION['ref_no'] = @$main['ref_no'];

              $_SESSION['emp_num'] = @$main['emp_num'];

              $_SESSION['employee_name'] = @$main['employee_name'];

              $_SESSION['id'] = $this->PassSlip->getLastInsertId();

              $Email->to($email, $name);

              $Email->subject('Pass Slip Application');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'  => true,

        'msg' => 'Pass Slip Application has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Pass Slip Application', 'Add', $main['ref_no']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Pass Slip Application cannot be save this time.',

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

    $data = $this->PassSlip->find('first', array(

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

        'PassSlip.id'    => $id,

        'PassSlip.visible' => true,

      )

    ));

    $data['PassSlip']['date_filed'] = date('m/d/Y', strtotime($data['PassSlip']['date_filed']));

    $data['PassSlip']['leave_date'] = date('m/d/Y h:i:s A', strtotime($data['PassSlip']['leave_date']));

    $data['PassSlip']['return_date'] = date('m/d/Y h:i:s A', strtotime($data['PassSlip']['return_date']));

    $data['PassSlip']['leave_date_only'] = date('m/d/Y', strtotime($data['PassSlip']['leave_date']));

    $data['PassSlip']['return_date_only'] = date('m/d/Y', strtotime($data['PassSlip']['return_date']));

    $data['PassSlip']['leave_time'] = date('h:i:s A', strtotime($data['PassSlip']['leave_date']));

    $data['PassSlip']['return_time'] = date('h:i:s A', strtotime($data['PassSlip']['return_date']));

    $data['PassSlip']['approved_by_name'] = '';

    if (isset($data['PassSlip']['approved_by_id']) && ($data['PassSlip']['approve'] == 1 || $data['PassSlip']['approve'] == 4)) {

      $user = $this->User->findById($data['PassSlip']['approved_by_id']);

      $data['PassSlip']['approved_by_name'] = @$user['User']['name'];
    }

    $data['PassSlip']['confirmed_by_name'] = '';

    if (isset($data['PassSlip']['confirmed_by_id']) && ($data['PassSlip']['approve'] == 1 || $data['PassSlip']['approve'] == 4)) {

      $user = $this->User->findById($data['PassSlip']['confirmed_by_id']);

      $data['PassSlip']['confirmed_by_name'] = @$user['User']['name'];
    }

    $data['PassSlip']['disapproved_by_name'] = '';

    if (isset($data['PassSlip']['disapproved_by_id']) && $data['PassSlip']['approve'] == 2) {

      $user = $this->User->findById($data['PassSlip']['disapproved_by_id']);

      $data['PassSlip']['disapproved_by_name'] = @$user['User']['name'];
    }

    $data['PassSlip']['cancelled_by_name'] = '';

    if (isset($data['PassSlip']['cancelled_by_id']) && $data['PassSlip']['approve'] == 3) {

      $user = $this->User->findById($data['PassSlip']['cancelled_by_id']);

      $data['PassSlip']['cancelled_by_name'] = @$user['User']['name'];
    }


    $response = array(

      'ok'    => true,

      'msg'   => 'View!.',

      'data'  => $data

    );



    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function edit($id = null)
  {

    $main = $this->request->data['PassSlip'];

    $main['date_filed'] = date('Y/m/d', strtotime($main['date_filed']));

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['leave_date'] = date('Y/m/d', strtotime($main['leave_date'])) . ' ' . date('H:i:s A', strtotime($main['leave_time']));

    $main['return_date'] = date('Y/m/d', strtotime($main['return_date'])) . ' ' . date('H:i:s A', strtotime($main['return_time']));

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

    if ($this->PassSlip->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Pass Slip Application has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Pass Slip Application', 'Edit', $main['ref_no']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Pass Slip Application cannot be updated this time.',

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

    $main = $this->PassSlip->findById($id);

    if ($this->PassSlip->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Data has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Pass Slip Application', 'Delete', @$main['PassSlip']['ref_no']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Data cannot be deleted this time.',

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

    $app = $this->PassSlip->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->PassSlip->create();

    if ($this->PassSlip->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['PassSlip']['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $approver = $this->Employee->getEmployee($office['PlantillaOffice']['confirmee_id']);

          if (isset($approver)) {

            $name = @$approver['Employee']['proper_name'];

            $email = @$approver['Employee']['personal_email'];

            if (isset($email)) {

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('pass-slip-approve', 'mytemplate');

              $_SESSION['name'] = @$name;

              $_SESSION['ref_no'] = @$app['PassSlip']['ref_no'];

              $_SESSION['emp_num'] = @$app['PassSlip']['emp_num'];

              $_SESSION['employee_name'] = @$app['PassSlip']['employee_name'];

              $_SESSION['id'] = $id;

              $Email->to($email, $name);

              $Email->subject('Pass Slip Application');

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

        'msg'  => 'Pass Slip Application has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Pass Slip Application', 'Approve', @$app['PassSlip']['ref_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Pass Slip Application coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_confirm($id = null)
  {

    $app = $this->PassSlip->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->PassSlip->create();

    if ($this->PassSlip->save($data)) {

      //EMAIL VERIFICATION

      $employeeData = $this->Employee->getEmployee($app['PassSlip']['employee_id']);

      if (isset($employeeData)) {

        $name = @$employeeData['Employee']['proper_name'];

        $email = @$employeeData['Employee']['personal_email'];



        if (isset($email)) {

          $Email = new CakeEmail();

          $Email->emailFormat('html');

          $Email->template('pass-slip-confirm', 'mytemplate');

          $_SESSION['name'] = @$name;

          $_SESSION['ref_no'] = @$app['PassSlip']['ref_no'];

          $_SESSION['emp_num'] = @$app['PassSlip']['emp_num'];

          $_SESSION['employee_name'] = @$app['PassSlip']['employee_name'];

          $_SESSION['id'] = $id;

          $Email->to($email, $name);

          $Email->subject('Pass Slip Application');

          $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

          $Email->send();
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Pass Slip Application has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Pass Slip Application', 'Confirm', @$app['PassSlip']['ref_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Pass Slip Application coudln\'t confirmed this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_disapprove($id = null)
  {

    $app = $this->PassSlip->findById($id);

    $employee = $this->Employee->findById($app['PassSlip']['employee_id']);

    $user = $this->PassSlip->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->PassSlip->create();

    if ($this->PassSlip->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Pass Slip Application has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Pass Slip Application', 'Disapproved', @$app['PassSlip']['ref_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Pass Slip Application coudln\'t disapprove this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_cancel($id = null)
  {

    $app = $this->PassSlip->findById($id);

    $employee = $this->Employee->findById($app['PassSlip']['employee_id']);

    $user = $this->PassSlip->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->PassSlip->create();

    if ($this->PassSlip->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'Pass Slip Application has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Pass Slip Application', 'Cancel', @$app['PassSlip']['ref_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'Pass Slip Application coudln\'t cancel this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
}
