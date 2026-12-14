<?php if (hasAccess('evaluation/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PERFORMANCE REVIEW FOR JOB ORDER EMPLOYEE INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:15%"> CODE : </th>
            <td class="text-left">{{ data.EvaluationJo.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NO. : </th>
            <td class="text-left">{{ data.Employee.employeeNumber }}</td>
          </tr>
          <tr>
            <th class="text-right"> NAME OF RATEE : </th>
            <td class="text-left">{{ data.EvaluationJo.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> JOB TITLE : </th>
            <td class="text-left">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> ADDRESS : </th>
            <td class="text-left">{{ data.EvaluationJo.address }}</td>
          </tr>
          <tr>
            <th class="text-right"> RATER : </th>
            <td class="text-left">{{ data.EvaluationJo.remarks }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE STARTED : </th>
            <td class="text-left">{{ data.EvaluationJo.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> RENEWAL : </th>
            <td class="text-left">{{ data.EvaluationJo.renewal }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="text-left">{{ data.EvaluationJo.remarks }}</td>
          </tr>
        </table>
        <div class="clearfix"></div><hr>
        <div class="col-md-6">
          <table class="table table-bordered center">
            <thead>
              <tr class="bg-info">
                <th class="text-center"> FACTOR FOR REVIEW </th>
                <th class="text-center"> RATINGS </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-left" colspan="2">A.</td>
              </tr>
              <tr>
                <td class="text-left">1. Knowledge of the job</td>
                <td class="text-center">{{ data.EvaluationJo.first_value }}</td>
              </tr>
              <tr>
                <td class="text-left">2. Judgment or discretion</td>
                <td class="text-center">{{ data.EvaluationJo.second_value }}</td>
              </tr>
              <tr>
                <td class="text-left">3.  Initiative</td>
                <td class="text-center">{{ data.EvaluationJo.third_value }}</td>
              </tr>
              <tr>
                <td class="text-left">4.  Attitude towards work</td>
                <td class="text-center">{{ data.EvaluationJo.forth_value }}</td>
              </tr>
              <tr>
                <td class="text-left">5.  Personality</td>
                <td class="text-center">{{ data.EvaluationJo.fifth_value }}</td>
              </tr>
              <tr>
                <td class="text-left">6.  Self-expression</td>
                <td class="text-center">{{ data.EvaluationJo.six_value }}</td>
              </tr>
              <tr>
                <td class="text-left">7.  Conduct</td>
                <td class="text-center">{{ data.EvaluationJo.seven_value }}</td>
              </tr>
              <tr>
                <td class="text-left" colspan="7">B.</td>
              </tr>
              <tr>
                <td class="text-left">1.  Quality of work</td>
                <td class="text-center">{{ data.EvaluationJo.eight_value }}</td>
              </tr>
              <tr>
                <td class="text-left">2.  Quantity of work</td>
                <td class="text-center">{{ data.EvaluationJo.nine_value }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('evaluation/edit', $currentUser)): ?>
            <a href="#/evaluations-jo/edit/{{ data.EvaluationJo.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT </a> 
          <?php endif ?>
          <?php if (hasAccess('evaluation/edit', $currentUser)): ?>
            <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.EvaluationJo.id )"><i class="fa fa-print"></i> PRINT </button>
          <?php endif ?>
          <?php if (hasAccess('evaluation/delete', $currentUser)): ?> 
            <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.EvaluationJo)"><i class="fa fa-trash"></i> DELETE</button>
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
