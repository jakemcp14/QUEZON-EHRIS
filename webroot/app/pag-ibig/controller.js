app.controller('PagIbigController', function($scope, PagIbig) {

  // load phils
  
  $scope.load = function(options) {
  
    options = typeof options !== 'undefined' ?  options : {};
  
    PagIbig.query(options, function(e) {
  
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

        PagIbig.remove({ id: phil.id }, function(e) {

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

    printTable(base + 'print/pag_ibig');

  }

});

app.controller('PagIbigAddController', function($scope, PagIbig) {

  $('#form').validationEngine('attach');

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.PagIbig.salaryRange1 = number_format($scope.data.PagIbig.salaryRange1, 2, '.', '');

      $scope.data.PagIbig.salaryRange2 = number_format($scope.data.PagIbig.salaryRange2, 2, '.', '');

      PagIbig.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/pag-ibig';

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

app.controller('PagIbigEditController', function($scope, $routeParams, PagIbig) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach')

  // load 

  $scope.load = function() {

    PagIbig.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.PagIbig.edit = 'edit';

      $scope.data.PagIbig.salaryRange1 = number_format($scope.data.PagIbig.salaryRange1, 2, '.', '');

      $scope.data.PagIbig.salaryRange2 = number_format($scope.data.PagIbig.salaryRange2, 2, '.', '');

      PagIbig.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/pag-ibig';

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