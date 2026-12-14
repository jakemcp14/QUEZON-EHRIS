<?php if (hasAccess('dibar/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW DIBAR INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> EMPLOYEE : </th>
            <td class="italic">{{ data.Dibar.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> SEX : </th>
            <td class="italic">{{ data.Employee.gender }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE AND PLACE OF BIRTH : </th>
            <td class="italic">{{ data.Dibar.birth }}</td>
          </tr>
          <tr>
            <th class="text-right"> OCCUPATION CATEGORY : </th>
            <td class="italic">{{ data.Dibar.category }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> AGENCY : </th>
            <td class="italic">{{ data.Dibar.agency }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE & PLACE OF EXAMINATION : </th>
            <td class="italic">{{ data.Dibar.date_of_examination }}</td>
          </tr>
          <tr>
            <th class="text-right"> ELIGIBILITY/RATING : </th>
            <td class="italic">{{ data.Dibar.rating }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.Dibar.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMAIL ADDRESS : </th>
            <td class="italic">{{ data.Dibar.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr>
              <th class="bg-info" colspan="9"> DECISION INFORMATION </th>
            </tr>
            <tr>
              <th style="width: 15px;">#</th>
              <th class="text-center"> DOCUMENT TYPE/NO./DATE </th>
              <th class="text-center"> SIGNATORY </th>
              <th class="text-center"> POSITION </th>
              <th class="text-center"> AGENCY </th>
              <th class="text-center"> OFFENSE </th>
              <th class="text-center"> PENALTY </th>
              <th class="text-center"> REMARKS </th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="sub in data.DibarDecision">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-left">{{ sub.document }}</td>
              <td class="text-left">{{ sub.signatory }}</td>
              <td class="text-center">{{ sub.position }}</td>
              <td class="text-left">{{ sub.agency }}</td>
              <td class="text-center">{{ sub.offense }}</td>
              <td class="text-center">{{ sub.penalty }}</td>
              <td class="text-center">{{ sub.remarks }}</td>
            </tr>
            <tr ng-if="data.DibarDecision == ''">
              <td class="text-center" colspan="8">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('dibar/edit', $currentUser)): ?>
            <a href="#/dibar/edit/{{ data.Dibar.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('dibar/delete', $currentUser)): ?> 
            <button class="btn btn-danger btn-min" ng-click="remove(data.Dibar)"><i class="fa fa-trash"></i> DELETE </button>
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
