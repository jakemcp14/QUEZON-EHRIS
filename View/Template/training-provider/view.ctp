<?php if (hasAccess('training providers/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW TRAINING PROVIDERS </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.TrainingProvider.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> NAME TRAINING PROVIDERS : </th>
            <td class="italic">{{ data.TrainingProvider.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> BACKGROUND OF TRAINING PROVIDER : </th>
            <td class="italic">{{ data.TrainingProvider.background }}</td>
          </tr>
          <tr>
            <th class="text-right"> ADDRESS : </th>
            <td class="italic">{{ data.TrainingProvider.address }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT PERSON NAME : </th>
            <td class="italic">{{ data.TrainingProvider.contact_person }}</td>
          </tr>
          <tr>
            <th class="text-right"> PHONE NUMBER : </th>
            <td class="italic">{{ data.TrainingProvider.phone_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMAIL ADDRESS : </th>
            <td class="italic">{{ data.TrainingProvider.email }}</td>
          </tr>
          <tr>
            <th class="text-right"> NUMBER OF YEARS IN EXISTENCE : </th>
            <td class="italic">{{ data.TrainingProvider.number_of_year }}</td>
          </tr>
          <tr>
            <th class="text-right"> ANNUAL SALES REVENUE : </th>
            <td class="italic">{{ data.TrainingProvider.annual_sales | number: 2 }}</td>
          </tr>
          <tr>
            <th class="text-right"> CURRENT YEAR : </th>
            <td class="italic">{{ data.TrainingProvider.current_year }}</td>
          </tr>
          <tr>
            <th class="text-right"> LAST YEAR : </th>
            <td class="italic">{{ data.TrainingProvider.last_year }}</td>
          </tr>
          <tr>
            <th class="text-right"> NUMBER OF EMPLOYEES : </th>
            <td class="italic">{{ data.TrainingProvider.number_of_employee }}</td>
          </tr>
          <tr>
            <th class="text-right"> TOTAL NUMBER OF TRAINED EMPLOYEES : </th>
            <td class="italic">{{ data.TrainingProvider.total_number_trained }}</td>
          </tr>
          <tr>
            <th class="text-right"> COMPANY WEBSITE : </th>
            <td class="italic">{{ data.TrainingProvider.website }}</td>
          </tr>
          <tr>
            <th class="text-right"> REGISTERED WITH : </th>
            <td class="italic">{{ data.TrainingProvider.registered }}</td>
          </tr>
        </table>
      </div> 

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> TRAINING FOCUS AREA </h3>
        <div class="clearfix"></div>
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th style="width: 15px;">#</th>
                <th class="text-center"> PLAN/VISSION </th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> NOTE </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.TrainingProviderSub">
                <td style="width: 15px;"> {{ $index + 1 }} </td>
                <td class="text-left uppercase">{{ sub.area }}</td>
                <td class="text-center">{{ sub.date }}</td>
                <td class="text-left uppercase">{{ sub.note }}</td>
              </tr>
              <tr ng-if="data.TrainingProviderSub == ''">
                <td class="text-center" colspan="4">No data available.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('training providers/edit', $currentUser)): ?>
          <a href="#/training-provider/edit/{{ data.TrainingProvider.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('training providers/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.TrainingProvider)"><i class="fa fa-trash"></i> DELETE</button>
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
