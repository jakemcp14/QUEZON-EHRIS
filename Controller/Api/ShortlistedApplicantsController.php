<?php
App::uses('CakeEmail', 'Network/Email');

class ShortlistedApplicantsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'WalkInApplicant',

    'WalkInApplicantEmployer',

    'WalkInApplicantPds',

    'WalkInApplicantImage',

    'Employee',

    'ShortlistedApplicant',

    'SelectionProcess'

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

      $conditions['date'] = " AND DATE(ShortlistedApplicant.created) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(ShortlistedApplicant.created) >= '$start' AND DATE(ShortlistedApplicant.created) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    if (isset($this->request->query['application_type'])) {

      $application_type = $this->request->query['application_type']; 

      $conditions['date'] = " AND ShortlistedApplicant.reference LIKE '%$application_type%'";

      $conditionsPrint .= '&application_type='.$application_type;

    }

    $conditions['selection_process_id'] = "";

    if (isset($this->request->query['selection_process_id'])) {

      $selection_process_id = $this->request->query['selection_process_id']; 

      if($selection_process_id == 1000){

        $conditions['selection_process_id'] = " AND ShortlistedApplicant.disapproved_by_id IS NOT NULL";

      }else{

        $conditions['selection_process_id'] = " AND ShortlistedApplicant.selection_process_id = $selection_process_id AND ShortlistedApplicant.disapproved_by_id IS NULL";

      }

      $conditionsPrint .= '&selection_process_id='.$selection_process_id;

    }

    $this->paginate = array('ShortlistedApplicant'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('ShortlistedApplicant');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['ShortlistedApplicant'];

        $ref = substr($tmp['reference'],0,1);

        $datas[] = array(

          'id'             => $tmp['id'],

          'applicant_id'   => $tmp['applicant_id'],

          'reference'      => $tmp['reference'],

          'full_name'      => $data[0]['full_name'],

          'email'          => $tmp['email'],

          'date'           => fdate($tmp['created'],'m/d/Y'),

          'remarks'        => $tmp['remarks'],

          'position_name'  => $tmp['position_name'],

          'ref'            => $ref
        
        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => @$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ShortlistedApplicant']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function view($id = null){

    $data = $this->ShortlistedApplicant->find('first',array(

      'contain' => array(

        'WalkInApplicant' => array(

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

          'WalkInApplicantPds',

          'conditions' => array(

            'ShortlistedApplicant.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'ShortlistedApplicant.id' => $id,

        'ShortlistedApplicant.visible' => true,

      )

    ));

    $data['ShortlistedApplicant']['date'] = !is_null($data['ShortlistedApplicant']['date'])? date('m/d/Y', strtotime($data['ShortlistedApplicant']['date'])):null;

    $data['ShortlistedApplicant']['birthdate'] = !is_null($data['ShortlistedApplicant']['birthdate'])? date('m/d/Y', strtotime($data['ShortlistedApplicant']['birthdate'])):null;

    $data['WalkInApplicant']['WalkInApplicantPds']['elems'] = explode(',',@$data['WalkInApplicant']['WalkInApplicantPds']['elemSchool']);

    $data['WalkInApplicant']['WalkInApplicantPds']['sec'] = explode(',',@$data['WalkInApplicant']['WalkInApplicantPds']['secSchool']);

    $data['WalkInApplicant']['WalkInApplicantPds']['voc'] = explode(',',@$data['WalkInApplicant']['WalkInApplicantPds']['vocCourse']);

    $data['WalkInApplicant']['WalkInApplicantPds']['col'] = explode(',',@$data['WalkInApplicant']['WalkInApplicantPds']['college']);

    $data['WalkInApplicant']['WalkInApplicantPds']['grad'] = explode(',',@$data['WalkInApplicant']['WalkInApplicantPds']['gradStudies']);

    if(!empty($data['WalkInApplicant']['WalkInApplicantEmployer'])){

      foreach ($data['WalkInApplicant']['WalkInApplicantEmployer'] as $key => $value) {

        $data['WalkInApplicant']['WalkInApplicantEmployer'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'],'m/d/Y') : null;

        $data['WalkInApplicant']['WalkInApplicantEmployer'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'],'m/d/Y') : null;

      }

    }

    $applicantImage = array();

    if(!empty($data['WalkInApplicant']['WalkInApplicantImage'])){

      foreach($data['WalkInApplicant']['WalkInApplicantImage'] as $key => $image){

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

      'ok'    => true,
 
      'msg'   => 'View!.',

      'data'  => $data,

      'applicantImage' => $applicantImage

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ShortlistedApplicant->findById($id);

    if($this->ShortlistedApplicant->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Applicant has beed successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Applicant', 'Delete',$main['ShortlistedApplicant']['reference']); 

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

  public function api_email(){

    $request = $this->request->data;

    $app = $this->ShortlistedApplicant->find('first',array(

      'contain' => array(

        'SelectionProcess' => array(

          'conditions' => array(

            'SelectionProcess.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'ShortlistedApplicant.visible' => true,

        'ShortlistedApplicant.id' => $request['reference_id']

      ),

    ));

    //EMAIL VERIFICATION

      if(isset($app['ShortlistedApplicant']['email'])){

        $name = $app['ShortlistedApplicant']['first_name'].' '.substr($app['ShortlistedApplicant']['middle_name'],0,1).'. '.$app['ShortlistedApplicant']['last_name'];

        $email = $app['ShortlistedApplicant']['email'];

        if(isset($email)){

          $Email = new CakeEmail();

          $Email->emailFormat('html');

          $Email->template('shortlist-email', 'mytemplate');

          $_SESSION['name'] = $name; 

          $_SESSION['reference'] = $app['ShortlistedApplicant']['reference']; 

          $_SESSION['date'] = fdate($request['date'],'F d, Y'); 

          $_SESSION['time'] = $request['time']; 

          $_SESSION['place'] = $request['place']; 

          $_SESSION['subject'] = $app['SelectionProcess']['description']; 

          $_SESSION['id'] = $request['reference_id'];

          $Email->to($email, $name);

          $Email->subject($app['SelectionProcess']['description']);

          $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

          $Email->send();

        }

      }

    //EMAIL VERIFICATION

    $response = array(

      'ok'   => true,

      'data' => $app,       

      'msg'  => 'Email notification has been sent.'

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Email Notification - '.$app['SelectionProcess']['description'], 'Approve',$app['ShortlistedApplicant']['reference']); 

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_next($id = null){

    $app = $this->ShortlistedApplicant->findById($id);

    $process = $this->SelectionProcess->find('first',array(

      'conditions' => array(

        'SelectionProcess.visible' => true,

        'SelectionProcess.step >' => $app['ShortlistedApplicant']['selection_process_step']

      ),

      'order' => array(

        'SelectionProcess.step' => 'ASC'

      ),

    ));

    $data = array();

    if(!empty($process)){

      $data['id'] = $id;

      $data['selection_process_id'] = $process['SelectionProcess']['id'];

      $data['selection_process_step'] = $process['SelectionProcess']['step'];

    }

    $this->ShortlistedApplicant->create();

    if($this->ShortlistedApplicant->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Applicant status has been successfully saved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Shortlisted Applicants', 'Change Status',@$app['Shortlisted']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Applicant status coudln\'t change this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_disapprove($id = null){

    $app = $this->ShortlistedApplicant->findById($id);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->ShortlistedApplicant->create();

    if($this->ShortlistedApplicant->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Applicant has been successfully disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Shortlisted Applicant', 'Disapproved',@$app['ShortlistedApplicant']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Applicant coudln\'t disapproved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

