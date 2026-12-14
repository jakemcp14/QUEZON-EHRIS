<?php

class ContractServicesController extends AppController {

  public $uses = array(

    'Casual',

    'JobOrder',

    'PlantillaPersonnel',

    'ContractServiceImage'

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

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

          'id'                =>  $data['PlantillaPersonnel']['id'],

          'employee_name'     =>  $data['PlantillaPersonnel']['employee_name'],

          'position_name'     =>  $data['PlantillaPersonnel']['position_name'],

          'office_name'       =>  $data['PlantillaPersonnel']['office_name'],

          'funding_charges'   =>  $data['PlantillaPersonnel']['funding_charges'],

          'daily_wage'        =>  $data['PlantillaPersonnel']['daily_wage'],

          'from'              =>  date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_from'])),

          'to'                =>  date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_to'])),

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionPrint'=>@$conditionPrint,

      'paginator'=>$this->request->params['paging']['PlantillaPersonnel']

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

    $main = $this->request->data['ContractService'];

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    $main['date_appointment'] = isset($main['date_appointment'])? date('Y/m/d', strtotime($main['date_appointment'])):null;

    $main['appointment_status'] = 'CONTRACT OF SERVICE';

    if($this->PlantillaPersonnel->save($main)) {

      $id = $this->PlantillaPersonnel->getLastInsertId();

      if (count($_FILES) > 0) {

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/contract_files/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/contract_files')) mkdir('uploads/contract_files');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $newPRImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($newPRImage)){

          if(isset($this->request->data['ContractServiceImage'])){

            foreach ($this->request->data['ContractServiceImage'][count($this->request->data['ContractServiceImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['contract_service_id'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->ContractServiceImage->saveMany(@$datasImages);

          }

        }

      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Contract of Service has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Contract of Service', 'Add',$main['employee_name']); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Contract of Service cannot be save this time.',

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

        'ContractServiceImage' => array(

          'conditions' => array(

            'ContractServiceImage.visible' => true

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

    $contractImage = array();

    if(!empty($data['ContractServiceImage'])){

      foreach($data['ContractServiceImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $contractImage[] = array(

            'imageSrc' => $this->base . '/uploads/contract_files/' . $id . '/' . @$image['images'],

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

      'contractImage' =>$contractImage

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

    $main = $this->request->data['ContractService'];

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    $main['date_appointment'] = isset($main['date_appointment'])? date('Y/m/d', strtotime($main['date_appointment'])):null;

    $main['appointment_status'] = 'CONTRACT OF SERVICE';

    if($this->PlantillaPersonnel->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Contract of Service has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Contract of Service', 'Edit',$main['employee_name']); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Contract of Service cannot be updated this time.',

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

        'msg' =>'Contract of Service has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Contract of Service', 'Delete',$main['PlantillaPersonnel']['employee_name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Contract of Service cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->ContractServiceImage->findById($id);

    if ($this->ContractServiceImage->hide($id)) {

      $path = "uploads/contract_files/" . @$data['ContractServiceImage']['contract_service_id'];

      $orgfile = $path . '/' . @$data['ContractServiceImage']['images'];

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


