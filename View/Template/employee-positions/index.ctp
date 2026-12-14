<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE POSITION MANAGEMENT</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
       
          <a href="#/employee-positions/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW POSITION</a>
     
          <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT</button>         
      
        </div>
      </div>

      <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-search"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="search(searchTxt)">
        </div>
        <sup style="font-color:gray">Press Enter to search</sup> 
      </div>

      <div class="clearfix"></div>
      <hr>

      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover center vcenter">
          <thead>
            <tr class="bg-info">
              <th class="w30px">#</th>
              <th class="">NAME</th>
              <th class="">DEPARTMENT</th>
              <th class="w90px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
              <td class="text-left uppercase">{{ data.name }}</td>
              <td class="text-left uppercase">{{ data.department }}</td>
              <td class="text-center">
                <div class="btn-group btn-group-xs">
              
                  <a href="#/employee-positions/view/{{ data.id }}" class="btn btn-success no-border-radius" title="VIEW"><i class="fa fa-eye"></i></a>
             
                  <a href="#/employee-positions/edit/{{ data.id }}" class="btn btn-primary no-border-radius" title="EDIT"><i class="fa fa-pencil"></i></a>
                
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
             
                </div>
              </td>
            </tr>
          </tbody>
          <tbody ng-if="datas == ''">
            <td colspan="5" class="text-center">No data available</td>
          </tbody>          
        </table>
      </div>
    </div>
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
