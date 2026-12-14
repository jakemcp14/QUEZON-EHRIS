<div class="modal fade" id="meal-payment-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title">MEAL PAYMENT <label class="pull-right"><i>(BAL. {{ balanceMeal | number:2 }})</i></label></h4>
      </div>
      <div class="modal-body">

        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                  <label> AMOUNT <i class="required">*</i></label>
                  <input type="text" amount class="form-control input-sm" data-validation-engine="validate[required]" ng-model="payAmountMeal">
                </div>    
            </div>


            <div class="col-md-6">
              <div class="form-group">
                  <label> FROM </label>
                  <input type="text" ornumber class="form-control input-sm" disabled ng-model="fromDate">
                </div>    
            </div>
            <div class="col-md-6">
              <div class="form-group">
                  <label> TO </label>
                  <input type="text" class="form-control input-sm" disabled ng-model="toDate">
                </div>    
            </div>

          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min add-payment" ng-click="mealSave()"> SAVE</button>
        </div> 
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->