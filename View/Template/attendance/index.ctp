<style type="text/css">
	.datetime{
	  color: #fff;
	  font-family: "Segoe UI", sans-serif;
	  color: black;
	  width: 100%;
	  padding: 15px 10px;
	  border: 3px solid #2E94E3;
	  border-radius: 5px;
	  -webkit-box-reflect: below 1px linear-gradient(transparent, rgba(255, 255, 255, 0.1));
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
	.btn-warning {
	background-color: orange; /* Warning color when button is enabled */
	color: white;
	}
	.btn-disabled {
	background-color: gray; /* Disabled state color */
	color: white;
	}

</style>

<div class="panel panel-primary" onload="initClock()">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> DAILY TIME RECORD </div>
  <div class="panel-body">
    <div class="row">
    	<div class="col-md-12">
     
    		<div class="col-md-12">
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
				</div>

    		
    		<div class="clearfix"></div><hr>
    		<div class="col-md-6">
          <div class="row" ng-show="data.disable_button == true">
            <div class="col-md-3 text-center">
							<!-- ng-disabled="data.am_in != null || data.disable_button == true" -->
              <button class="btn btn-disabled btn-lg btn-min" ng-click="in_out('am_in')" ng-disabled="true" >AM IN</button>
            </div>
            <div class="col-md-3 text-center">
							<!-- ng-disabled="data.am_out != null || data.disable_button == true" -->
              <button class="btn btn-lg btn-min" id="am-time-out" ng-click="in_out('am_out')" ng-disabled="!isButtonEnabled()" ng-class="{'btn-warning': isButtonEnabled(), 'btn-disabled': !isButtonEnabled()}" >AM OUT</button>
            </div>
            <div class="col-md-3 text-center">
							<!-- ng-disabled="data.pm_in != null || data.disable_button == true" -->
              <button class="btn btn-lg btn-min" id="pm-time-in" ng-click="in_out('pm_in')" ng-disabled="!isButtonEnabled()" ng-class="{'btn-warning': isButtonEnabled(), 'btn-disabled': !isButtonEnabled()}">PM IN</button>
            </div>
            <div class="col-md-3 text-center">
							<!-- ng-disabled="data.pm_out != null || data.disable_button == true" -->
              <button class="btn btn-disabled btn-lg btn-min" ng-click="in_out('pm_out')" ng-disabled="true">PM OUT</button>
            </div>
          </div>

          <div class="row" ng-show="data.disable_button == false">
            <div class="col-md-3 text-center">
              <button class="btn btn-warning btn-lg btn-min" ng-click="in_out('am_in')" ng-disabled="data.am_in != null" >AM IN</button>
            </div>
            <div class="col-md-3 text-center">
              <button class="btn btn-warning btn-lg btn-min" id="am-time-out" ng-click="in_out('am_out')" ng-disabled="data.am_out != null" >AM OUT</button>
            </div>
            <div class="col-md-3 text-center">
              <button class="btn btn-warning btn-lg btn-min" id="pm-time-in" ng-click="in_out('pm_in')" ng-disabled="data.pm_in != null">PM IN</button>
            </div>
            <div class="col-md-3 text-center">
              <button class="btn btn-warning btn-lg btn-min" ng-click="in_out('pm_out')" ng-disabled="data.pm_out != null">PM OUT</button>
            </div>
          </div>


          <div class="clearfix"></div><br>
          <div class="row">
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class = "text-center" colspan="4">DTR INFORMATION</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-if="data.am_in != null || data.am_out != null || data.pm_in != null || data.pm_out != null">
                    <td class="text-center uppercase" style="width: 25%">{{ data.am_in }}</td>
                    <td class="text-center uppercase" style="width: 25%">{{ data.am_out }}</td> 
                    <td class="text-center uppercase" style="width: 25%">{{ data.pm_in }}</td>
                    <td class="text-center uppercase" style="width: 25%">{{ data.pm_out }}</td>   
                  </tr>
                  <tr ng-if="data.am_in == null && data.am_out == null && data.pm_in == null && data.pm_out == null">
                    <td class="text-center" colspan="4">No available data.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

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
                <td class="text-left uppercase">{{ data.employee_number }}</td>   
              </tr>
              <tr>
                <th class="text-left"> EMPLOYEE NAME </th>
                <td class="text-left uppercase">{{ data.employee_name }}</td>   
              </tr>
              <tr>
                <th class="text-left"> POSITION </th>
                <td class="text-left uppercase">{{ data.position }}</td>   
              </tr>
            </tbody>
          </table>
    		</div>
	    </div>
	  </div>
	</div>
</div>