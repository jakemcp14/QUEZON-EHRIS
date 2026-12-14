<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i>	CUMULATIVE RECORDS OF COMPENSATORY OVERTIME CREDITS/COMPENSATORY TIME OFF </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button> 
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="load()"><i class="fa fa-refresh"></i> RELOAD</button>
        </div>
      </div>        
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr>
              <th style="width: 15px;">#</th>
              <th class="text-center"> PERIOD </th>
              <th class="text-center"> EARNED </th>
              <th class="text-center"> USED </th>
              <th class="text-center"> BALANCE </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.LeaveCreditComputationCoc">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-center">{{ sub.particulars }}</td>
              <td class="text-center">{{ sub.vl_earned | number : 3 }}</td>
              <td class="text-center">{{ sub.vl_wp | number : 3 }}</td>
              <td class="text-center">{{ sub.vl_balance | number : 3 }}</td>
            </tr>
            <tr ng-if="data.LeaveCreditComputationCoc == ''">
              <td class="text-center" colspan="5">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,office_id : office_id , position_id : position_id })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div>
  </div>
</div>