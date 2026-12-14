<?php

class NationalAwardsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'Employee',
    
    'NationalAward',

    'NationalAwardRequirement',

    'NationalAwardReward',

    'NationalAwardNominationSub',

    'NationalAwardImage'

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

      $conditions['date'] = " AND DATE(NationalAward.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(NationalAward.date) >= '$start' AND DATE(NationalAward.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('NationalAward'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('NationalAward');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['NationalAward'];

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

      'paginator'=>$this->request->params['paging']['NationalAward']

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

    $main = $this->request->data['NationalAward'];

    $requirement = $this->request->data['NationalAwardRequirement'];

    $reward = $this->request->data['NationalAwardReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->NationalAward->save($main)) {

      $id = $this->NationalAward->getLastInsertId();
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['award_id'] = $id;

        }
        
        $this->NationalAwardRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['award_id'] = $id;

        }
        
        $this->NationalAwardReward->saveMany($reward);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'National Award Proposal has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Proposal', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'National Award Proposal cannot be saved this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->NationalAward->find('first',array(

      'contain'    => array(

        'NationalAwardRequirement' => array(

          'conditions' => array(

            'NationalAwardRequirement.visible' => true

          ),

        ),

        'NationalAwardReward' => array(

          'conditions' => array(

            'NationalAwardReward.visible' => true

          ),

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

            'NationalAwardNominationSub.visible' => true,

            'NationalAwardNominationSub.joined' => true

          )

        ),

        'NationalAwardImage' => array(

          'conditions' => array(

            'NationalAwardImage.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'NationalAward.id'    => $id,

        'NationalAward.visible' => true,

      )

    ));

    $data['NationalAward']['date'] = !is_null($data['NationalAward']['date'])? date('m/d/Y', strtotime($data['NationalAward']['date'])):null;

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

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);

    $main = $this->request->data['NationalAward'];

    $requirement = $this->request->data['NationalAwardRequirement'];

    $reward = $this->request->data['NationalAwardReward'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y-m-d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->NationalAward->save($main)) {

      $this->NationalAwardRequirement->updateAll(

        array('NationalAwardRequirement.visible' => 0),

        array('NationalAwardRequirement.award_id' => $id)

      );

      $this->NationalAwardReward->updateAll(

        array('NationalAwardReward.visible' => 0),

        array('NationalAwardReward.award_id' => $id)

      );
      
      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['award_id'] = $id;

        }
        
        $this->NationalAwardRequirement->saveMany($requirement);

      } 
      
      if(!empty($reward)){
        
        foreach ($reward as $key => $value) {
          
          $reward[$key]['award_id'] = $id;

        }
        
        $this->NationalAwardReward->saveMany($reward);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'National Award Proposal has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Proposal', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'National Award Proposal cannot be updated successfully.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null){
    
    $main = $this->NationalAward->findById($id);

    if($this->NationalAward->hide($id)){

      $this->NationalAwardImage->updateAll(

        array('NationalAwardImage.visible' => 0),

        array('NationalAwardImage.nationalaward_id' => $id)

      );

      $this->NationalAwardRequirement->updateAll(

        array('NationalAwardRequirement.visible' => 0),

        array('NationalAwardRequirement.award_id' => $id)

      );

      $this->NationalAwardReward->updateAll(

        array('NationalAwardReward.visible' => 0),

        array('NationalAwardReward.award_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'National Award has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Nationa lAward', 'Delete',$main['NationalAward']['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'National Award cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->NationalAwardImage->findById($id);

    if ($this->NationalAwardImage->hide($id)) {

      $path = "uploads/nationalaward/" . @$data['NationalAwardImage']['bank_id'];

      $orgfile = $path . '/' . @$data['NationalAwardImage']['images'];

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

    $app = $this->NationalAward->findById($id);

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

    $main = $this->NationalAwardNominationSub->find('first',array(

      'conditions' => array(

        'NationalAwardNominationSub.visible' => true,

        'NationalAwardNominationSub.award_id' => $id,

        'NationalAwardNominationSub.employee_id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));
    
    $array = array(

      'id'             => @$main['NationalAwardNominationSub']['id'],

      'award_id'       => $id,

      'nomination_id'  => @$main['NationalAwardNominationSub']['nomination_id'],

      'employee_id'    => $this->Session->read('Auth.User.employeeId'),

      'employeeNumber' => @$employeeData['Employee']['employeeNumber'],

      'employee_name'  => @$employeeData['Employee']['proper_name'],

      'position'       => @$employeeData['PlantillaPosition']['name'],

      'date'           => date('Y-m-d'),

      'joined'         => 1

    );

    $this->NationalAwardNominationSub->create();

    if($this->NationalAwardNominationSub->save($array)){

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

    $app = $this->NationalAward->findById($id);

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

    $main = $this->NationalAwardNominationSub->find('first',array(

      'conditions' => array(

        'NationalAwardNominationSub.visible' => true,

        'NationalAwardNominationSub.award_id' => $id,

        'NationalAwardNominationSub.employee_id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));
    
    $array = array(

      'id'             => @$main['NationalAwardNominationSub']['id'],

      'award_id'       => $id,

      'employee_id'    => $this->Session->read('Auth.User.employeeId'),

      'employeeNumber' => @$employeeData['Employee']['employeeNumber'],

      'employee_name'  => @$employeeData['Employee']['proper_name'],

      'position'       => @$employeeData['PlantillaPosition']['name'],

      'date'           => date('Y-m-d'),

      'joined'        => false

    );

    $this->NationalAwardNominationSub->create();

    if($this->NationalAwardNominationSub->save($array)){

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

