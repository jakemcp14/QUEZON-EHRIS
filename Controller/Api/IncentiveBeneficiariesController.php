<?php

class IncentiveBeneficiariesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'IncentiveBeneficiary',

    'IncentiveBeneficiarySub',

    'IncentiveSubImage',

    'Incentive',

    'IncentiveNomination',

    'IncentiveNominationSubImage',

    'IncentiveBeneficiarySub',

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

      $conditions['date'] = " AND DATE(IncentiveBeneficiary.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(IncentiveBeneficiary.date) >= '$start' AND DATE(IncentiveBeneficiary.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('IncentiveBeneficiary'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('IncentiveBeneficiary');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['IncentiveBeneficiary'];

        $off = $sub['PlantillaOffice'];

        $nat = $sub['Incentive'];

        $training_recomendation[] = array(

          'id'           => $tmp['id'],

          'reference'    => $tmp['reference'],

          'office'       => $off['name'],

          'type'         => properCase($nat['type']),

          'nominated_by' => $tmp['nominated_by'],

          'date'         => fdate($tmp['date'],'m/d/Y'),

          'status'       => $tmp['status'],

        );

      }

    }
    
    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionsPrint' => $conditionsPrint,

      'data'=>@$training_recomendation,

      'paginator'=>$this->request->params['paging']['IncentiveBeneficiary']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function view($id = null){

    $data = $this->IncentiveBeneficiary->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),
        
        'IncentiveNomination' => array(

          'Incentive' => array(

            'conditions' => array(

              'Incentive.visible' => true

            ),

          ),

          'conditions' => array(

            'IncentiveNomination.visible' => true

          ),

        ),

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true,

          )

        ),

        'IncentiveBeneficiarySub' => array(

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

            'IncentiveBeneficiarySub.visible' => true,

            'IncentiveBeneficiarySub.checked' => true,

          )

        ),

      ),

      'conditions' => array(

        'IncentiveBeneficiary.id' => $id,

        'IncentiveBeneficiary.visible' => true,

      )

    ));

    $data['IncentiveBeneficiary']['date'] = !is_null($data['IncentiveBeneficiary']['date'])? date('m/d/Y', strtotime($data['IncentiveBeneficiary']['date'])):null;

    $data['Incentive']['date_from'] = !is_null($data['IncentiveNomination']['Incentive']['date_from'])? date('m/d/Y', strtotime($data['IncentiveNomination']['Incentive']['date_from'])):null;

    $data['Incentive']['date_to'] = !is_null($data['IncentiveNomination']['Incentive']['date_to'])? date('m/d/Y', strtotime($data['IncentiveNomination']['Incentive']['date_to'])):null;

    if(!empty($data['IncentiveBeneficiarySub'])){

      foreach ($data['IncentiveBeneficiarySub'] as $key => $value) {
    
        $data['IncentiveBeneficiarySub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
      
        $images = Set::extract('{}.IncentiveNominationSubImage',$this->IncentiveNominationSubImage->find('all',array(

          'conditions' => array(

            'IncentiveNominationSubImage.visible' => true,

            'IncentiveNominationSubImage.nominee_id' => $value['nomination_sub_id']

          ),

        )));

        $data['IncentiveBeneficiarySub'][$key]['IncentiveNominationSubImage'] = $images;

        $images = array();

        if(!empty($data['IncentiveBeneficiarySub'][$key]['IncentiveNominationSubImage'])){

          foreach($data['IncentiveBeneficiarySub'][$key]['IncentiveNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/incentive/' . $value['nomination_sub_id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['IncentiveBeneficiarySub'][$key]['images'] = $images;

      } 

    }

    $data['IncentiveBeneficiarySubEdit'] = Set::extract('{}.IncentiveBeneficiarySub',$this->IncentiveBeneficiarySub->find('all',array(
      
      'contain' => array(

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

      ),

      'conditions' => array(

        'IncentiveBeneficiarySub.visible' => true,

        'IncentiveBeneficiarySub.beneficiary_id' => $id,

      ),

    )));

    if(!empty($data['IncentiveBeneficiarySubEdit'])){

      foreach ($data['IncentiveBeneficiarySubEdit'] as $key => $value) {
      
        $images = Set::extract('{}.IncentiveNominationSubImage',$this->IncentiveNominationSubImage->find('all',array(

          'conditions' => array(

            'IncentiveNominationSubImage.visible' => true,

            'IncentiveNominationSubImage.nominee_id' => $value['nomination_sub_id']

          ),

        )));

        $data['IncentiveBeneficiarySubEdit'][$key]['IncentiveNominationSubImage'] = $images;

        $images = array();

        if(!empty($data['IncentiveBeneficiarySubEdit'][$key]['IncentiveNominationSubImage'])){

          foreach($data['IncentiveBeneficiarySubEdit'][$key]['IncentiveNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/incentive/' . $value['nomination_sub_id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['IncentiveBeneficiarySubEdit'][$key]['images'] = $images;

      } 

    }

    $data['IncentiveBeneficiarySubEdit'] = !empty($data['IncentiveBeneficiarySubEdit']) ? $data['IncentiveBeneficiarySubEdit'] : array();
    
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

    $main = $this->request->data['IncentiveBeneficiary'];

    $sub = $this->request->data['IncentiveBeneficiarySub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->IncentiveBeneficiary->save($main)) {

      $id = $this->IncentiveBeneficiary->getLastInsertId();
      
      $this->IncentiveNomination->updateAll(

        array('IncentiveNomination.beneficiary_id' => $id),

        array('IncentiveNomination.id' => $main['nomination_id'])

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['beneficiary_id'] = $id;

        }
        
        $this->IncentiveBeneficiarySub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Incentive Beneficiary has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive Beneficiary', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Incentive Beneficiary cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['IncentiveBeneficiary'];

    $sub = $this->request->data['IncentiveBeneficiarySub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->IncentiveBeneficiary->save($main)) {
      
      $this->IncentiveNomination->updateAll(

        array('IncentiveNomination.beneficiary_id' => NULL),

        array('IncentiveNomination.beneficiary_id' => $id)

      );

      $this->IncentiveBeneficiarySub->updateAll(

        array('IncentiveBeneficiarySub.visible' => 0),

        array('IncentiveBeneficiarySub.beneficiary_id' => $id)

      );
      
      $this->IncentiveNomination->updateAll(

        array('IncentiveNomination.beneficiary_id' => $id),

        array('IncentiveNomination.id' => $main['nomination_id'])

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['beneficiary_id'] = $id;

        }
        
        $this->IncentiveBeneficiarySub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Incentive Beneficiary has been successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive Beneficiary', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Incentive Beneficiary cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->IncentiveBeneficiary->findById($id);

    if($this->IncentiveBeneficiary->hide($id)){

      $this->IncentiveNomination->updateAll(

        array('IncentiveNomination.beneficiary_id' => NULL),

        array('IncentiveNomination.beneficiary_id' => $id)

      );

      $this->IncentiveBeneficiarySub->updateAll(

        array('IncentiveBeneficiarySub.visible' => 0),

        array('IncentiveBeneficiarySub.beneficiary_id' => $id)

      );

      $response = array(

        'ok'  => true,

        'msg' => 'Incentive Beneficiary has been successfully deleted.',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive Beneficiary', 'Delete',$main['IncentiveBeneficiary']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Incentive Beneficiary cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->IncentiveBeneficiary->findById($id);

    $data['id'] = $id;

    $data['status'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->IncentiveBeneficiary->create();

    if($this->IncentiveBeneficiary->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Incentive Beneficiary has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive Beneficiary', 'Approve',@$app['IncentiveBeneficiary']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Incentive Beneficiary coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->IncentiveBeneficiary->findById($id);

    $data['id'] = $id;

    $data['status'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->IncentiveBeneficiary->create();

    if($this->IncentiveBeneficiary->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Incentive Beneficiary has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Incentive Beneficiary', 'Disapproved',@$app['IncentiveBeneficiary']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Incentive Beneficiary coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}

