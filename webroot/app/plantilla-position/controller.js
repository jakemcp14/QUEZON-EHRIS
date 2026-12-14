app.controller('PlantillaPositionController', function($scope, PlantillaPosition) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });
  
  // load data
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaPosition.query(options, function(e) {

      if (e.ok) {

        $scope.plantillaposition = e.data;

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

      printTable(base + 'print/plantilla_position?search=' + $scope.strSearch + date);

    }else{

      printTable(base + 'print/plantilla_position?print=1' + date);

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

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        PlantillaPosition.remove({ id: data.id }, function(e) {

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

app.controller('PlantillaPositionAddController', function($scope, PlantillaPosition, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.data = {

    PlantillaPosition : {

      date : $scope.today

    }

  }

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.office = e.data;

  });

  Select.get({ code: 'item_number' },function(e){

    $scope.items = e.data;

  });

  Select.get({ code: 'salary_grade' }, function(e) {

    $scope.grade = e.data;

  });

  $scope.getSalary = function (){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,value){

        if($scope.data.PlantillaPosition.salary_grade_id == value.id){

          $scope.data.PlantillaPosition.salary_grade = value.value;

          if($scope.data.PlantillaPosition.steps == '1'){

            $scope.data.PlantillaPosition.salary = value.level1;

          }else if($scope.data.PlantillaPosition.steps == '2'){

            $scope.data.PlantillaPosition.salary = value.level2;

          }else if($scope.data.PlantillaPosition.steps == '3'){

            $scope.data.PlantillaPosition.salary = value.level3;

          }else if($scope.data.PlantillaPosition.steps == '4'){

            $scope.data.PlantillaPosition.salary = value.level4;

          }else if($scope.data.PlantillaPosition.steps == '5'){

            $scope.data.PlantillaPosition.salary = value.level5;

          }else if($scope.data.PlantillaPosition.steps == '6'){

            $scope.data.PlantillaPosition.salary = value.level6;

          }else if($scope.data.PlantillaPosition.steps == '7'){

            $scope.data.PlantillaPosition.salary = value.level7;

          }else if($scope.data.PlantillaPosition.steps == '8'){

            $scope.data.PlantillaPosition.salary = value.step8;

          }

        }

      });

    }

  }

  $scope.getItem = function(id){

    if($scope.items.length > 0){

      $.each($scope.items,function(i,val){

        if(id == val.id){

          $scope.data.PlantillaPosition.item_number = val.value;

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      PlantillaPosition.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/plantilla-position';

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

app.controller('PlantillaPositionEditController', function($scope, $routeParams, PlantillaPosition, Select) {
  
  $scope.id = $routeParams.id;


  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({code: 'plantilla_office'}, function(e) {

    $scope.office = e.data;

  });

  Select.get({ code: 'item_number' },function(e){

    $scope.items = e.data;

  });

  Select.get({ code: 'salary_grade' }, function(e) {

    $scope.grade = e.data;

  });


  // load 
  $scope.load = function() {

    PlantillaPosition.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.PlantillaPosition.date = e.data.PlantillaPosition.date;

      $scope.data.PlantillaPosition.time = e.data.PlantillaPosition.time;

    });

  }

  $scope.load();

  $scope.getSalary = function (){

    if($scope.grade.length > 0){

      $.each($scope.grade,function(i,value){

        if($scope.data.PlantillaPosition.salary_grade_id == value.id){

          $scope.data.PlantillaPosition.salary_grade = value.value;

          if($scope.data.PlantillaPosition.steps == '1'){

            $scope.data.PlantillaPosition.salary = value.level1;

          }else if($scope.data.PlantillaPosition.steps == '2'){

            $scope.data.PlantillaPosition.salary = value.level2;

          }else if($scope.data.PlantillaPosition.steps == '3'){

            $scope.data.PlantillaPosition.salary = value.level3;

          }else if($scope.data.PlantillaPosition.steps == '4'){

            $scope.data.PlantillaPosition.salary = value.level4;

          }else if($scope.data.PlantillaPosition.steps == '5'){

            $scope.data.PlantillaPosition.salary = value.level5;

          }else if($scope.data.PlantillaPosition.steps == '6'){

            $scope.data.PlantillaPosition.salary = value.level6;

          }else if($scope.data.PlantillaPosition.steps == '7'){

            $scope.data.PlantillaPosition.salary = value.level7;

          }else if($scope.data.PlantillaPosition.steps == '8'){

            $scope.data.PlantillaPosition.salary = value.step8;

          }

        }

      });

    }

  }

  $scope.getItem = function(id){

    if($scope.items.length > 0){

      $.each($scope.items,function(i,val){

        if(id == val.id){

          $scope.data.PlantillaPosition.item_number = val.value;

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      PlantillaPosition.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/plantilla-position';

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

app.controller('PlantillaPositionViewController', function($scope, $routeParams, DeleteSelected, PlantillaPosition, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    PlantillaPosition.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      // console.log($scope.data);  

    });
  }

  $scope.load();   

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        PlantillaPosition.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/plantilla-position";

          }

        });

      }

    });

  } 

});
