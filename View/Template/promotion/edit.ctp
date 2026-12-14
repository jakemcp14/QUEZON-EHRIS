<?php if (hasAccess('promotion/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PROMOTION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> CODE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Promotion.code" data-validation-engine="validate[required]" disabled="">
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
                  <td style="{{ data.Promotion.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Promotion.employee_name }}</td>
                  <td style="{{ data.Promotion.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Promotion.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Promotion.employee_name = null; data.Promotion.employee_id = null;" ng-init="data.Promotion.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-right" style="width: 20%"> EMPLOYEE NUMBER </th>
                  <td class="text-left uppercase">{{ data.Promotion.employeeNumber }}</td>   
                </tr>
                <tr>
                  <th class="text-right"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.Promotion.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-right"> OFFICE/DIVISION </th>
                  <td class="text-left uppercase">{{ data.Promotion.office_name }}</td>   
                </tr>
                <tr>
                  <th class="text-right"> POSITION </th>
                  <td class="text-left uppercase">{{ data.Promotion.position_name }}</td>   
                </tr>
                <tr>
                  <th class="text-right"> ITEM NUMBER </th>
                  <td class="text-left uppercase">{{ data.Promotion.item_number }}</td>   
                </tr>
                <tr>
                  <th class="text-right"> MONTHLY SALARY : </th>
                  <td class="text-left">{{ data.Promotion.monthly_salary | number : 2 }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ANNUAL SALARY (AUTHORIZED) : </th>
                  <td class="text-left">{{ data.Promotion.authorized | number : 2 }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ANNUAL SALARY (ACTUAL) : </th>
                  <td class="text-left">{{ data.Promotion.actual | number : 2 }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
               <input type="text" class="form-control datepicker" ng-model="data.Promotion.date_today" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> EFFECTIVITY DATE <i class="required">*</i></label>
               <input type="text" class="form-control datepicker" ng-model="data.Promotion.date" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> NEW POSITION <i class="required">*</i></label>
              <select selectize ng-model="data.Promotion.new_position_id" ng-options="opt.id as opt.value for opt in post_title" ng-change = "getData(data.Promotion.new_position_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="col-md-6" style="overflow-y:auto; padding-top: 25px;">
            <table class="table table-bordered text-center">
              <tr class="bg-info">
                <th class="text-center" colspan="2"> NEW POSITION INFORMATION </td>
              </tr>
              <tr>
                <th class="text-right" style="width: 35%"> POSITION :  </th>
                <td class="text-left">{{ data.Promotion.new_position_name }}</td>
              </tr>
              <tr>
                <th class="text-right"> ITEM NUMBER :  </th>
                <td class="text-left">{{ data.Promotion.new_item_number }}</td>
              </tr>
              <tr>
                <th class="text-right"> JOB GRADE :  </th>
                <td class="text-left">{{ data.Promotion.new_salary_grade }}</td>
              </tr>
              <tr>
                <th class="text-right"> STEP :  </th>
                <td class="text-left">{{ data.Promotion.new_step }}</td>
              </tr>
              <tr>
                <th class="text-right"> MONTHLY SALARY : </th>
                <td class="text-left">{{ data.Promotion.new_monthly_salary | number : 2 }}</td>
              </tr>
              <tr>
                <th class="text-right"> ANNUAL SALARY (AUTHORIZED) : </th>
                <td class="text-left">{{ data.Promotion.new_authorized | number : 2 }}</td>
              </tr>
              <tr>
                <th class="text-right"> ANNUAL SALARY (ACTUAL) : </th>
                <td class="text-left">{{ data.Promotion.new_actual | number : 2 }}</td>
              </tr>
            </table>
          </div>
          <div class="clearfix"></div><hr>
        </div>  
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
<script>
$('#form').validationEngine('attach');
</script>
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
