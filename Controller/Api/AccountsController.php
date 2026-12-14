<?php

App::uses('AppController', 'Controller');

class AccountsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'UserLog', 'Account'

  );  

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Account' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Account');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Account'];

        $dataAll[] = array(

          'id'         => $tmp['id'],

          'code'       => $tmp['code'].'-'.$tmp['code2'].'-'.$tmp['code3'],

          'sl_code'    => $tmp['sl_code'],

          'name'       => $tmp['name'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'paginator'=>$this->request->params['paging']['Account']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->Account->findById($id);

    $response = array(

      'response'=>true,

      'result'=>$data

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $this->request->data = $this->request->input('json_decode', true);

    $this->Account->create();

    $header = @$this->request->data['Account']['header'];

    if (is_null($header))  $this->request->data['Account']['header'] = 0;

    if($this->Account->save($this->request->data)){

      $response = array(

        'ok'=>true,

        'msg'=>'Account has been saved.'

      );

    }

    $this->loadModel('UserLog');

    if(@$this->request->data['Account']['edit']){

      $this->UserLog->addLogs('Account Code', 'Edit',@$this->request->data['Account']['code']);

    }else{

      $this->UserLog->addLogs('Account Code', 'Add',@$this->request->data['Account']['code']);

    }


    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'  

    ));

  }

  public function edit($id = null){

    $this->request->data = $this->request->input('json_decode', true);

    if($this->Account->save($this->request->data)){

      $response = array(

        'ok'=>true,

        'msg'=>'Account has been saved.'

      );

      $this->loadModel('UserLog');
      
      $this->UserLog->addLogs('Account', 'Edit',@$this->request->data['Account']['code']);

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    if ($this->Account->hide($id)) {

      $response = array(

        'ok'   => true,

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account', 'Delete');

    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}