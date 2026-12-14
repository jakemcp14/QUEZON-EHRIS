<?php if (hasAccess('l & d activity proposals/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> VIEW L & D RECOMMENDATION INFORMATION</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:15%"> REFERENCE : </th>
            <td class="italic" colspan="3">{{ data.TrainingRecomendation.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> L & D TITLE : </th>
            <td class="italic" colspan="3">{{ data.TrainingTitle.training_title }}</td>
          </tr>
          <tr>
            <th class="text-right"> L & D TYPE : </th>
            <td class="italic" style="width:25%">{{ data.TrainingTitle.training_type }}</td>
            <th class="text-right"style="width:15%"> L & D SUB TYPE : </th>
            <td class="italic">{{ data.TrainingTitle.training_sub_type }}</td>
          </tr>
          <tr>
            <th class="text-right"> ACTIVITY TYPE : </th>
            <td class="italic">{{ data.TrainingRecomendation.activity_type }}</td>
            <th class="text-right"> NO. OF PERSON/S : </th>
            <td class="italic">{{ data.TrainingRecomendation.no_person }}</td>
          </tr>
          <tr>
            <th class="text-right"> SESSION TYPE : </th>
            <td class="italic">{{ data.TrainingRecomendation.session_type }}</td>
            <th class="text-right"> PROPOSED IN DIVISION/SECTION : </th>
            <td class="italic">{{ data.TrainingRecomendation.propose_in }}</td>
          </tr>
          <tr>
            <th class="text-right"> NO. OF ATTENDEES : </th>
            <td class="italic">{{ data.TrainingRecomendation.no_attendees }}</td>
            <th class="text-right"> L & D VENUE : </th>
            <td class="italic">{{ data.TrainingRecomendation.venue }}</td>
          </tr>
          <tr>
            <th class="text-right"> PROPOSED DATE & TIME : </th>
            <td class="italic">{{ data.TrainingRecomendation.period }} - {{ data.TrainingRecomendation.activity_time }}</td>
            <th class="text-right"> SME / RESOURCE SPEAKER/S : </th>
            <td class="italic">{{ data.Resource.resource_person_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PROPOSED BUDGET : </th>
            <td class="italic">{{ data.TrainingRecomendation.budget | number : 2 }}</td>
            <th class="text-right"> FUND SOURCE : </th>
            <td class="italic">{{ data.TrainingRecomendation.fund_source }}</td>
          </tr>
          <tr>
            <th class="text-right"> L & D DURATION : </th>
            <td class="italic" colspan="3">{{ data.TrainingRecomendation.duration }}</td>
          </tr>
          <tr>
            <th class="text-right"> L & D RATIONALE/OBJECTIVE : </th>
            <td class="italic" colspan="3">{{ data.TrainingRecomendation.rationale }}</td>
          </tr>
          <tr>
            <th class="text-right"> L & D METHODOLOGY : </th>
            <td class="italic" colspan="3">{{ data.TrainingRecomendation.methodology }}</td>
          </tr>
          <tr>
            <th class="text-right"> COST PER PARTICIPANT : </th>
            <td class="italic">{{ data.TrainingRecomendation.cost | number : 2 }}</td>
            <th class="text-right"> TOTAL BUDGET : </th>
            <td class="italic">{{ data.TrainingRecomendation.total_budget | number : 2 }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> BUDGET SUMMARY </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> # </th>
          <th class="text-center"> DESCRIPTION </th>
          <th class="text-center"> DETAILS/COMPUTATION </th>
          <th class="text-center"> AMOUNT </th>
        </tr>
        <tr ng-repeat="sub in data.TrainingRecomendationSubBudget">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.description }}</td>
          <td class="text-left uppercase">{{ sub.details }}</td>
          <td class="text-right">{{ sub.amount | number : 2 }}</td>
        </tr>
        <tr ng-show="data.TrainingRecomendationSubBudget != ''">
          <th colspan="3" class="text-right">TOTAL</th>
          <th class="text-right">{{ data.TrainingRecomendation.total | number : 2 }}</th>
        </tr>
        <tr ng-show="data.TrainingRecomendationSubBudget == ''">
          <td colspan="4" class="text-center">No available data</td>
        </tr>
      </table>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-6">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px">#</th>
          <th> PROGRAM ADMINISTRATOR </th>
        </tr>
        <tr ng-repeat="tAdmin in data.TrainingRecomendationSubAdministrator">
          <td>{{ $index + 1 }}</td>
          <td class="uppercase">{{ tAdmin.admin_name }}</td>
        </tr>
        <tr ng-show="data.TrainingRecomendationSubAdministrator == ''">
          <td colspan="2" class="text-center">No available data.</td>
        </tr>
      </table>
    </div>
    <div class="col-md-6">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px">#</th>
          <th> PROGRAM SECRETARIAT </th>
        </tr>
        <tr ng-repeat="tSecretary in data.TrainingRecomendationSubSecretariat">
          <td>{{ $index + 1 }}</td>
          <td class="uppercase">{{ tSecretary.secretary_name }}</td>
        </tr>
        <tr ng-show="data.TrainingRecomendationSubSecretariat == ''">
          <td colspan="2" class="text-center">No available data.</td>
        </tr>
      </table>
    </div>
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> L & D ACTIVITY ITINERARY / PROGRAM </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> # </th>
          <th class="text-center"> DAY </th>
          <th class="text-center"> TOPIC(S)/ACTIVITY(IES) </th>
          <th class="text-center"> RESOURCE SPEAKER/<br>FACILITATOR/SUBJECT MATTER<br>EXPERT </th>
        </tr>
        <tr ng-repeat="sub in data.TrainingRecomendationSubActivity">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-center">{{ sub.date }}</td>
          <td class="text-left uppercase">{{ sub.topics }}</td>
          <td class="text-left uppercase">{{ sub.speaker }}</td>
        </tr>
        <tr ng-show="data.TrainingRecomendationSubActivity == ''">
          <td colspan="4" class="text-center">No available data</td>
        </tr>
      </table>
    </div>  
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> L & D REQUIREMENTS </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> # </th>
          <th class="text-center"> REQUIREMENT FOR TRAINING </th>
          <th class="text-center"> QUALIFICATION OF EMPLOYEE </th>
          <th class="text-center"> ATTACHMENT </th>
          <th class="text-center"> FILES </th>
          <th class="text-center" style="width: 200px"> ACTION </th>
        </tr>
        <tr ng-repeat="sub in data.TrainingRecomendationRequirement">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.requirement }}</td>
          <td class="text-left uppercase">{{ sub.qualification }}</td>
          <td class="text-left uppercase">{{ sub.attachment }}</td>
          <td class="text-left uppercase">
            <table class="table table-bordered">
              <tbody>
                <tr ng-repeat="subs in sub.images">
                  <td class="uppercase text-left"> <a href="{{ subs.imageSrc }}">{{ subs.name }}</a></td>
                  <td class="uppercase text-center" style="width: 30px">
                    <button class="btn btn-danger btn-xs modal-form no-border-radius" ng-click="removeImage($index,subs)"><i class="fa fa-trash"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
          <td class="uppercase text-center">
            <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="addImage(sub)"><i class="fa fa-upload"></i> UPLOAD </button>
          </td>
        </tr>
        <tr ng-show="data.TrainingRecomendationRequirement == ''">
          <td colspan="4" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> L & D NOMINEES </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> NO. </th>
          <th class="text-center"> COMPLETE NAME </th>
          <th class="text-center"> POSITION/DESIGNATION </th>
          <th class="text-center"> UPLOADED REQUIREMENTS </th>
        </tr>
        <tr ng-repeat="sub in data.TrainingNominationSub">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.employee_name }}</td>
          <td class="text-left uppercase">{{ sub.position }}</td>
          <td class="text-left uppercase">
            <table class="table table-bordered">
              <tbody>
                <tr ng-repeat="subs in sub.images">
                  <td class="uppercase text-left"> <a href="{{ subs.imageSrc }}">{{ subs.name }}</a></td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
        <tr ng-show="data.TrainingNominationSub == ''">
          <td colspan="4" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>   
    <div class="col-md-12">
      <div class="pull-right">
        <?php if (hasAccess('l & d activity proposals/print', $currentUser)): ?>
          <button class="btn btn-info btn-min btn-sm" ng-click="print(data.TrainingRecomendation)"><i class="fa fa-print"></i> PRINT </button>
        <?php endif ?>
        <?php if (hasAccess('l & d activity proposals/edit', $currentUser)): ?>
          <a href="#/training-recomendation/edit/{{ data.TrainingRecomendation.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a>
        <?php endif ?> 
        <?php if (hasAccess('l & d activity proposals/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.TrainingRecomendation)"><i class="fa fa-trash"></i> DELETE</button>
        <?php endif ?>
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

  document.getElementById('recommendationImage').onchange = uploadOnChange;

  function uploadOnChange() {

    var x = document.getElementById("upload_prev").innerHTML = " " ;

    var filename = this.value;

    var lastIndex = filename.lastIndexOf("\\");

    if (lastIndex >= 0) {

      filename = filename.substring(lastIndex + 1);

    }

    var files = $('#recommendationImage')[0].files;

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
                <input ng-file-model="files" id="recommendationImage" multiple="multiple" name="picture" class="form-control" type="file">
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