app.controller('PlantillaItemController', function($scope, PlantillaItem) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

  format: 'mm/dd/yyyy',

  autoclose: true,

  todayHighlight: true

  });

  // load data
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaItem.query(options, function(e) {

      if (e.ok) {

        $scope.plantillaitem = e.data;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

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

    date = "";
    
    if ($scope.advanceSearch) {

      if ($scope.search.filterBy == 'today') {

        date = '&date='+ $scope.dateToday;

      } else if ($scope.search.filterBy == 'date') {

        date = '&date='+ $scope.dateToday;

      } else if ($scope.search.filterBy == 'month') {

        date = '&startDate='+ $scope.startDate +'&endDate='+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        date = '&startDate='+ $scope.startDate +'&endDate='+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        date = '&startDate='+ $scope.search.startDate +'&endDate='+$scope.search.endDate;

      }

    }
    
    if (typeof $scope.strSearch !== 'undefined' && $scope.strSearch !== ''){

      printTable(base + 'print/plantilla_item?search=' + $scope.strSearch + date);

    }else{

      printTable(base + 'print/plantilla_item?print=1' + date);

    }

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
    
  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.item_num +' ?', function(c) {

      if (c) {

        PlantillaItem.remove({ id: data.id }, function(e) {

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

app.controller('PlantillaItemAddController', function($scope, PlantillaItem, Select) {

  $('#form').validationEngine('attach');

  $scope.data = {

    PlantillaItem:{},

  };

  Select.get({ code: 'plantillaitem' }, function(e) {

    $scope.data.PlantillaItem.item_num = e.data;

  });

  //position

  Select.get({code: 'post_title'},function(e){

    $scope.post_title = e.data;

  });

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      PlantillaItem.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/plantilla-item';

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

app.controller('PlantillaItemEditController', function($scope, $routeParams, PlantillaItem, Select) {
  
  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  //position

  Select.get({code: 'post_title'},function(e){

    $scope.post_title = e.data;

  });

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  // load 

  $scope.load = function() {

    PlantillaItem.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      PlantillaItem.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/plantilla-item';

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

app.controller('PlantillaItemViewController', function($scope, $routeParams, DeleteSelected, PlantillaItem, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    PlantillaItem.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      console.log($scope.data);  
    });

  }

  $scope.load();   
  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.item_num +' ?', function(c) {

      if (c) {

        PlantillaItem.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/plantilla-item";

          }

        });

      }

    });

  } 
  
});
