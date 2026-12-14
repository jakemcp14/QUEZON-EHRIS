<?php if (hasAccess('signatory/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW SIGNATORY </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> MODULE : </dt>
          <dd class="uppercase">{{ data.Signatory.module }}</dd>
        </dl>
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> A. (SIGNATORY) : </dt>
          <dd class="uppercase">{{ data.Signatory.validate }}</dd>
        </dl>
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> B. (SIGNATORY) : </dt>
          <dd class="uppercase">{{ data.Signatory.certify }}</dd>
        </dl>
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> C. (SIGNATORY) : </dt>
          <dd class="uppercase">{{ data.Signatory.guarantee }}</dd>
        </dl>
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt> D. (SIGNATORY) : </dt>
          <dd class="uppercase">{{ data.Signatory.confirm }}</dd>
        </dl>
      </div> 
    </div>
      <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('signatory/edit', $currentUser)): ?>
            <a href="#/signatory/edit/{{ data.Signatory.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?> 
          <?php if (hasAccess('signatory/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min" ng-click="remove(data.Signatory)"><i class="fa fa-trash"></i> DELETE</button>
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