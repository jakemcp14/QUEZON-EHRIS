<?php

App::uses('AppController', 'Controller');

class EmploymentStatusesController  extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'EmploymentStatus',

    'TypeOfAllowance'

  );
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['EmploymentStatus.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('EmploymentStatus'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('EmploymentStatus');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['EmploymentStatus']['id'],

         'name'         => $datas['EmploymentStatus']['name'],


       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['EmploymentStatus']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->EmploymentStatus->find('first', array(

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

    $main = $this->request->data['EmploymentStatus'];

    // $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->EmploymentStatus->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Employment Status has beed successfully updated.',

        'data' => $this->request->data,

      );

      // $this->loadModel('UserLog');

      // $this->UserLog->addLogs('Allowance', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Type Of Incentive cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function add() {

    $main = $this->request->data['EmploymentStatus'];

    if($this->EmploymentStatus->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Employment Status has been saved.',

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

    $main = $this->EmploymentStatus->findById($id);

    if ($this->EmploymentStatus->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Employment Status has been deleted'

      );

    //   $this->loadModel('UserLog');

		  // $this->UserLog->addLogs('Type Of Leave', 'Delete',$main['TypeOfLeave']['name']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Employment Status cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}