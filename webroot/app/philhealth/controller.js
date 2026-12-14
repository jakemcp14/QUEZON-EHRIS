app.controller('PhilHealthController', function($scope, Philhealth) {

  // load phils
  
  $scope.load = function(options) {
  
    options = typeof options !== 'undefined' ?  options : {};
  
    Philhealth.query(options, function(e) {
  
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

        Philhealth.remove({ id: phil.id }, function(e) {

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

    printTable(base + 'print/philhealths');

  }

});

app.controller('PhilHealthAddController', function($scope, Philhealth) {

  $('#form').validationEngine('attach');

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.Philhealth.salaryRange1 = number_format($scope.data.Philhealth.salaryRange1, 2, '.', '');

      $scope.data.Philhealth.salaryRange2 = number_format($scope.data.Philhealth.salaryRange2, 2, '.', '');

      Philhealth.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/philhealth';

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

app.controller('PhilHealthEditController', function($scope, $routeParams, Philhealth) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach')

  // load 

  $scope.load = function() {

    Philhealth.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.Philhealth.edit = 'edit';

      $scope.data.Philhealth.salaryRange1 = number_format($scope.data.Philhealth.salaryRange1, 2, '.', '');

      $scope.data.Philhealth.salaryRange2 = number_format($scope.data.Philhealth.salaryRange2, 2, '.', '');

      Philhealth.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/philhealth';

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