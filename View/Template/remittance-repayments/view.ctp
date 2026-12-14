<?php if (hasAccess('remittance repayment/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
       
        <div class="col-md-12">
          <table class="table vcenter">
            <tr>
              <th style="width: 15%" class="text-right"> REFERENCE NUMBER : </th>
              <td class="uppercase italic" style="width: 25%">{{ data.RemittanceRepayment.ref_no }}</td>
              <th style="width: 15%" class="text-right"> EMPLOYEE NUMBER : </th>
              <td class="uppercase italic" style="width: 45%">{{ data.RemittanceRepayment.employee_number }}</td>
            </tr>
            <tr>
              <th class="text-right"> EMPLOYEE NAME : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.employee_name }}</td>
              <th class="text-right"> GSIS
               : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.sss }}</td>
            </tr>  
            <tr>
              <th class="text-right"> PHILHEALTH : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.philhealth }}</td>
              <th class="text-right"> PAG-IBIG : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.pag_ibig }}</td>
            </tr> 
            <tr>
              <th class="text-right"> TIN : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.tin }}</td>
              <th class="text-right"> EMPLOYEE DEFERRAL AMT. : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.deferral_amount }}</td>
            </tr>  
            <tr>
              <th class="text-right"> ROTH ELECTIVE DEFERRAL AMOUNT : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.elective_deferral_amount }}</td>
              <th class="text-right"> EMPLOYER MATCH AMOUNT : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.match_amount }}</td>
            </tr>  
            <tr>
              <th class="text-right"> DATE : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.date }}</td>
              <th class="text-right"> REMARKS : </th>
              <td class="uppercase italic">{{ data.RemittanceRepayment.remarks }}</td>
            </tr>  
          </table> 
        </div>
        

      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">

          <?php if (hasAccess('remittance repayment/edit', $currentUser)): ?>
          <a href="#/remittance-repayments/edit/{{ data.RemittanceRepayment.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?>
          <?php if (hasAccess('remittance repayment/delete', $currentUser)): ?>  
          <button class="btn btn-danger btn-min" ng-click="remove(data.RemittanceRepayment)"><i class="fa fa-trash"></i> DELETE</button>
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
