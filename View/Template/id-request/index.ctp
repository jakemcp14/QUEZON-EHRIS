<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ID REQUEST </div>
  <div class="panel-body">
    <div class="row">
          <div class="col-md-6">
            <div class="btn-group btn-group-sm btn-min">
                <a href="#/id-request/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> NEW </a>
            </div>
          </div>        
      <div class="clearfix"></div>
      <hr>
      <div class="col-md-12">
        <table class="table table-bordered center">
        <thead>
            <tr class="bg-info">
              <th class="w10px">#</th>
              <th class="w10px">EMPLOYEE #</th>
              <th class="w10px">EMPLOYEE NAME</th>
              <th class="w10px">DATE FILED</th>
              <th class="w90px"></th> 
            </tr>
        </thead>
        <tbody>
          <tr ng-repeat="data in id_request">
              <td>{{ $index+1 }}</td>
              <td class="uppercase text-center">{{ data.emp_num }}</td>
              <td class="uppercase text-left">{{ data.name }}</td>
              <td class="uppercase text-center">{{ data.date }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <a href="#/id-request/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                  <a href="#/id-request/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                </div>
              </td>
          </tr>
          <tr ng-show="id_request== null || id_request==''">
            <td colspan="5" class="text-center">No available data</td>
          </tr>
        </tbody>
        </table>
      </div>
    </div>
      <ul class="pagination pull-right">
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: 1, search: strSearch })"><sub>&laquo;&laquo;</sub></a>
        </li>
        <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: strSearch })">&laquo;</a>
        </li>
        <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
          <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: strSearch })">{{ page.number }}</a>
        </li>
        <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: strSearch })">&raquo;</a>
        </li>
        <li class="pagination-page">
          <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: strSearch })"><sub>&raquo;&raquo;</sub> </a>
        </li>
      </ul>
      <div class="clearfix"></div>
  </div>
</div>
