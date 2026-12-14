<?php
class LaborsController extends AppController {
	
	public $uses = array(

		'User',

		'UserProject',

    'Select',

    'Role',
    
    'Labor',

    'Position'

	);
	
  public $components = array('Paginator', 'RequestHandler');
  
  public function beforeFilter () {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
	public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions
    $conditions = array();

    $conditions['Labor.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }
    
    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Labor.date) = '$search_date'"; 

      $dates['date'] = $search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Labor.date) >= '$start' AND DATE(Labor.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

    }

    $this->paginate = array('Labor' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions),

      'conditions' => $conditions,

    ));

    $tmpData = $this->paginate('Labor');

    $labor = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $labor[] = array(

          'id'              => $datas['Labor']['id'],

          'personnelNumber' => $datas['Labor']['personnelNumber'],

          'full_name'       => $datas['Labor']['firstName'] . ' ' . $datas['Labor']['lastName'],

          'date'            => fdate($datas['Labor']['date'],'m/d/Y'),

          'status'          => $datas['Labor']['status'],

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $labor,

      'paginator' => $this->request->params['paging']['Labor']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

	}

  public function view($id = null) {

    $data = $this->Labor->find('first', array(

      'contain' => array(

        'EmployeePosition' => array(

          'Department',

          'conditions' => array(

            'EmployeePosition.visible' => true  

          )  

        ),        

        'LaborChildren' => array(

          'conditions' => array(

            'LaborChildren.visible' => true  

          )  

        ),

        'LaborPds' => array (

          'conditions' => array(

            'LaborPds.visible' => true  

          )  

        ),   

        'EmployeePerformance'     

      ),

      'conditions' => array(

        'Labor.id' => $id

      )

    ));

    $data['Labor']['date'] = isset($data['Labor']['date']) ? fdate($data['Labor']['date'],'m/d/Y') : null;

    if(!empty($data['LaborChildren'])){

      foreach ($data['LaborChildren'] as $key => $value) {

        $data['LaborChildren'][$key]['birthDate'] = isset($value['birthDate']) ? fdate($value['birthDate'],'m/d/Y') : null;

      }

    }

    $elems = @explode(',',@$data['LaborPds']['elemSchool']);

    $sec   = @explode(',',@$data['LaborPds']['secSchool']);

    $voc   = @explode(',',@$data['LaborPds']['vocCourse']);

    $col   = @explode(',',@$data['LaborPds']['college']);

    $grad  = @explode(',',@$data['LaborPds']['gradStudies']);

    $data['LaborPds'] = array(

      'id'        =>  $data['LaborPds']['id'],

      'extension' => $data['LaborPds']['extension'],

      'employeeId'=>  $data['LaborPds']['laborId'],

      'birthDay'  =>  $data['LaborPds']['birthDay'] == ''? '' : date('m/d/Y',strtotime($data['LaborPds']['birthDay'])),

      'gender'=>$data['LaborPds']['gender'],

      'address'=>propercase($data['LaborPds']['address']),

      'emailAddress'=>$data['LaborPds']['emailAddress'],

      'cellNumber'=>$data['LaborPds']['cellNumber'],

      'telNumber'=>$data['LaborPds']['telNumber'],

      'civilStatus'=>$data['LaborPds']['civilStatus'],

      'numberOfChildren'=>propercase($data['LaborPds']['numberOfChildren']),

      'citizenship'=>propercase($data['LaborPds']['citizenship']),

      'gsis'=>$data['LaborPds']['gsis'],

      'pagIbig'=>$data['LaborPds']['pagIbig'],

      'philHealth'=>$data['LaborPds']['philHealth'],

      'sss'=>$data['LaborPds']['sss'],

      'tin'=>$data['LaborPds']['tin'],

      'zipCode'=>$data['LaborPds']['zipCode'],

      'agencyEmployeeNumber'=>$data['LaborPds']['agencyEmployeeNumber'],

      'spouseName'=>propercase($data['LaborPds']['spouseName']),

      'spouseContact'=>$data['LaborPds']['spouseContact'],

      'spouseOccupation'=>$data['LaborPds']['spouseOccupation'],

      'businessName'=>$data['LaborPds']['businessName'],

      'businessAddress'=>$data['LaborPds']['businessAddress'],

      'fatherName'=>propercase($data['LaborPds']['fatherName']),

      'motherName'=>propercase($data['LaborPds']['motherName']),

      'elems'=> $elems,

      'sec'=> $sec,

      'voc'=> $voc,

      'col'=> $col,

      'grad'=> $grad,

    );

    $response = array(

      'ok'        => true,

      'data'      => $data,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add() { 

    $labor = @$this->request->data['Labor'];  

    $children = @$this->request->data['LaborChildren'];
    
  	$save = $this->Labor->validSave($labor);

    if($save['ok'] == true){

      $laborId = $this->Labor->getLastInsertId();
      
      // save Labor pds data
      if (!empty($this->request->data['LaborPds'])) {

        @$this->request->data['LaborPds']['elemSchool']  = @$this->request->data['LaborPds']['elem']['school'].','.@$this->request->data['LaborPds']['elem']['course'].','.@$this->request->data['LaborPds']['elem']['yearGrad'].','.@$this->request->data['LaborPds']['elem']['highGrade'].','.@$this->request->data['LaborPds']['elem']['attendFrom'].','.@$this->request->data['LaborPds']['elem']['attendTo'].','.@$this->request->data['LaborPds']['elem']['scholar'];
        @$this->request->data['LaborPds']['secSchool']   = @$this->request->data['LaborPds']['sec']['school'].','.@$this->request->data['LaborPds']['sec']['course'].','.@$this->request->data['LaborPds']['sec']['yearGrad'].','.@$this->request->data['LaborPds']['sec']['highGrade'].','.@$this->request->data['LaborPds']['sec']['attendFrom'].','.@$this->request->data['LaborPds']['sec']['attendTo'].','.@$this->request->data['LaborPds']['sec']['scholar'];
        @$this->request->data['LaborPds']['vocCourse']   = @$this->request->data['LaborPds']['voc']['school'].','.@$this->request->data['LaborPds']['voc']['course'].','.@$this->request->data['LaborPds']['voc']['yearGrad'].','.@$this->request->data['LaborPds']['voc']['highGrade'].','.@$this->request->data['LaborPds']['voc']['attendFrom'].','.@$this->request->data['LaborPds']['voc']['attendTo'].','.@$this->request->data['LaborPds']['voc']['scholar'];
        @$this->request->data['LaborPds']['college']     = @$this->request->data['LaborPds']['col']['school'].','.@$this->request->data['LaborPds']['col']['course'].','.@$this->request->data['LaborPds']['col']['yearGrad'].','.@$this->request->data['LaborPds']['col']['highGrade'].','.@$this->request->data['LaborPds']['col']['attendFrom'].','.@$this->request->data['LaborPds']['col']['attendTo'].','.@$this->request->data['LaborPds']['col']['scholar'];
        @$this->request->data['LaborPds']['gradStudies'] = @$this->request->data['LaborPds']['grad']['school'].','.@$this->request->data['LaborPds']['grad']['course'].','.@$this->request->data['LaborPds']['grad']['yearGrad'].','.@$this->request->data['LaborPds']['grad']['highGrade'].','.@$this->request->data['LaborPds']['grad']['attendFrom'].','.@$this->request->data['LaborPds']['grad']['attendTo'].','.@$this->request->data['LaborPds']['grad']['scholar'];

        $this->request->data['LaborPds']['laborId'] = $laborId;

        $this->Labor->LaborPds->save($this->request->data['LaborPds']);

      }

      // save Labor children

      if (!empty($children)) {

        foreach ($children as $key => $data) {

          $children[$key]['laborId'] = $laborId; 

          $children[$key]['birthDate'] = isset($data['birthDate']) ? fdate($data['birthDate'],'Y-m-d') : null;

        }
        
        $this->Labor->LaborChildren->saveMany($children);

      }
    
      $response = array(

        'ok'   => true,

        'data' => $this->request->data,

        'msg' => 'Labor has been save.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Labor', 'Add');

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Labor cannot be saved this time.'

      );      

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

 }
 
  public function edit($id = null) {

	  $laborId = $id;

    $labor = @$this->request->data['Labor'];  

    $children = @$this->request->data['LaborChildren'];

    if (!isset($this->request->query['pds'])) {

    	$save = $this->Labor->validSave($labor);

      if($save['ok'] == true){
    
	      if (!empty($this->request->data['LaborPds'])) {
	        @$this->request->data['LaborPds']['elemSchool']  = @$this->request->data['LaborPds']['elems']['0'].','.@$this->request->data['LaborPds']['elems']['1'].','.@$this->request->data['LaborPds']['elems']['2'].','.@$this->request->data['LaborPds']['elems']['3'].','.@$this->request->data['LaborPds']['elems']['4'].','.@$this->request->data['LaborPds']['elems']['5'].','.@$this->request->data['LaborPds']['elems']['6'];
	        @$this->request->data['LaborPds']['secSchool']   = @$this->request->data['LaborPds']['sec']['0'].','.@$this->request->data['LaborPds']['sec']['1'].','.@$this->request->data['LaborPds']['sec']['2'].','.@$this->request->data['LaborPds']['sec']['3'].','.@$this->request->data['LaborPds']['sec']['4'].','.@$this->request->data['LaborPds']['sec']['5'].','.@$this->request->data['LaborPds']['sec']['6'];
	        @$this->request->data['LaborPds']['vocCourse']   = @$this->request->data['LaborPds']['voc']['0'].','.@$this->request->data['LaborPds']['voc']['1'].','.@$this->request->data['LaborPds']['voc']['2'].','.@$this->request->data['LaborPds']['voc']['3'].','.@$this->request->data['LaborPds']['voc']['4'].','.@$this->request->data['LaborPds']['voc']['5'].','.@$this->request->data['LaborPds']['voc']['6'];
	        @$this->request->data['LaborPds']['college']     = @$this->request->data['LaborPds']['col']['0'].','.@$this->request->data['LaborPds']['col']['1'].','.@$this->request->data['LaborPds']['col']['2'].','.@$this->request->data['LaborPds']['col']['3'].','.@$this->request->data['LaborPds']['col']['4'].','.@$this->request->data['LaborPds']['col']['5'].','.@$this->request->data['LaborPds']['col']['6'];
	        @$this->request->data['LaborPds']['gradStudies'] = @$this->request->data['LaborPds']['grad']['0'].','.@$this->request->data['LaborPds']['grad']['1'].','.@$this->request->data['LaborPds']['grad']['2'].','.@$this->request->data['LaborPds']['grad']['3'].','.@$this->request->data['LaborPds']['grad']['4'].','.@$this->request->data['LaborPds']['grad']['5'].','.@$this->request->data['LaborPds']['grad']['6'];

	        $this->Labor->LaborPds->save($this->request->data['LaborPds']);

	      }

        $this->Labor->LaborChildren->updateAll(

          array('LaborChildren.visible' => 0),

          array('LaborChildren.laborId' => $laborId)

        );
  
        // save Labor children

        if (!empty($children)) {

          foreach ($children as $key => $data) {

            $children[$key]['laborId'] = $laborId; 

            $children[$key]['birthDate'] = isset($data['birthDate']) ? fdate($data['birthDate'],'Y-m-d') : null;

          }
          
          $this->Labor->LaborChildren->saveMany($children);

        }
      
        $response = array(

          'ok'   => true,

          'data' => $this->request->data,

          'msg' => 'Labor has been save.',

        );

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Labor', 'Edit');

      } else {

        $response = array(

          'ok'   => false,

          'msg'  => 'Labor cannot be saved this time.',

        );

      }

    } else {

      $this->Labor->LaborPds->save($this->request->data['LaborPds']);
      
      $response = array(

        'ok'  => false,

        'msg' => 'Labor has been updated.'

      );

    } 

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null) {

    if ($this->Labor->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Labor has been deleted.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Labor', 'Delete');


    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Labor cannot be delete this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}
