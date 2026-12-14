<?php if (hasAccess('type of leave management/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> TYPE OF LEAVE MANAGEMENT</div>
  <div class="panel-body">
  	 <?php if (hasAccess('type of leave/add', $currentUser)): ?>
	  	<!-- <div class="col-md-3">
				<a href="#/type-of-leave/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i> ADD RECORD </a>
			</div> -->
		<?php endif ?> 
		<div class="col-md-4 pull-right">
		  <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="search(strSearch)">
      <sup style="font-size:10px;color:gray">Press Enter to search</sup>
		</div>
		<div class="clearfix"></div>
		<hr>
		<div class="col-md-12">
			<table class="table table-bordered center">
				<thead>
					<tr class="bg-info">
            <th class="text-center" style="width: 30px;">#</th>
						<th class="text-center"> NAME </th>
						<!-- <th style="width:60px"></th> -->
					</tr>
				</thead>
				<tbody>
					<tr ng-repeat="data in leaves">
            <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
						<td class="text-left uppercase">{{ data.name }}</td>
						<!-- <td>
							<div class="btn-group btn-group-xs">
								<?php if (hasAccess('type of leave/edit', $currentUser)): ?>
									<a href="#/type-of-leave/edit/{{data.id}}" class="btn btn-primary modal-form no-border-radius"><i class="fa fa-pencil"></i></a>
								<?php endif ?>
								<?php if (hasAccess('type of leave/delete', $currentUser)): ?>
									<a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius"><i class="fa fa-trash"></i></a>
								<?php endif ?>
							</div>
						</td> -->
					</tr>
          <tr ng-show="leaves == ''">
            <td colspan="3" class="text-center">No available data</td>
          </tr>
				</tbody>
			</table>
		</div>
  </div>
</div>
<?php endif ?>