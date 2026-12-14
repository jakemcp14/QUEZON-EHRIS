<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ACCOUNT CODE MANAGEMENT</div>
  <div class="panel-body">
    <div class="col-md-6">
      <a class="btn btn-primary btn-sm btn-min" href="#/accounts/add"><i class="fa fa-plus"></i> NEW ACCOUNT</a>
    </div>
     <div class="col-md-4 col-md-offset-2">
      <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="search(searchTxt)">
      <sup style="font-size:10px;color:gray">Press enter to search</sup>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12">
      <table class="table table-bordered table-striped table-hover center">
        <thead>
          <tr>
            <th class="text-center w30px">#</th>
            <th class="text-center" style="width:200px"> ACCOUNT CODE </th>
            <th class="text-center">NATURE OF COLLECTION</th>
            <th class="text-center w90px"></th>
          </tr>
        </thead>   
        
        <tbody> 
          <tr ng-repeat="data in data">
            <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
            <td>{{ data.code }}</td>
            <td class="text-left uppercase">{{ data.name }}</td> 
            <th>
              <a href="#/accounts/edit/{{ data.id }}" class="btn btn-xs btn-primary" title="EDIT"><i class="fa fa-pencil"></i></a>
              <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
            </th>     
          </tr>
          <tr ng-if="data.Account == ''"><td colspan="4">No data available.</td></tr>
        </tbody>
      </table>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId})"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt,date:dateToday,startDate: startDate,endDate: endDate, office_id: office_id, position_id: position_id, employmentStatusId : employmentStatusId })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div>
    <div class="pull-right" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
    </div>
  </div>
</div>
