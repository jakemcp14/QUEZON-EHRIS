<?php
class CollectionsController extends AppController {
    
  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Collection',

    'CollectionSub',

    'Account',

    'UserLog'

  );
  
  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Collection.date = '$date'"; 

    }  
    
    // advance search

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND Collection.date >= '$start' AND Collection.date <= '$end'";

    }
 

    $this->paginate = array('Collection'=>array(

      'limit'=>25,

      'page'=>$page,

      'extra'=> array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Collection');

    // transform accounting entry data

    $entries = array(); $ctr = 0;

    foreach ($tmpData as $k => $entry) {

      $Collection = $entry['Collection'];

      $CollectionId = $entry['Collection']['id'];

      $CollectionSubs = Set::extract('{}.CollectionSub',$this->CollectionSub->query("

      	SELECT

      	  CollectionSub.*

      	FROM

      	  collection_subs as CollectionSub

      	WHERE 

      	  CollectionSub.visible = TRUE AND

      	  CollectionSub.collection_id = $CollectionId

      	GROUP BY

      	  CollectionSub.id

      "));

      // transform accounting entry subs data

      $subs = array('data'=> array());

      $amount = 0;

      if(!empty($CollectionSubs)){
      
        foreach ($CollectionSubs as $i => $sub) {

          $amount = floatval($sub['amount']);

      	  $account = $this->Account->findById($sub['account_id']);

      	  $CollectionSubs[$i]['Account'] = $account['Account'];

          if (!is_null($Collection['categoryId'])) {

            $name = $this->Collection->Member->get($sub['member_id']);

            $sub_name = (!is_null($sub['member_id'])? '('.$name['proper_name'] . ') - ':'') . $account['Account']['name'];

          } else {

            $sub_name = @$account['Account']['name'];

          }

          if($sub_name != null) {

            $subs['data'][] = array(

	          'id'        => $sub['id'],

	          'code'      => $account['Account']['code'],

	          'name'      => $sub_name,

	          'amount'    => floatval($sub['amount']),

            'quantity'  => $sub['quantity'],

  	        );

          }

        }
      
        $entries[] = array(

          '#'             => $ctr+=1,

          'id'            => $Collection['id'],

          'code'          => $Collection['code'],

          'name'          => $Collection['name'],

          'payment_type'  => $Collection['payment_type'],

          'check_number'  => $Collection['check_number'],

          'check_date'    => $Collection['check_date'],

          'drawee_bank'   => $Collection['drawee_bank'],

          'order_number'  => $Collection['order_number'],

          'order_date'    => $Collection['order_date'],

          'amount'        => floatval(@$entry['CollectionSub']['total']),

          'date'          => date('m/d/Y', strtotime($Collection['date'])),

          'subs'          => $subs,

        );

      }

    }

    $response = array(

      'ok'        => true,

      'count'     => count($entries),

      'con'       => $conditions,

      'search'    => isset($search)?true:false,

      'data'      => $entries,

      'paginator' => $this->request->params['paging']['Collection']
      
    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {

    $data = $this->Collection->find('first', array(

      'contain'=>array('CollectionSub'=>array('Account'=>array('name','code'),

        'conditions' => array(

          'CollectionSub.visible' => true

        )

      )),

      'conditions'=>array(

        'Collection.id'=>$id

      )

    ));

    $data['Collection']['date'] = fdate($data['Collection']['date']);

    if (!empty($data['CollectionSub'])) {

      foreach ($data['CollectionSub'] as $key => $value) {

        $data['CollectionSub'][$key]['name'] = $value['Account']['name'];

        $data['CollectionSub'][$key]['code'] = $value['Account']['code'];

        unset($data['CollectionSub'][$key]['Account']);

      }

    }

    // $data['Collection']['code'] = substr_replace($data['Collection']['code'],"",0,strrpos($data['Collection']['code'],'#')+1);
    // $data['Collection']['code'] = ltrim($data['Collection']['code'], ' ');
    
    $response = array(

      'response'=> true,

      'result'  => @$data

    );
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

    return $response['result'];

  }

  public function add() {

    $entry = $this->request->data['Collection'];
    
    $entry['date'] = fdate($entry['date'],'Y-m-d');
    
    if ($this->Collection->save($entry)){

      $CollectionId = $this->Collection->getLastInsertId();

      $this->request->data['id'] = $CollectionId;
    
      foreach ($this->request->data['CollectionSub'] as $key => $value) {

        $this->request->data['CollectionSub'][$key]['collection_id'] = $CollectionId;

      }

      $this->Collection->CollectionSub->saveMany($this->request->data['CollectionSub']);
    
      $response = array(

        'ok'   => true,

        'data' => $this->request->data

      );

    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data

      );

    }

    $this->UserLog->addLogs('Collection', 'Add ',$entry['code']);

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function edit($id = null){

    $entry = $this->request->data['Collection'];
    
    $entry['date'] = fdate($entry['date'],'Y-m-d');
    
    if ($this->Collection->save($entry)){

      $CollectionId = $id;
    
      foreach ($this->request->data['CollectionSub'] as $key => $value) {

        $this->request->data['CollectionSub'][$key]['collection_id'] = $CollectionId;

      }

      $this->Collection->CollectionSub->saveMany($this->request->data['CollectionSub']);
    
      $response = array(

        'ok'   => true,

        'data' => $this->request->data

      );

      $this->UserLog->addLogs('Collection', 'Edit',@$entry['code']);

    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data

      );

    }

    $response = array(

      'ok'   => true,

      'msg' => 'edit',

      'data' => $this->request->data

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null){

    $code = $this->Collection->findById($id);

    $entry = $this->Collection->hide($id);

    // find and delete subs

    if ($entry) {

      $subs = $this->Collection->CollectionSub->find('all',array(

        'fields' => array('id'),

        'conditions' => array(

          'collection_id' => $id

        )

      ));

      if (!empty($subs)) {

        foreach ($subs as $key => $value) {

          $subs[$key]['CollectionSub']['visible'] = false;

        }

        $this->Collection->CollectionSub->saveMany($subs);

      }

      $response = array(

        'response'=>true,

        'message'=>'Collection has been deleted.'

      );  

      $this->UserLog->addLogs('Collection', 'Delete',@$code['Collection']['code']);

    } else {

      $response = array(

        'response'=>false,

        'message'=>'Collection can not be deleted.'

      );  

    } 

    // . end delete subs  

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}