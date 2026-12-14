<?php
App::uses('AppController', 'Controller');

class CategoriesController extends AppController{

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'CategoryDescription',

    'Category'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Category'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Category');

    //transform data

    $category = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $Category){

        $category[] = array(

          'id'           =>  $Category['Category']['id'],

          'name'         =>  ProperCase($Category['Category']['name']),

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$category,

      'paginator' => $this->request->params['paging']['Category']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['Category'];

    $description = $this->request->data['CategoryDescription'];

    if($this->Category->save($main)) {

      $id = $this->Category->getLastInsertId();
      
      if(!empty($description)){
        
        foreach ($description as $key => $value) {
          
          $description[$key]['categoryId'] = $id;
        
        }
        
        $this->CategoryDescription->saveMany($description);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Category has beed successfully saved.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Category cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->Category->find('first',array(

      'contain' => array(

        'CategoryDescription' => array(

          'conditions' => array(

            'CategoryDescription.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Category.id'    => $id,

        'Category.visible' => true,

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

    $main = $this->request->data['Category'];

    $description = $this->request->data['CategoryDescription'];

    if($this->Category->save($main)) {

      $this->CategoryDescription->updateAll(

        array('CategoryDescription.visible' => 0),

        array('CategoryDescription.categoryId' => $id)

      );
     
      if(!empty($description)){
      
        foreach ($description as $key => $value) {
        
          $description[$key]['categoryId'] = $id;
      
        }

        $this->CategoryDescription->saveMany($description);
        
      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Category has beed successfully updated.',

        'data'=>$this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Category cannot be update this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    if($this->Category->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Deleted!.',

        'data'=>$id,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Not Deleted!.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

