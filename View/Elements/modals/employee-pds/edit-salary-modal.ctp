<div class="modal fade" id="edit-salary-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE COMPENSATION </h4>
      </div>
      <div class="modal-body">
        <form id="edit_salary_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> EFFECTIVE DATE </label>
              <input type="text" class="form-control datepicker" ng-model="salary.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DAILY/MONTHLY RATE </label>
              <input type="text" class="form-control" decimal ng-model="salary.daily_rate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ANNUAL SALARY </label>
              <input type="text" class="form-control" decimal ng-model="salary.annual_salary" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION </label>
              <input type="text" class="form-control" ng-model="salary.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NOTE </label>
              <textarea type="text" class="form-control" ng-model="salary.note" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateSalary(salary)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>    