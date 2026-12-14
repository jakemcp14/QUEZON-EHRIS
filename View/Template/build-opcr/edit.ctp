<?php if (hasAccess('build-opcr/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE OPCR </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label> REFERNCE NUMBER </label>
              <input disabled type="text" class="form-control" ng-model="data.BuildOpcr.code">
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtHead" ng-enter="searchHead({ search: searchTxtHead })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> HEAD AGENCY <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.BuildOpcr.head_agency == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.BuildOpcr.head_agency }}</td>
                  <td style="{{ data.BuildOpcr.head_agency == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.BuildOpcr.head_agency == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.BuildOpcr.head_agency = null; data.BuildOpcr.head_agency_id = null;" ng-init="data.BuildOpcr.head_agency_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtDept" ng-enter="searchDept({ search : searchTxtDept })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DEPARTMENT HEAD <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.BuildOpcr.dept_head == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.BuildOpcr.dept_head }}</td>
                  <td style="{{ data.BuildOpcr.dept_head == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.BuildOpcr.dept_head == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.BuildOpcr.dept_head = null; data.BuildOpcr.dept_head_id = null;" ng-init="data.BuildOpcr.dept_head_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PMT <i class="required">*</i></label>
              <input  type="text" class="form-control" ng-model="data.BuildOpcr.pmt" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE PERIOD FROM <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.BuildOpcr.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE PERIOD TO <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.BuildOpcr.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button type="button" class="btn btn-sm btn-primary" ng-click="addStrategy()"><i class="fa fa-plus"></i>&nbsp; ADD STRATEGY </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> STRATEGIC PRIORITIES </th>
                  <th style="width: 100px" ></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.BuildOpcrStrategy">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.strategy }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editStrategy($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeStrategy($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.BuildOpcrStrategy == ''">
                  <td class="text-center" colspan="3">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp; ADD CORE FUNCTIONS </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> MAJOR FINAL OUTPUT (MFO) </th>
                  <th class="text-center"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
                  <th class="text-center"> ALLOTED BUDGET </th>
                  <th class="text-center"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
                  <th style="width: 100px"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"></th>
                  <th class="text-left"> CORE FUNCTIONS </th>
                  <th class="text-center" colspan="4" ></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.BuildOpcrRecord">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.mfo }}</td>
                  <td class="text-left uppercase">{{ sub.target }}</td>
                  <td class="text-left uppercase">{{ sub.alloted_budget }}</td>
                  <td class="text-left uppercase">{{ sub.division }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.BuildOpcrRecord == ''">
                  <td class="text-center" colspan="6">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addSupport()"><i class="fa fa-plus"></i>&nbsp; ADD SUPPORT FUNCTION </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> MAJOR FINAL OUTPUT (MFO) </th>
                  <th class="text-center"> SUCCESS INDICATORS (TARGETS + MEASURES) </th>
                  <th class="text-center"> ALLOTED BUDGET </th>
                  <th class="text-center"> DIVISION/INDIVIDUALS ACCOUNTABLES </th>
                  <th style="width: 100px"></th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center"></th>
                  <th class="text-left"> SUPPORT FUNCTIONS </th>
                  <th class="text-center" colspan="4" ></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.BuildOpcrSupport">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left uppercase">{{ sub.mfo }}</td>
                  <td class="text-left uppercase">{{ sub.target }}</td>
                  <td class="text-left uppercase">{{ sub.alloted_budget }}</td>
                  <td class="text-left uppercase">{{ sub.division }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSupport($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSupport($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.BuildOpcrSupport == ''">
                  <td class="text-center" colspan="6">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.BuildOpcr.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.BuildOpcr.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button type="button" class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<div class="modal fade" id="add-strategy-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD STRATEGIC PRIORITY </h4>
      </div>
      <div class="modal-body">
        <form id="strategy-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> STRATEGY <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="strategy.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveStrategy(strategy)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-strategy-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT STRATEGIC PRIORITY </h4>
      </div>
      <div class="modal-body">
        <form id="edit-strategy-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> STRATEGY <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="strategy.strategy" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateStrategy(strategy)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> MFO/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ALLOTED BUDGET <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.alloted_budget" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/INDIVIDUALS ACCOUNTABLES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveRecord(record)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> MFO/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ALLOTED BUDGET <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.alloted_budget" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/INDIVIDUALS ACCOUNTABLES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateRecord(record)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-support-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD SUPPORT </h4>
      </div>
      <div class="modal-body">
        <form id="support-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> MFO/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ALLOTED BUDGET <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="support.alloted_budget" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/INDIVIDUALS ACCOUNTABLES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveSupport(support)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-support-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT SUPPORT </h4>
      </div>
      <div class="modal-body">
        <form id="edit-support-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> MFO/PAP <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.mfo" data-validation-engine="validate[required]"></textarea>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> SUCCESS INDICATOR TARGET + MEASURES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.target" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ALLOTED BUDGET <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="support.alloted_budget" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DIVISION/INDIVIDUALS ACCOUNTABLES <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="support.division" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateSupport(support)">SAVE</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="searched-employee-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxtHead }})</i></h4>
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
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedHead(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchHead({ page: 1 ,search: searchTxtHead})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchHead({ page: paginator.page - 1, search: searchTxtHead })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchHead({ page: page.number, search: searchTxtHead })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchHead({ page: paginator.page + 1, search: searchTxtHead })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchHead({ page: paginator.pageCount, search: searchTxtHead })">&raquo;&raquo;</a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataHead(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>



<div class="modal fade" id="searched-employee1-modal">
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
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedDept(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchDept({ page: 1 ,search: searchConfirmee})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchDept({ page: paginator.page - 1, search: searchConfirmee })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchDept({ page: page.number, search: searchConfirmee })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchDept({ page: paginator.page + 1, search: searchConfirmee })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchDept({ page: paginator.pageCount, search: searchConfirmee })">&raquo;&raquo;</a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataDept(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>
