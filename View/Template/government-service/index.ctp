<?php if (hasAccess('gsis computation/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> GSIS COMPUTATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('gsis computation/add', $currentUser)): ?>
          <a href="#/government-service/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i> ADD</a>
          <?php endif ?>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover center vcenter">
          <thead>
            <tr class="bg-info">
              <th class="w30px">#</th>
              <th class="text-center"> SALARY RANGE </th>
              <th class="text-center"> PREMIUM RATE </th>
              <th class="text-center"> MONTHLY PREMIUM </th>
               <td class="w90px"></td> 
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td>{{ $index + 1 }}</td>
              <td class="text-center">{{ (data.GovernmentService.salaryRange1 | number : 2) + ' - '  + (data.GovernmentService.salaryRange2 | number : 2) }}</td>
              <td class="text-right">{{ data.GovernmentService.salaryBase }} % </td>
              <td class="text-right">{{ data.GovernmentService.totalMonthlyPremium }}</td>
              <td>
                <div class="btn-group btn-group-xs">
                  <?php if (hasAccess('gsis computation/edit', $currentUser)): ?>
                  <a href="#/government-service/edit/{{ data.GovernmentService.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                  <?php endif ?>
                  <?php if (hasAccess('gsis computation/delete', $currentUser)): ?>
                  <a href="javascript:void(0)" ng-click="remove(data.GovernmentService)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  <?php endif ?>
                </div>
              </td>
            </tr>
            <tr ng-show="datas == ''">
              <td colspan="5">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <ul class="pagination pull-right">
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: 1 })"><sub>&laquo;&laquo;</sub></a>
      </li>
      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1 })">&laquo;</a>
      </li>
      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number })">{{ page.number }}</a>
      </li>
      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1 })">&raquo;</a>
      </li>
      <li class="pagination-page">
        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount })"><sub>&raquo;&raquo;</sub> </a>
      </li>
    </ul>
    <div class="clearfix"></div>
    <div class="pull-right" ng-show="paginator.pageCount > 0">
      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
    </div>
  </div>
</div>
<?php endif ?>


