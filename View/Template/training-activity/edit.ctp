<?php if (hasAccess('l & d activity plan/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> EDIT L & D ACTIVITY PLAN / DESIGN </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label> REFERENCE <i class="required">*</i></label>
             <input type="text" disabled class="form-control uppercase" ng-model="data.TrainingActivity.reference" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" class="form-control uppercase datepicker" ng-model="data.TrainingActivity.date" data-validation-engine="validate[required]"/>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-12">
          <div class="form-group">
            <label> L & D ACTIVITY PROPOSAL <i class="required">*</i></label>
            <select selectize ng-model="data.TrainingActivity.tr_id" ng-options="opt.id as opt.value for opt in training_recommendations" ng-change = "getTraining(data.TrainingActivity.tr_id)" data-validation-engine="validate[required]">
            <option value=""></option>
            </select>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <h3 class="table-top-title"> ACTIVITY PLAN </h3>
        <div class="clearfix"></div>
        <div class="col-md-6" style="margin-bottom: 5px">
          <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
        </div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <div class="col-md-12">
            <div class="form-group"><br>
              <table class="table table-bordered">
                <tr class="bg-info">
                  <th class="w30px"> # </th>
                  <th class="text-center"> DATE/TIME </th>
                  <th class="text-center"> LEARNING<br>OBJECTIVES </th>
                  <th class="text-center"> SESSION<br>ACTIVITY </th>
                  <th class="text-center"> TOPIC/<br>CONTENT/HIGHLIGHTS </th>
                  <th class="text-center"> METHODOLOGY </th>
                  <th class="text-center"> RESOURCES &<br>REQUIRED<br>REFERENCES </th>
                  <td class="text-center w90px"></td>
                </tr>
                <tr ng-repeat="sub in data.TrainingActivitySub">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-left uppercase">{{ sub.date_and_time }}</td>
                  <td class="text-left uppercase">{{ sub.learning }}</td>
                  <td class="text-left uppercase">{{ sub.session }}</td>
                  <td class="text-left uppercase">{{ sub.topic }}</td>
                  <td class="text-left uppercase">{{ sub.methodology }}</td>
                  <td class="text-left uppercase">{{ sub.resources }}</td>
                  <td class="text-center">
                    <button type="button" class="btn btn-primary btn-xs" data-dismiss="modal"  ng-click="editRecord($index,sub)"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-xs" data-dismiss="modal"  ng-click="removeRecord($index,sub)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-show="data.TrainingActivitySub == ''">
                  <td colspan="8" class="text-center">No available data</td>
                </tr>
              </table>
            </div>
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
    <div class="clearfix"></div><hr> 
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="add-record-modal" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> ADD ACTIVITY PLAN </h4>
      </div>
      <div class="modal-body">
        <form id = "add-record-form">
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> TIME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.time" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> LEARNING OBJECTIVES <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.learning" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SESSION ACTIVITY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.session" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TOPIC/CONTENT/vHIGHLIGHTS <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.topic" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> METHODOLOGY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.methodology" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RESOURCES & REQUIRED REFERENCES <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.resources" data-validation-engine="validate[required]"></textarea>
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
        <h4 class="modal-title"> EDIT ACTIVITY PLAN </h4>
      </div>
      <div class="modal-body">
        <form id = "edit-record-form">
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> TIME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.time" data-validation-engine="validate[required]"/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> LEARNING OBJECTIVES <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.learning" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SESSION ACTIVITY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.session" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TOPIC/CONTENT/vHIGHLIGHTS <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.topic" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> METHODOLOGY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.methodology" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RESOURCES & REQUIRED REFERENCES <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.resources" data-validation-engine="validate[required]"></textarea>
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
<style type="text/css">
  .clockpicker-popover {
    z-index: 999999;
}
</style>