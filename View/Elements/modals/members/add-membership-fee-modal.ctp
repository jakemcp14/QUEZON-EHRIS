<div class="modal fade" id="add-membership-fee-modal">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase">ADD MEMBERSHIP FEE FOR <strong><i>({{ adata.member_name }})</i></strong></h4>
      </div>
        <div class="modal-body">
          <form id="form">  
            <div class="row">  
              <div class="col-md-12">
                <div class="form-group">
                  <label>OR # <i class="required">*</i></label>
                  <input type="text" class="form-control" ng-model="adata.membership_or_number" data-validation-engine="validate[required]">
                </div>
              </div>
              
              <div class="col-md-12">
                <div class="form-group">
                  <label>Membership Fee <i class="required">*</i></label>
                  <input type="text" class="form-control decimal" ng-model="adata.membership_fee" data-validation-engine="validate[required]">
                </div>
              </div>
            </div>
          </form>
        </div>
          <div class="modal-footer">
            <div class="btn-group btn-group-sm pull-right btn-min">
              <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
              <button type="button" class="btn btn-primary btn-sm btn-min save" ng-click="saveMembershipFee(adata)"> SAVE</button>
            </div> 
          </div>
      </div>
    </div>
</div>    