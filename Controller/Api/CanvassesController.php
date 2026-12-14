<?php

class CanvassesController extends AppController {

  public $components = array('Paginator');

  public $uses = array(

    'Canvass',

    'CanvassSub',

    'UserLog',

    'PurchaseRequest',

    'PurchaseRequestSub',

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

      $conditions['date'] = " AND Canvass.date = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; $end = $this->request->query['endDate'];

      $conditions['date'] = " AND Canvass.date >= '$start' AND Canvass.date <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Canvass'=>array(

      'limit'=>25,

      'page'=>$page,

      'extra'=> array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Canvass');

    $canvass = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {
             
        $app = $data['Canvass'];

        $subs = Set::extract('{}.CanvassSub',$this->CanvassSub->find('all',array(

          'conditions'=>array(

            'CanvassSub.visible' => true,

            'CanvassSub.selected' => true,

            'CanvassSub.canvass_id' => $app['id']

          ),

        )));

        $canvass[] = array(

          'id'              => $app['id'],

          'canvass_no'      => $app['canvass_no'],

          'pr_no'           => $app['pr_no'],

          'rfq_by'          => $app['canvass_by'],

          'date'            => $app['date'],

          'created'         => date_format(date_create($app['created']),"m/d/Y h:i:s"),

          'remarks'         => $app['remarks'],

          'sub_total_price' => $app['sub_total_price'],

          'subs'            => @$subs,

          'supplier_name'   => $app['supplier_name']
        
        );

      }

    }

    $total = array(

      'sub_total' => Set::extract('0.0.sub_total',@$this->Canvass->getTotal($conditions)),

    );
    
    $response = array(

      'ok'        => true,

      'data'      => $canvass,

      'total'     => $total,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Canvass']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
 
  }
  
  public function view($id = null) {

    // conditions

    $conditions = array();

    $data = $this->Canvass->find('first',array(

      'contain' => array(

        'CanvassSub' => array(

          'conditions' => array(

            'CanvassSub.visible' => true,

            'CanvassSub.selected' => true

          ),

        ),

        'Supplier' => array(

          'conditions' => array(

            'Supplier.visible' => true

          ),

        ),

        'PurchaseRequest' => array(

          'PlantillaDivision' => array(

            'conditions' => array(

              'PlantillaDivision.visible' => true

            ),

          ),

          'PlantillaSection' => array(

            'conditions' => array(

              'PlantillaSection.visible' => true

            ),

          ),

          'conditions' => array(

            'PurchaseRequest.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Canvass.id' => $id,

        'Canvass.visible' => true,

      )

    ));

    $data['CanvassSubEdit'] = Set::extract('{}.CanvassSub',$this->CanvassSub->find('all',array(

      'conditions' => array(

        'CanvassSub.visible' => true,

        'CanvassSub.canvass_id' => $id

      ),

    )));

    $data['Canvass']['date'] = !is_null($data['Canvass']['date'])? date('m/d/Y', strtotime($data['Canvass']['date'])):null;

    $data['PurchaseRequest']['date'] = !is_null($data['PurchaseRequest']['date'])? date('m/d/Y', strtotime($data['PurchaseRequest']['date'])):null;

    $response = array(

      'ok'         => true,

      'data'       => $data,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
   
  }
  
  public function add () {

    $main = $this->request->data['Canvass'];

    $sub = @$this->request->data['CanvassSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    if($this->Canvass->save($main)) {
      
      $canvassId = $this->Canvass->getLastInsertId();

      $pr_id = @$main['pr_id'];

      $query = $this->PurchaseRequest->query("

        UPDATE 

          purchase_requests as PurchaseRequest 

        SET 

          PurchaseRequest.canvass_id = $canvassId 

        WHERE 

          PurchaseRequest.id = $pr_id

      ");

      if(!empty(@$sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['canvass_id'] = $canvassId;

        }

        $this->CanvassSub->saveMany($sub);

      }

      $response = array(

        'ok'  => true,

        'msg' => 'Canvass has been saved.'

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Canvass cannot be saved this time.'

      );

    }

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Canvass', 'Add - '.$main['canvass_no']);

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function edit ($id = null) {

    $main = $this->request->data['Canvass'];

    $sub = @$this->request->data['CanvassSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    if($this->Canvass->save($main)) {
    
      $this->CanvassSub->updateAll(

        array('CanvassSub.visible' => 0),

        array('CanvassSub.canvass_id' => $id)

      );
    
      $this->PurchaseRequest->updateAll(

        array('PurchaseRequest.canvass_id' => NULL),

        array('PurchaseRequest.canvass_id' => $id)

      );

      $pr_id = @$main['pr_id'];

      $query = $this->PurchaseRequest->query("

        UPDATE 

          purchase_requests as PurchaseRequest 

        SET 

          PurchaseRequest.canvass_id = $id 

        WHERE 

          PurchaseRequest.id = $pr_id

      ");


      if(!empty(@$sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['canvass_id'] = $id;

        }

        $this->CanvassSub->saveMany($sub);

      }

      $response = array(

        'ok'  => true,

        'msg' => 'Canvass has been updated.'

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Canvass cannot be saved this time.'

      );

    }

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Canvass', 'Edit - '.$main['canvass_no']);

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  
  }
  
  public function delete ($id = null) {

    $ContractJob = $this->ContractJob->findById($id);

    if ($this->ContractJob->hide($id)) {

      $response = array(

        'ok'    => true,

        'data'  => $production,

      );

      $this->UserLog->addLogs('ContractJob', 'Delete');

    } else {

      $response = array(

        'ok'   => false,

        'data' => $ContractJob,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));
    
  }

}