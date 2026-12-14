<?php

class FactorsController extends AppController {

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

    $this->paginate = array('Factor' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Factor');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Factor'];

        $dataAll[] = array(

          'id'   => $tmp['id'],

          'name' => $tmp['name'].' - '.$tmp['description'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Factor']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Factor'];

    if($this->Factor->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Factor has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Factor', 'Add',$main['name']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Factor cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Factor->find('first',array(

      'conditions' => array(

        'Factor.id' => $id,

        'Factor.visible' => true,

      )

    ));

    $data['Factor']['optional_factor'] = $data['Factor']['optional_factor'] == false ? 0 : 1;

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

    $main = $this->request->data['Factor'];

    if($this->Factor->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Factor has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Factor', 'Edit',$main['name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Factor cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Factor->findById($id);

    if($this->Factor->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Factor has been successfully deleted.',

        'data' => $main,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Factor', 'Delete',$main['Factor']['name']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Factor cannot be remove this time',

        'data' => $main,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>