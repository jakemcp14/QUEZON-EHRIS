app.controller('EmployeeAssignmentController', function($scope, EmployeeAssignment) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    EmployeeAssignment.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();
    
    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.code +' ?', function(c) {

      if (c) {

        EmployeeAssignment.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

});

app.controller('EmployeeAssignmentAddController', function($scope, EmployeeAssignment, Select, Employee) {

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('#form').validationEngine('attach');

  Select.get({ code: 'employee-assignemnt-code' }, function(e) {
 
    $scope.data.EmployeeAssignment.reference = e.data;

  });

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeData = function(id) {

    $scope.data.EmployeeAssignment.employee_id = $scope.employee.id;

    $scope.data.EmployeeAssignment.employee_name = $scope.employee.name;

    $scope.data.EmployeeAssignment.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.EmployeeAssignment.employee_id }, function(response) {

      $scope.data.EmployeeAssignment.contact = response.data.Employee.contact_no; 

      $scope.data.EmployeeAssignment.position = response.data.PlantillaPosition.name;

      $scope.data.EmployeeAssignment.office = response.data.PlantillaOffice.name;

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      EmployeeAssignment.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/employee-assignment';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }  

    

  }

});

app.controller('EmployeeAssignmentEditController', function($scope, $routeParams, EmployeeAssignment, Select, Employee) {
  
  $scope.id = $routeParams.id;


  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });


  // load 
  $scope.load = function() {

    EmployeeAssignment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeData = function(id) {

    $scope.data.EmployeeAssignment.employee_id = $scope.employee.id;

    $scope.data.EmployeeAssignment.employee_name = $scope.employee.name;

    $scope.data.EmployeeAssignment.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.EmployeeAssignment.employee_id }, function(response) {

      $scope.data.EmployeeAssignment.contact = response.data.Employee.contact_no; 

      $scope.data.EmployeeAssignment.position = response.data.PlantillaPosition.name;

      $scope.data.EmployeeAssignment.office = response.data.PlantillaOffice.name;

    });

  }

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      EmployeeAssignment.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/employee-assignment';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,
            
          });

        }
        
      }); 

    }

  }

});