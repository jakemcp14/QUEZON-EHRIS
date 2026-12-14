<?php
require_once('../config.php');
Class People extends DBConnection {
	private $settings;
	public function __construct(){
		global $_settings;
		$this->settings = $_settings;
		parent::__construct();
	}
	public function __destruct(){
		parent::__destruct();
	}
	public function save_people(){
		extract($_POST);
		$data = '';
		foreach($_POST as $k => $v){
			if($k != 'id'){
				if(!empty($data)) $data .=" , ";
				$data .= " {$k} = '{$v}' ";
			}
		}
	
			$chk = $this->conn->query("SELECT * FROM reservations where person_id = '$email' and id != $id")->num_rows;
			if($chk > 0){
				return 3;
			}else{
				if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
					$fname = 'uploads/'.strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
					$move = move_uploaded_file($_FILES['img']['tmp_name'],'../'. $fname);
					$data .=" , image_path = '{$fname}' ";
					
				}
				$qry = $this->conn->query("UPDATE reservations set $data where id = {$id}");
				if($qry){
					$this->settings->set_flashdata('success','Travel successfully updated.');
					return 1;
				}else{
					return "INSERT INTO reservations set {$data}";
				}
			}
			
		
	}
	public function delete_people(){
		extract($_POST);
		$qry = $this->conn->query(" UPDATE `reservations` SET `verify` = '1' where res_id = $id");
		if($qry){
			$this->settings->set_flashdata('success','Travel successfully verified.');
			return 1;

	
			
		}else{
			return false;
		}
	}
	public function unverify(){
		extract($_POST);
		$qry = $this->conn->query(" UPDATE `reservations` SET `verify` = '0' where res_id = $id");
		if($qry){
			$this->settings->set_flashdata('success','Travel successfully unverified.');
			return 1;
		}else{
			return false;
		}
	}
	
}


$people = new people();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$sysset = new SystemSettings();
switch ($action) {
	case 'save':
		echo $people->save_people();
	break;
	case 'delete':
		echo $people->delete_people();
	break;
	case 'unverify':
		echo $people->unverify();
	break;
	default:
		// echo $sysset->index();
		break;
}