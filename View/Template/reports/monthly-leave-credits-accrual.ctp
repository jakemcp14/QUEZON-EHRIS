<?php if (hasAccess('monthly leave credits accrual/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> MONTHLY LEAVE CREDITS ACCRUAL </div>
  <div class="panel-body">
    <div class="row">

      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#vl" role="tab" data-toggle="tab">VL ACCRUAL</a></li>
          <li><a data-target ="#sl" role="tab" data-toggle="tab">SL ACCRUAL</a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="vl">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('monthly attendance report/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printVl()"><i class="fa fa-print"></i> PRINT </button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>        
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <div class="text-center" style="padding:5px 0px">SCHEDULE OF OF ACCRUAL OF VACATION LEAVE</div>
              <div class="text-center" style="padding:0px 0px 20px 0px">AS OF {{ currentMonth }}</div>
            </div>  
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-right" colspan="4">TOTAL</th>
                    <th class="text-right">{{ totalVl | number : 2}}</th>
                  </tr>
                  <tr class="bg-info">
                    <th class="text-center w30px"> # </th>
                    <th class="text-center"> NAME OF EMPLOYEES </th>
                    <th class="text-center"> EARNED VL </th>
                    <th class="text-center"> RATE/DAY </th>
                    <th class="text-center"> TOTAL </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in dataVL">
                    <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.employee_name }}</td>
                    <td class="text-right">{{ data.balance | number : 3 }}</td>
                    <td class="text-right">{{ data.rate }}</td>
                    <td class="text-right">{{ data.total | number : 2 }}</td>
                  </tr>
                  <tr ng-show="dataVL == ''">
                    <td colspan="26" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginator.pageCount > 0">
                <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="sl">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('monthly attendance report/print', $currentUser)): ?>
                <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printSl()"><i class="fa fa-print"></i> PRINT </button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>        
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <div class="text-center" style="padding:5px 0px">SCHEDULE OF OF ACCRUAL OF SICK LEAVE</div>
              <div class="text-center" style="padding:0px 0px 20px 0px">AS OF {{ currentMonth }}</div>
            </div>  
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-right" colspan="4">TOTAL</th>
                    <th class="text-right">{{ totalSl | number : 2}}</th>
                  </tr>
                  <tr class="bg-info">
                    <th class="text-center w30px"> # </th>
                    <th class="text-center"> NAME OF EMPLOYEES </th>
                    <th class="text-center"> EARNED SL </th>
                    <th class="text-center"> RATE/DAY </th>
                    <th class="text-center"> TOTAL </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in dataSL">
                    <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.employee_name }}</td>
                    <td class="text-right">{{ data.balance | number : 3 }}</td>
                    <td class="text-right">{{ data.rate }}</td>
                    <td class="text-right">{{ data.total | number : 2 }}</td>
                  </tr>
                  <tr ng-show="dataSL == ''">
                    <td colspan="26" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate,employee_type_id : employee_type_id,office_id:office_id })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginator.pageCount > 0">
                <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
              </div>
            </div>
          </div>

        </div>
      </div>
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
            <label>OFFICE</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select  class="form-control" ng-model="search.office_id" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
              </select>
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