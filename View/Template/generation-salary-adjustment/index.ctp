<?php if (hasAccess('notice of salary adjustments/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NOTICE OF SALARY ADJUSTMENT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#pending" role="tab" data-toggle="tab">PENDING</a></li>
          <li><a data-target ="#approved" role="tab" data-toggle="tab">APPROVED</a></li>
          <li><a data-target ="#disapproved" role="tab" data-toggle="tab">DISAPPROVED</a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="pending">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <?php if (hasAccess('notice of salary adjustments/add', $currentUser)): ?>
                <a href="#/generation-salary-adjustment/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?>
              <?php if (hasAccess('notice of step increments/add', $currentUser)): ?>
                <a href="#/generation-salary-adjustment/add-multiple" class="btn btn-info btn-sm btn-min"><i class="fa fa-plus"></i> ADD MULTIPLE </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('notice of salary adjustments/print', $currentUser)): ?>
                <button ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>          
            <div class="clearfix"></div><hr>
            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w10px">#</th>
                    <th class="text-center">CODE</th>
                    <th class="text-center">EMPLOYEE NAME</th>
                    <th class="text-center">ACTUAL JG</th>
                    <th class="text-center">ADJUSTED JG</th>
                    <th class="text-center">EFFECTIVITY DATE</th>
                    <th class="text-center">PLANTILLA POSITION</th>
                    <th class="text-center">OFFICE</th>
                    <th class="text-center">STATUS</th>
                    <th class="w90px"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="uppercase text-center">{{ data.code }}</td>
                    <td class="uppercase text-left">{{ data.name }}</td>
                    <td class="uppercase text-center">{{ data.actual_sg }}</td>
                    <td class="uppercase text-center">{{ data.adjusted_sg }}</td>
                    <td class="uppercase text-center">{{ data.date }}</td>
                    <td class="uppercase text-left">{{ data.position }}</td>
                    <td class="uppercase text-left">{{ data.office }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 2" class="label label-danger"> DISAPPROVED </span>
                      <span ng-if="data.status == 1" class="label label-primary"> APPROVED </span>
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('notice of salary adjustments/view', $currentUser)): ?>
                          <a href="#/generation-salary-adjustment/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('notice of salary adjustments/edit', $currentUser)): ?>
                          <a href="#/generation-salary-adjustment/edit/{{ data.id }}" class="btn btn-primary" ng-disabled = "data.status != 0" title="EDIT"><i class="fa fa-edit"></i></a> 
                        <?php endif ?>
                        <?php if (hasAccess('notice of salary adjustments/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" ng-disabled = "data.status != 0" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datas== null || datas==''">
                    <td colspan="10" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="pending({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="pending({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="pending({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="pending({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="pending({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginator.pageCount > 0">
                <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="approved">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('notice of salary adjustments/print', $currentUser)): ?>
                <button ng-click="printApproved()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>       
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w10px">#</th>
                    <th class="text-center">CODE</th>
                    <th class="text-center">EMPLOYEE NAME</th>
                    <th class="text-center">ACTUAL JG</th>
                    <th class="text-center">ADJUSTED JG</th>
                    <th class="text-center">EFFECTIVITY DATE</th>
                    <th class="text-center">PLANTILLA POSITION</th>
                    <th class="text-center">OFFICE</th>
                    <th class="text-center">STATUS</th>
                    <th class="w90px"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datasApproved">
                    <td class="text-center">{{ (paginatorApproved.page - 1) * paginatorApproved.limit + $index + 1 }}</td>
                    <td class="uppercase text-center">{{ data.code }}</td>
                    <td class="uppercase text-left">{{ data.name }}</td>
                    <td class="uppercase text-center">{{ data.actual_sg }}</td>
                    <td class="uppercase text-center">{{ data.adjusted_sg }}</td>
                    <td class="uppercase text-center">{{ data.date }}</td>
                    <td class="uppercase text-left">{{ data.position }}</td>
                    <td class="uppercase text-left">{{ data.office }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 2" class="label label-danger"> DISAPPROVED </span>
                      <span ng-if="data.status == 1" class="label label-primary"> APPROVED </span>
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('notice of salary adjustments/view', $currentUser)): ?>
                          <a href="#/generation-salary-adjustment/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datasApproved== null || datasApproved==''">
                    <td colspan="10" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="approved({ page: 1, search: strSearchApproved, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginatorApproved.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="approved({ page: paginatorApproved.page - 1, search: strSearchApproved, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                </li>
                <li ng-repeat="page in pagesApproved" class="pagination-page {{ paginatorApproved.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="approved({ page: page.number, search: strSearchApproved, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginatorApproved.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="approved({ page: paginatorApproved.page + 1, search: strSearchApproved, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="approved({ page: paginatorApproved.pageCount, search: strSearchApproved, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginatorApproved.pageCount > 0">
                <sup class="text-primary">Page {{ paginatorApproved.pageCount > 0 ? paginatorApproved.page : 0 }} out of {{ paginatorApproved.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="disapproved">
            <div class="clearfix"></div><hr>
            <div class="col-md-8 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
              <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <?php if (hasAccess('notice of salary adjustments/print', $currentUser)): ?>
                <button ng-click="printDisapproved()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 pull-right">
              <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searching(strSearch)">
              <sup style="font-size:10px;color:gray">Press Enter to search</sup>
            </div>    
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered center">
                <thead>
                  <tr class="bg-info">
                    <th class="w10px">#</th>
                    <th class="text-center">CODE</th>
                    <th class="text-center">EMPLOYEE NAME</th>
                    <th class="text-center">ACTUAL JG</th>
                    <th class="text-center">ADJUSTED JG</th>
                    <th class="text-center">EFFECTIVITY DATE</th>
                    <th class="text-center">PLANTILLA POSITION</th>
                    <th class="text-center">OFFICE</th>
                    <th class="text-center">STATUS</th>
                    <th class="w90px"></th> 
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datasDisapproved">
                    <td class="text-center">{{ (paginatorDisapproved.page - 1) * paginatorDisapproved.limit + $index + 1 }}</td>
                    <td class="uppercase text-center">{{ data.code }}</td>
                    <td class="uppercase text-left">{{ data.name }}</td>
                    <td class="uppercase text-center">{{ data.actual_sg }}</td>
                    <td class="uppercase text-center">{{ data.adjusted_sg }}</td>
                    <td class="uppercase text-center">{{ data.date }}</td>
                    <td class="uppercase text-left">{{ data.position }}</td>
                    <td class="uppercase text-left">{{ data.office }}</td>
                    <td class="w90px text-center">
                      <span ng-if="data.status == 2" class="label label-danger"> DISAPPROVED </span>
                      <span ng-if="data.status == 1" class="label label-primary"> APPROVED </span>
                      <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
                    </td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('notice of salary adjustments/view', $currentUser)): ?>
                          <a href="#/generation-salary-adjustment/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-show="datasDisapproved== null || datasDisapproved==''">
                    <td colspan="10" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-md-12">
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="disapproved({ page: 1, search: strSearchDisapproved, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginatorDisapproved.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="disapproved({ page: paginatorDisapproved.page - 1, search: strSearchDisapproved, date: dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
                </li>
                <li ng-repeat="page in pagesDisapproved" class="pagination-page {{ paginatorDisapproved.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="disapproved({ page: page.number, search: strSearchDisapproved, date: dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginatorDisapproved.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="disapproved({ page: paginatorDisapproved.page + 1, search: strSearchDisapproved, date: dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="disapproved({ page: paginatorDisapproved.pageCount, search: strSearchDisapproved, date: dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="paginatorDisapproved.pageCount > 0">
                <sup class="text-primary">Page {{ paginatorDisapproved.pageCount > 0 ? paginatorDisapproved.page : 0 }} out of {{ paginatorDisapproved.pageCount }}</sup>
              </div>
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

<div class="modal fade" id="advance-search-modal-approved">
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
                <input type="text" class="form-control monthpicker2 input-sm uppercase" ng-model="search.month">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilterApproved(search)"> SEARCH</button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="advance-search-modal-disapproved">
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
                <input type="text" class="form-control monthpicker3 input-sm uppercase" ng-model="search.month">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilterDisapproved(search)"> SEARCH</button>
        </div> 
      </div>
    </div>
  </div>
</div>

<!-- <div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i>	SALARY ADJUSTMENT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
            <a href="#/generation-salary-adjustment/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD NEW </a>
            <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" value= "1" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
            <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button> 
            <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
        </div>
      </div>
      <div class="col-md-4 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="searchy(strSearch)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>          
      <div class="clearfix"></div>
      <hr>
      <div class="col-md-12">
        <table class="table table-bordered center">
        <thead>
            <tr class="bg-info">
              <th class="w10px">#</th>
              <th class="text-center">CODE</th>
              <th class="text-center">EMPLOYEE NAME</th>
              <th class="text-center">EFFECTIVITY DATE</th>
              <th class="text-center">PLANTILLA POSITION</th>
              <th class="text-center">OFFICE</th>
              <th class="text-center">STATUS</th>
              <th class="w90px"></th> 
            </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in salary_adjustments">
              <td>{{ $index+1 }}</td>
              <td class="uppercase text-center">{{ data.code }}</td>
              <td class="uppercase text-left">{{ data.name }}</td>
              <td class="uppercase text-center">{{ data.date }}</td>
              <td class="uppercase text-left">{{ data.position }}</td>
              <td class="uppercase text-left">{{ data.office }}</td>
              <td class="w90px text-center">
                <span ng-if="data.status == 2" class="label label-success"> DISAPPROVED </span>
                <span ng-if="data.status == 1" class="label label-info"> APPROVED </span>
                <span ng-if="data.status == 0" class="label label-warning"> PENDING </span>
              </td>
              <td>
                <div class="btn-group btn-group-xs">
                  <a href="#/generation-salary-adjustment/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                  <a href="#/generation-salary-adjustment/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                </div>
              </td>
          </tr>
          <tr ng-show="salary_adjustments== null || salary_adjustments==''">
            <td colspan="6" class="text-center">No available data</td>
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
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch })">{{ page.number }}</a>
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
 -->