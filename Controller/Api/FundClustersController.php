<?php

App::uses('AppController', 'Controller');


class FundClustersController extends AppController {

  public $components = array('Paginator', 'RequestHandler', );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

 	public function index(){

 		$page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

 		$conditions['FundCluster.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

 		$this->paginate = array('FundCluster'=>array(

 			'conditions' => $conditions,

		   'limit' => 25,

		   'page'  => $page,

		   'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('FundCluster');

    $fundcluster = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $fundcluster[] = array(

          'id'                => $datas['FundCluster']['id'], 

          'name'              => properCase($datas['FundCluster']['name']),

          'date_created'      => date_format(date_create($datas['FundCluster']['created']),"m/d/Y h:i:s")

 				);

      }

    }

 		$response = array(

      'ok' =>   true,  

      'data' => $fundcluster,

      'paginator' => $this->request->params['paging']['FundCluster']

  	);

 		$this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

 	}

 	public function add(){

 		if($this->FundCluster->save($this->request->data['FundCluster'])){

 			$response = array(

	      'ok' =>   true,  

	      'msg' => 'saved',

	      'data' => $this->request->data,

  		);

 		} else {

 			$response = array(

	      'ok' =>   false,  

	      'msg' => 'not saved',

	      'data' => $this->request->data,

  		);

 		}

  	$this->set(array(

   	  'response'=>$response,

    	 '_serialize'=>'response'

  	));

 	}

 	public function view($id = null){

 		$data = $this->FundCluster->find('first', array(

 			'conditions' => array(

 				'FundCluster.id' => $id,

 				'FundCluster.visible' => true,

 			)

 		));

	  $response = array(

      'ok' =>   true,  

      'msg' => 'view',

      'data' => $data,

   	);


 		$this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

  	));

 	}

 	public function edit($id = null){

 		if($this->FundCluster->save($this->request->data['FundCluster'])){

 			$response = array(

        'ok' =>   true,  

        'msg' => 'updated',

        'data' => $this->request->data,

    	);

 		} else {

 			$response = array(

        'ok' =>   false,  

        'msg' => 'not updated',

        'data' => $this->request->data,

    	);

 		}

 		$this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

  	));

 	}

 	public function delete ($id = null) {

    if($this->FundCluster->hide($id)) {

      $response = array(

        'ok' => true, 

        'msg' => 'deleted.',

        'data' => $this->request->data,

      );

    } else {

      $response = array(

        'ok' => false, 

        'msg' => 'not deleted.',

        'data' => $this->request->data,

      );           

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));    

  }

}
