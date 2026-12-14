<?php

class NationalAwardBeneficiariesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'NationalAwardBeneficiary',

    'NationalAwardBeneficiarySub',

    'NationalAwardNomination',

    'NationalAwardNominationSubImage'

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

      $conditions['date'] = " AND DATE(NationalAwardBeneficiary.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(NationalAwardBeneficiary.date) >= '$start' AND DATE(NationalAwardBeneficiary.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('NationalAwardBeneficiary'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('NationalAwardBeneficiary');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['NationalAwardBeneficiary'];

        $off = $sub['PlantillaOffice'];

        $nat = $sub['NationalAward'];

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

      'paginator'=>$this->request->params['paging']['NationalAwardBeneficiary']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function view($id = null){

    $data = $this->NationalAwardBeneficiary->find('first',array(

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

        'NationalAwardBeneficiarySub' => array(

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

            'NationalAwardBeneficiarySub.visible' => true,

            'NationalAwardBeneficiarySub.checked' => true,

          )

        ),

      ),

      'conditions' => array(

        'NationalAwardBeneficiary.id' => $id,

        'NationalAwardBeneficiary.visible' => true,

      )

    ));

    $data['NationalAwardBeneficiary']['date'] = !is_null($data['NationalAwardBeneficiary']['date'])? date('m/d/Y', strtotime($data['NationalAwardBeneficiary']['date'])):null;

    $data['NationalAward']['date_from'] = !is_null($data['NationalAward']['date_from'])? date('m/d/Y', strtotime($data['NationalAward']['date_from'])):null;

    $data['NationalAward']['date_to'] = !is_null($data['NationalAward']['date_to'])? date('m/d/Y', strtotime($data['NationalAward']['date_to'])):null;

    if(!empty($data['NationalAwardBeneficiarySub'])){

      foreach ($data['NationalAwardBeneficiarySub'] as $key => $value) {
    
        $data['NationalAwardBeneficiarySub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
      
        $images = Set::extract('{}.NationalAwardNominationSubImage',$this->NationalAwardNominationSubImage->find('all',array(

          'conditions' => array(

            'NationalAwardNominationSubImage.visible' => true,

            'NationalAwardNominationSubImage.nominee_id' => $value['nomination_sub_id']

          ),

        )));

        $data['NationalAwardBeneficiarySub'][$key]['NationalAwardNominationSubImage'] = $images;

        $images = array();

        if(!empty($data['NationalAwardBeneficiarySub'][$key]['NationalAwardNominationSubImage'])){

          foreach($data['NationalAwardBeneficiarySub'][$key]['NationalAwardNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/nationalaward/' . $value['nomination_sub_id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['NationalAwardBeneficiarySub'][$key]['images'] = $images;

      } 

    }

    $data['NationalAwardBeneficiarySubEdit'] = Set::extract('{}.NationalAwardBeneficiarySub',$this->NationalAwardBeneficiarySub->find('all',array(
      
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

        'NationalAwardBeneficiarySub.visible' => true,

        'NationalAwardBeneficiarySub.beneficiary_id' => $id,

      ),

    )));

    if(!empty($data['NationalAwardBeneficiarySubEdit'])){

      foreach ($data['NationalAwardBeneficiarySubEdit'] as $key => $value) {
      
        $images = Set::extract('{}.NationalAwardNominationSubImage',$this->NationalAwardNominationSubImage->find('all',array(

          'conditions' => array(

            'NationalAwardNominationSubImage.visible' => true,

            'NationalAwardNominationSubImage.nominee_id' => $value['nomination_sub_id']

          ),

        )));

        $data['NationalAwardBeneficiarySubEdit'][$key]['NationalAwardNominationSubImage'] = $images;

        $images = array();

        if(!empty($data['NationalAwardBeneficiarySubEdit'][$key]['NationalAwardNominationSubImage'])){

          foreach($data['NationalAwardBeneficiarySubEdit'][$key]['NationalAwardNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/nationalaward/' . $value['nomination_sub_id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['NationalAwardBeneficiarySubEdit'][$key]['images'] = $images;

      } 

    }

    $data['NationalAwardBeneficiarySubEdit'] = !empty($data['NationalAwardBeneficiarySubEdit']) ? $data['NationalAwardBeneficiarySubEdit'] : array();
    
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

    $main = $this->request->data['NationalAwardBeneficiary'];

    $sub = $this->request->data['NationalAwardBeneficiarySub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['status'] = 0;
    
    if($this->NationalAwardBeneficiary->save($main)) {

      $id = $this->NationalAwardBeneficiary->getLastInsertId();
      
      $this->NationalAwardNomination->updateAll(

        array('NationalAwardNomination.beneficiary_id' => $id),

        array('NationalAwardNomination.id' => $main['nomination_id'])

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['beneficiary_id'] = $id;

        }
        
        $this->NationalAwardBeneficiarySub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'National Award Beneficiary has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Beneficiary', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'National Award Beneficiary cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['NationalAwardBeneficiary'];

    $sub = $this->request->data['NationalAwardBeneficiarySub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['status'] = 0;

    if($this->NationalAwardBeneficiary->save($main)) {
      
      $this->NationalAwardNomination->updateAll(

        array('NationalAwardNomination.beneficiary_id' => NULL),

        array('NationalAwardNomination.beneficiary_id' => $id)

      );

      $this->NationalAwardBeneficiarySub->updateAll(

        array('NationalAwardBeneficiarySub.visible' => 0),

        array('NationalAwardBeneficiarySub.beneficiary_id' => $id)

      );
      
      $this->NationalAwardNomination->updateAll(

        array('NationalAwardNomination.beneficiary_id' => $id),

        array('NationalAwardNomination.id' => $main['nomination_id'])

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['beneficiary_id'] = $id;

        }
        
        $this->NationalAwardBeneficiarySub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'National Award Beneficiary has been successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Beneficiary', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'National Award Beneficiary cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->NationalAwardBeneficiary->findById($id);

    if($this->NationalAwardBeneficiary->hide($id)){

      $this->NationalAwardNomination->updateAll(

        array('NationalAwardNomination.beneficiary_id' => NULL),

        array('NationalAwardNomination.beneficiary_id' => $id)

      );

      $this->NationalAwardBeneficiarySub->updateAll(

        array('NationalAwardBeneficiarySub.visible' => 0),

        array('NationalAwardBeneficiarySub.beneficiary_id' => $id)

      );

      $response = array(

        'ok'  => true,

        'msg' => 'National Award Beneficiary has been successfully deleted.',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Beneficiary', 'Delete',$main['NationalAwardBeneficiary']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'National Award Beneficiary cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->NationalAwardBeneficiary->findById($id);

    $data['id'] = $id;

    $data['status'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->NationalAwardBeneficiary->create();

    if($this->NationalAwardBeneficiary->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'National Award Beneficiary has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Beneficiary', 'Approve',@$app['NationalAwardBeneficiary']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'National Award Beneficiary coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->NationalAwardBeneficiary->findById($id);

    $data['id'] = $id;

    $data['status'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->NationalAwardBeneficiary->create();

    if($this->NationalAwardBeneficiary->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'National Award Beneficiary has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('National Award Beneficiary', 'Disapproved',@$app['NationalAwardBeneficiary']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'National Award Beneficiary coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}

