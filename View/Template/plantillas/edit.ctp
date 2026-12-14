<?php if (hasAccess('plantilla scheduling/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PLANTILLA SCHEDULE </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
          <div class="form-group">
            <label> PLANTILLA REFERENCE NO. <i class="required"></i></label>
              <input type="text" class="form-control uppercase" disabled ng-model="data.Plantilla.reference" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION <i class="required">*</i></label>
                <select class="form-control uppercase" ng-model="data.Plantilla.PlantillaPositionId" ng-options="opt.id as opt.value for opt in post_title" ng-change="getPosition(data.Plantilla.PlantillaPositionId)" data-validation-engine="validate[required]">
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
                  <td style="{{ data.Plantilla.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Plantilla.employee_name }}</td>
                  <td style="{{ data.Plantilla.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Plantilla.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Plantilla.employee_name = null; data.Plantilla.employee_id = null;" ng-init="data.Plantilla.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> OLD ITEM NUMBER <i class="required">*</i></label>
                <select class="form-control uppercase" ng-model="data.Plantilla.PlantillaOldItemId" ng-options="opt.id as opt.value for opt in item_no" ng-change="getItemOld(data.Plantilla.PlantillaOldItemId)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> NEW ITEM NUMBER <i class="required">*</i></label>
                <select class="form-control uppercase" ng-model="data.Plantilla.PlantillaNewItemId" ng-options="opt.id as opt.value for opt in item_no" ng-change="getItemNew(data.Plantilla.PlantillaNewItemId)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6" style="overflow-y:auto; padding-top: 25px;">
            <table class="table table-bordered text-center">
              <tr>
                <td colspan="2"><strong>CURRENT YEAR AUTHORIZED</strong></td>
              </tr>
              <tr>
                <th class="text-left" style="width: 20%">SALARY SCHEDULE</th>
                <td>
                  <div class="form-group">
                    <select class="form-control" ng-model="data.Plantilla.PlantillaCurrentSalaryScheduleId" ng-options="opt.id as opt.value for opt in grade" ng-change="getSalaryGradeCurrent()" data-validation-engine="validate[required]">
                    <option value=""></option>
                    </select>
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left" style="width: 20%"> STEP </th>
                <td>
                  <div class="form-group">
                    <select class="form-control" ng-change = "getSalaryGradeCurrent()" ng-model="data.Plantilla.new_step" data-validation-engine="validate[required]">
                      <option value=""></option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                      <option value="4">4</option>
                      <option value="5">5</option>
                      <option value="6">6</option>
                      <option value="7">7</option>
                      <option value="8">8</option>
                    </select>
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left">MONTHLY</th>
                <td>
                  <div class="form-group">
                    <input type="text" class="form-control" autocomplete="off" decimal placeholder="Amount" ng-model="data.Plantilla.monthly_amount1" data-validation-engine="validate[required]">
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left">AMOUNT</th>
                <td>
                  <div class="form-group">
                    <input type="text" class="form-control" autocomplete="off" decimal placeholder="Amount" ng-model="data.Plantilla.amount1" data-validation-engine="validate[required]">
                  </div>
                </td>
              </tr>
            </table>
          </div>
          <div class="col-md-6" style="overflow-y:auto; padding-top: 25px;">
            <table class="table table-bordered text-center">
              <tr>
                <td colspan="2"><strong>BUDGET YEAR PROPOSED</strong></td>
              </tr>
              <tr>
                <th class="text-left" style="width: 20%">SALARY SCHEDULE</th>
                <td>
                  <div class="form-group">
                    <select class="form-control" ng-model="data.Plantilla.PlantillaBudgetSalaryScheduleId" ng-options="opt.id as opt.value for opt in grade" ng-change="getSalaryGradeBudget(data.Plantilla.PlantillaBudgetSalaryScheduleId)" data-validation-engine="validate[required]">
                    <option value=""></option>
                    </select>
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left" style="width: 20%"> STEP </th>
                <td>
                  <div class="form-group">
                    <select class="form-control" ng-change = "getSalaryGradeBudget()" ng-model="data.Plantilla.new_step1" data-validation-engine="validate[required]">
                      <option value=""></option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                      <option value="4">4</option>
                      <option value="5">5</option>
                      <option value="6">6</option>
                      <option value="7">7</option>
                      <option value="8">8</option>
                    </select>
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left">MONTHLY</th>
                <td>
                  <div class="form-group">
                    <input type="text" class="form-control" autocomplete="off" decimal placeholder="Amount" ng-model="data.Plantilla.monthly_amount2" data-validation-engine="validate[required]">
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left">AMOUNT</th>
                <td>
                  <div class="form-group">
                    <input type="text" class="form-control" autocomplete="off" decimal placeholder="Amount" ng-model="data.Plantilla.amount2" data-validation-engine="validate[required]">
                  </div>
                </td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>INCREASE / DECREASE <i class="required"></i></label>
              <input type="text" class="form-control uppercase" decimal ng-model="data.Plantilla.increase" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>DATE ADDED<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.Plantilla.date" data-validation-engine="validate[required]">
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<div class="modal fade" id="searched-employee-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxt }})</i></h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selected(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxt })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxt })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>
