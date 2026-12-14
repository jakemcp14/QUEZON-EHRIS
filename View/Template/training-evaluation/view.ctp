<?php if (hasAccess('l & d evaluation report/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> VIEW TRAINING ATTENDANCE INFORMATION</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.TrainingEvaluation.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="italic">{{ data.Employee.employeeNumber }}</td>
          <tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.Employee.full_name }}</td>
          <tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DIVISION/SECTION : </th>
            <td class="italic">{{ data.Employee.PlantillaOffice.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.TrainingEvaluation.date }}</td>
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
            <td class="text-left uppercase">{{ data.TrainingRecomendation.TrainingTitle.training_title }}</td>   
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
            <td class="text-left uppercase">{{ data.TrainingRecomendation.Resource.resource_person_name }} - {{ data.TrainingRecomendation.Resource.position }} - {{ data.TrainingRecomendation.Resource.company }}</td>   
          </tr>
          <tr>
            <th class="text-left"> L & D TYPE </th>
            <td class="text-left uppercase">{{ data.TrainingRecomendation.TrainingTitle.training_type }}</td>   
          </tr>
          <tr>
            <th class="text-left"> L & D SUB TYPE </th>
            <td class="text-left uppercase">{{ data.TrainingRecomendation.training_sub_type }}</td>   
          </tr>
        </tbody>
      </table>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <div class="col-md-12">
        <div class="form-group"><br>
          <table class="table table-bordered">
            <tr class="bg-info">
              <th class="w30px"> # </th>
              <th class="text-center" style="width: 200px"> DATE/S </th>
              <th class="text-center"> VENUE </th>
            </tr>
            <tr ng-repeat="sub in data.TrainingEvaluationSub">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="text-center">{{ sub.date }}</td>
              <td class="text-left uppercase">{{ sub.venue }}</td>
            </tr>
            <tr ng-show="data.TrainingEvaluationSub == ''">
              <td colspan="3" class="text-center">No available data</td>
            </tr>
          </table>
        </div>
      </div>
    </div>
    <div class="clearfix"></div><hr>     
    <div class="col-md-12">
      <div class="pull-right">
        <?php if (hasAccess('l & d evaluation report/print', $currentUser)): ?>
          <button class="btn btn-info btn-min btn-sm" ng-click="print(data.TrainingEvaluation)"><i class="fa fa-print"></i> PRINT </button>
        <?php endif ?>
        <?php if (hasAccess('l & d evaluation report/edit', $currentUser)): ?>
          <a href="#/training-evaluation/edit/{{ data.TrainingEvaluation.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a> 
        <?php endif ?>
        <?php if (hasAccess('l & d evaluation report/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.TrainingEvaluation)"><i class="fa fa-trash"></i> DELETE</button>
        <?php endif ?>
      </div>
    </div>

    <div class="clearfix"></div><hr>      
  </div>
</div>
 <?php endif ?>
