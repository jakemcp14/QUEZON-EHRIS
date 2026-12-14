<?php if (hasAccess('daily time record/view', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DAILY TIME RECORD </div>
    <div class="panel-body">
      <div class="row">
        <div class="col-md-12">
          <table class="table table-striped">
            <tr>
              <th class="text-right" style="width: 20%"> DTR CODE : </th>
              <td class="italic uppercase">{{ data.DailyTimeRecord.code }}</td>
            </tr>
            <tr>
              <th class="text-right"> EMPLOYEE TYPE : </th>
              <td class="italic uppercase">{{ data.EmploymentStatus.name }}</td>
            </tr>
            <tr>
              <th class="text-right"> MONTH : </th>
              <td class="italic uppercase">{{ data.DailyTimeRecord.month }}</td>
            </tr>
            <!-- <tr>
              <th class="text-right"> PAY PERIOD : </th>
              <td class="uppercase italic" colspan="3">
                <span ng-if="data.DailyTimeRecord.selectPeriod == 'first'" class="label label-info">FIRST PERIOD OF {{ data.DailyTimeRecord.month }}</span>
                <span ng-if="data.DailyTimeRecord.selectPeriod == 'second'" class="label label-danger">SECOND PERIOD OF {{ data.DailyTimeRecord.month }}</span>
              </td>
            </tr> -->
            <tr>
              <th class="text-right"> TRANSACTION DATE : </th>
              <td class="italic uppercase">{{ data.DailyTimeRecord.date }}</td>
            </tr>
            <tr>
              <th class="text-right"> START DATE : </th>
              <td class="italic uppercase">{{ data.DailyTimeRecord.startDate }}</td>
            </tr>
            <tr>
              <th class="text-right"> END DATE : </th>
              <td class="italic uppercase">{{ data.DailyTimeRecord.endDate }}</td>
            </tr>
            <tr>
              <th class="text-right"> REMARKS : </th>
              <td class="italic uppercase">{{ data.DailyTimeRecord.remarks }}</td>
            </tr>
          </table>
        </div>
        <div class="clearfix"></div>
        <hr>
        <div class="col-md-8">
          <div class="btn-group btn-group-sm btn-min">
            <?php if (hasAccess('daily time record/compute dtr', $currentUser)): ?>
              <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="compute(data.DailyTimeRecord)"><i class="fa fa-cogs"></i> COMPUTE DTR </button>
            <?php endif ?>
            <?php if (hasAccess('daily time record/import dtr', $currentUser)): ?>
              <button class="btn btn-info btn-sm btn-min" ng-click="import()"><i class="fa fa-file-excel-o"></i> IMPORT DTR </button>
              <button class="btn btn-danger btn-sm btn-min" ng-click="importlogs()"><i class="fa fa-file-excel-o"></i> IMPORT LOGS </button>
              <button class="btn btn-primary btn-sm btn-min" ng-click="synclogs(data.DailyTimeRecord)"><i class="fa fa-file-excel-o"></i> RESYNC LOGS </button>
            <?php endif ?>
            <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="load()"><i class="fa fa-refresh"></i> RELOAD </button>
          </div>
        </div>
        <div class="clearfix"></div>
        <hr>
        <div class="col-md-12">
          <div class="panel-group" id="accordion1">
            <div class="panel panel-default">
              <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion1" data-target="#dtr">
                <h4 class="panel-title">
                  ATTENDANCE MONITORING MANAGEMENT
                </h4>
              </div>
              <div id="dtr" class="panel-collapse collapse in">
                <div class="panel-body">
                  <div class="col-md-12" style="width:100%; height:400px; overflow-y:auto;overflow-x:auto;">
                    <table class="table table-bordered table-striped table-hover">
                      <thead>
                        <tr class="bg-info">
                          <th class="text-center w30px"> # </th>
                          <th class="text-center"> EMPLOYEE NUMBER </th>
                          <th class="text-center"> EMPLOYEE NAME </th>
                          <th class="text-center"> DATE </th>
                          <th class="text-center"> AM IN </th>
                          <th class="text-center"> AM OUT </th>
                          <th class="text-center"> PM IN </th>
                          <th class="text-center"> PM OUT </th>
                          <th class="text-center"> OT IN </th>
                          <th class="text-center"> OT OUT </th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="sub in data.DailyTimeRecordImport">
                          <td class="text-center">{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                          <td class="text-center">{{ sub.employeeNumber }}</td>
                          <td class="text-left uppercase">{{ sub.employee_name }}</td>
                          <td class="text-center uppercase">{{ sub.date | date : 'MM/dd/yyyy' }}</td>
                          <td class="text-center uppercase">{{ sub.am_in }}</td>
                          <td class="text-center uppercase">{{ sub.am_out }}</td>
                          <td class="text-center uppercase">{{ sub.pm_in }}</td>
                          <td class="text-center uppercase">{{ sub.pm_out }}</td>
                          <td class="text-center uppercase">{{ sub.ot_in }}</td>
                          <td class="text-center uppercase">{{ sub.ot_out }}</td>
                          <td class="w30px">
                            <div class="btn-group btn-group-xs">
                              <a class="btn btn-danger no-border-radius" ng-click="removeImported(sub);"><i class="fa fa-trash"></i></a>
                            </div>
                          </td>
                        </tr>
                        <tr ng-if="data.DailyTimeRecordImport == ''">
                          <td class="text-center" colspan="11">No data available.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="col-md-6" style="margin-top: 24px">
                    <button class="btn btn-primary btn-sm btn-min" ng-click="sync(data.DailyTimeRecord)"><i class="fa fa-refresh"></i> SYNC DTR</button>
                  </div>
                  <div class="col-md-6">
                    <ul class="pagination pull-right">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="load({ page: 1 })"><sub>&laquo;&laquo;</sub></a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="load({ page: paginator.page - 1 })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
                        <a href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="load({ page: paginator.page + 1 })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="load({ page: paginator.pageCount })"><sub>&raquo;&raquo;</sub> </a>
                      </li>
                    </ul>

                    <div class="clearfix"></div>

                    <div class="pull-right" ng-show="paginator.pageCount > 0">
                      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="clearfix"></div>
        <hr>
        <div class="col-md-8" style="margin-bottom: 3px">
          <div class="btn-group btn-group-sm btn-min">
            <?php if (hasAccess('daily time record/approve dtr', $currentUser)): ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="approveAll(data.DailyTimeRecord)"><i class="fa fa-check"></i> APPROVE DTR</button>
            <?php endif ?>
          </div>
        </div>
        <!--DTR-->
        <div class="12">
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
              <thead>
                <tr class="bg-info">
                  <th class="text-center" style="width: 30px"> # </th>
                  <th class="w30px">
                    <input icheck type="checkbox" ng-init="selectAll = false" ng-model="selectAll" ng-change="selectall()">
                  </th>
                  <th class="text-center" style="width: 90px"> </th>
                  <th class="text-center" style="width: 100px"> ACTION </th>
                  <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                  <th class="text-center"> EMPLOYEE NAME </th>
                  <th class="text-center"> POSITION </th>
                  <th class="text-center"> ATTENDANCE </th>
                  <th class="text-center"> TARDINESS </th>
                  <th class="text-center" style="width: 200px"> STATUS </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in data.DailyTimeRecordEmployee track by data.id">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td>
                    <input icheck type="checkbox" ng-model="data.check">
                  </td>
                  <td class="text-center">
                    <?php if (hasAccess('daily time record/approve dtr', $currentUser)): ?>
                      <a class="btn btn-warning btn-xs no-border-radius" ng-disabled="data.approved_by_id != null" ng-click="approve(data)"><i class="fa fa-check"></i></a>
                    <?php endif ?>
                    <?php if (hasAccess('daily time record/print employee dtr', $currentUser)): ?>
                      <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_per_dtr(data)"><i class="fa fa-print"></i></a>
                    <?php endif ?>
                  </td>
                  <td class="text-center"><i><a href="javascript:void(0)" ng-click="viewDetails(data)">VIEW DETAILS</a></i></td>
                  <td class="text-center">{{ data.employeeNumber }}</td>
                  <td class="text-left uppercase">{{ data.full_name }}</td>
                  <td class="text-left uppercase">{{ data.position }}</td>
                  <td class="text-center">{{ data.hours_worked | number : 3 }}</td>
                  <td class="text-center">{{ data.tardiness | number : 3 }}</td>
                  <td class="uppercase text-center">
                    <span class="label label-success" ng-if="data.approved_by_id != null">APPROVED</span>
                    <span class="label label-warning" ng-if="data.approved_by_id == null">PENDING</span>
                  </td>
                </tr>
                <tr ng-if="data.DailyTimeRecordEmployee == ''">
                  <td colspan="9" class="text-center">No data available...</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="clearfix"></div>
        <hr>
        <div class="col-md-12">
          <div class="pull-right">
            <?php if (hasAccess('daily time record/edit', $currentUser)): ?>
              <a href="#/daily-time-record/edit/{{ data.DailyTimeRecord.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
            <?php endif ?>
            <?php if (hasAccess('daily time record/print dtr', $currentUser)): ?>
              <button class="btn btn-info btn-sm btn-min" ng-click="print(data)"><i class="fa fa-print"></i> PRINT </button>
            <?php endif ?>
            <?php if (hasAccess('daily time record/delete', $currentUser)): ?>
              <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data)"><i class="fa fa-trash"></i> DELETE </button>
            <?php endif ?>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif ?>

<div class="modal fade" id="add-record">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title"><i class="fa fa-search"></i> ADD RECORD </h4>
      </div>
      <form id="form">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>DATE<i class="required">*</i></label>
                <input type="text" id="date" class="form-control" ng-model="data.DailyTimeRecordSub.date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>HOURS WORKED <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.DailyTimeRecordSub.hours_worked" data-validation-engine="validate[required]">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="btn-group btn-group-sm pull-right btn-min">
            <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL </button>
            <button type="button" class="btn btn-primary btn-sm btn-min" id="saveRecord" ng-click="saveRecord(data.DailyTimeRecordSub)"> SAVE</button>
          </div>
        </div>
      </form>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->

<style type="text/css">
  th {
    white-space: nowrap;
  }

  td {
    white-space: nowrap;
  }
</style>
<style>
  .table-wrapper {
    width: 100%;
    height: 500px;
    overflow-y: auto;
  }

  .popover.clockpicker-popover {
    z-index: 1151 !important;
  }

  .modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
  }
  .bg-holiday {
    background-color: #FFB8B8 !important;
    color: #000 !important;
  }
  .bg-holiday td {
    background-color: #FFB8B8 !important;
    color: #000 !important;
  }
  .bg-leave-approved {
    background-color: yellow !important;
  }
  .bg-leave-approved td {
    background-color: yellow !important;
    color: #000 !important;
  }
  .bg-suspension {
    background-color: orange !important;
  }
  .bg-suspension td {
    background-color: orange !important;
    color: #000 !important;
  }
  .bg-travel-approved {
    background-color: lightgreen !important;
  }
  /* Ensure approved travel styling only applies to the employee DTR modal rows */
  #view-dtr-modal .bg-travel-approved,
  #view-dtr-modal .bg-travel-approved td {
    background-color: lightgreen !important;
  }
