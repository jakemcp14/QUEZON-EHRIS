<?php

class PlantillaPersonelsController extends AppController {

  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PlantillaPersonel',

    'PlantillaOffice',

    'PlantillaItem',

    'PlantillaPosition',

    'PlantillaPersonelSub',

    'PlantillaSalarySchedule',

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

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(PlantillaPersonel.modified) = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DATE(PlantillaPersonel.modified) >= '$start' AND DATE(PlantillaPersonel.modified) <= '$end'";

    }

    $this->paginate = array('PlantillaPersonel'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PlantillaPersonel');

    //transform data

    $plantilla_array = array();
    
    foreach ($tmpData as $key => $data) {

      $tmp = Set::extract('{}.PlantillaPersonelSub', $this->PlantillaPersonelSub->find("all", array(

        'conditions' => array(

          'PlantillaPersonelSub.visible' => true,

          'PlantillaPersonelSub.plantilla_personel_id' => $data['PlantillaPersonel']['id']
        )

      )));

      $count = 0;

      foreach ($tmp as $value) {
    
        $tmp[$count]['date'] = !is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null;

        $count++;

      }

      $plantilla_array[]=array(

        'id'              => $data['PlantillaPersonel']['id'],

        'office'          => properCase($data['PlantillaPersonel']['office_name']),

        'date'          => date('m/d/Y', strtotime($data['PlantillaPersonel']['modified'])),

        'subs'            => $tmp

      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$plantilla_array,

        'paginator'=>$this->request->params['paging']['PlantillaPersonel']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    // $date = date('Y-m-d', strtotime($this->request->data['PlantillaPersonel']['date']));

    // $this->request->data['PlantillaPersonel']['date'] = $date;

    $plantillapersonel = $this->request->data['PlantillaPersonel'];
   
    if($this->PlantillaPersonel->save($plantillapersonel)) {

    $plantillapersonelsub = $this->request->data['PlantillaPersonelSub'];

          

          $id = $this->PlantillaPersonel->getLastInsertId();

          if(!empty($plantillapersonelsub)){

            foreach ($plantillapersonelsub as $key => $value) {

              $plantillapersonelsub[$key]['date'] =  !is_null($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

              $plantillapersonelsub[$key]['plantilla_personel_id'] = $id;

             }

            $this->PlantillaPersonelSub->saveMany($plantillapersonelsub);

          }

          $response = array(

      'ok'    =>  true,

      'msg'   =>  'Plantilla Personel has been save!.',

      'data'  =>  $plantillapersonel,

      // 'data_' =>$data_

    );

          $this->loadModel('UserLog');

          $this->UserLog->addLogs('Plantilla Personnel', 'Add',$plantillapersonel['code']); 

         $this->set(array(

          'response'=>$response,

          '_serialize'=>'response'

        ));
    
  }}

  public function view($id = null){

    $data = $this->PlantillaPersonel->find('first',array(  

         'conditions'     => array(

         'PlantillaPersonel.id'        => $id,

         'PlantillaPersonel.visible'   => true,

        )

    ));

    $data['PlantillaPersonelSub'] = Set::extract('{}.PlantillaPersonelSub',$this->PlantillaPersonelSub->find('all',array(

      'conditions'    => array(

      'PlantillaPersonelSub.visible'   => true,

      'PlantillaPersonelSub.plantilla_personel_id'  => $id

      )
      
    )));

    $count = 0;

    foreach ($data['PlantillaPersonelSub'] as $value) {
    
      $data['PlantillaPersonelSub'][$count]['date'] = !is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null;

      $count++;

    }

    $response = array(

      'ok'    =>  true,

      'msg'   =>  'view',

      'data'  =>  $data,

      // 'data_' =>$data_

    );

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

      ));

  }

  public function edit($id = null){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $plantillapersonelsub = $this->request->data['PlantillaPersonelSub'];

    $plantillapersonel = $this->request->data['PlantillaPersonel'];

    if($this->PlantillaPersonel->save($this->request->data['PlantillaPersonel'])) {
     
      if(!empty($plantillapersonelsub)){
      
        foreach ($plantillapersonelsub as $key => $value) {

          $plantillapersonelsub[$key]['date'] =  !is_null($value['date'])? date('Y/m/d', strtotime($value['date'])):null;
        
          $plantillapersonelsub[$key]['plantilla_personel_id'] = $id;
      
        }
      
      }

      $this->PlantillaPersonelSub->updateAll(

        array('PlantillaPersonelSub.visible' => 0),

        array('PlantillaPersonelSub.plantilla_personel_id' => $id)

      );

      $this->PlantillaPersonelSub->saveMany($plantillapersonelsub);

      $response = array(

        'ok'  =>true,

        'msg' =>'Updated!.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Plantilla Personnel', 'Edit',$plantillapersonel['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Not Updated!.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PlantillaPersonel->findById($id);

    if ($this->PlantillaPersonel->hide($id)){

    $response = array(

      'ok' =>true,

      'msg' =>'deleted!',

      'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Plantilla Personel', 'Delete',$main['PlantillaPersonel']['code']); 

    }else {

      $response = array(

      'ok' =>false,

      'msg'=> 'not deleted!',

      'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

      ));

  }
}