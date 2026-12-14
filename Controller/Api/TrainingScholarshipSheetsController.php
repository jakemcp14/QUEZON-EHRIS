<?php

class TrainingScholarshipSheetsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'TrainingEvaluationSheet',

    'TrainingEvaluationSheetSub',

    'EmployeeLearning'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(TrainingEvaluationSheet.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingEvaluationSheet.date) >= '$start' AND DATE(TrainingEvaluationSheet.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['type'] = '';

    if (isset($this->request->query['type'])) {

      $type = $this->request->query['type'];

      $conditions['type'] = " AND TrainingEvaluationSheet.type = '$type'"; 

      $conditionsPrint .= '&type='.$type;

    }  

    $this->paginate = array('TrainingEvaluationSheet'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingEvaluationSheet');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['TrainingEvaluationSheet'];

        $off = $sub['PlantillaOffice'];

        $training_recomendation[] = array(

          'id'           => $tmp['id'],

          'reference'    => $tmp['reference'],

          'office'       => $off['name'],

          'name'         => $sub[0]['full_name'],

          'training'     => $tmp['training'],

          'period'       => fdate($tmp['date_from'],'F d - ').''.fdate($tmp['date_to'],'d, Y'),

          'venue'        => $tmp['venue'],

        );

      }

    }
    
    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionsPrint' => $conditionsPrint,

      'data'=>@$training_recomendation,

      'paginator'=>$this->request->params['paging']['TrainingEvaluationSheet']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingScholarshipSheet'];

    $sub = $this->request->data['TrainingScholarshipSheetSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['type'] = 'SES';

    if($this->TrainingEvaluationSheet->save($main)) {

      $id = $this->TrainingEvaluationSheet->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['ltes_id'] = $id;

        }
        
        $this->TrainingEvaluationSheetSub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'Scholarship Evaluation Sheet has beed successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Scholarship Evaluation Sheet', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Scholarship Evaluation Sheet cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingEvaluationSheet->find('first',array(

      'contain' => array(

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true,

          )

        ),

        'TrainingEvaluationSheetSub' => array(

          'conditions' => array(

            'TrainingEvaluationSheetSub.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'TrainingEvaluationSheet.id' => $id,

        'TrainingEvaluationSheet.visible' => true,

      )

    ));

    $data['TrainingEvaluationSheet']['date'] = !is_null($data['TrainingEvaluationSheet']['date'])? date('m/d/Y', strtotime($data['TrainingEvaluationSheet']['date'])):null;

    $data['TrainingScholarshipSheet'] = $data['TrainingEvaluationSheet'];

    $data['TrainingScholarshipSheetSub'] = $data['TrainingEvaluationSheetSub'];

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['TrainingScholarshipSheet'];

    $sub = $this->request->data['TrainingScholarshipSheetSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['type'] = 'SES';

    if($this->TrainingEvaluationSheet->save($main)) {

      $this->TrainingEvaluationSheetSub->updateAll(

        array('TrainingEvaluationSheetSub.visible' => 0),

        array('TrainingEvaluationSheetSub.ltes_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['ltes_id'] = $id;

        }
        
        $this->TrainingEvaluationSheetSub->saveMany($sub);

      } 

      $response = array(

        'ok'  =>true,

        'msg' =>'Scholarship Evaluation Sheet has been successfully Updated..',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Scholarship Evaluation Sheet', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'Scholarship Evaluation Sheet cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingEvaluationSheet->findById($id);

    if($this->TrainingEvaluationSheet->hide($id)){

      $this->TrainingEvaluationSheetSub->updateAll(

        array('TrainingEvaluationSheetSub.visible' => 0),

        array('TrainingEvaluationSheetSub.ltes_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Scholarship Evaluation Sheet has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Scholarship Evaluation Sheet', 'Delete',$main['TrainingEvaluationSheet']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Scholarship Evaluation Sheet cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

