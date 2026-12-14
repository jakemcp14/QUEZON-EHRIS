<?php

class PublicationVacantPositionsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

    $this->Auth->allow(array('index','view'));
    

  }

  public $uses = array(

    'PublicationVacantPosition',

    'PlantillaPosition',

    'PlantillaItem',

    'PlantillaSalarySchedule',

    'PublicationVacantPositionImage',

    'PlantillaOffice',

    'WalkInApplicant',

    'WalkInApplicantEmployer',

    'WalkInApplicantLearning',

    'WalkInApplicantService',

    'WalkInApplicantPds',

    'WalkInApplicantImage',

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $limit = isset($this->request->query['limit'])? $this->request->query['limit'] : 25;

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

      $conditions['date'] = " AND DATE(PublicationVacantPosition.postingDate) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PublicationVacantPosition.postingDate) >= '$start' AND DATE(PublicationVacantPosition.postingDate) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['online'] = '';

    if (isset($this->request->query['online'])) {

    	$today = date('Y-m-0d');

      $conditions['online'] = "AND DATE(PublicationVacantPosition.postingDate) <= '$today' AND DATE(PublicationVacantPosition.closingDate) >= '$today'"; 

    }  

    $this->paginate = array('PublicationVacantPosition'=>array(

      'limit'=> $limit,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('PublicationVacantPosition');

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        //end this is for public viewing do not remove or change

        $positionImage = $this->PublicationVacantPositionImage->find('all',array(

          'conditions' => array(

            'PublicationVacantPositionImage.visible' => true,

            'PublicationVacantPositionImage.position_id' => $data['PublicationVacantPosition']['id']

          )

        ));

        $mainImage = array();

        if(!empty($positionImage)){

          foreach($positionImage as $keys => $image){

            if (!is_null($image['PublicationVacantPositionImage']['images'])) {

              $mainImage[] = array(

                'imageSrc' => $this->base . '/uploads/position/'. $data['PublicationVacantPosition']['id'] . '/' . @$image['PublicationVacantPositionImage']['images'],

                'name'     => @$image['PublicationVacantPositionImage']['images'],

                'id'       => @$image['PublicationVacantPositionImage']['id'],

              );

            }

          }
        
        } 

        //end this is for public viewing do not remove or change

        $datas[] = array(

          'id'             => $data['PublicationVacantPosition']['id'],

          'position'       => $data['PlantillaPosition']['name'],

          'item_num'       => $data['PlantillaItem']['item_num'],

          'step'           => $data['PlantillaSalarySchedule']['step'].'-'.$data['PublicationVacantPosition']['steps'],

          'departments'    => $data['PlantillaOffice']['name'],

          'salary'         =>  $data['PublicationVacantPosition']['salary'],

          'offices'        =>  $data['PublicationVacantPosition']['offices'],

          'education'      =>  $data['PublicationVacantPosition']['education'],

          'training'       =>  $data['PublicationVacantPosition']['training'],

          'experience'     =>  $data['PublicationVacantPosition']['experience'],

          'eligibility'    =>  $data['PublicationVacantPosition']['eligibility'],

          'competency'     =>  $data['PublicationVacantPosition']['competency'],

          'postingDate'    => !is_null($data['PublicationVacantPosition']['postingDate']) ? fdate($data['PublicationVacantPosition']['postingDate'],'m/d/Y') : null,

          'files'          => $mainImage

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['PublicationVacantPosition']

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

    $main = $this->request->data['PublicationVacantPosition'];

    $main['postingDate'] = isset($main['postingDate'])? date('Y/m/d', strtotime($main['postingDate'])):null;

    $main['closingDate'] = isset($main['closingDate'])? date('Y/m/d', strtotime($main['closingDate'])):null;

    if($this->PublicationVacantPosition->save($main)) {

      $id = $this->PublicationVacantPosition->getLastInsertId();

      //uploading files

      if (count($_FILES) > 0) {

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/position/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/position')) mkdir('uploads/position');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $newPRImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($newPRImage)){

          if(isset($this->request->data['PublicationVacantPositionImage'])){

            foreach ($this->request->data['PublicationVacantPositionImage'][count($this->request->data['PublicationVacantPositionImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['position_id'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->PublicationVacantPositionImage->saveMany(@$datasImages);

          }

        }

      }

      //end uploading files

      $response = array(

        'ok'   => true,

        'msg'  => 'Publication of Vacant Position has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Publication of Vacant Position', 'Add'); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Publication of Vacant Position cannot be saved this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->PublicationVacantPosition->find('first',array(

      'contain' => array(

        'PlantillaPosition' => array('name'),

        'PlantillaSalarySchedule' => array('step'),

        'PlantillaItem' => array('item_num'),
        'PlantillaOffice' => array('name'),

        'PublicationVacantPositionImage' => array(

          'conditions' => array(

            'PublicationVacantPositionImage.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PublicationVacantPosition.id' => $id,

        'PublicationVacantPosition.visible' => true,

      )

    ));

    $data['PublicationVacantPosition']['postingDate'] = !is_null($data['PublicationVacantPosition']['postingDate'])? date('m/d/Y', strtotime($data['PublicationVacantPosition']['postingDate'])):null;

    $data['PublicationVacantPosition']['closingDate'] = !is_null($data['PublicationVacantPosition']['closingDate'])? date('m/d/Y', strtotime($data['PublicationVacantPosition']['closingDate'])):null;

    $positionImage = array();

    if(!empty($data['PublicationVacantPositionImage'])){

      foreach($data['PublicationVacantPositionImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $positionImage[] = array(

            'imageSrc' => $this->base . '/uploads/position/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );

        }

      }
      
    }

    //for external applicants

      $id = $this->Session->read('Auth.User.id');

      $count = $this->WalkInApplicant->find('count',array(

        'conditions' => array(

          'WalkInApplicant.visible' => true,

          'WalkInApplicant.userId' => $id,

          'WalkInApplicant.shortlisted' => false

        ),

      ));

      if($count > 0){

        $data['PublicationVacantPosition']['hasExisting'] = true; 

      }
    
    //for external applicants

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

      'positionImage'  =>$positionImage,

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

    $main = $this->request->data['PublicationVacantPosition'];

    $main['postingDate'] = isset($main['postingDate'])? date('Y/m/d', strtotime($main['postingDate'])):null;

    $main['closingDate'] = isset($main['closingDate'])? date('Y/m/d', strtotime($main['closingDate'])):null;

    if($this->PublicationVacantPosition->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Publication Vacant Position has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Publication of Vacant Position', 'Edit'); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Publication Vacant Position cannot be updated successfully.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    if($this->PublicationVacantPosition->hide($id)){

      $this->PublicationVacantPositionImage->updateAll(

        array('PublicationVacantPositionImage.visible' => 0),

        array('PublicationVacantPositionImage.position_id' => $id)

      );
      
      $response = array(

        'ok'  =>true,

        'msg' =>'Publication Vacant Position has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Publication of Vacant Position', 'Delete');

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Publication Vacant Position cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->PublicationVacantPositionImage->findById($id);

    if ($this->PublicationVacantPositionImage->hide($id)) {

      $path = "uploads/position/" . @$data['PublicationVacantPositionImage']['bank_id'];

      $orgfile = $path . '/' . @$data['PublicationVacantPositionImage']['images'];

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

  public function api_submit($id = null){

    $main = $this->PublicationVacantPosition->findById($id);

    $id = $this->Session->read('Auth.User.id');

    $data = $this->User->find('first',array(

      'contain' => array(

        'ProfilePds' => array(

          'conditions' => array(

            'ProfilePds.visible' => true

          ),

        ),

        'ProfileEmployer' => array(

          'conditions' => array(

            'ProfileEmployer.visible' => true

          ),

        ),

        'ProfileLearning' => array(

          'conditions' => array(

            'ProfileLearning.visible' => true

          ),

        ),

        'ProfileService' => array(

          'conditions' => array(

            'ProfileService.visible' => true

          ),

        ),

        'ProfileImage' => array(

          'conditions' => array(

            'ProfileImage.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'User.id' => $id,

        'User.visible' => true,

      )

    ));

    $walk = array();

    if(!empty($data)){

      $tmp = $this->WalkInApplicant->query("

        SELECT 

          count(*) as total

        FROM 

          walk_in_applicants as WalkInApplicant

      ");
      
      $position = $this->PlantillaPosition->findById($main['PublicationVacantPosition']['PlantillaPositionId']);

      $reference = 'APP-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);

      $walk['reference'] = $reference;

      $walk['first_name'] = $data['User']['first_name'];

      $walk['middle_name'] = $data['User']['middle_name'];

      $walk['last_name'] = $data['User']['last_name'];

      $walk['email'] = $data['User']['email'];

      $walk['contact_number'] = $data['ProfilePds']['contact_number'];

      $walk['birthdate'] = fdate($data['ProfilePds']['birthdate'],'Y-m-d');

      $walk['position_id'] = $main['PublicationVacantPosition']['PlantillaPositionId'];

      $walk['position_name'] = @$position['PlantillaPosition']['name'];

      $walk['address'] = $data['ProfilePds']['address'];

      $walk['date'] = date('Y-m-d');

      $walk['remarks'] = $data['ProfilePds']['remarks'];

      $walk['userId'] = $id;

    }

    if ($this->WalkInApplicant->save($walk)) {

      $id = $this->WalkInApplicant->getLastInsertId();

      unset($data['ProfilePds']['id']);

      $data['ProfilePds']['application_id'] = $id;

      $data['ProfilePds']['visible'] = 1;

      $this->WalkInApplicantPds->create();

      $this->WalkInApplicantPds->save($data['ProfilePds']);

      if (!empty($data['ProfileEmployer'])) {

        foreach ($data['ProfileEmployer'] as $key => $value) {

          unset($data['ProfileEmployer'][$key]['id']);

          $data['ProfileEmployer'][$key]['application_id'] = $id; 

        }

        $this->WalkInApplicantEmployer->saveMany($data['ProfileEmployer']);

      }

      if (!empty($data['ProfileLearning'])) {

        foreach ($data['ProfileLearning'] as $key => $value) {

          unset($data['ProfileLearning'][$key]['id']);

          $data['ProfileLearning'][$key]['applicant_id'] = $id; 

        }

        $this->WalkInApplicantLearning->saveMany($data['ProfileLearning']);

      }

      if (!empty($data['ProfileService'])) {

        foreach ($data['ProfileService'] as $key => $value) {

          unset($data['ProfileService'][$key]['id']);

          $data['ProfileService'][$key]['applicant_id'] = $id; 

        }

        $this->WalkInApplicantService->saveMany($data['ProfileService']);

      }

      if (!empty($data['ProfileImage'])) {

        foreach ($data['ProfileImage'] as $key => $value) {

          unset($data['ProfileImage'][$key]['id']);

          $data['ProfileImage'][$key]['application_id'] = $id; 

          $path = "uploads/register/" . $value['application_id'];

          $orgfile = $path . '/' . $value['images'];

          $pathNew = "uploads/applicant/$id";

          $orgfileNew = $pathNew . '/' . $value['images'];

          if(!file_exists('uploads')) mkdir('uploads');

          if(!file_exists('uploads/applicant')) mkdir('uploads/applicant');

          if(!file_exists($pathNew)) mkdir($pathNew);

          copy($orgfile, $orgfileNew);

        }

        $this->WalkInApplicantImage->saveMany($data['ProfileImage']);

      }

      $response = array(

        'ok'   => true,

        'data' => $id,

        'msg' => 'Application has been successfully submitted.'

      );
 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

        'msg' => 'Application cannot be saved this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}

