<?php

App::uses('AppController', 'Controller');

class InventoryCustodianSlipsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Stock',

    'StockSub',

    'InventoryCustodianSlip',

    'InventoryCustodianSlipSub',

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

      $conditions['date'] = " AND DATE(InventoryCustodianSlip.date) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND (DATE(InventoryCustodianSlip.date) >= '$start' AND DATE(InventoryCustodianSlip.date) <= '$end')";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('InventoryCustodianSlip'=>array(

      'conditions' => $conditions,

        'limit' => 25,

        'page'  => $page,

        'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('InventoryCustodianSlip');

    $ics = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $ics[] = array(

          'id'           => $datas['InventoryCustodianSlip']['id'],

          'entity_name'  => $datas['InventoryCustodianSlip']['entity_name'],

          'cluster'      => $datas['InventoryCustodianSlip']['cluster'],

          'ics_no'       => $datas['InventoryCustodianSlip']['ics_no'],

          'received_by'  => $datas['InventoryCustodianSlip']['received_by'],

          'received_from'=> $datas['InventoryCustodianSlip']['received_from'],

          'approved_by_id' => $datas['InventoryCustodianSlip']['approved_by_id'],

          'date'         => fdate($datas['InventoryCustodianSlip']['date'],'m/d/Y')

        );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $ics,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['InventoryCustodianSlip']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function view($id = null){

    $tmpData = $this->InventoryCustodianSlip->find('first', array(

      'contain' => array(

        'PurchaseOrder' => array(

          'conditions' => array(

            'PurchaseOrder.visible' => true

          ),

        ),

        'InventoryCustodianSlipSub' => array(

          'StockSub' => array(

            'conditions' => array(

              'StockSub.visible' => true

            ),

          ),

          'conditions' => array(

            'InventoryCustodianSlipSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'InventoryCustodianSlip.visible' => true ,

        'InventoryCustodianSlip.id'      => $id,

      )

    ));

    $tmpData['InventoryCustodianSlip']['date'] = isset($tmpData['InventoryCustodianSlip']['date']) ? fdate($tmpData['InventoryCustodianSlip']['date'],'m/d/Y') : null;

    if(!empty($tmpData['InventoryCustodianSlipSub'])){

      foreach ($tmpData['InventoryCustodianSlipSub'] as $key => $value) {

        $tmpData['InventoryCustodianSlipSub'][$key]['date_aquired'] = isset($value['date_aquired']) ? fdate($value['date_aquired'],'m/d/Y') : null;


      }

    }

    // THIS IS FOR AIR

      // $tmpData['InventoryCustodianSlipSubTmp'] = Set::extract('{}.InventoryCustodianSlipSub',$this->InventoryCustodianSlipSub->find('all',array(

      //   'conditions' => array(

      //     'InventoryCustodianSlipSub.visible' => true,

      //     'InventoryCustodianSlipSub.accepted' => false,

      //     'InventoryCustodianSlipSub.ics_id' => $id,

      //   ),

      // )));

      // if(!empty($tmpData['InventoryCustodianSlipSubTmp'])){

      //   foreach ($tmpData['InventoryCustodianSlipSubTmp'] as $key => $value) {

      //     $tmpData['InventoryCustodianSlipSubTmp'][$key]['date_aquired'] = isset($value['date_aquired']) ? fdate($value['date_aquired'],'m/d/Y') : null;

      //   }

      // }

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

    $main = $this->request->data['InventoryCustodianSlip'];

    $sub = $this->request->data['InventoryCustodianSlipSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    if($this->InventoryCustodianSlip->save($main)) {

      $ics_id = $this->InventoryCustodianSlip->getLastInsertId();

      $po_id = $main['po_id'];

      $this->PurchaseOrder->query("

        UPDATE 

          purchase_orders as PurchaseOrder 

        SET 

          PurchaseOrder.ics_id = $ics_id 

        WHERE 

          PurchaseOrder.id = $po_id

      ");

      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['date_aquired'] = isset($value['date_aquired']) ? date('Y-m-d', strtotime($value['date_aquired'])):null;

          $sub[$key]['ics_id'] = $ics_id;

          $this->InventoryCustodianSlipSub->create();

          $this->InventoryCustodianSlipSub->save($sub[$key]);

          $ics_sub_id = $this->InventoryCustodianSlipSub->getLastInsertId();

          $this->Stock->create();

          $this->Stock->save($sub[$key]);

          $stock_id = $this->Stock->getLastInsertId();

          if(!empty($value['StockSub'])){

            foreach ($value['StockSub'] as $keys => $values) {

              $this->StockSub->create();

              $this->StockSub->save(array(

                'stock_id'   => $stock_id,

                'ics_id'     => $ics_id,

                'ics_sub_id' => $ics_sub_id,

                'stock_no'   => $values['stock_no'],

                'qty'        => $values['qty']

              ));
          
            }

          }

        }

      }

      $response = array(

        'ok'  => true,

        'msg' => 'Inventory Custodian Slip has been saved.'

      );

      $this->loadModel('UserLog');

	    $this->UserLog->addLogs('Inventory Custodian Slip', 'Add',$main['ics_no']);

    } else {

       $response = array(

        'ok'  => false,

        'msg' => 'Inventory Custodian Slip cannot be saved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['InventoryCustodianSlip'];

    $sub = $this->request->data['InventoryCustodianSlipSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['approved_by_id'] = NULL;

    if($this->InventoryCustodianSlip->save($main)) {

      //removing to avoid duplication of data

      $this->InventoryCustodianSlipSub->updateAll(

        array('InventoryCustodianSlipSub.visible' => 0),

        array('InventoryCustodianSlipSub.ics_id' => $id)

      );

      $this->Stock->updateAll(

        array('Stock.visible' => 0),

        array('Stock.ics_id' => $id)

      );

      $this->StockSub->updateAll(

        array('StockSub.visible' => 0),

        array('StockSub.ics_id' => $id)

      );

      $this->PurchaseOrder->updateAll(

        array('PurchaseOrder.ics_id' => NULL),

        array('PurchaseOrder.ics_id' => $main['po_id'])

      );

      $po_id = $main['po_id'];

      $this->PurchaseOrder->query("

        UPDATE 

          purchase_orders as PurchaseOrder 

        SET 

          PurchaseOrder.ics_id = $id 

        WHERE 

          PurchaseOrder.id = $po_id

      ");

      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['date_aquired'] = isset($value['date_aquired']) ? date('Y-m-d', strtotime($value['date_aquired'])):null;

          $sub[$key]['ics_id'] = $id;

          $this->InventoryCustodianSlipSub->create();

          $this->InventoryCustodianSlipSub->save($sub[$key]);

          $ics_sub_id = $this->InventoryCustodianSlipSub->getLastInsertId();

          $this->Stock->create();

          $this->Stock->save($sub[$key]);

          $stock_id = $this->Stock->getLastInsertId();

          if(!empty($value['StockSub'])){

            foreach ($value['StockSub'] as $keys => $values) {

              $this->StockSub->create();

              $this->StockSub->save(array(

                'stock_id'   => $stock_id,

                'ics_id'     => $id,

                'ics_sub_id' => $ics_sub_id,

                'stock_no'   => $values['stock_no'],

                'qty'        => $values['qty']

              ));
          
            }

          }

        }

      }
 
      $response = array(

        'ok'    => true,

        'msg'   => 'Inventory Custodian Slip has been updated.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Inventory Custodian Slip', 'Update',$main['ics_no']);

    } else {

      $response = array(

        'ok'    => true,

        'msg'   => 'Inventory Custodian Slip cannot be updated this time.',

        'data'  => $this->request->data,

      );

    }

    $this->set(array(

      'response'    => $response,

      '_serialize'  => 'response'

    ));

  }

  public function delete($id = null) {

    $app = $this->InventoryCustodianSlip->findById($id);

    if ($this->InventoryCustodianSlip->hide($id)) {

      //removing to avoid duplication of data

      $this->InventoryCustodianSlipSub->updateAll(

        array('InventoryCustodianSlipSub.visible' => 0),

        array('InventoryCustodianSlipSub.ics_id' => $id)

      );

      $this->Stock->updateAll(

        array('Stock.visible' => 0),

        array('Stock.ics_id' => $id)

      );

      $this->StockSub->updateAll(

        array('StockSub.visible' => 0),

        array('StockSub.ics_id' => $id)

      );

      $this->PurchaseOrder->updateAll(

        array('PurchaseOrder.ics_id' => NULL),

        array('PurchaseOrder.ics_id' => $app['InventoryCustodianSlip']['po_id'])

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Inventory Custodian Slip has been deleted.'

      );

      $this->loadModel('UserLog');

		  $this->UserLog->addLogs('Inventory Custodian Slip', 'Delete',$app['InventoryCustodianSlip']['ics_no']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Inventory Custodian Slip cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_approve($id = null){

    $app = $this->InventoryCustodianSlip->findById($id);

    $data['id'] = $id;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->InventoryCustodianSlip->create();

    if($this->InventoryCustodianSlip->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Inventory Custodian Slip has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Inventory Custodian Slip', 'Approve',@$app['InventoryCustodianSlip']['ics_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Inventory Custodian Slip coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

}