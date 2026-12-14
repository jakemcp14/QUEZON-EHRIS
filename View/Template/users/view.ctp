<?php if (hasAccess('user management/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt>Name:</dt>
          <dd class="uppercase">{{ data.User.name }}</dd>

          <dt>Username:</dt>
          <dd>{{ data.User.username }}</dd>
          
          <!--<dt>Branch:</dt>-->
          <!--<dd>{{ data.Branch.name }}</dd>-->
        </dl>
      </div> 
      
      <div class="col-md-6">
        <dl class="dl-horizontal dl-data dl-bordered">
          <dt>Status:</dt>
          <dd class="uppercase"><span class="label label-{{ data.User.active? 'success':'danger'}}">{{ data.User.active? 'ACTIVE':'NOT ACTIVE' }}</span></dd>
          
          <dt>Verified:</dt>
          <dd class="uppercase"><span class="label label-{{ data.User.verified? 'primary':'danger'}}">{{ data.User.verified? 'YES':'NO' }}</span></dd>
        </dl>
      </div> 
      
      
      <div class="col-md-12 table-wrapper">
        <table class="table table-bordered">
          <thead>
            <th class="w30px">
              <input icheck type="checkbox" ng-init="selectAll = false" ng-disabled="data.UserPermission == ''" ng-model="selectAlldelete" ng-change="selectalldelete()">
            </th>
            <th class="bg-info" colspan="4">PERMISSIONS</th>
          </thead>
          <tbody>
            <tr ng-repeat="permission in data.UserPermission">
              <td>
                <input icheck type="checkbox" ng-init="permission.selected = false" ng-model="permission.selected">
              </td>
              <td class="w30px">{{ $index + 1 }}</td>
              <td class="uppercase w200px">{{ permission.module }}</td>
              <td class="uppercase">{{ permission.action }}</td>
              <td class="w30px">
                <?php if (hasAccess('user management/delete permission', $currentUser)): ?>
                <div class="btn-group btn-group-xs">
                  <a class="btn btn-danger no-border-radius" ng-click="removePermission(permission);" ><i class="fa fa-trash"></i></a>
                </div>
                <?php endif ?> 
              </td>
            </tr>
          </tbody>
        </table>
        <!--<pre>{{ data.UserPermission | json}}</pre>-->
      </div>

      <div class="col-md-6">
        <div class="btn-group btn-group-sm btn-min">
          <?php if (hasAccess('user management/add permission', $currentUser)): ?>
          <button type="button" class="btn btn-primary btn-min" ng-click="addPermission()"><i class="fa fa-plus"></i> ADD PERMISSION</button>
          <?php endif ?> 
          <?php if (hasAccess('user management/delete permission', $currentUser)): ?>
          <button class="btn btn-danger btn-min deletePermission" ng-click="removeselected()"><i class="fa fa-trash"></i> DELETE SELECTED PERMISSION</button>
          <?php endif ?>
        </div>
      </div>

    </div>

    <div class="clearfix"></div>
    <hr>

    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('user management/edit', $currentUser)): ?>
            <a href="#/user/edit/{{ data.User.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('user management/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min" ng-click="remove(data.User)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<!-- add permission -->
<div class="modal fade" id="add-permission-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">ADD PERMISSION</h4>
      </div>
      <div class="modal-body">
       <div class="form-group">
          <input type="search" class="form-control" placeholder="Search module or permission" ng-model="permissionSearchText">
        </div>
        <table class="table table-bordered center">
          <thead>
            <th class="w30px">
              <input icheck type="checkbox" ng-init="selectAll = false" ng-model="selectAll" ng-change="selectall()">
            </th>
            <th>MODULE</th>
            <th>PERMISSION</th>
          </thead>
          <tbody>
          <tr ng-repeat="optPermission in data.PermissionSelection | filter:permissionSearchText"">
              <td>
                <input icheck type="checkbox" ng-init="optPermission.selected = false" ng-model="optPermission.selected">
              </td>
              <td class="uppercase text-left">{{ optPermission.module }}</td>
              <td class="uppercase text-left">{{ optPermission.action }}</td>
            </tr>
          </tbody>
        </table>
        <!--<pre>{{ data.PermissionSelection | json}}</pre>-->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success btn-sm btn-min" data-toggle="modal" data-target="#filter-permission-modal"> FILTER</button>
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min savePermission" ng-click="savePermission()"> <i class="fa fa-save"></i> SAVE</button>
      </div>
    </div>
  </div>
</div>
<!-- .add permission -->

<!-- add permission -->
<div class="modal fade" id="filter-permission-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">FILTER PERMISSION</h4>
      </div>
      <div class="modal-body">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
            <div class="form-group">
                <label>FILTER BY</label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-list-ul"></i></span>
                  <select class="form-control input-sm" ng-model="search.filterBy">
                    <option value="module">MODULE</option>
                    <option value="action">ACTION</option>
                  </select>
                </div>
              </div>
          </div>

            <div ng-show="search.filterBy == 'module'">
              <div class="col-md-12">
                <div class="form-group">
                  <label>MODULE</label>
                  <select class="form-control uppercase" ng-model="search.module" ng-options="opt for opt in data.PermissionModules" ng-change="filterPermission(search)">
                    <option value=""></option>
                  </select>
                </div>
              </div>
            </div>
            <div ng-show="search.filterBy == 'action'">
              <div class="col-md-12">
                <div class="form-group">
                  <label>MODULE</label>
                  <select class="form-control uppercase" ng-model="search.action" ng-options="opt for opt in data.PermissionActions" ng-change="filterPermission(search)">
                    <option value=""></option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" data-dismiss="modal"> <i class="fa fa-check"></i> OK</button>
      </div>
    </div>
  </div>
</div>
<!-- .add permission -->

<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>