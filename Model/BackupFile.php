<?php

App::uses('AppModel', 'Model');

class BackupFile extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $hasMany = array(

    'BackupFileSub' => array(

      'foreignKey' => 'backup_file_id'

    ),

  );

  public function getAllFiles($conditions = array()) {

    $date = $conditions['date'];



    return "SELECT * FROM (SELECT

        Backup.*,

        User.username,

        CONCAT(User.last_name, ' ', User.first_name,'', IFNULL(CONCAT(', ',User.middle_name), '')) as full_name

      FROM

        backup_files as Backup LEFT JOIN

        users as User on User.id = Backup.user_id

      $date

      ORDER BY

        created DESC

      ) as Backup ";

  

  }

  public function countAllFiles($conditions = array()) {

    $date = $conditions['date'];

    return "SELECT

        count(*) as total

      FROM

        backup_files as Backup

      $date  

      ";

  

  }

  

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;



    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllFiles($conditions);



    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);



    return $results;

  }



  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllFiles($conditions);

    $this->recursive = $recursive;

    $results = $this->query($sql);



    return $results[0][0]['total'];

    // return 0;

  }

}

