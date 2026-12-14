app.controller('GsisController', function($scope, GovernmentService) {

  // load phils
  
  $scope.load = function(options) {
  
    options = typeof options !== 'undefined' ?  options : {};
  
    GovernmentService.query(options, function(e) {
  
      if (e.ok) {

        $scope.datas = e.data;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  // remove phil

  $scope.remove = function(phil) {

    bootbox.confirm('Are you sure you want to delete this ?', function(c) {

      if (c) {

        GovernmentService.remove({ id: phil.id }, function(e) {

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

  $scope.print = function(){

    printTable(base + 'print/gsis');

  }

});

app.controller('GsisAddController', function($scope, GovernmentService) {

  $('#form').validationEngine('attach');

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.GovernmentService.salaryRange1 = number_format($scope.data.GovernmentService.salaryRange1, 2, '.', '');

      $scope.data.GovernmentService.salaryRange2 = number_format($scope.data.GovernmentService.salaryRange2, 2, '.', '');

      GovernmentService.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/government-service';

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

app.controller('GsisEditController', function($scope, $routeParams, GovernmentService) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach')

  // load 

  $scope.load = function() {

    GovernmentService.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.GovernmentService.edit = 'edit';

      $scope.data.GovernmentService.salaryRange1 = number_format($scope.data.GovernmentService.salaryRange1, 2, '.', '');

      $scope.data.GovernmentService.salaryRange2 = number_format($scope.data.GovernmentService.salaryRange2, 2, '.', '');

      GovernmentService.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/government-service';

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