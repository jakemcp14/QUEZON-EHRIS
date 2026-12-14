<?php if (hasAccess('daily time record/index', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DAILY TIME RECORDS </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
          <?php if (hasAccess('daily time record/add', $currentUser)): ?>
            <a href="#/daily-time-record/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
          <?php endif ?>
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <?php if (hasAccess('daily time record/print', $currentUser)): ?>
            <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
          <?php endif ?>
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
        </div>
        <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-search"></i></span>
            <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searchy(searchTxt)">
          </div>
          <sup style="font-color:gray">Press Enter to search</sup>
        </div>
        <div class="clearfix"></div>
        <hr>
        <div class="col-md-12">
          <style>
            .sortable-row td { 
              cursor: move;
              -webkit-user-select: none;
              -moz-user-select: none;
              -ms-user-select: none;
              user-select: none;
            }
            .sortable-row.ui-sortable-helper { opacity: 0.6; background: #f0f0f0; }
            .sortable-row:hover { background: #f5f5f5; }
            .sortable-placeholder { display: table-row; background: #eef3f7; }
            .sortable-placeholder td { visibility: hidden; }
          </style>
          <table class="table table-bordered table-striped table-hover center vcenter">
            <thead>
              <tr class="bg-info">
                <th class="text-center w30px">#</th>
                <th class="text-center"> REFERENCE </th>
                <th class="text-center"> EMPLOYEE TYPE </th>
                <th class="text-center"> MONTH </th>
                <!-- <th class="text-center"> PAY PERIOD </th> -->
                <th class="text-center"> FROM </th>
                <th class="text-center"> TO </th>
                <th class="text-center"> REMARKS </th>
                <th style="width: 110px; min-width: 110px;"></th>
              </tr>
            </thead>
            <tbody id="sortable-dtr-list" class="sortable-tbody">
              <tr ng-repeat="data in dtrs track by data.id" class="sortable-row" data-id="{{ data.id }}">
                <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                <td class="text-center">{{ data.code }}</td>
                <td class="text-left uppercase">{{ data.type }}</td>
                <td class="text-center uppercase">{{ data.month }}</td>
                <!-- <td class="uppercase text-center">
                  <span ng-if="data.selectPeriod == 'first'" class="label label-info">FIRST PERIOD OF {{ data.month }}</span>
                  <span ng-if="data.selectPeriod == 'second'" class="label label-danger">SECOND PERIOD OF {{ data.month }}</span>
                </td> -->
                <td class="text-center uppercase">{{ data.startDate }}</td>
                <td class="text-center uppercase">{{ data.endDate }}</td>
                <td class="text-left uppercase">{{ data.remarks }}</td>
                <td class="text-center" style="width: 110px; min-width: 110px; white-space: nowrap;">
                  <div class="btn-group btn-group-xs">
                    <?php if (hasAccess('daily time record/view', $currentUser)): ?>
                      <a href="#/daily-time-record/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
                    <?php endif ?>
                    <?php if (hasAccess('daily time record/edit', $currentUser)): ?>
                      <a href="#/daily-time-record/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                    <?php endif ?>
                    <?php if (hasAccess('daily time record/delete', $currentUser)): ?>
                      <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                    <?php endif ?>
                  </div>
                </td>
              </tr>
              <tr ng-if="dtrs == ''">
                <td colspan="8" class="text-center">No data available</td>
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
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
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
                <option value="custom-range">CUSTOM RANGE</option>
                <option value="office">ALL OFFICE</option>
              </select>
            </div>
          </div>
          <div class="form-group" ng-show="search.filterBy == 'office'">
            <label>FILTER BY OFFICE</label>
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-list-ul"></i></span>
              <select class="form-control input-sm"
                ng-model="search.filterByOffice"
                ng-options="office.id as office.name for office in getOffice">
                <option value="">-- Select Office --</option>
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