<?php

class Tblcomment extends AppModel {

  public $recursive = -1;

  public function getAllComment($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $status = @$conditions['status'];

    return "

      SELECT

        Tblcomment.*,

        Tblpost.PostTitle as post

      FROM

        tblcomments as Tblcomment LEFT JOIN

        tblposts as Tblpost ON Tblpost.id = Tblcomment.postId

      WHERE

        Tblcomment.visible = true $date $status AND

        Tblpost.visible = true AND

        (

          Tblcomment.name LIKE '%$search%' OR

          Tblcomment.email LIKE '%$search%' OR

          Tblcomment.comment LIKE '%$search%' OR

          Tblpost.PostTitle LIKE '%$search%'

        )

      ORDER BY

        Tblcomment.id DESC

    ";

  }

  public function countAllComment($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $status = @$conditions['status'];

    return "

      SELECT

        count(*) as total

      FROM

        tblcomments as Tblcomment LEFT JOIN

        tblposts as Tblpost ON Tblpost.id = Tblcomment.postId

      WHERE

        Tblcomment.visible = true $date $status AND

        Tblpost.visible = true AND

        (

          Tblcomment.name LIKE '%$search%' OR

          Tblcomment.email LIKE '%$search%' OR

          Tblcomment.comment LIKE '%$search%' OR

          Tblpost.PostTitle LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllComment($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllComment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}