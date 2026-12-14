<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> HEADCOUNT REPORT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="export()"><i class="fa fa-file-excel-o"></i> EXPORT </button>
        </div>
      </div>
      <div class="col-md-4">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searchy(searchTxt)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover center vcenter">
          <thead>
            <tr class="bg-info">
              <th> # </th>
              <th class="text-center"> EMPLOYEE NUMBER </th>
              <th class="text-center"> EMPLOYEE NAME </th>
              <th class="text-center"> JOB STATUS </th>
              <th class="text-center"> SCHEDULE STATUS </th>
              <th class="text-center"> DESIGNATION/TITLE </th>
              <th class="text-center"> DEPARTMENT </th>
              <th class="text-center"> SEX </th>
              <th class="text-center"> SALARY </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="uppercase">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
              <td class="text-center uppercase">{{ data.employeeNumber }}</td>
              <td class="text-left uppercase">{{ data.name }}</td>
              <td class="text-center uppercase">{{ data.status }}</td>
              <td class="text-left uppercase">{{ data.statusName }}</td>
              <td class="text-left uppercase">{{ data.designation }}</td>
              <td class="text-left uppercase">{{ data.departmentName }}</td>
              <td class="text-left uppercase">{{ data.gender }}</td>
              <td class="text-right uppercase">{{ data.rate | number : 2 }}</td>
            </tr>
            <tr ng-if = "datas == ''">
              <td class="text-center" colspan = "9">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div>
    <div class="pull-right" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
    </div>
  </div>
</div>
<div class="modal fade" id="advance-search-modal" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog modal-lg">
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
        <div class="clearfix"></div><hr>
        <div class="col-md-6" >
          <div class="form-group">
            <label> JOB STATUS </label>
            <select class="form-control" ng-model="search.job_status">
              <option value=""></option>
              <option value="ACTIVE">ACTIVE</option>
              <option value="INACTIVE">INACTIVE</option>
            </select>
          </div>
        </div>
        <div class="col-md-6" >
          <div class="form-group">
            <label> SCHEDULE STATUS </label>
            <select class="form-control" ng-model="search.statusName" ng-options="opt.id as opt.value for opt in status">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-6" >
          <div class="form-group">
            <label> DEPARTMENT </label>
            <select class="form-control" ng-model="search.departmentName" ng-options="opt.id as opt.value for opt in departments">
              <option value=""></option>
            </select>
          </div>
        </div>
        <div class="col-md-6" >
          <div class="form-group">
            <label> GENDER </label>
            <select class="form-control" ng-model="search.gender">
              <option value=""></option>
              <option value="MALE">MALE</option>
              <option value="FEMALE">FEMALE</option>
            </select>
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