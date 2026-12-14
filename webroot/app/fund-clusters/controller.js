app.controller('FundclusterController', function($scope, Fundcluster) {
  
  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Fundcluster.query(options, function(e) {

      if (e.ok) {

        $scope.cruds = e.data;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
  
  //search

  $scope.search = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();
    
    }

  }
    
  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        Fundcluster.remove({ id: data.id }, function(e) {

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

app.controller('FundclusterAddController', function($scope, Fundcluster, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({code: 'department-status'}, function(e){

    $scope.status = e.data;

  });

  $scope.data = {}


  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

       Fundcluster.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',
 
            text:  e.msg,
 
          });

         window.location = '#/fund-clusters';

        }   else {

          $.gritter.add({

            title: 'Warning!',

           text:  e.msg,

          });

        }

      });

    }  

  }

});

app.controller('FundclusterViewController', function($scope, $routeParams, Fundcluster) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};
  
  // load 

  $scope.load = function() {

    Fundcluster.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.permissions_temp = $scope.data.PermissionSelection;

      $scope.compute();
      
    });

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        Fundcluster.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

         window.location = '#/fund-clusters';

          }

        });

      }

    });

  } 

});

app.controller('FundclusterEditController', function($scope, $routeParams, Fundcluster) {
  
  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.load = function() {

    Fundcluster.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
      
    });

  }

  $scope.load();

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Fundcluster.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

         window.location = '#/fund-clusters';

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
