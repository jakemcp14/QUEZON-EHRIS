<?php if (hasAccess('evaluation/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW EVALUATION INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> CODE : </th>
            <td class="italic">{{ data.Evaluation.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE : </th>
            <td class="italic">{{ data.Evaluation.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> RATER : </th>
            <td class="italic">{{ data.Evaluation.rater_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.Evaluation.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Evaluation.position_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.Evaluation.remarks }}</td>
          </tr>
        </table>
      </div> 
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <table class="table table-bordered center">
          <thead>
            <tr class="bg-info">
              <th class="text-center" style="width: 3%"> # </th>
              <th class="text-center" style="width: 15%"> LABEL </th>
              <th class="text-center" style="width: 65%"> DESCRIPTION </th>
              <th class="text-center" style="width: 17%"> VALUE </th>
            </tr>
          </thead>
          <tbody ng-repeat="sub in data.EvaluationSub">
            <tr>
              <td>{{ $index + 1 }}</td>
              <th class="text-left uppercase"> Competency </th>
              <td class="text-left uppercase">{{ sub.competency }}</td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <th class="text-left uppercase"> Definition </th>
              <td class="text-left uppercase">{{ sub.definition }}</td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <th class="text-left uppercase"> Level </th>
              <td class="text-left uppercase">{{ sub.level }}</td>
              <td></td>
            </tr>
            <tr ng-repeat="datax in sub.EvaluationSubBehaviour">
              <td></td>
              <th class="text-left uppercase"> {{ $index == 0 ? 'BEHAVIOUR' : '' }} </th>
              <td class="text-left uppercase">{{ datax.behaviour }}</td>
              <td class="text-center uppercase">{{ datax.level }}</td>
            </tr>
          </tbody>
          <tr ng-if = "data.EvaluationSub == ''">
            <td colspan="4" class="text-center">No available data</td>
          </tr>
        </table>
      </div>
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('evaluation/edit', $currentUser)): ?>
          <a href="#/evaluations/edit/{{ data.Evaluation.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('evaluation/delete', $currentUser)): ?> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.Evaluation)"><i class="fa fa-trash"></i> DELETE </button>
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
