<?php

class Tblpost extends AppModel {

  public $recursive = -1;

  public $belongsTo = array(

    'Tblcategories' => array(

      'foreignKey' => 'CategoryId'

    ),

    'Tblsubcategories' => array(

      'foreignKey' => 'SubCategoryId'

    )

  );

  public $hasMany = array(

    'Tblcomments' => array(

      'foreignKey' => 'postId'

    ),

  );

  public function getAllPost($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        Post.*,

        Category.CategoryName as category,

        SubCategory.Subcategory as sub_category

      FROM

        tblposts as Post LEFT JOIN

        tblcategories as Category ON Post.CategoryId = Category.id LEFT JOIN

        tblsubcategories as SubCategory ON Post.SubCategoryId = SubCategory.id 

      WHERE

        Post.visible = true $date AND

        Category.visible = true AND

        SubCategory.visible = true AND

        (

          Post.PostTitle LIKE '%$search%' OR

          Category.CategoryName LIKE '%$search%' OR

          SubCategory.Subcategory LIKE '%$search%'

        )

      ORDER BY

        Post.id DESC

    ";

  }

  public function countAllPost($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        tblposts as Post LEFT JOIN

        tblcategories as Category ON Post.CategoryId = Category.id LEFT JOIN

        tblsubcategories as SubCategory ON Post.SubCategoryId = SubCategory.id 

      WHERE

        Post.visible = true $date AND

        Category.visible = true AND

        SubCategory.visible = true AND

        (

          Post.PostTitle LIKE '%$search%' OR

          Category.CategoryName LIKE '%$search%' OR

          SubCategory.Subcategory LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPost($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPost($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}