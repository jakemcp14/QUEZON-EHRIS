<?php

App::uses('AppController', 'Controller');

class  PostSubcategoriesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'Tblsubcategory'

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

    $conditions['Tblsubcategory.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Tblsubcategory'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Tblsubcategory');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

          'id'            => $datas['Tblsubcategory']['id'],

          'CategoryName'  => $datas['Tblcategory']['CategoryName'],
 
          'Subcategory'   => $datas['Tblsubcategory']['Subcategory'],

          'SubCatDescription' => $datas['Tblsubcategory']['SubCatDescription'],

          'date'          => fdate($datas['Tblsubcategory']['PostingDate'],'m/d/Y')

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['Tblsubcategory']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Tblsubcategory->find('first', array(

      'contain' => array(

        'Tblcategory' => array(
          
          'conditions' => array(

            'Tblcategory.visible' => true

          ),

        ),
      
      ),

      'conditions' => array(

        'Tblsubcategory.visible' => true ,

        'Tblsubcategory.id'      => $id,

      )

    ));

    $data['PostSubCategory'] = $data['Tblsubcategory'];
    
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

    $main = $this->request->data['PostSubCategory'];

    if($this->Tblsubcategory->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Sub Category has been saved.',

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

    $main = $this->request->data['PostSubCategory'];

    if($this->Tblsubcategory->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Sub Category has beed successfully updated.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Sub Category cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Tblsubcategory->findById($id);

    if ($this->Tblsubcategory->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Sub Category has been deleted'

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Sub Category cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}