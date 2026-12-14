<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PERFORMANCE MANAGEMENT </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.PerformanceManagement.code" data-validation-engine="validate[required]" disabled="">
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
                    <td style="{{ data.PerformanceManagement.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.PerformanceManagement.employee_name }}</td>
                    <td style="{{ data.PerformanceManagement.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.PerformanceManagement.employee_name == undefined">
                      <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.PerformanceManagement.employee_name = null; data.PerformanceManagement.employeesId = null;" ng-init="data.PerformanceManagement.employeesId = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>  
                </table>  
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> DATE <i class="required">*</i></label>
                  <input type="text" class="form-control datepicker" ng-model="data.PerformanceManagement.date" data-validation-engine="validate[required]">
              </div>
            </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label> MEMO <i class=""></i></label>
                  <textarea type="form" class="form-control"  ng-model="data.PerformanceManagement.memo" data-validation-engine="validate[required]"></textarea>
                </div>
              </div>
            </div>
            <div class="clearfix"></div><hr>   
            <div class="row">
              <div class="col-md-2 pull-right">
                <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
              </div>
            </div>
          </div>  
        </form>
      </div>
    </div>
  </div>
</div>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

