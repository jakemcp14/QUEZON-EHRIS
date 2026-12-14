<?php if (hasAccess('fund cluster/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> FUND CLUSTER MANAGEMENT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-3">
        <?php if (hasAccess('fund cluster/add', $currentUser)): ?>
          <a href="#/fund-cluster/add" class="btn btn-primary btn-sm btn-block"><i class="fa fa-plus"></i> ADD</a>
        <?php endif ?>
      </div>

      <div class="col-md-4 pull-right">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchtxt" ng-enter="search(searchtxt)">
        <sup style="font-size:10px;color:gray">Press Enter to search</sup>
      </div>
        
      <div class="clearfix"></div><hr>

      <div class="col-md-12">
        <table class="table table-bordered center">
          <thead>
            <tr class="bg-info">
              <th style="width:50px">#</th>
              <th>NAME</th>
              <th class="w90px"></th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in cruds">
              <td class="text-center">{{ (paginator.page - 1) * paginator.limit +  $index + 1 }}</td>
              <td class="text-center uppercase">{{ data.name }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <?php if (hasAccess('fund cluster/view', $currentUser)): ?>
                    <a href="#/fund-cluster/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                  <?php endif ?>
                  <?php if (hasAccess('fund cluster/edit', $currentUser)): ?>
                    <a href="#/fund-cluster/edit/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a> 
                  <?php endif ?>
                  <?php if (hasAccess('fund cluster/delete', $currentUser)): ?>
                    <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  <?php endif ?>
                </div>
              </td>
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
<?php endif ?>
