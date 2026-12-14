<div class="modal fade" id="edit-memo-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="form">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
          <h4 class="modal-title"> MEMO </h4>
        </div>
        <div class="modal-body">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE <i class="required">*</i></label>
              <input type="text" disabled class="form-control" ng-model="data.EmployeePerformance.code" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.EmployeePerformance.date" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-6" >
            <div class="form-group">          
              <label class="uppercase"> STAFF <i class="required">*</i></label>
              <select selectize id="select-id" ng-model="data.EmployeePerformance.employee_id" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]"></select>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> MEMO <i class="required">*</i></label>
              <textarea class="form-control"  ng-model="data.EmployeePerformance.memo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="btn-group btn-group-sm pull-right btn-min">
            <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
            <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="update()"> SAVE</button>
          </div> 
        </div>
      </form>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->