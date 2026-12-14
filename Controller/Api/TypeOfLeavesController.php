<?php

App::uses('AppController', 'Controller');

class TypeOfLeavesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['TypeOfLeave.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('TypeOfLeave'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('TypeOfLeave');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['TypeOfLeave']['id'],

         'name'         => $datas['TypeOfLeave']['name']

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['TypeOfLeave']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->TypeOfLeave->find('first', array(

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

    $main = $this->request->data['TypeOfLeave'];

    if($this->TypeOfLeave->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Type Of Leave has been saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      if(@$this->request->data['TypeOfLeave']['action'] == 'edit'){

        $this->UserLog->addLogs('Type Of Leave', 'Edit',@$main['name']);

      }else{

        $this->UserLog->addLogs('Type Of Leave', 'Add', ' ');

      }
	    
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function delete($id = null) {

    $main = $this->TypeOfLeave->findById($id);

    if ($this->TypeOfLeave->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Data has been deleted'

      );

      $this->loadModel('UserLog');

		  $this->UserLog->addLogs('Type Of Leave', 'Delete',$main['TypeOfLeave']['name']);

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