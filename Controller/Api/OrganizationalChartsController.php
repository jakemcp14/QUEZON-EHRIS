<?php

class OrganizationalChartsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'OrganizationalChart'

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

      $conditions['date'] = " AND DATE(OrganizationalChart.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(OrganizationalChart.date) >= '$start' AND DATE(OrganizationalChart.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('OrganizationalChart' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('OrganizationalChart');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['OrganizationalChart'];

        if (!empty($tmp)) {

          $id = $tmp['id'];

          $orgImg = $tmp['image'];
          
          if (file_exists("uploads/organizational-chart/$id/$orgImg")) {

            $image = $this->serverUrl() . "/uploads/organizational-chart/$id/$orgImg";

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

      'paginator'=>$this->request->params['paging']['OrganizationalChart']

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

    $main = $this->request->data['OrganizationalChart'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if (count($_FILES) > 0){

      $main['image'] = $_FILES['file']['name'];

      $main['image'] = str_replace(" ","",$main['image']);

    }

    if($this->OrganizationalChart->save($main)) {

      $id = $this->OrganizationalChart->getLastInsertId();

      if (count($_FILES) > 0) {

        $file = $_FILES['file'];

        $file['name'] = str_replace(" ","",$file['name']);

        if(!file_exists('uploads')) mkdir('uploads');

        if(!file_exists('uploads/organizational-chart')) mkdir('uploads/organizational-chart');

        $imagePath = "uploads/organizational-chart/$id";

        if(!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Organizational Chart has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Organizational Chart', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Organizational Chart cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->OrganizationalChart->find('first',array(

      'conditions' => array(

        'OrganizationalChart.id' => $id,

        'OrganizationalChart.visible' => true,

      )

    ));

    $data['OrganizationalChart']['date'] = !is_null($data['OrganizationalChart']['date'])? date('m/d/Y', strtotime($data['OrganizationalChart']['date'])):null;

    if (!empty($data)) {

      $orgImg = $data['OrganizationalChart']['image'];
      
      if (file_exists("uploads/organizational-chart/$id/$orgImg")) {

        $image = $this->serverUrl() . "/uploads/organizational-chart/$id/$orgImg";

      } else {

        $image = $this->serverUrl() . "/assets/img/blank-organizational-chart-template.png";

      }

      $data['OrganizationalChart']['imageSrc'] = $image;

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

    $main = $this->request->data['OrganizationalChart'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if (count($_FILES) > 0){

      $main['image'] = $_FILES['file']['name'];

      $main['image'] = str_replace(" ","",$main['image']);

    }

    if($this->OrganizationalChart->save($main)) {

      if (count($_FILES) > 0) {

        $file = $_FILES['file'];

        $file['name'] = str_replace(" ","",$file['name']);

        if(!file_exists('uploads')) mkdir('uploads');

        if(!file_exists('uploads/organizational-chart')) mkdir('uploads/organizational-chart');

        $imagePath = "uploads/organizational-chart/$id";

        if(!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Organizational Chart has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Organizational Chart', 'Edit',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Organizational Chart cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->OrganizationalChart->findById($id);

    if($this->OrganizationalChart->hide($id)){

      $path = "uploads/organizational-chart/" . @$id;

      $orgfile = $path . '/' . @$main['OrganizationalChart']['image'];

      if(file_exists($orgfile)){

        unlink(@$orgfile);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Organizational Chart has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Organizational Chart', 'Delete',$main['OrganizationalChart']['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Organizational Chart cannot be remove this time',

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