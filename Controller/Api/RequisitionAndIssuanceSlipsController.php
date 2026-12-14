<?php
class RequisitionAndIssuanceSlipsController extends AppController {

  public $components = array('Paginator');

	public $uses = array(

    'RequisitionAndIssuanceSlip', 

    'RequisitionAndIssuanceSlipSub',

    'PurchaseStock',

    'ReceivingReport',

    'PurchaseRequest',

    'UserLog',
    
	);
	
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index () {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $this->request->query['search'];

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(RequisitionAndIssuanceSlip.created) = '$search_date'"; 

      $dates['date'] = $search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND (DATE(RequisitionAndIssuanceSlip.created) >= '$start' AND DATE(RequisitionAndIssuanceSlip.created) <= '$end')";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

    }

    // paginate data

    $this->paginate = array('RequisitionAndIssuanceSlip'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra'  => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('RequisitionAndIssuanceSlip');
     
    $RequisitionAndIssuanceSlips = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {
        
        $RequisitionAndIssuanceSlip = $data['RequisitionAndIssuanceSlip'];
          
        $subs = @$this->RequisitionAndIssuanceSlipSub->find('all',array(

          'conditions'=>array(

            'RequisitionAndIssuanceSlipSub.visible' => true,

            'RequisitionAndIssuanceSlipSub.material_issuance_id' => $RequisitionAndIssuanceSlip['id']

          ),

        ));

        $RequisitionAndIssuanceSlips[] = array(

          'id'                  =>  $RequisitionAndIssuanceSlip['id'],  

          'date'                =>  $RequisitionAndIssuanceSlip['date'],

          'mif_no'              =>  $RequisitionAndIssuanceSlip['mif_no'],

          'division_code'       =>  $RequisitionAndIssuanceSlip['division_code'],

          'approved_by_id'      =>  $RequisitionAndIssuanceSlip['approved_by_id'],

          'subs'                =>  $subs,

          'created'             =>  date_format(date_create($RequisitionAndIssuanceSlip['created']),"m-d-Y h:i:s"),

        );

      }

    }
    
    $response = array(

      'ok'        => true,

      'data'      => @$RequisitionAndIssuanceSlips,

      'paginator'  => $this->request->params['paging']['RequisitionAndIssuanceSlip']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
 
  }
  
