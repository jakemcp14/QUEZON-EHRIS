<?php if (hasAccess('l & d titles/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW L & D TRAINING INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.TrainingTitle.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> TRAINING TRAINING : </th>
            <td class="italic">{{ data.TrainingTitle.training_title }}</td>
          </tr>
          <tr>
            <th class="text-right"> TRAINING TYPE : </th>
            <td class="italic">{{ data.TrainingTitle.training_type }}</td>
          </tr>
          <tr>
            <th class="text-right"> TRAINING SUB TYPE : </th>
            <td class="italic">{{ data.TrainingTitle.training_sub_type_other }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.TrainingTitle.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> NATURE TYPE : </th>
            <td class="italic">{{ data.TrainingTitle.ld_type }}</td>
          </tr>
          <tr>
            <th class="text-right"> TRAINING TYPE : </th>
            <td class="italic">{{ data.TrainingTitle.ld_training_type }}</td>
          </tr>
          <tr>
            <th class="text-right"> OPENING DATE : </th>
            <td class="italic">{{ data.TrainingTitle.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> CLOSING DATE : </th>
            <td class="italic">{{ data.TrainingTitle.date_to }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('l & d titles/edit', $currentUser)): ?>
          <a href="#/training-title/edit/{{ data.TrainingTitle.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?>
          <?php if (hasAccess('l & d titles/delete', $currentUser)): ?> 
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.TrainingTitle)"><i class="fa fa-trash"></i> DELETE</button>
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
