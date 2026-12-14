<?php if (hasAccess('nacc organizational chart/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW ORGANIZATIONAL CHART INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.OrganizationalChart.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> ORGANIZATION NAME : </th>
            <td class="italic">{{ data.OrganizationalChart.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.OrganizationalChart.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESCRIPTION : </th>
            <td class="italic">{{ data.OrganizationalChart.description }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <img src="{{ data.OrganizationalChart.imageSrc }}" height="500" width="500" ng-src="{{ data.OrganizationalChart.imageSrc }}"  class="img-responsive img-thumbnail">
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('nacc organizational chart/edit', $currentUser)): ?>
            <a href="#/organizational-chart/edit/{{ data.OrganizationalChart.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('nacc organizational chart/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.OrganizationalChart)"><i class="fa fa-trash"></i> DELETE </button>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>