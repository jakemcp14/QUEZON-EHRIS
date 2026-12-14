app.controller('ServiceRecordsController', function($scope, ServiceRecord, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });
  
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ServiceRecord.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.datasPersonnel = e.datasPersonnel;

        $scope.datasJO = e.datasJO;

        $scope.datasCos = e.datasCos;

        $scope.employee = e.employee;

        console.log($scope.employee);
        
      }

    });

  }

  $scope.load();

  $scope.print = function (data) {

    printTable(base + 'print/service_records');    

    // printTable(base + 'print/service_records/'+ $scope.employee.Employee.id);

  }

});
  