  public function view($id = null) {

    // conditions

    $conditions = array();

    $conditions['RequisitionAndIssuanceSlip.id'] = $id;

    $conditions['RequisitionAndIssuanceSlip.visible'] = true;
        
    $issuance = $this->RequisitionAndIssuanceSlip->find('first',array(

      'conditions' => $conditions

    ));

    $RequisitionAndIssuanceSlips = $issuance['RequisitionAndIssuanceSlip'];

    $RequisitionAndIssuanceSlips['date'] = isset($RequisitionAndIssuanceSlips['date']) ? fdate($RequisitionAndIssuanceSlips['date'],'m/d/Y') : null;

    $RequisitionAndIssuanceSlips['rr_id_old'] = $RequisitionAndIssuanceSlips['rr_id'];

    $RequisitionAndIssuanceSlips['RequisitionAndIssuanceSlipSub'] = Set::extract('{}.RequisitionAndIssuanceSlipSub',$this->RequisitionAndIssuanceSlipSub->find('all',array(

      'conditions' => array(

        'RequisitionAndIssuanceSlipSub.visible' => true,

        'RequisitionAndIssuanceSlipSub.material_issuance_id' => $id,
      )
      
    )));

    $RequisitionAndIssuanceSlips['RequisitionAndIssuanceSlipSub'] = is_null(@$RequisitionAndIssuanceSlips['RequisitionAndIssuanceSlipSub']) ? array() : $RequisitionAndIssuanceSlips['RequisitionAndIssuanceSlipSub'];

    $response = array(

      'ok'         => true,

      'data'       => $RequisitionAndIssuanceSlips

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
       
  }
  
  public function add () {

    $issuance = $this->request->data['RequisitionAndIssuanceSlip'];

    $sub = $this->request->data['RequisitionAndIssuanceSlipSub'];

    $issuance['mis_no'] = $this->RequisitionAndIssuanceSlip->generateCode();

    if($this->RequisitionAndIssuanceSlip->save($issuance)) {

      $RequisitionAndIssuanceSlipId = $this->RequisitionAndIssuanceSlip->getLastInsertId();

      $rr_id = $this->request->data['RequisitionAndIssuanceSlip']['rr_id'];

      $this->ReceivingReport->query("

        UPDATE 

          receiving_reports as ReceivingReport 

        SET 

          ReceivingReport.mis_id = $RequisitionAndIssuanceSlipId 

        WHERE 

          ReceivingReport.id = $rr_id

      ");
      
      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['material_issuance_id'] = $RequisitionAndIssuanceSlipId;

          if(!is_null(@$value['stocks'])){

            $stock_id = $value['stocks'];

            $query = $this->PurchaseStock->query("

              UPDATE 

                purchase_stocks as PurchaseStock 

              SET 

                PurchaseStock.issuance_id = $RequisitionAndIssuanceSlipId 

              WHERE 

                PurchaseStock.id = $stock_id

            ");

          }

        }

        $this->RequisitionAndIssuanceSlipSub->saveMany($sub);

      }

      $response = array(

        'ok'  => true,

        'msg' => 'Requisition and Issuance Slip has been added.'

      );

      $this->loadModel('UserLog');

       $this->UserLog->addLogs('Requisition and Issuance Slip', 'Add',' '.@$issuance['mif_no']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Requisition and Issuance Slip cannot be saved this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  
  }
  
  public function edit ($id = null) {

    $issuance = $this->request->data['RequisitionAndIssuanceSlip'];

    $sub = $this->request->data['RequisitionAndIssuanceSlipSub'];

    if($this->RequisitionAndIssuanceSlip->save($issuance)) {

      //removing to avoid duplication of data

      $rr_id_old = $issuance['rr_id_old'];
      
      $this->RequisitionAndIssuanceSlipSub->updateAll(

        array('RequisitionAndIssuanceSlipSub.visible' => 0),

        array('RequisitionAndIssuanceSlipSub.material_issuance_id' => $id)

      );

      $this->PurchaseStock->updateAll(

        array('PurchaseStock.issuance_id' => NULL),

        array('PurchaseStock.issuance_id' => $id)

      );

      $this->ReceivingReport->updateAll(

        array('ReceivingReport.mis_id' => NULL),

        array('ReceivingReport.id' => $rr_id_old)

      );

      //end removing to avoid duplication of data

      $RequisitionAndIssuanceSlipId = $id;
      
      $rr_id = $this->request->data['RequisitionAndIssuanceSlip']['rr_id'];

      $this->ReceivingReport->query("

        UPDATE 

          receiving_reports as ReceivingReport 

        SET 

          ReceivingReport.mis_id = $RequisitionAndIssuanceSlipId 

        WHERE 

          ReceivingReport.id = $rr_id

      ");
      
      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['material_issuance_id'] = $RequisitionAndIssuanceSlipId;

          if(!is_null(@$value['stocks'])){

            $stock_id = $value['stocks'];

            $query = $this->PurchaseStock->query("

              UPDATE 

                purchase_stocks as PurchaseStock 

              SET 

                PurchaseStock.issuance_id = $RequisitionAndIssuanceSlipId 

              WHERE 

                PurchaseStock.id = $stock_id

            ");

          }

        }

        $this->RequisitionAndIssuanceSlipSub->saveMany($sub);

      }

      $response = array(
  
        'ok'  => true,
  
        'msg' => 'Requisition and Issuance Slip has been updated.'
  
      );
  
      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Requisition and Issuance Slip', 'Edit',' '.@$issuance['mif_no']);
  
    } else {
  
      $response = array(
  
        'ok'  => false,
  
        'msg' => 'Requisition and Issuance Slip cannot be saved this time.'
  
      );
  
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function api_approved($id){

    $curr_user = $this->Session->read('Auth.User.id');

    $mifData = $this->RequisitionAndIssuanceSlip->findById($id);

    $rrData = $this->ReceivingReport->findById($mifData['RequisitionAndIssuanceSlip']['rr_id']);

    $prData = $this->PurchaseRequest->find('first',array(

      'contain' => array(

        'Office' => array('name')

      ),
        
      'conditions' => array(
        
        'PurchaseRequest.pr_no' => $rrData['ReceivingReport']['pr_no']

      )
    
    ));
    
    $this->PurchaseRequest->updateAll(

      array('PurchaseRequest.issuance_id' => $id),

      array('PurchaseRequest.id' => @$prData['PurchaseRequest']['id'])

    );

    $sub = Set::extract('{}.RequisitionAndIssuanceSlipSub',$this->RequisitionAndIssuanceSlipSub->find('all',array(
 
      'conditions' => array(
 
        'RequisitionAndIssuanceSlipSub.visible' => true,
 
        'RequisitionAndIssuanceSlipSub.material_issuance_id' => $id
 
      )
 
    )));

    if(!empty($sub)){

      foreach ($sub as $key => $value) {

        $stockData = $this->PurchaseStock->find('first',array(

          'conditions' => array(
              
            'PurchaseStock.rr_id' => $mifData['RequisitionAndIssuanceSlip']['rr_id'],

            'PurchaseStock.par_id' => NULL,

            'PurchaseStock.issuance_id' => NULL,

            'PurchaseStock.visible' => true,

            'PurchaseStock.purchase_id' => $value['item_id']

          )

        ));
        
        $this->PurchaseStock->create();

        $this->PurchaseStock->save(array(

          'purchase_id'       => $value['item_id'],

          'purchase_no'       => $value['item_no'],

          'item_name'         => $value['item_name'],

          'description'       => $value['description'],

          'um'                => $value['um'],

          'amount'            => $value['unit_cost'],

          'stock_series'      => $stockData['PurchaseStock']['stock_series'],

          // 'rr_id'             => $mifData['RequisitionAndIssuanceSlip']['rr_id'],

          'issuance_id'       => $id,

          'date'              => $mifData['RequisitionAndIssuanceSlip']['date'],

          'rr_no'             => $mifData['RequisitionAndIssuanceSlip']['rr_no'],

          'qty'               => $value['qty'],

          'entity_id'         => @$prData['PurchaseRequest']['entity_id'],

          'entity_name'       => @$prData['PurchaseRequest']['entity_name'],

          'cluster_id'        => @$prData['PurchaseRequest']['cluster_id'],

          'cluster'           => @$prData['PurchaseRequest']['cluster'],

          'office_id'         => $mifData['RequisitionAndIssuanceSlip']['office_id'],

          'office'            => $mifData['RequisitionAndIssuanceSlip']['office_name']

        ));

        $stock_id = @$stockData['PurchaseStock']['id'];

        $query = $this->PurchaseStock->query("

          UPDATE 

            purchase_stocks as PurchaseStock 

          SET 

            PurchaseStock.issuance_id = $id 

          WHERE 

            PurchaseStock.id = $stock_id

        ");

      }

    }

    $query = $this->RequisitionAndIssuanceSlip->query("

      UPDATE

        material_issuances AS  RequisitionAndIssuanceSlip

      SET

        RequisitionAndIssuanceSlip.approved_by_id = $curr_user

      WHERE

        RequisitionAndIssuanceSlip.id = $id

    ");

    $response = array(

      'ok'    => true,

      'msg'     => 'Requisition and Issuance Slip has been approved'

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Requisition and Issuance Slip', 'Approved',' '.$mifData['RequisitionAndIssuanceSlip']['mif_no']);

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));

  }

}


