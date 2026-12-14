<?php if (hasAccess('incentives nomination/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW INCENTIVE NOMINATION INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:15%"> REFERENCE : </th>
            <td class="italic">{{ data.IncentiveNomination.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE : </th>
            <td class="italic">{{ data.PlantillaOffice.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.IncentiveNomination.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> TYPE OF AWARD : </th>
            <td class="italic">{{ data.Incentive.type }}</td>
          </tr>
          <tr>
            <th class="text-right"> OPENING DATE : </th>
            <td class="italic">{{ data.Incentive.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> CLOSING DATE : </th>
            <td class="italic">{{ data.Incentive.date_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> NOMINATED BY : </th>
            <td class="italic">{{ data.Employee.full_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.IncentiveNomination.remarks }}</td>
          </tr>
        </table>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> AWARD REQUIREMENTS </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> # </th>
          <th class="text-center"> CRITERIA </th>
          <th class="text-center"> DOCUMENT REQUIREMENT </th>
        </tr>
        <tr ng-repeat="sub in data.IncentiveNominationRequirement">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.criteria }}</td>
          <td class="text-left uppercase">{{ sub.attachment }}</td>
        </tr>
        <tr ng-show="data.IncentiveNominationRequirement == ''">
          <td colspan="3" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> REWARDS </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> # </th>
          <th class="text-center"> REWARD </th>
        </tr>
        <tr ng-repeat="sub in data.IncentiveNominationReward">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.reward }}</td>
        </tr>
        <tr ng-show="data.IncentiveNominationReward == ''">
          <td colspan="2" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> AWARD NOMINEES </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="text-center" style="width: 100px"> </th>
          <th class="w30px"> NO. </th>
          <th class="text-center"> COMPLETE NAME </th>
          <th class="text-center"> POSITION/DESIGNATION </th>
          <th class="text-center"> UPLOADED REQUIREMENS </th>
          <th class="text-center" style="width: 200px"> STATUS </th>
        </tr>
        <tr ng-repeat="sub in data.IncentiveNominationSub">
          <td class="text-center">
            <?php if (hasAccess('IncentiveNominations/approve', $currentUser)): ?>
              <a class="btn btn-warning btn-xs no-border-radius" ng-disabled = "sub.status == 1" ng-click="approve(sub)"><i class="fa fa-check"></i></a>
            <?php endif ?> 
            <?php if (hasAccess('IncentiveNominations/disapprove', $currentUser)): ?>
              <a class="btn btn-danger btn-xs no-border-radius" ng-disabled = "sub.status == 2" ng-click="disapprove(sub)"><i class="fa fa-close"></i></a>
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
        <tr ng-show="data.IncentiveNominationSub == ''">
          <td colspan="6" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>  
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('incentives nomination/edit', $currentUser)): ?>
          <a href="#/incentives-nomination/edit/{{ data.IncentiveNomination.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?> 
          <?php if (hasAccess('incentives nomination/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.IncentiveNomination)"><i class="fa fa-trash"></i> DELETE</button>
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
