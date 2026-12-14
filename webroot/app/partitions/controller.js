app.controller('PartitionController', function($scope, PlantillaOffice,PlantillaDivision,PlantillaSection,PlantillaService,PlantillaUnit) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });
  
  // load data
  $scope.loadOffice = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaOffice.query(options, function(e) {

      if (e.ok) {

        $scope.plantillaoffice = e.data;

        $scope.conditionPrintOffice = e.conditionPrint;

        //pagination

        $scope.paginatorOffice = e.paginator;

        $scope.pagesOffice = paginator($scope.paginatorOffice, 5);

      }

    });

  }
  
  // load data
  $scope.loadDivision = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaDivision.query(options, function(e) {

      if (e.ok) {

        $scope.plantilladivision = e.data;

        $scope.conditionPrintDivision = e.conditionPrint;

        //pagination

        $scope.paginatorDivision = e.paginator;

        $scope.pagesDivision = paginator($scope.paginatorDivision, 5);

      }

    });

  }
  
  // load data
  $scope.loadSection = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaSection.query(options, function(e) {

      if (e.ok) {

        $scope.plantillasection = e.data;

        $scope.conditionPrintSection = e.conditionPrint;

        //pagination

        $scope.paginatorSection = e.paginator;

        $scope.pagesSection = paginator($scope.paginatorSection, 5);

      }

    });

  }
  
  // load data
  $scope.loadService = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaService.query(options, function(e) {

      if (e.ok) {

        $scope.plantillaservice = e.data;

        $scope.conditionPrintService = e.conditionPrint;

        //pagination

        $scope.paginatorService = e.paginator;

        $scope.pagesService = paginator($scope.paginatorService, 5);

      }

    });

  }
  
  // load data
  $scope.loadUnit = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaUnit.query(options, function(e) {

      if (e.ok) {

        $scope.plantillaunit = e.data;

        $scope.conditionPrintUnit = e.conditionPrint;

        //pagination

        $scope.paginatorUnit = e.paginator;

        $scope.pagesUnit = paginator($scope.paginatorUnit, 5);

      }

    });

  }

  $scope.load = function(options){
  
    $scope.loadOffice(options);
    
    $scope.loadDivision(options);
    
    $scope.loadSection(options);
    
    $scope.loadService(options);
    
    $scope.loadUnit(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $scope.searchTxt = '';

    $scope.load();

  }
 
  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        date        : $scope.dateToday,

        startDate   : $scope.startDate,

        endDate     : $scope.endDate,

        position_id : $scope.position_id,

        office_id   : $scope.office_id

      });

    }else{

      $scope.load({

        date        : $scope.dateToday,

        startDate   : $scope.startDate,

        endDate     : $scope.endDate,

        position_id : $scope.position_id,

        office_id   : $scope.office_id

      });
    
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

  $scope.printOffice = function(){

    if($scope.conditionPrintOffice !== '' && $scope.conditionPrintOffice !== null){

      printTable(base + 'print/plantilla_office?print=1' + $scope.conditionPrintOffice);

    }else{

      printTable(base + 'print/plantilla_office?print=1');

    }

  } 

  $scope.printDivision = function(){

    if($scope.conditionPrintDivision !== '' && $scope.conditionPrintDivision !== null){

      printTable(base + 'print/plantilla_division?print=1' + $scope.conditionPrintDivision);

    }else{

      printTable(base + 'print/plantilla_division?print=1');

    }

  } 

  $scope.printSection = function(){

    if($scope.conditionPrintSection !== '' && $scope.conditionPrintSection !== null){

      printTable(base + 'print/plantilla_section?print=1' + $scope.conditionPrintSection);

    }else{

      printTable(base + 'print/plantilla_section?print=1');

    }

  } 

  $scope.printService = function(){

    if($scope.conditionPrintService !== '' && $scope.conditionPrintService !== null){

      printTable(base + 'print/plantilla_service?print=1' + $scope.conditionPrintService);

    }else{

      printTable(base + 'print/plantilla_service?print=1');

    }

  } 

  $scope.printUnit = function(){

    if($scope.conditionPrintUnit !== '' && $scope.conditionPrintUnit !== null){

      printTable(base + 'print/plantilla_unit?print=1' + $scope.conditionPrintUnit);

    }else{

      printTable(base + 'print/plantilla_unit?print=1');

    }

  } 
    
  // remove

  $scope.removeOffice = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        PlantillaOffice.remove({ id: data.id }, function(e) {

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

  $scope.removeDivision = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        PlantillaDivision.remove({ id: data.id }, function(e) {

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

  $scope.removeSection = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        PlantillaSection.remove({ id: data.id }, function(e) {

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

  $scope.removeService = function(data) {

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

  $scope.removeUnit = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name +' ?', function(c) {

      if (c) {

        PlantillaUnit.remove({ id: data.id }, function(e) {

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