<?php if (hasAccess('vehicle management/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VEHICLE MANAGEMENT </div>
  <div class="panel-body">
    <div class="row">

      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#vehicles" role="tab" data-toggle="tab"> VEHICLES </a></li>
          <li><a data-target ="#drivers" role="tab" data-toggle="tab"> DRIVERS </a></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active" id="vehicles">
            <div class="clearfix"></div><hr>
            <div class="col-md-6">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('vehicle management/add', $currentUser)): ?>
                <a href="#/vehicle-management/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
                <?php endif ?> 
                <!-- <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a> -->
                <?php if (hasAccess('vehicle management/print', $currentUser)): ?>
                <!-- <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button> -->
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
                <thread>
                  <tr class="bg-info">
                    <th class="w10px" style="width: 10px">#</th>
                    <th>PLATE NO.</th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                    <td class="text-left">{{ data.plate_no }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('vehicle management/view', $currentUser)): ?>
                        <!-- <a href="#/vehicle-management/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>  -->
                        <?php endif ?>
                        <?php if (hasAccess('vehicle management/edit', $currentUser)): ?>
                        <a href="#/vehicle-management/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?> 
                        <?php if (hasAccess('vehicle management/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?> 
                      </div>
                    </td> 
                   </tr>
                    <tr ng-show="datas == null || datas == ''">
                      <td colspan="5">No available data</td>
                    </tr>
                </tbody>
              </table>
            </div>
            <div>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
                </li>
                <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
            </div>
          </div>

          <div class="tab-pane" id="drivers">
            <div class="clearfix"></div><hr>
            <div class="col-md-6">
              <div class="btn-group btn-group-sm btn-min">
                <?php if (hasAccess('vehicle management/add', $currentUser)): ?>
                <a href="#/drivers/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
                <?php endif ?> 
                <!-- <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a> -->
                <?php if (hasAccess('vehicle management/print', $currentUser)): ?>
                <!-- <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button> -->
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
                <thread>
                  <tr class="bg-info">
                    <th class="w10px" style="width: 10px">#</th>
                    <th>DRIVER NAME</th>
                    <th class="w90px"></th>
                  </tr>
                </thread>
                <tbody>
                  <tr ng-repeat="data in datasDriver">
                    <td class="text-center">{{ (paginatorDriver.page - 1 ) * paginatorDriver.limit + $index + 1 }}</td>
                    <td class="text-left">{{ data.name }}</td>
                    <td>
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('vehicle management/view', $currentUser)): ?>
                        <!-- <a href="#/vehicle-management/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>  -->
                        <?php endif ?>
                        <?php if (hasAccess('vehicle management/edit', $currentUser)): ?>
                        <a href="#/drivers/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                        <?php endif ?> 
                        <?php if (hasAccess('vehicle management/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="removeDriver(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?> 
                      </div>
                    </td> 
                   </tr>
                    <tr ng-show="datasDriver == null || datasDriver == ''">
                      <td colspan="5">No available data</td>
                    </tr>
                </tbody>
              </table>
            </div>
            <div>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !paginatorDriver.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginatorDriver.page - 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
                </li>
                <li ng-repeat="page in pagesDriver" class="pagination-page {{ paginatorDriver.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !paginatorDriver.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="load({ page: paginatorDriver.page + 1, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="load({ page: paginatorDriver.pageCount, search: strSearch, date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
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


