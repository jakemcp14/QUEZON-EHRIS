<?php

class ProfilesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'User',

    'ProfilePds',

    'ProfileEmployer',

    'ProfileLearning',

    'ProfileService',

    'ProfileImage',

    'WalkInApplicant'

  );

  public function index() {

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

    $data['ProfilePds']['birthdate'] = !is_null($data['ProfilePds']['birthdate'])? date('m/d/Y', strtotime($data['ProfilePds']['birthdate'])):null;

    $data['ProfilePds']['elems'] = explode(',',@$data['ProfilePds']['elemSchool']);

    $data['ProfilePds']['sec'] = explode(',',@$data['ProfilePds']['secSchool']);

    $data['ProfilePds']['voc'] = explode(',',@$data['ProfilePds']['vocCourse']);

    $data['ProfilePds']['col'] = explode(',',@$data['ProfilePds']['college']);

    $data['ProfilePds']['grad'] = explode(',',@$data['ProfilePds']['gradStudies']);

    if(!empty($data['ProfileEmployer'])){

      foreach ($data['ProfileEmployer'] as $key => $value) {

        $data['ProfileEmployer'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'],'m/d/Y') : null;

        $data['ProfileEmployer'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'],'m/d/Y') : null;

      }

    }

    if(!empty($data['ProfileLearning'])){

      foreach ($data['ProfileLearning'] as $key => $value) {

        $data['ProfileLearning'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'],'m/d/Y') : null;

        $data['ProfileLearning'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'],'m/d/Y') : null;

      }

    }

    if(!empty($data['ProfileService'])){

      foreach ($data['ProfileService'] as $key => $value) {

        $data['ProfileService'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

        $data['ProfileService'][$key]['date_validity'] = isset($value['date_validity']) ? fdate($value['date_validity'],'m/d/Y') : null;

      }

    }

    $profileImage = array();

    if(!empty($data['ProfileImage'])){

      foreach($data['ProfileImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $profileImage[] = array(

            'imageSrc' => $this->base . '/uploads/register/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );

        }

      }
    }

    $applications = Set::extract('{}.WalkInApplicant',$this->WalkInApplicant->find('all',array(

      'conditions' => array(

        'WalkInApplicant.visible' => true,

        'WalkInApplicant.userId' => $id

      )

    )));

    $data['ProfileApplication'] = $applications;
    
    $response = array(  

      'ok'   => true,

      'msg'  => 'index',

      'data' => $data,

      'profileImage' => $profileImage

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

    $user = @$this->request->data['User']; 

    unset($user['password']);

    $previousEmployer = @$this->request->data['ProfileEmployer'];

    $learning = @$this->request->data['ProfileLearning'];

    $service = @$this->request->data['ProfileService'];

    $profilePds = @$this->request->data['ProfilePds'];

    $main['birthdate'] = isset($main['birthdate'])? date('Y-m-d', strtotime($main['birthdate'])):null;

    if($this->User->save($user)) {

      $id = $user['id'];

      if (!empty($profilePds)) {

        $profilePds['elemSchool'] = @$profilePds['elems'][0].','.@$profilePds['elems'][1].','.@$profilePds['elems'][2].','.@$profilePds['elems'][3].','.@$profilePds['elems'][4].','.@$profilePds['elems'][5].','.@$profilePds['elems'][6];

        $profilePds['secSchool'] = @$profilePds['sec'][0].','.@$profilePds['sec'][1].','.@$profilePds['sec'][2].','.@$profilePds['sec'][3].','.@$profilePds['sec'][4].','.@$profilePds['sec'][5].','.@$profilePds['sec'][6];

        $profilePds['vocCourse'] = @$profilePds['voc'][0].','.@$profilePds['voc'][1].','.@$profilePds['voc'][2].','.@$profilePds['voc'][3].','.@$profilePds['voc'][4].','.@$profilePds['voc'][5].','.@$profilePds['voc'][6];

        $profilePds['college'] = @$profilePds['col'][0].','.@$profilePds['col'][1].','.@$profilePds['col'][2].','.@$profilePds['col'][3].','.@$profilePds['col'][4].','.@$profilePds['col'][5].','.@$profilePds['col'][6];

        $profilePds['gradStudies'] = @$profilePds['grad'][0].','.@$profilePds['grad'][1].','.@$profilePds['grad'][2].','.@$profilePds['grad'][3].','.@$profilePds['grad'][4].','.@$profilePds['grad'][5].','.@$profilePds['grad'][6];

        $profilePds['visible'] = 1;

        $profilePds['application_id'] = $id;

        $this->ProfilePds->create();

        $this->ProfilePds->save($profilePds);

      }

      if (!empty($previousEmployer)) {

        foreach ($previousEmployer as $key => $data) {

          $previousEmployer[$key]['application_id'] = $id; 

          $previousEmployer[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

          $previousEmployer[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

        }
        
        $this->ProfileEmployer->saveMany($previousEmployer);

      }

      if (!empty($learning)) {

        foreach ($learning as $key => $data) {

          $learning[$key]['applicant_id'] = $id; 

          $learning[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

          $learning[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

        }
        
        $this->ProfileLearning->saveMany($learning);

      }

      if (!empty($service)) {

        foreach ($service as $key => $data) {

          $service[$key]['applicant_id'] = $id; 

          $service[$key]['date'] = isset($data['date'])? date('Y-m-d', strtotime($data['date'])):null; 

          $service[$key]['date_validity'] = isset($data['date_validity'])? date('Y-m-d', strtotime($data['date_validity'])):null; 

        }
        
        $this->ProfileService->saveMany($service);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Profile has been updated!.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Profile', 'Edit - Information',''); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Profile cannot be updated this time.',

        'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>@$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->ProfileImage->findById($id);

    if ($this->ProfileImage->hide($id)) {

      $path = "uploads/register/" . @$data['ProfileImage']['application_id'];

      $orgfile = $path . '/' . @$data['ProfileImage']['images'];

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

