<?php

class OpcrsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Opcr',

    'OpcrDevelopment',

    'OpcrRecord',

    'OpcrRecordSub',

    'OpcrSupport',

    'OpcrSupportSub',

    'OpcrStrategy',

    'OpcrStrategySub',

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

      $conditions['date'] = " AND DATE(Opcr.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Opcr.date) >= '$start' AND DATE(Opcr.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Opcr' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Opcr');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Opcr'];

        $assesments[] = array(

          'id'            => $tmp['id'],
    
          'code'          => $tmp['code'],

          'ratings'       => $data[0]['ratings'],
  
          'office_name'   => $tmp['office_name'],
  
          'employee_name' => properCase($tmp['employee_name']),
  
          'position'      => $data['PlantillaPosition']['name'],

          'period'        => fdate($tmp['date_from'],'F').' - '.fdate($tmp['date_to'],'F Y'),

          'remarks'       => $tmp['remarks']

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Opcr']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Opcr'];

    $record = $this->request->data['OpcrRecord'];

    $strategy = $this->request->data['OpcrStrategy'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->Opcr->save($main)) {

      $id = $this->Opcr->getLastInsertId();

      if(!empty($record)){
        
        foreach ($record as $key => $value) {

          $record[$key]['id'] = NULL;

          $record[$key]['opcr_id'] = $id;

          $record[$key]['mfo'] = $value['mfo'];

          $this->OpcrRecord->create();

          $this->OpcrRecord->save($record[$key]);

          $opcr_record_id = $this->OpcrRecord->getLastInsertId();
        
          if(!empty($value['OpcrRecordSub'])){

            foreach ($value['OpcrRecordSub'] as $keys => $values) {

              $value['OpcrRecordSub'][$keys]['opcr_id'] = $id;

              $value['OpcrRecordSub'][$keys]['opcr_record_id'] = $opcr_record_id;

            }

            $this->OpcrRecordSub->create();

            $this->OpcrRecordSub->saveMany($value['OpcrRecordSub']);

          }

        }

      }

      if(!empty($support)){
        
        foreach ($support as $key => $value) {

          $support[$key]['id'] = NULL;

          $support[$key]['opcr_id'] = $id;

          $support[$key]['mfo'] = $value['mfo'];

          $this->OpcrSupport->create();

          $this->OpcrSupport->save($support[$key]);

          $opcr_support_id = $this->OpcrSupport->getLastInsertId();
          
          if(!empty($value['OpcrSupportSub'])){

            foreach ($value['OpcrSupportSub'] as $keys => $values) {

              $value['OpcrSupportSub'][$keys]['opcr_id'] = $id;

              $value['OpcrSupportSub'][$keys]['opcr_support_id'] = $opcr_support_id;

            }

            $this->OpcrSupportSub->create();

            $this->OpcrSupportSub->saveMany($value['OpcrSupportSub']);

          }

        }

      }

      if(!empty($strategy)){
        
        foreach ($strategy as $key => $value) {

          $strategy[$key]['id'] = NULL;

          $strategy[$key]['opcr_id'] = $id;

          $strategy[$key]['strategy'] = $value['strategy'];

          $this->OpcrStrategy->create();

          $this->OpcrStrategy->save($strategy[$key]);

          $strategy_id = $this->OpcrStrategy->getLastInsertId();
          
          if(!empty($value['OpcrStrategySub'])){

            foreach ($value['OpcrStrategySub'] as $keys => $values) {

              $value['OpcrStrategySub'][$keys]['opcr_id'] = $id;

              $value['OpcrStrategySub'][$keys]['strategy_id'] = $strategy_id;

            }

            $this->OpcrStrategySub->create();

            $this->OpcrStrategySub->saveMany($value['OpcrStrategySub']);

          }

        }

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Commitment and Review has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Commitment and Review', 'Add',$main['code']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Office Performance Commitment and Review cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Opcr->find('first',array(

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
        
        'OpcrRecord' => array(

          'OpcrRecordSub' => array(

            'conditions' => array(

              'OpcrRecordSub.visible' => true

            ),

          ),

          'conditions' => array(

            'OpcrRecord.visible' => true

          ),

        ),

        'OpcrSupport' => array(

          'OpcrSupportSub' => array(

            'conditions' => array(

              'OpcrSupportSub.visible' => true

            ),

          ),

          'conditions' => array(

            'OpcrSupport.visible' => true

          ),

        ),

        'OpcrStrategy' => array(

          'OpcrStrategySub' => array(

            'conditions' => array(

              'OpcrStrategySub.visible' => true

            ),

          ),

          'conditions' => array(

            'OpcrStrategy.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Opcr.id' => $id,

        'Opcr.visible' => true,

      )

    ));

    $data['Opcr']['date'] = !is_null($data['Opcr']['date'])? date('m/d/Y', strtotime($data['Opcr']['date'])):null;

    $data['Opcr']['date_from'] = !is_null($data['Opcr']['date_from'])? date('m/d/Y', strtotime($data['Opcr']['date_from'])):null;

    $data['Opcr']['date_to'] = !is_null($data['Opcr']['date_to'])? date('m/d/Y', strtotime($data['Opcr']['date_to'])):null;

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

    $main = $this->request->data['Opcr'];

    $record = $this->request->data['OpcrRecord'];

    $support = $this->request->data['OpcrSupport'];

    $strategy = $this->request->data['OpcrStrategy'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->Opcr->save($main)) {
    
      $this->OpcrRecord->updateAll(

        array('OpcrRecord.visible' => 0),

        array('OpcrRecord.opcr_id' => $id)

      );

      $this->OpcrRecordSub->updateAll(

        array('OpcrRecordSub.visible' => 0),

        array('OpcrRecordSub.opcr_id' => $id)

      );

      $this->OpcrSupport->updateAll(

        array('OpcrSupport.visible' => 0),

        array('OpcrSupport.opcr_id' => $id)

      );

      $this->OpcrSupportSub->updateAll(

        array('OpcrSupportSub.visible' => 0),

        array('OpcrSupportSub.opcr_id' => $id)

      );

      $this->OpcrStrategy->updateAll(

        array('OpcrStrategy.visible' => 0),

        array('OpcrStrategy.opcr_id' => $id)

      );

      $this->OpcrStrategySub->updateAll(

        array('OpcrStrategySub.visible' => 0),

        array('OpcrStrategySub.opcr_id' => $id)

      );
      
      if(!empty($record)){
        
        foreach ($record as $key => $value) {

          $record[$key]['id'] = NULL;

          $record[$key]['opcr_id'] = $id;

          $record[$key]['mfo'] = $value['mfo'];

          $this->OpcrRecord->create();

          $this->OpcrRecord->save($record[$key]);

          $opcr_record_id = $this->OpcrRecord->getLastInsertId();
        
          if(!empty($value['OpcrRecordSub'])){

            foreach ($value['OpcrRecordSub'] as $keys => $values) {

              $value['OpcrRecordSub'][$keys]['opcr_id'] = $id;

              $value['OpcrRecordSub'][$keys]['opcr_record_id'] = $opcr_record_id;

            }

            $this->OpcrRecordSub->create();

            $this->OpcrRecordSub->saveMany($value['OpcrRecordSub']);

          }

        }

      }

      if(!empty($support)){
        
        foreach ($support as $key => $value) {

          $support[$key]['id'] = NULL;

          $support[$key]['opcr_id'] = $id;

          $support[$key]['mfo'] = $value['mfo'];

          $this->OpcrSupport->create();

          $this->OpcrSupport->save($support[$key]);

          $opcr_support_id = $this->OpcrSupport->getLastInsertId();
          
          if(!empty($value['OpcrSupportSub'])){

            foreach ($value['OpcrSupportSub'] as $keys => $values) {

              $value['OpcrSupportSub'][$keys]['opcr_id'] = $id;

              $value['OpcrSupportSub'][$keys]['opcr_support_id'] = $opcr_support_id;

            }

            $this->OpcrSupportSub->create();

            $this->OpcrSupportSub->saveMany($value['OpcrSupportSub']);

          }

        }

      }

      if(!empty($strategy)){
        
        foreach ($strategy as $key => $value) {

          $strategy[$key]['id'] = NULL;

          $strategy[$key]['opcr_id'] = $id;

          $strategy[$key]['strategy'] = $value['strategy'];

          $this->OpcrStrategy->create();

          $this->OpcrStrategy->save($strategy[$key]);

          $strategy_id = $this->OpcrStrategy->getLastInsertId();
          
          if(!empty($value['OpcrStrategySub'])){

            foreach ($value['OpcrStrategySub'] as $keys => $values) {

              $value['OpcrStrategySub'][$keys]['opcr_id'] = $id;

              $value['OpcrStrategySub'][$keys]['strategy_id'] = $strategy_id;

            }

            $this->OpcrStrategySub->create();

            $this->OpcrStrategySub->saveMany($value['OpcrStrategySub']);

          }

        }

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Commitment and Review has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Commitment and Review', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Office Performance Commitment and Review cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Opcr->findById($id);

    if($this->Opcr->hide($id)){

      $this->OpcrRecord->updateAll(

        array('OpcrRecord.visible' => 0),

        array('OpcrRecord.opcr_id' => $id)

      );

      $this->OpcrRecordSub->updateAll(

        array('OpcrRecordSub.visible' => 0),

        array('OpcrRecordSub.opcr_id' => $id)

      );

      $this->OpcrSupport->updateAll(

        array('OpcrSupport.visible' => 0),

        array('OpcrSupport.opcr_id' => $id)

      );

      $this->OpcrSupportSub->updateAll(

        array('OpcrSupportSub.visible' => 0),

        array('OpcrSupportSub.opcr_id' => $id)

      );

      $this->OpcrStrategy->updateAll(

        array('OpcrStrategy.visible' => 0),

        array('OpcrStrategy.opcr_id' => $id)

      );

      $this->OpcrStrategySub->updateAll(

        array('OpcrStrategySub.visible' => 0),

        array('OpcrStrategySub.opcr_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Commitment and Review has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Commitment and Review', 'Delete',$main['Opcr']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Office Performance Commitment and Review cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>