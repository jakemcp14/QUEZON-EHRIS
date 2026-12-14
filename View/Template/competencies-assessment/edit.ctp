<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW COMPETENCY ASSESSMENT  </div>
  <div class="panel-body">
    <div class="col-md-12">        
      <form id="form">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                  <td class="text-left uppercase">{{ data.CompetenciesAssessment.emp_num }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> EMPLOYEE NAME </th>
                  <td class="text-left uppercase">{{ data.CompetenciesAssessment.employee_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> POSITION </th>
                  <td class="text-left uppercase">{{ data.CompetenciesAssessment.position_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> OFFICE </th>
                  <td class="text-left uppercase">{{ data.CompetenciesAssessment.office_name }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTROL NO. <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.CompetenciesAssessment.control_no" data-validation-engine="validate[required]" disabled="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.CompetenciesAssessment.date"  data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="info">
                  <th class="text-center">DETAILS</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-left">A - I demonstrate the sample behavior consistently.</td>
                </tr>
                <tr>
                  <td class="text-left">B - I demonstrate the sample behavior but not consistently.</td>
                </tr>
                <tr>
                  <td class="text-left">C1 - I am not demonstrating the sample behavior. I need assistance to demonstrate it consistently.</td>
                </tr>
                <tr>
                  <td class="text-left">C2 - I am not demonstrating the sample behavior. I need the opportunity to demonstrate it.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class="text-center"></th>
                  <th class="text-center" style="width: 200px"> ASSESSMENT </th>
                </tr>
              </thead>
              <tbody ng-repeat="datas in data.CompetenciesAssessmentSub">
                <tr>
                  <th class="text-left" colspan="2"> {{ datas.competency }} </th>
                </tr>
                <tr ng-repeat="sub in datas.CompetenciesAssessmentAnswer">
                  <td class="text-left">{{ sub.description }}</td>
                  <td class="text-center uppercase">
                    <select class="form-control" ng-model="sub.assessment" ng-change="getAssessment(sub,datas.id)">
                      <!-- <option value=""></option> -->
                      <option value="A">A</option>
                      <option value="B">B</option>
                      <option value="C1">C1</option>
                      <option value="C2">C2</option>
                    </select>
                  </td>
                </tr>
                <tr ng-if="data.CompetenciesAssessmentSub == ''">
                  <td class="text-center" colspan="10">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          
        </div>  
      </form>
    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
      </div>
    </div>
  </div>
</div>
<style type="text/css">
  .clockpicker-popover {
    z-index: 999999;
  }
</style>
