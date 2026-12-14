<?php

class AgencyLevelAwardBeneficiariesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'AgencyLevelAwardBeneficiary',

    'AgencyLevelAwardBeneficiarySub',

    'AgencyLevelAwardNominationSubImage',

    'AgencyLevelAwardNomination',

    'AgencyLevelAwardSubImage',

    'AgencyLevelAwardNomination'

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

      $conditions['date'] = " AND DATE(AgencyLevelAwardBeneficiary.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(AgencyLevelAwardBeneficiary.date) >= '$start' AND DATE(AgencyLevelAwardBeneficiary.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('AgencyLevelAwardBeneficiary'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('AgencyLevelAwardBeneficiary');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['AgencyLevelAwardBeneficiary'];

        $off = $sub['PlantillaOffice'];

        $nat = $sub['AgencyLevelAward'];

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

      'paginator'=>$this->request->params['paging']['AgencyLevelAwardBeneficiary']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function view($id = null){

    $data = $this->AgencyLevelAwardBeneficiary->find('first',array(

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

        'AgencyLevelAwardBeneficiarySub' => array(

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

            'AgencyLevelAwardBeneficiarySub.visible' => true,

            'AgencyLevelAwardBeneficiarySub.checked' => true,

          )

        ),

      ),

      'conditions' => array(

        'AgencyLevelAwardBeneficiary.id' => $id,

        'AgencyLevelAwardBeneficiary.visible' => true,

      )

    ));

    $data['AgencyLevelAwardBeneficiary']['date'] = !is_null($data['AgencyLevelAwardBeneficiary']['date'])? date('m/d/Y', strtotime($data['AgencyLevelAwardBeneficiary']['date'])):null;

    $data['AgencyLevelAward']['date_from'] = !is_null($data['AgencyLevelAward']['date_from'])? date('m/d/Y', strtotime($data['AgencyLevelAward']['date_from'])):null;

    $data['AgencyLevelAward']['date_to'] = !is_null($data['AgencyLevelAward']['date_to'])? date('m/d/Y', strtotime($data['AgencyLevelAward']['date_to'])):null;

    if(!empty($data['AgencyLevelAwardBeneficiarySub'])){

      foreach ($data['AgencyLevelAwardBeneficiarySub'] as $key => $value) {
    
        $data['AgencyLevelAwardBeneficiarySub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
      
        $images = Set::extract('{}.AgencyLevelAwardNominationSubImage',$this->AgencyLevelAwardNominationSubImage->find('all',array(

          'conditions' => array(

            'AgencyLevelAwardNominationSubImage.visible' => true,

            'AgencyLevelAwardNominationSubImage.nominee_id' => $value['nomination_sub_id']

          ),

        )));

        $data['AgencyLevelAwardBeneficiarySub'][$key]['AgencyLevelAwardNominationSubImage'] = $images;

        $images = array();

        if(!empty($data['AgencyLevelAwardBeneficiarySub'][$key]['AgencyLevelAwardNominationSubImage'])){

          foreach($data['AgencyLevelAwardBeneficiarySub'][$key]['AgencyLevelAwardNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/agencylevelreward/' . $value['nomination_sub_id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['AgencyLevelAwardBeneficiarySub'][$key]['images'] = $images;

      } 

    }

    $data['AgencyLevelAwardBeneficiarySubEdit'] = Set::extract('{}.AgencyLevelAwardBeneficiarySub',$this->AgencyLevelAwardBeneficiarySub->find('all',array(
      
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

        'AgencyLevelAwardBeneficiarySub.visible' => true,

        'AgencyLevelAwardBeneficiarySub.beneficiary_id' => $id,

      ),

    )));

    if(!empty($data['AgencyLevelAwardBeneficiarySubEdit'])){

      foreach ($data['AgencyLevelAwardBeneficiarySubEdit'] as $key => $value) {
      
        $images = Set::extract('{}.AgencyLevelAwardNominationSubImage',$this->AgencyLevelAwardNominationSubImage->find('all',array(

          'conditions' => array(

            'AgencyLevelAwardNominationSubImage.visible' => true,

            'AgencyLevelAwardNominationSubImage.nominee_id' => $value['nomination_sub_id']

          ),

        )));

        $data['AgencyLevelAwardBeneficiarySubEdit'][$key]['AgencyLevelAwardNominationSubImage'] = $images;

        $images = array();

        if(!empty($data['AgencyLevelAwardBeneficiarySubEdit'][$key]['AgencyLevelAwardNominationSubImage'])){

          foreach($data['AgencyLevelAwardBeneficiarySubEdit'][$key]['AgencyLevelAwardNominationSubImage'] as $keys => $image){

            if (!is_null($image['images'])) {

              $images[] = array(

                'imageSrc' => $this->base . '/uploads/agencylevelreward/' . $value['nomination_sub_id'] . '/' . @$image['images'],

                'name' => @$image['images'],

                'id' => @$image['id'],

              );

            }

          }

        }
    
        $data['AgencyLevelAwardBeneficiarySubEdit'][$key]['images'] = $images;

      } 

    }

    $data['AgencyLevelAwardBeneficiarySubEdit'] = !empty($data['AgencyLevelAwardBeneficiarySubEdit']) ? $data['AgencyLevelAwardBeneficiarySubEdit'] : array();
    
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

    $main = $this->request->data['AgencyLevelAwardBeneficiary'];

    $sub = $this->request->data['AgencyLevelAwardBeneficiarySub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->AgencyLevelAwardBeneficiary->save($main)) {

      $id = $this->AgencyLevelAwardBeneficiary->getLastInsertId();
      
      $this->AgencyLevelAwardNomination->updateAll(

        array('AgencyLevelAwardNomination.beneficiary_id' => $id),

        array('AgencyLevelAwardNomination.id' => $main['nomination_id'])

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['beneficiary_id'] = $id;

        }
        
        $this->AgencyLevelAwardBeneficiarySub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Agency Level Award Beneficiary has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award Beneficiary', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Agency Level Award Beneficiary cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['AgencyLevelAwardBeneficiary'];

    $sub = $this->request->data['AgencyLevelAwardBeneficiarySub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->AgencyLevelAwardBeneficiary->save($main)) {
      
      $this->AgencyLevelAwardNomination->updateAll(

        array('AgencyLevelAwardNomination.beneficiary_id' => NULL),

        array('AgencyLevelAwardNomination.beneficiary_id' => $id)

      );

      $this->AgencyLevelAwardBeneficiarySub->updateAll(

        array('AgencyLevelAwardBeneficiarySub.visible' => 0),

        array('AgencyLevelAwardBeneficiarySub.beneficiary_id' => $id)

      );
      
      $this->AgencyLevelAwardNomination->updateAll(

        array('AgencyLevelAwardNomination.beneficiary_id' => $id),

        array('AgencyLevelAwardNomination.id' => $main['nomination_id'])

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['beneficiary_id'] = $id;

        }
        
        $this->AgencyLevelAwardBeneficiarySub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Agency Level Award Beneficiary has been successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award Beneficiary', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Agency Level Award Beneficiary cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->AgencyLevelAwardBeneficiary->findById($id);

    if($this->AgencyLevelAwardBeneficiary->hide($id)){

      $this->AgencyLevelAwardNomination->updateAll(

        array('AgencyLevelAwardNomination.beneficiary_id' => NULL),

        array('AgencyLevelAwardNomination.beneficiary_id' => $id)

      );

      $this->AgencyLevelAwardBeneficiarySub->updateAll(

        array('AgencyLevelAwardBeneficiarySub.visible' => 0),

        array('AgencyLevelAwardBeneficiarySub.beneficiary_id' => $id)

      );

      $response = array(

        'ok'  => true,

        'msg' => 'Agency Level Award Beneficiary has been successfully deleted.',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award Beneficiary', 'Delete',$main['AgencyLevelAwardBeneficiary']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Agency Level Award Beneficiary cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->AgencyLevelAwardBeneficiary->findById($id);

    $data['id'] = $id;

    $data['status'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->AgencyLevelAwardBeneficiary->create();

    if($this->AgencyLevelAwardBeneficiary->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Agency Level Award Beneficiary has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award Beneficiary', 'Approve',@$app['AgencyLevelAwardBeneficiary']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Agency Level Award Beneficiary coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->AgencyLevelAwardBeneficiary->findById($id);

    $data['id'] = $id;

    $data['status'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->AgencyLevelAwardBeneficiary->create();

    if($this->AgencyLevelAwardBeneficiary->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Agency Level Award Beneficiary has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Agency Level Award Beneficiary', 'Disapproved',@$app['AgencyLevelAwardBeneficiary']['reference']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Agency Level Award Beneficiary coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}

