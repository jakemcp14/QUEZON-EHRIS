<?php
  class PurchaseOrdersController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter () {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
    
  }

  public $uses = array(

    'PurchaseOrder',

    'PurchaseOrderSub',

    'PurchaseRequest',

    'Canvass',

    'Stock',

    'UserLog',

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page']:1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    // search conditions

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(PurchaseOrder.date) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND (DATE(PurchaseOrder.date) >= '$start' AND DATE(PurchaseOrder.date) <= '$end')";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }
    
    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND PurchaseOrder.approve = $status";

      $conditionsPrint .= '&status='.$this->request->query['status'];

    }

    // paginate data
 
    $this->paginate = array('PurchaseOrder'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('PurchaseOrder');

    $po = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $order = $data['PurchaseOrder'];

        $subs = Set::extract('{}.PurchaseOrderSub',$this->PurchaseOrderSub->find('all',array(

          'conditions' => array(

            'PurchaseOrderSub.purchase_order_id' => $data['PurchaseOrder']['id'],

            'PurchaseOrderSub.visible' => true

          ),

        )));

        $po[] = array(

          'id'                => $order['id'],

          'po_no'             => $order['po_no'],

          'date'              => fdate($order['date'],'m/d/Y'),

          'canvass_id'        => $order['canvass_id'],

          'canvass_no'        => $order['canvass_no'],

          'division'          => $order['division_name'],

          'section'           => $order['section_name'],

          'delivery_date'     => fdate($order['delivery_date'],'m/d/Y'),

          'remarks'           => $order['remarks'],

          'purpose'           => $order['purpose'],

          'status'            => $order['approve'],

          'subs'              => $subs,

          'supplier_name'     => $order['supplier_name'],

          'total'             => $order['total_price'],

          'created'           => date_format(date_create($order['created']),"m/d/Y h:i:s")

        );

      }

    }

    $response = array(

      'ok'        => true,

      'data'      => $po,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PurchaseOrder']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
 
  }
  
  public function add() {

    $main = $this->request->data['PurchaseOrder'];

    $sub = $this->request->data['PurchaseOrderSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

    $main['delivery_date'] = isset($main['delivery_date']) ? date('Y-m-d', strtotime($main['delivery_date'])) : null;
  
    if ($this->PurchaseOrder->save($main)) {
      
      $poId = $this->PurchaseOrder->getLastInsertId();

      $canvass_id = @$main['canvass_id'];

      $query = $this->Canvass->query("
        
        UPDATE 

          canvasses as Canvass 

        SET 

          Canvass.po_id = $poId 

        WHERE 

          Canvass.id = $canvass_id

      ");

      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['purchase_order_id'] = $poId;

        }

        $this->PurchaseOrderSub->saveMany($sub);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Purchase Order has been saved.',

        'data' => $this->request->data,

      );

      $this->UserLog->addLogs('Purchase Order', 'Add',' '.$main['po_no']);

    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));
  
  }
    
  public function view($id = null) {

    // conditions

    $conditions = array();
    
    //load

    $data = $this->PurchaseOrder->find('first',array(

      'contain' => array(

        'PurchaseOrderSub' => array(

          'conditions' => array(

            'PurchaseOrderSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PurchaseOrder.id' => $id,

        'PurchaseOrder.visible' => true,

      )

    ));

    $data['PurchaseOrder']['date'] = isset($data['PurchaseOrder']['date']) ? fdate($data['PurchaseOrder']['date'],'m/d/Y') : null;

    $data['PurchaseOrder']['requested_date'] = isset($data['PurchaseOrder']['requested_date']) ? fdate($data['PurchaseOrder']['requested_date'],'m/d/Y') : null;

    $data['PurchaseOrder']['delivery_date'] = isset($data['PurchaseOrder']['delivery_date']) ? fdate($data['PurchaseOrder']['delivery_date'],'m/d/Y') : null;


     // FOR STOCK PURPOSES DO NOT REMOVE

    if(!empty($data['PurchaseOrderSub'])){

      foreach ($data['PurchaseOrderSub'] as $key => $value) {

        $data['PurchaseOrderSub'][$key]['date_aquired'] = $data['PurchaseOrder']['date'];

        $tmpStock = array();

        $countStocks = $this->Stock->find('count',array(

          'conditions' => array(

            'Stock.visible' => true,

            'Stock.item_id' => $value['item_id']

          ),

        ));

        $item_id = $value['item_id'];

        $countStocksQuery = $this->Stock->query("

          SELECT

            IFNULL(SUM(Stock.qty),0) as total

          FROM

            stocks AS Stock

          WHERE

            Stock.visible = true AND

            Stock.item_id = $item_id

        ");
        
        $value['id'] = NULL;

        if($value['um'] == 'pcs' || $value['um'] == 'pc/s' || $value['um'] == 'set' || $value['um'] == 'roll' || $value['um'] == 'pad' || $value['um'] == 'ream' || $value['um'] == 'Box/es'){

          if($value['qty'] > 0){

            $qty = $value['qty'];

            for ($i=0; $i < $qty; $i++) {

              $countStocks ++;

              $stock_no = $value['item_no'].'-'.str_pad($countStocks, 5, "0", STR_PAD_LEFT);

              $value['stock_no'] = $stock_no;
              
              $value['qty'] = 1;
              
              $tmpStock[] = array(

                'qty' => $value['qty'],

                'stock_no' => $stock_no

              );

            }

          }

        }else{

          $stock_no = $value['item_no'].'-'.str_pad($countStocksQuery[0][0]['total'] + $value['qty'], 5, "0", STR_PAD_LEFT);

          $value['stock_no'] = $stock_no;
              
          $tmpStock[] = array(

            'qty' => $value['qty'],

            'stock_no' => $stock_no
            
          );

        }

        $data['PurchaseOrderSub'][$key]['StockSub'] = $tmpStock;

      }

    }

    // END FOR STOCK PURPOSES DO NOT REMOVE

    $data['PurchaseOrder']['approved_by_name'] = '';

    if(isset($data['PurchaseOrder']['approved_by_id']) && ($data['PurchaseOrder']['approve'] == 1 || $data['PurchaseOrder']['approve'] == 4)){

      $user = $this->User->findById($data['PurchaseOrder']['approved_by_id']);

      $data['PurchaseOrder']['approved_by_name'] = @$user['User']['name'];

    }

    $data['PurchaseOrder']['confirmed_by_name'] = '';

    if(isset($data['PurchaseOrder']['confirmed_by_id']) && ($data['PurchaseOrder']['approve'] == 1 || $data['PurchaseOrder']['approve'] == 4)){

      $user = $this->User->findById($data['PurchaseOrder']['confirmed_by_id']);

      $data['PurchaseOrder']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['PurchaseOrder']['disapproved_by_name'] = '';

    if(isset($data['PurchaseOrder']['disapproved_by_id']) && $data['PurchaseOrder']['approve'] == 2){

      $user = $this->User->findById($data['PurchaseOrder']['disapproved_by_id']);

      $data['PurchaseOrder']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['PurchaseOrder']['cancelled_by_name'] = '';

    if(isset($data['PurchaseOrder']['cancelled_by_id']) && $data['PurchaseOrder']['approve'] == 3){

      $user = $this->User->findById($data['PurchaseOrder']['cancelled_by_id']);

      $data['PurchaseOrder']['cancelled_by_name'] = @$user['User']['name'];

    }

    $response = array(
    
      'ok'      => true,
    
      'data'    => $data
    
    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function edit($id = null) { 

    $main = $this->request->data['PurchaseOrder'];

    $sub = $this->request->data['PurchaseOrderSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

    $main['delivery_date'] = isset($main['delivery_date']) ? date('Y-m-d', strtotime($main['delivery_date'])) : null;

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;
  
    if ($this->PurchaseOrder->save($main)) {

      //removing to avoid duplication of data

      $canvass_id = @$main['canvass_id'];

      $this->PurchaseOrderSub->updateAll(

        array('PurchaseOrderSub.visible' => 0),

        array('PurchaseOrderSub.purchase_order_id' => $id)

      );

      $this->Canvass->updateAll(

        array('Canvass.po_id' => NULL),

        array('Canvass.po_id' => $id)

      );

      //end removing to avoid duplication of data

      $canvass_id = @$main['canvass_id'];

      $query = $this->Canvass->query("
        
        UPDATE 

          canvasses as Canvass 

        SET 

          Canvass.po_id = $id 

        WHERE 

          Canvass.id = $canvass_id

      ");

      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['purchase_order_id'] = $id;

        }

        $this->PurchaseOrderSub->saveMany($sub);

      }

      $response = array(

        'ok'  => true,

        'id'=>$id,

        'msg'  => 'Purchase Order has been updated.',

        'data' => $data = $this->request->data['PurchaseOrder'],

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PurchaseOrder', 'Update',' '.$main['po_no']);

    }  else {

       $response = array(

       'data'=> $data,  

       'ok'  => false,

       'msg' => 'Purchase Order could not be save this time.',

      );

    }

    $this->set(array(

      'response'    => $response,

      '_serialize'  => 'response'

    ));
  
  }

  public function api_approve($id = null){

    $app = $this->PurchaseOrder->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->PurchaseOrder->create();

    if($this->PurchaseOrder->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Purchase Order has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Order', 'Approve',@$app['PurchaseOrder']['po_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Purchase Order coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->PurchaseOrder->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->PurchaseOrder->create();

    if($this->PurchaseOrder->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Purchase Order has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Order', 'Confirm',@$app['PurchaseOrder']['po_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Purchase Order coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->PurchaseOrder->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->PurchaseOrder->create();

    if($this->PurchaseOrder->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Purchase Order has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Order', 'Disapproved',@$app['PurchaseOrder']['po_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Purchase Order coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->PurchaseOrder->findById($id);

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->PurchaseOrder->create();

    if($this->PurchaseOrder->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Purchase Order has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Order', 'Cancel',@$app['PurchaseOrder']['po_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Purchase Order coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}


