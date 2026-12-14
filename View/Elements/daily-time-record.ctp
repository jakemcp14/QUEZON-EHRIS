<style type="text/css">
	.datetime{
	  color: #fff;
	  font-family: "Segoe UI", sans-serif;
	  color: black;
	  width: 100%;
	  padding: 15px 10px;
	  border: 3px solid #2E94E3;
	  border-radius: 5px;
	  /*-webkit-box-reflect: below 1px linear-gradient(transparent, rgba(255, 255, 255, 0.1));*/
	  transition: 0.5s;
	  transition-property: background, box-shadow;
	}

	.datetime:hover{
	  background: #2E94E3;
	  box-shadow: 0 0 30px #2E94E3;
	}

	.date{
	  font-size: 20px;
	  font-weight: 600;
	  text-align: center;
	  letter-spacing: 3px;
	}

	.time{
	  font-size: 60px;
	  display: flex;
	  justify-content: center;
	  align-items: center;
	}

	.time span:not(:last-child){
	  position: relative;
	  margin: 0 6px;
	  font-weight: 600;
	  text-align: center;
	  letter-spacing: 3px;
	}

	.time span:last-child{
	  font-size: 30px;
	  font-weight: 600;
	  text-transform: uppercase;
	  margin-top: 10px;
	  padding: 0 5px;
	  border-radius: 3px;
	}
</style>

