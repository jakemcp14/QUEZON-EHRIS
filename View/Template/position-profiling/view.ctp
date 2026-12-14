<?php if (hasAccess('position profiling/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW POSITION PROFILING </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> POSITION : </th>
            <td class="italic">{{ data.PositionProfiling.position_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="italic">{{ data.PositionProfiling.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.PositionProfiling.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered center">
          <thead>
            <tr class="bg-info">
              <th class="text-center" style="width: 3%"> # </th>
              <th class="text-center" style="width: 80%"> COMPETENCY </th>
              <th class="text-center" style="width: 17%"> VALUE </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.PositionProfilingSub">
              <td>{{ $index + 1 }}</td>
              <td class="text-left uppercase">{{ sub.competency }}</td>
              <td class="text-center uppercase">{{ sub.level }}</td>
            </tr>
            <tr ng-show="data.PositionProfilingSub == ''">
              <td colspan="3" class="text-center">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('position profiling/edit', $currentUser)): ?>
          <a href="#/position-profiling/edit/{{ data.PositionProfiling.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>  
          <?php if (hasAccess('position profiling/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.PositionProfiling)"><i class="fa fa-trash"></i> DELETE </button>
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
