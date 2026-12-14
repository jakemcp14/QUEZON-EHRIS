<div>
	<div class="panel panel-primary">
	    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DEPARTMENT MANAGEMENT</div>
	    <div class="panel-body">
	    	<div class="col-md-3">
				<a href="#/departments/add" class="btn btn-primary btn-sm btn-min modal-form"><i class="fa fa-plus"></i> ADD DEPARTMENT</a>
			</div>
			<div class="col-md-4 pull-right">
				 <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="strSearch" ng-enter="search(strSearch)">
		         <sup style="font-size:10px;color:gray">Press Enter to search</sup>
			</div>
			<div class="clearfix"></div>
			<hr>
			<div class="col-md-12">
				<table class="table table-bordered center">
					<thead>
						<tr>
							<th class=" p-3 mb-2 bg-primary text-white">NAME</th>
							<th class=" p-3 mb-2 bg-primary text-white">DESCRIPTION</th>
							<th style="width:60px" class=" p-3 mb-2 bg-primary text-white"></th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="data in departments">
							<td class="uppercase">{{ data.name }}</td>
							<td class="uppercase">{{ data.description }}</td>
							<td>
								<div class="btn-group btn-group-xs">
									<a href="#/departments/edit/{{data.id}}" class="btn btn-primary modal-form no-border-radius"><i class="fa fa-pencil"></i></a>
									<a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius"><i class="fa fa-trash"></i></a>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
	    </div>
	</div>
</div>