<div class="panel panel-primary" onload="initClock()">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DAILY TIME RECORD </div>
  <div class="panel-body">
    <div class="row">
    	<div class="col-md-12">
     
    		<div class="col-md-9">
    			<!--digital clock start-->
			    <div class="datetime">
			      <div class="date">
			        <span id="dayname">Day</span>,
			        <span id="month">Month</span>
			        <span id="daynum">00</span>,
			        <span id="year">Year</span>
			      </div>
			      <div class="time">
			        <span id="hour">00</span>:
			        <span id="minutes">00</span>:
			        <span id="seconds">00</span>
			        <span id="period">AM</span>
			      </div>
			    </div>
			    <!--digital clock end-->
    			<script type="text/javascript">
				    function updateClock(){
				      var now = new Date();
				      var dname = now.getDay(),
		          mo = now.getMonth(),
		          dnum = now.getDate(),
		          yr = now.getFullYear(),
		          hou = now.getHours(),
		          min = now.getMinutes(),
		          sec = now.getSeconds(),
		          pe = "AM";

		          if(hou >= 12){
		            pe = "PM";
		          }
		          if(hou == 0){
		            hou = 12;
		          }
		          if(hou > 12){
		            hou = hou - 12;
		          }

		          Number.prototype.pad = function(digits){
		            for(var n = this.toString(); n.length < digits; n = 0 + n);
		            return n;
		          }

		          var months = ["January", "February", "March", "April", "May", "June", "July", "Augest", "September", "October", "November", "December"];
		          var week = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
		          var ids = ["dayname", "month", "daynum", "year", "hour", "minutes", "seconds", "period"];
		          var values = [week[dname], months[mo], dnum.pad(2), yr, hou.pad(2), min.pad(2), sec.pad(2), pe];
		          for(var i = 0; i < ids.length; i++)
		          document.getElementById(ids[i]).firstChild.nodeValue = values[i];
				    }

			      updateClock();
			      window.setInterval("updateClock()", 1);
				    
			    </script>

    		</div>
    		<div 	class="col-md-3 center">
          <table class="table table-bordered center">
          	<tr>
          		<td>
          			<button ng-click="changeType()" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> CHANGE </button>
          		</td>
          	</tr>
          	<tr>
          		<th class="text-center" style="font-size: 50px">{{ dtr_type }}</th>
          	</tr>
          </table>
    		</div>
    		<div class="clearfix"></div><hr>
    		<div class="col-md-6">
          <div style="width: 100%" id="reader"></div>
    		</div>
    		<div class="col-md-6">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
                <td class="text-left uppercase">{{ data.Employee.employeeNumber }}</td>   
              </tr>
              <tr>
                <th class="text-left"> EMPLOYEE NAME </th>
                <td class="text-left uppercase">{{ data.Employee.proper_name }}</td>   
              </tr>
              <tr>
                <th class="text-left"> POSITION </th>
                <td class="text-left uppercase">{{ data.PlantillaPosition.name }}</td>   
              </tr>
              <tr ng-show="data.Employee.imageSrc != null">
                <td class="text-center" colspan="2">
                  <div>
                    <img height="200" width="200" src="{{ data.Employee.imageSrc }}" ng-src="{{ data.Employee.imageSrc }}" class="img-responsive employeeImage img-thumbnail">
                  </div>
                </td>
              </tr>
              <tr ng-show="data.Employee.imageSrc == null">
                <td class="text-center" colspan="2">
                  <div>
                    <img height="200" width="200" src="<?php echo $this->base ?>/assets/img/user.jpg" class="img-responsive employeeImage img-thumbnail">
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
    		</div>
    		<div class="clearfix"></div><hr>
        <div class="col-md-12">
          <ul class="nav nav-tabs" role="tablist">
            <li class="active"><a data-target="#in_out" role="tab" data-toggle="tab"> IN/OUT </a></li>
            <li><a data-target ="#master_list" role="tab" data-toggle="tab"> MASTER LIST </a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane active" id="in_out">
              <div class="clearfix"></div><hr>
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                      <th class="text-center"> EMPLOYEE NAME </th>
                      <th class="text-center"> OFFICE </th>
                      <th class="text-center"> POSITION </th>
                      <th class="text-center"> DATE </th>
                      <th class="text-center" style="width: 200px"> TIME </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.DailyTimeRecordRealTime">
                      <td style="width: 15px;"> {{ $index + 1 }} </td>
                      <td class="text-center uppercase">{{ sub.employeeNumber }}</td>
                      <td class="text-left uppercase">{{ sub.employee_name }}</td>
                      <td class="text-left">{{ sub.office }}</td>
                      <td class="text-left">{{ sub.position }}</td>
                      <td class="text-center">{{ sub.date | date : 'MM/dd/yyyy' }}</td>
                      <td class="text-center">{{ sub.time }}</td>
                    </tr>
                    <tr ng-if="data.DailyTimeRecordRealTime == ''">
                      <td class="text-center" colspan="7">No data available.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="tab-pane" id="master_list">
              <div class="clearfix"></div><hr>
           
              <div class="col-md-9 col-sm-12 col-xs-12" style="margin-bottom: 2px;">
                <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
              <div class="col-md-3 col-sm-12 col-xs-12 pull-right">
                <input type="text" class="form-control input-sm datepicker" ng-model="searchDate" ng-keyup="getData(searchDate)" ng-change="getData(searchDate)">
                <sup style="font-size:10px;color:gray">Select date to filter</sup>
              </div>  
                
             
              <div class="col-md-12" style="width:100%; overflow-y:auto;">
                <table class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center" style="width: 200px"> EMPLOYEE NUMBER </th>
                      <th class="text-center"> EMPLOYEE NAME </th>
                      <th class="text-center"> OFFICE </th>
                      <th class="text-center" style="width: 100px"> AM&nbsp;IN </th>
                      <th class="text-center" style="width: 100px"> AM&nbsp;OUT </th>
                      <th class="text-center" style="width: 100px"> PM&nbsp;IN </th>
                      <th class="text-center" style="width: 100px"> PM&nbsp;OUT </th>
                      <th class="text-center" style="width: 100px"> OT&nbsp;IN </th>
                      <th class="text-center" style="width: 100px"> OT&nbsp;OUT </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.DailyTimeRecordRealTimeList">
                      <td style="width: 15px;"> {{ $index + 1 }} </td>
                      <td class="text-center uppercase">{{ sub.employeeNumber }}</td>
                      <td class="text-left">{{ sub.employee_name }}</td>
                      <td class="text-left">{{ sub.designation }}</td>
                      <td class="text-center">{{ sub.am_in }}</td>
                      <td class="text-center">{{ sub.am_out }}</td>
                      <td class="text-center">{{ sub.pm_in }}</td>
                      <td class="text-center">{{ sub.pm_out }}</td>
                      <td class="text-center">{{ sub.ot_in }}</td>
                      <td class="text-center">{{ sub.ot_out }}</td>
                    </tr>
                    <tr ng-if="data.DailyTimeRecordRealTimeList == ''">
                      <td class="text-center" colspan="10">No data available.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
	    </div>
	  </div>
	</div>
</div>
<div class="modal fade" id="type-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> SET TYPE </h4>
      </div>
      <div class="modal-body">
        <form id = "type">
          <div class="col-md-12">
            <div class="form-group">
              <label> TYPE <i class="required">*</i></label>
              <select class="form-control" ng-model="record.type" data-validation-engine="validate[required]">
              	<option value=""></option>
                <option value="AM IN">AM IN</option>
                <option value="AM OUT">AM OUT</option>
                <option value="PM IN">PM IN</option>
                <option value="PM OUT">PM OUT</option>
                <option value="OT IN">OT IN</option>
                <option value="OT OUT">OT OUT</option>
              </select>
            </div>
          </div>
        </form>
      </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveType(record.type)">SAVE</button>
      </div>
    </div>
  </div>
</div>

<style>

  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
</style>