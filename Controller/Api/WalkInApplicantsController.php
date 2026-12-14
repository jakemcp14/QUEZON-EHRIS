<?php

class WalkInApplicantsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
    
    $this->Auth->allow('add', 'edit', 'api_job_applications');

  }

  public $uses = array(

    'WalkInApplicant',

    'WalkInApplicantEmployer',

    'WalkInApplicantLearning',

    'WalkInApplicantService',

    'WalkInApplicantPds',

    'WalkInApplicantImage',

    'ShortlistedApplicant',

    'SelectionProcess',
    'PublicationVacantPosition',
    'PlantillaPosition'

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

      $conditions['date'] = " AND DATE(WalkInApplicant.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(WalkInApplicant.date) >= '$start' AND DATE(WalkInApplicant.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('WalkInApplicant'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('WalkInApplicant');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['WalkInApplicant'];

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

      'paginator' => $this->request->params['paging']['WalkInApplicant']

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

    $main = @$this->request->data['WalkInApplicant']; 

    $previousEmployer = @$this->request->data['WalkInApplicantEmployer'];

    $learning = @$this->request->data['WalkInApplicantLearning'];

    $service = @$this->request->data['WalkInApplicantService'];

    $applicantPds = @$this->request->data['WalkInApplicantPds'];

    $main['birthdate'] = isset($main['birthdate'])? date('Y-m-d', strtotime($main['birthdate'])):null;

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->WalkInApplicant->save($main)){

      $id = $this->WalkInApplicant->getLastInsertId();

      if (!empty($applicantPds)) {

        $applicantPds['elemSchool'] = @$applicantPds['elems'][0].','.@$applicantPds['elems'][1].','.@$applicantPds['elems'][2].','.@$applicantPds['elems'][3].','.@$applicantPds['elems'][4].','.@$applicantPds['elems'][5].','.@$applicantPds['elems'][6];

        $applicantPds['secSchool'] = @$applicantPds['sec'][0].','.@$applicantPds['sec'][1].','.@$applicantPds['sec'][2].','.@$applicantPds['sec'][3].','.@$applicantPds['sec'][4].','.@$applicantPds['sec'][5].','.@$applicantPds['sec'][6];

        $applicantPds['vocCourse'] = @$applicantPds['voc'][0].','.@$applicantPds['voc'][1].','.@$applicantPds['voc'][2].','.@$applicantPds['voc'][3].','.@$applicantPds['voc'][4].','.@$applicantPds['voc'][5].','.@$applicantPds['voc'][6];

        $applicantPds['college'] = @$applicantPds['col'][0].','.@$applicantPds['col'][1].','.@$applicantPds['col'][2].','.@$applicantPds['col'][3].','.@$applicantPds['col'][4].','.@$applicantPds['col'][5].','.@$applicantPds['col'][6];

        $applicantPds['gradStudies'] = @$applicantPds['grad'][0].','.@$applicantPds['grad'][1].','.@$applicantPds['grad'][2].','.@$applicantPds['grad'][3].','.@$applicantPds['grad'][4].','.@$applicantPds['grad'][5].','.@$applicantPds['grad'][6];

        $applicantPds['application_id'] = $id;

        $this->WalkInApplicantPds->create();

        $this->WalkInApplicantPds->save($applicantPds);

      }

      if (!empty($previousEmployer)) {

        foreach ($previousEmployer as $key => $data) {

          $previousEmployer[$key]['application_id'] = $id; 

          $previousEmployer[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

          $previousEmployer[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

        }
        
        $this->WalkInApplicantEmployer->saveMany($previousEmployer);

      }

      if (!empty($learning)) {

        foreach ($learning as $key => $data) {

          $learning[$key]['applicant_id'] = $id; 

          $learning[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

          $learning[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

        }
        
        $this->WalkInApplicantLearning->saveMany($learning);

      }

      if (!empty($service)) {

        foreach ($service as $key => $data) {

          $service[$key]['applicant_id'] = $id; 

          $service[$key]['date'] = isset($data['date'])? date('Y-m-d', strtotime($data['date'])):null; 

          $service[$key]['date_validity'] = isset($data['date_validity'])? date('Y-m-d', strtotime($data['date_validity'])):null; 

        }
        
        $this->WalkInApplicantService->saveMany($service);

      }

      if (count($_FILES) > 0) {

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/applicant/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/applicant')) mkdir('uploads/applicant');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $applicationImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($applicationImage)){

          if(isset($this->request->data['WalkInApplicantImage'])){

            foreach ($this->request->data['WalkInApplicantImage'][count($this->request->data['WalkInApplicantImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['application_id'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->WalkInApplicantImage->saveMany(@$datasImages);

          }

        }

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Applicant has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Build-up Applicant', 'Add',$main['reference']); 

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

    $data = $this->WalkInApplicant->find('first',array(

      'contain' => array(

        'WalkInApplicantImage' => array(

          'conditions' => array(

            'WalkInApplicantImage.visible' => true

          ),

        ),

        'WalkInApplicantEmployer' => array(

          'conditions' => array(

            'WalkInApplicantEmployer.visible' => true

          ),

        ),

        'WalkInApplicantLearning' => array(

          'conditions' => array(

            'WalkInApplicantLearning.visible' => true

          ),

        ),

        'WalkInApplicantService' => array(

          'conditions' => array(

            'WalkInApplicantService.visible' => true

          ),

        ),

        'WalkInApplicantPds'

      ),

      'conditions' => array(

        'WalkInApplicant.id' => $id,

        'WalkInApplicant.visible' => true,

      )

    ));

    if(!empty($data['WalkInApplicantEmployer'])){

      foreach ($data['WalkInApplicantEmployer'] as $key => $value) {

        $data['WalkInApplicantEmployer'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'],'m/d/Y') : null;

        $data['WalkInApplicantEmployer'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'],'m/d/Y') : null;

      }

    }

    if(!empty($data['WalkInApplicantLearning'])){

      foreach ($data['WalkInApplicantLearning'] as $key => $value) {

        $data['WalkInApplicantLearning'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'],'m/d/Y') : null;

        $data['WalkInApplicantLearning'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'],'m/d/Y') : null;

      }

    }

    if(!empty($data['WalkInApplicantService'])){

      foreach ($data['WalkInApplicantService'] as $key => $value) {

        $data['WalkInApplicantService'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

        $data['WalkInApplicantService'][$key]['date_validity'] = isset($value['date_validity']) ? fdate($value['date_validity'],'m/d/Y') : null;

      }

    }

    $data['WalkInApplicant']['date'] = !is_null($data['WalkInApplicant']['date'])? date('m/d/Y', strtotime($data['WalkInApplicant']['date'])):null;

    $data['WalkInApplicant']['birthdate'] = !is_null($data['WalkInApplicant']['birthdate'])? date('m/d/Y', strtotime($data['WalkInApplicant']['birthdate'])):null;

    $data['WalkInApplicantPds']['elems'] = explode(',',@$data['WalkInApplicantPds']['elemSchool']);

    $data['WalkInApplicantPds']['sec'] = explode(',',@$data['WalkInApplicantPds']['secSchool']);

    $data['WalkInApplicantPds']['voc'] = explode(',',@$data['WalkInApplicantPds']['vocCourse']);

    $data['WalkInApplicantPds']['col'] = explode(',',@$data['WalkInApplicantPds']['college']);

    $data['WalkInApplicantPds']['grad'] = explode(',',@$data['WalkInApplicantPds']['gradStudies']);

    $applicantImage = array();

    if(!empty($data['WalkInApplicantImage'])){

      foreach($data['WalkInApplicantImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $applicantImage[] = array(

            'imageSrc' => $this->base . '/uploads/applicant/' . $id . '/' . @$image['images'],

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

      'applicantImage'  =>$applicantImage,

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

    $main = @$this->request->data['WalkInApplicant']; 

    $previousEmployer = @$this->request->data['WalkInApplicantEmployer'];

    $learning = @$this->request->data['WalkInApplicantLearning'];

    $service = @$this->request->data['WalkInApplicantService'];

    $applicantPds = @$this->request->data['WalkInApplicantPds'];

    $main['birthdate'] = isset($main['birthdate'])? date('Y-m-d', strtotime($main['birthdate'])):null;

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->WalkInApplicant->save($main)){

      if (!empty($applicantPds)) {

        $applicantPds['elemSchool'] = @$applicantPds['elems'][0].','.@$applicantPds['elems'][1].','.@$applicantPds['elems'][2].','.@$applicantPds['elems'][3].','.@$applicantPds['elems'][4].','.@$applicantPds['elems'][5].','.@$applicantPds['elems'][6];

        $applicantPds['secSchool'] = @$applicantPds['sec'][0].','.@$applicantPds['sec'][1].','.@$applicantPds['sec'][2].','.@$applicantPds['sec'][3].','.@$applicantPds['sec'][4].','.@$applicantPds['sec'][5].','.@$applicantPds['sec'][6];

        $applicantPds['vocCourse'] = @$applicantPds['voc'][0].','.@$applicantPds['voc'][1].','.@$applicantPds['voc'][2].','.@$applicantPds['voc'][3].','.@$applicantPds['voc'][4].','.@$applicantPds['voc'][5].','.@$applicantPds['voc'][6];

        $applicantPds['college'] = @$applicantPds['col'][0].','.@$applicantPds['col'][1].','.@$applicantPds['col'][2].','.@$applicantPds['col'][3].','.@$applicantPds['col'][4].','.@$applicantPds['col'][5].','.@$applicantPds['col'][6];

        $applicantPds['gradStudies'] = @$applicantPds['grad'][0].','.@$applicantPds['grad'][1].','.@$applicantPds['grad'][2].','.@$applicantPds['grad'][3].','.@$applicantPds['grad'][4].','.@$applicantPds['grad'][5].','.@$applicantPds['grad'][6];

        $applicantPds['application_id'] = $id;

        $applicantPds['visible'] = 1;

        $this->WalkInApplicantPds->create();

        $this->WalkInApplicantPds->save($applicantPds);

      }

      $this->WalkInApplicantEmployer->updateAll(

        array('WalkInApplicantEmployer.visible' => 0),

        array('WalkInApplicantEmployer.application_id' => $id)

      );

      if (!empty($previousEmployer)) {

        foreach ($previousEmployer as $key => $data) {

          $previousEmployer[$key]['application_id'] = $id; 

          $previousEmployer[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

          $previousEmployer[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

        }
        
        $this->WalkInApplicantEmployer->saveMany($previousEmployer);

      }

      $this->WalkInApplicantLearning->updateAll(

        array('WalkInApplicantLearning.visible' => 0),

        array('WalkInApplicantLearning.applicant_id' => $id)

      );

      if (!empty($learning)) {

        foreach ($learning as $key => $data) {

          $learning[$key]['applicant_id'] = $id; 

          $learning[$key]['start_date'] = isset($data['start_date'])? date('Y-m-d', strtotime($data['start_date'])):null; 

          $learning[$key]['end_date'] = isset($data['end_date'])? date('Y-m-d', strtotime($data['end_date'])):null; 

        }
        
        $this->WalkInApplicantLearning->saveMany($learning);

      }

      $this->WalkInApplicantService->updateAll(

        array('WalkInApplicantService.visible' => 0),

        array('WalkInApplicantService.applicant_id' => $id)

      );

      if (!empty($service)) {

        foreach ($service as $key => $data) {

          $service[$key]['applicant_id'] = $id; 

          $service[$key]['date'] = isset($data['date'])? date('Y-m-d', strtotime($data['date'])):null; 

          $service[$key]['date_validity'] = isset($data['date_validity'])? date('Y-m-d', strtotime($data['date_validity'])):null; 

        }
        
        $this->WalkInApplicantService->saveMany($service);

      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Applicant has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Build-Up Applicant', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Applicant cannot update this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->WalkInApplicant->findById($id);

    if($this->WalkInApplicant->hide($id)){

      $this->WalkInApplicantEmployer->updateAll(

        array('WalkInApplicantEmployer.visible' => 0),

        array('WalkInApplicantEmployer.application_id' => $id)

      );

      $this->WalkInApplicantImage->updateAll(

        array('WalkInApplicantImage.visible' => 0),

        array('WalkInApplicantImage.application_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Applicant has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Build-Up Applicant', 'Delete',$main['WalkInApplicant']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Applicant cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->WalkInApplicantImage->findById($id);

    if ($this->WalkInApplicantImage->hide($id)) {

      $path = "uploads/applicant/" . @$data['WalkInApplicantImage']['application_id'];

      $orgfile = $path . '/' . @$data['WalkInApplicantImage']['images'];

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

    $app = $this->WalkInApplicant->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['shortlisted'] = 1;

    $data['shortlisted_by_id'] = $this->Session->read('Auth.User.id');

    $this->WalkInApplicant->create();

    if($this->WalkInApplicant->save($data)){

      $shorlist['applicant_id'] = $app['WalkInApplicant']['id'];

      $shorlist['reference'] = $app['WalkInApplicant']['reference'];

      $shorlist['first_name'] = $app['WalkInApplicant']['first_name'];

      $shorlist['middle_name'] = $app['WalkInApplicant']['middle_name'];

      $shorlist['last_name'] = $app['WalkInApplicant']['last_name'];

      $shorlist['email'] = $app['WalkInApplicant']['email'];

      $shorlist['contact_number'] = $app['WalkInApplicant']['contact_number'];

      $shorlist['birthdate'] = $app['WalkInApplicant']['birthdate'];

      $shorlist['position_id'] = $app['WalkInApplicant']['position_id'];

      $shorlist['position_name'] = $app['WalkInApplicant']['position_name'];

      $shorlist['address'] = $app['WalkInApplicant']['address'];

      $shorlist['city'] = $app['WalkInApplicant']['city'];

      $shorlist['zip_code'] = $app['WalkInApplicant']['zip_code'];

      $shorlist['religion'] = $app['WalkInApplicant']['religion'];

      $shorlist['date'] = $app['WalkInApplicant']['date'];

      $shorlist['remarks'] = $app['WalkInApplicant']['remarks'];

      $process = $this->SelectionProcess->find('first',array(

        'conditions' => array(

          'SelectionProcess.visible' => true,

        ),

        'order' => array(

          'SelectionProcess.step' => 'ASC'

        ),

      ));

      if(!empty($process)){

        $shorlist['selection_process_id'] = $process['SelectionProcess']['id'];

        $shorlist['selection_process_step'] = $process['SelectionProcess']['step'];

      }

      $this->ShortlistedApplicant->save($shorlist);

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Applicant has been successfully shortlisted.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Build-Up of Applicant', 'Shortlisted',@$app['WalkInApplicant']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Applicant cannot be shortlisted this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }
   public function api_job_applications($id = null)
  {
    $pos = $this->request->query['pos'];

    $datas = array();

    if ($pos == 'vacant-position') {

      $conditions = array();

      $conditions['PublicationVacantPosition.visible'] = true;

      $today = date('Y-m-0d');

      if (isset($this->request->query['online'])) {
        $conditions['online'] = "AND DATE(PublicationVacantPosition.postingDate) <= '$today' AND DATE(PublicationVacantPosition.closingDate) >= '$today'";
      }

      // $tmp = $this->PublicationVacantPosition->find('all', array(

      //   'conditions' => $conditions,

      //   'order' => array(

      //     'PublicationVacantPosition.id' => 'ASC',

      //   )

      // ));

      $tmp = $this->PublicationVacantPosition->query($this->PublicationVacantPosition->getAllPublicationVacantPosition($conditions));

      if (!empty($tmp)) {

        foreach ($tmp as $k => $data) {

          $tmp2 = $this->PlantillaPosition->find('first', array(

            'conditions' => array(

              'PlantillaPosition.visible' => true,

              'PlantillaPosition.id' => $data['PublicationVacantPosition']['PlantillaPositionId']

            ),

            'order' => array(

              'PlantillaPosition.name' => 'ASC',

            )

          ));

          $datas[]['Position'] = array(

            'id'    => $data['PublicationVacantPosition']['id'],

            'position_id'    => $data['PublicationVacantPosition']['PlantillaPositionId'],

            'value' => @$tmp2['PlantillaPosition']['name'],

          );
        }
      }
    }


    $response = array(

      'ok'   => true,


      'msg'  => 'WTF',

      'data' => $datas,

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }


}

