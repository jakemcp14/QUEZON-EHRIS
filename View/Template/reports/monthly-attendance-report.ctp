<?php if (hasAccess('monthly attendance report/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> MONTHLY ATTENDANCE REPORT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
        <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
        <?php if (hasAccess('monthly attendance report/print', $currentUser)): ?>
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
        <?php endif ?>
        <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
      </div>
      <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>        
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="text-center" style="padding:5px 0px">MONTHLY ATTENDANCE REPORT</div>
        <div class="text-center" style="padding:0px 0px 20px 0px">FOR THE MONTH OF {{ currentMonth }}</div>
      </div>  
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered center">
          <thead>
            <tr class="bg-info">
              <th colspan="26">WORKING DAYS ONLY</th>
            </tr>
            <tr class="bg-info">
              <th class="text-center w30px" rowspan="2"> # </th>
              <th class="text-center" rowspan = "2"> EMPLOYEE NAME </th>
              <th class="text-center" ng-repeat = "first in first_half"> {{ first.first_half }} </th>
              <th class="text-center" colspan="2"> TARDY </th>
              <th class="text-center" colspan="2"> UNDERTIME </th>
              <th class="text-center" colspan="2"> ABSENCES </th>
              <th class="text-center" colspan="2"> LEAVE CREDIT BALANCE </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center" ng-repeat = "second in second_half"> {{ second.second_half }} </th>
              <th class="text-center"> NO. </th>
              <th class="text-center"> TOTAL </th>
              <th class="text-center"> NO. </th>
              <th class="text-center"> TOTAL </th>
              <th class="text-center"> LWOP </th>
              <th class="text-center"> W/LEAVE </th>
              <th class="text-center"> SL </th>
              <th class="text-center"> VL </th>
            </tr>
          </thead>
          <tbody ng-repeat="data in employees">
            <tr>
              <td rowspan="2">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
              <td rowspan="2" class="text-left uppercase">{{ data.employee_name }}</td>
              <td class="text-left uppercase" ng-repeat="sub in data.first">{{ sub.first }}</td>
              <td rowspan="2" class="text-right">{{ data.count_tardy }}</td>
              <td rowspan="2" class="text-right">{{ data.total_tardy }}</td>
              <td rowspan="2" class="text-right">{{ data.count_undertime }}</td>
              <td rowspan="2" class="text-right">{{ data.total_undertime }}</td>
              <td rowspan="2" class="text-right">{{ data.lwop }}</td>
              <td rowspan="2" class="text-right">{{ data.lwp }}</td>
              <td rowspan="2" class="text-right">{{ data.sl_balance }}</td>
              <td rowspan="2" class="text-right">{{ data.vl_balance }}</td>
            </tr>
            <tr>
              <td class="text-left uppercase" ng-repeat="sub in data.second">{{ sub.second }}</td>
            </tr>
          </tbody>
          <tbody ng-show="employees == ''">
            <tr>
              <td colspan="26" class="text-center">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div>
    <div class="pull-right" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
    </div>
  </div>
</div>
<?php endif ?>

<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>
<div class="modal fade" id="advance-search-modal">
  <div class="modal-dialog modal-md">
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
                <!-- <option value="today">TODAY</option>
                <option value="date">DATE</option> -->
                <option value="month">MONTH</option>
                <option value="this-month">THIS MONTH</option>
                <!-- <option value="custom-range">CUSTOM RANGE</option>> -->
              </select>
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
        <div class="col-md-12">
          <div class="form-group">
            <label>EMPLOYEE TYPE</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select  class="form-control" ng-model="search.employee_type_id" ng-options="opt.id as opt.value for opt in status" data-validation-engine="validate[required]">
              </select>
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
    </div>
  </div>
</div>