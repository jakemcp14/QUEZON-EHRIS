<?php if (hasAccess('user management/edit', $currentUser)): ?>
<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT USER </div>
    <div class="panel-body">
      <div class="col-md-2 pull-right">
        <div>
          <img src="{{ data.User.imageSrc }}" ng-src="{{ data.User.imageSrc }}" class="img-responsive userImage img-thumbnail">
        </div>
        <ul class="list-group">
          <li class="list-group-item" style="padding: 0px">
            <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
              CHOOSE IMAGE
              <input id="fileImage" onchange="readURL(this)" type="file" accept="image/gif, image/jpeg, image/png" ng-file>
            </span>
          </li>
          <li class="list-group-item">
            <!-- {{ (data.User.image.file.name.length > 10)?  ((data.User.image.file.name | limitTo:10) + '...') : data.User.image.file.name }} -->
          </li>
        </ul>
        <div>
          <img src="{{ data.User.signatureSrc }}" ng-src="{{ data.User.signatureSrc }}" class="img-responsive userSignature img-thumbnail">
        </div>
        <!-- <ul class="list-group">
          <li class="list-group-item" style="padding: 0px">
            <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
              CHOOSE SIGNATURE
              <input id="fileSignature" onchange="readURL1(this)" type="file" accept="image/gif, image/jpeg, image/png" ng-file>
            </span>
          </li>
          <li class="list-group-item">
            {{ (data.User.image.file.name.length > 10)?  ((data.User.image.file.name | limitTo:10) + '...') : data.User.image.file.name }}
          </li>
        </ul> -->
      </div>
      <div class="col-md-10">
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Last Name <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.User.last_name" data-validation-engine="validate[required]">
              </div>
            </div>
    
            <div class="col-md-6">
              <div class="form-group">
                <label>First Name <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.User.first_name" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Username <i class="required">*</i></label>
                <input type="text" class="form-control"  ng-model="data.User.username" data-validation-engine="validate[required]">
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="form-group">
                <label>Password <i class="required">*</i></label>
                <input type="password" class="form-control"  ng-model="data.User.password" data-validation-engine="validate[required]">
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="form-group">
                <label>Re-type Password <i class="required">*</i></label>
                <input type="password" class="form-control"  ng-model="confirmPassword" data-validation-engine="validate[required]">
              </div>
            </div>
               
            <div class="col-md-4">
              <div class="form-group">
                <label>Role <i class="required">*</i></label>
                <select class="form-control" ng-model="data.User.roleId" ng-options="opt.id as opt.value for opt in roles" ng-change="getEmployee(data.User.roleId)" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Active <i class="required">*</i></label>
                <select class="form-control" ng-model="data.User.active" ng-options="opt.id as opt.value for opt in bool" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
              
            <div class="col-md-4">
              <div class="form-group">
                <label>Verified <i class="required">*</i></label>
                <select class="form-control" ng-model="data.User.verified" ng-options="opt.id as opt.value for opt in bool" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>

            <?php if (session('developer')) { ?>
            <div class="col-md-4">
              <div class="form-group">
                <label>Developer <i class="required">*</i></label>
                <select class="form-control" ng-model="data.User.developer" ng-options="opt.id as opt.value for opt in bool" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <?php } ?>

            <div class="col-md-4" ng-show="role == 'Office Admin'">
              <div class="form-group">
                <label> OFFICE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.User.officeId" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
              </div>
            </div>

            <div class="col-md-4" ng-show="role == 'Employee'">
              <div class="form-group">
                <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
                <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
              </div>
            </div>

            <div class="col-md-4" ng-show="role == 'Employee'">
              <div class="form-group">
                <label> EMPLOYEE <i class="required">*</i></label>
                <table class="table table-bordered">
                  <tr>
                    <td style="{{ data.User.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.User.employee_name }}</td>
                    <td style="{{ data.User.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.User.employee_name == undefined">
                      <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.User.employee_name = null; data.User.employee_id = null;" ng-init="data.User.employee_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>  
                </table>  
              </div>
            </div>
        
          </div>  
        </form>
      </div>
      <div class="clearfix"></div>
      <hr>
      <div class="row">
        <div class="col-md-3 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="update()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<script>
$('#form').validationEngine('attach');

  function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
      $('.userImage')
        .attr('src', e.target.result)
        .width(147)
        .height(127)
        .css("border-radius"," 3px")
        .css("margin-bottom"," 5px");
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

</script>
<script>
  function readURL1(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
          $('.userSignature')
          .attr('src', e.target.result)
          .width(147)
          .height(127)
          .css("border-radius"," 3px")
          .css("margin-bottom"," 5px");
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>

<div class="modal fade" id="searched-employee-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxt }})</i></h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}
                  </td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selected(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}" >
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxt })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxt })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>