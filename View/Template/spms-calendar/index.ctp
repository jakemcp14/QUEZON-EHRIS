<?php if (hasAccess('spms calendar/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> STRATEGIC PERFORMANCE MANAGEMENT SYSTEM (SPMS) CALENDAR </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('spms calendar/add', $currentUser)): ?>
            <a href="#/spms-calendar/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
          <?php endif ?>
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <?php if (hasAccess('spms calendar/print', $currentUser)): ?>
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
            <tr class="bg-info">
              <th class="w30px" rowspan="2" >#</th>
              <th class="text-center" style="width: 20%" rowspan="2"> ACTIVITY </th>
              <th class="text-center" rowspan="2"> PERSON/UNIT<br>RESPONSIBLE </th>
              <th class="text-center" rowspan="2"> SUBMIT TO </th>
              <th class="text-center" colspan="3"> {{ last_year }} </th>
              <th class="text-center" colspan="12"> {{ current_year }} SCHEDULE </th>
              <th class="text-center" style="width: 10%"></th> 
            </tr>
            <tr>
              <th>OCT.</th>
              <th>NOV.</th>
              <th>DEC.</th>
              <th>JAN.</th>
              <th>FEB.</th>
              <th>MAR.</th>
              <th>APR.</th>
              <th>MAY.</th>
              <th>JUN.</th>
              <th>JUL.</th>
              <th>AUG.</th>
              <th>SEP.</th>
              <th>OCT.</th>
              <th>NOV.</th>
              <th>DEC.</th>
            </tr>
          </thead>
          <tbody ng-repeat="data in datas">
            <tr>
              <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
              <th class="text-left" colspan="18">{{ data.activity }}</th>
              <td>
                <div class="btn-group btn-group-xs">
                  <?php if (hasAccess('spms calendar/view', $currentUser)): ?>
                    <a href="#/spms-calendar/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                  <?php endif ?>
                  <?php if (hasAccess('spms calendar/edit', $currentUser)): ?>
                    <a href="#/spms-calendar/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                  <?php endif ?>
                  <?php if (hasAccess('spms calendar/delete', $currentUser)): ?>
                    <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  <?php endif ?>
                </div>
              </td>
            </tr>
            <tr ng-repeat="subs in data.subs" ng-if = "subs.type == 'N/A'">
              <th class="w30px"></th>
              <td class="text-left" id="activity">{{ subs.activity }}</td>
              <td class="text-left" id="responsible">{{ subs.responsible }}</td>
              <td class="text-left" id="submit_to">{{ subs.submit_to }}</td>
              <td class="text-center">{{ subs.ly_oct }}</td>
              <td class="text-center">{{ subs.ly_nov }}</td>
              <td class="text-center">{{ subs.ly_dec }}</td>
              <td class="text-center">{{ subs.cy_jan }}</td>
              <td class="text-center">{{ subs.cy_feb }}</td>
              <td class="text-center">{{ subs.cy_mar }}</td>
              <td class="text-center">{{ subs.cy_apr }}</td>
              <td class="text-center">{{ subs.cy_may }}</td>
              <td class="text-center">{{ subs.cy_jun }}</td>
              <td class="text-center">{{ subs.cy_jul }}</td>
              <td class="text-center">{{ subs.cy_aug }}</td>
              <td class="text-center">{{ subs.cy_sep }}</td>
              <td class="text-center">{{ subs.cy_oct }}</td>
              <td class="text-center">{{ subs.cy_nov }}</td>
              <td class="text-center">{{ subs.cy_dec }}</td>
              <th class="w30px"></th>
            </tr>
            <tr>
              <th class="text-center" colspan="20">1st Semester (January - June)</th>
            </tr>
            <tr ng-repeat="subs in data.subs" ng-if = "subs.type == '1st Semester (January - June)'">
              <th class="w30px"></th>
              <td class="text-left" id="activity">{{ subs.activity }}</td>
              <td class="text-left" id="responsible">{{ subs.responsible }}</td>
              <td class="text-left" id="submit_to">{{ subs.submit_to }}</td>
              <td class="text-center">{{ subs.ly_oct }}</td>
              <td class="text-center">{{ subs.ly_nov }}</td>
              <td class="text-center">{{ subs.ly_dec }}</td>
              <td class="text-center">{{ subs.cy_jan }}</td>
              <td class="text-center">{{ subs.cy_feb }}</td>
              <td class="text-center">{{ subs.cy_mar }}</td>
              <td class="text-center">{{ subs.cy_apr }}</td>
              <td class="text-center">{{ subs.cy_may }}</td>
              <td class="text-center">{{ subs.cy_jun }}</td>
              <td class="text-center">{{ subs.cy_jul }}</td>
              <td class="text-center">{{ subs.cy_aug }}</td>
              <td class="text-center">{{ subs.cy_sep }}</td>
              <td class="text-center">{{ subs.cy_oct }}</td>
              <td class="text-center">{{ subs.cy_nov }}</td>
              <td class="text-center">{{ subs.cy_dec }}</td>
              <th class="w30px"></th>
            </tr>
            <tr>
              <th class="text-center" colspan="20">2nd Semester (July - December)</th>
            </tr>
            <tr ng-repeat="subs in data.subs" ng-if = "subs.type == '2nd Semester (July - December)'">
              <th class="w30px"></th>
              <td class="text-left" id="activity">{{ subs.activity }}</td>
              <td class="text-left" id="responsible">{{ subs.responsible }}</td>
              <td class="text-left" id="submit_to">{{ subs.submit_to }}</td>
              <td class="text-center">{{ subs.ly_oct }}</td>
              <td class="text-center">{{ subs.ly_nov }}</td>
              <td class="text-center">{{ subs.ly_dec }}</td>
              <td class="text-center">{{ subs.cy_jan }}</td>
              <td class="text-center">{{ subs.cy_feb }}</td>
              <td class="text-center">{{ subs.cy_mar }}</td>
              <td class="text-center">{{ subs.cy_apr }}</td>
              <td class="text-center">{{ subs.cy_may }}</td>
              <td class="text-center">{{ subs.cy_jun }}</td>
              <td class="text-center">{{ subs.cy_jul }}</td>
              <td class="text-center">{{ subs.cy_aug }}</td>
              <td class="text-center">{{ subs.cy_sep }}</td>
              <td class="text-center">{{ subs.cy_oct }}</td>
              <td class="text-center">{{ subs.cy_nov }}</td>
              <td class="text-center">{{ subs.cy_dec }}</td>
              <th class="w30px"></th>
            </tr>
          </tbody>
          <tr ng-show="datas == ''">
            <td colspan="19" class="text-center">No available data</td>
          </tr>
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

<style type="text/css">
  #activity {
    text-transform: lowercase;
  }
  #activity:first-letter {
    text-transform: capitalize;
  }
  #responsible {
    text-transform: lowercase;
  }
  #responsible:first-letter {
    text-transform: capitalize;
  }
  #submit_to {
    text-transform: lowercase;
  }
  #submit_to:first-letter {
    text-transform: capitalize;
  }
</style>