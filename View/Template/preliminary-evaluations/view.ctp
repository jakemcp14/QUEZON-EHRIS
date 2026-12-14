<?php if (hasAccess('build-up of application/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PRELIMINARY EVALUATION (PE) INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:15%"> REFERENCE : </th>
            <td class="italic">{{ data.PreliminaryEvaluation.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.PreliminaryEvaluation.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.PreliminaryEvaluation.remarks }}</td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12" style="width:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th class = "text-center" colspan="4">VACANT POSITION INFORMATION</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th class="text-left" style="width: 15%"> Plantilla Item No. </th>
              <td class="text-left uppercase" style="width: 35%">{{ data.PreliminaryEvaluation.item_num }}</td>   
              <th class="text-left" style="width: 15%"> Eligibility </th>
              <td class="text-left uppercase">{{ data.PreliminaryEvaluation.eligibility }}</td>  
            </tr>
            <tr>
              <th class="text-left"> Position Title </th>
              <td class="text-left uppercase">{{ data.PreliminaryEvaluation.position_name }}</td> 
              <th class="text-left"> Education </th>
              <td class="text-left uppercase">{{ data.PreliminaryEvaluation.education }}</td>    
            </tr>
            <tr>
              <th class="text-left"> Place of Assignment </th>
              <td class="text-left uppercase">{{ data.PreliminaryEvaluation.office_name }}</td>  
              <th class="text-left"> Training </th>
              <td class="text-left uppercase">{{ data.PreliminaryEvaluation.training }}</td>   
            </tr>
            <tr>
              <th class="text-left"> Salary Grade </th>
              <td class="text-left uppercase">{{ data.PreliminaryEvaluation.salary_grade }}</td>  
              <th class="text-left"> Work Experience </th>
              <td class="text-left uppercase">{{ data.PreliminaryEvaluation.experience }}</td>   
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr class="bg-info">
            <th class="text-center" colspan = "8">APPLICANTS RELATED INFORMATION</th>
            <th class="text-center" colspan = "4">QUALIFICATION STANDARDS REQUIRED BY THE POSITION</th>
            <th class="text-center" colspan = "3">PRELIMINARY EVALUATION (PE) RESULTS</th>
            <th>REMARKS</th>
          </tr>
          <tr class="bg-info">
            <th class="text-center">#</th>
            <th class="text-center">CODE</th>
            <th class="text-center">NAME</th>
            <th class="text-center">POSITION<br>APPLIED</th>
            <th class="text-center">EMAIL</th>
            <th class="text-center">CONTACT<br>NUMBER</th>
            <th class="text-center">MODE OF SUBMISSION (HC, C & Email)</th>
            <th class="text-center">DATE<br>SUBMITTED</th>
            <th class="text-center">EDUCATION<br>{{ data.PreliminaryEvaluation.education }}</th>
            <th class="text-center">TRAININGS<br>{{ data.PreliminaryEvaluation.training }}</th>
            <th class="text-center">WORK<br>EXPIRIENCE<br>{{ data.PreliminaryEvaluation.expirience }}</th>
            <th class="text-center">ELIGIBILITY <br>{{ data.PreliminaryEvaluation.eligibility }}</th>
            <th class="text-center">QUALIFICATION<br>STANDARD</th>
            <th class="text-center">REQUIRED<br>DOCUMENTARY<br>REQUIREMENT<br>FOR<br>PUBLICATION</th>
            <th class="text-center">FINAL<br>EVALUATION</th>
            <td></td>
          </tr>
        </thead>
        <tbody>
          <tr ng-repeat="sub in data.PreliminaryEvaluationApplicant">
            <td style="width: 15px;"> {{ $index + 1 }} </td>
            <td class="text-center">{{ sub.reference }}</td>
            <td class="text-left">{{ sub.applicant_name }}</td>
            <td class="text-left">{{ sub.position_name }}</td>
            <td class="text-left">{{ sub.email }}</td>
            <td class="text-left"> {{ sub.contact_number }} </td>
            <td class="text-center">{{ sub.mode_submission }}</td>
            <td class="text-center">{{ sub.date }}</td>
            <td class="text-left">{{ sub.education }}</td>
            <td class="text-left">{{ sub.training }}</td>
            <td class="text-left">{{ sub.experience }}</td>
            <td class="text-left">{{ sub.eligibility }}</td>
            <td class="text-center">{{ sub.qualification }}</td>
            <td></td>
            <td class="text-center">{{ sub.final }}</td>
            <td></td>
          </tr>
          <tr ng-if="data.PreliminaryEvaluationApplicant == ''">
            <td class="text-center" colspan="16">No data available.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('build-up of application/edit', $currentUser)): ?>
            <a href="#/preliminary-evaluations/edit/{{ data.PreliminaryEvaluation.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?>
          <?php if (hasAccess('build-up of application/delete', $currentUser)): ?> 
            <button class="btn btn-danger btn-min" ng-click="remove(data.PreliminaryEvaluation)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
