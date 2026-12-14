<?php if (hasAccess('publication of vacant positions/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PUBLICATION OF VACANT POSITION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-8">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('publication of vacant positions/add', $currentUser)): ?>
          <a href="#/publication-vacant-position/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD </a>
          <?php endif ?>
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
          <?php if (hasAccess('publication of vacant positions/print', $currentUser)): ?>
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>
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
              <td class="w30px" rowspan="2"> No. </td>
              <td class="text-center" rowspan="2"> Position Title<br><b>(Parenthetical<br>Title, If<br>applicable</b> </td>
              <td class="text-center" rowspan="2" > Plantilla Item No. </td>
              <td class="text-center" rowspan="2"> Salary/<br>Job/<br>Pay<br>Grade </td>
              <th class="text-center" rowspan="2"> Monthly Salary </th>
              <td class="text-center" colspan="5"> Qualitfication Standards </td>
              <th class="text-top" rowspan="2"> Place of Assignment </th>
              <th rowspan="2">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</th>
            </tr> 
            <tr>
              <td class="text-center"> Education </td>
              <td class="text-center"> Training </td>
              <td class="text-center"> Experience </td>
              <td class="text-center"> Eligibility </td>
              <td class="text-center"> Competency (if applicable) </td>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in vacant_post">
              <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
              <td class="text-left uppercase">{{ data.position }}</td>
              <td class="text-center uppercase">{{ data.item_num }}</td>
              <td class="text-center">{{ data.step }}</td>
              <td class="uppercase text-left">{{ data.salary | number: 2  }}</td>
              <td class="uppercase text-left">{{ data.education }}</td>
              <td class="uppercase text-left">{{ data.training }}</td>
              <td class="uppercase text-left">{{ data.experience }}</td>
              <td class="uppercase text-left">{{ data.eligibility }}</td>
              <td class="uppercase text-left">{{ data.competency }}</td>
              <td class="uppercase text-left">{{ data.offices }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <?php if (hasAccess('publication of vacant positions/view', $currentUser)): ?>
                  <a href="#/publication-vacant-position/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                  <?php endif ?>
                  <?php if (hasAccess('publication of vacant positions/edit', $currentUser)): ?> 
                  <a href="#/publication-vacant-position/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                  <?php endif ?> 
                  <?php if (hasAccess('publication of vacant positions/delete', $currentUser)): ?>
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  <?php endif ?> 
                </div>
              </td>
            </tr>
            <tr ng-show="vacant_post== null || vacant_post==''">
              <td colspan="14" class="text-center">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch,date : dateToday,startDate : startDate,endDate:endDate })"><sub>&raquo;&raquo;</sub> </a>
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