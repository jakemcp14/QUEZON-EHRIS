<?php if (hasAccess('selection process maintenance/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW SELECTION PROCESS INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> STEP : </th>
            <td class="italic">{{ data.SelectionProcess.step }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESCRIPTION : </th>
            <td class="italic">{{ data.SelectionProcess.description }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.SelectionProcess.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.SelectionProcess.remarks }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('selection process maintenance/edit', $currentUser)): ?>
          <a href="#/selection-process/edit/{{ data.SelectionProcess.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('selection process maintenance/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.SelectionProcess)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
