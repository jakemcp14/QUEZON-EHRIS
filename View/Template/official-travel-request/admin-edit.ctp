<?php if (hasAccess('official travel instruction sheet authorization/add', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT OFFICIAL TRAVEL PURPOSE SHEET AUTHORIZATION </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label> CONTROL NO. <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.OfficialTravelRequest.reference" data-validation-engine="validate[required]" disabled="">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> DATE FILED <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" id="date" ng-model="data.OfficialTravelRequest.date_filed" data-validation-engine="validate[required]">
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
                    <td style="{{ data.OfficialTravelRequest.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.OfficialTravelRequest.employee_name }}</td>
                    <td style="{{ data.OfficialTravelRequest.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.OfficialTravelRequest.employee_name == undefined">
                      <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.OfficialTravelRequest.employee_name = null; data.OfficialTravelRequest.employee_id = null;" ng-init="data.OfficialTravelRequest.employee_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>
                </table>
              </div>
            </div>
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center" colspan="2">EMPLOYEE INFORMATION</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                    <td class="text-left uppercase">{{ data.OfficialTravelRequest.emp_num }}</td>
                  </tr>
                  <tr>
                    <th class="text-left"> EMPLOYEE NAME </th>
                    <td class="text-left uppercase">{{ data.OfficialTravelRequest.employee_name }}</td>
                  </tr>
                  <tr>
                    <th class="text-left"> POSITION </th>
                    <td class="text-left uppercase">{{ data.OfficialTravelRequest.position }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-6">
              <div class="form-group">
                <label> DESTINATION <i class="required">*</i></label>
                <textarea type="text" class="form-control uppercase" ng-model="data.OfficialTravelRequest.destination" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> ADDRESS <i class="required">*</i></label>
                <textarea type="text" class="form-control uppercase" ng-model="data.OfficialTravelRequest.address" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> PURPOSE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.OfficialTravelRequest.instruction" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="Deliver letter/policy">Deliver letter/policy</option>
                  <option value="Get policy/endorsement/bond">Get policy/endorsement/bond</option>
                  <option value="Deliver check/s; Issue OR">Deliver check/s; Issue OR</option>
                  <option value="Collect check/s; Issue OR">Collect check/s; Issue OR</option>
                  <option value="Mimeograph Service">Mimeograph Service</option>
                  <option value="Mail letter/s">Mail letter/s</option>
                  <option value="Buy postage Stamp">Buy postage Stamp</option>
                  <option value="Send telegram">Send telegram</option>
                  <option value="Others">Others, please specify</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group" ng-show="data.OfficialTravelRequest.instruction === 'Others'">
                <label> OTHER PURPOSE <i class="required">*</i></label>
                <textarea type="text" class="form-control uppercase" ng-model="data.OfficialTravelRequest.other_instruction" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> ETD DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" id="date" ng-model="data.OfficialTravelRequest.etd_date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> ETD TIME <i class="required">*</i></label>
                <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.OfficialTravelRequest.etd_time" data-validation-engine="validate[required]" id="time">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> ETA DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" id="date" ng-model="data.OfficialTravelRequest.eta_date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> ETA TIME <i class="required">*</i></label>
                <input type="text" autocomplete="off" class="form-control clockpicker" ng-model="data.OfficialTravelRequest.eta_time" data-validation-engine="validate[required]" id="time">
              </div>
            </div>

          </div>
        </form>
        <div class="clearfix"></div>
        <hr>


        <!-- FILE UPLOAD SECTION -->
        <div class="col-md-6">
          <div class="form-group">
            <label> CURRENT FILE </label>
            <div ng-show="data.OfficialTravelRequest.file_upload_name">
              <div class="input-group">
                <input type="text" class="form-control" value="{{ data.OfficialTravelRequest.file_upload_name }}" disabled>
              </div>
            </div>
            <div ng-hide="data.OfficialTravelRequest.file_upload_name">
              <input type="text" class="form-control" value="No file uploaded" disabled>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> UPLOAD NEW FILE </label>
            <input type="file" class="form-control" id="file_upload" file-model="data.OfficialTravelRequest.new_file_upload">
          </div>
        </div>
        <div class="col-md-6" ng-show="data.OfficialTravelRequest.new_file_upload_name">
          <div class="form-group">
            <label> NEW FILE SELECTED </label>
            <div class="input-group">
              <input type="text" class="form-control" ng-model="data.OfficialTravelRequest.new_file_upload_name" disabled>
              <span class="input-group-btn">
                <button class="btn btn-danger" type="button" ng-click="removeNewFile()">
                  <i class="fa fa-times"></i>
                </button>
              </span>
            </div>
          </div>
        </div>
        <!-- END FILE UPLOAD SECTION -->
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