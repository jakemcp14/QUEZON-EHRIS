<?php if (hasAccess('l & d scholarship evaluation sheet/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> EDIT SCHOLARSHIP EVALUATION SHEET </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> REFERENCE <i class="required">*</i></label>
             <input type="text" disabled class="form-control uppercase" ng-model="data.TrainingScholarshipSheet.reference" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> OFFICE/DIVISION <i class="required">*</i></label>
            <select class="form-control" ng-model="data.TrainingScholarshipSheet.officeId" ng-options="opt.id as opt.value for opt in offices" ng-change =  "getOffice(data.TrainingScholarshipSheet.officeId)" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" class="form-control uppercase datepicker" ng-model="data.TrainingScholarshipSheet.date" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> L & D ACTIVITY <i class="required">*</i></label>
            <select selectize ng-model="data.TrainingScholarshipSheet.training_attendance_id" ng-change =  "getTrainingAttendance(data.TrainingScholarshipSheet.training_attendance_id)" ng-options="opt.id as opt.value for opt in attendances" data-validation-engine="validate[required]">
            <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> NOMINEE <i class="required">*</i></label>
            <select selectize ng-model="data.TrainingScholarshipSheet.employee_id" ng-options="opt.employee_id as opt.name for opt in employees" ng-change =  "getEmployee(data.TrainingScholarshipSheet.employee_id)" data-validation-engine="validate[required]">
            <option value=""></option>
            </select>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-center" colspan="2"> NOMINEE INFORMATION </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th class="text-left" style="width: 15%"> NOMINEE </th>
                <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.employee_name }}</td>   
              </tr>
              <tr>
                <th class="text-left"> POSITION </th>
                <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.position }}</td>   
              </tr>
              <tr>
                <th class="text-left"> DIVISION </th>
                <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.division }}</td>   
              </tr>
              <tr>
                <th class="text-left"> TRAINING </th>
                <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.training }}</td>   
              </tr>
              <tr>
                <th class="text-left"> DURATION </th>
                <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.duration }}</td>   
              </tr>
              <tr>
                <th class="text-left"> VENUE </th>
                <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.venue }}</td>   
              </tr>
              <tr>
                <th class="text-left"> SPONSOR </th>
                <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.sponsor }}</td>   
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD REQUIREMENT</button>
        </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <div class="col-md-12">
            <div class="form-group"><br>
              <table class="table table-bordered">
                <tr class="bg-info">
                  <th class="text-center" colspan="6">EVALUATION OF MINIMUM REQUIREMENTS </th>
                </tr>
                <tr>
                  <th class="w30px"> NO. </th>
                  <th class="text-center"> REQUIREMENTS </th>
                  <th class="text-center"> EVALUATION </th>
                  <th class="text-center"> PROOF </th>
                  <th class="text-center"> DETAILS </th>
                  <td class="text-center w90px"></td>
                </tr>
                <tr ng-repeat="sub in data.TrainingScholarshipSheetSub">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-left uppercase">{{ sub.requirements }}</td>
                  <td class="text-left uppercase">{{ sub.evaluation }}</td>
                  <td class="text-left uppercase">{{ sub.proof }}</td>
                  <td class="text-left uppercase">{{ sub.details }}</td>
                  <td class="text-center">
                    <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editRecord($index,sub)"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeRecord($index,sub)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-show="data.TrainingScholarshipSheetSub == ''">
                  <td colspan="6" class="text-center">No available data</td>
                </tr>
              </table>
            </div>
          </div>
        </div> 
      </div>
    </form>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>  
  </div>
</div>
<?php endif ?> 

<div class="modal fade" id="add-record-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD L & D ATTENDEES </h4>
      </div>
      <div class="modal-body">
        <form id = "add-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> REQUIREMENTS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.requirements" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EVALUATION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.evaluation" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PROOF <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.proof" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DETAILS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.details" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> EDIT L & D ATTENDEES </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> REQUIREMENTS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.requirements" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EVALUATION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.evaluation" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PROOF <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="record.proof" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DETAILS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.details" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>