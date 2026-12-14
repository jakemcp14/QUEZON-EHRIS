<?php if (hasAccess('organization information/index', $currentUser)): ?>
<div>
	<div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ORGANIZATION INFORMATION </div>
    <div class="panel-body">
		
		<div class="col-md-3" ng-if="<?php echo $this->Session->read('Auth.User.id') == 1?>">
			<!--<a href="#/settings/add" class="btn btn-primary btn-sm btn-block"><i class="fa fa-plus"></i> ADD</a>-->
		</div>

    	<div class="clearfix"></div>
    	<!--<hr>-->
    	<div class="col-md-12">
			<table class="table table-bordered table-striped table-hover center">
				<thead>
					<tr class="bg-info">
						<th style="width:180px">NAME</th>
						<th>VALUE</th>
						<th style="width:30px"></th>
					</tr>
				</thead>
				<tbody>
					<tr ng-repeat="setting in datas">
						<td class="text-left uppercase">{{ setting.Setting.name }}</td>
						<td class="text-left uppercase">
							<span ng-hide="editmode">{{ setting.Setting.value }}</span>
							<input type="text" class="form-control input-sm" ng-show="editmode" ng-model="setting.Setting.value" />
						</td>
						<td>
							<div class="btn-group btn-group-xs">
								<span>
									<button type="submit" ng-hide="editmode" ng-click="editmode = true" class="btn btn-primary  btn-xs no-border-radius" title="EDIT VALUE"><i class="fa fa-pencil"></i></button>
								</span>
                <span> 
                	<button type="submit" ng-show="editmode" ng-click="editmode = false; updateValue(setting.Setting)" title="SAVE VALUE" class="btn btn-success no-border-radius btn-xs"><i class="fa fa-check"></i></button>
                </span>		
                           						
								<!-- <a href="#/settings/edit/{{setting.Setting.id}}" class="btn btn-primary no-border-radius modal-form"><i class="fa fa-pencil"></i></a> -->
							</div>
						</td>
					</tr>
				</tbody>
			</table>
    	</div>
    </div>
	</div>
</div>
<?php endif ?>