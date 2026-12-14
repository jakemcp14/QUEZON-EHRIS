<?php

App::uses('CakeEmail', 'Network/Email');

class IncentivesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'Employee',

    'Incentive',  

    'IncentiveNominationSub', 

    'IncentiveSub',

    'IncentiveRequirement',

    'IncentiveReward',

    'IncentiveImage',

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

      $conditions['date'] = " AND DATE(Incentive.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Incentive.date) >= '$start' AND DATE(Incentive.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Incentive'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Incentive');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Incentive'];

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

      'paginator'=>$this->request->params['paging']['Incentive']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function view($id = null){

    $data = $this->Incentive->find('first',array(

      'contain'    => array(

        'IncentiveRequirement' => array(

          'conditions' => array(

            'IncentiveRequirement.visible' => true

          ),

        ),

        'IncentiveReward' => array(

          'conditions' => array(

            'IncentiveReward.visible' => true

          ),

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

            'IncentiveNominationSub.visible' => true,

            'IncentiveNominationSub.joined' => true

          )

        ),

        'IncentiveImage' => array(

          'conditions' => array(

            'IncentiveImage.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Incentive.id'    => $id,

        'Incentive.visible' => true,

      )

    ));

    $data['Incentive']['date'] = !is_null($data['Incentive']['date'])? date('m/d/Y', strtotime($data['Incentive']['date'])):null;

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

  public function add(){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = $this->request->data['Incentive'];

    $requirement = $this->request->data['IncentiveRequirement'];

    $reward = $this->request->data['IncentiveReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->Incentive->save($main)) {

      $id = $this->Incentive->getLastInsertId();
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['incentive_id'] = $id;

        }
        
        $this->IncentiveRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['incentive_id'] = $id;

        }
        
        $this->IncentiveReward->saveMany($reward);

      } 

      $response = array(

        'ok'  => true,

        'msg' => 'Incentive has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Incentive cannot be saved this time.',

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

    $main = $this->request->data['Incentive'];

    $requirement = $this->request->data['IncentiveRequirement'];

    $reward = $this->request->data['IncentiveReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->Incentive->save($main)) {

      $this->IncentiveReward->updateAll(

        array('IncentiveReward.visible' => 0),

        array('IncentiveReward.incentive_id' => $id)

      );

      $this->IncentiveRequirement->updateAll(

        array('IncentiveRequirement.visible' => 0),

        array('IncentiveRequirement.incentive_id' => $id)

      );
            
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['incentive_id'] = $id;

        }
        
        $this->IncentiveRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['incentive_id'] = $id;

        }
        
        $this->IncentiveReward->saveMany($reward);

      } 

      $response = array(

        'ok'   => true,

        'msg'  => 'Incentive has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Incentive cannot be updated successfully.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Incentive->findById($id);

    if($this->Incentive->hide($id)){

      $this->IncentiveReward->updateAll(

        array('IncentiveReward.visible' => 0),

        array('IncentiveReward.incentive_id' => $id)

      );

      $this->IncentiveRequirement->updateAll(

        array('IncentiveRequirement.visible' => 0),

        array('IncentiveRequirement.incentive_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Incentive has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive', 'Delete',$main['Incentive']['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Incentive cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->IncentiveImage->findById($id);

    if ($this->IncentiveImage->hide($id)) {

      $path = "uploads/incentive/" . @$data['IncentiveImage']['bank_id'];

      $orgfile = $path . '/' . @$data['IncentiveImage']['images'];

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

    $app = $this->Incentive->findById($id);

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

    $main = $this->IncentiveNominationSub->find('first',array(

      'conditions' => array(

        'IncentiveNominationSub.visible' => true,

        'IncentiveNominationSub.incentive_id' => $id,

        'IncentiveNominationSub.employee_id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));
    
    $array = array(

      'id'             => @$main['IncentiveNominationSub']['id'],

      'incentive_id'       => $id,

      'employee_id'    => $this->Session->read('Auth.User.employeeId'),

      'employeeNumber' => @$employeeData['Employee']['employeeNumber'],

      'employee_name'  => @$employeeData['Employee']['proper_name'],

      'position'       => @$employeeData['PlantillaPosition']['name'],

      'date'           => date('Y-m-d'),

      'joined'         => 1

    );

    $this->IncentiveNominationSub->create();

    if($this->IncentiveNominationSub->save($array)){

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

    $app = $this->Incentive->findById($id);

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

    $main = $this->IncentiveNominationSub->find('first',array(

      'conditions' => array(

        'IncentiveNominationSub.visible' => true,

        'IncentiveNominationSub.incentive_id' => $id,

        'IncentiveNominationSub.employee_id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));
    
    $array = array(

      'id'             => @$main['IncentiveNominationSub']['id'],

      'incentive_id'       => $id,

      'employee_id'    => $this->Session->read('Auth.User.employeeId'),

      'employeeNumber' => @$employeeData['Employee']['employeeNumber'],

      'employee_name'  => @$employeeData['Employee']['proper_name'],

      'position'       => @$employeeData['PlantillaPosition']['name'],

      'date'           => date('Y-m-d'),

      'joined'         => 0

    );

    $this->IncentiveNominationSub->create();

    if($this->IncentiveNominationSub->save($array)){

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

