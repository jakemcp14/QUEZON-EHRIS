<?php

App::uses('AppController', 'Controller');

class DepartmentsController extends AppController {
  
  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index(){

    //default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page']:1;
    
    // default conditions

    $conditions = array ();

    $conditions['Department.visible'] = true;
    
    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['OR'] = array(

        'Department.name LIKE'        => "%$search%",   

        'Department.code LIKE'        => "%$search%",   

        'Department.description'        => "%$search%",  

      );

    }

    // paginate data 

    $paginatorSettings = array(

      'conditions' => $conditions,

      'limit'      => 25,

      'page'       => $page,

      'order' => array(
    
      )

    );

    $modelName = 'Department';

    $this->Paginator->settings = $paginatorSettings;

    $tmpData     = $this->Paginator->paginate($modelName);

    $paginator = $this->request->params['paging'][$modelName];
    
    // transform data

    $depts = array();

    foreach ($tmpData as  $data) {
   
      $depts[] = array(

        'id'              => $data['Department']['id'],

        'name'            => $data['Department']['name'],

        'description'     => $data['Department']['description'],

      );

    }
    
    $response = array(

      'ok'  =>true,

      'data'=> $depts,

      'paginator'  => $paginator

    );
       
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
  
  public function view($id = null){

    $data = $this->Department->find('first', array(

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

    if($this->Department->validSave($this->request->data['Department'])) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Department has been saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

		    $this->UserLog->addLogs('Department', 'Add');

    } else {

       $response = array(

        'ok'  =>true,

        // 'msg' =>'TestManagement account has been saved.',

        'data'=>$this->request->data

      );

    }
      
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }  

  public function delete($id = null) {

    if ($this->Department->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Data has been deleted'

      );

      $this->loadModel('UserLog');

		  $this->UserLog->addLogs('Department', 'Delete');

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Data cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
    
}