<?php if (hasAccess('acceptance and inspection report/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW ACCEPTANCE AND INSPECTION REPORT </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 20%;"> ENTITY NAME : </th>
            <td style="width: 25%;" class="uppercase italic">{{ data.AcceptanceAndInspectionReport.entity_name }}</td>
            
            <th class="text-right" style="width: 18%;"> FUND CLUSTER : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.cluster }}</td> 
          </tr>
          <tr>
            <th class="text-right"> {{ data.AcceptanceAndInspectionReport.type == 'PAR' ? 'PAR NO.' : 'ICS NO.' }} : </th>
            <td class="uppercase italic" colspan="3">{{ data.AcceptanceAndInspectionReport.request_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> SUPPLIER NAME : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.supplier_name }}</td>
            <th class="text-right"> AIR NO : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.air_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> PO NO : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.po_no }}</td> 
            <th class="text-right"> PO DATE : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.po_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REQUISITIONING OFFICE/DEPARTMENT : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.division_name }} / {{ data.AcceptanceAndInspectionReport.section_name }}</td>
            <th class="text-right"> SALES INVOICE NO : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.si_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED: </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.date }}</td>
            <th class="text-right"> INVOICE DATE : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.si_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE INSPECTED : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.date_inspected }}</td>
            <th class="text-right"> DATE RECEIVED : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.date_receive }}</td>
          </tr>
          <tr>
            <th class="text-right"> ACCEPTANCE  : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.accepted }}</td>
            <th class="text-right"> INSPECTED/VERIFIED  : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.verified }}</td>
          </tr>
          <tr>
            <th class="text-right"> PROPERTY CUSTODIAN  : </th>
            <td class="uppercase italic">{{ data.AcceptanceAndInspectionReport.prop_custodian }}</td>
            <th class="text-right"> NAME INSPECTION COMMITTEE  : </th>
            <td class="uppercase italic" colspan="3">{{ data.AcceptanceAndInspectionReport.inspect_comm }}</td>
          </tr>
          <tr ng-show = "data.AcceptanceAndInspectionReport.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic" colspan="3">{{ data.AcceptanceAndInspectionReport.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.AcceptanceAndInspectionReport.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic" colspan="3">{{ data.AcceptanceAndInspectionReport.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.AcceptanceAndInspectionReport.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic" colspan="3">{{ data.AcceptanceAndInspectionReport.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.AcceptanceAndInspectionReport.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic" colspan="3">{{ data.AcceptanceAndInspectionReport.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.AcceptanceAndInspectionReport.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic" colspan="3">{{ data.AcceptanceAndInspectionReport.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.AcceptanceAndInspectionReport.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic" colspan="3">{{ data.AcceptanceAndInspectionReport.cancelled_reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic" colspan="3">
              <span ng-if="data.AcceptanceAndInspectionReport.approve == 4"> CONFIRMED </span>
              <span ng-if="data.AcceptanceAndInspectionReport.approve == 3"> CANCELLED </span>
              <span ng-if="data.AcceptanceAndInspectionReport.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.AcceptanceAndInspectionReport.approve == 1"> APPROVED </span>
              <span ng-if="data.AcceptanceAndInspectionReport.approve == 0"> PENDING </span>
            </td>
          </tr>
        </table>
        <div class="clearfix"></div><hr> 
        <div class="col-md-12">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th class="bg-info" colspan="7"> ITEMS </th>
              </tr>
              <tr>
                <th class="w30px">#</th>
                <th class="text-center" style="width: 180px"> STOCK/ PROPERTY NO. </th>
                <th class="text-center"> DESCRIPTION </th>
                <th class="text-center"> UNIT </th>
                <th class="text-center"> QTY </th>
                <th class="text-center"> UNIT VALUE </th>
                <th class="text-center" style="width: 200px"> DATE PURCHASED </th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="sub in data.AcceptanceAndInspectionReportSub">
                <td class="w30px">{{ $index + 1 }}</td>
                <td class="text-center uppercase">{{ sub.stock_no }}</td>
                <td class="text-left uppercase">{{ sub.item_name }} - {{ sub.description }}</td>
                <td class="text-center uppercase">{{ sub.um }}</td>
                <td class="text-center">{{ sub.qty }}</td>
                <td class="text-right">{{ sub.item_price | number : 2 }}</td>
                <td class="text-center">{{ sub.date_aquired }}</td>
              </tr>
              <tr ng-if="data.AcceptanceAndInspectionReportSub == ''">
                <td colspan="8" class="text-center">No data available...</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('acceptance and inspection report/approve', $currentUser)): ?>
                <a href="javascript:void(0)" ng-click="approve(data.AcceptanceAndInspectionReport)" ng-disabled="data.AcceptanceAndInspectionReport.approve == 1 || data.AcceptanceAndInspectionReport.approve == 4 || data.AcceptanceAndInspectionReport.approve == 3" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
              <?php endif ?>
              <?php if (hasAccess('acceptance and inspection report/confirm', $currentUser)): ?>
                <a href="javascript:void(0)" ng-click="confirm(data.AcceptanceAndInspectionReport)" ng-disabled="data.AcceptanceAndInspectionReport.approve != 1" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> CONFIRM </a>
              <?php endif ?>
              <?php if (hasAccess('acceptance and inspection report/disapprove', $currentUser)): ?>
                <a href="javascript:void(0)" ng-click="disapprove(data.AcceptanceAndInspectionReport)" ng-disabled="data.AcceptanceAndInspectionReport.approve == 2 || data.AcceptanceAndInspectionReport.approve == 4 || data.AcceptanceAndInspectionReport.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
              <?php endif ?>
              <?php if (hasAccess('acceptance and inspection report/edit', $currentUser)): ?>
                <a href="#/acceptance-and-inspection-report/edit/{{ data.AcceptanceAndInspectionReport.id }}" ng-disabled="data.AcceptanceAndInspectionReport.approve == 4 || data.AcceptanceAndInspectionReport.approve == 3" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
              <?php endif ?>
              <?php if (hasAccess('acceptance and inspection report/print air', $currentUser)): ?>
                <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.AcceptanceAndInspectionReport.id )"><i class="fa fa-print"></i> PRINT</button>
              <?php endif ?>
              <?php if (hasAccess('acceptance and inspection report/cancel', $currentUser)): ?>
                <a href="javascript:void(0)" ng-click="cancel(data.AcceptanceAndInspectionReport)" ng-disabled = "data.AcceptanceAndInspectionReport.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
              <?php endif ?>
            </div> 
          </div>
        </div>
    </div>
  </div>
</div>
<?php endif ?>
