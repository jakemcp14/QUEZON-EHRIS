<?php
App::uses('CakeEmail', 'Network/Email');

class AgencyLevelAwardNominationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'AgencyLevelAwardNomination',

    'AgencyLevelAwardNominationSub',

    'AgencyLevelAwardNominationRequirement',

    'AgencyLevelAwardNominationReward',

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

      $conditions['date'] = " AND DATE(AgencyLevelAwardNomination.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(AgencyLevelAwardNomination.date) >= '$start' AND DATE(AgencyLevelAwardNomination.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('AgencyLevelAwardNomination'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('AgencyLevelAwardNomination');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['AgencyLevelAwardNomination'];

        $off = $sub['PlantillaOffice'];

        $nat = $sub['AgencyLevelAward'];

        $training_recomendation[] = array(

          'id'           => $tmp['id'],

          'reference'    => $tmp['reference'],

          'office'       => $off['name'],

          'type'         => properCase($nat['type']),

          'period'       => fdate($nat['date_from'],'F d - ').''.fdate($nat['date_to'],'d, Y'),

          'nominated_by' =>  $tmp['nominated_by'],

          'remarks'      =>  $tmp['remarks'],

          'date'         => fdate($tmp['date'],'m/d/Y')

        );

      }

    }
    
    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionsPrint' => $conditionsPrint,

      'data'=>@$training_recomendation,

      'paginator'=>$this->request->params['paging']['AgencyLevelAwardNomination']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['AgencyLevelAwardNomination'];

    $sub = $this->request->data['AgencyLevelAwardNominationSub'];

    $requirement = $this->request->data['AgencyLevelAwardNominationRequirement'];

    $reward = $this->request->data['AgencyLevelAwardNominationReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->AgencyLevelAwardNomination->save($main)) {

      $id = $this->AgencyLevelAwardNomination->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['nomination_id'] = $id;

          $sub[$key]['award_id'] = $main['award_id'];

        }
        
        $this->AgencyLevelAwardNominationSub->saveMany($sub);

      }  
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['nomination_id'] = $id;

        }
        
        $this->AgencyLevelAwardNominationRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['nomination_id'] = $id;

        }
        
        $this->AgencyLevelAwardNominationReward->saveMany($reward);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'Agency Level Award Nomination has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award Nomination', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Agency Level Award Nomination cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->AgencyLevelAwardNomination->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),
        
        'AgencyLevelAward' => array(

          'conditions' => array(

            'AgencyLevelAward.visible' => true

          ),

        ),

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true,

          )

        ),

        'AgencyLevelAwardNominationReward' => array(

          'conditions' => array(

            'AgencyLevelAwardNominationReward.visible' => true

          )

        ),

        'AgencyLevelAwardNominationRequirement' => array(

          'conditions' => array(

            'AgencyLevelAwardNominationRequirement.visible' => true

          )

        ),

        'AgencyLevelAwardNominationSub' => array(

          'AgencyLevelAwardNominationSubImage' => array(

            'conditions' => array(

              'AgencyLevelAwardNominationSubImage.visible' => true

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

            'AgencyLevelAwardNominationSub.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'AgencyLevelAwardNomination.id' => $id,

        'AgencyLevelAwardNomination.visible' => true,

      )

    ));

    $data['AgencyLevelAwardNomination']['date'] = !is_null($data['AgencyLevelAwardNomination']['date'])? date('m/d/Y', strtotime($data['AgencyLevelAwardNomination']['date'])):null;

    $data['AgencyLevelAward']['date_from'] = !is_null($data['AgencyLevelAward']['date_from'])? date('m/d/Y', strtotime($data['AgencyLevelAward']['date_from'])):null;

    $data['AgencyLevelAward']['date_to'] = !is_null($data['AgencyLevelAward']['date_to'])? date('m/d/Y', strtotime($data['AgencyLevelAward']['date_to'])):null;

    if(!empty($data['AgencyLevelAwardNominationSub'])){

      foreach ($data['AgencyLevelAwardNominationSub'] as $key => $value) {
    
        $data['AgencyLevelAwardNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
      
        $images = array();

        if(!empty($value['AgencyLevelAwardNominationSubImage'])){

          foreach($value['AgencyLevelAwardNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/agencylevelreward/' . $value['id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['AgencyLevelAwardNominationSub'][$key]['images'] = $images;
        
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

    $main = $this->request->data['AgencyLevelAwardNomination'];

    $sub = $this->request->data['AgencyLevelAwardNominationSub'];

    $requirement = $this->request->data['AgencyLevelAwardNominationRequirement'];

    $reward = $this->request->data['AgencyLevelAwardNominationReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->AgencyLevelAwardNomination->save($main)) {

      $this->AgencyLevelAwardNominationSub->updateAll(

        array('AgencyLevelAwardNominationSub.visible' => 0),

        array('AgencyLevelAwardNominationSub.nomination_id' => $id)

      );

      $this->AgencyLevelAwardNominationRequirement->updateAll(

        array('AgencyLevelAwardNominationRequirement.visible' => 0),

        array('AgencyLevelAwardNominationRequirement.nomination_id' => $id)

      );

      $this->AgencyLevelAwardNominationReward->updateAll(

        array('AgencyLevelAwardNominationReward.visible' => 0),

        array('AgencyLevelAwardNominationReward.nomination_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['nomination_id'] = $id;

          $sub[$key]['award_id'] = $main['award_id'];
        
        }
        
        $this->AgencyLevelAwardNominationSub->saveMany($sub);

      }
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['nomination_id'] = $id;

        }
        
        $this->AgencyLevelAwardNominationRequirement->saveMany($requirement);

      }  
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['nomination_id'] = $id;

        }
        
        $this->AgencyLevelAwardNominationReward->saveMany($reward);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Agency Level Award Nomination has been successfully Updated..',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award Nomination', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Agency Level Award Nomination cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->AgencyLevelAwardNomination->findById($id);

    if($this->AgencyLevelAwardNomination->hide($id)){

      $this->AgencyLevelAwardNominationSub->updateAll(

        array('AgencyLevelAwardNominationSub.visible' => 0),

        array('AgencyLevelAwardNominationSub.nomination_id' => $id)

      );

      $this->AgencyLevelAwardNominationRequirement->updateAll(

        array('AgencyLevelAwardNominationRequirement.visible' => 0),

        array('AgencyLevelAwardNominationRequirement.nomination_id' => $id)

      );

      $this->AgencyLevelAwardNominationReward->updateAll(

        array('AgencyLevelAwardNominationReward.visible' => 0),

        array('AgencyLevelAwardNominationReward.nomination_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Agency Level Award Nomination has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award Nomination', 'Delete',$main['AgencyLevelAwardNomination']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Agency Level Award Nomination cannot be deleted this time.',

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

    $main = $this->AgencyLevelAwardNominationSub->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'AgencyLevelAwardNominationSub.visible' => true,

        'AgencyLevelAwardNominationSub.id' => $id

      )

    ));

    $nominee = $this->AgencyLevelAwardNomination->findById($main['AgencyLevelAwardNominationSub']['nomination_id']);

    if ($this->AgencyLevelAwardNominationSub->save($data)) {

      //EMAIL VERIFICATION

        // $employeeData = $this->Employee->getEmployee($main['AgencyLevelAwardNominationSub']['employee_id']);

        // if(isset($employeeData)){

        //   $name = @$employeeData['Employee']['proper_name'];

        //   $email = @$employeeData['Employee']['personal_email'];

        //   if(isset($email)){

        //     $Email = new CakeEmail();

        //     $Email->emailFormat('html');

        //     $Email->template('agency-level-award-approve', 'mytemplate');

        //     $_SESSION['name'] = @$name; 

        //     $_SESSION['reference'] = @$nominee['AgencyLevelAwardNomination']['reference']; 

        //     $_SESSION['emp_num'] = @$employeeData['Employee']['employeeNumber']; 

        //     $_SESSION['employee_name'] = $name; 

        //     $_SESSION['id'] = $main['AgencyLevelAwardNominationSub']['nomination_id']; 

        //     $Email->to($email, $name);

        //     $Email->subject('Agency Level Award Nomination');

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

      $this->UserLog->addLogs('Agency Level Award Nomination', 'Approved',$main['Employee']['employeeNumber']);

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

    $main = $this->AgencyLevelAwardNominationSub->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'AgencyLevelAwardNominationSub.visible' => true,

        'AgencyLevelAwardNominationSub.id' => $id

      )

    ));

    $nominee = $this->AgencyLevelAwardNomination->findById($main['AgencyLevelAwardNominationSub']['nomination_id']);

    if ($this->AgencyLevelAwardNominationSub->save($data)) {

      //EMAIL VERIFICATION

        // $employeeData = $this->Employee->getEmployee($main['AgencyLevelAwardNominationSub']['employee_id']);

        // if(isset($employeeData)){

        //   $name = @$employeeData['Employee']['proper_name'];

        //   $email = @$employeeData['Employee']['personal_email'];

        //   if(isset($email)){

        //     $Email = new CakeEmail();

        //     $Email->emailFormat('html');

        //     $Email->template('agency-level-award-disapprove', 'mytemplate');

        //     $_SESSION['name'] = @$name; 

        //     $_SESSION['reference'] = @$nominee['AgencyLevelAwardNomination']['reference']; 

        //     $_SESSION['emp_num'] = @$employeeData['Employee']['employeeNumber']; 

        //     $_SESSION['employee_name'] = $name; 

        //     $_SESSION['id'] = $main['AgencyLevelAwardNominationSub']['nomination_id']; 

        //     $Email->to($email, $name);

        //     $Email->subject('Agency Level Award Nomination');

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

      $this->UserLog->addLogs('Agency Level Award Nomination', 'Disapproved',$main['Employee']['employeeNumber']);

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

