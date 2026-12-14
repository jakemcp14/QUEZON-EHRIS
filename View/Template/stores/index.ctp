<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> STORES</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-3">
          <a href="#/stores/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i>ADD</a>
      </div>

      <div class="col-md-4 pull-right">
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
          <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="load({ search: searchTxt })">
        </div><sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>

      <div class="clearfix"></div>
      <hr>

        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover center">
            <thead>
              <tr>
                <th class="text-center w30px"></th>
                <th class="">EMPLOYEE</th>
                <th class="">AMOUNT</th>
                <th class="">DEDUCTION</th>
                <th class="">TYPE</th>
                <th class="">DATE</th>
                <th class="w70px"></th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="data in stores">
                <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                <td class="uppercase">{{ data.employee }}</td>
                <td class="uppercase">{{ data.amount | number:2 }}</td>
                <td class="uppercase">{{ data.deduct | number:2 }}</td>
                <td class="uppercase text-center">
                  <span ng-if="data.type == 1" class="label label-primary">CASH ADVANCE</span>
                  <span ng-if="data.type == 2" class="label label-info">VALE</span>
                  <span ng-if="data.type == 3" class="label label-danger">MEAL</span>
                </td>
                <td class="uppercase">{{ data.date }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="#/stores/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                    <a href="#/stores/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  </div>                  
                </td>
              </tr>
              <tr ng-if="stores==''">
                <td colspan="8">No data available.</td>
              </tr>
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