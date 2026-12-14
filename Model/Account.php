<?php
App::uses('AppModel', 'Model');
class Account extends AppModel {

	public $recursive = -1;
	public $actsAs = array('Containable');
	
	public $belongsTo = array(
		'AccountType'
	);
	
	public $hasMany = array(
		'AccountingEntrySub'
	);
	
	public function get($id=null,$code=null) {
	  $data = $this->find('first',array('conditions'=>array('Account.id'=>$id)));
	  
	  return @$data['Account'][$code];
	}

	public function getAllAccount($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        Account.*

      FROM

        accounts as Account 

      WHERE

        Account.visible = true AND

        (

          Account.code LIKE '%$search%' OR

          Account.code2 LIKE '%$search%' OR

          Account.code3 LIKE '%$search%' OR 

          Account.sl_code LIKE '%$search%' OR 

          Account.name LIKE '%$search%' OR 

          CONCAT(Account.code,'-',Account.code2,'-',Account.code3) LIKE '%$search%'

        )

      ORDER BY

        Account.id DESC

    ";

  }

  public function countAllAccount($conditions = array()) {

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        accounts as Account 

      WHERE
      
        Account.visible = true AND

        (

          Account.code LIKE '%$search%' OR

          Account.code2 LIKE '%$search%' OR

          Account.code3 LIKE '%$search%' OR 

          Account.sl_code LIKE '%$search%' OR 

          Account.name LIKE '%$search%' OR 

          CONCAT(Account.code,'-',Account.code2,'-',Account.code3) LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAccount($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAccount($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}
