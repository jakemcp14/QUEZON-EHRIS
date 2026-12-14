<?php if (hasAccess('IPER DivPER DPER BSCer/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PER INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.Per.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> TYPE : </th>
            <td class="italic">{{ data.Per.type }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.Per.startDate }} - {{ data.Per.endDate }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.Per.remarks }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.Per.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> RECORDS MANAGEMENT </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> RECORD </th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.PerSub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.record }}</td>
                <td class="text-center">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.PerSub == ''">
                <td class="text-center" colspan="4">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('IPER DivPER DPER BSCer/edit', $currentUser)): ?>
          <a href="#/per/edit/{{ data.Per.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('IPER DivPER DPER BSCer/delete', $currentUser)): ?> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.Per)"><i class="fa fa-trash"></i> DELETE </button>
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
