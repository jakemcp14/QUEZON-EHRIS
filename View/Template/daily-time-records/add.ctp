<?php if (hasAccess('daily time record/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW DAILY TIME RECORD</div>
  <div class="panel-body">
    <ul class="nav nav-tabs" role="tablist">
      <li class="active"><a data-target="#period" role="tab"> DTR PERIOD </a></li>
      <li><a data-target="#employee" role="tab"> EMPLOYEES </a></li>
    </ul>
    <div class="tab-content">
      <div class="tab-pane fade in active" id="period" style="padding-top:20px"> 
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label> DTR CODE <i class="required">*</i></label>
                <input type="text" class="form-control" disabled="" ng-model="data.DailyTimeRecord.code" data-validation-engine="validate[required]">
              </div>
            </div> 
            <!-- <div class="col-md-6">
              <div class="form-group">
              <label>PAY PERIOD<i class="required">*</i></label>
                <select class="form-control uppercase text-center" id="selectPeriod" ng-model="data.DailyTimeRecord.selectPeriod" data-validation-engine="validate[required]" ng-change="selectPeriods()" ng-init="data.DailyTimeRecord.selectPeriod = ''">
                  <option value="">SELECT PAYROLL PERIOD</option>
                  <option value="first">1st SEMI-MONTHLY</option>
                  <option value="second">2nd SEMI-MONTHLY</option>
                </select>
              </div>
            </div>      -->
            <!-- <div class="clearfix"></div>  -->
            <div class="col-md-6">
              <div class="form-group">
                <label> YEAR - MONTH <i class="required">*</i></label>
                <input type="text" class="form-control monthpicker uppercase" ng-model="data.DailyTimeRecord.month" ng-change="getRange()" data-validation-engine="validate[required]">
              </div>
            </div>   
            <div class="col-md-6">
              <div class="form-group">
                <label> EMPLOYEE TYPE <i class="required">*</i></label>
                <select  class="form-control" ng-model="data.DailyTimeRecord.employmentStatusId" ng-options="opt.id as opt.value for opt in status" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> FROM <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.DailyTimeRecord.startDate" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> TO <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.DailyTimeRecord.endDate" data-validation-engine="validate[required]">
              </div>
            </div>  
            <div class="clearfix"></div>
            <div class="col-md-6">
              <div class="form-group">
                <label> TRANSACTION DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.DailyTimeRecord.date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> REMARKS <i class="required">*</i></label>
                <textarea type="text" class="form-control" ng-model="data.DailyTimeRecord.remarks" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>      
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="pull-right">
              <button type="button" class="btn btn-success btn-sm btn-min" ng-click="next(data.DailyTimeRecord)">NEXT <i class="fa fa-arrow-right"></i></button>
            </div>
          </div>
        </form>
      </div>

      <div class="clearfix"></div><hr>
      <div class="tab-pane fade" id="employee">
        <form id="payroll_form">      
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
              <thead>
                <tr class="bg-info">
                  <th class="w30px">
                    <input icheck type="checkbox" ng-init="selectAll = false" ng-model="selectAll" ng-change="selectall()">
                  </th>
                  <th class="text-center" style="width: 30px"> # </th>
                  <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                  <th class="text-center"> EMPLOYEE NAME </th>
                  <th class="text-center"> POSITION </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in data.DailyTimeRecordEmployee">
                  <td>
                    <input icheck type="checkbox" ng-model="data.selected">
                  </td>
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-center">{{ data.employeeNumber }}</td>
                  <td class="text-left uppercase">{{ data.full_name }}</td>
                  <td class="text-left uppercase">{{ data.position }}</td>
                </tr>
                <tr ng-if="data.DailyTimeRecordEmployee == ''">
                  <td colspan="6" class="text-center">No data available...</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-danger btn-sm btn-min" ng-click="backSheet()"><i class="fa fa-arrow-left"></i> BACK</button>
              <button class="btn btn-primary btn-sm btn-min" id="save" ng-click="save()">SAVE</button>
            </div>
          </div>
        </form>       
      </div>  
    </div>
  </div>
</div>  
<?php endif ?> 
