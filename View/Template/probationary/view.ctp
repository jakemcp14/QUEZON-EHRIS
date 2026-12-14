<?php if (hasAccess('probationary/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PROBATIONARY </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th style="width: 15%" class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic" style="width: 25%">{{ data.Probationary.employee_name }}</td>
            <th style="width: 15%" class="text-right"> ITEM NUMBER : </th>
            <td class="uppercase italic">{{ data.Probationary.item_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION NAME : </th>
            <td class="uppercase italic">{{ data.Probationary.position_name }}</td>
            <th class="text-right"> OFFICE : </th>
            <td class="uppercase italic">{{ data.Probationary.office_name }}</td>
          </tr>  
          <tr>
            <th class="text-right"> JOB GRADE : </th>
            <td class="uppercase italic">{{ data.Probationary.salary_grade }}</td>
            <th class="text-right"> STEP : </th>
            <td class="uppercase italic">{{ data.Probationary.step }}</td>
          </tr>  
          <tr>
            <th class="text-right"> ANNUAL SALARY (AUTHORIZED) : </th>
            <td class="uppercase italic">{{ data.Probationary.authorized | number : 2 }}</td>
            <th class="text-right"> ANNUAL SALARY (ACTUAL) : </th>
            <td class="uppercase italic">{{ data.Probationary.actual | number : 2 }}</td>
          </tr>  
          <tr>
            <th class="text-right"> CODE : </th>
            <td class="uppercase italic">{{ data.Probationary.code }}</td>
            <th class="text-right"> TYPE : </th>
            <td class="uppercase italic">{{ data.Probationary.type }}</td>
          </tr>  
          <tr>
            <th class="text-right"> LEVEL : </th>
            <td class="uppercase italic">{{ data.Probationary.level }}</td>
            <th class="text-right"> ATTRIBUTION : </th>
            <td class="uppercase italic">{{ data.Probationary.attribution }}</td>
          </tr>  
          <tr>
            <th class="text-right"> DATE OF LAST PROMOTION : </th>
            <td class="uppercase italic">{{ data.Probationary.date_promotion }}</td>
            <th class="text-right"> DATE OF ORIGINAL APPOINTMENT : </th>
            <td class="uppercase italic">{{ data.Probationary.date_appointment }}</td>
          </tr> 
          <tr>
            <th class="text-right"> ELIGIBILITY : </th>
            <td class="uppercase italic" colspan="3">{{ data.Probationary.eligibility }}</td>
          </tr> 
        </table> 
        <div class="clearfix"></div><hr>
        <div class="col-md-12" style="width:100%; overflow-y:auto;">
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
              <tr ng-repeat="image in probationaryImage">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="uppercase text-left">
                  <a href="{{ image.imageSrc }}">{{ image.name }}</a>
              </tr>
              <tr ng-if = "probationaryImage == '' || probationaryImage == null">
                <td class="text-center" colspan="2">No data available . . .</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>

      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('probationary/edit', $currentUser)): ?>
            <a href="#/probationary/edit/{{ data.Probationary.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?>  

          <?php if (hasAccess('probationary/print appointment', $currentUser)): ?>
            <button class="btn btn-info btn-sm btn-min" ng-click="print(data)"><i class="fa fa-print"></i> PRINT </button>
          <?php endif ?> 

          <?php if (hasAccess('probationary/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.Probationary)"><i class="fa fa-trash"></i> DELETE</button>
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
