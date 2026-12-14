<?php if (hasAccess('agency level award/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW AGENCY LEVEL AWARD INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.AgencyLevelAward.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> TYPE OF AWARD : </th>
            <td class="italic">{{ data.AgencyLevelAward.type }}</td>
          </tr>
          <tr>
            <th class="text-right"> OPENING DATE : </th>
            <td class="italic">{{ data.AgencyLevelAward.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> CLOSING DATE : </th>
            <td class="italic">{{ data.AgencyLevelAward.date_to }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESCRIPTION : </th>
            <td class="italic">{{ data.AgencyLevelAward.remarks }}</td>
          </tr>
        </table>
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
          <tr ng-repeat="sub in data.AgencyLevelAwardRequirement">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-left uppercase">{{ sub.criteria }}</td>
            <td class="text-left uppercase">{{ sub.attachment }}</td>
          </tr>
          <tr ng-show="data.AgencyLevelAwardRequirement == ''">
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
          <tr ng-repeat="sub in data.AgencyLevelAwardReward">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-left uppercase">{{ sub.reward }}</td>
          </tr>
          <tr ng-show="data.AgencyLevelAwardReward == ''">
            <td colspan="2" class="text-center">No available data</td>
          </tr>
        </table>
      </div> 
    </div>
    <div class="clearfix"></div><hr>
    <h3 class="table-top-title"> AWARD NOMINEES </h3>
    <div class="clearfix"></div>
    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
      <table class="table table-bordered">
        <tr class="bg-info">
          <th class="w30px"> NO. </th>
          <th class="text-center"> COMPLETE NAME </th>
          <th class="text-center"> POSITION/DESIGNATION </th>
          <th class="text-center"> UPLOADED REQUIREMENS </th>
        </tr>
        <tr ng-repeat="sub in data.AgencyLevelAwardNominationSub">
          <td class="text-center">{{ $index + 1 }}</td>
          <td class="text-left uppercase">{{ sub.employee_name }}</td>
          <td class="text-left uppercase">{{ sub.position }}</td>
          <td class="text-left uppercase">
            <table class="table table-bordered">
              <tbody>
                <tr ng-repeat="subs in sub.images">
                  <td class="uppercase text-left"> <a href="{{ subs.imageSrc }}">{{ subs.name }}</a></td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
        <tr ng-show="data.AgencyLevelAwardNominationSub == ''">
          <td colspan="4" class="text-center">No available data</td>
        </tr>
      </table>
    </div> 
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('agency level award/edit', $currentUser)): ?>
          <a href="#/agency-level-award/edit/{{ data.AgencyLevelAward.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?> 
          <?php if (hasAccess('agency level award/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.AgencyLevelAward)"><i class="fa fa-trash"></i> DELETE</button>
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
