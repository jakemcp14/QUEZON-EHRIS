<?php

class MagnacartaRegistrationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'MagnacartaRegistration',

    'PlantillaPosition',

    'PlantillItem',

    'PlantillaSalarySchedule',

    'PlantillaOffice',

    'MagnacartaRegistrationImage'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND MagnacartaRegistration.date = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND MagnacartaRegistration.date >= '$start' AND MagnacartaRegistration.date <= '$end'";

    }



    $this->paginate = array('MagnacartaRegistration'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('MagnacartaRegistration');

    $magna_carta = array();

    if(!empty($tmpData)){

    foreach ($tmpData as $datas) {

      $magnacartaImage = $this->MagnacartaRegistrationImage->find('all',array(

          'conditions' => array(

            'MagnacartaRegistrationImage.visible' => true,

            'MagnacartaRegistrationImage.magnacarta_id' => $datas['MagnacartaRegistration']['id']

          )

      ));

      $mainImage = array();

        if(!empty($magnacartaImage)){

          foreach($magnacartaImage as $keys => $image){

            if (!is_null($image['MagnacartaRegistrationImage']['images'])) {

              $mainImage[] = array(

                'imageSrc' => $this->base . '/uploads/magnacarta/'. $datas['MagnacartaRegistration']['id'] . '/' . @$image['MagnacartaRegistrationImage']['images'],

                'name'     => @$image['MagnacartaRegistrationImage']['images'],

                'id'       => @$image['MagnacartaRegistrationImage']['id'],

              );

            }

          }
        
        } 

        $magna_carta[] = array(

          'id'       => $datas['MagnacartaRegistration']['id'],

          'name'     => $datas['MagnacartaRegistration']['employee_name'],

          'code'     => $datas['MagnacartaRegistration']['code'],

          'item_number'    => $datas['PlantillaItem']['item_num'],

          'office'         => $datas['PlantillaOffice']['name'],

          'step'           =>$datas['PlantillaSalarySchedule']['step'],

          'position'       => $datas['PlantillaPosition']['name'],

          'remarks'     => $datas['MagnacartaRegistration']['remarks'],

          'date'     => date('m/d/Y',strtotime($datas['MagnacartaRegistration']['date'])),

          'files'    => $mainImage

        );

      }

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>@$magna_carta,

        'paginator'=>$this->request->params['paging']['MagnacartaRegistration']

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

    $this->request->data['MagnacartaRegistration']['date'] = isset($this->request->data['MagnacartaRegistration']['date'])? date('Y/m/d', strtotime($this->request->data['MagnacartaRegistration']['date'])):null;

    $main = $this->request->data['MagnacartaRegistration'];

    if($this->MagnacartaRegistration->save($this->request->data['MagnacartaRegistration'])) {

      $id = $this->MagnacartaRegistration->getLastInsertId();

      //uploading files

      if (count($_FILES) > 0) {

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/magnacarta/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/magnacarta')) mkdir('uploads/magnacarta');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $newPRImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($newPRImage)){

          if(isset($this->request->data['MagnacartaRegistrationImage'])){

            foreach ($this->request->data['MagnacartaRegistrationImage'][count($this->request->data['MagnacartaRegistrationImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['magnacarta_id'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->MagnacartaRegistrationImage->saveMany(@$datasImages);

          }

        }

      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Magna Carta Registration has been Saved!.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Magna Carta Registration', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Magna Carta Registration cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->MagnacartaRegistration->find('first',array(

        'contain'    => array(

        'PlantillaOffice' => array('name'),

        'PlantillaPosition' => array('name'),

        'PlantillaSalarySchedule' => array('step'),

        'PlantillaItem' => array('item_num'),

        'MagnacartaRegistrationImage' => array(

          'conditions' => array(

            'MagnacartaRegistrationImage.visible' => true

          ),

        ),

      ),

        'conditions' => array(

        'MagnacartaRegistration.id'    => $id,

        'MagnacartaRegistration.visible' => true,

        )

    ));


    $data['MagnacartaRegistration']['date'] = !is_null($data['MagnacartaRegistration']['date'])? date('m/d/Y', strtotime($data['MagnacartaRegistration']['date'])):null;

    $magnacartaImage = array();

    if(!empty($data['MagnacartaRegistrationImage'])){

      foreach($data['MagnacartaRegistrationImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $magnacartaImage[] = array(

            'imageSrc' => $this->base . '/uploads/magnacarta/' . $id . '/' . @$image['images'],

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

        'magnacartaImage'  =>$magnacartaImage,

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

    $this->request->data['MagnacartaRegistration']['date'] = isset($this->request->data['MagnacartaRegistration']['date'])? date('Y/m/d', strtotime($this->request->data['MagnacartaRegistration']['date'])):null;

    $main = $this->request->data['MagnacartaRegistration'];

    if($this->MagnacartaRegistration->save($this->request->data['MagnacartaRegistration'])) {
     
      $response = array(

        'ok'  =>true,

        'msg' =>'Magna Carta Registrationhas been Successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Magna Carta Registration', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Magna Carta Registration cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->MagnacartaRegistration->findById($id);

    if($this->MagnacartaRegistration->hide($id)){

        $this->MagnacartaRegistrationImage->updateAll(

        array('MagnacartaRegistrationImage.visible' => 0),

        array('MagnacartaRegistrationImage.magnacarta_id' => $id)

      );


      $response = array(

        'ok'  =>true,

        'msg' =>'Magna Carta Registration has been Successfully Deleted!.',

        'data'=>$id,

      );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Magna Carta Registration', 'Delete',$main['MagnacartaRegistration']['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Magna Carta Registration cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->MagnacartaRegistrationImage->findById($id);

    if ($this->MagnacartaRegistrationImage->hide($id)) {

      $path = "uploads/magnacarta/" . @$data['MagnacartaRegistrationImage']['bank_id'];

      $orgfile = $path . '/' . @$data['MagnacartaRegistrationImage']['images'];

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

