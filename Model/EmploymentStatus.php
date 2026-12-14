<?php
class EmploymentStatus extends AppModel {

	public $hasMany = array(
		'Employee' => array(
			'foreignkey' => 'employmentStatusId'
		)
	);


	public function getAllStatuses($conditions=array()){

		$search = @$conditions['search'];
	
		return "
			SELECT EmploymentStatus.*

			FROM employment_statuses as EmploymentStatus

			WHERE EmploymentStatus.visible = true AND

			(
				EmploymentStatus.name LIKE '%$search%'
			)
		";
	
	  }
	
	  public function countAllStatuses($conditions = array()) {
	
		$search = @$conditions['search'];
	
		return "SELECT count(*) as total FROM (
	
		SELECT EmploymentStatus.*

			FROM employment_statuses as EmploymentStatus

			WHERE EmploymentStatus.visible = true

			AND

			(
				EmploymentStatus.name LIKE '%$search%'
			)
			
		) as EmploymentStatus ";
	
	  }
	
	  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {
	
		$recursive = -1;
	
		// Mandatory to have
	
		$this->useTable = false;
	
		$sql = '';
	
		$sql .= $this->getAllStatuses($extra['extra']['conditions']);
	
		// Adding LIMIT Clause
	
		$sql .= 'LIMIT ';
	
		$sql .= (($page - 1) * $limit) . ', ' . $limit;
	
		$results = $this->query($sql);
	
		return $results;
	
	  }
	
	  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {
	
		$sql = '';
	
		$sql .= $this->countAllStatuses($extra['extra']['conditions']);
	
		$this->recursive = $recursive;
	
		$results = $this->query($sql);
	
		return $results[0][0]['total'];
	
	  }
	

}
