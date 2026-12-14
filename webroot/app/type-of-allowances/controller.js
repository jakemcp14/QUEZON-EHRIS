app.controller('TypeOfAllowanceController', function($scope, TypeOfAllowance) {

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $('.datepicker').datepicker({
     
      format: 'mm/dd/yyyy',
     
      autoclose: true,
     
      todayHighlight: true
    
    });

    $scope.load = function(options) {

      options = typeof options !== 'undefined' ?  options : {};

      TypeOfAllowance.query(options, function(e) {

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

            TypeOfAllowance.remove({ id: data.id }, function(e) {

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

app.controller('TypeOfAllowanceAddController', function($scope, TypeOfAllowance, Select) {

 $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('#form').validationEngine('attach');


  $scope.save = function() {


    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      TypeOfAllowance.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/type-of-allowances';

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

app.controller('TypeOfAllowanceViewController', function($scope, $routeParams, DeleteSelected, TypeOfAllowance, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    TypeOfAllowance.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        TypeOfAllowance.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/type-of-allowances";

          }

        });

      }

    });

  } 

});

app.controller('TypeOfAllowanceEditController', function($scope, $routeParams, TypeOfAllowance, Select) {
  
  $scope.id = $routeParams.id;


  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });


  // load 
  $scope.load = function() {

    TypeOfAllowance.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

        TypeOfAllowance.update({id:$scope.id}, $scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/type-of-allowances';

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