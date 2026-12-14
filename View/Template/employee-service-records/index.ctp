<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE SERVICE RECORDS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
          <a href="#/employee-service-records/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
          <a href="javascript:void(0)" class="btn btn-success btn-sm btn-min" ng-click="advance_search()"><i class="fa fa-search"></i>&nbsp;ADVANCE SEARCH</a>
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
              <th class="text-uppercase">SERVICE FROM</th>
              <th class="text-uppercase">DESIGNATION</th>
              <th class="text-uppercase">STATUS</th>
              <th class="text-uppercase">SALARY</th>
              <th class="text-uppercase">SEPARATION DATE</th>
              <th class="text-uppercase">SEPARATION CAUSE</th>
              <th class="w90px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in employee_service_records">
              <!-- <td>{{ $index + 1 }}</td> if no paginator -->
              <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1}}</td> <!-- if have paginator -->
              <td class="text-uppercase">{{ data.customer_name }}</td>
              <td class="text-uppercase">{{ data.service_from }}</td>
              <td class="text-uppercase">{{ data.designation }}</td>
              <td class="text-uppercase">{{ data.status }}</td>
              <td class="text-uppercase">{{ data.salary }}</td>
              <td class="text-uppercase">{{ data.separation_date }}</td>
              <td class="text-uppercase">{{ data.separation_cause }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <a href="#/employee-service-records/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                  <a href="#/employee-service-records/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
              </div>
              </td>
            </tr>

             <tr ng-if="employee_service_records == '' || employee_service_records == null">
              <td colspan="12">No data available.</td>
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

<div class="modal fade" id="advance-search-modal">

  <div class="modal-dialog">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title">ADVANCE SEARCH </h4>

      </div>

      <div class="modal-body">

        <form id="advanceSearch">   

          <div class="col-md-12">

            <div class="form-group">

              <label>FILTER BY</label>

              <div class="input-group">

                <span class="input-group-addon"><i class="fa fa-list-ul"></i></span>

                <select class="form-control input-sm" ng-model="search.filterBy">
                 
                  <option value="servicefrom">SERVICE FROM</option>

                  <option value="separationdate">SEPARTION DATE</option>
                 
                </select>

              </div>

            </div>

          </div>

          <div class="col-md-12">

            <div ng-show="search.filterBy == 'servicefrom'">

              <div class="col-md-12">

                <label style="font-weight: normal">SERVICE FROM</label>

                  <input type="text" class="form-control datepicker" id="servicefrom" ng-model="search.servicefrom">

              </div>

            </div>

          </div> 

          <div class="col-md-12">

            <div ng-show="search.filterBy == 'separationdate'">

              <div class="col-md-12">

                <label style="font-weight: normal">SEPARATION DATE</label>

                  <input type="text" class="form-control datepicker" id="separationdate" ng-model="search.separationdate">

              </div>

            </div>

          </div> 
        
        </form>
    
       </div>  

      <div class="modal-footer">
    
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
    
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="searchFilter(search)">SEARCH</button>
    
      </div>

    </div>

  </div>

</div>