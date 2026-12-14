<?php if (hasAccess('philhealth contributions/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PHILHEALTH CONTRIBUTIONS</div>
  <div class="panel-body">
    <div class="row">
    
      
      <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
        <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" value= "1" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
        <?php if (hasAccess('philhealth contributions/print', $currentUser)): ?>
        <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button> 
        <?php endif ?>
        <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
      </div>
      <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="text-center" style="padding:5px 0px">PHILHEALTH  CONTRIBUTIONS</div>
        <div class="text-center uppercase">FOR THE MONTH OF {{ month }}</div>
      </div>  
      <div class="clearfix"></div><hr>  

      <div class="col-md-12" style="width:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover center vcenter">
          <thead>
            <tr>
              <th class="text-right" colspan="3">GRAND TOTAL</th>
              <th class="text-right">{{ contribution_total.gross | number : 2 }}</th>
              <th class="text-right">{{ contribution_total.ee | number : 2 }}</th>
              <th class="text-right">{{ contribution_total.er | number : 2 }}</th>
              <th class="text-right">{{ contribution_total.grandTotal | number : 2 }}</th>
            </tr>
            <tr>
              <th class="text-center w30px" rowspan="2"> # </th>
              <th class="text-center" rowspan="2"> EMPLOYEE NAME </th>
              <th class="text-center" rowspan="2"> EMPLOYEE PHILHEALTH NO. </th>
              <th class="text-center" rowspan="2"> GROSSPAY </th>
              <th class="text-center" colspan="2"> MEDICARE </th>
              <th class="text-center" rowspan="2"> PHIL-HEALTH </th>
            </tr>
            <tr>
              <th class="text-center"> EE SHARE </th>
              <th class="text-center"> ER SHARE </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in contribution">
              <td class="text-center">{{ (contribution_paginator.page - 1) * contribution_paginator.limit + $index + 1 }}</td>
              <td class="text-left uppercase">{{ data.name }}</td>
              <td class="text-center center">{{ data.philhealth_no }}</td>
              <td class="text-right">{{ data.gross | number : 2 }}</td>
              <td class="text-right">{{ data.ee | number:2 }}</td>
              <td class="text-right">{{ data.er | number:2 }}</td>
              <td class="text-right">{{ data.total | number:2 }}</td>
            </tr>
            <tr ng-if="contribution == ''">
              <td colspan="7">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="col-md-12">
        <ul class="pagination pull-right">
          <li class="pagination-page">
            <a href="javascript:void(0)" ng-click="loadContribution({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
          </li>
          <li class="prevPage {{ !contribution_paginator.prevPage? 'disabled':'' }}">
            <a href="javascript:void(0)" ng-click="loadContribution({ page: contribution_paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
          </li>
          <li ng-repeat="page in contribution_pages" class="pagination-page {{ contribution_paginator.page == page.number ? 'active':''}}" >
            <a href="javascript:void(0)" class="text-center" ng-click="loadContribution({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
          </li>
          <li class="nextPage {{ !contribution_paginator.nextPage? 'disabled':'' }}">
            <a href="javascript:void(0)" ng-click="loadContribution({ page: contribution_paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
          </li>
          <li class="pagination-page">
            <a href="javascript:void(0)" ng-click="loadContribution({ page: contribution_paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
          </li>
        </ul>
        <div class="clearfix"></div>
        <div class="pull-right" ng-show="contribution_paginator.pageCount > 0">
          <sup class="text-primary">Page {{ contribution_paginator.pageCount > 0 ? contribution_paginator.page : 0 }} out of {{ contribution_paginator.pageCount }}</sup>
        </div>
      </div>
        
       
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
                <!-- <option value="today">TODAY</option> -->
                <!-- <option value="date">DATE</option> -->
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