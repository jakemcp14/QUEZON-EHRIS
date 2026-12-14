<?php

class ShortListsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'ShortList'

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

      $conditions['date'] = " AND DATE(ShortList.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(ShortList.date) >= '$start' AND DATE(ShortList.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = " AND ShortList.status = '$status'"; 

      $conditionsPrint .= '&status='.$status;

    }  

    $this->paginate = array('ShortList'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('ShortList');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['ShortList'];

        $datas[] = array(

          'id'            => $tmp['id'],

          'reference'     => $tmp['reference'],

          'item_num'      => $tmp['item_num'],

          'position_name' => $tmp['position_name'],

          'pe_code'       => $tmp['pe_code'],

          'salary_grade'  => $tmp['salary_grade'],

          'name'          => properCase($tmp['applicant_name']),

          'office_name'   => $tmp['office_name'],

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

      'paginator' => $this->request->params['paging']['ShortList']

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

    $main = @$this->request->data['ShortList']; 

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    if($this->ShortList->save($main)){

      $id = $this->ShortList->getLastInsertId();

      $response = array(

        'ok'  =>true,

        'msg' =>'Shortl List for interview has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Short List for interview', 'Add',$main['reference']); 

     }else{

        $response = array(

        'ok'   => false,

        'msg'  => 'Short List for interview cannot be saved this time.',

        'data' => $this->request->data,

      );

     }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->ShortList->find('first',array(

      'conditions' => array(

        'ShortList.id' => $id,

        'ShortList.visible' => true,

      )

    ));

    $data['ShortList']['date'] = isset($data['ShortList']['date']) ? fdate($data['ShortList']['date'],'m/d/Y') : null;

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

    $main = @$this->request->data['ShortList']; 

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    if($this->ShortList->save($main)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Short List for interview has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Short List for interview', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Short List for interview cannot update this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ShortList->findById($id);

    if($this->ShortList->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Short List for interview has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Short List for interview', 'Delete',$main['ShortList']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Short List for interview cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_passed($id = null){

    $app = $this->ShortList->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['status'] = 1;

    $data['passed_by_id'] = $this->Session->read('Auth.User.id');

    $this->ShortList->create();

    if($this->ShortList->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Short List for interview has been passed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Short List for interview', 'Passed',@$app['ShortList']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Short List for interview coudln\'t passed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_failed($id = null){

    $app = $this->ShortList->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['status'] = 2;

    $data['failed_by_id'] = $this->Session->read('Auth.User.id');

    $this->ShortList->create();

    if($this->ShortList->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Short List for interview has been failed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Short List for interview', 'Failed',@$app['ShortList']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Short List for interview coudln\'t failed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

