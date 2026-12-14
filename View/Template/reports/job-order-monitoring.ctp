<?php if (hasAccess('job order monitoring/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> JOB ORDER MONITORING </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <?php if (hasAccess('job order monitoring/print', $currentUser)): ?>
            <button ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?> 
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
        </div>
      </div>
      <div class="col-md-4 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>          
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; overflow-y:auto;">
        <table class="table table-bordered center">
          <thead>
            <tr class="bg-info">
              <th class="text-center"> # </th>
              <th class="text-center"> ID NO. </th>
              <th class="text-center"> NAME </th>
              <th class="text-center"> POSITION </th>
              <th class="text-center"> DIVISION </th>
              <th class="text-center"> START OF EMPLOYMENT </th>
              <th class="text-center"> DAILY/MONTHLY RATE</th>
              <th class="text-center"> CONTRACT PERIOD </th>
              <th class="text-center"> DATE OF BIRTH </th>
              <th class="text-center"> GENDER </th>
              <th class="text-center"> STATUS </th>
              <th class="text-center"> CONTACT NUMBER </th>
              <th class="text-center"> ADDRESS </th>
              <th class="text-center"> DATE OF SEPARATION </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
              <td class="text-center">{{ data.employeeNumber }}</td>
              <td class="text-left uppercase">{{ data.employee_name }}</td>
              <td class="text-left uppercase">{{ data.position }}</td>
              <td class="text-left uppercase">{{ data.division }}</td>
              <td class="text-center">{{ data.dateHired }}</td>
              <td class="text-right">{{ data.daily_wage | number : 2 }}</td>
              <td class="text-right">{{ data.period }}</td>
              <td class="text-center">{{ data.date_of_birth }}</td>
              <td class="text-center uppercase">{{ data.gender }}</td>
              <td class="text-center uppercase">{{ data.status }}</td>
              <td class="text-center uppercase">{{ data.contact_no }}</td>
              <td class="text-center uppercase">{{ data.address }}</td>
              <td class="text-center uppercase">{{ data.date_separation }}</td>
            </tr>
            <tr ng-show="datas == ''">
              <td colspan="14" class="text-center">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
      <ul class="pagination pull-right">
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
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
                <option value="today">TODAY</option>
                <option value="date">DATE</option>
                <option value="month">MONTH</option>
                <option value="this-month">THIS MONTH</option>
                <option value="custom-range">CUSTOM RANGE</option>>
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
              <span class="input-group-addon"><i class="fa fa-search"></i></span>
              <select class="form-control" ng-model="search.office" ng-options="opt.id as opt.value for opt in offices">
              <option value=""></option>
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