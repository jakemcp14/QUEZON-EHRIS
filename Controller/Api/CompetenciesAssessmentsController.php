<?php

class CompetenciesAssessmentsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'CompetenciesAssessment',

    'CompetenciesAssessmentSub',

    'CompetenciesAssessmentAnswer'

  );
  
  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(CompetenciesAssessment.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(CompetenciesAssessment.date) >= '$start' AND DATE(CompetenciesAssessment.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND CompetenciesAssessment.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND CompetenciesAssessment.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('CompetenciesAssessment'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('CompetenciesAssessment');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $Assesment){

        $c_assessment = $Assesment['CompetenciesAssessment'];

        $assesments[] = array(

          'id'             => $c_assessment['id'],
     
          'control_no'     => $c_assessment['control_no'],
     
          'emp_num'        => $c_assessment['emp_num'],

          'employee_name'  => properCase($c_assessment['employee_name']),

          'position_name'  => $c_assessment['position_name'],

          'office_name'    => $c_assessment['office_name'],

          'status'         => $c_assessment['approve'],

          'date'           => fdate($c_assessment['date'],'m/d/Y'),

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['CompetenciesAssessment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['CompetenciesAssessment'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $sub = $this->request->data['CompetenciesAssessmentSub'];

    $answer = $this->request->data['CompetenciesAssessmentAnswer'];

    if($this->CompetenciesAssessment->save($main)) {

      $id = $this->CompetenciesAssessment->getLastInsertId();

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['id'] = NULL;

          $sub[$key]['competencies_assessment_id'] = $id;

          $this->CompetenciesAssessmentSub->create();

          $this->CompetenciesAssessmentSub->save($sub[$key]);

          $sub_id = $this->CompetenciesAssessmentSub->getLastInsertId();
        
          if(!empty($answer)){

            foreach ($answer as $keys => $values) {

              if($value['competency_id'] == $values['competency_id']){

                $answer[$keys]['competencies_assessment_id'] = $id;

                $answer[$keys]['sub_id'] = $sub_id;

              }

            }

          }

        }

        $this->CompetenciesAssessmentAnswer->create();

        $this->CompetenciesAssessmentAnswer->saveMany($answer);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Competency Assessment has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Maintenance', 'Add');

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Competency cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->CompetenciesAssessment->find('first',array(

      'contain' => array(

        'CompetenciesAssessmentSub' => array(

          'CompetenciesAssessmentAnswer' => array(

            'conditions' => array(

              'CompetenciesAssessmentAnswer.visible' => true

            )

          ),

          'conditions' => array(

            'CompetenciesAssessmentSub.visible' => true

          )

        ),

        'CompetenciesAssessmentAnswer' => array(

          'conditions' => array(

            'CompetenciesAssessmentAnswer.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'CompetenciesAssessment.id' => $id,

        'CompetenciesAssessment.visible' => true,

      )

    ));


    $data['CompetenciesAssessment']['date'] = !is_null($data['CompetenciesAssessment']['date'])? date('m/d/Y', strtotime($data['CompetenciesAssessment']['date'])):null;

    $response = array(

        'ok'    =>true,

        'msg'   =>'View!.',

        'data'  =>$data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['CompetenciesAssessment'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $sub = $this->request->data['CompetenciesAssessmentSub'];

    $answer = $this->request->data['CompetenciesAssessmentAnswer'];

    // var_dump($answer);

    if($this->CompetenciesAssessment->save($main)) {

      if(!empty($answer)){
        
        foreach ($answer as $key => $value) {

          $this->CompetenciesAssessmentAnswer->save($value);

        }

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Competency Assesment has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Assesment', 'Edit');

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Competency cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->CompetenciesAssessment->findById($id);

    if($this->CompetenciesAssessment->hide($id)){

      $this->CompetenciesAssessmentSub->updateAll(

        array('CompetenciesAssessmentSub.visible' => 0),

        array('CompetenciesAssessmentSub.competencies_assessment_id' => $id)

      );

      $this->CompetenciesAssessmentAnswer->updateAll(

        array('CompetenciesAssessmentAnswer.visible' => 0),

        array('CompetenciesAssessmentAnswer.competencies_assessment_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Competency Assessment has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Assessment', 'Delete'); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Competency Assessment cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->CompetenciesAssessment->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $data['approved_by_name'] = $this->Session->read('Auth.User.last_name').', '.$this->Session->read('Auth.User.first_name');

    $this->CompetenciesAssessment->create();

    if($this->CompetenciesAssessment->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Competenciy Assessment has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Assessment', 'Approve',@$app['CompetenciesAssessment']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Competency Assessment coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->CompetenciesAssessment->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $data['confirmed_by_name'] = $this->Session->read('Auth.User.last_name').', '.$this->Session->read('Auth.User.first_name');

    $this->CompetenciesAssessment->create();

    if($this->CompetenciesAssessment->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Competency Assessment has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Assessment', 'Confirm',@$app['CompetenciesAssessment']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Request for Vehicle coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->CompetenciesAssessment->findById($id);

    $user = $this->CompetenciesAssessment->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $data['disapproved_by_name'] = $this->Session->read('Auth.User.last_name').', '.$this->Session->read('Auth.User.first_name');

    $this->CompetenciesAssessment->create();

    if($this->CompetenciesAssessment->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Competency Assessment has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Assessment', 'Disapproved',@$app['CompetenciesAssessment']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Competency Assessment coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->CompetenciesAssessment->findById($id);

    $user = $this->CompetenciesAssessment->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $data['cancelled_by_name'] = $this->Session->read('Auth.User.last_name').', '.$this->Session->read('Auth.User.first_name');

    $this->CompetenciesAssessment->create();

    if($this->CompetenciesAssessment->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Competency Assessment has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Competency Assessment', 'Cancel',@$app['CompetenciesAssessment']['control_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Competency Assessment coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}

?>