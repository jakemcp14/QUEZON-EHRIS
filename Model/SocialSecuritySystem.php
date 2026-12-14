<?php
class SocialSecuritySystem extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function get_sss_deduction($rate=0) {

    $rate = floatval($rate);

    $sss = $this->find('first', array(
      'conditions' => array(
        'SocialSecuritySystem.visible' => 1,
        'SocialSecuritySystem.salaryRange1 <=' => $rate,
        'SocialSecuritySystem.salaryRange2 >=' => $rate,
      ),
      'order' => array('SocialSecuritySystem.salaryRange1 DESC'),
      'recursive' => -1
    ));

    if (empty($sss) || empty($sss['SocialSecuritySystem'])) {
      return 0;
    }

    return (float)($sss['SocialSecuritySystem']['ee_regular']) + (float)($sss['SocialSecuritySystem']['ee_mandatory']);

  }


  public function get_ee_regular($rate=0) {

    $sss = $this->find('all',array(

      'conditions' => array(

        'visible' => 1

      )

    ));

    // SocialSecuritySystem from database

    $share = 0;
    
    if(!empty($sss)){

      foreach($sss as $i => $data){

        $sssData = $data['SocialSecuritySystem'];

        if ((float)($rate) >= (float)($sssData['salaryRange1']) && (float)($rate) <= (float)($sssData['salaryRange2'])) {

          $share = (float)($sssData['ee_regular']);

        }

      }

    }

    return $share;

  }  

  public function get_ee_mandatory($rate=0) {

    $sss = $this->find('all',array(

      'conditions' => array(

        'visible' => 1

      )

    ));

    // SocialSecuritySystem from database

    $share = 0;
    
    if(!empty($sss)){

      foreach($sss as $i => $data){

        $sssData = $data['SocialSecuritySystem'];

        if ((float)($rate) >= (float)($sssData['salaryRange1']) && (float)($rate) <= (float)($sssData['salaryRange2'])) {

          $share = (float)($sssData['ee_mandatory']);

        }

      }

    }

    return $share;

  }

  public function get_er_regular($rate=0) {

    $sss = $this->find('all',array(

      'conditions' => array(

        'visible' => 1

      )

    ));

    // SocialSecuritySystem from database

    $share = 0;
    
    if(!empty($sss)){

      foreach($sss as $i => $data){

        $sssData = $data['SocialSecuritySystem'];

        if ((float)($rate) >= (float)($sssData['salaryRange1']) && (float)($rate) <= (float)($sssData['salaryRange2'])) {

          $share = (float)($sssData['er_regular']);

        }

      }

    }

    return $share;

  }  

  public function get_er_mandatory($rate=0) {

    $sss = $this->find('all',array(

      'conditions' => array(

        'visible' => 1

      )

    ));

    // SocialSecuritySystem from database

    $share = 0;
    
    if(!empty($sss)){

      foreach($sss as $i => $data){

        $sssData = $data['SocialSecuritySystem'];

        if ((float)($rate) >= (float)($sssData['salaryRange1']) && (float)($rate) <= (float)($sssData['salaryRange2'])) {

          $share = (float)($sssData['er_mandatory']);

        }

      }

    }

    return $share;

  }

  public function get_er_employee($rate=0) {

    $sss = $this->find('all',array(

      'conditions' => array(

        'visible' => 1

      )

    ));

    // SocialSecuritySystem from database

    $share = 0;
    
    if(!empty($sss)){

      foreach($sss as $i => $data){

        $sssData = $data['SocialSecuritySystem'];

        if ((float)($rate) >= (float)($sssData['salaryRange1']) && (float)($rate) <= (float)($sssData['salaryRange2'])) {

          $share = (float)($sssData['er_employee']);

        }

      }

    }

    return $share;

  }  

  public function getAllSss($conditions=array()){

    $date = isset($conditions['date']) ? $conditions['date']: '';

    $search = isset($conditions['search']) ? $conditions['search']: '';

    return "SELECT

        SocialSecuritySystem.*

      FROM

        social_security_systems as SocialSecuritySystem

      WHERE

        SocialSecuritySystem.visible = true 
        
    ";

  }

  public function countAllSss($conditions = array()) {

    
    $date = isset($conditions['date']) ? $conditions['date']: '';

    $search = isset($conditions['search']) ? $conditions['search']: '';

    return "SELECT

        count(*) as total

       FROM

        social_security_systems as SocialSecuritySystem

      WHERE

        SocialSecuritySystem.visible = true 

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllSss($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllSss($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}
