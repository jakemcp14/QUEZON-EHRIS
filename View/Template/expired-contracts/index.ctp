<?php if (hasAccess('viewing of expired contracts/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EXPIRED CONTRACTS </div>
  <div class="panel-body">
    <div class="row">

      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#casuals" role="tab" data-toggle="tab"> CASUALS </a></li>
          <li><a data-target ="#jobOrder" role="tab" data-toggle="tab"> JOB ORDER </a></li>
          <li><a data-target ="#cos" role="tab" data-toggle="tab"> CONTRACT OF SERVICE </a></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active" id="casuals">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min"> 
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('casual/print', $currentUser) || hasAccess('viewing of expired contracts/print', $currentUser)): ?>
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
                    <th class="text-center" rowspan="2">#</th>
                    <th class="text-center" colspan="4">NAME OF APOINTEE/S</th>
                    <th class="text-center" rowspan="2">POSITION TITLE</th>
                    <th class="text-center" rowspan="2">OFFICE</th>
                    <th class="text-center" rowspan="2">EQUIVALENT<br>SALARY/JOB/<br>PAY GRADE</th>
                    <th class="text-center w90px" rowspan="2">MONTHLY<br>WAGE</th>
                    <th class="text-center" colspan="2">PERIOD OF EMPLOYMENT</th>
                    <th class="text-center">NATURE OF APPOINTMENT</th>
                    <th id="action"></th> 
                  </tr>
                  <tr>
                    <th>LAST NAME</th>
                    <th>FIRST NAME</th>
                    <th>NAME<br> EXTENSION<br>(JR/III)</th>
                    <th>MIDDLE NAME</th>
                    <th>FROM<br>(mm/dd/yyyy)</th>
                    <th>TO<br>(mm/dd/yyyy)</th>
                    <th>ORIGINAL/REAPPOINTMENT<br>REEMPLOYMENT</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in casuals">
                    <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                    <td class="uppercase text-left">{{ data.lastName }}</td>
                    <td class="uppercase text-left">{{ data.firstName }}</td>
                    <td class="uppercase text-center">{{ data.extension }}</td>
                    <td class="uppercase text-left">{{ data.middleName }}</td>
                    <td class="uppercase text-center">{{ data.position_name }}</td>
                    <td class="uppercase text-center">{{ data.office_name }}</td>
                    <td class="uppercase text-center">{{ data.salary_grade }}</td>
                    <td class="uppercase text-right">{{ data.daily_wage | number : 2 }}</td>
                    <td class="uppercase text-center">{{ data.from }}</td>
                    <td class="uppercase text-center">{{ data.to }}</td>
                    <td class="uppercase text-center">{{ data.appointment_nature }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('casual/view', $currentUser) || hasAccess('viewing of expired contracts/view', $currentUser)): ?>
                          <a href="#/casuals/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="casuals== null || casuals==''">
                    <td colspan="12" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id})"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginator.pageCount > 0">
              <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
            </div>
          </div>

          <div class="tab-pane" id="jobOrder">
            <div class="clearfix"></div><hr>
            
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('job order/print', $currentUser) || hasAccess('viewing of expired contracts/print', $currentUser)): ?>
                  <button ng-click="printJo()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
              <thead>
                <tr>
                  <th class="text-center" rowspan="2"> #</th>
                  <th class="text-center" rowspan="2"> NAME</th>
                  <th class="text-center" rowspan="2"> POSITION TITLE </th>
                  <th class="text-center" rowspan="2"> MONTHLY<br>WAGE </th>
                  <th class="text-center" colspan="2"> PERIOD OF EMPLOYMENT </th>
                  <th class="text-center" rowspan="2"> FUNDING / CHARGES </th>
                  <th class="text-center" rowspan="2"> OFFICE <br> ASSIGNMENT </th>
                  <th class="w90px" rowspan="2"></th> 
                </tr>
                <tr>
                  <th> FROM <br>(mm/dd/yyyy) </th>
                  <th> TO <br>(mm/dd/yyyy) </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in jos">
                  <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-left">{{ data.employee_name }}</td>
                  <td class="uppercase text-center">{{ data.position_name }}</td>
                  <td class="uppercase text-right">{{ data.daily_wage | number : 2 }}</td>
                  <td class="uppercase text-center">{{ data.from }}</td>
                  <td class="uppercase text-center">{{ data.to }}</td>
                  <td class="uppercase text-right">{{ data.funding_charges | number : 2 }}</td>
                  <td class="uppercase text-center">{{ data.office_name }}</td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('job order/view', $currentUser) || hasAccess('viewing of expired contracts/view', $currentUser)): ?>
                        <a href="#/job-orders/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                      <?php endif ?> 
                    </div>
                  </td>
                </tr>
                <tr ng-show="jos== null || jos==''">
                  <td colspan="13" class="text-center">No available data</td>
                </tr>
              </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_ids })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginator.pageCount > 0">
              <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
            </div>

          </div>
          <div class="tab-pane" id="cos">
            <div class="clearfix"></div><hr>

            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('contract of services/print', $currentUser) || hasAccess('viewing of expired contracts/print', $currentUser)): ?>
                  <button ng-click="printCos()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
                <?php endif ?> 
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
            <div class="col-md-4 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
              <thead>
                <tr>
                  <th class="text-center" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> NAME </th>
                  <th class="text-center" rowspan="2"> POSITION TITLE </th>
                  <th class="text-center" rowspan="2"> MONTHLY<br>WAGE </th>
                  <th class="text-center" colspan="2"> PERIOD OF EMPLOYMENT </th>
                  <th class="text-center" rowspan="2"> FUNDING / CHARGES </th>
                  <th class="text-center" rowspan="2"> OFFICE <br> ASSIGNMENT </th>
                  <th class="w90px" rowspan="2"></th> 
                </tr>
                <tr>
                  <th>FROM<br>(mm/dd/yyyy)</th>
                  <th>TO<br>(mm/dd/yyyy)</th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in cos">
                  <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-left">{{ data.employee_name }}</td>
                  <td class="uppercase text-center">{{ data.position_name }}</td>
                  <td class="uppercase text-right">{{ data.daily_wage | number : 2 }}</td>
                  <td class="uppercase text-center">{{ data.from }}</td>
                  <td class="uppercase text-center">{{ data.to }}</td>
                  <td class="uppercase text-right">{{ data.funding_charges | number : 2 }}</td>
                  <td class="uppercase text-center">{{ data.office_name }}</td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('contract of services/view', $currentUser) || hasAccess('viewing of expired contracts/view', $currentUser)): ?>
                        <a href="#/contract-service/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                      <?php endif ?> 
                    </div>
                  </td>
                </tr>
                <tr ng-show="cos== null || cos==''">
                  <td colspan="12" class="text-center">No available data</td>
                </tr>
              </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id  })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id  })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id  })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id  })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,position_id : position_id  })"><sub>&raquo;&raquo;</sub> </a>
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