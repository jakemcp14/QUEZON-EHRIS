<?php
App::uses('CakeEmail', 'Network/Email');

class TrainingNominationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'TrainingNomination',

    'TrainingNominationSub',

    'TrainingNominationRequirement',

    'EmployeeLearning'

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

      $conditions['date'] = " AND DATE(TrainingNomination.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingNomination.date) >= '$start' AND DATE(TrainingNomination.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('TrainingNomination'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingNomination');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['TrainingNomination'];

        $off = $sub['PlantillaOffice'];

        $recc = $sub['TrainingRecommendation'];

        $res = $sub['Resource'];

        $title = $sub['TrainingTitle'];

        $training_recomendation[] = array(

          'id'           => $tmp['id'],

          'reference'    => $tmp['reference'],

          'office'       => $off['name'],

          'venue'        => $recc['venue'],

          'period'       => fdate($recc['date_from'],'F d - ').''.fdate($recc['date_to'],'d, Y'),

          'training_title'   =>  properCase($title['training_title']),

          'resource_person'  =>  properCase($res['resource_person_name']),

          'remarks'     =>  $tmp['remarks'],

        );

      }

    }
    
    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionsPrint' => $conditionsPrint,

      'data'=>@$training_recomendation,

      'paginator'=>$this->request->params['paging']['TrainingNomination']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingNomination'];

    $sub = $this->request->data['TrainingNominationSub'];

    $requirement = $this->request->data['TrainingNominationRequirement'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TrainingNomination->save($main)) {

      $id = $this->TrainingNomination->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['training_attendance_id'] = $id;

          $sub[$key]['recommendation_id'] = $main['training_recommendation_id'];

        }
        
        $this->TrainingNominationSub->saveMany($sub);

      }  
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['training_attendance_id'] = $id;

        }
        
        $this->TrainingNominationRequirement->saveMany($requirement);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Nomination has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Nomination', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Nomination cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingNomination->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),
        
        'TrainingRecomendation' => array(

          'TrainingTitle' => array(

            'conditions' => array(

              'TrainingTitle.visible' => true

            ),

          ),

          'Resource' => array(

            'conditions' => array(

              'Resource.visible' => true

            ),

          ),

          'conditions' => array(

            'TrainingRecomendation.visible' => true

          ),

        ),

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true,

          )

        ),

        'TrainingNominationRequirement' => array(

          'conditions' => array(

            'TrainingNominationRequirement.visible' => true

          )

        ),

        'TrainingNominationSub' => array(

          'TrainingNominationSubImage' => array(

            'conditions' => array(

              'TrainingNominationSubImage.visible' => true

            ),

          ),

          'Employee' => array(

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

            'conditions' => array(

              'Employee.visible' => true

            ),

          ),

          'conditions' => array(

            'TrainingNominationSub.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'TrainingNomination.id' => $id,

        'TrainingNomination.visible' => true,

      )

    ));

    $data['TrainingNomination']['date'] = !is_null($data['TrainingNomination']['date'])? date('m/d/Y', strtotime($data['TrainingNomination']['date'])):null;

    if(!empty($data['TrainingNominationSub'])){

      foreach ($data['TrainingNominationSub'] as $key => $value) {
    
        $data['TrainingNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
      
        $images = array();

        if(!empty($value['TrainingNominationSubImage'])){

          foreach($value['TrainingNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/nominees/' . $value['id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['TrainingNominationSub'][$key]['images'] = $images;
        
      }

    }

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

    $main = $this->request->data['TrainingNomination'];

    $sub = $this->request->data['TrainingNominationSub'];

    $requirement = $this->request->data['TrainingNominationRequirement'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TrainingNomination->save($main)) {

      $this->TrainingNominationSub->updateAll(

        array('TrainingNominationSub.visible' => 0),

        array('TrainingNominationSub.training_attendance_id' => $id)

      );

      $this->TrainingNominationRequirement->updateAll(

        array('TrainingNominationRequirement.visible' => 0),

        array('TrainingNominationRequirement.training_attendance_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['training_attendance_id'] = $id;

          $sub[$key]['recommendation_id'] = $main['training_recommendation_id'];
        
        }
        
        $this->TrainingNominationSub->saveMany($sub);

      }
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['training_attendance_id'] = $id;

        }
        
        $this->TrainingNominationRequirement->saveMany($requirement);

      }   

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Nomination has been successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Nomination', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'L & D Nomination cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingNomination->findById($id);

    if($this->TrainingNomination->hide($id)){

      $this->TrainingNominationSub->updateAll(

        array('TrainingNominationSub.visible' => 0),

        array('TrainingNominationSub.training_attendance_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Nomination has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Nomination', 'Delete',$main['TrainingNomination']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Nomination cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approved($id){

    $data['id'] = $id;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_by_id'] = NULL;

    $data['status'] = 1;

    $main = $this->TrainingNominationSub->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'TrainingNominationSub.visible' => true,

        'TrainingNominationSub.id' => $id

      )

    ));

    $nominee = $this->TrainingNomination->findById($main['TrainingNominationSub']['training_attendance_id']);

    if ($this->TrainingNominationSub->save($data)) {

      //EMAIL VERIFICATION

        // $employeeData = $this->Employee->getEmployee($main['TrainingNominationSub']['employee_id']);

        // if(isset($employeeData)){

        //   $name = @$employeeData['Employee']['proper_name'];

        //   $email = @$employeeData['Employee']['personal_email'];

        //   if(isset($email)){

        //     $Email = new CakeEmail();

        //     $Email->emailFormat('html');

        //     $Email->template('training-nomination-approve', 'mytemplate');

        //     $_SESSION['name'] = @$name; 

        //     $_SESSION['reference'] = @$nominee['TrainingNomination']['reference']; 

        //     $_SESSION['emp_num'] = @$employeeData['Employee']['employeeNumber']; 

        //     $_SESSION['employee_name'] = $name; 

        //     $_SESSION['id'] = $main['TrainingNominationSub']['training_attendance_id']; 

        //     $Email->to($email, $name);

        //     $Email->subject('L & D Local/Scholarship Nomination');

        //     $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

        //     $Email->send();

        //   }

        // }

      //EMAIL VERIFICATION


      $response = array(

        'ok' => true,

        'msg' => 'Nominee has been approved'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Nomination', 'Approved',$main['Employee']['employeeNumber']);

    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Nominee cant be approve this time'

      );

    }
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_disapproved($id){

    $data['id'] = $id;

    $data['approved_by_id'] = NULL;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['status'] = 2;

    $main = $this->TrainingNominationSub->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'TrainingNominationSub.visible' => true,

        'TrainingNominationSub.id' => $id

      )

    ));

    $nominee = $this->TrainingNomination->findById($main['TrainingNominationSub']['training_attendance_id']);

    if ($this->TrainingNominationSub->save($data)) {

      //EMAIL VERIFICATION

        // $employeeData = $this->Employee->getEmployee($main['TrainingNominationSub']['employee_id']);

        // if(isset($employeeData)){

        //   $name = @$employeeData['Employee']['proper_name'];

        //   $email = @$employeeData['Employee']['personal_email'];

        //   if(isset($email)){

        //     $Email = new CakeEmail();

        //     $Email->emailFormat('html');

        //     $Email->template('training-nomination-disapprove', 'mytemplate');

        //     $_SESSION['name'] = @$name; 

        //     $_SESSION['reference'] = @$nominee['TrainingNomination']['reference']; 

        //     $_SESSION['emp_num'] = @$employeeData['Employee']['employeeNumber']; 

        //     $_SESSION['employee_name'] = $name; 

        //     $_SESSION['id'] = $main['TrainingNominationSub']['training_attendance_id']; 

        //     $Email->to($email, $name);

        //     $Email->subject('L & D Local/Scholarship Nomination');

        //     $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

        //     $Email->send();

        //   }

        // }

      //EMAIL VERIFICATION
      
      $response = array(

        'ok' => true,

        'msg' => 'Nominee has been disapproved'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Nomination', 'Disapproved',$main['Employee']['employeeNumber']);

    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Nominee cant be disapprove this time'

      );

    }
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