</style>

<?php echo $this->element('modals/employee/add-paycash-adv-modal') ?>
<?php echo $this->element('modals/employee/vale-payment-modal') ?>
<?php echo $this->element('modals/employee/meal-payment-modal') ?>
<?php echo $this->element('modals/employee/store-payment-modal') ?>
<?php echo $this->element('modals/employee/loan-payment-modal') ?>
<?php echo $this->element('modals/employee/sss-payment-modal') ?>
<?php echo $this->element('modals/employee/philhealth-payment-modal') ?>
<?php echo $this->element('modals/employee/tax-payment-modal') ?>
<?php echo $this->element('modals/employee/advances-modal') ?>

<div class="modal fade" id="view-dtr-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" style="width:80%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title"> EMPLOYEE DAILY TIME RECORD </h4>
        <div style="margin:10px">
          <span style="border-radius: 50%; background-color: #FFB8B8; padding: 0px 10px;">&nbsp;</span>&nbsp;<span style="margin-right: 10px;">Holiday</span>
          <span style="border-radius: 50%; background-color: yellow; padding: 0px 10px;">&nbsp;</span>&nbsp;<span style="margin-right: 10px;">Approved Leave</span>
          <span style="border-radius: 50%; background-color: lightgreen; padding: 0px 10px;">&nbsp;</span>&nbsp;<span style="margin-right: 10px;">Approved Travel Order</span>
          <span style="border-radius: 50%; background-color: orange; padding: 0px 10px;">&nbsp;</span>&nbsp;<span>Work Suspension</span>
        </div>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
        <div class="col-md-12" style="width:100%; height:600px; overflow-y:auto; overflow-x:auto;">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="bg-info" colspan="13"> RECORDS</th>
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
                <th class="text-center"> ATTENDANCE </th>
                <th class="text-center"> ABS/UND </th>
                <th class="text-center"> REMARKS </th>
                <th></th>
              </tr>
            </thead>
            <tbody ng-repeat="datax in data.DailyTimeRecordSub track by datax.id">
              <!-- Normal working day (no leave, no holiday, no work suspension) -->
              <tr ng-show="datax.leave_id == null && datax.holiday_id == null && datax.work_suspension_id == null && datax.travel_id == null"
                  ng-class="{'bg-holiday': data.Holidays && (data.Holidays | filter:{date:(datax.date | date:'MM/dd/yyyy')}).length > 0}">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}</td>
                  <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center">{{ datax.punch_short ? datax.punch_short : datax.hours_worked }}</td>
                <td class="text-center">{{ (datax.tardiness_tmp || 0) | number: 3 }}</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <?php if (hasAccess('daily time record/employee record', $currentUser)): ?>
                      <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                    <?php endif ?>
                  </div>
                </td>
              </tr>

              <!-- Normal working day (no leave, no holiday, no work suspension, no travel) -->
                <!-- <tr ng-show="datax.leave_id == null && datax.holiday_id == null && datax.work_suspension_id == null && datax.travel_id == null"
                  ng-class="{'bg-holiday': (datax.holiday_id != null) || (data.Holidays && (data.Holidays | filter:{date:(datax.date | date:'MM/dd/yyyy')}).length > 0)}">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}</td>
                <td class="text-center uppercase">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase">{{ datax.ot_out_tmp }}</td>
                <td class="text-center">{{ datax.hours_worked_tmp }}</td>
                <td class="text-center">{{ (datax.tardiness_tmp || 0) | number: 3 }}</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <?php if (hasAccess('daily time record/employee record', $currentUser)): ?>
                      <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                    <?php endif ?>
                  </div>
                </td>
              </tr>
              <!-- Holiday rows - RED (full row) -->
              <tr ng-show="datax.holiday_id != null" ng-class="{'bg-holiday': datax.holiday_id != null}">
                <td class="w30px text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}<br><b><i>{{ datax.HolidayManagement.name }}</i></b></td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center">{{ datax.hours_worked_tmp }}</td>
                <td class="text-center">{{ (datax.tardiness_tmp || 0) | number: 3 }}</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                  </div>
                </td>
              </tr>


              <!-- Travel row: show travel record only when not holiday/leave/work suspension -->
                <tr ng-show="datax.travel_id != null && datax.holiday_id == null && datax.leave_id == null && datax.work_suspension_id == null"
                    ng-class="{'bg-travel-approved': datax.travel_id != null && datax.holiday_id == null && datax.leave_id == null && datax.work_suspension_id == null}">
                  <td class="w30px">{{ $index + 1 }}</td>
                  <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                  <td class="text-center uppercase">{{ datax.day }}</td>
                  <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center">{{ datax.hours_worked_tmp }}</td>
                <td class="text-center">{{ (datax.tardiness_tmp || 0) | number: 3 }}</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                  </div>
                </td>
              </tr>              <!-- Approved Leave (full day) - YELLOW -->
              <tr ng-show="datax.leave_id != null && datax.half_day == 0 && datax.holiday_id == null && datax.travel_id == null && datax.work_suspension_id == null" ng-class="{'bg-leave-approved': datax.leave_id != null}">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center">{{ datax.hours_worked_tmp }}</td>
                <td class="text-center">{{ (datax.tardiness_tmp || 0) | number: 3 }}</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                  </div>
                </td>
              </tr>

              <!-- Approved Leave (half day - MORNING) - YELLOW for AM cells -->
              <tr ng-show="datax.leave_id != null && datax.half_day == 1 && datax.period == 'MORNING' && datax.holiday_id == null && datax.travel_id == null && datax.work_suspension_id == null"
                  ng-class="{'bg-leave-approved': datax.leave_id != null && datax.half_day == 1 && datax.period == 'MORNING' && datax.holiday_id == null && datax.travel_id == null && datax.work_suspension_id == null}">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}</td>
                <td style="background-color: yellow" class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td style="background-color: yellow" class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center">{{ datax.hours_worked_tmp }}</td>
                <td class="text-center">{{ (datax.tardiness_tmp || 0) | number: 3 }}</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                  </div>
                </td>
              </tr>
              <tr ng-show="datax.leave_id != null && datax.half_day == 1 && datax.period == 'AFTERNOON' && datax.holiday_id == null && datax.travel_id == null && datax.work_suspension_id == null"
                  ng-class="{'bg-leave-approved': datax.leave_id != null && datax.half_day == 1 && datax.period == 'AFTERNOON' && datax.holiday_id == null && datax.travel_id == null && datax.work_suspension_id == null}">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td style="background-color: yellow" class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td style="background-color: yellow" class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center">{{ datax.hours_worked_tmp }}</td>
                <td class="text-center">{{ (datax.tardiness_tmp || 0) | number: 3 }}</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                  </div>
                </td>
              </tr>
              <tr ng-show="datax.work_suspension_id != null && datax.schedule == 'WHOLE DAY' && datax.holiday_id == null && datax.leave_id == null && datax.travel_id == null" ng-class="{'bg-suspension': datax.work_suspension_id != null}">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}<br><b><i>{{ datax.WorkSuspension.name }}</i></b></td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center"></td>
                <td class="text-center">0.000</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                  </div>
                </td>
              </tr>

              <!-- Work Suspension (MORNING only) - ORANGE for AM cells - ALWAYS VISIBLE -->
              <tr ng-show="datax.work_suspension_id != null && datax.schedule == 'MORNING' && datax.holiday_id == null && datax.leave_id == null && datax.travel_id == null"
                  ng-class="{'bg-suspension': datax.work_suspension_id != null && datax.schedule == 'MORNING' && datax.holiday_id == null && datax.leave_id == null && datax.travel_id == null}">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}</td>
                <td style="background-color: orange" class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td style="background-color: orange" class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center"></td>
                <td class="text-center">0.000</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                  </div>
                </td>
              </tr>

              <!-- Work Suspension (AFTERNOON only) - ORANGE for PM cells - ALWAYS VISIBLE -->
              <tr ng-show="datax.work_suspension_id != null && datax.schedule == 'AFTERNOON' && datax.holiday_id == null && datax.leave_id == null && datax.travel_id == null"
                  ng-class="{'bg-suspension': datax.work_suspension_id != null && datax.schedule == 'AFTERNOON' && datax.holiday_id == null && datax.leave_id == null && datax.travel_id == null}">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.am_out_tmp }}</td>
                <td style="background-color: orange" class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_in_tmp }}</td>
                <td style="background-color: orange" class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase" title="{{ datax.remarks }}">{{ datax.ot_out_tmp }}</td>
                <td class="text-center"></td>
                <td class="text-center">0.000</td>
                <td class="text-center" title="{{ datax.remarks }}">{{ datax.remarks }}</td>
                <td class="text-center">
                  <div class="btn-group btn-group-xs">
                    <a href="javascript:void(0)" ng-click="editRecord(datax.id,$index)" class="btn btn-success" title="EDIT"><i class="fa fa-pencil"></i></a>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="employee-dtr-record-edit-single" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" style="width:95%; max-width:1200px;">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase">EDIT EMPLOYEE RECORD</h4>
      </div>
      <div class="modal-body" style="max-height: calc(100vh - 200px); overflow-x: auto;">
        <form id="form">
          <!-- REMARKS SECTION AT TOP -->
          <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-weight: bold; display: block; margin-bottom: 8px;">REMARKS</label>
            <textarea class="form-control" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.remarks" placeholder="Enter remarks..." rows="4" style="resize: vertical;"></textarea>
          </div>

          <!-- TIME DETAILS TABLE -->
          <table class="table table-bordered">
            <thead>
              <tr>
                <th class="text-center" style="width: 100px;"> DATE </th>
                <th class="text-center" style="width: 100px;"> DAY </th>
                <th class="text-center" style="width: 80px;"> TIME IN(AM) </th>
                <th class="text-center" style="width: 80px;"> TIME OUT(AM) </th>
                <th class="text-center" style="width: 80px;"> TIME IN(PM) </th>
                <th class="text-center" style="width: 80px;"> TIME OUT(PM) </th>
                <th class="text-center" style="width: 80px;"> TIME IN(OT) </th>
                <th class="text-center" style="width: 80px;"> TIME OUT(OT) </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center uppercase">{{ dtr.DailyTimeRecordSub.date | date : 'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ dtr.DailyTimeRecordSub.day }}</td>
                <td class="uppercase">
                  <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.am_in_tmp" id="canvass_time">
                </td>
                <td class="uppercase">
                  <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.am_out_tmp" id="canvass_time">
                </td>
                <td class="uppercase">
                  <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.pm_in_tmp" id="canvass_time">
                </td>
                <td class="uppercase">
                  <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.pm_out_tmp" id="canvass_time">
                </td>
                <td class="uppercase">
                  <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.ot_in_tmp" id="canvass_time">
                </td>
                <td class="uppercase">
                  <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.ot_out_tmp" id="canvass_time">
                </td>
              </tr>
            </tbody>
          </table>
        
        </form>
      </div>


      
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="clearAndSave(dtr)"><i class="fa fa-trash"></i> CLEAR</button>
          <button type="button" class="btn btn-primary btn-sm btn-min btnDisable" ng-click="saveSingle(dtr.DailyTimeRecordSub)"><i class="fa fa-check"></i> OK</button>
        </div>
      </div>
    </div>
  </div>
</div>