<?php
class Category extends AppModel {

	public $hasMany = array(

		'Employee' => array(

			'foreignKey' => 'catId'

		),

    'CategoryDescription' => array(

      'foreignKey' => 'categoryId'

    ),

	);

  public function getAllCategory($conditions=array()) {

    $condition = @$conditions['condition'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        Category.* 

      FROM

        categories as Category

      WHERE

        Category.visible = true $condition AND

        (Category.name LIKE '%$search%')

      ORDER BY

        Category.id ASC

    ";

  }

  public function countAllCategory($conditions=array()) {

 

    $condition = @$conditions['condition'];

 

    $search = addslashes(@$conditions['search']);

 

    return "SELECT

 

        count(*) as total

 

      FROM

        categories as Category

      WHERE

 

        Category.visible = true $condition AND

 

        (Category.name LIKE '%$search%')

 

 

        ORDER BY

 

        Category.name ASC

 

    ";

 

  }

 

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

 

    $recursive = -1;

 

 

    $this->useTable = false;

 

    $sql = '';

 

    $sql .= $this->getAllCategory($extra['extra']['conditions']);

 

 

    $sql .= 'LIMIT ';

 

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

 

    $result = $this->query($sql);

 

    return $result;

 

  }

 

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

 

    $sql = '';

 

    $sql .= $this->countAllCategory($extra['extra']['conditions']);

 

    $this->recursive = $recursive;

 

    $result = $this->query($sql);

 

    return $result[0][0]['total'];

  }
  
}
