<div>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT </div>
    <div class="panel-body">
      <div class="col-md-12">
        <form id="form">
          <div class="row">
            <div class="col-md-6" >
              <div class="form-group">
                <label>NAME <i class="required">*</i></label>
                  <select  selectize ng-change="getName(data.EmployeeDocument.employee_id)" ng-model="data.EmployeeDocument.employee_id" ng-options="opt.id as opt.value for opt in employees" data-validation-engine="validate[required]">
                    <option value=""></option>
                  </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.EmployeeDocument.date" data-validation-engine="validate[required]">           
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label>REMARKS <i class="required">*</i></label>
                  <textarea class="form-control" ng-model="data.EmployeeDocument.remarks"></textarea>
              </div>
            </div> 

              <div class="col-md-3">
              <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImage()">UPLOAD FILE </button>
            </div>
            <div class="clearfix"></div><hr>  
            <div class="col-md-12">
              <div class="col-md-12" ng-repeat="image in employeeDocumentImage">
                <span style="display: flex;">
                  <a style="width : 50%!important" href="{{ image.imageSrc }}">{{$index + 1}}.) {{ image.images }}</a>
                  <input ng-click="removeImage($index,image)" type="button" class=" btn btn-danger xbutton fa fa-times" value="X"/>
                </span>
              </div>
            </div>

          </div>
      
        </form>
        <div class="clearfix">
          <hr>
          <div class="row">
            <div class="col-md-4 pull-right">
              <button class="btn btn-primary pull-right btn-sm btn-min" ng-click="update()"> SAVE</button>
            </div>
          </div>      
        </div>
    </div>
  </div>
</div>

<script>
$('#form').validationEngine('attach');
</script>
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

  document.getElementById('employeeImage').onchange = uploadOnChange;
  function uploadOnChange() {
    // document.getElementById("uploadFile").value = this.value;
    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
        filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeeImage')[0].files;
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
                <input ng-file-model="files" id="employeeImage" multiple="multiple" name="picture" class="form-control" type="file">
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