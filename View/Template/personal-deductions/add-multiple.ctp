<?php if (hasAccess('employee deductions/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD MULTIPLE PERSONAL DEDUCTION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12" style="width:100%;height: 500px; overflow-y:auto;">
            <table class="table table-bordered center">
              <thead>
                <tr class="bg-info">
                  <th class="w30px">
                    <input icheck type="checkbox" ng-init="selectAll = false" ng-model="selectAll" ng-change="selectall()">
                  </th>
                  <th class="text-center"> # </th>
                  <th class="text-center"> EMPLOYEE NUMBER </th>
                  <th class="text-center"> EMPLOYEE NAME </th>
                  <th class="text-center"> POSITION/DESIGNATION </th>
                  <th class="text-center"> OFFICE </th>
                  <th class="text-center"> STATUS </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="subs in data.PersonalDeductionEmployee">
                  <td>
                    <input icheck type="checkbox" ng-model="subs.selected">
                  </td>
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-left uppercase">{{ subs.employeeNumber }}</td>
                  <td class="text-left uppercase">{{ subs.employee_name }}</td>
                  <td class="text-left uppercase">{{ subs.position }}</td>
                  <td class="text-left uppercase">{{ subs.office }}</td>
                  <td class="text-left uppercase">{{ subs.status }}</td>
                </tr>
                <tr ng-show="data.PersonalDeductionEmployee == ''">
                  <td colspan="7" class="text-center">No available data.</td>
                </tr>
              </tbody>
            </table>
          </div>
          

          <div class="clearfix"></div><hr>

          <h3 class="table-top-title"> DEDUCTION </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addDeduction()"><i class="fa fa-plus"></i>&nbsp;ADD DEDUCTION</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> EFFECTIVE DATE </th>
                  <th class="text-center"> DEDUCTION TYPE </th>
                  <th class="text-center"> AMOUNT </th>
                  <th class="text-center"> NOTE </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.PersonalDeductionSub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-center uppercase">{{ sub.date }}</td>
                  <td class="text-left uppercase">{{ sub.type }}</td>
                  <td class="text-right">{{ sub.amount | number : 2 }}</td>
                  <td class="text-left uppercase">{{ sub.note }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editDeduction($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeDeduction($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.PersonalDeductionSub == ''">
                  <td class="text-center" colspan="6">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PersonalDeduction.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS </label>
              <textarea type="text" class="form-control" ng-model="data.PersonalDeduction.description"></textarea>
            </div>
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

<div class="modal fade" id="add-deduction-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD DEDUCTION </h4>
      </div>
      <div class="modal-body">
        <form id="deduction_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> EFFECTIVE DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="deduction.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12" >
            <div class="form-group">
              <label> DEDUCTION TYPE <i class="required">*</i></label>
              <select  class="form-control" ng-model="deduction.type_id" ng-options="opt.id as opt.value for opt in deductions" ng-change="getType(deduction.type_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="deduction.amount" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NOTE </label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="deduction.note"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveDeduction(deduction)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-deduction-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD ALLOWANCE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_deduction_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> EFFECTIVE DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="deduction.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12" >
            <div class="form-group">
              <label> DEDUCTION TYPE <i class="required">*</i></label>
              <select  class="form-control" ng-model="deduction.type_id" ng-options="opt.id as opt.value for opt in deductions" ng-change="getType(deduction.type_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="deduction.amount" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NOTE </label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="deduction.note"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateDeduction(deduction)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
