<?php

class TrainingRecomendationsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'TrainingNominationSub',
    
    'TrainingRecomendation',

    'TrainingRecomendationSubEmployee',

    'TrainingRecomendationSubProvider',

    'TrainingRecomendationSubAdministrator',

    'TrainingRecomendationSubSecretariat',

    'TrainingRecomendationSubBudget',

    'TrainingRecomendationSubActivity',

    'TrainingRecomendationRequirement',

    'TrainingRecomendationImage',

    'TrainingTitle',

    'TrainingFacility',

    'Resource',

    'TrainingProvider'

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

      $conditions['date'] = " AND DATE(TrainingRecomendation.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingRecomendation.date) >= '$start' AND DATE(TrainingRecomendation.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('TrainingRecomendation'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingRecomendation');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $TrainingRecomendation){

        $recc = $TrainingRecomendation['TrainingRecomendation'];

        $resource = $TrainingRecomendation['Resource'];

        $title = $TrainingRecomendation['TrainingTitle'];

        $training_recomendation[] = array(

          'id'                   => $recc['id'],

          'reference'            => $recc['reference'],

          'venue'                => $recc['venue'],
  
          'training_title'       => properCase($title['training_title']),

          'type'                 => $title['training_type'],

          'sub_type'             => $title['training_sub_type'] == 'Others: (Please specify)' ? $title['training_sub_type_other'] : $title['training_sub_type'],

          'resource_person'      => $resource['resource_person_name'],

          'period'               => fdate($recc['date_from'],'F d - ').''.fdate($recc['date_to'],'d, Y'),

        );

      }

    }
    
    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionsPrint' => $conditionsPrint,

      'data'=>@$training_recomendation,

      'paginator'=>$this->request->params['paging']['TrainingRecomendation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingRecomendation'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    $admin = $this->request->data['TrainingRecomendationSubAdministrator'];

    $secretary = $this->request->data['TrainingRecomendationSubSecretariat'];

    $budget = $this->request->data['TrainingRecomendationSubBudget'];

    $activity = $this->request->data['TrainingRecomendationSubActivity'];

    $requirement = $this->request->data['TrainingRecomendationRequirement'];

    if($this->TrainingRecomendation->save($main)) {

      $id = $this->TrainingRecomendation->getLastInsertId();
  
      if(!empty($admin)){
        
        foreach ($admin as $key => $value) {
          
          $admin[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationSubAdministrator->saveMany($admin);

      }  

      if(!empty($secretary)){
        
        foreach ($secretary as $key => $value) {
          
          $secretary[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationSubSecretariat->saveMany($secretary);

      }   

      if(!empty($budget)){
        
        foreach ($budget as $key => $value) {
          
          $budget[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationSubBudget->saveMany($budget);

      } 

      if(!empty($activity)){
        
        foreach ($activity as $key => $value) {

          $activity[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;
          
          $activity[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationSubActivity->saveMany($activity);

      }  

      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationRequirement->saveMany($requirement);

      }       

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Activity Proposal has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Activity Proposal', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Activity Proposal cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingRecomendation->find('first',array(

      'contain'    => array(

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

        'TrainingRecomendationRequirement' => array(

          'TrainingRecomendationImage' => array(

            'conditions' => array(

              'TrainingRecomendationImage.visible' => true

            ),

          ),

          'conditions' => array(

            'TrainingRecomendationRequirement.visible' => true,

             'TrainingRecomendationRequirement.trainingRecomendationId' => $id

          )

        ),

        'TrainingRecomendationSubAdministrator' => array(

          'conditions' => array(

            'TrainingRecomendationSubAdministrator.visible' => true,

             'TrainingRecomendationSubAdministrator.trainingRecomendationId' => $id

          )

        ),

        'TrainingRecomendationSubSecretariat' => array(

          'conditions' => array(

            'TrainingRecomendationSubSecretariat.visible' => true,
 
            'TrainingRecomendationSubSecretariat.trainingRecomendationId' => $id

          )

        ),

        'TrainingRecomendationSubBudget' => array(

          'conditions' => array(

            'TrainingRecomendationSubBudget.visible' => true,
 
            'TrainingRecomendationSubBudget.trainingRecomendationId' => $id

          )

        ),

        'TrainingRecomendationSubActivity' => array(

          'conditions' => array(

            'TrainingRecomendationSubActivity.visible' => true,
 
            'TrainingRecomendationSubActivity.trainingRecomendationId' => $id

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

            'TrainingNominationSub.visible' => true,

            'TrainingNominationSub.joined' => true

          )

        ),

      ),

      'conditions' => array(

        'TrainingRecomendation.id'    => $id,

        'TrainingRecomendation.visible' => true,

      )

    ));

    $data['TrainingRecomendation']['date'] = !is_null($data['TrainingRecomendation']['date'])? date('m/d/Y', strtotime($data['TrainingRecomendation']['date'])):null;

    $data['TrainingRecomendation']['date_from'] = !is_null($data['TrainingRecomendation']['date_from'])? date('m/d/Y', strtotime($data['TrainingRecomendation']['date_from'])):null;

    $data['TrainingRecomendation']['date_to'] = !is_null($data['TrainingRecomendation']['date_to'])? date('m/d/Y', strtotime($data['TrainingRecomendation']['date_to'])):null;

    $data['TrainingRecomendation']['period'] = fdate($data['TrainingRecomendation']['date_from'],'F d - ').''.fdate($data['TrainingRecomendation']['date_to'],'d, Y');

    $data['TrainingRecomendation']['training_sub_type'] =  $data['TrainingTitle']['training_sub_type'] == 'Others: (Please specify)' ? $data['TrainingTitle']['training_sub_type_other'] : $data['TrainingTitle']['training_sub_type'];
    
    if($data['TrainingRecomendationSubActivity']){

      foreach ($data['TrainingRecomendationSubActivity'] as $key => $value) {

        $data['TrainingRecomendationSubActivity'][$key]['date'] = !is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null;

      }

    }

    if(!empty($data['TrainingNominationSub'])){

      foreach ($data['TrainingNominationSub'] as $key => $value) {
    
        $data['TrainingNominationSub'][$key]['name'] = @$value['Employee']['employeeNumber'].' - '.@$value['Employee']['full_name'];
      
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
    
    if(!empty($data['TrainingRecomendationRequirement'])){

      foreach ($data['TrainingRecomendationRequirement'] as $key => $value) {
        
        $images = array();

        if(!empty($value['TrainingRecomendationImage'])){

          foreach($value['TrainingRecomendationImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/traintraining-recommendation/' . $value['id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['TrainingRecomendationRequirement'][$key]['images'] = $images;
        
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

    $main = $this->request->data['TrainingRecomendation'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    $admin = $this->request->data['TrainingRecomendationSubAdministrator'];

    $secretary = $this->request->data['TrainingRecomendationSubSecretariat'];

    $budget = $this->request->data['TrainingRecomendationSubBudget'];

    $activity = $this->request->data['TrainingRecomendationSubActivity'];

    $requirement = $this->request->data['TrainingRecomendationRequirement'];

    if($this->TrainingRecomendation->save($main)) {

      $this->TrainingRecomendationSubAdministrator->updateAll(

        array('TrainingRecomendationSubAdministrator.visible' => 0),

        array('TrainingRecomendationSubAdministrator.trainingRecomendationId' => $id)

      );

      $this->TrainingRecomendationSubSecretariat->updateAll(

        array('TrainingRecomendationSubSecretariat.visible' => 0),

        array('TrainingRecomendationSubSecretariat.trainingRecomendationId' => $id)

      );

      $this->TrainingRecomendationSubBudget->updateAll(

        array('TrainingRecomendationSubBudget.visible' => 0),

        array('TrainingRecomendationSubBudget.trainingRecomendationId' => $id)

      );

      $this->TrainingRecomendationSubActivity->updateAll(

        array('TrainingRecomendationSubActivity.visible' => 0),

        array('TrainingRecomendationSubActivity.trainingRecomendationId' => $id)

      );

      $this->TrainingRecomendationRequirement->updateAll(

        array('TrainingRecomendationRequirement.visible' => 0),

        array('TrainingRecomendationRequirement.trainingRecomendationId' => $id)

      );
      
      if(!empty($admin)){
        
        foreach ($admin as $key => $value) {
          
          $admin[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationSubAdministrator->saveMany($admin);

      }  

      if(!empty($secretary)){
        
        foreach ($secretary as $key => $value) {
          
          $secretary[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationSubSecretariat->saveMany($secretary);

      }

      if(!empty($budget)){
        
        foreach ($budget as $key => $value) {
          
          $budget[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationSubBudget->saveMany($budget);

      } 

      if(!empty($activity)){
        
        foreach ($activity as $key => $value) {

          $activity[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;
          
          $activity[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationSubActivity->saveMany($activity);

      }  

      if(!empty($requirement)){
        
        foreach ($requirement as $key => $value) {
          
          $requirement[$key]['trainingRecomendationId'] = $id;
        
        }

        $this->TrainingRecomendationRequirement->saveMany($requirement);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Activity Proposal has been successfully Updated..',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Activity Proposal', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'L & D Activity Activity cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingRecomendation->findById($id);

    if($this->TrainingRecomendation->hide($id)){

      $this->TrainingRecomendationSubAdministrator->updateAll(

        array('TrainingRecomendationSubAdministrator.visible' => 0),

        array('TrainingRecomendationSubAdministrator.trainingRecomendationId' => $id)

      );

      $this->TrainingRecomendationSubSecretariat->updateAll(

        array('TrainingRecomendationSubSecretariat.visible' => 0),

        array('TrainingRecomendationSubSecretariat.trainingRecomendationId' => $id)

      );

      $this->TrainingRecomendationSubBudget->updateAll(

        array('TrainingRecomendationSubBudget.visible' => 0),

        array('TrainingRecomendationSubBudget.trainingRecomendationId' => $id)

      );

      $this->TrainingRecomendationSubActivity->updateAll(

        array('TrainingRecomendationSubActivity.visible' => 0),

        array('TrainingRecomendationSubActivity.trainingRecomendationId' => $id)

      );

      $this->TrainingRecomendationRequirement->updateAll(

        array('TrainingRecomendationRequirement.visible' => 0),

        array('TrainingRecomendationRequirement.trainingRecomendationId' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Activity Proposal has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Activity Proposal', 'Delete',$main['TrainingRecomendation']['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Activity Proposal cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_join($id = null){

    $app = $this->TrainingRecomendation->findById($id);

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

    $main = $this->TrainingNominationSub->find('first',array(

      'conditions' => array(

        'TrainingNominationSub.visible' => true,

        'TrainingNominationSub.recommendation_id' => $id,

        'TrainingNominationSub.employee_id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));
    
    $array = array(

      'id'                => @$main['TrainingNominationSub']['id'],

      'recommendation_id' => $id,

      'training_attendance_id' => @$main['TrainingNominationSub']['training_attendance_id'],

      'employee_id'       => $this->Session->read('Auth.User.employeeId'),

      'employeeNumber'   => @$employeeData['Employee']['employeeNumber'],

      'employee_name'     => @$employeeData['Employee']['proper_name'],

      'position'          => @$employeeData['PlantillaPosition']['name'],

      'date'              => date('Y-m-d'),

      'joined'            => 1

    );

    $this->TrainingNominationSub->create();

    if($this->TrainingNominationSub->save($array)){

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

    $app = $this->TrainingRecomendation->findById($id);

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

    $main = $this->TrainingNominationSub->find('first',array(

      'conditions' => array(

        'TrainingNominationSub.visible' => true,

        'TrainingNominationSub.recommendation_id' => $id,

        'TrainingNominationSub.employee_id' => $this->Session->read('Auth.User.employeeId')

      ),

    ));
    
    $array = array(

      'id'                => @$main['TrainingNominationSub']['id'],

      'recommendation_id' => $id,

      'training_attendance_id' => @$main['TrainingNominationSub']['training_attendance_id'],

      'employee_id'       => $this->Session->read('Auth.User.employeeId'),

      'employeeNumber'   => @$employeeData['Employee']['employeeNumber'],

      'employee_name'     => @$employeeData['Employee']['proper_name'],

      'position'          => @$employeeData['PlantillaPosition']['name'],

      'date'              => date('Y-m-d'),

      'joined'            => 0

    );

    $this->TrainingNominationSub->create();

    if($this->TrainingNominationSub->save($array)){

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

  public function api_deleteImage($id = null) {

    $data = $this->TrainingRecomendationImage->findById($id);

    if ($this->TrainingRecomendationImage->hide($id)) {

      $path = "uploads/traintraining-recommendation/" . @$data['TrainingRecomendationImage']['tr_id'];

      $orgfile = $path . '/' . @$data['TrainingRecomendationImage']['images'];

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

}

