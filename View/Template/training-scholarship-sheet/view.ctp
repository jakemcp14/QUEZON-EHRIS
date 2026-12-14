<?php if (hasAccess('l & d scholarship evaluation sheet/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading uppercase"><i class="fa fa-dot-circle-o"></i> VIEW SCHOLARSHIP EVALUATION SHEET INFORMATION</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.TrainingScholarshipSheet.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE/DIVISION : </th>
            <td class="italic">{{ data.PlantillaOffice.name }}</td>
          <tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.TrainingScholarshipSheet.date }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12">
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr class="bg-info">
            <th class = "text-center" colspan="2"> NOMINEE INFORMATION </th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th class="text-left" style="width: 15%"> NOMINEE </th>
            <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.employee_name }}</td>   
          </tr>
          <tr>
            <th class="text-left"> POSITION </th>
            <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.position }}</td>   
          </tr>
          <tr>
            <th class="text-left"> DIVISION </th>
            <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.division }}</td>   
          </tr>
          <tr>
            <th class="text-left"> TRAINING </th>
            <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.training }}</td>   
          </tr>
          <tr>
            <th class="text-left"> DURATION </th>
            <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.duration }}</td>   
          </tr>
          <tr>
            <th class="text-left"> VENUE </th>
            <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.venue }}</td>   
          </tr>
          <tr>
            <th class="text-left"> SPONSOR </th>
            <td class="text-left uppercase">{{ data.TrainingScholarshipSheet.sponsor }}</td>   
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
              <th class="text-center" colspan="5">EVALUATION OF MINIMUM REQUIREMENTS </th>
            </tr>
            <tr>
              <th class="w30px"> NO. </th>
              <th class="text-center"> REQUIREMENTS </th>
              <th class="text-center"> EVALUATION </th>
              <th class="text-center"> PROOF </th>
              <th class="text-center"> DETAILS </th>
            </tr>
            <tr ng-repeat="sub in data.TrainingScholarshipSheetSub">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="text-left uppercase">{{ sub.requirements }}</td>
              <td class="text-left uppercase">{{ sub.evaluation }}</td>
              <td class="text-left uppercase">{{ sub.proof }}</td>
              <td class="text-left uppercase">{{ sub.details }}</td>
            </tr>
            <tr ng-show="data.TrainingScholarshipSheetSub == ''">
              <td colspan="5" class="text-center">No available data</td>
            </tr>
          </table>
        </div>
      </div>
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
