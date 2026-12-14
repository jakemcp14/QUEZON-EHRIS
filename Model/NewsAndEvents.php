<?php

class NewsAndEvents extends AppModel {

  public $recursive = -1;

  public $useTable = false;

  public function getAllRecent($conditions = array()) {

    $search = @$conditions['search'];

    $category_id = @$conditions['category_id'];

    $data = $this->query("SELECT * FROM (

      SELECT 

        Post.id as pid,

        Post.PostTitle as posttitle,

        Post.PostImage,

        Category.CategoryName as category,

        Category.id as cid,

        SubCategory.Subcategory as subcategory,

        Post.PostDetails as postdetails,

        Post.PostingDate as postingdate,

        Post.PostUrl as url 

      FROM 

        tblposts as Post LEFT JOIN

        tblcategories as Category ON Category.id = Post.CategoryId LEFT JOIN 

        tblsubcategories as SubCategory ON SubCategory.id = Post.SubCategoryId 

      WHERE 

        Post.Is_Active = 1 $category_id AND

        Post.visible = true AND

        (

          Post.PostTitle LIKE '%$search%'

        )

      ORDER BY 

        Post.id DESC

      LIMIT 10

    ) as Post ");

    return $data;

  }

  public function getAll($conditions = array()) {

    $search = @$conditions['search'];

    $category_id = @$conditions['category_id'];

    return "SELECT * FROM (

      SELECT 

        Post.id as pid,

        Post.PostTitle as posttitle,

        Post.PostImage,

        Category.CategoryName as category,

        Category.id as cid,

        SubCategory.Subcategory as subcategory,

        Post.PostDetails as postdetails,

        Post.PostingDate as postingdate,

        Post.PostUrl as url 

      FROM 

        tblposts as Post LEFT JOIN

        tblcategories as Category ON Category.id = Post.CategoryId LEFT JOIN 

        tblsubcategories as SubCategory ON SubCategory.id = Post.SubCategoryId 

      WHERE 

        Post.Is_Active = 1 $category_id AND

        Post.visible = true AND

        (

          Post.PostTitle LIKE '%$search%'

        )

      ORDER BY 

        Post.id DESC

    ) as Post ";

  }

  public function countALl($conditions = array()) {

    $search = @$conditions['search'];

    $category_id = @$conditions['category_id'];

    return "SELECT count(*) as total FROM (

      SELECT 

        Post.id

      FROM 

        tblposts as Post LEFT JOIN

        tblcategories as Category ON Category.id = Post.CategoryId LEFT JOIN 

        tblsubcategories as SubCategory ON SubCategory.id = Post.SubCategoryId 

      WHERE 

        Post.Is_Active = 1 $category_id AND

        Post.visible = true AND

        (

          Post.PostTitle LIKE '%$search%'

        )

    ) as Post ";

  }
  
  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAll($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countALl($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}