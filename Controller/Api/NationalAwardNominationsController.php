<?php
App::uses('CakeEmail', 'Network/Email');

class NationalAwardNominationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'NationalAwardNomination',

    'NationalAwardNominationSub',

    'NationalAwardNominationRequirement',

    'NationalAwardNominationReward',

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

      $conditions['date'] = " AND DATE(NationalAwardNomination.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(NationalAwardNomination.date) >= '$start' AND DATE(NationalAwardNomination.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('NationalAwardNomination'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('NationalAwardNomination');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['NationalAwardNomination'];

        $off = $sub['PlantillaOffice'];

        $nat = $sub['NationalAward'];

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

      'paginator'=>$this->request->params['paging']['NationalAwardNomination']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['NationalAwardNomination'];

    $sub = $this->request->data['NationalAwardNominationSub'];

    $requirement = $this->request->data['NationalAwardNominationRequirement'];

    $reward = $this->request->data['NationalAwardNominationReward'];

  
    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->NationalAwardNomination->save($main)) {

      $id = $this->NationalAwardNomination->getLastInsertId();
      
      if(!empty($sub)){


        foreach ($sub as $key => $value) {
          
          $sub[$key]['nomination_id'] = $id;

          $sub[$key]['award_id'] = $main['national_award_id'];

        }
        
        if($this->NationalAwardNominationSub->saveMany($sub)){


          foreach($sub as $sb){
            
            // $employees = $this->Employee->find('first', array(
            //   'conditions' => array(

            //   'Employee.id' => $sb['employee_id'],
            //   'Employee.visible' => true,
            //     ),
            //       'fields' => array('emailAddress', 'personal_email')
                
            //     ));


            //     $employee_ids = $sb['employee_id'];

            //     $this->Employee->query("

            //     UPDATE employees as Employee SET loyalty = 1 WHERE Employee.id =  $employee_ids

            //         ");

            // }

              

            // debug($employees);

            // $email = '';

            //   if($employees['Employee']['personal_email'] != '' || $employees['Employee']['personal_email'] != null){
            //     $email = $employees['Employee']['personal_email'];

            //   } else if($employees['Employee']['emailAddress'] != '' || $employees['Employee']['emailAddress'] != null){

            //     $email = $employees['Employee']['emailAddress'];

            //   }


              

            // if(!empty($employees)){

            //   if($email != ''){


            //     $Email = new CakeEmail();
    
            //     $Email->emailFormat('html');
            //     $Email->template('awardee_notification', 'mytemplate');
    
            //     $_SESSION['employee_name'] = $sb['employee_name'];
            //     $_SESSION['nomination_title'] = $reward[0]['reward'];
            //     $_SESSION['nomination_date'] =   $main['date'];
            //     $_SESSION['id'] = $id;
    
            //     $Email->to($email, $sb['employee_name']);
            //     $Email->subject('Nomination Notification ' . $sb['employee_name']);
            //     $Email->from(array($this->Global->Settings('email') => 'LIBI'));
    
            //     $Email->send();

                  

            //   }

            // }
                
        }

      }  
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['nomination_id'] = $id;

        }
        
        $this->NationalAwardNominationRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['nomination_id'] = $id;

        }
        
        $this->NationalAwardNominationReward->saveMany($reward);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'National Award Nomination has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Nomination', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'National Award Nomination cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->NationalAwardNomination->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),
        
        'NationalAward' => array(

          'conditions' => array(

            'NationalAward.visible' => true

          ),

        ),

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true,

          )

        ),

        'NationalAwardNominationReward' => array(

          'conditions' => array(

            'NationalAwardNominationReward.visible' => true

          )

        ),

        'NationalAwardNominationRequirement' => array(

          'conditions' => array(

            'NationalAwardNominationRequirement.visible' => true

          )

        ),

        'NationalAwardNominationSub' => array(

          'NationalAwardNominationSubImage' => array(

            'conditions' => array(

              'NationalAwardNominationSubImage.visible' => true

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

            'NationalAwardNominationSub.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'NationalAwardNomination.id' => $id,

        'NationalAwardNomination.visible' => true,

      )

    ));

    $data['NationalAwardNomination']['date'] = !is_null($data['NationalAwardNomination']['date'])? date('m/d/Y', strtotime($data['NationalAwardNomination']['date'])):null;

    $data['NationalAward']['date_from'] = !is_null($data['NationalAward']['date_from'])? date('m/d/Y', strtotime($data['NationalAward']['date_from'])):null;

    $data['NationalAward']['date_to'] = !is_null($data['NationalAward']['date_to'])? date('m/d/Y', strtotime($data['NationalAward']['date_to'])):null;

    if(!empty($data['NationalAwardNominationSub'])){

      foreach ($data['NationalAwardNominationSub'] as $key => $value) {
    
        $data['NationalAwardNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
      
        $images = array();

        if(!empty($value['NationalAwardNominationSubImage'])){

          foreach($value['NationalAwardNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/nationalaward/' . $value['id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['NationalAwardNominationSub'][$key]['images'] = $images;
        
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

    $main = $this->request->data['NationalAwardNomination'];

    $sub = $this->request->data['NationalAwardNominationSub'];

    $requirement = $this->request->data['NationalAwardNominationRequirement'];

    $reward = $this->request->data['NationalAwardNominationReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->NationalAwardNomination->save($main)) {

      $this->NationalAwardNominationSub->updateAll(

        array('NationalAwardNominationSub.visible' => 0),

        array('NationalAwardNominationSub.nomination_id' => $id)

      );

      $this->NationalAwardNominationRequirement->updateAll(

        array('NationalAwardNominationRequirement.visible' => 0),

        array('NationalAwardNominationRequirement.nomination_id' => $id)

      );

      $this->NationalAwardNominationReward->updateAll(

        array('NationalAwardNominationReward.visible' => 0),

        array('NationalAwardNominationReward.nomination_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['nomination_id'] = $id;

          $sub[$key]['award_id'] = $main['national_award_id'];
        
        }
        
        $this->NationalAwardNominationSub->saveMany($sub);

      }
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['nomination_id'] = $id;

        }
        
        $this->NationalAwardNominationRequirement->saveMany($requirement);

      }  
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['nomination_id'] = $id;

        }
        
        $this->NationalAwardNominationReward->saveMany($reward);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'National Award Nomination has been successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Nomination', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'National Award Nomination cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->NationalAwardNomination->findById($id);

    if($this->NationalAwardNomination->hide($id)){

      $this->NationalAwardNominationSub->updateAll(

        array('NationalAwardNominationSub.visible' => 0),

        array('NationalAwardNominationSub.nomination_id' => $id)

      );

      $this->NationalAwardNominationRequirement->updateAll(

        array('NationalAwardNominationRequirement.visible' => 0),

        array('NationalAwardNominationRequirement.nomination_id' => $id)

      );

      $this->NationalAwardNominationReward->updateAll(

        array('NationalAwardNominationReward.visible' => 0),

        array('NationalAwardNominationReward.nomination_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'National Award Nomination has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Nomination', 'Delete',$main['NationalAwardNomination']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'National Award Nomination cannot be deleted this time.',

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

    $main = $this->NationalAwardNominationSub->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'NationalAwardNominationSub.visible' => true,

        'NationalAwardNominationSub.id' => $id

      )

    ));

    $nominee = $this->NationalAwardNomination->findById($main['NationalAwardNominationSub']['nomination_id']);

    if ($this->NationalAwardNominationSub->save($data)) {

      //EMAIL VERIFICATION

        // $employeeData = $this->Employee->getEmployee($main['NationalAwardNominationSub']['employee_id']);

        // if(isset($employeeData)){

        //   $name = @$employeeData['Employee']['proper_name'];

        //   $email = @$employeeData['Employee']['personal_email'];

        //   if(isset($email)){

        //     $Email = new CakeEmail();

        //     $Email->emailFormat('html');

        //     $Email->template('national-award-nomination-approve', 'mytemplate');

        //     $_SESSION['name'] = @$name; 

        //     $_SESSION['reference'] = @$nominee['NationalAwardNomination']['reference']; 

        //     $_SESSION['emp_num'] = @$employeeData['Employee']['employeeNumber']; 

        //     $_SESSION['employee_name'] = $name; 

        //     $_SESSION['id'] = $main['NationalAwardNominationSub']['nomination_id']; 

        //     $Email->to($email, $name);

        //     $Email->subject('National Award Nomination');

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

      $this->UserLog->addLogs('National Award Nomination', 'Approved',$main['Employee']['employeeNumber']);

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

    $main = $this->NationalAwardNominationSub->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'NationalAwardNominationSub.visible' => true,

        'NationalAwardNominationSub.id' => $id

      )

    ));

    $nominee = $this->NationalAwardNomination->findById($main['NationalAwardNominationSub']['nomination_id']);

    if ($this->NationalAwardNominationSub->save($data)) {

      //EMAIL VERIFICATION

        // $employeeData = $this->Employee->getEmployee($main['NationalAwardNominationSub']['employee_id']);

        // if(isset($employeeData)){

        //   $name = @$employeeData['Employee']['proper_name'];

        //   $email = @$employeeData['Employee']['personal_email'];

        //   if(isset($email)){

        //     $Email = new CakeEmail();

        //     $Email->emailFormat('html');

        //     $Email->template('national-award-nomination-disapprove', 'mytemplate');

        //     $_SESSION['name'] = @$name; 

        //     $_SESSION['reference'] = @$nominee['NationalAwardNomination']['reference']; 

        //     $_SESSION['emp_num'] = @$employeeData['Employee']['employeeNumber']; 

        //     $_SESSION['employee_name'] = $name; 

        //     $_SESSION['id'] = $main['NationalAwardNominationSub']['nomination_id']; 

        //     $Email->to($email, $name);

        //     $Email->subject('National Award Nomination');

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

      $this->UserLog->addLogs('National Award Nomination', 'Disapproved',$main['Employee']['employeeNumber']);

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

