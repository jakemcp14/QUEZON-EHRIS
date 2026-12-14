<?php if (hasAccess('office performance indicator/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT OFFICE PERFORMANCE INDICATOR </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> MAJOR FINAL OUTPUT <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.OfficePerformance.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> PERFORMANCE </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> PERFORMANCE MEASURES </th>
                  <th class="text-center"> SUCCESS INDICATORS </th>
                  <th class="text-center"> DIVISION/SECTION ACCOUNTABLE </th>
                  <th class="text-center"> OUTCOME/OUTPUT INDICATORS </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.OfficePerformanceSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.performance_measure }}</td>
                  <td class="text-left uppercase">{{ sub.success_indicators }}</td>
                  <td class="text-left uppercase">{{ sub.division }}</td>
                  <td class="text-left uppercase">{{ sub.outcome }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.OfficePerformanceSub == ''">
                  <td class="text-center" colspan="6">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="record_form">
          <div class="col-md-12">
            <div class="form-group">
              <label> PERFORMANCE MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.performance_measure" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATORS <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.success_indicators" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/SECTION ACCOUNTABLE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTCOME/OUTPUT INDICATORS <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.outcome" data-validation-engine="validate[required]"></textarea>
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
        <h4 class="modal-title uppercase"> UPDATE ALLOWANCE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> PERFORMANCE MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.performance_measure" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATORS <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.success_indicators" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/SECTION ACCOUNTABLE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTCOME/OUTPUT INDICATORS <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.outcome" data-validation-engine="validate[required]"></textarea>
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