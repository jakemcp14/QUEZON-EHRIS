app.controller('PlantillaServiceController', function($scope, PlantillaService) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });
  
  // load data
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaService.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionPrint = e.conditionPrint;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.strSearch = '';

    $scope.load();

  }
  
  //search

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

  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    if (search.filterBy == 'today') {
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
     
      $scope.load({
     
        date: $scope.dateToday
     
      });
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
    
      $scope.load({
    
        date: $scope.dateToday
    
      });
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({
      
        startDate: $scope.startDate,
      
        endDate: $scope.endDate
      
      });
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({
    
        startDate: $scope.startDate,
    
        endDate: $scope.endDate
    
      });
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;

      $scope.load({
       
        startDate: $scope.startDate,
       
        endDate: $scope.endDate
      
      });
    
    }

    $('#advance-search-modal').modal('hide');
  
  }

  $scope.print = function(){

    if($scope.conditionPrint !== '' && $scope.conditionPrint !== null){

      printTable(base + 'print/plantilla_service?print=1' + $scope.conditionPrint);

    }else{

      printTable(base + 'print/plantilla_service?print=1');

    }

  } 
    
  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        PlantillaService.remove({ id: data.id }, function(e) {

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

app.controller('PlantillaServiceAddController', function($scope, PlantillaService, Select) {

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('#form').validationEngine('attach');

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      PlantillaService.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/partitions';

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

app.controller('PlantillaServiceEditController', function($scope, $routeParams, PlantillaService, Select) {

  $scope.id = $routeParams.id;


  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });


  // load 
  $scope.load = function() {

    PlantillaService.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.PlantillaService.date = e.data.PlantillaService.date;

      $scope.data.PlantillaService.time = e.data.PlantillaService.time;

    });

  }

  $scope.load();

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      PlantillaService.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/partitions';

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

app.controller('PlantillaServiceViewController', function($scope, $routeParams, DeleteSelected, PlantillaService, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    PlantillaService.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        PlantillaService.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/partitions";

          }

        });

      }

    });

  } 

});