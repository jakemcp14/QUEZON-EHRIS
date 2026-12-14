<?php if (hasAccess('l & d nomination/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> VIEW TRAINING NOMINATION INFORMATION</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.TrainingNomination.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE/DIVISION : </th>
            <td class="italic">{{ data.PlantillaOffice.name }}</td>
          <tr>
          <tr>
            <th class="text-right"> NOMINATED BY : </th>
            <td class="italic">{{ data.Employee.full_name }}</td>
          <tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.TrainingNomination.date }}</td>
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
    <h3 class="table-top-title"> L & D REQUIREMENTS </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> NO. </th>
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
    <h3 class="table-top-title"> L & D NOMINEES </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="text-center" style="width: 120px"> </th>
          <th class="w30px"> NO. </th>
          <th class="text-center"> COMPLETE NAME </th>
          <th class="text-center"> POSITION/DESIGNATION </th>
          <th class="text-center"> UPLOADED REQUIREMENTS </th>
          <th class="text-center" style="width: 200px"> STATUS </th>
        </tr>
        <tr ng-repeat="sub in data.TrainingNominationSub">
          <td class="text-center">
            <?php if (hasAccess('l & d nomination/approve', $currentUser)): ?>
              <a class="btn btn-warning btn-xs no-border-radius" ng-disabled = "sub.status == 1" ng-click="approve(sub)"><i class="fa fa-check"></i></a>
              <a class="btn btn-danger btn-xs no-border-radius" ng-disabled = "sub.status == 2" ng-click="disapprove(sub)"><i class="fa fa-close"></i></a>
            <?php endif ?> 
            <?php if (hasAccess('l & d nomination/print', $currentUser)): ?>
              <!-- <a class="btn btn-info btn-xs no-border-radius" ng-click="print_nominee(sub)"><i class="fa fa-print"></i></a> -->
            <?php endif ?> 
          </td>
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.employee_name }}</td>
          <td class="text-left uppercase">{{ sub.position }}</td>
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
            <span class="label label-warning" ng-if="sub.status == 0">PENDING</span>
            <span class="label label-success" ng-if="sub.status == 1">APPROVED</span>
            <span class="label label-danger" ng-if="sub.status == 2">DISAPPROVED</span>
          </td>
        </tr>
        <tr ng-show="data.TrainingNominationSub == ''">
          <td colspan="6" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>     
    <div class="col-md-12">
      <div class="pull-right">
        <?php if (hasAccess('l & d nomination/print', $currentUser)): ?>
          <button class="btn btn-info btn-min btn-sm" ng-click="print(data.TrainingNomination)"><i class="fa fa-print"></i> PRINT </button>
        <?php endif ?>
        <?php if (hasAccess('l & d nomination/edit', $currentUser)): ?>
          <a href="#/training-nomination/edit/{{ data.TrainingNomination.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a> 
        <?php endif ?>
        <?php if (hasAccess('l & d nomination/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.TrainingNomination)"><i class="fa fa-trash"></i> DELETE</button>
        <?php endif ?>
      </div>
    </div>

    <div class="clearfix"></div><hr>      
  </div>
</div>
 <?php endif ?>
