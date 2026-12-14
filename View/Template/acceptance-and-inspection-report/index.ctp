 <?php if (hasAccess('acceptance and inspection report/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ACCEPTANCE AND INSPECTION REPORT </div>
  <div class="panel-body">
    <div class="row">

      <div class="col-md-8 btn-group">
        <?php if (hasAccess('acceptance and inspection report/add', $currentUser)): ?>
          <a href="#/acceptance-and-inspection-report/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW </a>
        <?php endif ?>
        <?php if (hasAccess('acceptance and inspection report/print', $currentUser)): ?>
          <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
        <?php endif ?>
        <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
        <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
      </div>  

      <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
        </div>
        <sup>Please press Enter to search</sup>
      </div>

      <div class="clearfix"></div><hr>

      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
          <thead>
            <tr class="bg-info">
              <th class="w30px text-center">#</th>
              <th class="text-center"> AIR NO.</th>
              <th class="text-center"> ENTITY NAME </th> 
              <th class="text-center"> REQUESTING OFFICE </th> 
              <th class="text-center"> TYPE OF REQUEST </th> 
              <th class="text-center"> REFERENCE NO. </th> 
              <th class="text-center"> PO NO. </th> 
              <th class="text-center"> DATE & TIME </th>  
              <th class="text-center"> STATUS </th>              
              <th class="w90px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="text-center">{{ (paginator.page - 1) * paginator.limit +  $index + 1 }}</td>
              <td class="text-center">{{ data.air_no }}</td>
              <td class="text-left uppercase">{{ data.entity_name }}</td>
              <td class="text-left uppercase">{{ data.request }}</td>
              <td class="text-center">{{ data.type }}</td>
              <td class="text-center">{{ data.request_no }}</td>
              <td class="text-center">{{ data.po_no }}</td>
              <td class="text-center">{{ data.date }}</td>
              <td class="w90px text-center">
                <span ng-if="data.status == 4" class="label label-success"> CONFIRMED </span>
                <span ng-if="data.status == 3" class="label label-danger"> CANCELLED </span>
                <span ng-if="data.status == 2" class="label label-danger"> DISAPPROVED </span>
                <span ng-if="data.status == 1" class="label label-primary"> APPROVED </span>
                <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
              </td>
              <td class="text-center">
                <?php if (hasAccess('acceptance and inspection report/view', $currentUser)): ?>
                <div class="btn-group btn-group-xs">
                    <a href="#/acceptance-and-inspection-report/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                </div>
                <?php endif ?>
              </td>
            </tr>
            <tr ng-if="datas == ''">
              <td colspan="10" class="text-center">No data available</td>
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
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>