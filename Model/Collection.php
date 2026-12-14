<?php
App::uses('AppModel', 'Model');

class Collection extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');
  
  public $belongsTo = array(

    'AccountingBook',

    // 'Account',
    'Member',

    'Category' => array(

      'foreignKey' => 'categoryId'

    ),

    'Loan'

  );
  
  public $hasMany = array(

    'CollectionSub',

    'CollectionLog'

  );

  public function add($entries = array(),$loansub = array()) {

    if (date('Y',strtotime($entries['date'])) == date('Y')) {

      $this->create();

      $save = $this->save($entries);


      if ($save)  { $this->CollectionSub->create(); $subs = $this->CollectionSub->saveMany($loansub); }

      return $entries;

    }    

  }

  public function edit($entries = array(),$loansub = array()) {

    if (date('Y',strtotime($entries['date'])) == date('Y')) {

      $log = $this->CollectionLog->find('first',array(

        'conditions' => array('table_name'=>$entries['table_name'],'table_id'=>$entries['table_id'],'visible'=>true)));

      $entries['id'] = @$log['CollectionLog']['accounting_entry_id'];

      $save = $this->save($entries);

      // for share capital
      if ($entries['table_name'] == 'ShareCapital') {

        $loansub[] = array('account_id' => 2,'debit'=> $entries['amount']);

        $loansub[] = array('account_id' => 164,'credit' => $entries['amount']);

      }  

      if (!is_null($entries['id'])) {

        foreach ($loansub as $key => $value) {

          $id = $this->CollectionSub->find('first',array('conditions'=>array('accounting_entry_id'=>$entries['id'],'account_id'=>$value['account_id'])));

          $loansub[$key]['id'] = $id['CollectionSub']['id'];

        }

      }

      foreach ($loansub as $k => $sub) {

        $loansub[$k]['accounting_entry_id'] = !is_null($entries['id']) ? $entries['id'] : $this->getLastInsertId();

      }

      if ($save) $subs = $this->CollectionSub->saveMany($loansub);  

      if (is_null($entries['id'])) {

        $entries['accounting_entry_id'] = $entries['id'];

        if ($save && $subs) $this->CollectionLog->save($entries);

      }
        
      return $log;

    } 

    return false;  

  }

  public function generateCode(){

    $count = $this->find('count');

    return str_pad($count + 1, 7, "0", STR_PAD_LEFT);

  }
  
  public function get($conditions = array(),$sub_conditions = array(),$find='first') {
  
    $data = $this->find($find,array(

      'contain' => array(

        'CollectionSub' => array('conditions' => $sub_conditions)

      ),

      'conditions' => $conditions

    ));
    
    return @$data;

  }

  public function getAll($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

       Collection.*,

       CollectionSub.total

      FROM

        collections as Collection LEFT JOIN

        (

        SELECT

            CollectionSub.collection_id,

            IFNULL(SUM(IFNULL(CollectionSub.amount,0)),0) as total

          FROM 

            collection_subs as CollectionSub

          WHERE

            CollectionSub.visible = true

          GROUP BY

            CollectionSub.collection_id
            
        )as CollectionSub ON CollectionSub.collection_id = Collection.id

      WHERE

        Collection.visible = true $date AND

        (

          Collection.code LIKE      '%$search%' OR

          Collection.date LIKE      '%$search%' OR

          Collection.amount LIKE    '%$search%' OR

          Collection.name LIKE      '%$search%' 

        )

        GROUP BY 

        Collection.id

        ORDER BY

        Collection.date DESC

        
      ";

  }

  public function countAll($conditions=array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

       count(*) as total

      FROM

        collections as Collection

      WHERE

        Collection.visible = true $date AND

        (

          Collection.code LIKE      '%$search%' OR

          Collection.date LIKE      '%$search%' OR

          Collection.amount LIKE    '%$search%' OR

          Collection.name LIKE      '%$search%' 

        )
        
      ";

  }


  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;



    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAll($extra['extra']['conditions']);



    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);



    return $results;

  }



  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAll($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);



    return $results[0][0]['total'];

  }

}
