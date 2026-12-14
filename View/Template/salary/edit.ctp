<?php if (hasAccess('salary/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT FIRST/LAST SALARY </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> CODE </label>
              <input disabled type="text" class="form-control" ng-model="data.Salary.code">
            </div>
          </div>
          <div class="col-md-6" >
            <div class="form-group">
              <label> SALARY TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.Salary.salary_type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="FIRST SALARY">FIRST SALARY</option>
                <option value="LAST SALARY">LAST SALARY</option>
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
                  <td style="{{ data.Salary.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Salary.employee_name }}</td>
                  <td style="{{ data.Salary.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Salary.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Salary.employee_name = null; data.Salary.employee_id = null;" ng-init="data.Salary.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EFFECTIVITY DATE FROM </label>
              <input type="text" class="form-control datepicker" ng-model="data.Salary.date" ng-change = "autoCompute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EFFECTIVITY DATE TO </label>
              <input type="text" class="form-control datepicker" ng-model="data.Salary.date_to" ng-change = "autoCompute()" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h3 class="table-top-title"> COMPUTATION OF FIRST/LAST SALARY </h3>
          <div class="clearfix"></div>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSalary()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2">#</th>
                  <th class="text-center" rowspan="2"> PARTICULARS </th>
                  <th class="text-center" rowspan="2"> AMOUNT </th>
                  <th class="text-center" colspan="4"> DEDUCTIONS </th>
                  <th class="text-center" rowspan="2"> AMOUNT </th>
                  <th style="width: 100px" rowspan="2"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center">Life  & Retirement</th>
                  <th class="text-center">Philhealth</th>
                  <th class="text-center">Tax</th>
                  <th class="text-center">Pag-ibig</th>
                </tr> 
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalarySub">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-center">
                    <textarea type="text" class="form-control" autocomplete="off" ng-model="sub.particulars"></textarea>
                  </td>
                  <td class="text-right">{{ sub.amount | number : 2 }}</td>
                  <td class="text-right">{{ sub.gsis | number : 2 }}</td>
                  <td class="text-center">{{ sub.philhealth | number : 2 }}</td>
                  <td class="text-center">
                    <input type="text" class="form-control text-right" autocomplete="off" ng-change = "compute()" decimal ng-model="sub.tax">
                  </td>
                  <td class="text-center">{{ sub.pagibig | number : 2 }}</td>
                  <td class="text-right">{{ sub.net | number : 2 }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSalary($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.SalarySub != ''">
                  <th class="text-left" colspan="2">TOTAL</th>
                  <th class="text-right">{{ data.Salary.amount | number : 2 }}</th>
                  <th class="text-right">{{ data.Salary.gsis | number : 2 }}</th>
                  <th class="text-right">{{ data.Salary.philhealth | number : 2 }}</th>
                  <th class="text-right">{{ data.Salary.tax | number : 2 }}</th>
                  <th class="text-right">{{ data.Salary.pagibig | number : 2 }}</th>
                  <th class="text-right">{{ data.Salary.net | number : 2 }}</th>
                  <td></td>
                </tr>
                <tr ng-if="data.SalarySub == ''">
                  <td class="text-center" colspan="9">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.Salary.remarks" data-validation-engine="validate[required]"></textarea>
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
<div class="modal fade" id="select-type-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> SELECT TYPE </h4>
      </div>
      <div class="modal-body">
        <form id="salary_form">  
          <div class="col-md-12" >
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="salary.type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="SALARY">SALARY</option>
                <option value="PERA">PERA</option>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveSalary(salary)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
