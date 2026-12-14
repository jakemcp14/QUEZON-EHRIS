<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> UPDATE COMPENSATORY TIME-OFF </div>
  <div class="panel-body">
    <div class="col-md-12">        
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                  <td class="text-left uppercase">{{ data.CompensatoryTimeOff.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.CompensatoryTimeOff.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.CompensatoryTimeOff.position }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> OFFICE/DIVISION </th>
                  <td class="text-left uppercase">{{ data.CompensatoryTimeOff.office }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.CompensatoryTimeOff.control_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE OF FILLING <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.CompensatoryTimeOff.date_applied" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> PERIOD (FROM) <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.CompensatoryTimeOff.period_from" ng-change="getTotalDays(data.CompensatoryTimeOff.period_from)"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label> PERIOD (TO) <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.CompensatoryTimeOff.period_to" ng-change="getTotalDays(data.CompensatoryTimeOff.period_to)" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> NO. OF HOURS <i class="required">*</i></label>
              <input type="text" number class="form-control" ng-model="data.CompensatoryTimeOff.no_of_hours" autocomplete="off" data-validation-engine="validate[required]">
            </div>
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
                <tr ng-repeat="data in ctoImage">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                  <td class="uppercase text-center">
                    <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImage($index,data)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
                <tr ng-if = "ctoImage == ''">
                  <td class="text-center" colspan="3">No data available . . .</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>  
      </form>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
</div>

<style type="text/css">
  .clockpicker-popover {
    z-index: 999999;
  }
</style>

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
    
  var x = document.getElementById("upload_prev").innerHTML = " " ;

  $(document).on('click','#close',function(){

    $(this).parents('span').remove();

  })

  document.getElementById('ctoImage').onchange = uploadOnChange;

  function uploadOnChange() {

    var x = document.getElementById("upload_prev").innerHTML = " " ;

    var filename = this.value;

    var lastIndex = filename.lastIndexOf("\\");

    if (lastIndex >= 0) {

      filename = filename.substring(lastIndex + 1);

    }

    var files = $('#ctoImage')[0].files;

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
                <input ng-file-model="files" id="ctoImage" multiple="multiple" name="picture" class="form-control" type="file">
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