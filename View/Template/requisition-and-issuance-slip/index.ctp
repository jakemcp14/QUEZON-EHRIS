<?php if (hasAccess('requisition and issuance slip/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> REQUISITION AND ISSUANCE SLIP MANAGEMENT </div>
  <div class="panel-body">
    <div class="row">
            
      <div class="col-md-8 btn-group">
        <?php if (hasAccess('requisition and issuance slip/add', $currentUser)): ?>
          <a href="#/requisition-and-issuance-slip/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
        <?php endif ?>
        <?php if (hasAccess('requisition and issuance slip/print', $currentUser)): ?>
           <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
        <?php endif ?>
        <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
        <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="load()"><i class="fa fa-refresh"></i> RELOAD</button> 
      </div>  
      <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="search(searchTxt)">
        </div>
        <sup>Please press Enter to search</sup>
      </div>    
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered">
          <thead>
            <tr class="bg-info">
              <th class="w30px text-center">#</th>
              <th class="text-center">MIF NO.</th>
              <th class="text-center">DEPARTMENT</th> 
              <th class="text-center">PROPERTY NO.</th> 
              <th class="text-center">ITEM DESCRIPTION</th> 
              <th class="text-center">UNIT</th> 
              <th class="text-center">QTY</th> 
              <th class="text-center">DATE & TIME</th>  
              <th class="text-center">STATUS</th>              
              <th class="w90px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="text-center">{{ (paginator.page - 1) * paginator.limit +  $index + 1 }}</td>
              <td class="uppercase text-center">{{ data.mif_no }}</td>
              <td class="uppercase text-left">{{ data.division_code }}</td>
              <td class="text-center">
                <div ng-repeat="sub in data.subs">{{ sub.RequisitionAndIssuanceSlipSub.item_no }}</div>
              </td>
              <td class="text-left uppercase">
                <div ng-repeat="sub in data.subs">{{ sub.RequisitionAndIssuanceSlipSub.item_name }} - {{ sub.RequisitionAndIssuanceSlipSub.description }}</div>
              </td>
              <td class="text-center uppercase">
                <div ng-repeat="sub in data.subs">{{ sub.RequisitionAndIssuanceSlipSub.um }}</div>
              </td>
              <td class="text-center uppercase">
                <div ng-repeat="sub in data.subs">{{ sub.RequisitionAndIssuanceSlipSub.qty }}</div>
              </td>
              <td class="uppercase text-center">{{ data.created  }}</td>
              <td class="uppercase text-center">
                <span class="label label-primary"  ng-if="data.approved_by_id != null">APPROVED</span>
                <span class="label label-warning"  ng-if="data.approved_by_id == null">PENDING</span>
              </td>
              <td class="text-center">
                <?php if (hasAccess('property - acceptance and inspection report/view', $currentUser)): ?>
                <div class="btn-group btn-group-xs">
                    <a href="#/requisition-and-issuance-slip/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                </div>
                <?php endif ?>
              </td>
            </tr>
            <tr ng-if="datas == ''">
              <td colspan="9" class="text-center">No data available</td>
            </tr>
          </tbody>    
        </table>
      </div>
    </div>

    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="paginationLoad({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="paginationLoad({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="paginationLoad({ page: page.number, search: searchTxt })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="paginationLoad({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="paginationLoad({ page: paginator.pageCount, search: searchTxt })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>

    <div class="clearfix"></div>
        
    <div class="pull-right" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
    </div>

  </div>
</div>

<?php endif ?>

<div class="modal fade" id="advance-search-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title">ADVANCE SEARCH</h4>
            </div>
            <div class="modal-body">
              <div class="col-md-12">
                <div class="form-group">
                    <label>FILTER BY</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-list-ul"></i></span>
                      <select class="form-control input-sm" ng-model="search.filterBy">
                        <option value="date">DATE</option>
                        <option value="today">TODAY</option>
                        <option value="month">MONTH</option>
                        <option value="this-month">THIS MONTH</option>
                        <option value="custom-range">CUSTOM RANGE</option>
                      </select>
                    </div>
                  </div>
              </div>

              <div ng-show="search.filterBy == 'custom-range'">
                <div class="col-md-12">
                  <div class="input-group input-daterange">
                      <input type="text" class="form-control input-sm uppercase" ng-model="search.startDate">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      <input type="text" class="form-control input-sm uppercase" ng-model="search.endDate">
                  </div>
                </div>  
              </div>  

              <div ng-show="search.filterBy == 'month'">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>MONTH</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input type="text" class="form-control monthpicker input-sm uppercase" ng-model="search.month">
                      </div>
                  </div>
                </div>
              </div>
              
              <div ng-show="search.filterBy == 'date'">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>DATE</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input type="text" class="form-control datepicker input-sm uppercase" ng-model="search.date">
                      </div>
                  </div>
                </div>
              </div>
              
              
            </div>
            <div class="modal-footer">
              <div class="btn-group btn-group-sm pull-right btn-min">
                <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
                <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilter(search)"> SEARCH</button>
              </div> 
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div>

<style>

  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
</style>