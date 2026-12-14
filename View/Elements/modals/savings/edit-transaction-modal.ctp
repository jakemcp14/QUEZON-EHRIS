<div class="modal fade" id="edit-transaction-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-pencil"></i> EDIT TRANSACTION <label class="pull-right"><i>(BAL. {{ data.Savings.balance | number:2 }})</i></label></h4>
      </div>

      <form id="edit_form">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>TRANSACTION <i class="required">*</i></label>
                  <select disabled class="form-control uppercase" ng-model="editSavingSub.type" ng-options="opt.id as opt.value for opt in bool_regular" data-validation-engine="validate[required]" ng-change="changeCode(editSavingSub.type)">
                    <option value=""></option>
                  </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label>{{ code }}<i class="required">*</i></label>
                <input type="text" ornumber class="form-control" data-validation-engine="validate[required]" ng-model="editSavingSub.code">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label>AMOUNT <i class="required">*</i></label>
                <input type="text" class="form-control decimal" data-validation-engine="validate[required]" ng-model="editSavingSub.amount">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" data-validation-engine="validate[required]" ng-model="editSavingSub.date">
              </div>
            </div>

          </div> <!-- /. end row -->
        </div>
      </form>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" id="editTransaction" ng-click="updateTransaction(editSavingSub)"> SAVE</button>
        </div> 
      </div>
    </div><!-- /.modal-content -->
  </div>
</div>
