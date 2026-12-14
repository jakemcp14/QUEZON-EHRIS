<?php if (hasAccess('opcr ipcr request/edit', $currentUser)): ?>
    <div class="panel panel-primary">
        <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT OPCR AND IPCR REQUEST </div>
        <div class="panel-body">
            <div class="col-md-12">
                <form id="form">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label> CODE <i class="required">*</i></label>
                                <input type="text" class="form-control" ng-model="data.OpcrIpcrRequest.control_no" data-validation-engine="validate[required]" disabled="">
                            </div>
                        </div>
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
                                        <td style="{{ data.OpcrIpcrRequest.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.OpcrIpcrRequest.employee_name }}</td>
                                        <td style="{{ data.OpcrIpcrRequest.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.OpcrIpcrRequest.employee_name == undefined">
                                            <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.OpcrIpcrRequest.employee_name = null; data.OpcrIpcrRequest.employee_id = null;" ng-init="data.OpcrIpcrRequest.employee_id = null"><i class="fa fa-times"></i></button>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr class="bg-info">
                                        <th class="text-center" colspan="2">EMPLOYEE INFORMATION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                                        <td class="text-left uppercase">{{ data.OpcrIpcrRequest.employee_number }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left"> EMPLOYEE NAME </th>
                                        <td class="text-left uppercase">{{ data.OpcrIpcrRequest.employee_name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left"> POSITION </th>
                                        <td class="text-left uppercase">{{ data.OpcrIpcrRequest.office }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-left"> POSITION </th>
                                        <td class="text-left uppercase">{{ data.OpcrIpcrRequest.position }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <!-- <div class="col-md-3">
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.OpcrIpcrRequest.type" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="Certificate Only">Certificate Only</option>
                <option value="Certificate with gross">Certificate with gross</option>
              </select>
            </div>
          </div> -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label> DATE REQUESTED <i class="required">*</i></label>
                                <input type="text" class="form-control datepicker" id="date" ng-model="data.OpcrIpcrRequest.date_requested" data-validation-engine="validate[required]">
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                <label> REQUEST TYPE <i class="required">*</i></label>
                                <select ng-model="data.OpcrIpcrRequest.type_id" class="form-control">
                                    <option value="1">OPCR</option>
                                    <option value="2">IPCR</option>
                                </select>
                            </div>
                        </div>


                        <div class="clearfix"></div>
                        <hr>

                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-3">
                            <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImage()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>

                        <div class="col-md-12">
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
                                    <tr ng-repeat="data in opcrIpcrImage">
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.images    }}</a></td>
                                        <td class="uppercase text-center">
                                            <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImage($index,data)"><i class="fa fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr ng-if="opcrIpcrImage == ''">
                                        <td class="text-center" colspan="3">No data available . . .</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </form>
                <div class="clearfix"></div>
                <hr>
                <div class="row">
                    <div class="col-md-2 pull-right">
                        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">UPDATE</button>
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
    background-color:#fff;
    filter: alpha(opacity=0);
  }

  .filenameupload {
    width:50%;  
  }

  #upload_prev {
    font-size: 
    width: 50%;
    padding:0.5em 1em 1.5em 1em;
  }

  #upload_prev span {
    display: flex;
    padding: 0 5px;
    font-size:14px;
  }

  p.close {
    cursor: pointer;
  }
</style>
<script>

  $(document).on('click','#close',function(){

    $(this).parents('span').remove();

  })

  document.getElementById('contractImage').onchange = uploadOnChange;
  function uploadOnChange() {
    // document.getElementById("uploadFile").value = this.value;
    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
        filename = filename.substring(lastIndex + 1);
    }
    var files = $('#contractImage')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prev").append('<span><u>'+'<div class="filenameupload">'+files[i].name+'</u></div>'+'<p id = "close" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
}
</script>
<style>
  .imagewrap {display:inline-block;position:relative;}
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
                <input ng-file-model="files" id="contractImage" multiple="multiple" name="picture" class="form-control" type="file">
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
<!-- <script>
    $(document).on('click', '#close', function() {
        $(this).parents('span').remove();

    })

    document.getElementById('opcrImage').onchange = uploadOnChange;

    function uploadOnChange() {

        var filename = this.value;

        var lastIndex = filename.lastIndexOf("\\");

        if (lastIndex >= 0) {

            filename = filename.substring(lastIndex + 1);

        }

        var files = $('#opcrImage')[0].files;

        for (var i = 0; i < files.length; i++) {

            $("#upload_prev").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "close" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');

        }
    }
</script> -->