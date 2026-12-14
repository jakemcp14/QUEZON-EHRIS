<?php if (hasAccess('employee incentives/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT EMPLOYEE INCENTIVE </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.EmployeeIncentive.code">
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
                  <td style="{{ data.EmployeeIncentive.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.EmployeeIncentive.employee_name }}</td>
                  <td style="{{ data.EmployeeIncentive.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.EmployeeIncentive.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.EmployeeIncentive.employee_name = null; data.EmployeeIncentive.employee_id = null;" ng-init="data.EmployeeIncentive.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> EMPLOYEE INCENTIVE </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addIncentive()"><i class="fa fa-plus"></i>&nbsp;ADD EMPLOYEE INCENTIVE</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> EMPLOYEE INCENTIVE </th>
                  <th class="text-center"> AMOUNT </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.EmployeeIncentiveSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.incentive }}</td>
                  <td class="text-right">{{ sub.amount | number : 2 }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editIncentive($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeIncentive($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.EmployeeIncentiveSub == ''">
                  <td class="text-center" colspan="6">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.EmployeeIncentive.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.EmployeeIncentive.remarks" data-validation-engine="validate[required]"></textarea>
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

<div class="modal fade" id="add-incentive-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class="fa fa-plus"></i>&nbsp; ADD INCENTIVE </h4>
      </div>
      <div class="modal-body">
        <form id="incentive_form">  
          <div class="col-md-12" >
            <div class="form-group">
              <label> INCENTIVE <i class="required">*</i></label>
              <select  class="form-control" ng-model="incentive.incentive_id" ng-options="opt.id as opt.value for opt in types" ng-change="getType(incentive.incentive_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="incentive.amount" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i>&nbsp;CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveIncentive(incentive)"><i class="fa fa-save"></i>&nbsp;SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-incentive-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class="fa fa-edit"></i>&nbsp;UPDATE INCENTIVE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_incentive_form">  
          <div class="form-group">
              <label> INCENTIVE <i class="required">*</i></label>
              <select  class="form-control" ng-model="incentive.type_id" ng-options="opt.id as opt.value for opt in types" ng-change="getType(incentive.type_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="incentive.amount" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i>&nbsp;CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateIncentive(incentive)"><i class="fa fa-save"></i>&nbsp;SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>