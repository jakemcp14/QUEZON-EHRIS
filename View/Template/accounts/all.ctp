<div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> ACCOUNT CODE MANAGEMENT</div>
    <div class="panel-body">
     

      <div class="col-md-6">
        <a class="btn btn-primary btn-sm btn-min" href="#/accounts/add"><i class="fa fa-plus"></i> NEW ACCOUNT</a>
      </div>

       <div class="col-md-4 col-md-offset-2">
        <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="search(searchTxt)">
        <sup style="font-size:10px;color:gray">Press enter to search</sup>
      </div>

    <div class="clearfix"></div>
    <hr>
    <div class="col-md-12">



        <table class="table table-bordered table-striped table-hover center">
          <thead>
            <tr>
              <th style="width:100px">CODE</th>
              <th class="uppercase" style="width:300px">NATURE OF COLLECTION</th>
              <th class="uppercase" style="width:150px">AMOUNT</th>
              <th class="uppercase" style="width:50px"></th>
            </tr>
          </thead>   
          
          <tbody> 
            <tr ng-repeat="data in data.Account">
              <td>{{ data.code }}</td>
              <td class="text-left uppercase">&emsp;{{ data.name }}</td> 
              <td class="text-right uppercase">&emsp;{{ data.amount | number:2}}</td> 
              <th class="w30px">
                <a href="#/accounts/edit/{{ data.id }}" class="btn btn-xs btn-primary" title="EDIT"><i class="fa fa-pencil"></i></a>
                <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></a>
              </th>     
            </tr>
            <tr ng-if="data.Assets == ''"><td colspan="3">No data available.</td></tr>
          </tbody>
        </table>
      </div>


</div>
