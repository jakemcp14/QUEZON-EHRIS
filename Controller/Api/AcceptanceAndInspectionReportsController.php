<?php
class AcceptanceAndInspectionReportsController extends AppController {

  public $components = array('Paginator');

  public $uses = array(

    'AcceptanceAndInspectionReport',

    'AcceptanceAndInspectionReportSub',

    'PropertyAcknowledgementReceiptSub',

    'PurchaseOrder',

    'PurchaseRequest',

    'PurchaseStock',

    'Purchase',

    'AccountingEntry',

    'AccountingEntrySub',

    'Stock',

    'StockSub',

    'UserLog',

    'User'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index () {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page']:1;

    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    $conditionsPrint = '';

    // search conditions

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(AcceptanceAndInspectionReport.created) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND (DATE(AcceptanceAndInspectionReport.created) >= '$start' AND DATE(AcceptanceAndInspectionReport.created) <= '$end')";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }
 
    // paginate data

    $this->paginate = array('AcceptanceAndInspectionReport'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('AcceptanceAndInspectionReport');

    $report = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {
        
        $air = $data['AcceptanceAndInspectionReport'];

        $subs = Set::extract('{}.AcceptanceAndInspectionReport',$this->AcceptanceAndInspectionReportSub->find('all',array(
          
          'conditions'=>array(

            'AcceptanceAndInspectionReportSub.visible' => true,

            'AcceptanceAndInspectionReportSub.air_id' => $air['id']

          ),

        )));

        $report[] = array(

          'id'         => $air['id'],

          'air_no'     => $air['air_no'],

          'type'       => $air['type'],

          'request_no' => $air['request_no'],

          'entity_name'=> $air['entity_name'],

          'request'     => $air['division_name'].' / '.$air['section_name'],

          'status'     => $air['approve'],

          'po_no'      => $air['po_no'],

          'subs'       => $subs,

          'date'       => date_format(date_create($air['created']),"m/d/Y h:i A"),

        );

      }

    }
    
    $response = array(

      'ok'        => true,

      'data'      => $report,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['AcceptanceAndInspectionReport']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
 
  }
  
  public function view($id = null) {

    // conditions

    $receive = $this->AcceptanceAndInspectionReport->find('first',array(

      'contain' => array(

        'AcceptanceAndInspectionReportSub' => array(

          'conditions' => array(

            'AcceptanceAndInspectionReportSub.visible' => true,

            'AcceptanceAndInspectionReportSub.selected' => true

          ),

        ),

      ),

      'conditions' => array(

        'AcceptanceAndInspectionReport.visible' => true,

        'AcceptanceAndInspectionReport.id' => $id

      )

    ));

    $receive['AcceptanceAndInspectionReportSubEdit'] = Set::extract('{}.AcceptanceAndInspectionReportSub',$this->AcceptanceAndInspectionReportSub->find('all',array(

      'conditions' => array(

        'AcceptanceAndInspectionReportSub.visible' => true,

        'AcceptanceAndInspectionReportSub.air_id' => $id

      ),

    )));

    if(!empty($receive['AcceptanceAndInspectionReportSubEdit'])){

      foreach ($receive['AcceptanceAndInspectionReportSubEdit'] as $key => $value) {

        $receive['AcceptanceAndInspectionReportSubEdit'][$key]['date_aquired'] = isset($value['date_aquired']) ? fdate($value['date_aquired'],'m/d/Y') : null;

      }

    }

    if(!empty($receive['AcceptanceAndInspectionReportSub'])){

      foreach ($receive['AcceptanceAndInspectionReportSub'] as $key => $value) {

        $receive['AcceptanceAndInspectionReportSub'][$key]['date_aquired'] = isset($value['date_aquired']) ? fdate($value['date_aquired'],'m/d/Y') : null;

      }
      
    }
    
    $receive['AcceptanceAndInspectionReport']['date'] = isset($receive['AcceptanceAndInspectionReport']['date']) ? fdate($receive['AcceptanceAndInspectionReport']['date'],'m/d/Y') : null;

    $receive['AcceptanceAndInspectionReport']['si_date'] = isset($receive['AcceptanceAndInspectionReport']['si_date']) ? fdate($receive['AcceptanceAndInspectionReport']['si_date'],'m/d/Y') : null;

    $receive['AcceptanceAndInspectionReport']['date_inspected'] = isset($receive['AcceptanceAndInspectionReport']['date_inspected']) ? fdate($receive['AcceptanceAndInspectionReport']['date_inspected'],'m/d/Y') : null;

    $receive['AcceptanceAndInspectionReport']['date_receive'] = isset($receive['AcceptanceAndInspectionReport']['date_receive']) ? fdate($receive['AcceptanceAndInspectionReport']['date_receive'],'m/d/Y') : null;

    $receive['AcceptanceAndInspectionReport']['po_date'] = isset($receive['AcceptanceAndInspectionReport']['po_date']) ? fdate($receive['AcceptanceAndInspectionReport']['po_date'],'m/d/Y') : null;

    $receive['AcceptanceAndInspectionReport']['approved_by_name'] = '';

    if(isset($receive['AcceptanceAndInspectionReport']['approved_by_id']) && ($receive['AcceptanceAndInspectionReport']['approve'] == 1 || $receive['AcceptanceAndInspectionReport']['approve'] == 4)){

      $user = $this->User->findById($receive['AcceptanceAndInspectionReport']['approved_by_id']);

      $receive['AcceptanceAndInspectionReport']['approved_by_name'] = @$user['User']['name'];

    }

    $receive['AcceptanceAndInspectionReport']['confirmed_by_name'] = '';

    if(isset($receive['AcceptanceAndInspectionReport']['confirmed_by_id']) && ($receive['AcceptanceAndInspectionReport']['approve'] == 1 || $receive['AcceptanceAndInspectionReport']['approve'] == 4)){

      $user = $this->User->findById($receive['AcceptanceAndInspectionReport']['confirmed_by_id']);

      $receive['AcceptanceAndInspectionReport']['confirmed_by_name'] = @$user['User']['name'];

    }

    $receive['AcceptanceAndInspectionReport']['disapproved_by_name'] = '';

    if(isset($receive['AcceptanceAndInspectionReport']['disapproved_by_id']) && $receive['AcceptanceAndInspectionReport']['approve'] == 2){

      $user = $this->User->findById($receive['AcceptanceAndInspectionReport']['disapproved_by_id']);

      $receive['AcceptanceAndInspectionReport']['disapproved_by_name'] = @$user['User']['name'];

    }

    $receive['AcceptanceAndInspectionReport']['cancelled_by_name'] = '';

    if(isset($receive['AcceptanceAndInspectionReport']['cancelled_by_id']) && $receive['AcceptanceAndInspectionReport']['approve'] == 3){

      $user = $this->User->findById($receive['AcceptanceAndInspectionReport']['cancelled_by_id']);

      $receive['AcceptanceAndInspectionReport']['cancelled_by_name'] = @$user['User']['name'];

    }


    $response = array(

      'ok'         => true,

      'data'       => $receive

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
   
  }
  
  public function add () {

    $main = $this->request->data['AcceptanceAndInspectionReport'];

    $subs = @$this->request->data['AcceptanceAndInspectionReportSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['si_date'] = isset($main['si_date']) ? date('Y-m-d', strtotime($main['si_date'])) : null;

    $main['date_inspected'] = isset($main['date_inspected']) ? date('Y-m-d', strtotime($main['date_inspected'])) : null;

    $main['date_receive'] = isset($main['date_receive']) ? date('Y-m-d', strtotime($main['date_receive'])) : null;

    $main['po_date'] = isset($main['po_date']) ? date('Y-m-d', strtotime($main['po_date'])) : null;
  
    if($this->AcceptanceAndInspectionReport->save($main)) {
      
      $id = $this->AcceptanceAndInspectionReport->getLastInsertId();
      
      if(!empty($subs)){

        foreach ($subs as $key => $value) {

          $subs[$key]['date_aquired'] = isset($value['date_aquired']) ? date('Y-m-d', strtotime($value['date_aquired'])):null;

          $subs[$key]['air_id'] = $id;

          if($value['selected']){

            $stock_id = $value['stock_id'];

            $query = $this->StockSub->query("

              UPDATE

                stock_subs as StockSub

              SET

                StockSub.accepted = 1,

                StockSub.air_id = $id

              WHERE

                StockSub.id = $stock_id

            ");

          }

        }

        $this->AcceptanceAndInspectionReportSub->saveMany($subs);

      }
      
      $response = array(

        'ok'  => true,

        'msg' => 'Acceptance and Inspection Report has been added.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Acceptance and Inspection Report', 'Add',' '.$main['air_no']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Acceptance and Inspection Report cannot be saved this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  
  }
    
  public function edit ($id = null) {

    $main = $this->request->data['AcceptanceAndInspectionReport'];

    $subs = @$this->request->data['AcceptanceAndInspectionReportSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['si_date'] = isset($main['si_date']) ? date('Y-m-d', strtotime($main['si_date'])) : null;

    $main['date_inspected'] = isset($main['date_inspected']) ? date('Y-m-d', strtotime($main['date_inspected'])) : null;

    $main['date_receive'] = isset($main['date_receive']) ? date('Y-m-d', strtotime($main['date_receive'])) : null;

    $main['po_date'] = isset($main['po_date']) ? date('Y-m-d', strtotime($main['po_date'])) : null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;
  
    if($this->AcceptanceAndInspectionReport->save($main)) {

      //removing to avoid duplication of data

      $this->StockSub->updateAll(

        array('StockSub.accepted' => 0,'StockSub.air_id' => NULL),

        array('StockSub.air_id' => $id)

      );

      $this->AcceptanceAndInspectionReportSub->updateAll(

        array('AcceptanceAndInspectionReportSub.visible' => 0),

        array('AcceptanceAndInspectionReportSub.air_id' => $id)

      );

      //end removing to avoid duplication of data

      if(!empty($subs)){

        foreach ($subs as $key => $value) {

          $subs[$key]['date_aquired'] = isset($value['date_aquired']) ? date('Y-m-d', strtotime($value['date_aquired'])):null;

          $subs[$key]['air_id'] = $id;

          if($value['selected']){

            $stock_id = $value['stock_id'];

            $query = $this->StockSub->query("

              UPDATE

                stock_subs as StockSub

              SET

                StockSub.accepted = 1,

                StockSub.air_id = $id

              WHERE

                StockSub.id = $stock_id

            ");

          }

        }

        $this->AcceptanceAndInspectionReportSub->saveMany($subs);

      }

      $response = array(
    
        'ok'  => true,
   
        'msg' => 'Acceptance and Inspection Report has been updated.'
     
      );
     
      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Acceptance and Inspection Report', 'Edit',' '.$main['air_no']);
     
    } else {
   
      $response = array(
   
        'ok'  => false,
   
        'msg' => 'Acceptance and Inspection Report cannot be saved this time.'
   
      );
   
    }

    $this->set(array(
   
      'response'   => $response,
   
      '_serialize' => 'response'
   
    ));
  
  }

  public function api_approve($id = null){

    $app = $this->AcceptanceAndInspectionReport->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->AcceptanceAndInspectionReport->create();

    if($this->AcceptanceAndInspectionReport->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Acceptance and Inspection Report has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Acceptance and Inspection Report', 'Approve',@$app['AcceptanceAndInspectionReport']['air_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Acceptance and Inspection Report coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->AcceptanceAndInspectionReport->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->AcceptanceAndInspectionReport->create();

    if($this->AcceptanceAndInspectionReport->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Acceptance and Inspection Report has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Acceptance and Inspection Report', 'Confirm',@$app['AcceptanceAndInspectionReport']['air_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Acceptance and Inspection Report coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->AcceptanceAndInspectionReport->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->AcceptanceAndInspectionReport->create();

    if($this->AcceptanceAndInspectionReport->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Acceptance and Inspection Report has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Acceptance and Inspection Report', 'Disapproved',@$app['AcceptanceAndInspectionReport']['air_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Acceptance and Inspection Report coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->AcceptanceAndInspectionReport->findById($id);

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->AcceptanceAndInspectionReport->create();

    if($this->AcceptanceAndInspectionReport->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Acceptance and Inspection Report has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Acceptance and Inspection Report', 'Cancel',@$app['AcceptanceAndInspectionReport']['air_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Acceptance and Inspection Report coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}
