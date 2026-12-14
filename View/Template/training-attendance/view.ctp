<?php if (hasAccess('l & d attendance/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> VIEW TRAINING ATTENDANCE INFORMATION</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.TrainingAttendance.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE/DIVISION : </th>
            <td class="italic">{{ data.PlantillaOffice.name }}</td>
          <tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.TrainingAttendance.date }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12">
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr class="bg-info">
            <th class = "text-center" colspan="2"> L & D ACTIVITY INFORMATION</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th class="text-left" style="width: 15%"> L & D ACTIVITY TITLE </th>
            <td class="text-left uppercase">{{ data.TrainingTitle.training_title }}</td>   
          </tr>
          <tr>
            <th class="text-left"> ACTIVITY DATE(S) AND TIME </th>
            <td class="text-left uppercase">{{ data.TrainingRecomendation.period }}</td>   
          </tr>
          <tr>
            <th class="text-left"> VENUE </th>
            <td class="text-left uppercase">{{ data.TrainingRecomendation.venue }}</td>   
          </tr>
          <tr>
            <th class="text-left"> SUBJECT MATTER EXPERT/RESOURCE PERSON(S) </th>
            <td class="text-left uppercase">{{ data.Resource.resource_person_name }} - {{ data.Resource.position }} - {{ data.Resource.company }}</td>   
          </tr>
          <tr>
            <th class="text-left"> L & D TYPE </th>
            <td class="text-left uppercase">{{ data.TrainingTitle.training_type }}</td>   
          </tr>
          <tr>
            <th class="text-left"> L & D SUB TYPE </th>
            <td class="text-left uppercase">{{ data.TrainingRecomendation.training_sub_type }}</td>   
          </tr>
        </tbody>
      </table>
    </div>
    <div class="col-md-6">
      <div class="form-group"><br>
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
    </div>
    <div class="col-md-6">
      <div class="form-group"><br>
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
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> # </th>
          <th class="text-center"> REQUIREMENT FOR TRAINING </th>
          <th class="text-center"> QUALITIFICATION OF EMPLOYEE </th>
          <th class="text-center"> ATTACHMENT </th>
        </tr>
        <tr ng-repeat="sub in data.TrainingNominationRequirement">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.requirement }}</td>
          <td class="text-left uppercase">{{ sub.qualification }}</td>
          <td class="text-left uppercase">{{ sub.attachment }}</td>
        </tr>
        <tr ng-show="data.TrainingNominationRequirement == ''">
          <td colspan="4" class="text-center">No available data</td>
        </tr>
      </table>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> NO. </th>
          <th class="text-center"> COMPLETE NAME </th>
          <th class="text-center"> POSITION/DESIGNATION </th>
          <th class="text-center"> ATTENDING THE ACTIVITY </th>
          <th class="text-center"> CONTACT NO. </th>
          <th class="text-center"> EMAIL ADDRESS </th>
          <th class="text-center"> FOOD RESTRICTION<br>/COMMENTS </th>
          <th class="text-center"> SIGNATURE & DATE </th>
        </tr>
        <tr ng-repeat="sub in data.TrainingAttendanceSub">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.employee_name }}</td>
          <td class="text-left uppercase">{{ sub.position }}</td>
          <td class="text-center">{{ sub.attending }}</td>
          <td class="text-left uppercase">{{ sub.contact_no }}</td>
          <td class="text-left uppercase">{{ sub.email }}</td>
          <td class="text-left uppercase">{{ sub.food }}</td>
          <td class="text-center"></td>
        </tr>
        <tr ng-show="data.TrainingAttendanceSub == ''">
          <td colspan="8" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>     
    <div class="col-md-12">
      <div class="pull-right">
        <?php if (hasAccess('l & d attendance/print', $currentUser)): ?>
          <button class="btn btn-info btn-min btn-sm" ng-click="print(data.TrainingAttendance)"><i class="fa fa-print"></i> PRINT </button>
        <?php endif ?>
        <?php if (hasAccess('l & d attendance/edit', $currentUser)): ?>
          <a href="#/training-attendance/edit/{{ data.TrainingAttendance.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a> 
        <?php endif ?>
        <?php if (hasAccess('l & d attendance/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.TrainingAttendance)"><i class="fa fa-trash"></i> DELETE</button>
        <?php endif ?>
      </div>
    </div>

    <div class="clearfix"></div><hr>      
  </div>
</div>
 <?php endif ?>
