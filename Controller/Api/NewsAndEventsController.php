<?php

class  NewsAndEventsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'NewsAndEvents',

    'Tblpost',

    'Tblcomments',

    'Employee'

  );

  public function index() {

    //with pagination

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $conditions['category_id'] = '';

    if (isset($this->request->query['category_id'])){

      $category_id = $this->request->query['category_id'];

      $conditions['category_id'] = "AND Category.id = $category_id";

    }

    $this->paginate = array('NewsAndEvents'=>array(

      'limit'   => 3,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = Set::extract('{}.Post',$this->paginate('NewsAndEvents'));

    $tmpData = isset($tmpData) ? $tmpData : array();

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $value) {

         $tmpData[$key]['postingdate'] = fdate($value['postingdate'],'m/d/Y h:m:s A');

        if (!is_null($value['PostImage'])) {

          $tmpData[$key]['imageSrc'] = $this->base . '/uploads/posts/' . $value['pid'] . '/' . $value['PostImage'];

        }

      }

    }

    $recent = Set::extract('{}.Post',$this->NewsAndEvents->getAllRecent($conditions));

    $recent = isset($recent) ? $recent : array();
    
    $response = array(

      'ok'    => true,

      'msg'   => 'index',

      'data'  => @$tmpData,

      'recent'  => $recent,

      'paginator' => $this->request->params['paging']['NewsAndEvents']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function view($id = null){

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $employee = $this->Employee->findById($employeeId);

    $conditions = array();

    $data = $this->Tblpost->find('first',array(

      'contain' => array(

        'Tblcategories',

        'Tblsubcategories',

        'Tblcomments' => array(

          'conditions' => array(

            'Tblcomments.status' => true,

            'Tblcomments.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Tblpost.id' => $id,

        'Tblpost.Is_Active' => true,

      )

    ));

    $data['Tblpost']['imageSrc'] = $this->base . '/uploads/posts/' . $id . '/' . $data['Tblpost']['PostImage'];

    $employeeName = '';

    if(!empty($employee)){

      $employeeName = @$employee['Employee']['lastName'].', '.@$employee['Employee']['firstName'].' '.@$employee['Employee']['middleName'];

    }

    $data['Comment']['name'] = $employeeName;

    $commentCount = 0;

    foreach (@$data['Tblcomments'] as $key => $value) {
      
      @$data['Tblcomments'][$key]['commentCount'] = $key + 1;

      $commentCount = $key + 1;

    }

    $recent = Set::extract('{}.Post',$this->NewsAndEvents->getAllRecent($conditions));

    $recent = isset($recent) ? $recent : array();

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

      'recent' => $recent,

      'commentCount' => $commentCount

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Comment'];

    if($this->Tblcomments->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Comment successfully submitted. Comment will be display after admin review.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Comment cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }
}

