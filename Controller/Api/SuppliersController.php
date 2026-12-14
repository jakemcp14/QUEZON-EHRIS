<?php
class SuppliersController extends AppController {

  public $components = array('Paginator');

  public $uses = array(

    'Supplier',

    'SupplierImage'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index () {

    $page = isset($this->request->query['page'])? $this->request->query['page']:1;

    // default conditions

    $conditionsPrint = '';

    $conditions = array();
 
    $conditions['Supplier.visible'] = true;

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

      $conditions['date'] = " AND DATE(Supplier.created) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Supplier.created) >= '$start' AND DATE(Supplier.created) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['business_category'] = '';

    if (isset($this->request->query['business_category'])) {

      $business_category = $this->request->query['business_category'];

      $conditions['business_category'] = " AND Supplier.business_category = '$business_category'"; 

      $conditionsPrint .= '&business_category='.$business_category;

    }  

    $conditions['business_type'] = '';

    if (isset($this->request->query['business_type'])) {

      $business_type = $this->request->query['business_type'];

      $conditions['business_type'] = " AND Supplier.business_type = '$business_type'"; 

      $conditionsPrint .= '&business_type='.$business_type;

    }  

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = " AND Supplier.status = '$status'"; 

      $conditionsPrint .= '&status='.$status;

    }  

    $this->paginate = array('Supplier'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Supplier');

    $supplier = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {
          
        $supp = $data['Supplier'];
         
        $supplier[] = array(

          'id'                =>  $supp['id'],

          'supplier_no'       =>  $supp['supplier_no'],

          'supplier_name'     =>  $supp['supplier_name'],

          'date'              =>  $supp['date'],

          'status'            =>  $supp['status'],

          'created'           =>  date_format(date_create($supp['created']),"m/d/Y h:i:s"),
        
        );

      }

    }

    $response = array(

      'ok'        => true,

      'data'      => $supplier,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Supplier']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
 
  }
  
  public function view($id = null) {

    // conditions

    $conditions = array();

    $conditions['Supplier.id'] = $id;

    $conditions['Supplier.visible'] = true;
    
    // load project

    $purchase = $this->Supplier->find('first',array(
      
      'contain' => array(

        'SupplierImage' => array(

          'conditions' => array(

            'SupplierImage.visible' => true

          ),

        ),

      ),

      'conditions' => $conditions

    ));

    $purchase['Supplier']['expiry_date'] = !is_null($purchase['Supplier']['expiry_date'])? date('m/d/Y', strtotime($purchase['Supplier']['expiry_date'])):null;

    $prImages = array();

    if(!empty($purchase['SupplierImage'])){

      foreach($purchase['SupplierImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $prImages[] = array(

            'imageSrc' => $this->base . '/uploads/supplier/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );

        }else{

          $prImages = $this->base . '/assets/img/logo.1.png';

        }

      }
    }

    $response = array(

      'ok'      => true,

      'data'    => $purchase,

      'images'  => $prImages

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
   
  }
  
  public function add () {

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $supp = $this->request->data['Supplier'];

    $supp['expiry_date'] = isset($supp['expiry_date']) ? date('Y-m-d', strtotime($supp['expiry_date'])) : null;

    if($this->Supplier->save($supp)) {

      $id = $this->Supplier->getLastInsertId();
      //uploading files

      if (count($_FILES) > 0) {

        $pr_id = $this->Supplier->getLastInsertId();

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/supplier/$pr_id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/supplier')) mkdir('uploads/supplier');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $newPRImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($newPRImage)){

          if(isset($this->request->data['SupplierImage'])){

            foreach ($this->request->data['SupplierImage'][count($this->request->data['SupplierImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['supplier_id'] = $pr_id;

              $datasImages[] = $valueImages;

            }

            $this->SupplierImage->saveMany(@$datasImages);

          }

        }

      }

      //end uploading files
    
      $response = array(

        'ok'  => true,

        'msg' => 'Supplier has been added.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Supplier', 'Add',' '.@$supp['supplier_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Supplier cannot be saved this time.'

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  
  }
  
  public function edit ($id = null) {

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $supp = @$this->request->data['Supplier'];

    $supp['expiry_date'] = isset($supp['expiry_date']) ? date('Y-m-d', strtotime($supp['expiry_date'])) : null;

    if ($this->Supplier->save($supp)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Supplier has been saved.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Supplier', 'Edit',' '.@$supp['supplier_no']); 

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->SupplierImage->findById($id);

    if ($this->SupplierImage->hide($id)) {

      $path = "uploads/supplier/" . @$data['SupplierImage']['supplier_id'];

      $orgfile = $path . '/' . @$data['SupplierImage']['images'];

      unlink(@$orgfile);

      $response = array(

        'ok'   => true,

        'data' => $id,

        'msg' => 'File has been deleted.'

      );

    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}


