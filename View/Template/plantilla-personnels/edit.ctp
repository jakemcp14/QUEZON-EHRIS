<?php if (hasAccess('plantilla personnel/add', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PLANTILLA PERSONNEL </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
                <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> EMPLOYEE <i class="required">*</i></label>
                <table class="table table-bordered">
                  <tr>
                    <td style="{{ data.PlantillaPersonnel.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.PlantillaPersonnel.employee_name }}</td>
                    <td style="{{ data.PlantillaPersonnel.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.PlantillaPersonnel.employee_name == undefined">
                      <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.PlantillaPersonnel.employee_name = null; data.PlantillaPersonnel.employee_id = null;" ng-init="data.PlantillaPersonnel.employee_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>
                </table>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> SEX <i class="required">*</i></label>
                <input type="text" autocomplete="off" class="form-control" ng-model="data.PlantillaPersonnel.gender">
              </div>
            </div>
             <div class="col-md-6">
              <div class="form-group">
                <label> EMPLOYEE STATUS <i class="required">*</i></label>
                 <input type="text" autocomplete="off" class="form-control"  ng-model="data.PlantillaPersonnel.status">
              </div>
            </div>
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-6">
              <div class="form-group">
                <label> ITEM NUMBER <i class="required">*</i></label>
                <select class="form-control" ng-model="data.PlantillaPersonnel.item_id" ng-options="opt.id as opt.value for opt in items" ng-change="getItem(data.PlantillaPersonnel.item_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <!-- <div class="col-md-3" >
            <div class="form-group">
              <label> JOB GRADE <i class="required">*</i></label>
              <select  class="form-control" ng-model="data.PlantillaPersonnel.salary_grade_id" ng-options="opt.id as opt.value for opt in grade" ng-change="getSalaryGrade(data.PlantillaPersonnel.salary_grade_id);getSalary();" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> -->
            <div class="col-md-3">
              <div class="form-group">
                <label> JOB GRADE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.PlantillaPersonnel.salary_grade_id" ng-options="opt.id as opt.value for opt in grade" data-validation-engine="validate[required]" ng-change="getSalary()">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> STEP <i class="required">*</i></label>
                <select class="form-control" ng-model="data.PlantillaPersonnel.step" data-validation-engine="validate[required]" ng-change="getSalaryGrade(data.PlantillaPersonnel.salary_grade_id);getSalary();">
                  <option value=""></option>
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                  <option value="6">6</option>
                  <option value="7">7</option>
                  <option value="8">8</option>
                </select>
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="col-md-6">
              <div class="form-group">
                <label> POSITION <i class="required">*</i></label>
                <select class="form-control" ng-model="data.PlantillaPersonnel.position_id" ng-options="opt.id as opt.value for opt in positions" ng-change="getPosition(data.PlantillaPersonnel.position_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> OFFICE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.PlantillaPersonnel.office_id" ng-options="opt.id as opt.value for opt in offices" ng-change="getOffice(data.PlantillaPersonnel.office_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> ANNUAL SALARY (AUTHORIZED) </label>
                <input type="text" autocomplete="off" class="form-control" decimal ng-model="data.PlantillaPersonnel.authorized">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> ANNUAL SALARY (ACTUAL) </label>
                <input type="text" autocomplete="off" class="form-control" decimal ng-model="data.PlantillaPersonnel.actual">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> AREA CODE</label>
                <input type="text" autocomplete="off" class="form-control" ng-model="data.PlantillaPersonnel.code">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> AREA TYPE</label>
                <input type="text" autocomplete="off" class="form-control" ng-model="data.PlantillaPersonnel.type">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label> LEVEL</label>
                <input type="text" autocomplete="off" class="form-control" ng-model="data.PlantillaPersonnel.level">
              </div>
            </div>
            <!-- <div class="col-md-3">
              <div class="form-group">
                <label> P/P/A ATTRIBUTION</label>
                <input type="text" autocomplete="off" class="form-control" ng-model="data.PlantillaPersonnel.attribution">
              </div>
            </div> -->
            <div class="col-md-4">
              <div class="form-group">
                <label> DATE OF ORIGINAL APPOINTMENT <i class="required">*</i></label>
                <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PlantillaPersonnel.date_appointment" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> DATE OF LAST PROMOTION </label>
                <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.PlantillaPersonnel.date_promotion">
              </div>
            </div>
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-3">
              <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImage()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
            </div>
            <div class="clearfix"></div>
            <hr>

            <div class="col-md-12" style="width:100%; overflow-y:auto;">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="text-left" colspan="4">UPLOADED FILES</th>
                  </tr>
                  <tr>
                    <th class="w30px text-center">#</th>
                    <th class="text-center">FILE NAME</th>
                    <th class="text-center" style="width: 100px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in personnelImage">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                    <td class="uppercase text-center">
                      <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImage($index,data)"><i class="fa fa-trash"></i></button>
                    </td>
                  </tr>
                  <tr ng-if="personnelImage == ''">
                    <td class="text-center" colspan="3">No data available . . .</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="clearfix"></div>
            <hr>
          </div>
        </form>
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="update()">UPDATE</button>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif ?>
<script>
  $('#form').validationEngine('attach');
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
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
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

<style>
  .fileUpload {
    position: relative;
    overflow: hidden;
    margin: 10px 3px;
  }

  .fileUpload input.upload {
    position: absolute;
    top: 0;
    right: 0;
    margin: 0;
    padding: 0;
    font-size: 20px;
    cursor: pointer;
    opacity: 0;
    background-color: #fff;
    filter: alpha(opacity=0);
  }

  .filenameupload {
    width: 100%;
    overflow-y: auto;
  }

  #upload_prev {
    font-size:
      width: 50%;
    padding: 0.5em 1em 1.5em 1em;
  }

  #upload_prev span {
    display: flex;
    padding: 0 5px;
    font-size: 14px;
  }

  p.close {
    cursor: pointer;
  }
</style>
<script>
  $(document).on('click', '#close', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('personnelImage').onchange = uploadOnChange;

  function uploadOnChange() {
    // document.getElementById("uploadFile").value = this.value;
    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#personnelImage')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prev").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "close" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<style>
  .imagewrap {
    display: inline-block;
    position: relative;
  }
</style>

<div class="modal fade" id="edit-upload-image" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">ADD FILE</h4>
      </div>
      <div class="modal-body">
        <div class="col-md-3">
          <center>
            <ul class="list-group">
              <span class="btn btn-primary btn-block btn-sm btn-file">
                UPLOAD FILE
                <input ng-file-model="files" id="personnelImage" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImages(files)">ADD</button>
      </div>
    </div>
  </div>
</div>