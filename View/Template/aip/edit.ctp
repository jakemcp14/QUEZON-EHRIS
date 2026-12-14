<?php if (hasAccess('aip/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT AIP </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.AnnualInvestment.code">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> LOCAL CHIEF EXECUTIVE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.AnnualInvestment.lce" data-validation-engine="validate[required]">
            </div>
          </div>  
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD FROM <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.AnnualInvestment.startDate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.AnnualInvestment.endDate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> ANNUAL INVESTMENT PLAN </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button type="button" class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> AIP REFERENCE CODE </th>
                  <th class="text-center"> PROGRAM/PROJECT/ACTIVITY DESCRIPTION </th>
                  <th class="text-center"> IMPLEMENTING OFFICE/UNIT </th>
                  <th class="text-center"> START DATE </th>
                  <th class="text-center"> COMPLETION DATE </th>
                  <th class="text-center"> EXPECTED OUTPUT </th>
                  <th class="text-center"> FUNDING SOURCE </th>
                  <th class="text-center"> PERSONAL SERVICES </th>
                  <th class="text-center"> MOOE </th>
                  <th class="text-center"> CAPITAL OUTLAY </th>
                  <th class="text-center"> TOTAL </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.AnnualInvestmentSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.code }}</td>
                  <td class="text-left uppercase">{{ sub.program }}</td>
                  <td class="text-left uppercase">{{ sub.office }}</td>
                  <td class="text-center">{{ sub.startDate }}</td>
                  <td class="text-center">{{ sub.endDate }}</td>
                  <td class="text-left uppercase">{{ sub.output }}</td>
                  <td class="text-left uppercase">{{ sub.source }}</td>
                  <td class="text-right">{{ sub.ps | number : 2 }}</td>
                  <td class="text-right">{{ sub.mooe | number : 2 }}</td>
                  <td class="text-right">{{ sub.co | number : 2 }}</td>
                  <td class="text-right">{{ sub.total | number : 2 }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.AnnualInvestmentSub == ''">
                  <td class="text-center" colspan="13">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.AnnualInvestment.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.AnnualInvestment.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button type="button" class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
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
  <div class="modal-dialog modal-lg">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD PLANS/VISSION </h4>
      </div>
      <div class="modal-body">
        <form id="record_form"> 
          <div class="col-md-12">
            <div class="form-group">
              <label> AIP REFERENCE CODE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off"ng-model="record.code" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> PROGRAM/PROJECT/ACTIVITY DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.program" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> IMPLEMENTING OFFICE/UNIT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.office" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> START DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.startDate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> COMPLETION DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.endDate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EXPECTED OUTPUT <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" decimal ng-model="record.output" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> FUNDING SOURCE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.source" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PERSONAL SERVICES <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" decimal ng-model="record.ps" ng-change = "compute(record)" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> MOOE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" decimal ng-model="record.mooe" ng-change = "compute(record)" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CAPITAL OUTLAY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" decimal ng-model="record.co" ng-change = "compute(record)" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TOTAL <i class="required">*</i></label>
              <textarea type="text" class="form-control" disabled="" decimal autocomplete="off" ng-model="record.total" data-validation-engine="validate[required]"></textarea>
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
        <h4 class="modal-title uppercase"> UPDATE PLANS/VISSION </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form"> 
          <div class="col-md-12">
            <div class="form-group">
              <label> AIP REFERENCE CODE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off"ng-model="record.code" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> PROGRAM/PROJECT/ACTIVITY DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.program" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> IMPLEMENTING OFFICE/UNIT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.office" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> START DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.startDate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> COMPLETION DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.endDate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EXPECTED OUTPUT <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" decimal ng-model="record.output" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> FUNDING SOURCE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.source" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PERSONAL SERVICES <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" decimal ng-model="record.ps" ng-change = "compute(record)" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> MOOE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" decimal ng-model="record.mooe" ng-change = "compute(record)" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CAPITAL OUTLAY <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" decimal ng-model="record.co" ng-change = "compute(record)" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TOTAL <i class="required">*</i></label>
              <textarea type="text" class="form-control" disabled="" decimal autocomplete="off" ng-model="record.total" data-validation-engine="validate[required]"></textarea>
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