<?php if (hasAccess('pass slip approval/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT RETRO APPLICATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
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
                  <td style="{{ data.Retro.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Retro.employee_name }}</td>
                  <td style="{{ data.Retro.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Retro.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Retro.employee_name = null; data.Retro.employee_id = null;" ng-init="data.Retro.employee_id = null"><i class="fa fa-times"></i></button>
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
                  <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                  <td class="text-left uppercase">{{ data.Retro.employee_id }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.Retro.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.Retro.position }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> CURRENT STEP </th>
                  <td class="text-left uppercase">{{ data.Retro.step }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> CURRENT GRADE LEVEL </th>
                  <td class="text-left uppercase">{{ data.Retro.grade }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> CURRENT RATE </th>
                  <td class="text-left uppercase">{{ data.Retro.current_rate | number : 2}}</td>   
                </tr>
              </tbody>
            </table>
          </div>
<!-- 
          <div class="col-md-3">
            <div class="form-group">
              <label> CURRENT RATE <i class="required">*</i></label>
              <input type="text" class="form-control" decimal ng-model="data.Retro.current_rate" ng-change="calculateCompensation(data.Retro.promotion_date, data.Retro.date_until)" data-validation-engine="validate[required]">
            </div>
          </div> -->

          <div class="col-md-4">
              <div class="form-group">
                <label> NEW JOB GRADE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Retro.past_salary_grade" ng-options="opt.id as opt.value for opt in grade" data-validation-engine="validate[required]" ng-change="getSalary()calculateCompensation(data.Retro.promotion_date, data.Retro.date_until);">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> NEW STEP <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Retro.past_step" data-validation-engine="validate[required]" ng-change="getSalaryGrade(data.Retro.past_salary_grade);getSalary();calculateCompensation(data.Retro.promotion_date, data.Retro.date_until);">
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
            </div>

          <div class="col-md-4">
            <div class="form-group">
              <label> PAST MONTHLY RATE <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="true" decimal ng-model="data.Retro.past_rate" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <label> DATE APRROVED <i class="required">*</i></label>
              <input type="text" class="form-control monthpicker" ng-change="calculateCompensation(data.Retro.promotion_date, data.Retro.date_until)" ng-model="data.Retro.promotion_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> UNTIL DATE UNCLAIMED <i class="required">*</i></label>
              <input type="text" class="form-control monthpicker" ng-change="calculateCompensation(data.Retro.promotion_date, data.Retro.date_until)" ng-model="data.Retro.date_until" data-validation-engine="validate[required]">
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <label> COMPENSATION <i class="required">*</i></label>
              <input type="text" class="form-control" decimal ng-disabled="true" ng-model="data.Retro.compensation" data-validation-engine="validate[required]">
            </div>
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