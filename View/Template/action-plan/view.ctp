<?php if (hasAccess('l & d action plan/view', $currentUser)): ?>
    <div class="panel panel-primary">
        <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> VIEW LEARNING ACTION PLAN</div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-striped">
                        <tr>
                            <th class="text-right" style="width:20%"> REFERENCE : </th>
                            <td class="italic">{{ data.ActionPlan.code }}</td>
                        </tr>
                        <tr>
                            <th class="text-right"> EMPLOYEE NAME : </th>
                            <td class="italic">{{ data.ActionPlan.employee_name }}</td>
                        <tr>
                        <tr>
                            <th class="text-right"> DATE FILED : </th>
                            <td class="italic">{{ data.ActionPlan.date_attended }}</td>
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
                            <th class="text-center" colspan="2"> LEARNING ACTION PLAN INFORMATION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="text-left" style="width: 15%"> INTERVENTION ATTENDED </th>
                            <td class="text-left uppercase">{{ data.ActionPlan.intervention_attended }}</td>
                        </tr>
                        <tr>
                            <th class="text-left"> TYPE OF INTERVENTION </th>
                            <td class="text-left uppercase">{{ data.ActionPlan.type_of_intervention }}</td>
                        </tr>
                        <tr>
                            <th class="text-left"> DURATION </th>
                            <td class="text-left uppercase"
                                ng-bind="(data.ActionPlan.hours | number:0) +
             ((data.ActionPlan.hours | number:0) > 1 ? ' hrs' : ' hr')">
                            </td>

                        </tr>
                        <tr>
                            <th class="text-left"> COURSE DESCRIPTION </th>
                            <td class="text-left uppercase">{{data.ActionPlan.description}}</td>
                        </tr>
                        <tr>
                            <th class="text-left"> OBJECTIVE </th>
                            <td class="text-left uppercase">{{ data.ActionPlan.objective }}</td>
                        </tr>
                        <tr>
                            <th class="text-left"> SPECIFIC STEPS NEEDED TO ACHIEVE OBJECTIVE/s </th>
                            <td class="text-left uppercase">{{ data.ActionPlan.specific_steps }}</td>
                        </tr>
                        <tr>
                            <th class="text-left"> RESOURCES NEEDED </th>
                            <td class="text-left uppercase">{{ data.ActionPlan.resources_needed }}</td>
                        </tr>
                        <tr>
                            <th class="text-left"> EVIDENCE/PROOF THAT OBJECTIVE IS ACHIEVED </th>
                            <td class="text-left uppercase">{{ data.ActionPlan.evidence }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- <div class="col-md-6">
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
    </div>  -->
            <div class="clearfix"></div>
            <hr>
            <div class="col-md-12">
                <div class="pull-right">
                    <?php if (hasAccess('l & d action plan/print', $currentUser)): ?>
                        <button class="btn btn-info btn-min btn-sm" ng-click="print(data.ActionPlan)"><i class="fa fa-print"></i> PRINT </button>
                    <?php endif ?>
                    <?php if (hasAccess('l & d action plan/edit', $currentUser)): ?>
                        <a href="#/learning-action-plan/edit/{{ data.ActionPlan.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a>
                    <?php endif ?>
                    <?php if (hasAccess('l & d action plan/delete', $currentUser)): ?>
                        <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.ActionPlan)"><i class="fa fa-trash"></i> DELETE</button>
                    <?php endif ?>
                </div>
            </div>

            <div class="clearfix"></div>
            <hr>
        </div>
    </div>
<?php endif ?>