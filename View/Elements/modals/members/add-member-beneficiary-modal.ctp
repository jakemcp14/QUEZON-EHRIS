<div class="modal fade" id="add-member-beneficiary-modal">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class=" fa fa-plus"></i> ADD BENEFICIARY</h4>
      </div>
        
        <div class="modal-body">
          <form id="beneficiary_form">  
            <div class="row">  
              <div class="col-md-6">
                <div class="form-group">
                  <label>FULL NAME <i class="required">*</i></label>
                  <input type="text" class="form-control" ng-model="adata.benefitName" data-validation-engine="validate[required]">
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label>RELATIONSHIP <i class="required">*</i></label>
                  <input type="text" class="form-control" ng-model="adata.benefitRel" data-validation-engine="validate[required]">
                </div>
              </div>
              
            </div>
          </form>
        </div>
          <div class="modal-footer">
            <div class="btn-group btn-group-sm pull-right btn-min">
              <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
              <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveBenefit(adata)"> SAVE</button>
            </div> 
          </div>
      </div>
    </div>
</div>   