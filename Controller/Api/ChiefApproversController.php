<?php

class ChiefApproversController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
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

    $this->paginate = array('ChiefApprover' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('ChiefApprover');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['ChiefApprover'];

        $dataAll[] = array(

          'id'              => $tmp['id'],

          'code'            => $tmp['code'],
     
          'chief_name'      => properCase($tmp['chief_name']),

          'approver_name'   => properCase($tmp['approver_name']),

          'confirmee_name'  => properCase($tmp['confirmee_name']),

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['ChiefApprover']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['ChiefApprover'];

    if($this->ChiefApprover->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Chief Approver has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Chief Approver', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Chief Approver cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->ChiefApprover->find('first',array(

      'conditions' => array(

        'ChiefApprover.id' => $id,

        'ChiefApprover.visible' => true,

      )

    ));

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

    $main = $this->request->data['ChiefApprover'];

    if($this->ChiefApprover->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Chief Approver has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Chief Approver', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Chief Approver cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ChiefApprover->findById($id);

    if($this->ChiefApprover->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Chief Approver has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Chief Approver', 'Delete',$main['ChiefApprover']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Chief Approver cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>