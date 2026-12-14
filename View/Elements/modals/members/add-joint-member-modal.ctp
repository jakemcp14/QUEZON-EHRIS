<div class="modal fade" id="add-joint-member-modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class=" fa fa-plus"></i> ADD MEMBER</h4>
      </div>
        <div class="modal-body">
          <form id="sub_form">  
            <div class="row">  
              <div class="col-md-12">
			          <div class="form-group">
			            <label><input icheck type="checkbox" class="iCheck" ng-model="adata.selected" ng-init="adata.selected = true"> &nbsp; {{ adata.selected ? 'MEMBER':'NON-MEMBER' }} <i class="required">*</i> 
                    </label>

                    <select ng-if="adata.selected" selectize class="uppercase" data-validation-engine="validate[required]" ng-options="member.value for member in members" ng-model="adata.member">
                      <option value="">Select Member</option>
                    </select>
                          
			          </div>    
			        </div>
			        
			        <div ng-if="!adata.selected">
			          
  			        <div class="col-md-4">
                  <div class="form-group">
                    <label>LAST NAME <i class="required">*</i></label>
                    <input type="text" class="form-control" ng-model="adata.member.lastName" data-validation-engine="validate[required]">
                  </div>    
                </div>
                
                <div class="col-md-4">
                  <div class="form-group">
                    <label>FIRST NAME <i class="required">*</i></label>
                    <input type="text" class="form-control" ng-model="adata.member.firstName" data-validation-engine="validate[required]">
                  </div>    
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label>GENDER <i class="required">*</i></label>
                    <select class="form-control" ng-model="adata.member.gender" data-validation-engine="validate[required]">
                      <option value="">Select Gender</option>
                      <option value="Male">Male</option>
                      <option value="Female">Female</option>
                    </select>
                  </div>    
                </div>
  
                 <div class="col-md-3">
                  <div class="form-group">
                    <label>CONTACT NO <i class="required">*</i></label>
                    <input type="text" class="form-control" ng-model="adata.member.contactNo" data-validation-engine="validate[required]">
                  </div>    
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label>ADDRESS <i class="required">*</i></label>
                    <input type="text" class="form-control" ng-model="adata.member.address" data-validation-engine="validate[required]">
                  </div>    
                </div>
                
                <div class="col-md-3">
                  <div class="form-group">
                    <label>CATEGORIES <i class="required">*</i></label>
                    <select class="form-control uppercase" ng-model="adata.member.memberCategoryId" ng-options="opt.id as opt.value for opt in categories | filter: {value: '!deceased'}" data-validation-engine="validate[required]">
                      <option value=""></option>
                    </select>
                  </div>    
                </div>
              
            </div>
          </form>
        </div>
          <div class="modal-footer">
            <div class="btn-group btn-group-sm pull-right btn-min">
              <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
              <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveMember(adata)"> OK</button>
            </div> 
          </div>
      </div>
    </div>
</div>    