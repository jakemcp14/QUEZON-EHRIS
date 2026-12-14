<?php if (hasAccess('bir computation/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW BIR COMPUTATION INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:15%"> TYPE : </th>
            <td class="italic">{{ data.Tax.type }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;">#</th>
              <th class="text-center"> COMPENSATION RANGE </th>
              <th class="text-center"> PRESCRIBED WITHHOLDING TAX </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.TaxSub">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.range_from | number : 2 }} - {{ sub.range_to | number : 2  }}</td>
              <td class="text-left">{{ sub.tax | number : 2 }}<br>{{ sub.description }}</td>
            </tr>
            <tr ng-if="data.TaxSub == ''">
              <td class="text-center" colspan="3">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('bir computation/edit', $currentUser)): ?>
          <a href="#/tax/edit/{{ data.Tax.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('bir computation/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Tax)"><i class="fa fa-trash"></i> DELETE </button>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>
