app.controller('EditAccessPeriodController', function($scope, EditAccessPeriod) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    EditAccessPeriod.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

  }

  $scope.load();

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });
    
    }
  
  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.year +' ?', function(c) {

      if (c) {

        EditAccessPeriod.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

});

app.controller('EditAccessPeriodAddController', function($scope, EditAccessPeriod, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.yearpicker').datepicker({
   
    format: "yyyy",
 
    minViewMode: "years",
 
    autoclose: true,
 
    pickTime: false
  
  }).on('changeDate', function(e) {
     
    var selectedYear = e.date.getFullYear();
      
    $('.datepicker').datepicker('setStartDate', new Date(selectedYear, 0, 1)); 

    $('.datepicker').datepicker('setEndDate', new Date(selectedYear, 11, 31)); 

  });

  $('.datepicker').datepicker({
    
    format: 'mm/dd/yyyy',
    
    autoclose: true,
    
    todayHighlight: true,

  });

  $scope.data = {

    EditAccessPeriod : {}

  };
  
  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'validate-edit-period', year : $scope.data.EditAccessPeriod.year}, function(e){

        if(e.data.ok){

          EditAccessPeriod.save($scope.data, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:  e.msg,

              });

              window.location = '#/edit-access-period';

            } else {

              $.gritter.add({

                title: 'Warning!',

                text:  e.msg,

              });

            }

          });

        }else{

          $.gritter.add({

            title: 'Warning!',

            text:  'Period for year ' + $scope.data.EditAccessPeriod.year + ' already exist.',

          });

        }

      });

    }

  }

});

app.controller('EditAccessPeriodEditController', function($scope, EditAccessPeriod, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.yearpicker').datepicker({
   
    format: "yyyy",
 
    minViewMode: "years",
 
    autoclose: true,
 
    pickTime: false
  
  }).on('changeDate', function(e) {
     
    var selectedYear = e.date.getFullYear();
      
    $('.datepicker').datepicker('setStartDate', new Date(selectedYear, 0, 1)); 

    $('.datepicker').datepicker('setEndDate', new Date(selectedYear, 11, 31)); 

  });

  $('.datepicker').datepicker({
    
    format: 'mm/dd/yyyy',
    
    autoclose: true,
    
    todayHighlight: true,

  });

  $scope.data = {

    EditAccessPeriod : {}

  };

  // load 

  $scope.load = function() {

    EditAccessPeriod.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({code: 'validate-edit-period', year : $scope.data.EditAccessPeriod.year, id : $scope.id}, function(e){

        if(e.data.ok){

          EditAccessPeriod.update({ id : $scope.id }, $scope.data, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:  e.msg,

              });

              window.location = '#/edit-access-period';

            } else {

              $('#save').attr('disabled', false);

              $.gritter.add({

                title: 'Warning!',

                text:  e.msg,

              });

            }

          });

        }else{

          $.gritter.add({

            title: 'Warning!',

            text:  'Period for year ' + $scope.data.EditAccessPeriod.year + ' already exist.',

          });

        }

      });

    }

  }

}); 
