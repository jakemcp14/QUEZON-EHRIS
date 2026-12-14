<?php if (hasAccess('employee leave credits/add', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW LEAVE CREDITS </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.LeaveCredit.code" data-validation-engine="validate[required]" disabled="">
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
                    <td style="{{ data.LeaveCredit.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.LeaveCredit.employee_name }}</td>
                    <td style="{{ data.LeaveCredit.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.LeaveCredit.employee_name == undefined">
                      <button class="btn btn-xs btn-sm btn-danger" ng-click="data.LeaveCredit.employee_name = null; data.LeaveCredit.employee_id = null;">
                    </td>
                  </tr>
                </table>
              </div>
            </div>
            <div class="clearfix"></div>
            <hr>
            <h3 class="table-top-title"> LEAVE CREDIT BUILD-UP </h3>
            <div class="clearfix"></div>
            <div class="col-md-6" style="margin-bottom: 5px">
              <button type="button" class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
            </div>
            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th style="width: 15px;">#</th>
                    <th class="text-center"> TYPE OF LEAVE </th>
                    <th class="text-center"> NO. OF LEAVE </th>
                    <th class="text-center"> DATE </th>
                    <th class="text-center"> NOTE </th>
                    <th style="width: 100px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="sub in data.LeaveCreditType">
                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                    <td class="text-left uppercase">{{ sub.leave_type }}</td>
                    <td class="text-center">{{ sub.no_of_leave }}</td>
                    <td class="text-center">{{ sub.date }}</td>
                    <td class="text-left uppercase">{{ sub.note }}</td>
                    <td class="w90px text-center">
                      <div class="btn-group btn-group-xs"></div>
                      <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                      <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                    </td>
                  </tr>
                  <tr ng-if="data.LeaveCreditType == ''">
                    <td class="text-center" colspan="6">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-6">
              <div class="form-group">
                <label> DATE ADDED <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.LeaveCredit.date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> REMARKS <i class="required"></i></label>
                <textarea type="text" class="form-control" ng-model="data.LeaveCredit.remarks"></textarea>
              </div>
            </div>
            <div class="clearfix"></div>
            <hr>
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
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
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

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> LEAVE CREDIT BUILD-UP </h4>
      </div>
      <div class="modal-body">
        <form id="record_form">
          <div class="col-md-12">
            <div class="form-group">
              <label> TYPE OF LEAVE <i class="required">*</i></label>
              <select class="form-control" ng-model="record.leave_id" ng-options="opt.id as opt.value for opt in type_of_leaves" ng-change="getType(record.leave_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NO. OF LEAVE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.no_of_leave" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NOTE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.note" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> LEAVE CREDIT BUILD-UP </h4>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">
          <div class="col-md-12">
            <div class="form-group">
              <label> TYPE OF LEAVE <i class="required">*</i></label>
              <select class="form-control" ng-model="record.leave_id" ng-options="opt.id as opt.value for opt in type_of_leaves" ng-change="getType(record.leave_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NO. OF LEAVE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="record.no_of_leave" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="record.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NOTE <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="record.note" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-computation-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> LEAVE CREDIT COMPUTATION </h4>
      </div>
      <div class="modal-body">
        <form id="computation_form">
          <div class="col-md-12">
            <div class="form-group">
              <label> MONTH <i class="required">*</i></label>
              <input type="text" class="form-control monthpicker" autocomplete="off" ng-model="computation.month" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NO. OF LEAVE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="computation.no_of_leave" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveComputation(computation)"><i class="fa fa-save"></i> SAVE </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-computation-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> LEAVE CREDIT COMPUTATION </h4>
      </div>
      <div class="modal-body">
        <form id="edit_computation_form">
          <div class="col-md-12">
            <div class="form-group">
              <label> MONTH <i class="required">*</i></label>
              <input type="text" class="form-control monthpicker" autocomplete="off" ng-model="computation.month" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NO. OF LEAVE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="computation.no_of_leave" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateComputation(computation)"><i class="fa fa-save"></i> SAVE </button>
        </div>
      </div>
    </div>
  </div>
</div>