<?php

App::uses('AppController', 'Controller');

class PostCategoriesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'Tblcategory'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['Tblcategory.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Tblcategory'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Tblcategory');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

          'id'            => $datas['Tblcategory']['id'],
 
          'CategoryName'  => $datas['Tblcategory']['CategoryName'],

          'Description'   => $datas['Tblcategory']['Description'],

          'date'          => fdate($datas['Tblcategory']['PostingDate'],'m/d/Y')

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['Tblcategory']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Tblcategory->find('first', array(

      'conditions' => array(

        'Tblcategory.visible' => true ,

        'Tblcategory.id'      => $id,

      )

    ));

    $data['PostCategory'] = $data['Tblcategory'];
    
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

    $main = $this->request->data['PostCategory'];

    if($this->Tblcategory->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Category has been saved.',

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

  public function edit($id = null){

    $main = $this->request->data['PostCategory'];

    if($this->Tblcategory->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Category has beed successfully updated.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Category cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Tblcategory->findById($id);

    if ($this->Tblcategory->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Category has been deleted'

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Category cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}