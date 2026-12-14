<?php if (hasAccess('property - acceptance and inspection report/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW REQUISITION AND ISSUANCE SLIP</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th style="width: 20%;"> AIR NO : </th>
            <td style="width: 30%;" class="uppercase italic">{{ data.rr_no }}</td>
            <th style="width: 20%;"> LGU : </th>
            <td style="width: 30%;" class="uppercase italic">{{ data.entity_name }}</td>
          </tr>
          <tr>
            <th> FUND : </th>
            <td class="uppercase italic">{{ data.cluster_code}}</td>
            <th> DIVISION : </th>
            <td class="uppercase italic">{{ data.division_code }}</td>
          </tr>
          <tr>
            <th> FFP CODE: </th>
            <td class="uppercase italic">{{ data.ppmp_code }}</td>
            <th> OFFICE : </th>
            <td class="uppercase italic">{{ data.office_name }}</td>
          </tr>
          <tr>
            <th> RIS NO. : </th>
            <td class="uppercase italic">{{ data.mif_no }}</td>
            <th> DATE : </th>
            <td class="uppercase italic">{{ data.date }}</td>
          </tr>
          <tr>
            <th> REQUESTED BY : </th>
            <td class="uppercase italic">{{ data.requested_by }}</td>
            <th> ISSUED BY : </th>
            <td class="uppercase italic">{{ data.issued_by }}</td>
          </tr>
          <tr>
            <th> RECEIVED BY : </th>
            <td class="uppercase italic" colspan="3">{{ data.received_by }}</td>
          </tr>
        </table>
      </div>
    </div>

	    <div class="clearfix"></div><hr>
	    <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th class="w30px text-center" rowspan="2">#</th>
              <th class="text-center" colspan="3">REQUISITION</th>
              <th class="text-center" colspan="3">ISSUE</th>
            </tr>
            <tr class="bg-info">
              <th class="text-center">STOCK NO.</th>
              <th class="text-center">UNIT</th>
              <th class="text-center">DESCRIPTION</th>
              <th class="text-center">QUANTITY</th>
              <th class="text-center">REMARKS</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="pr in data.RequisitionAndIssuanceSlipSub">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="text-center">{{ pr.item_no}}</td>
              <td class="uppercase text-left">{{ pr.um }}</td>
              <td class="uppercase text-left">{{ pr.item_name }} - {{ pr.description }}</td>
              <td class="uppercase text-center">{{ pr.qty }}</td>
              <td class="uppercase text-left">{{ pr.issue_remarks }}</td>
            </tr>
          </tbody>
          <tbody ng-if="data.RequisitionAndIssuanceSlipSub == ''">
            <td colspan="6" class="text-center">No data available</td>
          </tbody>          
        </table>
      </div>
	    <div class="clearfix"></div><hr>

      
      <div class="row">
        <div class="col-md-12">
          <div class="btn-group btn-group-sm pull-right btn-min">
            
            <?php if (hasAccess('property - acceptance and inspection report/approve', $currentUser)): ?>
             <a href="javascript:void(0)" ng-disabled="data.approved_by_id != null" ng-click="approve(data)" class="btn btn-warning btn-min" title="approve"><i class="fa fa-check" ></i> APPROVE</a>
            <?php endif ?>
            
            <?php if (hasAccess('property - acceptance and inspection report/edit', $currentUser)): ?>
             <a href="#/requisition-and-issuance-slip/edit/{{ data.id }}" ng-disabled="data.user1 != null || data.approved_by_id != null" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
            <?php endif ?>

            <?php if (hasAccess('property - acceptance and inspection report/print', $currentUser)): ?>
              <a ng-click="print()" class="btn btn-info btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
            <?php endif ?>

          </div> 
        </div>
      </div>        


      
    </div>
  </div>
</div>
<?php endif ?>

<style>

 #category
 {
  display: block !important;
  height: 0px;
  visibility: hidden;
  border: none;
 }
</style>