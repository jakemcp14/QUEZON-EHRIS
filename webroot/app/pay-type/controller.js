app.controller('PayTypeController', function($scope, PayType) {

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $('.datepicker').datepicker({
     
      format: 'mm/dd/yyyy',
     
      autoclose: true,
     
      todayHighlight: true
    
    });

    $scope.load = function(options) {

      options = typeof options !== 'undefined' ?  options : {};

      PayType.query(options, function(e) {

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

            PayType.remove({ id: data.id }, function(e) {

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

app.controller('PayTypeAddController', function($scope, PayType, Select) {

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

  Select.get({code: 'type-of-bonus'}, function(e) {

    $scope.bonus = e.data;

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      PayType.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/pay-type';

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

app.controller('PayTypeViewController', function($scope, $routeParams, DeleteSelected, PayType, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  Select.get({code: 'allowances'}, function(e) {

    $scope.allowances = e.data;

  });

  // load 
  $scope.load = function() {

    PayType.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        PayType.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/pay-type";

          }

        });

      }

    });

  } 

});

app.controller('PayTypeEditController', function($scope, $routeParams, PayType, Select) {
  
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

  Select.get({code: 'type-of-bonus'}, function(e) {

    $scope.bonus = e.data;

  });

  // load 

  $scope.load = function() {

    PayType.get({ id: $scope.id }, function(e) {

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

      PayType.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/pay-type';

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