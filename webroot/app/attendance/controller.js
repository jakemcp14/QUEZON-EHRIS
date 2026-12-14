app.controller('AttendanceController', function($scope, Attendance, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });


    // Function to check if button should be enabled
    $scope.isButtonEnabled = function() {

      const now = new Date();

      const hours = now.getHours(); // Get the current hour (0-23)


      // Enable the button only between 11:00 AM (11) and 12:59 PM (12)

      return hours === 12;

      

    };

    function button(){

      $scope.isButtonEnabled()

    }

    setInterval(button, 1000);

    // Run the check when the controller initializes
    $scope.updateButtonState = function() {

      setInterval(function() {

        $scope.$apply(); // Ensure the scope is updated for AngularJS

      }, 60000); // Check every minute (60,000 ms)
      
    };

    // Initialize the button state check
    $scope.updateButtonState();



  $scope.load = function(){

    Select.get({ code: 'in-out' }, function(e) {
 
      $scope.data = e.data;

    });

  }

  $scope.load();

  function updateClock() {

    var manilaTimezone = 'Asia/Manila';

    var now = new Date().toLocaleString('en-US', { timeZone: manilaTimezone });

    now = new Date(now);

    var dname = now.getDay(),
   
        mo = now.getMonth(),
   
        dnum = now.getDate(),
   
        yr = now.getFullYear(),
   
        hou = now.getHours(),
   
        min = now.getMinutes(),
   
        sec = now.getSeconds(),
   
        pe = "AM";

    if (hou >= 12) {
  
      pe = "PM";
  
    }
  
    if (hou == 0) {
  
      hou = 12;
  
    }
  
    if (hou > 12) {
  
      hou = hou - 12;
  
    }

    Number.prototype.pad = function(digits) {
    
      for (var n = this.toString(); n.length < digits; n = 0 + n);
    
      return n;
    
    };

    var months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    
    var week = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
    
    var ids = ["dayname", "month", "daynum", "year", "hour", "minutes", "seconds", "period"];
    
    var values = [week[dname], months[mo], dnum.pad(2), yr, hou.pad(2), min.pad(2), sec.pad(2), pe];

    for (var i = 0; i < ids.length; i++)
      
      document.getElementById(ids[i]).firstChild.nodeValue = values[i];

  }

  updateClock();

  setInterval(updateClock, 1000);

  $scope.in_out = function(data){

    var manilaTimezone = 'Asia/Manila';
   
    var now = new Date().toLocaleString('en-US', { timeZone: manilaTimezone });
   
    now = new Date(now);
   
    var hou = now.getHours(),
   
        min = now.getMinutes(),
   
        sec = now.getSeconds(),
   
        pe = "AM";

    if (hou >= 12) {
   
      pe = "PM";
   
    }
   
    if (hou == 0) {
   
      hou = 12;
   
    }
   
    if (hou > 12) {
   
      hou = hou - 12;
   
    }

    Number.prototype.pad = function(digits) {

      for (var n = this.toString(); n.length < digits; n = 0 + n);

      return n;

    };

    var capturedTime = hou.pad(2) + ":" + min.pad(2) + ":" + sec.pad(2) + " " + pe;

    $scope.$apply(function() {

      $scope.data.time = capturedTime;

    });

    if($scope.data.id !== undefined){

      var type = '';

      if(data == 'am_in'){

        type = 'in';

      }else if(data == 'am_out'){

        type = 'out';

      }else if(data == 'pm_in'){

        type = 'in';

      }else if(data == 'pm_out'){

        type = 'out';

      }

      bootbox.confirm('Are you sure you want to time '+ type +'?', function(e){

        if(e) {

          $scope.data.type = data;

          $scope.data.time = capturedTime;

          Attendance.save($scope.data, function(e){

            if(e.ok){

              $.gritter.add({

                title: 'Successful!',

                text: e.msg+type+'.'

              });

              $scope.load();

            }

          });

        }

      });

    }else{

      $.gritter.add({

        title : 'Warning!', 

        text  : 'No DTR available.'

      });

    }
    

  }

});