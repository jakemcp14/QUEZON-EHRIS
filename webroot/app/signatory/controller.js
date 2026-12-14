app.controller('SignatoryController', function($scope, Signatory) {

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $('.datepicker').datepicker({
     
      format: 'mm/dd/yyyy',
     
      autoclose: true,
     
      todayHighlight: true
    
    });

    $scope.load = function(options) {

      options = typeof options !== 'undefined' ?  options : {};

      Signatory.query(options, function(e) {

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

      bootbox.confirm('Are you sure you want to delete ' + data.module +' ?', function(c) {

        if (c) {

          Signatory.remove({ id: data.id }, function(e) {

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

app.controller('SignatoryAddController', function($scope, Signatory, Select) {

 $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('#form').validationEngine('attach');

  $scope.searchValidate = function(options) {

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

  $scope.selectedValidate = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataValidate = function(id) {

    $scope.data.Signatory.validate_id = $scope.employee.id;

    $scope.data.Signatory.validate = $scope.employee.name;

  }

  $scope.searchCertify = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedCertify = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataCertify = function(id) {

    $scope.data.Signatory.certify_id = $scope.employee.id;

    $scope.data.Signatory.certify = $scope.employee.name;

  }

  $scope.searchGuarantee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee2-modal").modal('show');

    });

  }

  $scope.selectedGuarantee = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataGuarantee = function(id) {

    $scope.data.Signatory.guarantee_id = $scope.employee.id;

    $scope.data.Signatory.guarantee = $scope.employee.name;

  }

  $scope.searchConfirm = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee3-modal").modal('show');

    });

  }

  $scope.selectedConfirm = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataConfirm = function(id) {

    $scope.data.Signatory.confirm_id = $scope.employee.id;

    $scope.data.Signatory.confirm = $scope.employee.name;

  }

  $scope.save = function() {


    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Signatory.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/signatory';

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

app.controller('SignatoryViewController', function($scope, $routeParams, DeleteSelected, Signatory, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    Signatory.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.module +' ?', function(c) {

      if (c) {

        Signatory.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/signatory";

          }

        });

      }

    });

  } 

});

app.controller('SignatoryEditController', function($scope, $routeParams, Signatory, Select) {
  
  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  // load 

  $scope.load = function() {

    Signatory.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.searchValidate = function(options) {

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

  $scope.selectedValidate = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataValidate = function(id) {

    $scope.data.Signatory.validate_id = $scope.employee.id;

    $scope.data.Signatory.validate = $scope.employee.name;

  }

  $scope.searchCertify = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedCertify = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataCertify = function(id) {

    $scope.data.Signatory.certify_id = $scope.employee.id;

    $scope.data.Signatory.certify = $scope.employee.name;

  }

  $scope.searchGuarantee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee2-modal").modal('show');

    });

  }

  $scope.selectedGuarantee = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataGuarantee = function(id) {

    $scope.data.Signatory.guarantee_id = $scope.employee.id;

    $scope.data.Signatory.guarantee = $scope.employee.name;

  }

  $scope.searchConfirm = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee3-modal").modal('show');

    });

  }

  $scope.selectedConfirm = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataConfirm = function(id) {

    $scope.data.Signatory.confirm_id = $scope.employee.id;

    $scope.data.Signatory.confirm = $scope.employee.name;
    
  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Signatory.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/signatory';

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