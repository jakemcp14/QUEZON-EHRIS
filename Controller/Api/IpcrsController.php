<?php

class IpcrsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Ipcr',

    'IpcrRecord',

    'IpcrRecordSub',

    'IpcrSupport',

    'IpcrSupportSub'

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

      $conditions['date'] = " AND DATE(Ipcr.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND Ipcr.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Ipcr.date) >= '$start' AND DATE(Ipcr.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Ipcr' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Ipcr');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Ipcr'];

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

      'paginator'=>$this->request->params['paging']['Ipcr']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Ipcr'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $record = $this->request->data['IpcrRecord'];

    $support = $this->request->data['IpcrSupport'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->Ipcr->save($main)) {

      $id = $this->Ipcr->getLastInsertId();
      
      if(!empty($record)){
        
        foreach ($record as $key => $value) {

          $record[$key]['id'] = NULL;

          $record[$key]['ipcr_id'] = $id;

          $record[$key]['strategy'] = $value['strategy'];

          $this->IpcrRecord->create();

          $this->IpcrRecord->save($record[$key]);

          $ipcr_record_id = $this->IpcrRecord->getLastInsertId();
        
          if(!empty($value['IpcrRecordSub'])){

            foreach ($value['IpcrRecordSub'] as $keys => $values) {

              $value['IpcrRecordSub'][$keys]['ipcr_id'] = $id;

              $value['IpcrRecordSub'][$keys]['ipcr_record_id'] = $ipcr_record_id;

            }

            $this->IpcrRecordSub->create();

            $this->IpcrRecordSub->saveMany($value['IpcrRecordSub']);

          }

        }

      }

      if(!empty($support)){
        
        foreach ($support as $key => $value) {

          $support[$key]['id'] = NULL;

          $support[$key]['ipcr_id'] = $id;

          $support[$key]['strategy'] = $value['strategy'];

          $this->IpcrSupport->create();

          $this->IpcrSupport->save($support[$key]);

          $ipcr_support_id = $this->IpcrSupport->getLastInsertId();
          
          if(!empty($value['IpcrSupportSub'])){

            foreach ($value['IpcrSupportSub'] as $keys => $values) {

              $value['IpcrSupportSub'][$keys]['ipcr_id'] = $id;

              $value['IpcrSupportSub'][$keys]['ipcr_support_id'] = $ipcr_support_id;

            }

            $this->IpcrSupportSub->create();

            $this->IpcrSupportSub->saveMany($value['IpcrSupportSub']);

          }

        }

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'IPCR has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('IPCR', 'Add',$main['code']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'IPCR cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Ipcr->find('first',array(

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
        
        'IpcrRecord' => array(

          'IpcrRecordSub' => array(

            'conditions' => array(

              'IpcrRecordSub.visible' => true

            ),

          ),

          'conditions' => array(

            'IpcrRecord.visible' => true

          ),

        ),

        'IpcrSupport' => array(

          'IpcrSupportSub' => array(

            'conditions' => array(

              'IpcrSupportSub.visible' => true

            ),

          ),

          'conditions' => array(

            'IpcrSupport.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Ipcr.id' => $id,

        'Ipcr.visible' => true,

      )

    ));

    $data['Ipcr']['date'] = !is_null($data['Ipcr']['date'])? date('m/d/Y', strtotime($data['Ipcr']['date'])):null;

    $data['Ipcr']['date_from'] = !is_null($data['Ipcr']['date_from'])? date('m/d/Y', strtotime($data['Ipcr']['date_from'])):null;

    $data['Ipcr']['date_to'] = !is_null($data['Ipcr']['date_to'])? date('m/d/Y', strtotime($data['Ipcr']['date_to'])):null;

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

    $main = $this->request->data['Ipcr'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $record = $this->request->data['IpcrRecord'];

    $support = $this->request->data['IpcrSupport'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->Ipcr->save($main)) {

      $this->IpcrRecord->updateAll(

        array('IpcrRecord.visible' => 0),

        array('IpcrRecord.ipcr_id' => $id)

      );

      $this->IpcrRecordSub->updateAll(

        array('IpcrRecordSub.visible' => 0),

        array('IpcrRecordSub.ipcr_id' => $id)

      );

      $this->IpcrSupport->updateAll(

        array('IpcrSupport.visible' => 0),

        array('IpcrSupport.ipcr_id' => $id)

      );

      $this->IpcrSupportSub->updateAll(

        array('IpcrSupportSub.visible' => 0),

        array('IpcrSupportSub.ipcr_id' => $id)

      );

      if(!empty($record)){
        
        foreach ($record as $key => $value) {

          $record[$key]['id'] = NULL;

          $record[$key]['ipcr_id'] = $id;

          $record[$key]['strategy'] = $value['strategy'];

          $this->IpcrRecord->create();

          $this->IpcrRecord->save($record[$key]);

          $ipcr_record_id = $this->IpcrRecord->getLastInsertId();
        
          if(!empty($value['IpcrRecordSub'])){

            foreach ($value['IpcrRecordSub'] as $keys => $values) {

              $value['IpcrRecordSub'][$keys]['ipcr_id'] = $id;

              $value['IpcrRecordSub'][$keys]['ipcr_record_id'] = $ipcr_record_id;

            }

            $this->IpcrRecordSub->create();

            $this->IpcrRecordSub->saveMany($value['IpcrRecordSub']);

          }

        }

      }
      
      if(!empty($support)){
        
        foreach ($support as $key => $value) {

          $support[$key]['id'] = NULL;

          $support[$key]['ipcr_id'] = $id;

          $support[$key]['strategy'] = $value['strategy'];

          $this->IpcrSupport->create();

          $this->IpcrSupport->save($support[$key]);

          $ipcr_support_id = $this->IpcrSupport->getLastInsertId();
          
          if(!empty($value['IpcrSupportSub'])){

            foreach ($value['IpcrSupportSub'] as $keys => $values) {

              $value['IpcrSupportSub'][$keys]['ipcr_id'] = $id;

              $value['IpcrSupportSub'][$keys]['ipcr_support_id'] = $ipcr_support_id;

            }

            $this->IpcrSupportSub->create();

            $this->IpcrSupportSub->saveMany($value['IpcrSupportSub']);

          }

        }

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'IPCR has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('IPCR', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'IPCR cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Ipcr->findById($id);

    if($this->Ipcr->hide($id)){

      $this->IpcrRecord->updateAll(

        array('IpcrRecord.visible' => 0),

        array('IpcrRecord.ipcr_id' => $id)

      );

      $this->IpcrRecordSub->updateAll(

        array('IpcrRecordSub.visible' => 0),

        array('IpcrRecordSub.ipcr_id' => $id)

      );

      $this->IpcrSupport->updateAll(

        array('IpcrSupport.visible' => 0),

        array('IpcrSupport.ipcr_id' => $id)

      );

      $this->IpcrSupportSub->updateAll(

        array('IpcrSupportSub.visible' => 0),

        array('IpcrSupportSub.ipcr_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'IPCR has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('IPCR', 'Delete',$main['Ipcr']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'IPCR cannot be remove this time',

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