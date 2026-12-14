<?php if (hasAccess('step increment monitoring/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> STEP INCREMENT MONITORING  </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#masterlist" role="tab" data-toggle="tab"> MASTERLIST </a></li>
          <li><a data-target ="#peryear" role="tab" data-toggle="tab"> PER YEAR </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="masterlist">
            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH </a>
                <?php if (hasAccess('step increment monitoring/print', $currentUser)): ?>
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
                  <tr class="bg-info">
                    <th class="text-center"> # </th>
                    <th class="text-center"> NAME </th>
                    <th class="text-center"> ITEM NUMBER </th>
                    <th class="text-center"> POSITION </th>
                    <th class="text-center"> LOCATION OF ITEM </th>
                    <th class="text-center"> SG </th>
                    <th class="text-center"> STEP </th>
                    <th class="text-center"> RATE </th>
                    <th class="text-center"> DATE OF ASSUMPTION </th>
                    <th class="text-center"> LAST DATE OF PROMOTION </th>
                    <th class="text-center"> LWOP </th>
                    <th class="text-center"> STEP 2 </th>
                    <th class="text-center"> LWOP </th>
                    <th class="text-center"> STEP 3 </th>
                    <th class="text-center"> LWOP </th>
                    <th class="text-center"> STEP 4 </th> 
                    <th class="text-center"> LWOP </th>
                    <th class="text-center"> STEP 5 </th>
                    <th class="text-center"> LWOP </th>
                    <th class="text-center"> STEP 6 </th>
                    <th class="text-center"> LWOP </th>
                    <th class="text-center"> STEP 7 </th>
                    <th class="text-center"> LWOP </th>
                    <th class="text-center"> STEP 8 </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.item_number }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-center">{{ data.salary_grade }}</td>
                    <td class="text-center">{{ data.step }}</td>
                    <td class="text-right">{{ data.salary | number : 2 }}</td>
                    <td class="text-center">{{ data.dateHired }}</td>
                    <td class="text-center">{{ data.date_promotion }}</td>
                    <td class="text-center">{{ data.lwop1 }}</td>
                    <td class="text-center">{{ data.step2 }}</td>
                    <td class="text-center">{{ data.lwop2 }}</td>
                    <td class="text-center">{{ data.step3 }}</td>
                    <td class="text-center">{{ data.lwop3 }}</td>
                    <td class="text-center">{{ data.step4 }}</td>
                    <td class="text-center">{{ data.lwop4 }}</td>
                    <td class="text-center">{{ data.step5 }}</td>
                    <td class="text-center">{{ data.lwop5 }}</td>
                    <td class="text-center">{{ data.step6 }}</td>
                    <td class="text-center">{{ data.lwop6 }}</td>
                    <td class="text-center">{{ data.step7 }}</td>
                    <td class="text-center">{{ data.lwop7 }}</td>
                    <td class="text-center">{{ data.step8 }}</td>
                  </tr>
                  <tr ng-show="datas == ''">
                    <td colspan="24" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="masterlist({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="masterlist({ page: paginator.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="masterlist({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="masterlist({ page: paginator.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="masterlist({ page: paginator.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginator.pageCount > 0">
              <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
            </div>

          </div>
          <div class="tab-pane" id="peryear">

            <div class="clearfix"></div><hr>
            <div class="col-md-8">
              <div class="btn-group btn-group-sm btn-min">
                <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
                <?php if (hasAccess('step increment monitoring/print', $currentUser)): ?>
                  <button ng-click="printPer()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</button>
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
                  <tr class="bg-info">
                    <th class="text-center"> # </th>
                    <th class="text-center" ng-click="sorting(1)"> NAME </th>
                    <th class="text-center" ng-click="sorting(2)"> ITEM NUMBER </th>
                    <th class="text-center" ng-click="sorting(3)"> POSITION </th>
                    <th class="text-center" ng-click="sorting(4)"> LOCATION OF ITEM </th>
                    <th class="text-center" ng-click="sorting(5)"> SG </th>
                    <th class="text-center" ng-click="sorting(6)"> STEP </th>
                    <th class="text-center" ng-click="sorting(7)"> RATE </th>
                    <th class="text-center" ng-click="sorting(8)"> DATE OF ASSUMPTION </th>
                    <th class="text-center" ng-click="sorting(9)"> LAST DATE OF PROMOTION </th>
                    <th class="text-center" ng-click="sorting(10)"> CURRENT STEP </th>
                    <th class="text-center" ng-click="sorting(11)"> NO. OF YEARS </th>
                    <th class="text-center" ng-click="sorting(12)"> LAST STEP INCREMENT </th>
                    <th class="text-center" ng-click="sorting(13)"> DUE DATE STEP INCREMENT </th>
                    <th class="text-center" ng-click="sorting(14)"> DUE STEP INCREMENT </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datasPer">
                    <td class="text-center">{{ (paginatorPer.page - 1) * paginatorPer.limit + $index + 1 }}</td>
                    <td class="text-left uppercase">{{ data.name }}</td>
                    <td class="text-left uppercase">{{ data.item_number }}</td>
                    <td class="text-left uppercase">{{ data.position_name }}</td>
                    <td class="text-left uppercase">{{ data.office_name }}</td>
                    <td class="text-center">{{ data.salary_grade }}</td>
                    <td class="text-center">{{ data.step }}</td>
                    <td class="text-right">{{ data.salary | number : 2 }}</td>
                    <td class="text-center">{{ data.dateHired }}</td>
                    <td class="text-center">{{ data.date_promotion }}</td>
                    <td class="text-center">{{ data.step }}</td>
                    <td class="text-center">{{ data.years }}</td>
                    <td class="text-center">{{ data.last_step_increment }}</td>
                    <td class="text-center">{{ data.due_date }}</td>
                    <td class="text-center">{{ data.due_step }}</td>
                  </tr>
                  <tr ng-show="datas == ''">
                    <td colspan="15" class="text-center">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <ul class="pagination pull-right">
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="peryear({ page: 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,order : order })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="prevPage {{ !paginatorPer.prevPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="peryear({ page: paginatorPer.page - 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,order : order })">&laquo;</a>
              </li>
              <li ng-repeat="page in pagesPer" class="pagination-page {{ paginatorPer.page == page.number ? 'active':''}}" >
                <a href="javascript:void(0)" class="text-center" ng-click="peryear({ page: page.number, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,order : order })">{{ page.number }}</a>
              </li>
              <li class="nextPage {{ !paginatorPer.nextPage? 'disabled':'' }}">
                <a href="javascript:void(0)" ng-click="peryear({ page: paginatorPer.page + 1, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,order : order })">&raquo;</a>
              </li>
              <li class="pagination-page">
                <a href="javascript:void(0)" ng-click="peryear({ page: paginatorPer.pageCount, search: strSearch, date: dateToday, startDate : startDate, endDate : endDate, office_id : office_id,order : order })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="pull-right" ng-show="paginatorPer.pageCount > 0">
              <sup class="text-primary">Page {{ paginatorPer.pageCount > 0 ? paginatorPer.page : 0 }} out of {{ paginatorPer.pageCount }}</sup>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<style>
  #position {
    min-width:200px;
    max-width:200px
  }
  #name {
    min-width:200px;
    max-width:200px
  }
  #office {
    min-width:200px;
    max-width:200px
  }
</style>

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