app.controller('ChartAccountController', function($scope, ChartOfAccount){

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ChartOfAccount.query(options, function(e) {

      if (e.ok) {

        $scope.data = e.data;

      }

    }); 

  }

  $scope.load();

  $scope.active = 'assets';

  $scope.tabs = function(active) {

    $scope.active = active;

  }

  // $('a[data-target="#disclosure"]').tab('show');

  $scope.search = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0) {

      $scope.load({search: search});

    } else {

      $scope.load();

    }

    // alert('Under Development. Sorry!')

  }
  
  // remove member

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete this Chart of Account type ' + data.name + '?', function(b) {

      if (b) {

        ChartOfAccount.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  'Chart of Account has been removed.'

            });

            $scope.load();

          }

        });

      }

    });

  }
  
});