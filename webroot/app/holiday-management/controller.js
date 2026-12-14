app.controller('HolidayManagementController', function($scope, HolidayManagement) {

    $scope.today = Date.parse('today').toString('MM/dd/yyyy');

    $('.datepicker').datepicker({
     
      format: 'mm/dd/yyyy',
     
      autoclose: true,
     
      todayHighlight: true
    
    });

    //console.log('test 1');

    $scope.load = function(options) {

      options = typeof options !== 'undefined' ?  options : {};

      HolidayManagement.query(options, function(e) {
        //console.log(e.ok);
        if (e.ok) {

          $scope.datas = e.data;

          $scope.paginator = e.paginator;

          $scope.pages = paginator($scope.paginator, 5);

        }

      });

    }

    //console.log('test 2');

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

            HolidayManagement.remove({ id: data.id }, function(e) {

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

app.controller('HolidayManagementAddController', function($scope, HolidayManagement, Select) {

 $('.datepicker').datepicker({

    format:'mm/dd',

    autoclose: true,

    todayHighlight: true,

  });

  $('#form').validationEngine('attach');

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      HolidayManagement.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/holiday-management';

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

app.controller('HolidayManagementViewController', function($scope, $routeParams, DeleteSelected, HolidayManagement, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    HolidayManagement.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        HolidayManagement.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/holiday-management";

          }

        });

      }

    });

  } 

});

app.controller('HolidayManagementEditController', function($scope, $routeParams, HolidayManagement, Select) {
  
  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd',

    autoclose: true,

    todayHighlight: true,

  });


  // load 
  $scope.load = function() {

    HolidayManagement.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

        HolidayManagement.update({id:$scope.id}, $scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/holiday-management';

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