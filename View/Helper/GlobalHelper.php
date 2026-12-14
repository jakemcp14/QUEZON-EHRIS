<?php
App::uses('Helper', 'View');
App::uses('SessionHelper', 'View/Helper');
class GlobalHelper extends Helper {

	public $components = array('Session');
	  
    public function Settings($setting){
        $this->Setting = ClassRegistry::init('Setting');
        $data = $this->Setting->find('first', array(
			'conditions'=>array(
				'Setting.code'=>$setting
			)
		));
        if(count($data) > 0) {
            return $data['Setting']['value'];
        }
        else { return null; }
    }
	
   public function BranchSettings($setting){
      $this->Branch = ClassRegistry::init('Branch'); 
      $this->Setting = ClassRegistry::init('Setting'); 
      $this->BranchSetting = ClassRegistry::init('BranchSetting'); 
      $id = $this->Setting->find('first',array('conditions'=>array('code'=>$setting)));
      $data = $this->BranchSetting->find('first',array(
        'conditions'=>array(
          'BranchSetting.branchId' => $this->Branch->checkBranch('id'),
          'BranchSetting.settingId' => $id['Setting']['id']          
        )));

      if(count($data) > 0) {
            return $data['BranchSetting']['value'];
        }
        else { return null; }
   }

	public function Member($id, $field = null){
		$this->Member = ClassRegistry::init('Member');
		$data = $this->Member->findById($id);
		
		if(count($data) > 0) {
			return $field == null? $data['Member']:$data['Member'][$field];
		} else { return null; }
	}

  public function TotalArr($arrs = array(), $field){
    $total = 0;
    foreach($arrs as $arr){
      $total += $arr[$field];
    }
    return $total;
  }

}