<div class="modal fade" id="vale-paymenbt-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">VALE PAYMENT <label class="pull-right"><i>(BAL. {{ vales_temp.balanceVale | number:2 }})</i></label></h4>
      </div>
      <div class="modal-body">

      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
                <label>AMOUNT</label>
                <input type="text" disabled class="form-control input-sm" ng-model="vales_temp.amount">
              </div>    
          </div>
          <div class="col-md-6">
            <div class="form-group">
                <label>PAY AMOUNT<i class="required">*</i></label>
                <input type="text" amount class="form-control input-sm" data-validation-engine="validate[required]" ng-model="vales_temp.payAmountVale">
              </div>    
          </div>
          <div class="col-md-6">
            <div class="form-group">
                <label>Project</label>
                <input type="text" class="form-control input-sm" disabled ng-model="vales_temp.projectName">
              </div>    
          </div>

          <div class="col-md-6">
            <div class="form-group">
                <label>From </label>
                <input type="text" ornumber class="form-control input-sm" disabled ng-model="vales_temp.fromDate">
              </div>    
          </div>
          <div class="col-md-6">
            <div class="form-group">
                <label>To </label>
                <input type="text" class="form-control input-sm" disabled ng-model="vales_temp.toDate">
              </div>    
          </div>

        </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min add-payment" ng-click="valeSave(vales_temp)"> SAVE</button>
        </div> 
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->