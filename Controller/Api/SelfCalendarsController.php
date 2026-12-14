<?php

class SelfCalendarsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'TrainingRecomendation',

    'TrainingNomination',

    'TrainingNominationSub',

    'TrainingNominationSubImage',

    'TrainingNominationRequirement',

    'EmployeeLearning',

    'Incentive',

    'IncentiveNominationSubImage',

    'NationalAward',

    'NationalAwardNominationSubImage',

    'AgencyLevelAwardNominationSubImage',

    'AgencyLevelAward',

    'AgencyLevelAwardSubImage',

  );

  public function view($id = null){

    $employee_id = $this->Session->read('Auth.User.employeeId');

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

            'TrainingNominationSub.joined' => true,

            'TrainingNominationSub.employee_id' => $employee_id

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
        
        if($this->Session->read('Auth.User.employeeId') == $value['employee_id']){

          $data['TrainingRecomendation']['joined'] = true;

        }
        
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

  public function api_agency_awards($id = null){

    $employee_id = $this->Session->read('Auth.User.employeeId');

    $data = $this->AgencyLevelAward->find('first',array(

      'contain' => array(

        'AgencyLevelAwardRequirement' => array(

          'conditions' => array(

            'AgencyLevelAwardRequirement.visible' => true

          )

        ),

        'AgencyLevelAwardReward' => array(

          'conditions' => array(

            'AgencyLevelAwardReward.visible' => true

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

            'AgencyLevelAwardNominationSub.visible' => true,

            'AgencyLevelAwardNominationSub.joined' => true,

            'AgencyLevelAwardNominationSub.employee_id' => $employee_id

          )

        ),

      ),

      'conditions' => array(

        'AgencyLevelAward.id' => $id,

        'AgencyLevelAward.visible' => true,

      )

    ));

    $data['AgencyLevelAward']['date'] = !is_null($data['AgencyLevelAward']['date'])? date('m/d/Y', strtotime($data['AgencyLevelAward']['date'])):null;

    $data['AgencyLevelAward']['date_from'] = !is_null($data['AgencyLevelAward']['date_from'])? date('m/d/Y', strtotime($data['AgencyLevelAward']['date_from'])):null;

    $data['AgencyLevelAward']['date_to'] = !is_null($data['AgencyLevelAward']['date_to'])? date('m/d/Y', strtotime($data['AgencyLevelAward']['date_to'])):null;

    if(!empty($data['AgencyLevelAwardNominationSub'])){

      foreach ($data['AgencyLevelAwardNominationSub'] as $key => $value) {
    
        $data['AgencyLevelAwardNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
        
        if($this->Session->read('Auth.User.employeeId') == $value['employee_id']){

          $data['AgencyLevelAward']['joined'] = true;

        }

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

      'ok'    => true,
 
      'msg'   => 'View!.',

      'data'  => $data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_incentives($id = null){

    $employee_id = $this->Session->read('Auth.User.employeeId');

    $data = $this->Incentive->find('first',array(

      'contain' => array(

        'IncentiveRequirement' => array(

          'conditions' => array(

            'IncentiveRequirement.visible' => true

          )

        ),

        'IncentiveReward' => array(

          'conditions' => array(

            'IncentiveReward.visible' => true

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

            'IncentiveNominationSub.visible' => true,

            'IncentiveNominationSub.joined' => true,

            'IncentiveNominationSub.employee_id' => $employee_id

          )

        ),

      ),

      'conditions' => array(

        'Incentive.id' => $id,

        'Incentive.visible' => true,

      )

    ));

    $data['Incentive']['date'] = !is_null($data['Incentive']['date'])? date('m/d/Y', strtotime($data['Incentive']['date'])):null;

    $data['Incentive']['date_from'] = !is_null($data['Incentive']['date_from'])? date('m/d/Y', strtotime($data['Incentive']['date_from'])):null;

    $data['Incentive']['date_to'] = !is_null($data['Incentive']['date_to'])? date('m/d/Y', strtotime($data['Incentive']['date_to'])):null;

    if(!empty($data['IncentiveNominationSub'])){

      foreach ($data['IncentiveNominationSub'] as $key => $value) {
    
        $data['IncentiveNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
        
        if($this->Session->read('Auth.User.employeeId') == $value['employee_id']){

          $data['Incentive']['joined'] = true;

        }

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

      'ok'    => true,
 
      'msg'   => 'View!.',

      'data'  => $data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_national_awards($id = null){

    $employee_id = $this->Session->read('Auth.User.employeeId');

    $data = $this->NationalAward->find('first',array(

      'contain' => array(

        'NationalAwardRequirement' => array(

          'conditions' => array(

            'NationalAwardRequirement.visible' => true

          )

        ),

        'NationalAwardReward' => array(

          'conditions' => array(

            'NationalAwardReward.visible' => true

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

            'NationalAwardNominationSub.visible' => true,

            'NationalAwardNominationSub.joined' => true,

            'NationalAwardNominationSub.employee_id' => $employee_id

          )

        ),

      ),

      'conditions' => array(

        'NationalAward.id' => $id,

        'NationalAward.visible' => true,

      )

    ));

    $data['NationalAward']['date'] = !is_null($data['NationalAward']['date'])? date('m/d/Y', strtotime($data['NationalAward']['date'])):null;

    $data['NationalAward']['date_from'] = !is_null($data['NationalAward']['date_from'])? date('m/d/Y', strtotime($data['NationalAward']['date_from'])):null;

    $data['NationalAward']['date_to'] = !is_null($data['NationalAward']['date_to'])? date('m/d/Y', strtotime($data['NationalAward']['date_to'])):null;

    if(!empty($data['NationalAwardNominationSub'])){

      foreach ($data['NationalAwardNominationSub'] as $key => $value) {
    
        $data['NationalAwardNominationSub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
        
        if($this->Session->read('Auth.User.employeeId') == $value['employee_id']){

          $data['NationalAward']['joined'] = true;

        }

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

      'ok'    => true,
 
      'msg'   => 'View!.',

      'data'  => $data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->TrainingNominationSubImage->findById($id);

    if ($this->TrainingNominationSubImage->hide($id)) {

      $path = "uploads/nominees/" . @$data['TrainingNominationSubImage']['nominee_id'];

      $orgfile = $path . '/' . @$data['TrainingNominationSubImage']['images'];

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

  public function api_deleteIncentiveImage($id = null) {

    $data = $this->IncentiveNominationSubImage->findById($id);

    if ($this->IncentiveNominationSubImage->hide($id)) {

      $path = "uploads/incentive/" . @$data['IncentiveNominationSubImage']['nominee_id'];

      $orgfile = $path . '/' . @$data['IncentiveNominationSubImage']['images'];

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

  public function api_deleteNationalImage($id = null) {

    $data = $this->NationalAwardNominationSubImage->findById($id);

    if ($this->NationalAwardNominationSubImage->hide($id)) {

      $path = "uploads/nationalaward/" . @$data['NationalAwardNominationSubImage']['nominee_id'];

      $orgfile = $path . '/' . @$data['NationalAwardNominationSubImage']['images'];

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

  public function api_deleteAgencyImage($id = null) {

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

}

