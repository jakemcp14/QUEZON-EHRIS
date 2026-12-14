<?php if (hasAccess('training facilities/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW TRAINING FACILITIES </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.TrainingFacility.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> TRAINING FACILITY : </th>
            <td class="italic">{{ data.TrainingFacility.training_facility }}</td>
          </tr>
          <tr>
            <th class="text-right"> STREET ADDRESS : </th>
            <td class="italic">{{ data.TrainingFacility.address }}</td>
          </tr>
          <tr>
            <th class="text-right"> PHONE NUMBER : </th>
            <td class="italic">{{ data.TrainingFacility.phone_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> FAX NUMBER : </th>
            <td class="italic">{{ data.TrainingFacility.fax_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMAIL ADDRESS : </th>
            <td class="italic">{{ data.TrainingFacility.email }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.TrainingFacility.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.TrainingFacility.remarks }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('training facilities/edit', $currentUser)): ?>
          <a href="#/training-facility/edit/{{ data.TrainingFacility.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?>
          <?php if (hasAccess('training facilities/delete', $currentUser)): ?> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.TrainingFacility)"><i class="fa fa-trash"></i> DELETE</button>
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
