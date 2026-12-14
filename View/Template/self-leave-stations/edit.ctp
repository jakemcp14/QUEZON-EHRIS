<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PERMIT TO LEAVE STATION APPLICATION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="clearfix"></div>
          <div class="col-md-12">
            <div class="form-group">
              <label>REFERENCE NUMBER <i class="required">*</i></label>
              <input type="text" disabled="" autocomplete="off" class="form-control" ng-model="data.LeaveStation.ref_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMPLOYEE NAME <i class="required">*</i></label>
              <input type="text" disabled="" autocomplete="off" class="form-control" ng-model="data.LeaveStation.employee_name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EMPLOYEE NUMBER <i class="required">*</i></label>
              <input type="text" disabled="" autocomplete="off" class="form-control" ng-model="data.LeaveStation.employee_number" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.LeaveStation.date_filed" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>CONTACT NUMBER<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.LeaveStation.contact_number" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>LEAVE STATION DATE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.LeaveStation.leave_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>RETURN STATION DATE<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.LeaveStation.return_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>DESIGNATION<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.LeaveStation.designation" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>LEAVE STATION TIME<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.LeaveStation.leave_time" data-validation-engine="validate[required]" id="canvass_time">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label>RETURN STATION TIME<i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.LeaveStation.return_time" data-validation-engine="validate[required]" id="canvass_time">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>PURPOSE<i class="required">*</i></label>
              <textarea autocomplete="off" class="form-control" ng-model="data.LeaveStation.purpose" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>ADDRESS DURING ABSENCE<i class="required">*</i></label>
              <textarea autocomplete="off" class="form-control" ng-model="data.LeaveStation.address" data-validation-engine="validate[required]"></textarea>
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