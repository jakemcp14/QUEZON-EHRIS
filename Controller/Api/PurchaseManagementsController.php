<?php

class PurchaseManagementsController extends AppController {

  public $components = array('Paginator');

  public $uses = array(

    'AcceptanceAndInspectionReport',

    'Purchase',

    'Stock',

    'UserLog'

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

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['type'] = '';

    if (isset($this->request->query['type'])) {

      $type = $this->request->query['type'];

      $conditions['type'] = "AND Purchase.type = '$type'";

      $conditionsPrint .= '&type='.$type;

    }

    $this->paginate = array('Purchase'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Purchase');

    $purchase = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {
    
        $supp = $data['Purchase'];
        
        $item_id = $supp['id'];

        $received = Set::extract('0.0.total',$this->AcceptanceAndInspectionReport->query("

          SELECT 

            IFNULL(SUM(AcceptanceAndInspectionReportSub.qty),0) as total

          FROM

            acceptance_and_inspection_reports as AcceptanceAndInspectionReport LEFT JOIN

            acceptance_and_inspection_report_subs as AcceptanceAndInspectionReportSub ON AcceptanceAndInspectionReportSub.air_id = AcceptanceAndInspectionReport.id

          WHERE

            AcceptanceAndInspectionReport.visible = TRUE AND 

            AcceptanceAndInspectionReportSub.visible = TRUE AND

            AcceptanceAndInspectionReportSub.selected = true AND

            AcceptanceAndInspectionReport.approve = 4 AND 

            AcceptanceAndInspectionReportSub.item_id = '$item_id'

        "));

        $issued = 0;

        $purchase[] = array(

          'id'                       =>  $supp['id'],

          'item_no'                  =>  $supp['item_no'],

          'item_name'                =>  $supp['item_name'],

          'description'              =>  $supp['description'],

          'date'                     =>  $supp['date'],

          'unit_id'                  =>  $supp['unit_id'],

          'company_business_name'    =>  $supp['company_business_name'],

          'client_name'              =>  $supp['client_name'],

          'chassis_no'               =>  $supp['chassis_no'],

          'um'                       =>  $supp['um'],

          'created'                  =>  date_format(date_create($supp['created']),"m/d/Y h:i:s"),
          
          'received'                 => $received,
          
          'issued'                   => $issued,
          
          'balance'                  => (int)($received) - (int)($issued)
          
        );

      }

    }

    $response = array(

      'ok'        => true,

      'data'      => $purchase,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Purchase']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
 
  }
  
  public function view($id = null) {

    // conditions

    $conditions = array();

    $conditions['Purchase.id'] = $id;

    $conditions['Purchase.visible'] = true;

    $purchase = $this->Purchase->find('first',array(
      
      'conditions' => $conditions

    ));

    $purchase['Purchase']['date'] = !is_null($purchase['Purchase']['date'])? date('m/d/Y', strtotime($purchase['Purchase']['date'])):null;

    // this code is for Viewing purposes of Stock Card

    $stockView = Set::extract('{}.Stock',$this->Stock->query("

      SELECT 

        StockSub.*

      FROM

        stocks as Stock LEFT JOIN

        stock_subs as StockSub ON StockSub.stock_id = Stock.id

      WHERE 

        Stock.visible = true AND

        StockSub.visible = true AND

        StockSub.accepted = true AND

        Stock.item_id = $id

      ORDER BY

        StockSub.stock_no ASC

    "));

    if(!empty($stockView)){

      $balance = 0;

      foreach ($stockView as $k => $v) {

        //RECEIVING REPORT

        if(!is_null(@$v['air_id'])){

          $stockView[$k]['reference_no'] = $v['rr_no'];
          
          $balance += $v['qty'];

          $stockView[$k]['qty_received'] = $v['qty'];
        
          $stockView[$k]['balance'] = $balance;

          continue;

        }

        //ISSUANCE
        
        if(!is_null(@$v['issuance_id'])){

          $issuance = $this->MaterialIssuance->findById($v['issuance_id']);

          $stockView[$k]['reference_no'] = $issuance['MaterialIssuance']['mif_no'];
          
          $balance -= $v['qty'];

          $stockView[$k]['qty_issued'] = $v['qty'];
          
          $stockView[$k]['balance'] = $balance;

          continue;

        }

        //PAR

        if(!is_null(@$v['par_id'])){

          $par = $this->PropertyAcknowledgement->findById($v['par_id']);

          $stockView[$k]['reference_no'] = $par['PropertyAcknowledgement']['par_no'];
          
          $balance -= $v['qty'];

          $stockView[$k]['qty_issued'] = $v['qty'];
          
          $stockView[$k]['balance'] = $balance;

          continue;

        }

        $stockView[$k]['balance'] = $balance;

      }
    
    }

    $purchase['PurchaseStock'] = $stockView;

    $response = array(

      'ok'         => true,

      'data'       => $purchase,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
   
  }
  
  public function add () {

    $main = $this->request->data['Purchase'];

    if($this->Purchase->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Item has been added.'

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Item cannot be saved this time.'

      );

    }

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Purchase Management', 'Add - ' . @$data['Purchase']['item_no'] . @$data['Purchase']['unit_id']);

    $this->set(array(

        'response'   => $response,

        '_serialize' => 'response'

    ));

  }
  
  public function edit ($id = null) {

    $main = $this->request->data['Purchase'];

    if ($this->Purchase->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Item has been saved.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Management', 'Add - ' . @$data['Purchase']['item_no'] . @$data['Purchase']['unit_id']);

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function delete ($id = null) {

    $datas = $this->Purchase->findById($id);

    if ($this->Purchase->hide($id)) {

      $response = array(

        'ok'    => true,

        'msg'  => 'Item has been successfully deleted.'

      );

      $this->UserLog->addLogs('Purchase Management', 'Delete - '.$datas['Purchase']['unit_id']);

    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Item cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}