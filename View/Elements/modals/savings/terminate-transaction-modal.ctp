<div class="modal fade" id="terminate-transaction-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-plus"></i> TERMINATE</h4>
      </div>

      <form id="add-form">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>CDV #<i class="required">*</i></label>
                <input type="text" ornumber class="form-control" data-validation-engine="validate[required]" ng-model="newSavingSub.code">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label>AMOUNT <i class="required">*</i></label>
                <input disabled type="text" class="form-control decimal" data-validation-engine="validate[required]" ng-model="newSavingSub.amount">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label>INTEREST <i class="required">*</i></label>
                <input disabled type="text" class="form-control decimal" data-validation-engine="validate[required]" ng-model="newSavingSub.interest">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" data-validation-engine="validate[required]" ng-model="newSavingSub.date">
              </div>
            </div>

          </div> <!-- /. end row -->
        </div>
      </form>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveTerminate(newSavingSub)"> SAVE</button>
        </div> 
      </div>
    </div><!-- /.modal-content -->
  </div>
</div>
