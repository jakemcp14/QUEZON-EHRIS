<div class="modal fade" id="advances-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD {{ type }}</h4>
      </div>
      <div class="modal-body">

        <form id="advance_form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                  <label>AMOUNT<i class="required">*</i></label>
                  <input type="text" decimal = "true" class="form-control" autocomplete="off" data-validation-engine="validate[required]" ng-model="advance.amount">
                </div>    
            </div>

            <div class="col-md-6">
              <div class="form-group">
                  <label>DATE<i class="required">*</i></label>
                  <input type="text" class="form-control datepicker" autocomplete="off" data-validation-engine="validate[required]" ng-model="advance.date">
                </div>    
            </div>

            <div class="col-md-6">
              <div class="form-group">
                  <label>PAY AMOUNT{{ type=='cash advance'? '/DEDUCTION/PAYROLL':''}}<i class="required">*</i></label>
                  <input type="text" decimal = "true" autocomplete="off" class="form-control" data-validation-engine="validate[required]" ng-model="advance.payAmount">
                </div>    
            </div>
            <div class="col-md-6">
              <div class="form-group">
                  <label>PERIOD </label>
                  <input type="text" class="form-control" autocomplete="off" disabled ng-model="advance.date_range">
                </div>    
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min add-payment" ng-click="saveAdvances(advance)"> SAVE</button>
        </div> 
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->