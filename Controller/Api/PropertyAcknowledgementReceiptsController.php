<?php

App::uses('AppController', 'Controller');

class PropertyAcknowledgementReceiptsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Stock',

    'StockSub',

    'PropertyAcknowledgementReceipt',

    'PropertyAcknowledgementReceiptSub',

    'PurchaseOrder',

    'PurchaseStock',

    'PurchaseRequest'

  );

  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(PropertyAcknowledgementReceipt.date) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND (DATE(PropertyAcknowledgementReceipt.date) >= '$start' AND DATE(PropertyAcknowledgementReceipt.date) <= '$end')";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PropertyAcknowledgementReceipt'=>array(

      'conditions' => $conditions,

        'limit' => 25,

        'page'  => $page,

        'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('PropertyAcknowledgementReceipt');

    $par = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $par[] = array(

          'id'           => $datas['PropertyAcknowledgementReceipt']['id'],

          'entity_name'  => $datas['PropertyAcknowledgementReceipt']['entity_name'],

          'cluster'      => $datas['PropertyAcknowledgementReceipt']['cluster'],

          'par_no'       => $datas['PropertyAcknowledgementReceipt']['par_no'],

          'received_by'  => $datas['PropertyAcknowledgementReceipt']['received_by'],

          'issued_by'    => $datas['PropertyAcknowledgementReceipt']['issued_by'],

          'approved_by_id' => $datas['PropertyAcknowledgementReceipt']['approved_by_id'],

          'date'         => fdate($datas['PropertyAcknowledgementReceipt']['date'],'m/d/Y')

        );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $par,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PropertyAcknowledgementReceipt']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function view($id = null){

    $tmpData = $this->PropertyAcknowledgementReceipt->find('first', array(

      'contain' => array(

        'PurchaseOrder' => array(

          'conditions' => array(

            'PurchaseOrder.visible' => true

          ),

        ),

        'PropertyAcknowledgementReceiptSub' => array(

          'StockSub' => array(

            'conditions' => array(

              'StockSub.visible' => true

            ),

          ),

          'conditions' => array(

            'PropertyAcknowledgementReceiptSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PropertyAcknowledgementReceipt.visible' => true ,

        'PropertyAcknowledgementReceipt.id'      => $id,

      )

    ));

    $tmpData['PropertyAcknowledgementReceipt']['date'] = isset($tmpData['PropertyAcknowledgementReceipt']['date']) ? fdate($tmpData['PropertyAcknowledgementReceipt']['date'],'m/d/Y') : null;

    if(!empty($tmpData['PropertyAcknowledgementReceiptSub'])){

      foreach ($tmpData['PropertyAcknowledgementReceiptSub'] as $key => $value) {

        $tmpData['PropertyAcknowledgementReceiptSub'][$key]['date_aquired'] = isset($value['date_aquired']) ? fdate($value['date_aquired'],'m/d/Y') : null;

      }

    }

    // THIS IS FOR AIR

      $tmp = $this->PropertyAcknowledgementReceiptSub->find('all',array(

        'contain' => array(

          'StockSub' => array(

            'conditions' => array(

              'StockSub.visible' => true,

              'StockSub.accepted' => false

            ),

          ),

        ),

        'conditions' => array(

          'PropertyAcknowledgementReceiptSub.visible' => true,

          'PropertyAcknowledgementReceiptSub.par_id' => $id,

        ),

      ));

      if(!empty($tmp)){

        foreach ($tmp as $key => $value) {

          $tmp[$key]['PropertyAcknowledgementReceiptSub']['date_aquired'] = isset($value['PropertyAcknowledgementReceiptSub']['date_aquired']) ? fdate($value['PropertyAcknowledgementReceiptSub']['date_aquired'],'m/d/Y') : null;

        }

      }

      $tmpData['PropertyAcknowledgementReceiptSubTmp'] = $tmp;
      
    // END
    $response = array(

      'ok'   => true,

      'data' => $tmpData,

    );

		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response'

		));

	}

  public function add() {

    $main = $this->request->data['PropertyAcknowledgementReceipt'];

    $sub = $this->request->data['PropertyAcknowledgementReceiptSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    if($this->PropertyAcknowledgementReceipt->save($main)) {

      $par_id = $this->PropertyAcknowledgementReceipt->getLastInsertId();

      $po_id = $main['po_id'];

      $this->PurchaseOrder->query("

        UPDATE 

          purchase_orders as PurchaseOrder 

        SET 

          PurchaseOrder.par_id = $par_id 

        WHERE 

          PurchaseOrder.id = $po_id

      ");

      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['date_aquired'] = isset($value['date_aquired']) ? date('Y-m-d', strtotime($value['date_aquired'])):null;

          $sub[$key]['par_id'] = $par_id;

          $this->PropertyAcknowledgementReceiptSub->create();

          $this->PropertyAcknowledgementReceiptSub->save($sub[$key]);

          $par_sub_id = $this->PropertyAcknowledgementReceiptSub->getLastInsertId();

          $this->Stock->create();

          $this->Stock->save($sub[$key]);

          $stock_id = $this->Stock->getLastInsertId();

          if(!empty($value['StockSub'])){

            foreach ($value['StockSub'] as $keys => $values) {

              $this->StockSub->create();

              $this->StockSub->save(array(

                'stock_id'   => $stock_id,

                'par_id'     => $par_id,

                'par_sub_id' => $par_sub_id,

                'stock_no'   => $values['stock_no'],

                'qty'        => $values['qty']

              ));
          
            }

          }

        }

      }

      $response = array(

        'ok'  => true,

        'msg' => 'Property Acknowledgement Receipt has been saved.'

      );

      $this->loadModel('UserLog');

	    $this->UserLog->addLogs('Property Acknowledgement Receipt', 'Add',$main['par_no']);

    } else {

       $response = array(

        'ok'  => false,

        'msg' => 'Property Acknowledgement Receipt cannot be saved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['PropertyAcknowledgementReceipt'];

    $sub = $this->request->data['PropertyAcknowledgementReceiptSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['approved_by_id'] = NULL;

    if($this->PropertyAcknowledgementReceipt->save($main)) {

      //removing to avoid duplication of data

      $this->PropertyAcknowledgementReceiptSub->updateAll(

        array('PropertyAcknowledgementReceiptSub.visible' => 0),

        array('PropertyAcknowledgementReceiptSub.par_id' => $id)

      );

      $this->Stock->updateAll(

        array('Stock.visible' => 0),

        array('Stock.par_id' => $id)

      );

      $this->StockSub->updateAll(

        array('StockSub.visible' => 0),

        array('StockSub.par_id' => $id)

      );

      $this->PurchaseOrder->updateAll(

        array('PurchaseOrder.par_id' => NULL),

        array('PurchaseOrder.par_id' => $main['po_id'])

      );

      $po_id = $main['po_id'];

      $this->PurchaseOrder->query("

        UPDATE 

          purchase_orders as PurchaseOrder 

        SET 

          PurchaseOrder.par_id = $id 

        WHERE 

          PurchaseOrder.id = $po_id

      ");

      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['date_aquired'] = isset($value['date_aquired']) ? date('Y-m-d', strtotime($value['date_aquired'])):null;

          $sub[$key]['par_id'] = $par_id;

          $this->PropertyAcknowledgementReceiptSub->create();

          $this->PropertyAcknowledgementReceiptSub->save($sub[$key]);

          $par_sub_id = $this->PropertyAcknowledgementReceiptSub->getLastInsertId();

          $this->Stock->create();

          $this->Stock->save($sub[$key]);

          $stock_id = $this->Stock->getLastInsertId();

          if(!empty($value['StockSub'])){

            foreach ($value['StockSub'] as $keys => $values) {

              $this->StockSub->create();

              $this->StockSub->save(array(

                'stock_id'   => $stock_id,

                'par_id'     => $par_id,

                'par_sub_id' => $par_sub_id,

                'stock_no'   => $values['stock_no'],

                'qty'        => $values['qty']

              ));
          
            }

          }

        }

      }
 
      $response = array(

        'ok'    => true,

        'msg'   => 'Property Acknowledgement Receipt has been updated.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Property Acknowledgement Receipt', 'Update',$main['par_no']);

    } else {

      $response = array(

        'ok'    => true,

        'msg'   => 'Property Acknowledgement Receipt cannot be updated this time.',

        'data'  => $this->request->data,

      );

    }

    $this->set(array(

      'response'    => $response,

      '_serialize'  => 'response'

    ));

  }

  public function delete($id = null) {

    $app = $this->PropertyAcknowledgementReceipt->findById($id);

    if ($this->PropertyAcknowledgementReceipt->hide($id)) {

      //removing to avoid duplication of data

      $this->PropertyAcknowledgementReceiptSub->updateAll(

        array('PropertyAcknowledgementReceiptSub.visible' => 0),

        array('PropertyAcknowledgementReceiptSub.par_id' => $id)

      );

      $this->Stock->updateAll(

        array('Stock.visible' => 0),

        array('Stock.par_id' => $id)

      );

      $this->StockSub->updateAll(

        array('StockSub.visible' => 0),

        array('StockSub.par_id' => $id)

      );

      $this->PurchaseOrder->updateAll(

        array('PurchaseOrder.par_id' => NULL),

        array('PurchaseOrder.par_id' => $app['PropertyAcknowledgementReceipt']['po_id'])

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'PropertyAcknowledgementReceipt has been deleted'

      );

      $this->loadModel('UserLog');

		  $this->UserLog->addLogs('PropertyAcknowledgementReceipt', 'Delete');

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Data cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_approve($id = null){

    $app = $this->PropertyAcknowledgementReceipt->findById($id);

    $data['id'] = $id;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->PropertyAcknowledgementReceipt->create();

    if($this->PropertyAcknowledgementReceipt->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Property Acknowledgement Receipt has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Property Acknowledgement Receipt', 'Approve',@$app['PropertyAcknowledgementReceipt']['par_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Property Acknowledgement Receipt coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

}