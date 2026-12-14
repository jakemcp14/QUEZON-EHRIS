<div class="modal fade" id="edit-work-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE EMPLOYER </h4>
      </div>
      <div class="modal-body">
        <form id="work_form">  
          <div class="col-md-6">
            <div class="form-group">
              <label> FROM <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="work.start_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> TO <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="work.present_yes" ng-change = "work.end_date = null">PRESENT<i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-show = "!work.present_yes" ng-model="work.end_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION TITLE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DEPARTMENT / AGENCY / OFFICE / COMPANY <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.department" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> MONTHLY SALARY <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="work.salary" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PAY GRADE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.grade" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> STATUS OF APPOINTMENT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> GOV'T SERVICE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.service" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateWork(work)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div> 