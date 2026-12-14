<?php if (hasAccess('pwd report/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> MONTHLY REPORT ON ABSORPTION RATE and NUMBER OF PWD ELIGIBLES EMPLOYED </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <?php if (hasAccess('pwd report/print', $currentUser)): ?>
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
          <?php endif ?>
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
        </div>
      </div>
      <div class="col-md-4 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>          
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered center">
          <thead>
            <tr>
              <th class="w30px" rowspan="2"> No. </th>
              <th class="text-center" rowspan="2"> Name of Appointee<br>(Last Name, First Name MI) </th>
              <th class="text-center" rowspan="2"> SEX<br>(Male or<br>Female) </th>
              <th class="text-center" rowspan="2"> POSITION TITLE </th>
              <th class="text-center" rowspan="2"> LEVEL </th>
              <th class="text-center" rowspan="2"> Date of  Appointment </th>
              <th class="text-center" rowspan="2"> Nature of<BR>Appointment </th>
              <th class="text-center" rowspan="2"> Eligibility Used </th>
              <th class="text-center" rowspan="2"> Date of  Examination (CSE-<br>PPT) or Date of Grant of<br>Eligibility  (SPELS) </th>
              <th class="text-center" colspan="2"> PWD </th>
            </tr>
            <tr>
              <th class="text-center"> Y or N </th>
              <th class="text-center"> Disability </th>
            </tr>
            <tr>
              <td class="text-center" colspan="2">(col 1)</td>
              <td class="text-center">(col 2)</td>
              <td class="text-center">(col 3)</td>
              <td class="text-center">(col 4)</td>
              <td class="text-center">(col 5)</td>
              <td class="text-center">(col 6)</td>
              <td class="text-center">(col 7)</td>
              <td class="text-center">(col 8)</td>
              <td class="text-center">(col 9)</td>
              <td class="text-center">(col 10)</td>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in employees">
              <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
              <td class="text-left uppercase">{{ data.name }}</td>
              <td class="text-left uppercase">{{ data.sex }}</td>
              <td class="text-left uppercase">{{ data.position }}</td>
              <td class="text-left uppercase">{{ data.level }}</td>
              <td class="text-left uppercase">{{ data.date_of_appointment }}</td>
              <td class="text-left uppercase">{{ data.nature }}</td>
              <td class="text-left uppercase">{{ data.eligibility }}</td>
              <td class="text-left uppercase">{{ data.date_of_examination }}</td>
              <td class="text-center">{{ data.status }}</td>
              <td class="text-left uppercase">{{ data.disability }}</td>
            </tr>
            <tr ng-show="employees == ''">
              <td colspan="12" class="text-center">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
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
        <div class="col-md-12">
          <div class="form-group">
            <label>OFFICE</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select class="form-control input-sm uppercase" ng-model="search.office_id" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
              </select>
              </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <label>POSITION</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <select class="form-control input-sm uppercase" ng-model="search.position_id" ng-options="opt.id as opt.value for opt in positions" data-validation-engine="validate[required]">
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