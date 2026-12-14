<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE CAREER HISTORY </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
          <a href="#/employee-career-history/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
        </div>
      </div>

		  <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
        </div>
        <sup style="font-color:gray">Press Enter to search</sup> 
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered center">
          <thead class="bg-info">
            <tr>
              <th class="w30px">#</th>
              <th class="text-uppercase">NAME</th>
              <th class="text-uppercase">POSITION</th>
              <th class="text-uppercase">COMPANY</th>
              <th class="text-uppercase">DUTY</th>
              <th class="w90px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in employee_service_records">
              <!-- <td>{{ $index + 1 }}</td> if no paginator -->
              <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1}}</td> <!-- if have paginator -->
              <td class="text-uppercase">{{ data.name }}</td>
              <td class="text-uppercase">{{ data.position }}</td>
              <td class="text-uppercase">{{ data.company }}</td>
              <td class="text-uppercase">{{ data.duty }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <a href="#/employee-career-history/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                  <a href="#/employee-career-history/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
              </div>
              </td>
            </tr>

             <tr ng-if="employee_service_records == '' || employee_service_records == null">
              <td colspan="8">No data available.</td>
            </tr>
            
          </tbody>
        </table>

         <ul class="pagination pull-right">
            <li class="pagination-page">
              <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
            </li>
            <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
              <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
            </li>
            <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
              <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt })">{{ page.number }}</a>
            </li>
            <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
              <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
            </li>
            <li class="pagination-page">
              <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt })"><sub>&raquo;&raquo;</sub> </a>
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