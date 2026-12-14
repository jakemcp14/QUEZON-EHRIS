<?php if (hasAccess('notice of salary adjustments/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD MULTIPLE SALARY ADJUSTMENT </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> OLD SCHEDULE (YEAR)  <i class="required">*</i></label>
              <input type="text" class="form-control yearpicker" ng-model="data.GenerationSalaryAdjustment.old_schedule" ng-change = "getData(data.GenerationSalaryAdjustment.due_date)" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> NEW SCHEDULE (YEAR)  <i class="required">*</i></label>
              <input type="text" class="form-control yearpicker" ng-model="data.GenerationSalaryAdjustment.new_schedule" ng-change = "getData(data.GenerationSalaryAdjustment.due_date)" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> EXECUTIVE NO. <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.GenerationSalaryAdjustment.circular_no" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EXECUTIVE DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.GenerationSalaryAdjustment.circular_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
               <input type="text" class="form-control datepicker" ng-model="data.GenerationSalaryAdjustment.date_today" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-6">
            <div class="form-group">
              <label> EFFECTIVITY DATE <i class="required">*</i></label>
               <input type="text" class="form-control datepicker" ng-model="data.GenerationSalaryAdjustment.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12" style="width:100%;height: 500px; overflow-y:auto;">
            <table class="table table-bordered center">
              <thead>
                <tr class="bg-info">
                  <th class="text-center"> # </th>
                  <th class="text-center"> NAME </th>
                  <th class="text-center"> ITEM NUMBER </th>
                  <th class="text-center"> POSITION </th>
                  <th class="text-center"> LOCATION OF ITEM </th>
                  <th class="text-center"> SG </th>
                  <th class="text-center"> STEP </th>
                  <th class="text-center"> RATE </th>
                  <th class="text-center"> DATE OF ASSUMPTION </th>
                  <th class="text-center"> LAST DATE OF PROMOTION </th>
                  <th class="text-center"> CURRENT STEP </th>
                  <th class="text-center"> NO. OF YEARS </th>
                  <th class="text-center"> LAST STEP INCREMENT </th>
                  <th class="text-center" > ACTUAL MONTHLY SALARY </th>
                  <th class="text-center"> ADJUSTED MONTHLY SALARY </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="subs in data.GenerationSalaryAdjustmentSub">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-left uppercase">{{ subs.name }}</td>
                  <td class="text-left uppercase">{{ subs.item_number }}</td>
                  <td class="text-left uppercase">{{ subs.position_name }}</td>
                  <td class="text-left uppercase">{{ subs.office_name }}</td>
                  <td class="text-center">{{ subs.salary_grade }}</td>
                  <td class="text-center">{{ subs.step }}</td>
                  <td class="text-right">{{ subs.salary | number : 2 }}</td>
                  <td class="text-center">{{ subs.dateHired }}</td>
                  <td class="text-center">{{ subs.date_promotion }}</td>
                  <td class="text-center">{{ subs.step }}</td>
                  <td class="text-center">{{ subs.years }}</td>
                  <td class="text-center">{{ subs.last_step_increment }}</td>
                  <td class="text-center">{{ subs.salary | number : 2 }}</td>
                  <td class="text-center">{{ subs.new_salary | number : 2 }}</td>
                </tr>
                <tr ng-show="data.GenerationSalaryAdjustmentSub == ''">
                  <td colspan="15" class="text-center">No available data</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>  
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<style>
th {
  background-color: #d9edf7;
  position: -webkit-sticky;
  position: sticky;
  top: 0;
  z-index: 2;
}
</style>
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
