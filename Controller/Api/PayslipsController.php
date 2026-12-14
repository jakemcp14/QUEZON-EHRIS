<?php

App::uses('CakeEmail', 'Network/Email');

class PayslipsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'PlantillaOffice',

    'Payslip',

    'PayslipMonth',

    'UserLog',

    'User',

    'ChiefApprover'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';
    
    $conditions['roles'] = '';
    
    if (($this->Session->read('Auth.User.roleId') == '2' || $this->Session->read('Auth.User.roleId') == '5' || $this->Session->read('Auth.User.roleId') == '13' || $this->Session->read('Auth.User.roleId') == '12') && !isset($this->request->query['per_employee'])) {

      $employeeId = $this->Session->read('Auth.User.employeeId'); 

      $chief_approver = $this->ChiefApprover->query("

        SELECT 

          ChiefApprover.*

        FROM  

          chief_approvers as ChiefApprover

        WHERE 

          ChiefApprover.visible = true AND 

          (ChiefApprover.approver_id = $employeeId OR ChiefApprover.confirmee_id = $employeeId)

      ");

      $ids = '';

      if(!empty($chief_approver)){ //FOR APPROVER OF DIVISION CHIEFS

        foreach ($chief_approver as $key => $value) {
          
          if($key == 0){

            $ids .= $value['ChiefApprover']['chief_id'];

          }else{

            $ids .= ', '.$value['ChiefApprover']['chief_id'];

          }

        }

        $conditions['roles'] = "AND Employee.id IN ($ids)";

        $officeId = $this->Session->read('Auth.User.officeId'); 

        if(!is_null($officeId)){
            
          $conditions['roles'] = "AND (Employee.officeId = $officeId OR Employee.id IN ($ids))";

        }

      }else{ // FOR OFFICE APPROVER

        $chiefs = $this->ChiefApprover->find('all', array(

          'conditions' => array(

            'ChiefApprover.visible' => true

          )

        ));

        $ids = '';

        if(!empty($chiefs)){ //FOR APPROVER OF DIVISION CHIEFS

          foreach ($chiefs as $key => $value) {

            if($key == 0){

              $ids .= $value['ChiefApprover']['chief_id'];

            }else{

              $ids .= ', '.$value['ChiefApprover']['chief_id'];

            }

          }

        }

        $officeId = $this->Session->read('Auth.User.officeId'); 

        if(!is_null($officeId)){
            
          $conditions['roles'] = "AND Employee.officeId = $officeId AND Employee.id NOT IN ($ids)";

        }

      }
      
    } 

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Payslip.date_filed = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND Payslip.date_filed >= '$start' AND Payslip.date_filed <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND Payslip.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND Payslip.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('Payslip'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Payslip');

    // var_dump($tmpData);

    //transform data

    $locator = array();

    if(!empty($tmpData)){
      
      foreach ($tmpData as $data) {

        $locator [] = array(

          'id'             => $data['Payslip']['id'],

          'control_no'     => $data['Payslip']['control_no'],

          'emp_num'        => $data['Payslip']['emp_num'],  

          'name'           => properCase($data['Payslip']['employee_name']),

          'office_name'    => $data['PlantillaOffice']['name'],

          'position_name'  => $data['PlantillaPosition']['name'],

          'purpose'        => $data['Payslip']['purpose'],

          'date_filed'     => fdate($data['Payslip']['date_filed'],'m/d/Y'),

          'status'         => $data['Payslip']['approve'],

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $locator,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Payslip']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Payslip'];

    $sub = $this->request->data['PayslipMonth'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    if($this->Payslip->save($main)) {

      $id = $this->Payslip->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['payslip_id'] = $id;

        }

        $this->PayslipMonth->savemany($sub);
      
      }

      $response = array(

        'ok'  => true,

        'msg' => 'Payslip has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Locator Slip', 'Add',$main['control_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Payslip cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
    
  }
  
  public function view($id = null){

    $data = $this->Payslip->find('first',array(

      'contain' => array(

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

        'PayslipMonth' => array(

          'conditions' => array(

            'PayslipMonth.visible' => true

          ),

        ),
        
      ),

      'conditions' => array(

        'Payslip.id'    => $id,

        'Payslip.visible' => true,

      )

    ));

    $data['Payslip']['date_filed'] = !is_null($data['Payslip']['date_filed'])? date('m/d/Y', strtotime($data['Payslip']['date_filed'])):null;

    $data['Payslip']['date_needed'] = !is_null($data['Payslip']['date_needed'])? date('m/d/Y', strtotime($data['Payslip']['date_needed'])):null;

    $data['Payslip']['approved_by_name'] = '';

    if(isset($data['Payslip']['approved_by_id']) && ($data['Payslip']['approve'] == 1 || $data['Payslip']['approve'] == 4)){

      $user = $this->User->findById($data['Payslip']['approved_by_id']);

      $data['Payslip']['approved_by_name'] = @$user['User']['name'];

    }

    $data['Payslip']['confirmed_by_name'] = '';

    if(isset($data['Payslip']['confirmed_by_id']) && ($data['Payslip']['approve'] == 1 || $data['Payslip']['approve'] == 4)){

      $user = $this->User->findById($data['Payslip']['confirmed_by_id']);

      $data['Payslip']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['Payslip']['disapproved_by_name'] = '';

    if(isset($data['Payslip']['disapproved_by_id']) && $data['Payslip']['approve'] == 2){

      $user = $this->User->findById($data['Payslip']['disapproved_by_id']);

      $data['Payslip']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['Payslip']['cancelled_by_name'] = '';

    if(isset($data['Payslip']['cancelled_by_id']) && $data['Payslip']['approve'] == 3){

      $user = $this->User->findById($data['Payslip']['cancelled_by_id']);

      $data['Payslip']['cancelled_by_name'] = @$user['User']['name'];

    }

    $response = array(

      'ok'    =>  true,

      'msg'   =>  'view',

      'data'  =>  $data,

    );

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['Payslip'];

    $sub = $this->request->data['PayslipMonth'];
    
    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date_filed'] = isset($main['date_filed']) ? date('Y-m-d', strtotime($main['date_filed'])) : null;

    $main['date_needed'] = isset($main['date_needed']) ? date('Y-m-d', strtotime($main['date_needed'])) : null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

   if($this->Payslip->save($main)) {
    
      $this->PayslipMonth->updateAll(

        array('PayslipMonth.visible' => 0),

        array('PayslipMonth.payslip_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['payslip_id'] = $id;

        }

        $this->PayslipMonth->savemany($sub);
      
      }

      $response = array(

        'ok'  => true,

        'msg' => 'Payslip has been successfully saved.',
      
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payslip', 'Edit',$main['control_no']); 

    } else {

      $response = array(

      'ok' =>false,

      'msg'=> 'Payslip cannot be saved this time.',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Payslip->findById($id);

    if ($this->Payslip->hide($id)){
    
      $this->PayslipMonth->updateAll(

        array('PayslipMonth.visible' => 0),

        array('PayslipMonth.payslip_id' => $id)

      );

      $response = array(

        'ok' =>true,

        'msg' =>'Payslip has been successfully deleted.',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payslip', 'Delete',@$main['Payslip']['control_no']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Payslip cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->Payslip->findById($id);

    $employee = $this->Employee->findById($app['Payslip']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->Payslip->create();

    if($this->Payslip->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Payslip has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payslip', 'Approve',@$app['Payslip']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Payslip coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->Payslip->findById($id);

    $employee = $this->Employee->findById($app['Payslip']['employee_id']);

    $user = $this->Payslip->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->Payslip->create();

    if($this->Payslip->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Payslip has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payslip', 'Disapproved',@$app['Payslip']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Payslip coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}