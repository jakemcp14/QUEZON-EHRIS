app.controller('EmploymentStatusController', function($scope, EmploymentStatus) {

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $('.datepicker').datepicker({
     
      format: 'mm/dd/yyyy',
     
      autoclose: true,
     
      todayHighlight: true
    
    });

    $scope.load = function(options) {

      options = typeof options !== 'undefined' ?  options : {};

      EmploymentStatus.query(options, function(e) {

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

        bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

          if (c) {

            EmploymentStatus.remove({ id: data.id }, function(e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text:  'Status has been deleted.',

                });

                $scope.load();

              }

            });

          }

        });

      }

});

app.controller('EmploymentStatusAddController', function($scope, EmploymentStatus, Select) {

 $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('#form').validationEngine('attach');

  Select.get({code: 'allowances'}, function(e) {

    $scope.allowances = e.data;

  });

  Select.get({code: 'incentive'}, function(e) {

    $scope.incentives = e.data;

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      EmploymentStatus.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  'Employment Statuss has been added.',

          });

          window.location = '#/employment-status-management';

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

app.controller('EmploymentStatusViewController', function($scope, $routeParams, DeleteSelected, EmploymentStatus, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  Select.get({code: 'allowances'}, function(e) {

    $scope.allowances = e.data;

  });

  // load 
  $scope.load = function() {

    EmploymentStatus.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        EmploymentStatus.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  'employment Status has been deleted.',

            });

            window.location = "#/employment-status-management";

          }

        });

      }

    });

  } 

});

app.controller('EmploymentStatusEditController', function($scope, $routeParams, EmploymentStatus, Select) {
  
  $scope.id = $routeParams.id;


  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({code: 'allowances'}, function(e) {

    $scope.allowances = e.data;

  });

  Select.get({ code: 'incentive' }, function(e) {

    $scope.incentives = e.data;

  });

  // load 

  $scope.load = function() {

    EmploymentStatus.get({ id: $scope.id }, function(e) {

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
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.code + ' - ' + employee.name + ' - ('+ employee.type +')'

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.Incentive.employee_id = $scope.employee.id;

    $scope.data.Incentive.employeeNumber = $scope.employee.code;

    $scope.data.Incentive.employee_name = $scope.employee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      EmploymentStatus.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  'Pay type has been updated.',

          });

          window.location = '#/employment-status-management';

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