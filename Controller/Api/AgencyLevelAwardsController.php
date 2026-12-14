<?php

App::uses('CakeEmail', 'Network/Email');
class AgencyLevelAwardsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'Employee',

    'AgencyLevelAward',

    'AgencyLevelAwardNominationSub',

    'AgencyLevelAwardSub',

    'AgencyLevelAwardRequirement',

    'AgencyLevelAwardReward',

    'AgencyLevelRewardImage',

    'Employee'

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

      $conditions['date'] = " AND DATE(AgencyLevelAward.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(AgencyLevelAward.date) >= '$start' AND DATE(AgencyLevelAward.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('AgencyLevelAward'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('AgencyLevelAward');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['AgencyLevelAward'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'type'          => properCase($tmp['type']),

          'period'        => fdate($tmp['date_from'],'F d - ').''.fdate($tmp['date_to'],'d, Y'),
     
          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['AgencyLevelAward']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function view($id = null){

    $data = $this->AgencyLevelAward->find('first',array(

      'contain'    => array(

        'AgencyLevelAwardRequirement' => array(

          'conditions' => array(

            'AgencyLevelAwardRequirement.visible' => true

          ),

        ),

        'AgencyLevelAwardReward' => array(

          'conditions' => array(

            'AgencyLevelAwardReward.visible' => true

          ),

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

            'AgencyLevelAwardNominationSub.visible' => true,

            'AgencyLevelAwardNominationSub.joined' => true

          )

        ),

      ),

      'conditions' => array(

        'AgencyLevelAward.id'    => $id,

        'AgencyLevelAward.visible' => true,

      )

    ));

    $data['AgencyLevelAward']['date'] = !is_null($data['AgencyLevelAward']['date'])? date('m/d/Y', strtotime($data['AgencyLevelAward']['date'])):null;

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

  public function add(){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = $this->request->data['AgencyLevelAward'];

    $requirement = $this->request->data['AgencyLevelAwardRequirement'];

    $reward = $this->request->data['AgencyLevelAwardReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->AgencyLevelAward->save($main)) {

      $id = $this->AgencyLevelAward->getLastInsertId();
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['award_id'] = $id;

        }
        
        $this->AgencyLevelAwardRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['award_id'] = $id;

        }
        
        $this->AgencyLevelAwardReward->saveMany($reward);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'Agency Level Award has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Agency Level Award cannot be saved this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);

    $main = $this->request->data['AgencyLevelAward'];

    $requirement = $this->request->data['AgencyLevelAwardRequirement'];

    $reward = $this->request->data['AgencyLevelAwardReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->AgencyLevelAward->save($main)) {

      $this->AgencyLevelAwardRequirement->updateAll(

        array('AgencyLevelAwardRequirement.visible' => 0),

        array('AgencyLevelAwardRequirement.award_id' => $id)

      );

      $this->AgencyLevelAwardReward->updateAll(

        array('AgencyLevelAwardReward.visible' => 0),

        array('AgencyLevelAwardReward.award_id' => $id)

      );
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['award_id'] = $id;

        }
        
        $this->AgencyLevelAwardRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['award_id'] = $id;

        }
        
        $this->AgencyLevelAwardReward->saveMany($reward);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'Agency Level Award has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Agency Level Award cannot be updated successfully.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null){

    $main = $this->AgencyLevelAward->findById($id);

    if($this->AgencyLevelAward->hide($id)){

      $this->AgencyLevelAwardReward->updateAll(

        array('AgencyLevelAwardReward.visible' => 0),

        array('AgencyLevelAwardReward.award_id' => $id)

      );

      $this->AgencyLevelAwardRequirement->updateAll(

        array('AgencyLevelAwardRequirement.visible' => 0),

        array('AgencyLevelAwardRequirement.award_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Agency Level Award has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award', 'Delete',$main['AgencyLevelAward']['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Agency Level Award cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->AgencyLevelAwardNominationSubImage->findById($id);

    if ($this->AgencyLevelAwardNominationSubImage->hide($id)) {

      $path = "uploads/agencylevelreward/" . @$data['AgencyLevelAwardNominationSubImage']['nominee_id'];

      $orgfile = $path . '/' . @$data['AgencyLevelAwardNominationSubImage']['images'];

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

  public function api_join($id = null){

    $app = $this->AgencyLevelAward->findById($id);

    $employeeData = $this->Employee->find('first', array(

      'contain' => array(

        'PlantillaPosition' => array(

          'conditions' => array(

            'PlantillaPosition.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Employee.visible' => true,

        'Employee.id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));

    $main = $this->AgencyLevelAwardNominationSub->find('first',array(

      'conditions' => array(

        'AgencyLevelAwardNominationSub.visible' => true,

        'AgencyLevelAwardNominationSub.award_id' => $id,

        'AgencyLevelAwardNominationSub.employee_id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));
    
    $array = array(

      'id'             => @$main['AgencyLevelAwardNominationSub']['id'],

      'award_id'       => $id,

      'employee_id'    => $this->Session->read('Auth.User.employeeId'),

      'employeeNumber' => @$employeeData['Employee']['employeeNumber'],

      'employee_name'  => @$employeeData['Employee']['proper_name'],

      'position'       => @$employeeData['PlantillaPosition']['name'],

      'date'           => date('Y-m-d'),

      'joined'         => 1

    );

    $this->AgencyLevelAwardNominationSub->create();

    if($this->AgencyLevelAwardNominationSub->save($array)){

      $response = array(

        'ok'   => true,

        'data' => $array,       

        'msg'  => 'You have been successfully joined this training.'

      );

    } else {

      $response = array(

        'ok'   => false,

        'data' => $array,

        'msg'  =>'Request coudln\'t saved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_unjoin($id = null){

    $app = $this->AgencyLevelAward->findById($id);

    $employeeData = $this->Employee->find('first', array(

      'contain' => array(

        'PlantillaPosition' => array(

          'conditions' => array(

            'PlantillaPosition.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Employee.visible' => true,

        'Employee.id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));

    $main = $this->AgencyLevelAwardNominationSub->find('first',array(

      'conditions' => array(

        'AgencyLevelAwardNominationSub.visible' => true,

        'AgencyLevelAwardNominationSub.award_id' => $id,

        'AgencyLevelAwardNominationSub.employee_id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));
    
    $array = array(

      'id'             => @$main['AgencyLevelAwardNominationSub']['id'],

      'award_id'       => $id,

      'employee_id'    => $this->Session->read('Auth.User.employeeId'),

      'employeeNumber' => @$employeeData['Employee']['employeeNumber'],

      'employee_name'  => @$employeeData['Employee']['proper_name'],

      'position'       => @$employeeData['PlantillaPosition']['name'],

      'date'           => date('Y-m-d'),

      'joined'         => 0

    );

    $this->AgencyLevelAwardNominationSub->create();

    if($this->AgencyLevelAwardNominationSub->save($array)){

      $response = array(

        'ok'   => true,

        'data' => $array,       

        'msg'  => 'You have been successfully leave this training.'

      );

    } else {

      $response = array(

        'ok'   => false,

        'data' => $array,

        'msg'  =>'Request coudln\'t saved this time.'

      );

    }


    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

}

