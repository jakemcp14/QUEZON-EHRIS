<?php if (hasAccess('accomplishment report approval/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW ACCOMPLISHMENT REPORT INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.AccomplishmentReport.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.AccomplishmentReport.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.AccomplishmentReport.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE : </th>
            <td class="italic">{{ data.Employee.PlantillaOffice.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.Employee.PlantillaPosition.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERIOD : </th>
            <td class="italic">{{ data.AccomplishmentReport.period }}</td>
          </tr>
          <tr ng-show = "data.AccomplishmentReport.approved_by_name != ''">
            <th class="text-right"> ENDORSED BY : </th>
            <td class="italic">{{ data.AccomplishmentReport.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.AccomplishmentReport.confirmed_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.AccomplishmentReport.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.AccomplishmentReport.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.AccomplishmentReport.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.AccomplishmentReport.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.AccomplishmentReport.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.AccomplishmentReport.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.AccomplishmentReport.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.AccomplishmentReport.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.AccomplishmentReport.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.AccomplishmentReport.approve == 4"> APPROVED </span>
              <span ng-if="data.AccomplishmentReport.approve == 3"> CANCELLED </span>
              <span ng-if="data.AccomplishmentReport.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.AccomplishmentReport.approve == 1"> ENDORSED </span>
              <span ng-if="data.AccomplishmentReport.approve == 0"> PENDING </span>
            </td>
          </tr>
        </table>
      </div>  
      <div class="clearfix"></div><hr>

      <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th style="width: 15px;" rowspan="2"> # </th>
              <th class="text-center" style="width: 100px" rowspan="2"> ACTION </th>
              <th class="text-center" colspan="2"> DATE </th>
              <th class="text-center" colspan="2"> TIME (DURATION) </th>
              <th class="text-center" rowspan="2"> SPECIFIC OF WORK ACCOMPLISHED </th>
              <th class="text-center" colspan="3"> Authorized to claim for<br>(please select one) </th>
              <th class="text-center" rowspan="2"> REMARKS </th>
            </tr>
            <tr class="bg-info">
              <th class="text-center"> DAY </th>
              <th class="text-center"> Day of the <br> Week </th>
              <th class="text-center"> FROM </th>
              <th class="text-center"> TO </th>
              <th class="text-center"> OT PAY </th>
              <th class="text-center"> COC </th>
              <th class="text-center"> OT PAY & COC </th>
            </tr>

          </thead>
          <tbody>
            <tr ng-repeat="sub in data.AccomplishmentReportSub">
              <td style="width: 15px;"> {{ $index + 1 }} </td>
              <td class="text-center"><i><a href="javascript:void(0)" ng-click="viewDetails(sub)">VIEW ACTUAL</a></i></td>
              <td class="text-center">{{ sub.day }}</td>
              <td class="text-left uppercase">{{ sub.day_word }}</td>
              <td class="text-center">{{ sub.duration_from }}</td>
              <td class="text-center">{{ sub.duration_to }}</td>
              <td class="text-left">{{ sub.work }}</td>
              <td class="text-center">{{ sub.ot_pay }}</td>
              <td class="text-center">{{ sub.coc }}</td>
              <td class="text-center">{{ sub.ot_pay_coc }}</td>
              <td class="text-left">{{ sub.remarks }}</td>
            </tr>
            <tr ng-if="data.AccomplishmentReportSub != ''">
              <th class="text-right" colspan="7"> TOTAL </th>
              <th class="text-center">{{ data.AccomplishmentReport.total_ot }}</th>
              <th class="text-center">{{ data.AccomplishmentReport.total_coc }}</th>
              <th class="text-center">{{ data.AccomplishmentReport.total_ot_coc }}</th>
              <th colspan="2"></th>
            </tr>
            <tr ng-if="data.AccomplishmentReportSub == ''">
              <td class="text-center" colspan="11">No data available.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-left" colspan="2">UPLOADED FILES</th>
              </tr>
              <tr>
                <th class="w30px text-center">#</th>
                <th class="text-center">FILE NAME</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="image in accomplishmentImage">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="uppercase text-left">
                  <a href="{{ image.imageSrc }}">{{ image.name }}</a>
              </tr>
              <tr ng-if = "accomplishmentImage == ''">
                <td class="text-center" colspan="2">No data available . . .</td>
              </tr>
            </tbody>
          </table>
        </div>

    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('accomplishment report approval/approve', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="approve(data.AccomplishmentReport)" ng-disabled="data.AccomplishmentReport.approve == 1 || data.AccomplishmentReport.approve == 4 || data.AccomplishmentReport.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> ENDORSE </a>
          <?php endif ?>
          <?php if (hasAccess('accomplishment report approval/confirm', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="confirm(data.AccomplishmentReport)" ng-disabled="data.AccomplishmentReport.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('accomplishment report approval/disapprove', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="disapprove(data.AccomplishmentReport)" ng-disabled="data.AccomplishmentReport.approve == 2 || data.AccomplishmentReport.approve == 4 || data.AccomplishmentReport.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?>
          <?php if (hasAccess('accomplishment report approval/edit', $currentUser)): ?>
          <a href="#/admin-accomplishment-reports/edit/{{ data.AccomplishmentReport.id }}" ng-disabled="data.AccomplishmentReport.approve == 4 || data.AccomplishmentReport.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?>
          <?php if (hasAccess('accomplishment report approval/print work accomplishment', $currentUser)): ?>
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.AccomplishmentReport.id )"><i class="fa fa-print"></i> PRINT</button>
          <?php endif ?>
          <?php if (hasAccess('accomplishment report approval/cancel', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="cancel(data.AccomplishmentReport)" ng-disabled = "data.AccomplishmentReport.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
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
<div class="modal fade" id="view-dtr-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" style="width:80%;">>
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title"> EMPLOYEE DAILY TIME RECORD </h4>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="bg-info" colspan="9"> RECORDS</th>
              </tr>
              <tr>
                <th class="w30px">#</th>
                <th class="text-center"> DATE </th>
                <th class="text-center"> DAY </th>
                <th class="text-center"> TIME IN(AM) </th>
                <th class="text-center"> TIME OUT(AM) </th>
                <th class="text-center"> TIME IN(PM) </th>
                <th class="text-center"> TIME OUT(PM) </th>
                <th class="text-center"> TIME IN(OT) </th>
                <th class="text-center"> TIME OUT(OT) </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day_in_word }}</td>
                <td class="text-center uppercase">{{ datax.am_in_actual }}</td>
                <td class="text-center uppercase">{{ datax.am_out_actual }}</td>
                <td class="text-center uppercase">{{ datax.pm_in_actual }}</td>
                <td class="text-center uppercase">{{ datax.pm_out_actual }}</td>
                <td class="text-center uppercase">{{ datax.ot_in_actual }}</td>
                <td class="text-center uppercase">{{ datax.ot_out_actual }}</td>
              </tr> 
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
      </div>
    </div>
  </div>
</div>