<?php if (hasAccess('canvass/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> CANVASS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8 btn-group">
        <?php if (hasAccess('canvass/add', $currentUser)): ?>
          <a href="#/canvass/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
        <?php endif ?>
        <?php if (hasAccess('canvass/print', $currentUser)): ?>
           <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
        <?php endif ?>
        <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
        <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-cog"></i> ADVANCE SEARCH</button>
      </div> 
      <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
        </div>
        <sup>Please press Enter to search</sup>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped shares-table table-condensed content-loader table-wrapper-scroll-y my-custom-scrollbar">
          <thead>
            <tr>
              <th colspan="7" class="text-right">GRAND TOTAL</th>
              <th class="text-right"> {{ total.sub_total  | number : 2 }} </th> 
              <th></th>
              <th></th>
            </tr>
            <tr class="bg-info">
              <th class="w30px text-center">#</th>
              <th class="text-center"> CANVASS NO. </th>
              <th class="text-center"> PR NO. </th>
              <th class="text-center"> SUPPLIER NAME </th> 
              <th class="text-center"> ITEM DESCRIPTION </th> 
              <th class="text-center"> QTY </th>
              <th class="text-center"> ITEM PRICE </th>
              <th class="text-center"> TOTAL PRICE </th> 
              <th class="text-center"> GRAND TOTAL </th>               
              <th class="text-center" style="width:  200px"> DATE & TIME </th> 
              <th class="text-center w90px"> ACTION </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="text-center">{{ (paginator.page - 1) * paginator.limit +  $index + 1 }}</td>
              <td class="text-center">{{ data.canvass_no }}</td>
              <td class="text-center">{{ data.pr_no }}</td>
              <td  class="uppercase">{{ data.supplier_name }}</td>
              <td class="text-left uppercase">
                <div ng-repeat="datax in data.subs">{{ datax.item_name }} - {{ datax.description }}</div>
              </td>
              <td class="text-left uppercase">
                <div ng-repeat="datax in data.subs">{{ datax.qty }}</div>
              </td>
              <td class="text-right">
                <div ng-repeat="datax in data.subs" style="font-size:12px">{{ datax.item_price | number : 2 }}</div>
              </td>
              <td class="text-right">
                <div ng-repeat="datax in data.subs" style="font-size:12px">{{ datax.total_price | number : 2 }}</div>
              </td>
              <td class="uppercase text-right">{{ data.sub_total_price | number  : 2 }}</td>
              <td class="uppercase text-center">{{ data.created }}</td>
              <td class="text-center">
                <?php if (hasAccess('canvass/view', $currentUser)): ?>
                  <div class="btn-group btn-group-xs">
                    <a href="#/canvass/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                  </div>
                <?php endif ?>
              </td>
            </tr>
            <tr ng-if="datas == ''">
              <td colspan="11" class="text-center">No data available</td>
            </tr> 
          </tbody>         
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt, dateFrom: dateFrom, dateTo: dateTo })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt, dateFrom: dateFrom, dateTo: dateTo })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt, dateFrom: dateFrom, dateTo: dateTo })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt, dateFrom: dateFrom, dateTo: dateTo })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt, dateFrom: dateFrom, dateTo: dateTo })"><sub>&raquo;&raquo;</sub> </a>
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
                  <option value="department">DEPARTMENT</option>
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