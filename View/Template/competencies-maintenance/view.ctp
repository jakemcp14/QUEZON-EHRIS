<?php if (hasAccess('competencies maintenance/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW COMPETENCY </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> COMPETENCY : </th>
            <td class="italic">{{ data.CompetenciesMaintenance.competency }}</td>
          </tr>
          <tr>
            <th class="text-right"> DEFINITION : </th>
            <td class="italic">{{ data.CompetenciesMaintenance.definition }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE : </th>
            <td class="italic">{{ data.CompetenciesMaintenance.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.CompetenciesMaintenance.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr> 
      <div class="col-md-12">
        <table class="table table-bordered center">
          <thead>
            <tr class="bg-info">
              <th class="text-left" style="width: 20%"> LEVELS </th>
              <th class="text-left" style="width: 20%"> BASIC </th>
              <th class="text-left" style="width: 20%"> INTERMEDIATE </th>
              <th class="text-left" style="width: 20%"> ADVANCED </th>
              <th class="text-left" style="width: 20%"> SUPERIOR </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th class="text-left"> CORE DESCRIPTION </th>
              <td class="text-left uppercase">{{ data.CompetenciesMaintenance.basic }}</td>
              <td class="text-left uppercase">{{ data.CompetenciesMaintenance.intermediate }}</td>
              <td class="text-left uppercase">{{ data.CompetenciesMaintenance.advanced }}</td>
              <td class="text-left uppercase">{{ data.CompetenciesMaintenance.superior }}</td>
            </tr>
            <tr ng-repeat="sub in data.CompetenciesMaintenanceBehaviour">
              <th class="text-left uppercase">{{ $index == 0 ? 'BEHAVIOUR' : '' }}</th>
              <td class="text-left uppercase">{{ sub.basic }}</td>
              <td class="text-left uppercase">{{ sub.intermediate }}</td>
              <td class="text-left uppercase">{{ sub.advanced }}</td>
              <td class="text-left uppercase">{{ sub.superior }}</td>
            </tr>
            <tr ng-show="data.CompetenciesMaintenanceBehaviour == ''">
              <td colspan="6" class="text-center">No available data</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('competencies maintenance/edit', $currentUser)): ?>
          <a href="#/competencies-maintenance/edit/{{ data.CompetenciesMaintenance.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('competencies maintenance/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.CompetenciesMaintenance)"><i class="fa fa-trash"></i> DELETE </button>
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
