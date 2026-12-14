<?php

class DpcrsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Dpcr',

    'DpcrStrategy',

    'DpcrStrategySub'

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

      $conditions['date'] = " AND DATE(Dpcr.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Dpcr.date) >= '$start' AND DATE(Dpcr.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Dpcr' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Dpcr');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Dpcr'];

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

      'paginator'=>$this->request->params['paging']['Dpcr']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Dpcr'];

    $strategy = $this->request->data['DpcrStrategy'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->Dpcr->save($main)) {

      $id = $this->Dpcr->getLastInsertId();

      if(!empty($strategy)){
        
        foreach ($strategy as $key => $value) {

          $strategy[$key]['id'] = NULL;

          $strategy[$key]['dpcr_id'] = $id;

          $strategy[$key]['strategy'] = $value['strategy'];

          $this->DpcrStrategy->create();

          $this->DpcrStrategy->save($strategy[$key]);

          $dpcr_strategy_id = $this->DpcrStrategy->getLastInsertId();
        
          if(!empty($value['DpcrStrategySub'])){

            foreach ($value['DpcrStrategySub'] as $keys => $values) {

              $value['DpcrStrategySub'][$keys]['dpcr_id'] = $id;

              $value['DpcrStrategySub'][$keys]['dpcr_record_id'] = $dpcr_strategy_id;

            }

            $this->DpcrStrategySub->create();

            $this->DpcrStrategySub->saveMany($value['DpcrStrategySub']);

          }

        }

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Division Performance Commitment and Review has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Division Performance Commitment and Review', 'Add',$main['code']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Division Performance Commitment and Review cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Dpcr->find('first',array(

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
        
        'DpcrStrategy' => array(

          'DpcrStrategySub' => array(

            'conditions' => array(

              'DpcrStrategySub.visible' => true

            ),

          ),

          'conditions' => array(

            'DpcrStrategy.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Dpcr.id' => $id,

        'Dpcr.visible' => true,

      )

    ));

    $data['Dpcr']['date'] = !is_null($data['Dpcr']['date'])? date('m/d/Y', strtotime($data['Dpcr']['date'])):null;

    $data['Dpcr']['date_from'] = !is_null($data['Dpcr']['date_from'])? date('m/d/Y', strtotime($data['Dpcr']['date_from'])):null;

    $data['Dpcr']['date_to'] = !is_null($data['Dpcr']['date_to'])? date('m/d/Y', strtotime($data['Dpcr']['date_to'])):null;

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

    $main = $this->request->data['Dpcr'];

    $strategy = $this->request->data['DpcrStrategy'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->Dpcr->save($main)) {
    
      $this->DpcrStrategy->updateAll(

        array('DpcrStrategy.visible' => 0),

        array('DpcrStrategy.dpcr_id' => $id)

      );

      $this->DpcrStrategySub->updateAll(

        array('DpcrStrategySub.visible' => 0),

        array('DpcrStrategySub.dpcr_id' => $id)

      );
      
      if(!empty($strategy)){
        
        foreach ($strategy as $key => $value) {

          $strategy[$key]['id'] = NULL;

          $strategy[$key]['dpcr_id'] = $id;

          $strategy[$key]['strategy'] = $value['strategy'];

          $this->DpcrStrategy->create();

          $this->DpcrStrategy->save($strategy[$key]);

          $dpcr_strategy_id = $this->DpcrStrategy->getLastInsertId();
        
          if(!empty($value['DpcrStrategySub'])){

            foreach ($value['DpcrStrategySub'] as $keys => $values) {

              $value['DpcrStrategySub'][$keys]['dpcr_id'] = $id;

              $value['DpcrStrategySub'][$keys]['dpcr_record_id'] = $dpcr_strategy_id;

            }

            $this->DpcrStrategySub->create();

            $this->DpcrStrategySub->saveMany($value['DpcrStrategySub']);

          }

        }

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Division Performance Commitment and Review has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Division Performance Commitment and Review', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Division Performance Commitment and Review cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Dpcr->findById($id);

    if($this->Dpcr->hide($id)){

      $this->DpcrStrategy->updateAll(

        array('DpcrStrategy.visible' => 0),

        array('DpcrStrategy.dpcr_id' => $id)

      );

      $this->DpcrStrategySub->updateAll(

        array('DpcrStrategySub.visible' => 0),

        array('DpcrStrategySub.dpcr_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Division Performance Commitment and Review has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Division Performance Commitment and Review', 'Delete',$main['Dpcr']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Division Performance Commitment and Review cannot be remove this time',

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