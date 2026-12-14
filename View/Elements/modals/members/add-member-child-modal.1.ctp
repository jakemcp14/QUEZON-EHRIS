<div class="modal fade" id="add-member-child-modal">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class=" fa fa-plus"></i> ADD {{ !ytm?'DEPENDENT':'BENEFICIARY' }}</h4>
      </div>
        <div class="modal-body">
          <form id="child_form">  
            <div class="row">  
              <div class="col-md-{{ !ytm ? '9':'12' }}">
                <div class="form-group">
                  <label>Name <i class="required">*</i></label>
                  <input type="text" class="form-control" ng-model="adata.childName" data-validation-engine="validate[required]">
                </div>
              </div>
              
              <div class="col-md-3" ng-if="!ytm">
                <div class="form-group">
                  <label>Age </label>
                  <input number type="text" class="form-control" ng-model="adata.childAge">
                </div>
              </div>
              
               <div class="col-md-3" ng-if="!ytm">
                  <div class="form-group">
                    <label><input icheck type="checkbox" class="iCheck" ng-model="adata.childWork"> &nbsp;WORKING</label>                 
                 </div>  
              </div>
            </div>
          </form>
        </div>
          <div class="modal-footer">
            <div class="btn-group btn-group-sm pull-right btn-min">
              <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
              <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveChild(adata)"> SAVE</button>
            </div> 
          </div>
      </div>
    </div>
</div>    