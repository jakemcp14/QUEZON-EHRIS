<?php

class PostCommentsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Tblcomment'

  );
  
  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Tblcomment.PostingDate) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Tblcomment.PostingDate) >= '$start' AND DATE(Tblcomment.PostingDate) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = " AND Tblcomment.status = $status"; 

      $conditionsPrint .= '&status='.$status;

    }  

    $this->paginate = array('Tblcomment' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Tblcomment');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Tblcomment'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'name'          => $tmp['name'],

          'email'         => $tmp['email'],

          'comment'       => $tmp['comment'],

          'post'          => $data['Tblpost']['post'],
     
          'date'          => fdate($tmp['postingDate'],'m/d/Y'),

          'status'        => $tmp['status'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Tblcomment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);   

    $main = $this->request->data['Post'];

    if (isset($_FILES['file'])) $main['PostImage'] = $_FILES['file']['name'];

    if($this->Tblpost->save($main)) {

      $id = $this->Tblpost->getLastInsertId();

      //uploading files

      if(isset($_FILES['file'])){

        $file = $_FILES['file'];

        if(!file_exists('uploads')) mkdir('uploads');

        if(!file_exists('uploads/posts')) mkdir('uploads/employees');

        $imagePath = "uploads/posts/$id";

        if(!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Post has beed successfully saved.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Post cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Tblpost->find('first',array(

      'contain' => array(

        'Tblcategories',

        'Tblsubcategories',

        'Tblcomments' => array(

          'conditions' => array(

            'Tblcomments.status' => true

          ),

        ),

      ),

      'conditions' => array(

        'Tblpost.id' => $id,

        'Tblpost.visible' => true,

      )

    ));

    $image = $data['Tblpost']['PostImage'];

    if (!is_null($image) && file_exists("uploads/posts/$id/$image")) {

      $data['Tblpost']['imageSrc'] = $this->serverUrl() . 'webroot/uploads/posts/' . $id . '/' . $data['Tblpost']['PostImage'];

    } else {

      $data['Tblpost']['imageSrc'] = $this->serverUrl() . 'webroot/assets/img/nacc-logo.png';

    }

    $data['Post'] = $data['Tblpost'];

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

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);   

    $main = $this->request->data['Post'];

    if (isset($_FILES['file'])) $main['PostImage'] = $_FILES['file']['name'];

    if($this->Tblpost->save($main)) {
    
      //uploading files

      if(isset($_FILES['file'])){

        $file = $_FILES['file'];

        if(!file_exists('uploads')) mkdir('uploads');

        if(!file_exists('uploads/posts')) mkdir('uploads/employees');

        $imagePath = "uploads/posts/$id";

        if(!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Post has beed successfully updated.',

        'data' => $this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Post cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Tblcomment->findById($id);

    if($this->Tblcomment->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Comment has been removed.',

        'data' => $id,

      );

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Comment cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->Tblcomment->findById($id);

    $data['id'] = $id;

    $data['status'] = 1;

    $this->Tblcomment->create();

    if($this->Tblcomment->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Comment has been approved.'

      );

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Comment coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function api_disapprove($id = null){

    $app = $this->Tblcomment->findById($id);

    $data['id'] = $id;

    $data['status'] = 0;

    $this->Tblcomment->create();

    if($this->Tblcomment->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Comment has been disapproved.'

      );

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Comment coudln\'t disapproved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }   

}

?>