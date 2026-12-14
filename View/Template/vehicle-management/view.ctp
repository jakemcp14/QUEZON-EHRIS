<?php if (hasAccess('vehicle management/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW VEHICLE</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">

          <dt>PLATE NO.:</dt>
          <dd class="uppercase">{{ data.Vehicle.plate_no }}</dd>

          <dt>DRIVER:</dt>
          <dd class="uppercase">{{ data.Vehicle.driver }}</dd>

          <dt>GOVERNMENT VEHICLE:</dt>
          <dd class="uppercase">{{ data.Vehicle.type }}</dd>

        </dl>
      </div> 
      <div class="clearfix"></div>
     

      <hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('vehicle management/edit', $currentUser)): ?>
          <a href="#/vehicle-management/edit/{{ data.Vehicle.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?> 
          <?php if (hasAccess('vehicle management/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.Vehicle)"><i class="fa fa-trash"></i> DELETE</button>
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