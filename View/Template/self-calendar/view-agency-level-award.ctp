<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW AGENCY LEVEL AWARD NOMINATION INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.AgencyLevelAward.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> TYPE OF AWARD : </th>
            <td class="italic">{{ data.AgencyLevelAward.type }}</td>
          </tr>
          <tr>
            <th class="text-right"> OPENING DATE : </th>
            <td class="italic">{{ data.AgencyLevelAward.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> CLOSING DATE : </th>
            <td class="italic">{{ data.AgencyLevelAward.date_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESCRIPTION : </th>
            <td class="italic">{{ data.AgencyLevelAward.remarks }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> AWARD REQUIREMENTS </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> # </th>
          <th class="text-center"> CRITERIA </th>
          <th class="text-center"> DOCUMENT REQUIREMENT </th>
        </tr>
        <tr ng-repeat="sub in data.AgencyLevelAwardRequirement">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.criteria }}</td>
          <td class="text-left uppercase">{{ sub.attachment }}</td>
        </tr>
        <tr ng-show="data.AgencyLevelAwardRequirement == ''">
          <td colspan="3" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> REWARDS </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> # </th>
          <th class="text-center"> REWARD </th>
        </tr>
        <tr ng-repeat="sub in data.AgencyLevelAwardReward">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.reward }}</td>
        </tr>
        <tr ng-show="data.AgencyLevelAwardReward == ''">
          <td colspan="2" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> AWARD NOMINEES </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> NO. </th>
          <th class="text-center"> COMPLETE NAME </th>
          <th class="text-center"> POSITION/DESIGNATION </th>
          <th class="text-center"> UPLOADED REQUIREMENS </th>
          <th class="text-center" style="width: 150px"> STATUS </th>
          <th class="text-center" style="width: 200px"> ACTION </th>
        </tr>
        <tr ng-repeat="sub in data.AgencyLevelAwardNominationSub">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.employee_name }}</td>
          <td class="text-left uppercase">{{ sub.position }}</td>
          <td class="text-left uppercase">
            <table class="table table-bordered">
              <tbody>
                <tr ng-repeat="subs in sub.images">
                  <td class="uppercase text-left"> <a href="{{ subs.imageSrc }}">{{ subs.name }}</a></td>
                  <td class="uppercase text-center" style="width: 30px">
                    <button class="btn btn-danger btn-xs modal-form no-border-radius" ng-disabled = "sub.status != 0" ng-click="removeImage($index,subs)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
          <td class="uppercase text-center">
            <span class="label label-warning" ng-if="sub.status == 0">PENDING</span>
            <span class="label label-success" ng-if="sub.status == 1">APPROVED</span>
            <span class="label label-danger" ng-if="sub.status == 2">DISAPPROVED</span>
          </td>
          <td class="uppercase text-center">
            <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="addImage(sub)"><i class="fa fa-upload"></i> UPLOAD </button>
          </td>
        </tr>
        <tr ng-show="data.AgencyLevelAwardNominationSub == ''">
          <td colspan="7" class="text-center">No available data</td>
        </tr>
      </table>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-12">
          <div class="pull-right">
            <a href="javascript:void(0)" ng-click="join(data)" ng-disabled = "data.AgencyLevelAward.joined" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> JOIN </a>
            <a href="javascript:void(0)" ng-click="unjoin(data)" ng-disabled = "!data.AgencyLevelAward.joined" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-check"></i> UNJOIN </a>
          </div>
        </div>
      </div>
      <div class="clearfix"></div><hr>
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
    width:100%;  
    overflow-y:auto;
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

  document.getElementById('agencyImage').onchange = uploadOnChange;

  function uploadOnChange() {

    var x = document.getElementById("upload_prev").innerHTML = " " ;

    var filename = this.value;

    var lastIndex = filename.lastIndexOf("\\");

    if (lastIndex >= 0) {

      filename = filename.substring(lastIndex + 1);

    }

    var files = $('#agencyImage')[0].files;

    for (var i = 0; i < files.length; i++) {

      $("#upload_prev").append('<span value = '+ i +' ><u>'+'<div class="filenameupload">'+files[i].name+'</u></div>'+'<p id = "close"  class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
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
        <h4 class="modal-title"> ADD FILE </h4>
      </div>
      <div class="modal-body">
        <div class="col-md-3">
          <center>
            <ul class="list-group">
              <span class="btn btn-primary btn-block btn-sm btn-file">
                UPLOAD FILE
                <input ng-file-model="files" id="agencyImage" multiple="multiple" name="picture" class="form-control" type="file">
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