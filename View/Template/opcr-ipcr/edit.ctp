<div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT EMPLOYMENT CLEARANCE REQUEST </div>
    <div class="panel-body">
        <div class="col-md-12">
            <form id="form">
                <div class="row">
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
                                    <th class="text-left"> OFFICE </th>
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
        </div>
        <div class="clearfix"></div>
        <hr>
        <div class="row">
            <div class="col-md-2 pull-right">
                <button class="btn btn-primary btn-sm btn-block" ng-click="save()">UPDATE</button>
            </div>
        </div>
    </div>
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