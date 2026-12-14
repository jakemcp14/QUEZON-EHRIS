<?php

App::uses('AppController', 'Controller');

class CseController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Cse'

  );
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['Cse.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Cse'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Cse');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Cse']['id'],

         'name'         => $datas['Cse']['name']

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['Cse']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Cse->find('first', array(

      'conditions' => array(

        'visible' => true ,

        'id'      => $id,

      )

    ));

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
      
		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response'

		));

	}

  public function add() {

    $main = $this->request->data['Cse'];

    if($this->Cse->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Civil Service Eligibility has been saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Civil Service Eligibility', 'Add',$main['name']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'msg' =>'Civil Service Eligibility cannot be save this time.',

        'data'=>$this->request->data

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Cse'];

    if($this->Cse->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Civil Service Eligibility has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Civil Service Eligibility', 'Edit',$main['name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Civil Service Eligibility cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Cse->findById($id);

    if ($this->Cse->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Civil Service Eligibility has been deleted'

      );

      $this->loadModel('UserLog');

		  $this->UserLog->addLogs('Civil Service Eligibility', 'Delete',$main['Cse']['name']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Civil Service Eligibility cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}