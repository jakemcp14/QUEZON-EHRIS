<?php if (hasAccess('publication of vacant positions/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT VACANT POSITION </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION TITLE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.PublicationVacantPosition.PlantillaPositionId" ng-options="opt.id as opt.value for opt in post_title" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ITEM NUMBER <i class="required">*</i></label>
              <select class="form-control" ng-model="data.PublicationVacantPosition.PlantillaItemId" ng-options="opt.id as opt.value for opt in number" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> SALARY GRADE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.PublicationVacantPosition.PlantillaSalaryScheduleId" ng-options="opt.id as opt.value for opt in grade" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> STEPS <i class="required">*</i></label>
              <select class="form-control" ng-change="getSalary()" ng-model="data.PublicationVacantPosition.steps" data-validation-engine="validate[required]">
              <option value=""></option>
              <option value="1">STEP 1</option>
              <option value="2">STEP 2</option>
              <option value="3">STEP 3</option>
              <option value="4">STEP 4</option>
              <option value="5">STEP 5</option>
              <option value="6">STEP 6</option>
              <option value="7">STEP 7</option>
              <option value="8">STEP 8</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> MONTHLY SALARY </label>
              <input type="text" autocomplete="off" decimal class="form-control" ng-model="data.PublicationVacantPosition.salary">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> OFFICE </label>
              <select class="form-control" ng-model="data.PublicationVacantPosition.officeId" ng-options="opt.id as opt.value for opt in office" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PLACE OF ASSIGNMENTS <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PublicationVacantPosition.offices" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-6">
            <div class="form-group">
              <label> POSTING DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PublicationVacantPosition.postingDate" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-6">
            <div class="form-group">
              <label> CLOSING DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PublicationVacantPosition.closingDate" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="clearfix"></div><hr>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered text-center">
              <tr>
                <td colspan="2"><strong>QUALIFICATION STANDARS</strong></td>
              </tr>
              <tr>
                <th class="text-left" style="width: 20%">EDUCATION</th>
                <td>
                  <div class="form-group">
                    <textarea type="text" class="form-control" ng-model="data.PublicationVacantPosition.education"></textarea>
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left">TRAINING</th>
                <td>
                  <div class="form-group">
                    <textarea type="text" class="form-control" ng-model="data.PublicationVacantPosition.training"></textarea>
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left">EXPERIENCE</th>
                <td>
                  <div class="form-group">
                    <textarea type="text" class="form-control" ng-model="data.PublicationVacantPosition.experience"></textarea>
                  </div>
                </td>
              </tr>
              <tr>
                <th class="text-left">ELIGIBILITY</th>
                <td>
                  <div class="form-group">
                    <textarea type="text" class="form-control" ng-model="data.PublicationVacantPosition.eligibility"></textarea>
                  </div>
                </th>
              </tr>
              <tr>
                <th class="text-left">COMPETENCY</th>
                <td>
                  <div class="form-group">
                    <textarea type="text" class="form-control" ng-model="data.PublicationVacantPosition.competency"></textarea>
                  </div>
                </td>
              </tr>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-3">
            <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImage()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
          </div>
          <div class="clearfix"></div><hr>

          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-left" colspan="4">UPLOADED FILES</th>
                </tr>
                <tr>
                  <th class="w30px text-center">#</th>
                  <th class="text-center">FILE NAME</th>
                  <th class="text-center" style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in positionImage">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                  <td class="uppercase text-center">
                    <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImage($index,data)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-if = "positionImage == ''">
                  <td class="text-center" colspan="3">No data available . . .</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
        </div>  
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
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

  document.getElementById('positionImage').onchange = uploadOnChange;
  function uploadOnChange() {
    // document.getElementById("uploadFile").value = this.value;
    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
        filename = filename.substring(lastIndex + 1);
    }
    var files = $('#positionImage')[0].files;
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
                <input ng-file-model="files" id="positionImage" multiple="multiple" name="picture" class="form-control" type="file">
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