<?php if (hasAccess('contract of services/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> CONTRACT OF SERVICE </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('contract of services/add', $currentUser)): ?>
            <a href="#/contract-service/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
          <?php endif ?> 
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <?php if (hasAccess('contract of services/print', $currentUser)): ?>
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
          <tr ng-repeat="data in datas">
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
                <?php if (hasAccess('contract of services/view', $currentUser)): ?>
                  <a href="#/contract-service/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                <?php endif ?> 
                <?php if (hasAccess('contract of services/edit', $currentUser)): ?>
                  <a href="#/contract-service/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                <?php endif ?> 
                <?php if (hasAccess('contract of services/delete', $currentUser)): ?>
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                <?php endif ?> 
              </div>
            </td>
          </tr>
          <tr ng-show="datas== null || datas==''">
            <td colspan="12" class="text-center">No available data</td>
          </tr>
        </tbody>
        </table>
      </div>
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
                  <option value="date">DATE</option>
                  <option value="today">TODAY</option>
                  <option value="month">MONTH</option>
                  <option value="this-month">THIS MONTH</option>
                  <option value="custom">CUSTOM RANGE</option>
                </select>
              </div>
            </div>
        </div>
        <div ng-show="search.filterBy == 'custom'">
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
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div>