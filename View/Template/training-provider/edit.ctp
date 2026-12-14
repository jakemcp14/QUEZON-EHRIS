<?php if (hasAccess('training providers/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT  TRAINING PROVIDER </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.TrainingProvider.code">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> NAME TRAINING PROVIDERS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> BACKGROUND OF TRAINING PROVIDER <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.background" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.address" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CONTACT PERSON NAME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.contact_person" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> PHONE NUMBER <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.phone_number" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> EMAIL ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.email" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> NUMBER OF YEARS IN EXISTENCE </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.number_of_year">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> ANNUAL SALES REVENUE </label>
              <input type="text" class="form-control" decimal autocomplete="off" ng-model="data.TrainingProvider.annual_sales">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> CURRENT YEAR </label>
              <input type="text" class="form-control yearpicker" autocomplete="off" ng-model="data.TrainingProvider.current_year">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> LAST YEAR </label>
              <input type="text" class="form-control yearpicker" autocomplete="off" ng-model="data.TrainingProvider.last_year">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NUMBER OF EMPLOYEES </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.number_of_employee">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TOTAL NUMBER OF TRAINED EMPLOYEES </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.total_number_trained">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> COMPANY WEBSITE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.TrainingProvider.website" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REGISTERED WITH </label>
              <select class="form-control uppercase" ng-model="data.TrainingProvider.registered">
                <option value=""></option>
                <option value="NSDC">NSDC</option>
                <option value="NASSCOM">NASSCOM</option>
              </select>
            </div>
          </div>

          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> TRAINING FOCUS AREA </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button type="button" class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> AREA </th>
                  <th class="text-center"> DATE </th>
                  <th class="text-center"> NOTE </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.TrainingProviderSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.area }}</td>
                  <td class="text-center">{{ sub.date }}</td>
                  <td class="text-left uppercase">{{ sub.note }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.TrainingProviderSub == ''">
                  <td class="text-center" colspan="5">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.TrainingProvider.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.TrainingProvider.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>

          <div class="clearfix"></div><hr>
        </div>  
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD TRAINING FOCUS AREA </h4>
      </div>
      <div class="modal-body">
        <form id="record_form"> 
          <div class="col-md-12">
            <div class="form-group">
              <label> AREA <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off"ng-model="record.area" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NOTE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.note" data-validation-engine="validate[required]"></textarea>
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
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE TRAINING FOCUS AREA </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> AREA <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off"ng-model="record.area" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NOTE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.note" data-validation-engine="validate[required]"></textarea>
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