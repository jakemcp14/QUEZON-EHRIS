<?php if (hasAccess('sss contributions/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SSS CONTRIBUTIONS</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#contributions" role="tab" data-toggle="tab">CONTRIBUTIONS</a></li>
          <li><a data-target ="#payables" role="tab" data-toggle="tab">LOAN PAYABLES</a></li>
        </ul>
      </div>
      <div class="tab-content">
        <div class="tab-pane active" id="contributions">
          <div class="clearfix"></div><hr>
          <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
            <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" value= "1" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
            <?php if (hasAccess('sss contributions/print', $currentUser)): ?>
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
            <div class="text-center" style="padding:5px 0px">SSS  CONTRIBUTIONS</div>
            <div class="text-center uppercase">FOR THE MONTH OF {{ month }}</div>
          </div>  
          <div class="clearfix"></div><hr>  

          <div class="col-md-12" style="width:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover center vcenter">
              <thead>
                <tr>
                  <th class="text-right" colspan="3">GRAND TOTAL</th>
                  <th class="text-right">{{ contribution_total.first | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.second | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.gross | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.ee_regular | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.ee_mandatory | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.total_ee | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.er_regular | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.er_mandatory | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.er_employee | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.total_er | number : 2 }}</th>
                  <th class="text-right">{{ contribution_total.totalContribution | number : 2 }}</th>
                </tr>
                <tr>
                  <th class="text-center w30px" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> SSS NO. </th>
                  <th class="text-center" rowspan="2"> EMPLOYEE NAME </th>
                  <th class="text-center" rowspan="2"> {{ first_cutOff }} </th>
                  <th class="text-center" rowspan="2"> {{ second_cutOff }} </th>
                  <th class="text-center" rowspan="2"> GROSSPAY </th>
                  <th class="text-center" colspan="3"> EE </th>
                  <th class="text-center" colspan="4"> ER </th>
                  <th class="text-center" rowspan="2"> TOTAL CONTRIBUTION </th>
                </tr>
                <tr>
                  <th class="text-center"> REGULAR <br> SS </th>
                  <th class="text-center"> MANDATORY <br> PROVIDENT FUND </th>
                  <th class="text-center"> TOTAL EE </th>
                  <th class="text-center"> REGULAR <br> SS </th>
                  <th class="text-center"> MANDATORY <br> PROVIDENT FUND </th>
                  <th class="text-center"> EC </th>
                  <th class="text-center"> TOTAL ER </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in contribution">
                  <td class="text-center">{{ (contribution_paginator.page - 1) * contribution_paginator.limit + $index + 1 }}</td>
                  <td class="text-center center">{{ data.sss }}</td>
                  <td class="text-left uppercase">{{ data.name }}</td>
                  <td class="text-right">{{ data.first_cutOff | number : 2 }}</td>
                  <td class="text-right">{{ data.second_cutOff | number : 2 }}</td>
                  <td class="text-right">{{ data.gross | number : 2 }}</td>
                  <td class="text-right">{{ data.ee_regular | number : 2 }}</td>
                  <td class="text-right">{{ data.ee_mandatory | number : 2 }}</td>
                  <td class="text-right">{{ data.total_ee | number : 2 }}</td>
                  <td class="text-right">{{ data.er_regular | number : 2 }}</td>
                  <td class="text-right">{{ data.er_mandatory | number : 2 }}</td>
                  <td class="text-right">{{ data.er_employee | number : 2 }}</td>
                  <td class="text-right">{{ data.total_er | number : 2 }}</td>
                  <td class="text-right">{{ data.total | number:2 }}</td>
                </tr>
                <tr ng-if="contribution == ''">
                  <td colspan="14">No data available.</td>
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
        <div class="tab-pane" id="payables">
          <div class="clearfix"></div><hr>
          <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
            <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" value= "1" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
            <?php if (hasAccess('sss contributions/print', $currentUser)): ?>
            <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="printContractual()"><i class="fa fa-print"></i> PRINT</button> 
            <?php endif ?>
            <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
          </div>
          <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
            <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
            <sup style="font-size:10px;color:gray">Press Enter to search</sup>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="text-center" style="padding:5px 0px">SSS LOAN PAYABLE</div>
            <div class="text-center uppercase">FOR THE MONTH OF {{ month }}</div>
          </div>  
          <div class="clearfix"></div><hr>
          <div class="col-md-12" style="width:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover center vcenter">
              <thead>
                <tr>
                  <th class="text-right" colspan="3">GRAND TOTAL</th>
                  <th class="text-right">{{ payable_total | number : 2 }}</th>
                </tr>
                <tr>
                  <th class="text-center w30px"> # </th>
                  <th class="text-center"> SSS NO. </th>
                  <th class="text-center"> EMPLOYEE NAME </th>
                  <th class="text-center"> AMOUNT </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in payable">
                  <td class="text-center">{{ (payable_paginator.page - 1) * payable_paginator.limit + $index + 1 }}</td>
                  <td class="text-center center">{{ data.sss }}</td>
                  <td class="text-left uppercase">{{ data.name }}</td>
                  <td class="text-right">{{ data.amount | number : 2 }}</td>
                </tr>
                <tr ng-if="payable == ''">
                  <td colspan="4">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-12">
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadPayable({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate, loan_type_id : loan_type_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !payable_paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadPayable({ page: payable_paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate, loan_type_id : loan_type_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in payable_pages" class="pagination-page {{ payable_paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="loadPayable({ page: page.number, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate, loan_type_id : loan_type_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !payable_paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="loadPayable({ page: payable_paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate, loan_type_id : loan_type_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="loadPayable({ page: payable_paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate, loan_type_id : loan_type_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="payable_paginator.pageCount > 0">
              <sup class="text-primary">Page {{ payable_paginator.pageCount > 0 ? payable_paginator.page : 0 }} out of {{ payable_paginator.pageCount }}</sup>
            </div>
          </div>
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