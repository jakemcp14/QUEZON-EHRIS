<?php if (hasAccess('employee bank accounts/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW BANK INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> EMPLOYEE NUMBER : </th>
            <td class="italic">{{ data.BankAccount.employeeNumber }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="italic">{{ data.BankAccount.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> BANK NAME : </th>
            <td class="italic">{{ data.BankAccount.bank }}</td>
          </tr>
          <tr>
            <th class="text-right"> ACCOUNT NAME : </th>
            <td class="italic">{{ data.BankAccount.account_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> ACCOUNT NUMBER : </th>
            <td class="italic">{{ data.BankAccount.account_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> BRANCH : </th>
            <td class="italic">{{ data.BankAccount.branch }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.BankAccount.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.BankAccount.remarks }}</td>
          </tr>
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
            <tr ng-repeat="image in bankImage">
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="uppercase text-left">
                <a href="{{ image.imageSrc }}">{{ image.name }}</a>
            </tr>
            <tr ng-if = "bankImage == ''">
              <td class="text-center" colspan="2">No data available . . .</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('employee bank accounts/edit', $currentUser)): ?>
            <a href="#/bank-accounts/edit/{{ data.BankAccount.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a> 
          <?php endif ?> 
          <?php if (hasAccess('employee bank accounts/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.BankAccount)"><i class="fa fa-trash"></i> DELETE </button>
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
