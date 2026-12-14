<?php if (hasAccess('property acknowledgement receipt/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE PROPERTY ACKNOWLEDGEMENT RECEIPT</div>
  <div class="panel-body">
    <form id="form">
      <div class="row">
        <div class="col-md-4">
          <div class="form-group">
            <label> DOC. CODE </label>
            <input type="text" class="form-control" ng-model="data.PropertyAcknowledgementReceipt.doc_code">
          </div>
        </div> 
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="form-group">
            <label> REVISION NO. </label>
            <input type="text" class="form-control" ng-model="data.PropertyAcknowledgementReceipt.revision_no">
          </div>
        </div> 
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="form-group">
            <label> DATE <i class="required">*</i></label>
            <input type="text" class="form-control datepicker" ng-model="data.PropertyAcknowledgementReceipt.date" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="clearfix"></div>
        <div class="col-md-6">
          <div class="form-group">
            <label> ENTITY NAME <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.PropertyAcknowledgementReceipt.entity_name" data-validation-engine="validate[required]">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> FUND CLUSTER <i class="required">*</i></label>
            <select class="form-control uppercase" ng-model="data.PropertyAcknowledgementReceipt.cluster_id" ng-change = "getCluster(data.PropertyAcknowledgementReceipt.cluster_id)" ng-options="opt.id as opt.value for opt in clusters" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> PAR NO. <i class="required">*</i></label>
            <input type="text" class="form-control" ng-model="data.PropertyAcknowledgementReceipt.par_no" data-validation-engine="validate[required]">
          </div>
        </div> 
        <div class="col-md-6">
          <div class="form-group">
            <label> PO NO. <i class="required">*</i></label>
            <select class="form-control" ng-options="opt.id as opt.value for opt in pos"  ng-model="data.PropertyAcknowledgementReceipt.po_id" ng-change="getPoData(data.PropertyAcknowledgementReceipt.po_id)" data-validation-engine="validate[required]">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-6">
          <div class="form-group">
            <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
            <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtReceived" ng-enter="searchReceivedBy({ search: searchTxtReceived })">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> RECEIVED BY <i class="required">*</i></label>
            <table class="table table-bordered">
              <tr>
                <td style="{{ data.PropertyAcknowledgementReceipt.received_by == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.PropertyAcknowledgementReceipt.received_by }}</td>
                <td style="{{ data.PropertyAcknowledgementReceipt.received_by == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.PropertyAcknowledgementReceipt.received_by == undefined">
                  <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.PropertyAcknowledgementReceipt.received_by = null; data.PropertyAcknowledgementReceipt.received_by_id = null;" ng-init="data.PropertyAcknowledgementReceipt.received_by_id = null"><i class="fa fa-times"></i></button>
                </td>
              </tr>  
            </table>  
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
            <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxtIssued" ng-enter="searchIssuedBy({ search: searchTxtIssued })">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label> ISSUED BY <i class="required">*</i></label>
            <table class="table table-bordered">
              <tr>
                <td style="{{ data.PropertyAcknowledgementReceipt.issued_by == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.PropertyAcknowledgementReceipt.issued_by }}</td>
                <td style="{{ data.PropertyAcknowledgementReceipt.issued_by == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.PropertyAcknowledgementReceipt.issued_by == undefined">
                  <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.PropertyAcknowledgementReceipt.issued_by = null; data.PropertyAcknowledgementReceipt.issued_by_id = null;" ng-init="data.PropertyAcknowledgementReceipt.issued_by_id = null"><i class="fa fa-times"></i></button>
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
                <th class="w30px text-center"> # </th>
                <th class="text-center"> QUANTITY </th>
                <th class="text-center"> UNIT </th>   
                <th class="text-center"> DESCRIPTION </th>
                <th class="text-center"> PROPERTY NUMBER </th>   
                <th class="text-center"> DATE AQUIRED </th>
                <th class="text-center">AMOUNT</th>
              </tr>
            </thead>
            <tbody ng-repeat="par in data.PropertyAcknowledgementReceiptSub">
              <tr ng-repeat="parSub in par.StockSub">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="uppercase text-center">{{ parSub.qty }}</td>
                <td class="uppercase text-center">{{ par.um }}</td>
                <td class="uppercase text-left">{{ par.item_name }} - {{ par.description }}</td>
                <td class="text-center">{{ parSub.stock_no }}</td>
                <td class="text-center">{{ par.date_aquired }}</td>
                <td class="uppercase text-right">{{ par.item_price | number : 2 }}</td>
              </tr>
              <tr ng-if="data.PropertyAcknowledgementReceiptSub == ''">
                <td colspan="7" class="text-center">No data available</td>
              </tr> 
            </tbody>         
          </table>
        </div>
        
      </div><!-- ./row -->
    </form><!-- /form -->
    <hr>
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
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedReceived(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxtReceived})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxtReceived })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxtReceived })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxtReceived })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxtReceived })">&raquo;&raquo;</a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataReceived(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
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
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selectedIssued(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxtIssued})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxtIssued })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxtIssued })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxtIssued })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxtIssued })">&raquo;&raquo;</a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeDataIssued(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>
