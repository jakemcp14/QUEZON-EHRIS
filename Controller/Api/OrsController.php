<?php

App::uses('AppController', 'Controller');

class OrsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Loan',

    'Ors', 

    'AccountingBook',

    'UserLog',

    'Session',

    'Department',

    'Account'

  );

  public function index() {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Ors.date = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND Ors.date >= '$start' AND Ors.date <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Ors'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Ors');

    // transform accounting entry data

    $entries = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $k => $entry) {

        $ent = $entry['Ors'];

        $explanation = ucwords(mb_strtolower(is_null($ent['name']) ? $ent['explanation'] : $ent['explanation'] . ' - ' . $ent['name']));

        if($ent['type_of_remmitance'] == 'SALARY'){

          $type_of_remmitance = $ent['type_of_remmitance'].' - '.$ent['cutoff'];

        }else{

          $type_of_remmitance = $ent['type_of_remmitance'];

        }
        
        $entries[] = array(

          'id'          => $ent['id'],

          'code'        => $ent['code'],

          'pay_code'    => @$entry['PayrollGeneration']['code'],

          'name'        => $ent['name'],

          'transaction' => $ent['transaction'],

          'type_of_remmitance' => $type_of_remmitance,

          'explanation' => $explanation,

          'amount'      => floatval($ent['amount']),

          'date'        => fdate($ent['date'],'m/d/Y'),

        );

      }

    }

    $response = array(

      'ok'       => true,

      'data'     => $entries,

      'conditionsPrint' => $conditionsPrint,

      'paginator'  => $this->request->params['paging']['Ors']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {

    $data = array();

    $data = $this->Ors->find('first', array(

      'contain' => array(

        'PayrollRequest' => array(  

          'conditions' => array(

            'PayrollRequest.visible' => true

          )

        ),

        'PayrollRecord' => array(

          'PayrollRecordSub' => array(

            'PayrollRecordDeduction' => array(

              'conditions' => array(

                'PayrollRecordDeduction.visible' => true

              ),

            ),
            
            'Employee' => array(

              'PlantillaOffice' => array(

                'conditions' => array(

                  'PlantillaOffice.visible' => true

                ),

              ),
          
              'BankAccount' => array(

                'conditions' => array(

                  'BankAccount.visible' => true

                ),

              ),

            ),

            'conditions' => array(

              'PayrollRecordSub.visible' => true

            ),

          ),

        ), 

      ),

      'conditions'    => array(

        'Ors.id'       => $id,

        'Ors.visible'  => true

      )

    ));

    $data['Ors']['date'] = !is_null($data['Ors']['date'])? date('m/d/Y', strtotime($data['Ors']['date'])):null;

    $total = array();

    $data['PayrollRecord']['tardiness'] = 0;

    if(!empty($data['PayrollRecord']['PayrollRecordSub'])){

      $total['tax'] = 0;

      $total['gsis'] = 0;

      $total['pag_ibig'] = 0;

      $total['philhealth'] = 0;

      $total['Totalgsis_policy_loan'] = 0;

      $total['Totalgsis_gfal'] = 0;

      $total['Totalgsis_conso_loan'] = 0;

      $total['Totalgsis_cl_el'] = 0;

      $total['Totalgsis_eal'] = 0;

      $total['Totalgsis_mpl'] = 0;

      $total['Totalpagibig_mpl'] = 0;

      $total['Totalpagibig_two'] = 0;

      $total['Totalprovident_loan'] = 0;

      $total['Totalprovident_fund'] = 0;

      $total['Totalicabea_loan'] = 0;

      $total['Totaldeduction'] = 0;

      $total['Totalnet_income'] = 0;
      
      $total['Totalgsis_cl']= 0;
      
      $total['Totalicabea_mdues'] = 0;
      
      $total['Totalload_disallowance'] = 0;
      
      $total['Totalinsular_life'] = 0;

      $total['lbp_salary_loan']= 0;
      
      $total['firstweek'] = 0;

      $total['secondweek'] = 0;

      foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $value) {

        $gsis_policy_loan = 0;

        $gsis_gfal = 0;

        $gsis_conso_loan = 0;

        $gsis_cl_el = 0;

        $gsis_eal = 0;

        $gsis_mpl = 0;

        $lbp_salary_loan = 0;
        
        $pagibig_mpl = 0;

        $pagibig_two = 0;

        $provident_loan = 0;

        $provident_fund = 0;

        $icabea_loan = 0;

        $gsis_cl = 0;

        $icabea_mdues = 0;

        $load_disallowance = 0;

        $insular_life = 0;

        if(!empty($value['PayrollRecordDeduction'])){

          foreach ($value['PayrollRecordDeduction'] as $keys => $values) {

            if($values['loan']){

              $loanData = $this->Loan->findById($values['loan_id']);

              if(@$loanData['Loan']['loan_type_id'] == 65){

                $gsis_policy_loan += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 71){

                $gsis_gfal += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 66){

                $gsis_conso_loan += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 67){

                $gsis_cl_el += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 68){

                $gsis_eal += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 72){

                $gsis_mpl += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 69){

                $pagibig_mpl += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 70){

                $provident_loan += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 76){

                $lbp_salary_loan += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 77){

                $gsis_cl += $values['amount'];

              }else if(@$loanData['Loan']['loan_type_id'] == 75){

                $icabea_loan += $values['amount'];

              }

            }

            if(!is_null(@$values['type_id'])){
              
              if($values['type_id'] == 4){

                $insular_life += $values['amount'];

              }

            }

            if(!is_null(@$values['type_id'])){
              
              if($values['type_id'] == 5){

                $pagibig_two += $values['amount'];

              }

            }
            
            if(!is_null(@$values['type_id'])){
              
              if($values['type_id'] == 8){

                $provident_fund += $values['amount'];

              }

            }

            if(!is_null(@$values['type_id'])){
              
              if($values['type_id'] == 9){

                $icabea_mdues += $values['amount'];

              }

            }

            if(!is_null(@$values['type_id'])){
              
              if($values['type_id'] == 13){

                $load_disallowance += $values['amount'];

              }

            }

          }

        }

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_policy_loan'] = $gsis_policy_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_gfal'] = $gsis_gfal;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_conso_loan'] = $gsis_conso_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_cl_el'] = $gsis_cl_el;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_eal'] = $gsis_eal;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_mpl'] = $gsis_mpl;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['pagibig_mpl'] = $pagibig_mpl;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['pagibig_two'] = $pagibig_two;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['provident_loan'] = $provident_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['provident_fund'] = $provident_fund;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['icabea_loan'] = $icabea_loan;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['gsis_cl'] = $gsis_cl;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['icabea_mdues'] = $icabea_mdues;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['load_disallowance'] = $load_disallowance;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['insular_life'] = $insular_life;

        $first = $value['net_income'] / 2;

        $first = round($first,2);

        $second = floatval($value['net_income'] - $first);

        $second = round($second,2);

        $data['PayrollRecord']['PayrollRecordSub'][$key]['first'] = $first;

        $data['PayrollRecord']['PayrollRecordSub'][$key]['second'] = $second;

        //for total

        $total['tax'] += floatval($value['tax']);

        $total['gsis'] += floatval($value['gsis']);

        $total['pag_ibig'] += floatval($value['pag_ibig']);

        $total['philhealth'] += floatval($value['philhealth']);

        $total['Totalgsis_policy_loan'] += floatval($gsis_policy_loan);

        $total['Totalgsis_gfal'] += floatval($gsis_gfal);

        $total['Totalgsis_conso_loan'] += floatval($gsis_conso_loan);

        $total['Totalgsis_cl_el'] += floatval($gsis_cl_el);

        $total['Totalgsis_eal'] += floatval($gsis_eal);

        $total['Totalgsis_mpl'] += floatval($gsis_mpl);

        $total['Totalpagibig_mpl'] += floatval($pagibig_mpl);

        $total['Totalpagibig_two'] += floatval($pagibig_two);

        $total['Totalgsis_cl'] += floatval($gsis_cl);

        $total['lbp_salary_loan'] += floatval($lbp_salary_loan);

        $total['Totalprovident_loan'] += floatval($provident_loan);

        $total['Totalprovident_fund'] += floatval($provident_fund);

        $total['Totalicabea_loan'] += floatval($icabea_loan);

        $total['Totalicabea_mdues'] += floatval($icabea_mdues);

        $total['Totalload_disallowance'] += floatval($load_disallowance);

        $total['Totalinsular_life'] += floatval($insular_life);

        $total['Totaldeduction'] += floatval($value['deduction']);

        $total['Totalnet_income'] += floatval($value['net_income']);

        $total['firstweek'] += (float)($first);

        $total['secondweek'] += (float)($second);

      }

    }

    $response = array(

      'ok'    => true,

      'total' => $total,

      'msg'   => 'view',

      'data'  => $data,

    );

    $this->set(array(

      'response'    => $response,

      '_serialize'  => 'response'

    ));

    return $response;

  }

  public function add() {

    $entry = $this->request->data['Ors'];

    $curr_user = $this->Session->read('Auth.User.id');

    $entry['user_id'] = $curr_user;
    
    $entry['date'] = fdate($entry['date'],'Y-m-d');

    if ($this->Ors->save($entry)){

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Obligation Request and Status', 'Add',$entry['code']); 

      $response = array(

        'ok'   => true,

        'msg'  => 'Obligation Request and Status has been successfully saved.',

        'data' => $this->request->data

      );

    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Obligation Request and Status cannot be save this time.',

        'data' => $this->request->data

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function edit($id = null){

    $entry = $this->request->data['Ors'];

    $entry['date'] = fdate($entry['date'],'Y-m-d');

    if ($this->Ors->save($entry)){
      $response = array(

        'ok'   => true,

        'msg'  => 'Obligation Request and Status has been successfully updated.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Obligation Request and Status', 'Edit',$entry['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Obligation Request and Status cannot be updated this time',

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

    $datax = $this->Ors->findById($id);

    $entry = $this->Ors->hide($id);

    if ($entry) {

      $response = array(

        'response'=>true,

        'message'=>'Obligation Request and Status has been deleted.'

      );  

      $this->UserLog->addLogs('Obligation Request and Status', 'Delete', $datax['Ors']['code']);

    } else {

      $response = array(

        'response' => false,

        'message' => 'Obligation Request and Status can not be deleted.'

      );  

    } 

    // . end delete subs  

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}