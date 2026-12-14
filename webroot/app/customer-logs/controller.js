app.controller('CustomerLogController', function($scope, CustomerLog) {
  
  // load customer logs 

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    CustomerLog.query(options, function(e) {

      if (e.ok)

      $scope.customerLogs = e.data

      // paginator

      $scope.paginator  = e.paginator;

      $scope.pages = paginator($scope.paginator, 5);    

    });

  };

  $scope.load();

  $scope.print = function(){

    printTable(base + 'print/FrontDesk');

  }

  // remove customer log

  $scope.remove = function(log) {

    bootbox.confirm('Are you to want to delete?', function(b) {

      if (b) {

        CustomerLog.remove({ id: log.id }, function(e) {

          if (e.ok) {

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text:  'Customer log has been removed.'

            });

          }

        });

      }

    });

  }

});

app.controller('CustomerLogViewController', function($scope, CustomerLog) {

});

app.controller('CustomerLogAddController', function($scope, CustomerLog, Select) {

  $('#form').validationEngine('attach');

  // department selection

  Select.query({code: 'departments' }, function(e){

    $scope.departments = e.data;

  });
  
  // save customer log

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if(valid){

      CustomerLog.save($scope.data, function(e){

        if(e.ok){

          $.gritter.add({

            title: 'Successful!',

            text:  'Customer log has been saved.'

          });

          window.location = '#/customer-logs'; 

        }

      });

    }

  }

});

app.controller('CustomerLogEditController', function($scope, $routeParams, CustomerLog, Select) {

  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  // load customer log

  $scope.load = function() {

    CustomerLog.get({ id: $scope.id }, function(e) {

      if (e.ok)

        $scope.data = {

          CustomerLog: e.data

        };

    });

  }

  $scope.load();

  // department selection

  Select.query({code: 'departments' }, function(e){

    $scope.departments = e.data;

  });

  // update customer log

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if(valid){

      CustomerLog.update({ id: $scope.id }, $scope.data, function(e) {

        if(e.ok){

          $.gritter.add({

            title: 'Successful!',

            text:  'Customer log has been updated.'

          });

          window.location = '#/customer-logs'; 

        }

      });

    }

  }

});