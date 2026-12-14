<?php if (hasAccess('publication of vacant positions/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW VACANT POSITION </div>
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
              <label> SALARY SCHEDULE <i class="required">*</i></label>
              <select class="form-control" ng-change="getSalary()" ng-model="data.PublicationVacantPosition.PlantillaSalaryScheduleId" ng-options="opt.id as opt.value for opt in grade"  data-validation-engine="validate[required]">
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
              <input type="text" autocomplete="off" disabled="" decimal class="form-control" ng-model="data.PublicationVacantPosition.salary">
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
          <div class="col-md-12">
            <ul class="list-group">
              <div class="col-md-4">
              <span class="btn btn-primary btn-block btn-sm btn-file">
                UPLOAD REQUIREMENTS
                <input ng-file-model="files" id="positionImage" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
              </div>
            </ul>
            <div class="clearfix"></div>
            <div id="upload_prev"></div> 
          </div>
          <div class="clearfix"></div><hr>
        </div>  
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" ng-click="saveImages(files);save();">SAVE</button>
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