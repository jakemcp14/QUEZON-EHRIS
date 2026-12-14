<!-- add accounting entry sub -->
<div class="modal fade" id="new-entry-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD ACCOUNTING ENTRY</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label>Account  <i class="required">*</i></label>
              <select selectize class="uppercase" id="account-id" ng-model="aentry.account_id" ng-options="opt.id as opt.value for opt in accounts">
                <option value="">--Select--</option>
              </select>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label>Debit  <i class="required">*</i></label>
              <input amount type="text" class="form-control" data-type="decimal" ng-model="aentry.debit">
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label>Credit <i class="required">*</i></label>
              <input amount type="text" class="form-control" data-type="decimal" ng-model="aentry.credit">
            </div>
          </div>
            
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="addEntry()"> ADD</button>
        </div> 
      </div>
    </div>
  </div>
</div>