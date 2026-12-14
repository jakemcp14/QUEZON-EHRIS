<?php if (hasAccess('dibar/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DIBAR </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('dibar/add', $currentUser)): ?>
          <a href="#/dibar/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
          <?php endif ?>
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <?php if (hasAccess('dibar/print', $currentUser)): ?>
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
      <div class="col-md-12" style="width:100%; overflow-y:auto;">
        <table class="table table-bordered center">
          <thead>
            <tr>
              <td class="w30px" rowspan="2">#</td>
              <td class="text-center" colspan="5"> NAME </td>
              <td class="text-center" rowspan="2"> SEX </td>
              <td class="text-center" rowspan="2"> DATE AND<br>PLACE OF BIRTH </td>
              <td class="text-center" rowspan="2"> OCCUPATION<br>CATEGORY </td>
              <td class="text-center" rowspan="2"> POSITION </td>
              <td class="text-center" rowspan="2"> AGENCY </td>
              <td class="text-center" rowspan="2"> DATE & PLACE OF<br>EXAM </td>
              <td class="text-center" rowspan="2"> ELIGIBILITY /<br>RATING </td>
              <td class="text-center" style="width: 100px!important" rowspan="2">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</td> 
            </tr>
            <tr>
              <td class="text-center"> LAST NAME </td>
              <td class="text-center"> FIRST NAME </td>
              <td class="text-center"> NAME<br>EXTENSION </td>
              <td class="text-center"> MIDDLE NAME </td>
              <td class="text-center"> MAIDEN NAME </td>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in dibars">
              <td>{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
              <td class="text-left uppercase">{{ data.lastName }}</td>
              <td class="text-left uppercase">{{ data.firstName }}</td>
              <td class="text-left uppercase">{{ data.extension }}</td>
              <td class="text-left uppercase">{{ data.middleName }}</td>
              <td class="text-left uppercase">{{ data.maidenName }}</td>
              <td class="text-left uppercase">{{ data.gender }}</td>
              <td class="text-left uppercase">{{ data.birth }}</td>
              <td class="text-left uppercase">{{ data.category }}</td>
              <td class="text-left uppercase">{{ data.position_name }}</td>
              <td class="text-left uppercase">{{ data.agency }}</td>
              <td class="text-left uppercase">{{ data.date_of_examination }}</td>
              <td class="text-center uppercase">{{ data.rating }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <?php if (hasAccess('dibar/view', $currentUser)): ?>
                  <a href="#/dibar/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                  <?php endif ?>
                  <?php if (hasAccess('dibar/edit', $currentUser)): ?>
                  <a href="#/dibar/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <?php endif ?>
                  <?php if (hasAccess('dibar/delete', $currentUser)): ?>
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  <?php endif ?>
                </div>
              </td>
            </tr>
            <tr ng-show="dibars == ''">
              <td colspan="13" class="text-center">No available data</td>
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