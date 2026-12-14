<?php

class Tblsubcategory extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Tblcategory' => array(

      'foreignKey' => 'CategoryId'

    )

  );

  public function getAllCategory($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Tblsubcategory.*,

        Tblcategory.CategoryName

      FROM

        tblsubcategories as Tblsubcategory LEFT JOIN

        tblcategories as Tblcategory ON Tblsubcategory.CategoryId = Tblcategory.id

      WHERE

        Tblsubcategory.visible = true $date AND

        Tblcategory.visible = true AND

        (

          Tblsubcategory.Subcategory LIKE '%$search%' OR

          Tblsubcategory.SubCatDescription LIKE '%$search%' OR

          Tblcategory.CategoryName LIKE '%$search%'

        )

      ORDER BY

        Tblsubcategory.id DESC

    ";

  }

  public function countAllCategory($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        tblsubcategories as Tblsubcategory LEFT JOIN

        tblcategories as Tblcategory ON Tblsubcategory.CategoryId = Tblcategory.id

      WHERE

        Tblsubcategory.visible = true $date AND

        Tblcategory.visible = true AND

        (

          Tblsubcategory.Subcategory LIKE '%$search%' OR

          Tblsubcategory.SubCatDescription LIKE '%$search%' OR

          Tblcategory.CategoryName LIKE '%$search%'

        )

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