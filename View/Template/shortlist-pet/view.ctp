<?php if (hasAccess('shortlist pet/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW SHORTLIST (PRE EMPLOYMENT TEST) INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:15%"> REFERENCE : </th>
            <td class="italic">{{ data.ShortlistPet.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> P.E. NO : </th>
            <td class="italic">{{ data.PreliminaryEvaluation.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION TITLE : </th>
            <td class="italic">{{ data.PreliminaryEvaluation.position_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PLANTILLA ITEM NO. : </th>
            <td class="italic">{{ data.PreliminaryEvaluation.item_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> SALARY GRADE : </th>
            <td class="italic">{{ data.PreliminaryEvaluation.salary_grade }}</td>
          </tr>
          <tr>
            <th class="text-right"> APPLICANT NAME : </th>
            <td class="italic">{{ data.WalkInApplicant.full_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PLACE OF ASSIGNMENT : </th>
            <td class="italic">{{ data.PreliminaryEvaluation.office_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.ShortlistPet.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS : </th>
            <td class="italic">
              <span ng-if="data.ShortlistPet.status == 0" class="label label-warning"> PENDING </span>
              <span ng-if="data.ShortlistPet.status == 1" class="label label-success"> PASSED </span>
              <span ng-if="data.ShortlistPet.status == 2" class="label label-danger"> FAILED </span>
            </td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('shortlist pet/passed', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="passed(data.ShortlistPet)" ng-disabled="data.ShortlistPet.status == 1" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> PASSED </a>
          <?php endif ?>
          <?php if (hasAccess('shortlist pet/failed', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="failed(data.ShortlistPet)" ng-disabled="data.ShortlistPet.status == 2" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-times"></i> FAILED </a>
          <?php endif ?>
          <?php if (hasAccess('shortlist pet/edit', $currentUser)): ?>
            <a href="#/shortlist-pet/edit/{{ data.ShortlistPet.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('shortlist pet/delete', $currentUser)): ?> 
            <button class="btn btn-danger btn-min" ng-click="remove(data.ShortlistPet)"><i class="fa fa-trash"></i> DELETE </button>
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
