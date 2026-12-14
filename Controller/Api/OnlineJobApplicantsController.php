<?php

class OnlineJobApplicantsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'OnlineJobApplicant',

    'OnlineJobApplicantEmployer',

    'OnlineJobApplicantPds',

    'OnlineJobApplicantImage',

    'ShortlistedApplicant'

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

      $conditions['date'] = " AND DATE(OnlineJobApplicant.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(OnlineJobApplicant.date) >= '$start' AND DATE(OnlineJobApplicant.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('OnlineJobApplicant'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('OnlineJobApplicant');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['OnlineJobApplicant'];

        $datas[] = array(

          'id'             => $tmp['id'],

          'reference'      => $tmp['reference'],

          'full_name'      => $data[0]['full_name'],

          'email'          => $tmp['email'],

          'date'           => fdate($tmp['date'],'m/d/Y'),

          'remarks'        => $tmp['remarks'],
        
        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['OnlineJobApplicant']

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

    $main = @$this->request->data['OnlineJobApplicant']; 

    $previousEmployer = @$this->request->data['OnlineJobApplicantEmployer'];

    $applicantPds = @$this->request->data['OnlineJobApplicantPds'];

    $main['birthdate'] = isset($main['birthdate'])? date('Y-m-d', strtotime($main['birthdate'])):null;

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->OnlineJobApplicant->save($main)){

      $id = $this->OnlineJobApplicant->getLastInsertId();

      if (!empty($applicantPds)) {

        $applicantPds['elemSchool'] = @$applicantPds['elems'][0].','.@$applicantPds['elems'][1].','.@$applicantPds['elems'][2].','.@$applicantPds['elems'][3].','.@$applicantPds['elems'][4].','.@$applicantPds['elems'][5].','.@$applicantPds['elems'][6];

        $applicantPds['secSchool'] = @$applicantPds['sec'][0].','.@$applicantPds['sec'][1].','.@$applicantPds['sec'][2].','.@$applicantPds['sec'][3].','.@$applicantPds['sec'][4].','.@$applicantPds['sec'][5].','.@$applicantPds['sec'][6];

        $applicantPds['vocCourse'] = @$applicantPds['voc'][0].','.@$applicantPds['voc'][1].','.@$applicantPds['voc'][2].','.@$applicantPds['voc'][3].','.@$applicantPds['voc'][4].','.@$applicantPds['voc'][5].','.@$applicantPds['voc'][6];

        $applicantPds['college'] = @$applicantPds['col'][0].','.@$applicantPds['col'][1].','.@$applicantPds['col'][2].','.@$applicantPds['col'][3].','.@$applicantPds['col'][4].','.@$applicantPds['col'][5].','.@$applicantPds['col'][6];

        $applicantPds['gradStudies'] = @$applicantPds['grad'][0].','.@$applicantPds['grad'][1].','.@$applicantPds['grad'][2].','.@$applicantPds['grad'][3].','.@$applicantPds['grad'][4].','.@$applicantPds['grad'][5].','.@$applicantPds['grad'][6];

        $applicantPds['application_id'] = $id;

        $this->OnlineJobApplicantPds->create();

        $this->OnlineJobApplicantPds->save($applicantPds);

      }

      if (!empty($previousEmployer)) {

        foreach ($previousEmployer as $key => $data) {

          $previousEmployer[$key]['application_id'] = $id; 

          $previousEmployer[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

          $previousEmployer[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

        }
        
        $this->OnlineJobApplicantEmployer->saveMany($previousEmployer);

      }

      if (count($_FILES) > 0) {

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/online-applicant/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/online-applicant')) mkdir('uploads/online-applicant');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $applicationImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($applicationImage)){

          if(isset($this->request->data['OnlineJobApplicantImage'])){

            foreach ($this->request->data['OnlineJobApplicantImage'][count($this->request->data['OnlineJobApplicantImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['application_id'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->OnlineJobApplicantImage->saveMany(@$datasImages);

          }

        }

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Applicant has beed successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Online Job Applicant', 'Add',$main['reference']); 

     }else{

        $response = array(

        'ok'   => false,

        'msg'  => 'Applicant not successfully Saved!.',

        'data' => $this->request->data,

      );

     }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->OnlineJobApplicant->find('first',array(

      'contain' => array(

        'OnlineJobApplicantImage' => array(

          'conditions' => array(

            'OnlineJobApplicantImage.visible' => true

          ),

        ),

        'OnlineJobApplicantEmployer' => array(

          'conditions' => array(

            'OnlineJobApplicantEmployer.visible' => true

          ),

        ),

        'OnlineJobApplicantPds'

      ),

      'conditions' => array(

        'OnlineJobApplicant.id' => $id,

        'OnlineJobApplicant.visible' => true,

      )

    ));

    if(!empty($data['OnlineJobApplicantEmployer'])){

      foreach ($data['OnlineJobApplicantEmployer'] as $key => $value) {

        $data['OnlineJobApplicantEmployer'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'],'m/d/Y') : null;

        $data['OnlineJobApplicantEmployer'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'],'m/d/Y') : null;

      }

    }

    $data['OnlineJobApplicant']['date'] = !is_null($data['OnlineJobApplicant']['date'])? date('m/d/Y', strtotime($data['OnlineJobApplicant']['date'])):null;

    $data['OnlineJobApplicant']['birthdate'] = !is_null($data['OnlineJobApplicant']['birthdate'])? date('m/d/Y', strtotime($data['OnlineJobApplicant']['birthdate'])):null;

    $data['OnlineJobApplicantPds']['elems'] = explode(',',@$data['OnlineJobApplicantPds']['elemSchool']);

    $data['OnlineJobApplicantPds']['sec'] = explode(',',@$data['OnlineJobApplicantPds']['secSchool']);

    $data['OnlineJobApplicantPds']['voc'] = explode(',',@$data['OnlineJobApplicantPds']['vocCourse']);

    $data['OnlineJobApplicantPds']['col'] = explode(',',@$data['OnlineJobApplicantPds']['college']);

    $data['OnlineJobApplicantPds']['grad'] = explode(',',@$data['OnlineJobApplicantPds']['gradStudies']);

    $onlineImage = array();

    if(!empty($data['OnlineJobApplicantImage'])){

      foreach($data['OnlineJobApplicantImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $onlineImage[] = array(

            'imageSrc' => $this->base . '/uploads/online-applicant/' . $id . '/' . @$image['images'],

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

      'onlineImage'  =>$onlineImage,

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

    $main = @$this->request->data['OnlineJobApplicant']; 

    $previousEmployer = @$this->request->data['OnlineJobApplicantEmployer'];

    $applicantPds = @$this->request->data['OnlineJobApplicantPds'];

    $main['birthdate'] = isset($main['birthdate'])? date('Y-m-d', strtotime($main['birthdate'])):null;

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->OnlineJobApplicant->save($main)){

      if (!empty($applicantPds)) {

        $applicantPds['elemSchool'] = @$applicantPds['elems'][0].','.@$applicantPds['elems'][1].','.@$applicantPds['elems'][2].','.@$applicantPds['elems'][3].','.@$applicantPds['elems'][4].','.@$applicantPds['elems'][5].','.@$applicantPds['elems'][6];

        $applicantPds['secSchool'] = @$applicantPds['sec'][0].','.@$applicantPds['sec'][1].','.@$applicantPds['sec'][2].','.@$applicantPds['sec'][3].','.@$applicantPds['sec'][4].','.@$applicantPds['sec'][5].','.@$applicantPds['sec'][6];

        $applicantPds['vocCourse'] = @$applicantPds['voc'][0].','.@$applicantPds['voc'][1].','.@$applicantPds['voc'][2].','.@$applicantPds['voc'][3].','.@$applicantPds['voc'][4].','.@$applicantPds['voc'][5].','.@$applicantPds['voc'][6];

        $applicantPds['college'] = @$applicantPds['col'][0].','.@$applicantPds['col'][1].','.@$applicantPds['col'][2].','.@$applicantPds['col'][3].','.@$applicantPds['col'][4].','.@$applicantPds['col'][5].','.@$applicantPds['col'][6];

        $applicantPds['gradStudies'] = @$applicantPds['grad'][0].','.@$applicantPds['grad'][1].','.@$applicantPds['grad'][2].','.@$applicantPds['grad'][3].','.@$applicantPds['grad'][4].','.@$applicantPds['grad'][5].','.@$applicantPds['grad'][6];

        $applicantPds['application_id'] = $id;

        $applicantPds['visible'] = 1;

        $this->OnlineJobApplicantPds->create();

        $this->OnlineJobApplicantPds->save($applicantPds);

      }

      $this->OnlineJobApplicantEmployer->updateAll(

        array('OnlineJobApplicantEmployer.visible' => 0),

        array('OnlineJobApplicantEmployer.application_id' => $id)

      );

      if (!empty($previousEmployer)) {

        foreach ($previousEmployer as $key => $data) {

          $previousEmployer[$key]['application_id'] = $id; 

          $previousEmployer[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

          $previousEmployer[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

        }
        
        $this->OnlineJobApplicantEmployer->saveMany($previousEmployer);

      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Training Titles has beed successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Online Job Applicant', 'Edit',$main['reference']); 

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Training Titles cannot update this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->OnlineJobApplicant->findById($id);

    if($this->OnlineJobApplicant->hide($id)){

      $this->OnlineJobApplicantEmployer->updateAll(

        array('OnlineJobApplicantEmployer.visible' => 0),

        array('OnlineJobApplicantEmployer.application_id' => $id)

      );

      $this->OnlineJobApplicantImage->updateAll(

        array('OnlineJobApplicantImage.visible' => 0),

        array('OnlineJobApplicantImage.application_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Training Titles has beed successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Online Job Applicant', 'Delete',$main['OnlineJobApplicant']['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Training Title cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->OnlineJobApplicantImage->findById($id);

    if ($this->OnlineJobApplicantImage->hide($id)) {

      $path = "uploads/applicant/" . @$data['OnlineJobApplicantImage']['application_id'];

      $orgfile = $path . '/' . @$data['OnlineJobApplicantImage']['images'];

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

  public function api_shortlist($id = null){

    $app = $this->OnlineJobApplicant->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['shortlisted'] = 1;

    $data['shortlisted_by_id'] = $this->Session->read('Auth.User.id');

    $this->OnlineJobApplicant->create();

    if($this->OnlineJobApplicant->save($data)){

      $shorlist['applicant_id'] = $app['OnlineJobApplicant']['id'];

      $shorlist['reference'] = $app['OnlineJobApplicant']['reference'];

      $shorlist['first_name'] = $app['OnlineJobApplicant']['first_name'];

      $shorlist['middle_name'] = $app['OnlineJobApplicant']['middle_name'];

      $shorlist['last_name'] = $app['OnlineJobApplicant']['last_name'];

      $shorlist['email'] = $app['OnlineJobApplicant']['email'];

      $shorlist['contact_number'] = $app['OnlineJobApplicant']['contact_number'];

      $shorlist['birthdate'] = $app['OnlineJobApplicant']['birthdate'];

      $shorlist['position_id'] = $app['OnlineJobApplicant']['position_id'];

      $shorlist['position_name'] = $app['OnlineJobApplicant']['position_name'];

      $shorlist['address'] = $app['OnlineJobApplicant']['address'];

      $shorlist['city'] = $app['OnlineJobApplicant']['city'];

      $shorlist['zip_code'] = $app['OnlineJobApplicant']['zip_code'];

      $shorlist['religion'] = $app['OnlineJobApplicant']['religion'];

      $shorlist['date'] = $app['OnlineJobApplicant']['date'];

      $shorlist['remarks'] = $app['OnlineJobApplicant']['remarks'];

      $this->ShortlistedApplicant->save($shorlist);

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Online Applicant has been shortlisted.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Online Applicant', 'Shortlisted',@$app['OnlineJobApplicant']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Online Applicant coudln\'t shortlisted this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

