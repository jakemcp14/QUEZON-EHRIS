<?php

class ShortlistPetsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'ShortlistPet'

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

      $conditions['date'] = " AND DATE(ShortlistPet.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(ShortlistPet.date) >= '$start' AND DATE(ShortlistPet.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = " AND ShortlistPet.status = '$status'"; 

      $conditionsPrint .= '&status='.$status;

    }  

    $this->paginate = array('ShortlistPet'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('ShortlistPet');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['ShortlistPet'];

        $datas[] = array(

          'id'            => $tmp['id'],

          'reference'     => $tmp['reference'],

          'item_num'      => $data['PreliminaryEvaluation']['item_num'],

          'position_name' => $data['PreliminaryEvaluation']['position_name'],

          'pe_no'         => $data['PreliminaryEvaluation']['reference'],

          'salary_grade'  => $data['PreliminaryEvaluation']['salary_grade'],

          'name'          => properCase($data['WalkInApplicant']['full_name']),

          'office_name'   => $data['PreliminaryEvaluation']['office_name'],

          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

          'status'        => $tmp['status'],
        
        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ShortlistPet']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = @$this->request->data['ShortlistPet']; 

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    if($this->ShortlistPet->save($main)){

      $id = $this->ShortlistPet->getLastInsertId();

      $response = array(

        'ok'  =>true,

        'msg' =>'Shortlist PET has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Shortlist PET', 'Add',$main['reference']); 

     }else{

        $response = array(

        'ok'   => false,

        'msg'  => 'Shortlist PET cannot be saved this time.',

        'data' => $this->request->data,

      );

     }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->ShortlistPet->find('first',array(

      'contain' => array(

        'PreliminaryEvaluation' => array(

          'conditions' => array(

            'PreliminaryEvaluation.visible' => true

          ),

        ),

        'WalkInApplicant' => array(

          'conditions' => array(

            'WalkInApplicant.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'ShortlistPet.id' => $id,

        'ShortlistPet.visible' => true,

      )

    ));

    $data['ShortlistPet']['date'] = isset($data['ShortlistPet']['date']) ? fdate($data['ShortlistPet']['date'],'m/d/Y') : null;

    $response = array(

      'ok'    => true,

      'msg'   => 'View!.',

      'data'  => $data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = @$this->request->data['ShortlistPet']; 

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    if($this->ShortlistPet->save($main)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Shortlist PET has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Shortlist PET', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Shortlist PET cannot update this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ShortlistPet->findById($id);

    if($this->ShortlistPet->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Shortlist PET has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Shortlist PET', 'Delete',$main['ShortlistPet']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Shortlist PET cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_passed($id = null){

    $app = $this->ShortlistPet->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['status'] = 1;

    $data['passed_by_id'] = $this->Session->read('Auth.User.id');

    $this->ShortlistPet->create();

    if($this->ShortlistPet->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Shortlist PET has been passed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Shortlist PET', 'Passed',@$app['ShortlistPet']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Shortlist PET coudln\'t passed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_failed($id = null){

    $app = $this->ShortlistPet->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['status'] = 2;

    $data['failed_by_id'] = $this->Session->read('Auth.User.id');

    $this->ShortlistPet->create();

    if($this->ShortlistPet->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Shortlist PET has been failed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Shortlist PET', 'Failed',@$app['ShortlistPet']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Shortlist PET coudln\'t failed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

