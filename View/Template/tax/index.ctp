<?php if (hasAccess('bir computation/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> BIR COMPUTATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('bir computation/add', $currentUser)): ?>
          <a href="#/tax/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i> ADD</a>
          <?php endif ?>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover center vcenter">
          <thead>
            <tr class="bg-info">
              <th class="w30px">#</th>
              <th class="text-center"> PAY TYPE </th>
               <td class="w120px"></td> 
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="data in datas">
              <td>{{ $index + 1 }}</td>
              <td class="text-left">{{ data.Tax.type }} </td>
              <td>
                <div class="btn-group btn-group-xs">
                  <?php if (hasAccess('bir computation/view', $currentUser)): ?>
                  <a href="#/tax/view/{{ data.Tax.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                  <?php endif ?>
                  <?php if (hasAccess('bir computation/edit', $currentUser)): ?>
                  <a href="#/tax/edit/{{ data.Tax.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                  <?php endif ?>
                  <?php if (hasAccess('bir computation/delete', $currentUser)): ?>
                  <a href="javascript:void(0)" ng-click="remove(data.Tax)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                  <?php endif ?>
                </div>
              </td>
            </tr>
            <tr ng-show="datas == ''">
              <td colspan="3">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
