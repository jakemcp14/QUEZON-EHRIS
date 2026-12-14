<?php

App::uses('AppController', 'Controller');

class TypeOfAgencyAwardsController extends AppController {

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

    $conditions['TypeOfAgencyAward.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('TypeOfAgencyAward'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('TypeOfAgencyAward');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['TypeOfAgencyAward']['id'],

         'name'         => $datas['TypeOfAgencyAward']['name']

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['TypeOfAgencyAward']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->TypeOfAgencyAward->find('first', array(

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

  public function edit($id = null){

    $main = $this->request->data['TypeOfAgencyAward'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->TypeOfAgencyAward->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Type Of Agency Award has beed successfully updated.',

        'data' => $this->request->data,

      );

      // $this->loadModel('UserLog');

      // $this->UserLog->addLogs('Allowance', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Type Of Agency Award cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function add() {

    $main = $this->request->data['TypeOfAgencyAward'];

    if($this->TypeOfAgencyAward->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Type Of Agency Award has been saved.',

        'data'=>$this->request->data

      );
	    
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

    $main = $this->TypeOfAgencyAward->findById($id);

    if ($this->TypeOfAgencyAward->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Type Of Agency Award has been deleted'

      );

    //   $this->loadModel('UserLog');

		  // $this->UserLog->addLogs('Type Of Leave', 'Delete',$main['TypeOfLeave']['name']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Type Of Agency Award cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}