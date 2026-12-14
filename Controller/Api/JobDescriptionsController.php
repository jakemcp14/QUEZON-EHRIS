<?php

class JobDescriptionsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'JobDescription',

    'JobDescriptionSub',

    'PlantillaPosition',

    'PlantillaOffice',

    'PlantillaService',

    'PlantillaDivision',

    'PlantillaSection',

    'PlantillaService',

    'PlantillaUnit'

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

      $conditions['date'] = " AND DATE(JobDescription.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(JobDescription.date) >= '$start' AND DATE(JobDescription.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND JobDescription.position_id = $position_id";

      $conditionsPrint .= '&position_id='.$position_id;

    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND JobDescription.organizational_unit_id = $office_id";

      $conditionsPrint .= '&office_id='.$office_id;

    }

    $this->paginate = array('JobDescription' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('JobDescription');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['JobDescription'];

        $sub = Set::extract('{}.JobDescriptionSub',$this->JobDescriptionSub->find('all',array(
          
          'conditions' => array(

            'JobDescriptionSub.visible' => true,

            'JobDescriptionSub.job_description_id' => $tmp['id']

          ),

        )));
        
        $dataAll[] = array(

          'id'            => $tmp['id'],

          'reference'     => $tmp['reference'],

          'position'      => $data['PlantillaPosition']['name'],

          'organizational_unit' => $data['PlantillaOffice']['organizational_unit'],

          'date'          => fdate($tmp['date'],'m/d/Y'),

          'job_descriptions' => $sub,

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['JobDescription']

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

    $main = $this->request->data['JobDescription'];

    $sub = $this->request->data['JobDescriptionSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if (count($_FILES) > 0){

      $main['image'] = $_FILES['file']['name'];

    }

    if($this->JobDescription->save($main)) {

      $id = $this->JobDescription->getLastInsertId();

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['job_description_id'] = $id;

        }

        $this->JobDescriptionSub->savemany($sub);
      
      }

      if (count($_FILES) > 0) {

        $file = $_FILES['file'];

        if(!file_exists('uploads')) mkdir('uploads');

        if(!file_exists('uploads/job-description')) mkdir('uploads/job-description');

        $imagePath = "uploads/job-description/$id";

        if(!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Job Description has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Job Description', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Job Description cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->JobDescription->find('first',array(

      'contain' => array(

        'JobDescriptionSub' => array(

          'conditions' => array(

            'JobDescriptionSub.visible' => true

          ),

        ),

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true

          ),

        ),

        'PlantillaPosition' => array(

          'conditions' => array(

            'PlantillaPosition.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'JobDescription.id' => $id,

        'JobDescription.visible' => true,

      )

    ));

    $data['JobDescription']['date'] = !is_null($data['JobDescription']['date'])? date('m/d/Y', strtotime($data['JobDescription']['date'])):null;

    if (!is_null($data['JobDescription']['image'])) {

      $orgImg = $data['JobDescription']['image'];
      
      if (file_exists("uploads/job-description/$id/$orgImg")) {

        $image = $this->serverUrl() . "/uploads/job-description/$id/$orgImg";

      }

    } else {

      $image = $this->serverUrl() . "/assets/img/description.png";

    }

    $data['JobDescription']['imageSrc'] = $image;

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

    $main = $this->request->data['JobDescription'];

    $sub = $this->request->data['JobDescriptionSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if (count($_FILES) > 0){

      $main['image'] = $_FILES['file']['name'];

    }

    if($this->JobDescription->save($main)) {
    
      $this->JobDescriptionSub->updateAll(

        array('JobDescriptionSub.visible' => 0),

        array('JobDescriptionSub.job_description_id' => $id)

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['job_description_id'] = $id;

        }

        $this->JobDescriptionSub->savemany($sub);
      
      }

      if (count($_FILES) > 0) {

        $file = $_FILES['file'];

        if(!file_exists('uploads')) mkdir('uploads');

        if(!file_exists('uploads/job-description')) mkdir('uploads/job-description');

        $imagePath = "uploads/job-description/$id";

        if(!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Job Description has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Job Description', 'Edit',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Job Description cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->JobDescription->findById($id);

    if($this->JobDescription->hide($id)){

      $path = "uploads/job-description/" . @$id;

      $orgfile = $path . '/' . @$main['JobDescription']['image'];

      if(file_exists($orgfile)){

        unlink(@$orgfile);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Job Description has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Job Description', 'Delete',$main['JobDescription']['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Job Description cannot be remove this time',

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