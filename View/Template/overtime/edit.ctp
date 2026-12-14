<?php if (hasAccess('overtime management/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT OVERTIME </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.Overtime.code">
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
                  <td style="{{ data.Overtime.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Overtime.employee_name }}</td>
                  <td style="{{ data.Overtime.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Overtime.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Overtime.employee_name = null; data.Overtime.employee_id = null;" ng-init="data.Overtime.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>

          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.Overtime.type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="Weekday">Weekday</option>
                <option value="Weekend">Weekend</option>
              </select>
            </div>
          </div>
      
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE START <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Overtime.date" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="col-md-3">
            <div class="form-group">
              <label> DATE END <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Overtime.date_end" data-validation-engine="validate[required]">
            </div>
          </div>
            
          <!-- <div class="col-md-3">  
            <div class="form-group">
              <label> TIME START </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="data.Overtime.time_start" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div>

          <div class="col-md-3">  
            <div class="form-group">
              <label> TIME END </label><i class="required">*</i>
              <div class="input-group clockpicker">
                <input type="text" autocomplete = "false" class="form-control uppercase" ng-model="data.Overtime.time_end" id="time">
                <span class="input-group-addon">
                  <span class="glyphicon glyphicon-time"></span>
                </span>
              </div>
            </div>
          </div> -->

          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS </label>
              <textarea class="form-control" ng-model="data.Overtime.remarks"></textarea>
            </div>
          </div>

        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()"><i class="fa fa-save"></i>&nbsp;UPDATE</button>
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