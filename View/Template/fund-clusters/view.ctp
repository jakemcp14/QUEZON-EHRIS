<?php if (hasAccess('fund cluster/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW FUND CLUSTER</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt>NAME:</dt>
          <dd class="uppercase">{{ data.FundCluster.name }}</dd>
       
        </dl>
      </div> 

      <div class="clearfix"></div>

    </div>

    <div class="clearfix"></div>
    <hr>

    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">

          <?php if (hasAccess('fund cluster/edit', $currentUser)): ?>
            <a href="#/fund-cluster/edit/{{ data.FundCluster.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('fund cluster/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min" ng-click="remove(data.FundCluster)"><i class="fa fa-trash"></i> DELETE</button>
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