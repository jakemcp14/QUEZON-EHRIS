<div class="modal fade" id="add-loans-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">LOAN PAYMENT</h4>
      </div>
      <div class="modal-body">
        
        <form id="add-loans-form">
        <div class="row">

          <div class="col-md-6">
            <div class="form-group">
                <label>PRINCIPAL <i class="required">*</i></label>
                <input type="text" class="form-control input-sm decimal" data-validation-engine="validate[required]" ng-model="principal">
              </div>    
          </div>
          
          <div class="col-md-6">
             <div class="form-group">
                <label>INTEREST <i class="required">*</i></label>
                <input type="text" class="form-control input-sm decimal" data-validation-engine="validate[required]" ng-model="interest">
              </div>    
          </div>
          <div class="col-md-6">
            <div class="form-group">
                <label>PENALTY <i class="required">*</i></label>
                <input type="text" ng-init="penalty=0" class="form-control input-sm decimal" data-validation-engine="validate[required]" ng-model="penalty">
              </div>    
          </div>
        
        </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min add-payment" ng-click="saveLoans(principal)"> OK</button>
        </div> 
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->