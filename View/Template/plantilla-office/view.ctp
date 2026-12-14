<?php if (hasAccess('office/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> OFFICE : </dt>
          <dd class="uppercase">{{ data.PlantillaOffice.name }}</dd>
          <dt> DATE : </dt>
          <dd class="uppercase">{{ data.PlantillaOffice.date }}</dd>
          <dt> ENDORSER : </dt>
          <dd class="uppercase">{{ data.PlantillaOffice.certify }}</dd>
          <dt> APPROVER : </dt>
          <dd class="uppercase">{{ data.PlantillaOffice.approver }}</dd>
         <!--  <dt> CONFIRMEE : </dt>
          <dd class="uppercase">{{ data.PlantillaOffice.confirmee }}</dd> -->
        </dl>
      </div> 
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('office/edit', $currentUser)): ?>
          <a href="#/plantilla-office/edit/{{ data.PlantillaOffice.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('office/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.PlantillaOffice)"><i class="fa fa-trash"></i> DELETE</button>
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