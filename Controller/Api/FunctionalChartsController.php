<?php

class FunctionalChartsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'FunctionalChart'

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

      $conditions['date'] = " AND DATE(FunctionalChart.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(FunctionalChart.date) >= '$start' AND DATE(FunctionalChart.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('FunctionalChart' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('FunctionalChart');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['FunctionalChart'];

        if (!empty($tmp)) {

          $id = $tmp['id'];

          $orgImg = $tmp['image'];
          
          if (file_exists("uploads/functional-chart/$id/$orgImg")) {

            $image = $this->serverUrl() . "/uploads/functional-chart/$id/$orgImg";

          } else {

            $image = $this->serverUrl() . "/assets/img/blank-organizational-chart-template.png";

          }

        }

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'reference'     => $tmp['reference'],

          'name'          => $tmp['name'],

          'description'   => $tmp['description'],

          'date'          => fdate($tmp['date'],'m/d/Y'),

          'imageSrc'      => $image,

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['FunctionalChart']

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

    $main = $this->request->data['FunctionalChart'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if (count($_FILES) > 0){

      $main['image'] = $_FILES['file']['name'];

      $main['image'] = str_replace(" ","",$main['image']);

    }

    if($this->FunctionalChart->save($main)) {

      $id = $this->FunctionalChart->getLastInsertId();

      if (count($_FILES) > 0) {

        $file = $_FILES['file'];

        $file['name'] = str_replace(" ","",$file['name']);

        if(!file_exists('uploads')) mkdir('uploads');

        if(!file_exists('uploads/functional-chart')) mkdir('uploads/functional-chart');

        $imagePath = "uploads/functional-chart/$id";

        if(!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Functional Chart has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Functional Chart', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Functional Chart cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->FunctionalChart->find('first',array(

      'conditions' => array(

        'FunctionalChart.id' => $id,

        'FunctionalChart.visible' => true,

      )

    ));

    $data['FunctionalChart']['date'] = !is_null($data['FunctionalChart']['date'])? date('m/d/Y', strtotime($data['FunctionalChart']['date'])):null;

    if (!empty($data)) {

      $orgImg = $data['FunctionalChart']['image'];
      
      if (file_exists("uploads/functional-chart/$id/$orgImg")) {

        $image = $this->serverUrl() ."/uploads/functional-chart/$id/$orgImg";

      } else {

        $image = $this->serverUrl() . "/assets/img/blank-organizational-chart-template.png";

      }

      $data['FunctionalChart']['imageSrc'] = $image;

    }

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

    $main = $this->request->data['FunctionalChart'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if (count($_FILES) > 0){

      $main['image'] = $_FILES['file']['name'];

      $main['image'] = str_replace(" ","",$main['image']);

    }

    if($this->FunctionalChart->save($main)) {

      if (count($_FILES) > 0) {

        $file = $_FILES['file'];

        $file['name'] = str_replace(" ","",$file['name']);

        if(!file_exists('uploads')) mkdir('uploads');

        if(!file_exists('uploads/functional-chart')) mkdir('uploads/functional-chart');

        $imagePath = "uploads/functional-chart/$id";

        if(!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Functional Chart has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Functional Chart', 'Edit',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Functional Chart cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->FunctionalChart->findById($id);

    if($this->FunctionalChart->hide($id)){

      $path = "uploads/functional-chart/" . @$id;

      $orgfile = $path . '/' . @$main['FunctionalChart']['image'];

      if(file_exists($orgfile)){

        unlink(@$orgfile);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Functional Chart has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Functional Chart', 'Delete',$main['FunctionalChart']['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Functional Chartwance cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>