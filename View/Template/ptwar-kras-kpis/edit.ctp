<?php if (hasAccess('ptwar kras and kpis/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PERFORMANCE TARGET WORKSHEET AND APPRAISAL REPORT (PTWAR) KRAs AND KPIs </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE </label>
              <input type="text" class="form-control" ng-model="data.PtwarKrasKpi.reference" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DEPARTMENT/UNIT <i class="required">*</i></label>
              <select class="form-control" ng-model="data.PtwarKrasKpi.office_id" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EMPLOYEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.PtwarKrasKpi.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.PtwarKrasKpi.employee_name }}</td>
                  <td style="{{ data.PtwarKrasKpi.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.PtwarKrasKpi.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.PtwarKrasKpi.employee_name = null; data.PtwarKrasKpi.employee_id = null;" ng-init="data.PtwarKrasKpi.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD FROM <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.PtwarKrasKpi.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD TO <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.PtwarKrasKpi.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button type="button" class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp; ADD RECORDS </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <td class="text-center" style="width: 100px"> <b>WEIGHT</b><br>(%)</td>
                  <td class="text-center"> <b>KEY RESULTS AREAS DUTIES & PERFORMANCE TARGETS</b><br>Key Responsibility Areas (KRAs) and Key Performance Indicators (KPIs)</td>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.PtwarKrasKpiRecord">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-center">{{ sub.weight }} %</td>
                  <td class="text-left">{{ sub.key_results }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.PtwarKrasKpiRecord == ''">
                  <td class="text-center" colspan="4">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PtwarKrasKpi.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.PtwarKrasKpi.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button type="button" class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()"><i class="fa fa-save"></i>&nbsp;SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-plus"></i>&nbsp;ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> WEIGHT (%) <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" numbers-only ng-model="record.weight" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> KEY RESULTS AREAS DUTIES & PERFORMANCE TARGETS<i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.key_results" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-times"></i>&nbsp;CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveRecord(record)"><i class="fa fa-save"></i>&nbsp;SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-edit"></i>&nbsp;EDIT RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> WEIGHT (%) <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" numbers-only ng-model="record.weight" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> KEY RESULTS AREAS DUTIES & PERFORMANCE TARGETS<i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.key_results" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-times"></i>&nbsp;CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateRecord(record)"><i class="fa fa-save"></i>&nbsp;UPDATE</button>
      </div>
    </div>
  </div>
</div>