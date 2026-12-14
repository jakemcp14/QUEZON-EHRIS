<?php if (hasAccess('employee assignment/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE TIME IN & OUT ASSIGNMENT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('employee assignment/add', $currentUser)): ?>
          <a href="#/employee-assignment/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
          <?php endif ?>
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
              <th>REFERENCE NO.</th>
              <th>EMPLOYEE NUMBER</th>
              <th>EMPLOYEE NAME</th>
              <th>POSITION</th>
              <th>OFFICE</th>
              <th>DATE</th>
              <th class="w90px"></th>
            </tr>
          </thread>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
              <td class="text-center uppercase">{{ data.code }}</td>
              <td class="text-center uppercase">{{ data.employee_number }}</td>
              <td class="text-left uppercase">{{ data.employee_name }}</td>
              <td class="text-left uppercase">{{ data.position }}</td>
              <td class="text-left uppercase">{{ data.office }}</td>
              <td class="text-center uppercase">{{ data.date }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <?php if (hasAccess('employee assignment/edit', $currentUser)): ?>
                  <a href="#/employee-assignment/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                  <?php endif ?>
                  <?php if (hasAccess('employee assignment/delete', $currentUser)): ?>
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  <?php endif ?>
                </div>
              </td> 
             </tr>
              <tr ng-show="datas == null || datas == ''">
                <td colspan="8">No available data</td>
              </tr>
          </tbody>
        </table>
      </div>
    </div>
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
        <div class="clearfix"></div>
      
  </div>
</div>
<?php endif ?>

