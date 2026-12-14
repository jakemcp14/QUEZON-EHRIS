<?php
App::uses('CakeEmail', 'Network/Email');

class IncentiveNominationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'IncentiveNomination',

    'IncentiveNominationSub',

    'IncentiveNominationRequirement',

    'IncentiveNominationReward',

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

      $conditions['date'] = " AND DATE(IncentiveNomination.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(IncentiveNomination.date) >= '$start' AND DATE(IncentiveNomination.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('IncentiveNomination'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('IncentiveNomination');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['IncentiveNomination'];

        $off = $sub['PlantillaOffice'];

        $nat = $sub['Incentive'];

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

      'paginator'=>$this->request->params['paging']['IncentiveNomination']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['IncentiveNomination'];

    $sub = $this->request->data['IncentiveNominationSub'];

    $requirement = $this->request->data['IncentiveNominationRequirement'];

    $reward = $this->request->data['IncentiveNominationReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->IncentiveNomination->save($main)) {

      $id = $this->IncentiveNomination->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['nomination_id'] = $id;

          $sub[$key]['incentive_id'] = $main['incentive_id'];

        }
        
        if(  $this->IncentiveNominationSub->saveMany($sub)){

          foreach($sub as $sb){
            
        
              $employees = $this->Employee->find('first', array(
              'conditions' => array(

              'Employee.id' => $sb['employee_id'],
              'Employee.visible' => true,
                ),
                  'fields' => array('emailAddress', 'personal_email')
                
                ));


                $employee_ids = $sb['employee_id'];

                $this->Employee->query("

                UPDATE employees as Employee SET loyalty = 1 WHERE Employee.id =  $employee_ids

                    ");

            }
          }

      }  
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['incentive_id'] = $id;

        }
        
        $this->IncentiveNominationRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['incentive_id'] = $id;

        }
        
        $this->IncentiveNominationReward->saveMany($reward);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'Incentive Nomination has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive Nomination', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Incentive Nomination cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->IncentiveNomination->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),
        
        'Incentive' => array(

          'conditions' => array(

            'Incentive.visible' => true

          ),

        ),

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true,

          )

        ),

        'IncentiveNominationReward' => array(

          'conditions' => array(

            'IncentiveNominationReward.visible' => true

          )

        ),

        'IncentiveNominationRequirement' => array(

          'conditions' => array(

            'IncentiveNominationRequirement.visible' => true

          )

        ),

        'IncentiveNominationSub' => array(

          'IncentiveNominationSubImage' => array(

            'conditions' => array(

              'IncentiveNominationSubImage.visible' => true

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

            'IncentiveNominationSub.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'IncentiveNomination.id' => $id,

        'IncentiveNomination.visible' => true,

      )

    ));

    $data['IncentiveNomination']['date'] = !is_null($data['IncentiveNomination']['date'])? date('m/d/Y', strtotime($data['IncentiveNomination']['date'])):null;

    $data['Incentive']['date_from'] = !is_null($data['Incentive']['date_from'])? date('m/d/Y', strtotime($data['Incentive']['date_from'])):null;

    $data['Incentive']['date_to'] = !is_null($data['Incentive']['date_to'])? date('m/d/Y', strtotime($data['Incentive']['date_to'])):null;

    if(!empty($data['IncentiveNominationSub'])){

      foreach ($data['IncentiveNominationSub'] as $key => $value) {
    
        $data['IncentiveNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
      
        $images = array();

        if(!empty($value['IncentiveNominationSubImage'])){

          foreach($value['IncentiveNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/incentive/' . $value['id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['IncentiveNominationSub'][$key]['images'] = $images;
        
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

    $main = $this->request->data['IncentiveNomination'];

    $sub = $this->request->data['IncentiveNominationSub'];

    $requirement = $this->request->data['IncentiveNominationRequirement'];

    $reward = $this->request->data['IncentiveNominationReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->IncentiveNomination->save($main)) {

      $this->IncentiveNominationSub->updateAll(

        array('IncentiveNominationSub.visible' => 0),

        array('IncentiveNominationSub.nomination_id' => $id)

      );

      $this->IncentiveNominationRequirement->updateAll(

        array('IncentiveNominationRequirement.visible' => 0),

        array('IncentiveNominationRequirement.incentive_id' => $id)

      );

      $this->IncentiveNominationReward->updateAll(

        array('IncentiveNominationReward.visible' => 0),

        array('IncentiveNominationReward.incentive_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['nomination_id'] = $id;

          $sub[$key]['incentive_id'] = $main['incentive_id'];
        
        }
        
        $this->IncentiveNominationSub->saveMany($sub);

      }
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['incentive_id'] = $id;

        }
        
        $this->IncentiveNominationRequirement->saveMany($requirement);

      }  
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['incentive_id'] = $id;

        }
        
        $this->IncentiveNominationReward->saveMany($reward);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Incentive Nomination has been successfully Updated..',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive Nomination', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Incentive Nomination cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->IncentiveNomination->findById($id);

    if($this->IncentiveNomination->hide($id)){

      $this->IncentiveNominationSub->updateAll(

        array('IncentiveNominationSub.visible' => 0),

        array('IncentiveNominationSub.nomination_id' => $id)

      );

      $this->IncentiveNominationRequirement->updateAll(

        array('IncentiveNominationRequirement.visible' => 0),

        array('IncentiveNominationRequirement.incentive_id' => $id)

      );

      $this->IncentiveNominationReward->updateAll(

        array('IncentiveNominationReward.visible' => 0),

        array('IncentiveNominationReward.incentive_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Incentive Nomination has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive Nomination', 'Delete',$main['IncentiveNomination']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Incentive Nomination cannot be deleted this time.',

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

    $main = $this->IncentiveNominationSub->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'IncentiveNominationSub.visible' => true,

        'IncentiveNominationSub.id' => $id

      )

    ));

    $nominee = $this->IncentiveNomination->findById($main['IncentiveNominationSub']['nomination_id']);

    if ($this->IncentiveNominationSub->save($data)) {

      //EMAIL VERIFICATION

        // $employeeData = $this->Employee->getEmployee($main['IncentiveNominationSub']['employee_id']);

        // if(isset($employeeData)){

        //   $name = @$employeeData['Employee']['proper_name'];

        //   $email = @$employeeData['Employee']['personal_email'];

        //   if(isset($email)){

        //     $Email = new CakeEmail();

        //     $Email->emailFormat('html');

        //     $Email->template('incentive-nomination-approve', 'mytemplate');

        //     $_SESSION['name'] = @$name; 

        //     $_SESSION['reference'] = @$nominee['IncentiveNomination']['reference']; 

        //     $_SESSION['emp_num'] = @$employeeData['Employee']['employeeNumber']; 

        //     $_SESSION['employee_name'] = $name; 

        //     $_SESSION['id'] = $main['IncentiveNominationSub']['nomination_id']; 

        //     $Email->to($email, $name);

        //     $Email->subject('Incentive Nomination');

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

      $this->UserLog->addLogs('Incentive Nomination', 'Approved',$main['Employee']['employeeNumber']);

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

    $main = $this->IncentiveNominationSub->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'IncentiveNominationSub.visible' => true,

        'IncentiveNominationSub.id' => $id

      )

    ));

    $nominee = $this->IncentiveNomination->findById($main['IncentiveNominationSub']['nomination_id']);

    if ($this->IncentiveNominationSub->save($data)) {

      //EMAIL VERIFICATION

        // $employeeData = $this->Employee->getEmployee($main['IncentiveNominationSub']['employee_id']);

        // if(isset($employeeData)){

        //   $name = @$employeeData['Employee']['proper_name'];

        //   $email = @$employeeData['Employee']['personal_email'];

        //   if(isset($email)){

        //     $Email = new CakeEmail();

        //     $Email->emailFormat('html');

        //     $Email->template('incentive-nomination-disapprove', 'mytemplate');

        //     $_SESSION['name'] = @$name; 

        //     $_SESSION['reference'] = @$nominee['IncentiveNomination']['reference']; 

        //     $_SESSION['emp_num'] = @$employeeData['Employee']['employeeNumber']; 

        //     $_SESSION['employee_name'] = $name; 

        //     $_SESSION['id'] = $main['IncentiveNominationSub']['nomination_id']; 

        //     $Email->to($email, $name);

        //     $Email->subject('Incentive Nomination');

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

      $this->UserLog->addLogs('Incentive Nomination', 'Disapproved',$main['Employee']['employeeNumber']);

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

