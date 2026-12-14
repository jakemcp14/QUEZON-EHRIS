<?php if (hasAccess('human resource - payroll requests/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW GENERATION OF PAYROLL </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <div class="col-md-12">
          <table class="table table-striped">
            <tr>
              <th class="text-right" style="width: 20%"> CODE : </th>
              <td class="uppercase italic">{{ data.OrPosting.code }}</td>
            </tr>
            <tr>
              <th class="text-right"> PAYROLL GENERATION CODE : </th>
              <td class="uppercase italic">{{ data.OrPosting.pay_gen_code }}</td>
            </tr>
            <tr>
              <th class="text-right"> PAYROLL CODE : </th>
              <td class="uppercase italic">{{ data.OrPosting.payroll_code }}</td>
            </tr>
            <tr>
              <th class="text-right"> OR NUMBER : </th>
              <td class="uppercase italic">{{ data.OrPosting.or_number }}</td>
            </tr>
            <tr>
              <th class="text-right"> OR DATE : </th>
              <td class="uppercase italic">{{ data.OrPosting.or_date }}</td>
            </tr>
            <tr>              
              <th class="text-right"> TRANSACTION DATE : </th>
              <td class="uppercase italic">{{ data.OrPosting.date }}</td>
            </tr>  
            <tr>           
              <th class="text-right"> REMARKS : </th>
              <td class="uppercase italic">{{ data.OrPosting.remarks }}</td>
            </tr>                          
          </table>
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover center vcenter">
              <thead>
                <tr class="bg-info">
                  <th colspan="2" class="text-center">PAYROLL FOR POSTING</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-right" style="width: 20%"> PAYROLL CODE </th>
                  <td class="text-left">{{ data.OrPosting.payroll_code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PAYROLL DATE </th>
                  <td class="text-left">{{ data.OrPosting.payroll_date }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PAYROLL PERIOD </th>
                  <td class="text-left">{{ data.OrPosting.payroll_period }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PAYROLL AMOUNT </th>
                  <td class="text-left">{{ data.OrPosting.payroll_amount | number : 2 }}</td>
                </tr>
                <tr>
                  <th class="text-right"> NO. OF EMPLOYEES </th>
                  <td class="text-left">{{ data.OrPosting.payroll_employees }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PAYROLL TYPE </th>
                  <td class="text-left">{{ data.OrPosting.payroll_type }}</td>
                </tr>
              </tbody>          
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="clearfix"></div><hr>
    <div class="col-md-12">
      <div class="pull-right btn btn-group btn-xs"> 
        <?php if (hasAccess('human resource - payroll requests/edit', $currentUser)): ?>
          <a href="#/or-posting/edit/{{ data.OrPosting.id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
        <?php  endif ?>
        <?php if (hasAccess('human resource - payroll requests/delete', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="remove(data.OrPosting)" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-trash"></i> DELETE </a>
        <?php  endif ?>
      </div>
    </div>
  </div>
</div>
<?php  endif ?>