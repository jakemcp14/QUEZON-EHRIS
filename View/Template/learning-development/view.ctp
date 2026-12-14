<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW</div>
  <div class="panel-body">
    <div class="row">
            <div class="col-md-12">
              <table class="table vcenter">
                <tr>
                  <th style="width: 15%" class="text-right"> REFERENCE : </th>
                  <td class="uppercase italic" style="width: 25%">{{ data.LearningDevelopment.reference }}</td>
                  <th style="width: 15%" class="text-right"> EMPLOYEE NAME : </th>
                  <td class="uppercase italic" style="width: 45%">{{ data.LearningDevelopment.employee_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> TRAINING PROVIDERS: </th>
                  <td class="uppercase italic">{{ data.LearningDevelopment.training_providers }}</td>
                  <th class="text-right"> RESOURCE PERSONS: </th>
                  <td class="uppercase italic">{{ data.LearningDevelopment.resource_person }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> TRAINING FACILITIES # : </th>
                  <td class="uppercase italic">{{ data.LearningDevelopment.training_facility }}</td>
                  <th class="text-right"> TRAINING TITLES: </th>
                  <td class="uppercase italic">{{ data.LearningDevelopment.training_title }}</td>
                </tr>   
              </table>
            </div> 
      <div class="clearfix"></div>
      <hr>
    </div>

    <div class="row">
      <div class="col-md-12">
              <table class="table table-bordered center">
                <thead class="bg-primary">
                  <th class="" style="width: 3%;">#</th>
                  <th class="" style="width: 62%;">SEMINAR/TRAINING </th>
                  <th style="width: 10%;">DATE</th>
                  <th class="" style="width: 20%;">STATUS </th>
                  <th class="" style="width: 5%;"></th>
                </thead>
                <tbody>
                  <tr ng-repeat="datas in data.LearningSeminar">
                    <td class="w10px">{{ $index + 1 }}</td>
                    <td class="w150px uppercase text-left">{{ datas.seminar }}</td>
                    <td class="w10px uppercase text-center">{{ datas.date }}</td>
                    <td class="w50px uppercase text-left">{{ datas.status }}</td>
                  </tr>
                  <tr ng-if="data.LearningSeminar == '' || data.LearningSeminar == null">
                    <td colspan="5" class="text-center">No data available.</td>
                  </tr>
                </tbody>
              </table>
        <div class="btn-group btn-group-sm pull-right btn-min">
          <a href="#/learning-development/edit/{{ data.LearningDevelopment.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-min" ng-click="remove(data.LearningDevelopment)"><i class="fa fa-trash"></i> DELETE</button>
        </div> 
      </div>
    </div>
  </div>
</div>


<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
