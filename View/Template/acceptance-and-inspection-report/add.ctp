<?php if (hasAccess('property - acceptance and inspection report/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ADD ACCEPTANCE AND INSPECTION REPORT </div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> AIR NO <i class="required">*</i></label>
            <input type="text" disabled="" class="form-control" ng-model="data.AcceptanceAndInspectionReport.air_no" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-4">
          <div class="form-group">
            <label> TYPE OF REQUEST <i class="required">*</i></label>
            <select class="form-control uppercase" ng-model="data.AcceptanceAndInspectionReport.type" ng-change = "getType(data.AcceptanceAndInspectionReport.type)">
              <option value=""></option>
              <option value="PAR">PAR</option>
              <option value="ICS">ICS</option>
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> {{ data.AcceptanceAndInspectionReport.type }} NO. <i class="required">*</i></label>
            <select selectize ng-model="data.AcceptanceAndInspectionReport.request_id"  ng-change="getData(data.AcceptanceAndInspectionReport.request_id)" ng-options="opt.id as opt.value for opt in requests" data-validation-engine="validate[required]"></select>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-center" colspan="2"> PURCHASE ORDER INFORMATION</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th class="text-right" style="width: 15%;"> DIVISION : </th>
                <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.division_name }}</td>
              </tr>
              <tr>
                <th class="text-right"> SECTION : </th>
                <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.section_name }}</td>
              </tr>
              <tr>
                <th class="text-right"> PO NO : </th>
                <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.po_no }}</td>
              </tr>
              <tr>
                <th class="text-right"> PO DATE : </th>
                <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.po_date }}</td>
              </tr>
              <tr>
                <th class="text-right"> ENTITY NAME : </th>
                <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.entity_name }}</td>
              </tr>
              <tr>
                <th class="text-right"> FUND CLUSTER : </th>
                <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.cluster }}</td>
              </tr>
              <tr>
                <th class="text-right"> SUPPLIER NAME : </th>
                <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.supplier_name }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE FILED <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.AcceptanceAndInspectionReport.date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label> INVOICE NO. <i class="required">*</i></label>
            <input type="text" class="form-control" autocomplete="off" ng-model="data.AcceptanceAndInspectionReport.si_no" data-validation-engine="validate[required]">
          </div>
        </div>  
        <div class="col-md-4">
          <div class="form-group">
            <label> INVOICE DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.AcceptanceAndInspectionReport.si_date" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-6">
          <div class="form-group">
            <label> ACCEPTANCE <i class="required">*</i></label>
            <select class="form-control" data-validation-engine="validate[required]" ng-model="data.AcceptanceAndInspectionReport.accepted" >
              <option value="PARTIAL">PARTIAL</option>
              <option value="COMPLETE">COMPLETE</option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>INSPECTED/VERIFIED<i class="required">*</i></label>
            <select class="form-control" data-validation-engine="validate[required]" ng-model="data.AcceptanceAndInspectionReport.verified">
              <option value="yes">YES</option>
              <option value="no">NO</option>
            </select>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-6">
          <div class="form-group">
            <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
            <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtInspection" ng-enter="searchInspection({ search: searchTxtInspection })">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> NAME INSPECTION COMMITTEE <i class="required">*</i></label>
            <table class="table table-bordered">
              <tr>
                <td style="{{ data.AcceptanceAndInspectionReport.inspect_comm == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.AcceptanceAndInspectionReport.inspect_comm }}</td>
                <td style="{{ data.AcceptanceAndInspectionReport.inspect_comm == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.AcceptanceAndInspectionReport.inspect_comm == undefined">
                  <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.AcceptanceAndInspectionReport.inspect_comm = null; data.AcceptanceAndInspectionReport.inspect_comm_id = null;" ng-init="data.AcceptanceAndInspectionReport.inspect_comm_id = null"><i class="fa fa-times"></i></button>
                </td>
              </tr>  
            </table>  
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
            <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtCustodian" ng-enter="searchCustodian({ search: searchTxtCustodian })">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> PROPERTY CUSTODIAN <i class="required">*</i></label>
            <table class="table table-bordered">
              <tr>
                <td style="{{ data.AcceptanceAndInspectionReport.prop_custodian == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.AcceptanceAndInspectionReport.prop_custodian }}</td>
                <td style="{{ data.AcceptanceAndInspectionReport.prop_custodian == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.AcceptanceAndInspectionReport.prop_custodian == undefined">
                  <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.AcceptanceAndInspectionReport.prop_custodian = null; data.AcceptanceAndInspectionReport.prop_custodian_id = null;" ng-init="data.AcceptanceAndInspectionReport.prop_custodian_id = null"><i class="fa fa-times"></i></button>
                </td>
              </tr>  
            </table>  
          </div>
        </div>

        <div class="col-md-12">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th class="bg-info" colspan="8"> ITEMS </th>
              </tr>
              <tr>
                <th class="w30px">
                  <input icheck type="checkbox" ng-init="selectAll = false" ng-model="selectAllItem" ng-change="selectallitems()">
                </th> 
                <th class="w30px">#</th>
                <th class="text-center" style="width: 180px"> STOCK/ PROPERTY NO. </th>
                <th class="text-center"> DESCRIPTION </th>
                <th class="text-center"> UNIT </th>
                <th class="text-center"> QTY </th>
                <th class="text-center"> UNIT VALUE </th>
                <th class="text-center" style="width: 200px"> DATE PURCHASED </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.AcceptanceAndInspectionReportSub">
                <td>
                  <input icheck type="checkbox" ng-init="sub.selected = false" ng-model="sub.selected">
                </td> 
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center uppercase">{{ sub.stock_no }}</td>
                <td class="text-left uppercase">{{ sub.item_name }} - {{ sub.description }}</td>
                <td class="text-center uppercase">{{ sub.um }}</td>
                <td class="text-center">{{ sub.qty }}</td>
                <td class="text-right">{{ sub.item_price | number : 2 }}</td>
                <td class="text-center">{{ sub.date_aquired }}</td>
              </tr>
              <tr ng-if="data.AcceptanceAndInspectionReportSub == ''">
                <td colspan="8" class="text-center">No data available...</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-6">
          <div class="form-group">
            <label>DATE INSPECTED<i class="required">*</i></label>
            <input type="text"  class="form-control datepicker" ng-model="data.AcceptanceAndInspectionReport.date_inspected" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>DATE RECEIVED<i class="required">*</i></label>
            <input type="text"  class="form-control datepicker" ng-model="data.AcceptanceAndInspectionReport.date_receive" data-validation-engine="validate[required]">
          </div>
        </div>
      </div><!-- ./row -->
    </form><!-- /form -->
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <button class="btn btn-danger btn-sm btn-min" ng-click="cancel()">CANCEL</button>
          <button class="btn btn-primary btn-sm btn-min" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>

<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>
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
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedInspection(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxtInspection})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxtInspection })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxtInspection })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxtInspection })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxtInspection })">&raquo;&raquo;</a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataInspection(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK </button>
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
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedCustodian(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxtCustodian})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxtCustodian })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxtCustodian })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxtCustodian })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxtCustodian })">&raquo;&raquo;</a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataCustodian(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>