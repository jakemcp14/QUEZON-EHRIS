<?php if (hasAccess('l & d titles/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT L & D TRAINING </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.TrainingTitle.code" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.TrainingTitle.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-12">
            <div class="form-group">
              <label> L & D TRAINING <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="data.TrainingTitle.training_title" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> L & D TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.TrainingTitle.training_type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="FORMAL">FORMAL</option>
                <option value="INFORMAL">INFORMAL</option>
              </select>
            </div>
          </div>
          <div class="col-md-4" ng-show = "data.TrainingTitle.training_type == 'FORMAL' || data.TrainingTitle.training_type == undefined">
            <div class="form-group">
              <label> L & D SUB TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.TrainingTitle.training_sub_type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="Workshop / Training">Workshop / Training</option>
                <option value="Post-Graduate Course">Post-Graduate Course</option>
                <option value="Lectures">Lectures</option>
                <option value="Seminar / Symposium">Seminar / Symposium</option>
                <option value="Convention">Convention</option>
                <option value="Orientation">Orientation</option>
                <option value="Others: (Please specify)">Others: (Please specify)</option>
              </select>
            </div>
          </div>
          <div class="col-md-4" ng-show = "data.TrainingTitle.training_type == 'INFORMAL'">
            <div class="form-group">
              <label> L & D SUB TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.TrainingTitle.training_sub_type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="Coaching / Mentoring">Coaching / Mentoring</option>
                <option value="Job Rotation / Cross Training">Job Rotation / Cross Training</option>
                <option value="Work Shadowing / Buddy System">Work Shadowing / Buddy System</option>
                <option value="Others: (Please specify)">Others: (Please specify)</option>
              </select>
            </div>
          </div>
          <div class="col-md-4" ng-show = "data.TrainingTitle.training_sub_type == 'Others: (Please specify)'">
            <div class="form-group">
              <label> OTHER: (PLEASE SPECIFY) <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingTitle.training_sub_type_other" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> NATURE TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.TrainingTitle.ld_type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="LOCAL TRAINING">LOCAL TRAINING</option>
                <option value="FOREIGN SCHOLARSHIP/TRAINING">FOREIGN SCHOLARSHIP/TRAINING</option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> TRAINING TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.TrainingTitle.ld_training_type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="MANAGERIAL">MANAGERIAL</option>
                <option value="SUPERVISORY">SUPERVISORY</option>
                <option value="TECHNICAL">TECHNICAL</option>
                <option value="LEADERSHIP">LEADERSHIP</option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> OPENING DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.TrainingTitle.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> CLOSING DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.TrainingTitle.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
        </div>  
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>