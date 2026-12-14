<?php if (hasAccess('casual report/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PLANTILLA OF CASUAL APPOINTMENTS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#34-d" role="tab" data-toggle="tab">CS FORM No. 34-D</a></li>
          <li><a data-target ="#34-f" role="tab" data-toggle="tab">CS FORM No. 34-F</a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="34-d">
            <div class="clearfix"></div><hr>

            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('casual report/print', $currentUser)): ?>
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
                  <tr>
                    <th class="text-center" colspan="5">NAME OF APPOINTEE/S</th>
                    <th class="text-center" rowspan="2">POSITION TITLE<br> (Do not abbreviate) </th>
                    <th class="text-center" rowspan="2">EQUIVALENT<br>SALARY/JOB/<br>PAY GRADE</th>
                    <th class="text-center w90px" rowspan="2">DAILY<br>WAGE</th>
                    <th class="text-center" colspan="2">PERIOD OF EMPLOYMENT</th>
                    <th class="text-center">NATURE OF APPOINTMENT</th>
                  </tr>
                  <tr>
                    <th class="text-center"></th>
                    <th class="text-center"> Last Name </th>
                    <th class="text-center"> First Name </th>
                    <th class="text-center"> Name<br>Extension<br>(Jr/III) </th>
                    <th class="text-center"> Middle Name </th>
                    <th class="text-center"> From<br>(mm/dd/yyyy) </th>
                    <th class="text-center"> To<br>(mm/dd/yyyy) </th>
                    <th class="text-center"> Original/Reappointment<br>/Remployment</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in casual_d">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="uppercase text-left">{{ data.last_name }}</td>
                    <td class="uppercase text-left">{{ data.first_name }}</td>
                    <td class="uppercase text-center">{{ data.name_extension }}</td>
                    <td class="uppercase text-left">{{ data.middle_name }}</td>
                    <td class="uppercase text-center">{{ data.office_name }}</td>
                    <td class="uppercase text-center">{{ data.salary_grade }}</td>
                    <td class="uppercase text-right">{{ data.daily_wage | number : 2 }}</td>
                    <td class="uppercase text-center">{{ data.from }}</td>
                    <td class="uppercase text-center">{{ data.to }}</td>
                    <td class="uppercase text-center">{{ data.appointment_nature }}</td>
                  </tr>
                  <tr ng-show="casual_d== null || casual_d==''">
                    <td colspan="12" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="casualD({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="casualD({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in cashualDpages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="casualD({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="casualD({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="casualD({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginator.pageCount > 0">
              <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
            </div>

          </div>
          <div class="tab-pane" id="34-f">
            <div class="clearfix"></div><hr>

            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('casual report/print', $currentUser)): ?>
                  <button ng-click="printF()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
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
                  <tr>
                    <th class="text-center" colspan="5">NAME OF APPOINTEE/S</th>
                    <th class="text-center" rowspan="2">POSITION TITLE<br> (Do not abbreviate) </th>
                    <th class="text-center" rowspan="2">EQUIVALENT<br>SALARY/JOB/<br>PAY GRADE</th>
                    <th class="text-center w90px" rowspan="2">DAILY<br>WAGE</th>
                    <th class="text-center" colspan="2">PERIOD OF EMPLOYMENT</th>
                    <th class="text-center">NATURE OF APPOINTMENT</th>
                  </tr>
                  <tr>
                    <th class="text-center"></th>
                    <th class="text-center"> Last Name </th>
                    <th class="text-center"> First Name </th>
                    <th class="text-center"> Name<br>Extension<br>(Jr/III) </th>
                    <th class="text-center"> Middle Name </th>
                    <th class="text-center"> From<br>(mm/dd/yyyy) </th>
                    <th class="text-center"> To<br>(mm/dd/yyyy) </th>
                    <th class="text-center"> Original/Reappointment<br>/Remployment</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in casual_f">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="uppercase text-left">{{ data.last_name }}</td>
                    <td class="uppercase text-left">{{ data.first_name }}</td>
                    <td class="uppercase text-center">{{ data.name_extension }}</td>
                    <td class="uppercase text-left">{{ data.middle_name }}</td>
                    <td class="uppercase text-center">{{ data.office_name }}</td>
                    <td class="uppercase text-center">{{ data.salary_grade }}</td>
                    <td class="uppercase text-right">{{ data.daily_wage | number : 2 }}</td>
                    <td class="uppercase text-center">{{ data.from }}</td>
                    <td class="uppercase text-center">{{ data.to }}</td>
                    <td class="uppercase text-center">{{ data.appointment_nature }}</td>
                  </tr>
                  <tr ng-show="casual_f== null || casual_f==''">
                    <td colspan="12" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="casualF({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="casualF({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in casualFpages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="casualF({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="casualF({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="casualF({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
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
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }

</style>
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