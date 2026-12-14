<?php

class CasualsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PlantillaPersonnel',

    'CasualImage',

    'UserLog'

  );

  public function index(){

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionPrint = '';
    
    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PlantillaPersonnel.date_appointment = '$date'"; 

      $conditionPrint .= '&date='.$date; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PlantillaPersonnel.date_appointment >= '$start' AND PlantillaPersonnel.date_appointment <= '$end'";

      $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionPrint .= '&position_id='.$position_id;

    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionPrint .= '&office_id='.$office_id;

    }

    $conditions['appointment_status'] = '';

    if (isset($this->request->query['appointment_status'])) {

      $appointment_status = $this->request->query['appointment_status'];

      $conditions['appointment_status'] = "AND PlantillaPersonnel.appointment_status = '$appointment_status'";

      $conditionPrint .= '&appointment_status='.$appointment_status;

    }

    // for viewing of expired contracts

    $conditions['expired'] = '';

    if (isset($this->request->query['expired'])) {

      $expired = $this->request->query['expired'];

      $today = date('Y-m-d');

      $conditions['expired'] = "AND PlantillaPersonnel.date_to < '$today'";

      $conditionPrint .= '&expired='.$expired;

    }

    // for viewing of expired contracts

    $this->paginate = array('PlantillaPersonnel'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PlantillaPersonnel');

    //transform data

    $datas = array();

    if(!empty($tmpData)){
        
      foreach ($tmpData as $data){

        $datas[] = array(

          'id'                    => $data['PlantillaPersonnel']['id'],

          'lastName'              => $data['Employee']['lastName'],

          'firstName'             => $data['Employee']['firstName'],

          'extension'             => $data['Employee']['extension'],

          'middleName'            => $data['Employee']['middleName'],

          'position_name'         => $data['PlantillaPersonnel']['position_name'],

          'office_name'           => $data['PlantillaPersonnel']['office_name'],

          'salary_grade'          => $data['PlantillaPersonnel']['salary_grade'],

          'daily_wage'            => $data['PlantillaPersonnel']['daily_wage'],

          'from'                  => fdate($data['PlantillaPersonnel']['date_from'],'m/d/Y'),

          'to'                    => fdate($data['PlantillaPersonnel']['date_to'],'m/d/Y'),

          'appointment_nature'    => $data['PlantillaPersonnel']['appointment_nature']

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$datas,

      'conditionPrint' => @$conditionPrint,

      'paginator' => $this->request->params['paging']['PlantillaPersonnel']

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

    $main = $this->request->data['Casual'];

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    $main['date_appointment'] = isset($main['date_appointment'])? date('Y/m/d', strtotime($main['date_appointment'])):null;

    $main['appointment_status'] = 'CASUAL';

    if($this->PlantillaPersonnel->save($main)) {

      $id = $this->PlantillaPersonnel->getLastInsertId();

      if (count($_FILES) > 0) {

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/casuals/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/casuals')) mkdir('uploads/casuals');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $newPRImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($newPRImage)){

          if(isset($this->request->data['CasualImage'])){

            foreach ($this->request->data['CasualImage'][count($this->request->data['CasualImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['casual_id'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->CasualImage->saveMany(@$datasImages);

          }

        }

      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Casual Appointment has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Casual', 'Add',$main['employee_name']); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Casual Appointment cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->PlantillaPersonnel->find('first',array(

      'contain' => array(

        'CasualImage' => array(

          'conditions' => array(

            'CasualImage.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PlantillaPersonnel.id'    => $id,

        'PlantillaPersonnel.visible' => true,

      )

    ));

    $data['PlantillaPersonnel']['date_from'] = !is_null($data['PlantillaPersonnel']['date_from'])? date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_from'])):null;

    $data['PlantillaPersonnel']['date_to'] = !is_null($data['PlantillaPersonnel']['date_to'])? date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_to'])):null;

    $data['PlantillaPersonnel']['date_appointment'] = !is_null($data['PlantillaPersonnel']['date_appointment'])? date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_appointment'])):null;

    $casualImage = array();

    if(!empty($data['CasualImage'])){

      foreach($data['CasualImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $casualImage[] = array(

            'imageSrc' => $this->base . '/uploads/casuals/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );

        }

      }
    }

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

      'casualImage' =>$casualImage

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

    $main = $this->request->data['Casual'];
    
    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    $main['date_appointment'] = isset($main['date_appointment'])? date('Y/m/d', strtotime($main['date_appointment'])):null;

    $main['appointment_status'] = 'CASUAL';
 
    if($this->PlantillaPersonnel->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Casual Appointment has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Casual', 'Edit',$main['employee_name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Casual Appointment cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PlantillaPersonnel->findById($id);

    if($this->PlantillaPersonnel->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Casual Appointment has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Casual', 'Delete',$main['PlantillaPersonnel']['employee_name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Casual Appointment cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->CasualImage->findById($id);

    if ($this->CasualImage->hide($id)) {

      $path = "uploads/casuals/" . @$data['CasualImage']['casual_id'];

      $orgfile = $path . '/' . @$data['CasualImage']['images'];

      if(file_exists($orgfile)){

        unlink(@$orgfile);

      }

      $response = array(

        'ok'   => true,

        'data' => $id,

        'msg' => 'File has been deleted.'

      );

    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }


}


