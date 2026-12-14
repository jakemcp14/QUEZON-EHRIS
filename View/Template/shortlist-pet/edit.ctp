<?php if (hasAccess('shortlist pet/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT SHORTLIST (PRE EMPLOYMENT TEST) </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="clearfix"></div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REFERENCE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.ShortlistPet.reference" disabled="" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> P.E. CODE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.ShortlistPet.pe_id" ng-options="opt.id as opt.value for opt in preliminaries" ng-change="getPe(data.ShortlistPet.pe_id)" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> APPLICANT NAME <i class="required">*</i></label>
              <select class="form-control" ng-model="data.ShortlistPet.pe_sub_id" ng-options="opt.id as opt.value for opt in applicants" ng-change="getApplicant(data.ShortlistPet.pe_sub_id)" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.ShortlistPet.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.ShortlistPet.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>  
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button type="button" class="btn btn-primary btn-sm btn-block" ng-click="saveImages(files);save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<div class="modal fade" id="add-work-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD EMPLOYER </h4>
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
              <label> TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="work.end_date" data-validation-engine="validate[required]">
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveWork(work)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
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
              <label> TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="work.end_date" data-validation-engine="validate[required]">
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
