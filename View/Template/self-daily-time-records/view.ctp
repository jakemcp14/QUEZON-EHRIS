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

      <div class="clearfix"></div><hr>
      <!--DTR-->
      <div class="12">
        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
          <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
            <thead>
              <tr class="bg-info">
                <th class="text-center" style="width: 30px"> # </th>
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
              <tr ng-repeat="data in data.DailyTimeRecordEmployee">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">
                  <a class="btn btn-primary btn-xs no-border-radius" ng-click="print_per_dtr(data)"><i class="fa fa-print"></i></a>
                </td>
                <td class="text-center"><i><a href="javascript:void(0)" ng-click="viewDetails(data)">VIEW DETAILS</a></i></td>
                <td class="text-center">{{ data.employeeNumber }}</td>
                <td class="text-left uppercase">{{ data.full_name }}</td>
                <td class="text-left uppercase">{{ data.position }}</td>
                <td class="text-center">{{ data.hours_worked | number : 3 }}</td>
                <td class="text-center">{{ data.tardiness | number : 3 }}</td>
                <td class="uppercase text-center">
                  <span class="label label-success"  ng-if="data.approved_by_id != null">APPROVED</span>
                  <span class="label label-warning"  ng-if="data.approved_by_id == null">PENDING</span>
                </td>
              </tr>
              <tr ng-if="data.DailyTimeRecordEmployee == ''">
                <td colspan="9" class="text-center">No data available...</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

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
                <input type="number" class="form-control"  ng-model="data.DailyTimeRecordSub.hours_worked" data-validation-engine="validate[required]">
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
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }

  .popover.clockpicker-popover{
    z-index:1151 !important;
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
    color: #000 !important;
  }
  .bg-leave-approved td {
    background-color: yellow !important;
    color: #000 !important;
  }
  .bg-suspension {
    background-color: orange !important;
    color: #000 !important;
  }
  .bg-suspension td {
    background-color: orange !important;
    color: #000 !important;
  }
  .bg-travel-approved {
    background-color: lightgreen !important;
    color: #000 !important;
  }
  .bg-travel-approved td {
    background-color: lightgreen !important;
    color: #000 !important;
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
  <div class="modal-dialog" style="width:80%;">>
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
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="bg-info" colspan="11"> RECORDS</th>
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
                <th class="text-center"> HOURS WORKED </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="datax in data.DailyTimeRecordSub"
                ng-class="{
                  'bg-holiday': (datax.holiday_id != null) || (data.Holidays && (data.Holidays | filter:{date:(datax.date | date:'MM/dd/yyyy')}).length > 0),
                  'bg-travel-approved': datax.travel_id != null && (datax.travel_approval_status == null || datax.travel_approval_status == 1),
                  'bg-leave-approved': datax.leave_id != null,
                  'bg-suspension': datax.work_suspension_id != null
                }">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center">{{ datax.date | date:'MMM dd, yyyy' }}</td>
                <td class="text-center uppercase">{{ datax.day }}</td>
                <td class="text-center uppercase">{{ datax.am_in_tmp }}</td>
                <td class="text-center uppercase">{{ datax.am_out_tmp }}</td>
                <td class="text-center uppercase">{{ datax.pm_in_tmp }}</td>
                <td class="text-center uppercase">{{ datax.pm_out_tmp }}</td>
                <td class="text-center uppercase">{{ datax.ot_in_tmp }}</td>
                <td class="text-center uppercase">{{ datax.ot_out_tmp }}</td>
                <td class="text-center">{{ datax.hours_worked }}</td>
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
<div class="modal fade" id="employee-dtr-record-edit-single" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase">EDIT EMPLOYEE RECORD</h4>
      </div>
        <div class="modal-body">
          <form id="form">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th class="text-center"> DATE </th>
                  <th class="text-center"> DAY </th>
                  <th class="text-center"> TIME IN(AM) </th>
                  <th class="text-center"> TIME OUT(AM) </th>
                  <th class="text-center"> TIME IN(PM) </th>
                  <th class="text-center"> TIME OUT(PM) </th>
                  <th class="text-center"> TIME IN(OT) </th>
                  <th class="text-center"> TIME OUT(OT) </th>
                  <th class="text-center"> HOURS </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center uppercase">{{ dtr.DailyTimeRecordSub.date | date : 'MMM dd, yyyy' }}</td>
                  <td class="text-center uppercase">{{ dtr.DailyTimeRecordSub.day }}</td>
                  <td class="uppercase">
                    <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.am_in" id="canvass_time">
                  </td>
                  <td class="uppercase">
                    <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.am_out" id="canvass_time">
                  </td>
                  <td class="uppercase">
                    <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.pm_in" id="canvass_time">
                  </td>
                  <td class="uppercase">
                    <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.pm_out" id="canvass_time">
                  </td>
                  <td class="uppercase">
                    <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.ot_in" id="canvass_time">
                  </td>
                  <td class="uppercase">
                    <input type="text" class="form-control clockpicker" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.ot_out" id="canvass_time">
                  </td>
                  <td class="uppercase">
                    <input type="text" class="form-control" autocomplete="off" ng-model="dtr.DailyTimeRecordSub.hours_worked">
                  </td>
                </tr>
              </tbody>
            </table>
          </form>
        </div>
          <div class="modal-footer">
            <div class="btn-group btn-group-sm pull-right btn-min">
              <button type="button" class="btn btn-primary btn-sm btn-min btnDisable" ng-click="saveSingle(dtr.DailyTimeRecordSub)"><i class="fa fa-check"></i> OK</button>
            </div>
          </div>
      </div>
    </div>
</div>