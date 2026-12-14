app.controller('EmployeeMasterlistsController', function($scope,Select, EmployeeMasterlist) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    EmployeeMasterlist.query(options, function(e) {

      if (e.ok) {

        $scope.employees = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }
  
  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        position_id   : $scope.position_id

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        position_id   : $scope.position_id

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    if(search.position_id !== null && search.position_id !== '' && search.position_id !== undefined){

      $scope.position_id = search.position_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      office_id   : $scope.office_id

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/headcount?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/headcount');

    }

  }

  $scope.export = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/headcount_export?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/headcount_export');

    }

  }

});

app.controller('PersonnelListsController', function($scope,Select, PersonnelList) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });

  Select.get({code: 'divisions'}, function (e){

    $scope.divisions = e.data;

  });

  Select.get({ code: 'status' },function(e) {

    $scope.status = e.data;

  });

  Select.get({code: 'sections'}, function (e){

    $scope.sections = e.data;

  });

  Select.get({code: 'sections'}, function (e){

    $scope.sections = e.data;

  });

  Select.get({code: 'salary_grade'}, function (e){

    $scope.grades = e.data;

  });

  Select.get({code: 'plantilla-positions'}, function (e){

    $scope.positions = e.data;

  });

  $scope.getPosition = function(id){

    if($scope.positions.length > 0){

      $.each($scope.positions,function(i,val){

        if(id == val.id){

          $scope.search.office = null;

          $scope.search.division = null;

          $scope.search.section = null;

          $scope.position = null;

          $scope.search.grade = null;

          $scope.search.gender = null;

          $scope.position = val.value;

        }

      });

    }

  }

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PersonnelList.query(options, function(e) {

      if (e.ok) {

        $scope.personnels = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }
  
  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

    $scope.office = null;

    $scope.division = null;

    $scope.section = null;

    $scope.position = null;

    $scope.grade = null;

    $scope.gender = null;

  } 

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office = search.office;

    }

    if((search.division != '' || search.division != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.division = search.division;

    }

    if((search.section != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.section = search.section;

    }

    if((search.grade != '' || search.grade != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.grade = search.grade;

    }

    if((search.gender != '' || search.gender != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.gender = search.gender;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office         : $scope.office,

      division       : $scope.division,

      section        : $scope.section,

      position       : $scope.position,

      grade          : $scope.grade,

      gender         : $scope.gender
    
    });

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

      if(($scope.office != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&office='+ $scope.office;

      }else if(($scope.division != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&division='+ $scope.division;

      }else if(($scope.section != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&section='+ $scope.section;

      }else if(($scope.grade != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&grade='+ $scope.grade;

      }else if(($scope.gender != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&gender='+ $scope.gender;

      }else if(($scope.position != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&position='+ $scope.position;

      }

    }
    
    if (typeof $scope.strSearch !== 'undefined' && $scope.strSearch !== ''){

      printTable(base + 'print/personnel_lists?search=' + $scope.strSearch + date);

    }else{

      printTable(base + 'print/personnel_lists?print=1' + date);

    }

  }

  $scope.export = function(){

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

      if(($scope.office != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&office='+ $scope.office;

      }else if(($scope.division != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&division='+ $scope.division;

      }else if(($scope.section != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&section='+ $scope.section;

      }else if(($scope.grade != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&grade='+ $scope.grade;

      }else if(($scope.gender != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&gender='+ $scope.gender;

      }else if(($scope.position != null) && ($scope.search.filterBy == '' || $scope.search.filterBy == null)){

        date = '&position='+ $scope.position;

      }

    }
    
    if (typeof $scope.strSearch !== 'undefined' && $scope.strSearch !== ''){

      printTable(base + 'print/personnel_list_export?search=' + $scope.strSearch + date);

    }else{

      printTable(base + 'print/personnel_list_export?print=1' + date);

    }

  }

});

app.controller('RegularAppointmentController', function($scope,Select, RegularAppointment,AllAppointment) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });

  // load data

  $scope.main = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    RegularAppointment.query(options, function(e) {

      if (e.ok) {

        $scope.regulars = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }

  $scope.form2 = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    AllAppointment.query(options, function(e) {

      if (e.ok) {

        $scope.regulars_from2 = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.form2paginator = e.paginator;

        $scope.form2pages = paginator($scope.form2paginator, 5);   

      }

    });

  }

  $scope.load = function(options){

    $scope.main(options);

    $scope.form2(options);

  }

  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

    $scope.office = null;

    $scope.division = null;

    $scope.section = null;

    $scope.position = null;

    $scope.grade = null;

    $scope.gender = null;

  } 

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.main({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.main({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });
    
    }
  
  }

  $scope.searching = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.form2({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.form2({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office_id = search.office;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office_id      : $scope.office_id
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/regular_plantilla?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/regular_plantilla?print=1');

    }

  } 

  $scope.printForm2 = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/regular_plantilla_form2?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/regular_plantilla_form2?print=1');

    }

  }

});

app.controller('CasualAppointmentController', function($scope,Select, CasualAppointment) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });

  // load data

  $scope.casualD = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    CasualAppointment.query(options, function(e) {

      if (e.ok) {

        $scope.casual_d = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }

  $scope.casualF = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    CasualAppointment.query(options, function(e) {

      if (e.ok) {

        $scope.casual_f = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }
  
  $scope.load = function (options){

    $scope.casualD(options);

    $scope.casualF(options);

  }

  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

    $scope.office = null;

    $scope.division = null;

    $scope.section = null;

    $scope.position = null;

    $scope.grade = null;

    $scope.gender = null;

  } 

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office_id = search.office;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office_id      : $scope.office_id
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/casual_34_d?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/casual_34_d?print=1');

    }

  }

  $scope.printF = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/casual_34_f?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/casual_34_f?print=1');

    }

  }

});

app.controller('JoAppointmentController', function($scope,Select, JoAppointment) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    JoAppointment.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }

  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

    $scope.office = null;

    $scope.division = null;

    $scope.section = null;

    $scope.position = null;

    $scope.grade = null;

    $scope.gender = null;

  } 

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office_id = search.office;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office_id      : $scope.office_id
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/job_order_appointment?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/job_order_appointment?print=1');

    }

  }

});

app.controller('CosAppointmentController', function($scope,Select, CosAppointment) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    CosAppointment.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }

  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

    $scope.office = null;

    $scope.division = null;

    $scope.section = null;

    $scope.position = null;

    $scope.grade = null;

    $scope.gender = null;

  } 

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office_id = search.office;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office_id      : $scope.office_id
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/cos_appointment?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/cos_appointment?print=1');

    }

  }

});

app.controller('NosaController', function($scope,Select, Nosa) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $('.yearpicker').datepicker({

    format: "yyyy", 

    minViewMode: "years", 

    autoclose: true, 

    pickTime: false

  });

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Nosa.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }
  
  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    console.log(search);

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        year      : $scope.year,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        position_id   : $scope.position_id

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        year      : $scope.year,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        position_id   : $scope.position_id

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

    $scope.year = null;

    if (search.filterBy == 'today') {
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }else if (search.filterBy == 'year') {
    
      $scope.year = Date.parse(search.year).toString('yyyy');
    
    }

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    if(search.position_id !== null && search.position_id !== '' && search.position_id !== undefined){

      $scope.position_id = search.position_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      year        : $scope.year,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      office_id   : $scope.office_id

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/nosa?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/nosa');

    }

  }

  $scope.export = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/nosa_export?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/nosa_export');

    }

  }

});

app.controller('PlantillaTemplateController', function($scope,Select, PlantillaTemplate) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $('.yearpicker').datepicker({

    format: "yyyy", 

    minViewMode: "years", 

    autoclose: true, 

    pickTime: false

  });

  Select.get({ code: 'plantilla-positions' },function(e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PlantillaTemplate.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }
  
  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    console.log(search);

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        year      : $scope.year,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        position_id   : $scope.position_id

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        year      : $scope.year,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        position_id   : $scope.position_id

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

    $scope.year = null;

    if (search.filterBy == 'today') {
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');
    
      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');
    
    }else if (search.filterBy == 'year') {
    
      $scope.year = Date.parse(search.year).toString('yyyy');
    
    }

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    if(search.position_id !== null && search.position_id !== '' && search.position_id !== undefined){

      $scope.position_id = search.position_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      year        : $scope.year,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      office_id   : $scope.office_id

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/plantilla_template?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/plantilla_template');

    }

  }

  $scope.export = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/plantilla_template_export?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/plantilla_template_export');

    }

  }

});

app.controller('StepIncrementMonitoringController', function($scope,Select, StepIncrementMonitoring,StepIncrementMonitoringPer) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.sort = 'ASC';

  // load data

  $scope.masterlist = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    StepIncrementMonitoring.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }

  $scope.peryear = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    StepIncrementMonitoringPer.query(options, function(e) {

      if (e.ok) {

        $scope.datasPer = e.data; 

        $scope.printConditionPer = e.printCondition;     

        //paginator

        $scope.paginatorPer = e.paginator;

        $scope.pagesPer = paginator($scope.paginatorPer, 5);   

      }

    });

  }

  $scope.load = function(options){

    $scope.masterlist(options);

    $scope.peryear(options);

  }

  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.office_id = null;

    $scope.load();

  } 

  $scope.sorting = function(type = null){

    $scope.order = '';

    if(type == 1){

      $scope.order = 'ORDER BY name ' + $scope.sort;

    }else if(type == 2){

      $scope.order = 'ORDER BY PlantillaPersonnel.item_number ' + $scope.sort;

    }else if(type == 3){

      $scope.order = 'ORDER BY PlantillaPosition.name ' + $scope.sort;
      
    }else if(type == 4){

      $scope.order = 'ORDER BY PlantillaOffice.name ' + $scope.sort;
      
    }else if(type == 5){

      $scope.order = 'ORDER BY CAST(PlantillaPersonnel.salary_grade as DECIMAL) ' + $scope.sort;
      
    }else if(type == 6){

      $scope.order = 'ORDER BY CAST(PlantillaPersonnel.step as DECIMAL) ' + $scope.sort;
      
    }else if(type == 7){

      $scope.order = 'ORDER BY salary ' + $scope.sort;
      
    }else if(type == 8){

      $scope.order = 'ORDER BY Employee.dateHired ' + $scope.sort;
      
    }else if(type == 9){

      $scope.order = 'ORDER BY PlantillaPersonnel.date_promotion ' + $scope.sort;
      
    }else if(type == 10){

      $scope.order = 'ORDER BY CAST(PlantillaPersonnel.step as DECIMAL) ' + $scope.sort;
      
    }else if(type == 11){

      $scope.order = 'ORDER BY years ' + $scope.sort;
      
    }else if(type == 12){

      $scope.order = 'ORDER BY last_step_incrementt ' + $scope.sort;
      
    }else if(type == 13){

      $scope.order = 'ORDER BY due_date ' + $scope.sort;
      
    }else if(type == 14){

      $scope.order = 'ORDER BY CAST(due_step as DECIMAL) ' + $scope.sort;
      
    }

    $scope.load({

      search    : $scope.strSearch,

      date      : $scope.dateToday,

      startDate : $scope.startDate,

      endDate   : $scope.endDate,

      office_id : $scope.office_id,

      order     : $scope.order

    });

    if($scope.sort == 'ASC'){

      $scope.sort = 'DESC'

    }else{

      $scope.sort = 'ASC'

    }

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id : $scope.office_id

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id : $scope.office_id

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

    $scope.office_id = null;

    if (search.filterBy == 'today') {
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office_id = search.office;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office_id      : $scope.office_id
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/step_monitoring_masterlist?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/step_monitoring_masterlist?print=1');

    }

  } 

  $scope.printPer = function(){

    if ($scope.printConditionPer !== '') {

      printTable(base + 'print/step_monitoring_per?print=1' + $scope.printConditionPer);

    }else{

      printTable(base + 'print/step_monitoring_per?print=1');

    }

  }

});

app.controller('JobOrderMonitoringController', function($scope,Select, JobOrderMonitoring) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    JobOrderMonitoring.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data; 

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }

  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

    $scope.office = null;

    $scope.division = null;

    $scope.section = null;

    $scope.position = null;

    $scope.grade = null;

    $scope.gender = null;

  } 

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office_id = search.office;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office_id      : $scope.office_id
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/job_order_monitoring?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/job_order_monitoring?print=1');

    }

  }

});

app.controller('PayRegisterController', function($scope,Select, PayRegister) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PayRegister.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data; 

        $scope.total = e.total;

        $scope.printCondition = e.printCondition;     
        
      }

    });

  }

  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

    $scope.office = null;

    $scope.division = null;

    $scope.section = null;

    $scope.position = null;

    $scope.grade = null;

    $scope.gender = null;

  } 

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office_id = search.office;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office_id      : $scope.office_id
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.export = function() {

    bootbox.confirm('Are you sure you want to export pay register?', function(b) {

      if (b) {
    
        if ($scope.printCondition !== '') {

          printTable(base + 'print/pay_register?print=1' + $scope.printCondition);

        }else{

          printTable(base + 'print/pay_register?print=1');

        }

      }

    });

  }

});


app.controller('AttendanceReportController', function($scope, Select, AttendanceReport) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
    format: 'mm/dd/yyyy',
    autoclose: true,
    todayHighlight: true
  });

  Select.get({ code: 'plantilla-positions' }, function(e) {
    $scope.positions = e.data;
  });

  Select.get({ code: 'offices' }, function(e) {
    $scope.offices = e.data;
  });

  $scope.load = function(options) {
    options = typeof options !== 'undefined' ? options : {};

    AttendanceReport.query(options, function(e) {
      if (e.ok) {
        $scope.employees = e.data;
        $scope.printCondition = e.printCondition;
        $scope.paginator = e.paginator;
        $scope.pages = paginator($scope.paginator, 5);
      }
    });
  };

  $scope.load();

  $scope.reload = function(options) {
    $scope.search = {};
    $scope.advanceSearch = false;
    $scope.position_id = null;
    $scope.office_id = null;
    $scope.strSearch = '';
    $scope.load();
  };

  $scope.searchy = function(search) {
    search = typeof search !== 'undefined' ? search : '';
    $scope.searchTxts = search;

    if (search.length > 0) {
      $scope.load({
        search: search,
        date: $scope.dateToday,
        startDate: $scope.startDate,
        endDate: $scope.endDate,
        office_id: $scope.office_id,
        position_id: $scope.position_id
      });
    } else {
      $scope.load({
        date: $scope.dateToday,
        startDate: $scope.startDate,
        endDate: $scope.endDate,
        office_id: $scope.office_id,
        position_id: $scope.position_id
      });
    }
  };

  $scope.advanceSearch = false;

  $scope.advance_search = function() {
    $scope.search = {};
    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({ format: 'MM', autoclose: true, minViewMode: 'months', maxViewMode: 'months' });
    $('.input-daterange').datepicker({ format: 'mm/dd/yyyy' });

    $('#advance-search-modal').modal('show');
  };

  $scope.searchFilter = function(search) {
    $scope.filter = false;
    $scope.advanceSearch = true;
    $scope.searchTxt = '';
    $scope.dateToday = null;
    $scope.startDate = null;
    $scope.endDate = null;

    if (search.filterBy == 'today') {
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
    } else if (search.filterBy == 'date') {
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
    } else if (search.filterBy == 'month') {
      var date = $('.monthpicker').datepicker('getDate');
      var year = date.getFullYear();
      var month = date.getMonth() + 1;
      var lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    } else if (search.filterBy == 'this-month') {
      var date = new Date();
      var year = date.getFullYear();
      var month = date.getMonth() + 1;
      var lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    } else if (search.filterBy == 'custom-range') {
      $scope.startDate = search.startDate;
      $scope.endDate = search.endDate;
    }

    if (search.office_id !== null && search.office_id !== '' && search.office_id !== undefined) {
      $scope.office_id = search.office_id;
    }

    if (search.position_id !== null && search.position_id !== '' && search.position_id !== undefined) {
      $scope.position_id = search.position_id;
    }

    $scope.load({
      date: $scope.dateToday,
      startDate: $scope.startDate,
      endDate: $scope.endDate,
      position_id: $scope.position_id,
      office_id: $scope.office_id
    });

    $scope.conditions = {
      date: $scope.dateToday,
      startDate: $scope.startDate,
      endDate: $scope.endDate,
      position_id: $scope.position_id,
      office_id: $scope.office_id
    };

    $('#advance-search-modal').modal('hide');
  };

  $scope.print = function() {
    if ($scope.printCondition !== '') {
      printTable(base + 'print/attendance_report?print=1' + $scope.printCondition);
    } else {
      printTable(base + 'print/attendance_report?print=1');
    }
  };

  $scope.export = function() {
    bootbox.confirm('Are you sure you want to export attendance report?', function(b) {
      if (b) {
        if ($scope.printCondition !== '') {
          printTable(base + 'print/attendance_report_export?print=1' + $scope.printCondition);
        } else {
          printTable(base + 'print/attendance_report_export?print=1');
        }
      }
    });
  };

});
app.controller('RegularAppointmentController', function($scope, Select, RegularAppointment, AllAppointment) {


  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({code: 'offices'}, function (e){

    $scope.offices = e.data;

  });

  // Function to group employees by position
  function groupByPosition(data) {
    var grouped = [];
    var positionMap = {};

    angular.forEach(data, function(employee) {
      var key = employee.item_number + '_' + employee.position_name;

      if (!positionMap[key]) {
        // Create new position group
        positionMap[key] = {
          item_number: employee.item_number,
          position_name: employee.position_name,
          position_title: employee.position_name,
          authorized: employee.authorized,
          actual: employee.actual,
          salary_grade: employee.position_salaryGrade ? employee.position_salaryGrade.split(' - ')[1] : '',
          step: employee.step,
          area_code: employee.code,
          area_type: employee.type,
          area_pel: employee.attribution,
          area_type2: employee.type,
          area_level: employee.level,
          level: employee.level,
          employees: []
        };
        grouped.push(positionMap[key]);
      }

      // Add employee to position group
      positionMap[key].employees.push({
        lastName: employee.lastName,
        firstName: employee.firstName,
        middle_initial: employee.middleName,
        suffix: employee.extension,
        birth_date: employee.birth_date,
        date_appointment: employee.date_appointment,
        date_promotion: employee.date_promotion,
        status: employee.status
      });
    });

    return grouped;
  }

  // load data

  $scope.main = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    RegularAppointment.query(options, function(e) {

      if (e.ok) {

        // Group employees by position
        $scope.regulars = groupByPosition(e.data);

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }

  $scope.form2 = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    AllAppointment.query(options, function(e) {

      if (e.ok) {

        // Group employees by position
        $scope.regulars_from2 = groupByPosition(e.data);

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.form2paginator = e.paginator;

        $scope.form2pages = paginator($scope.form2paginator, 5);   

      }

    });

  }

  $scope.load = function(options){

    $scope.main(options);

    $scope.form2(options);

  }

  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

    $scope.office = null;

    $scope.division = null;

    $scope.section = null;

    $scope.position = null;

    $scope.grade = null;

    $scope.gender = null;

  } 

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.main({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.main({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });
    
    }
  
  }

  $scope.searching = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.form2({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.form2({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if((search.office != '' || search.office != null) && (search.filterBy == '' || search.filterBy == null)){

      $scope.office_id = search.office;

    }

    $scope.load({
     
      date           : $scope.dateToday,
     
      startDate      : $scope.startDate,
     
      endDate        : $scope.endDate,
     
      office_id      : $scope.office_id
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/regular_plantilla?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/regular_plantilla?print=1');

    }

  } 

  $scope.printForm2 = function(){

    if ($scope.printCondition !== '') {

      printTable(base + 'print/regular_plantilla_form2?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/regular_plantilla_form2?print=1');

    }

  }

});
app.controller('MonthlyAttendanceReportController', function($scope,Select, MonthlyAttendanceReport) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'status' },function(e) {

    $scope.status = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    MonthlyAttendanceReport.query(options, function(e) {

      if (e.ok) {

        $scope.employees = e.data; 

        console.log($scope.employees);

        $scope.first_half = e.first_half;

        $scope.second_half = e.second_half;

        $scope.currentMonth = e.currentMonth;

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }
  
  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.employee_type_id = null;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        employee_type_id   : $scope.employee_type_id,

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        employee_type_id   : $scope.employee_type_id,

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if(search.employee_type_id !== null && search.employee_type_id !== '' && search.employee_type_id !== undefined){

      $scope.employee_type_id = search.employee_type_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      employee_type_id   : $scope.employee_type_id

    });

    $scope.conditions = {

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      employee_type_id   : $scope.employee_type_id

    };

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.print = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/monthly_attendance_report?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/monthly_attendance_report');

    }

  }

});

app.controller('MonthlyLeaveCreditsAccrualController', function($scope,Select, MonthlyLeaveCreditsAccrual) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'status' },function(e) {

    $scope.status = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  // load data

  $scope.vl = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 'vl';

    MonthlyLeaveCreditsAccrual.query(options, function(e) {

      if (e.ok) {

        $scope.dataVL = e.data; 

        $scope.totalVl = e.totalVl;

        $scope.currentMonth = e.currentMonth;

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);    

      }

    });

  }

  $scope.sl = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 'sl';

    MonthlyLeaveCreditsAccrual.query(options, function(e) {

      if (e.ok) {

        $scope.dataSL = e.data; 

        $scope.totalSl = e.totalSl;

        $scope.currentMonth = e.currentMonth;

        $scope.printCondition = e.printCondition;     

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

      }

    });

  }

  $scope.load = function(options){

    $scope.vl(options);

    $scope.sl(options);

  }
  
  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.employee_type_id = null;

    $scope.office_id = null;

    $scope.strSearch = '';

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.load();

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        employee_type_id   : $scope.employee_type_id,

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        employee_type_id   : $scope.employee_type_id,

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if(search.employee_type_id !== null && search.employee_type_id !== '' && search.employee_type_id !== undefined){

      $scope.employee_type_id = search.employee_type_id;

    }

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      employee_type_id   : $scope.employee_type_id,

      office_id   : $scope.office_id

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.printVl = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/monthly_leave_credit_accrual_vl?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/monthly_leave_credit_accrual_vl');

    }

  }

  $scope.printSl = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/monthly_leave_credit_accrual_sl?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/monthly_leave_credit_accrual_sl');

    }

  }

});

app.controller('EmployeeDemographicsController', function($scope, Select, EmployeeDemographics ) {

  $scope.report = null;
  $scope.error = null;
  $scope.filters = { status_id: null, employee_type: null };
  $scope.employeeTypes = [];
  $scope.pieSlices = [];
  $scope.pieRenderVersion = 0;

  // dropdowns

  Select.get({ code: 'status' }, function(e) {
    $scope.status = e.data;
  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ? options : {};

    $scope.error = null;

    EmployeeDemographics.query(options, function(e) {

      if (!e.ok || !e.data) {
        $scope.error = 'Employee demographics could not be loaded.';
        return;
      }

      $scope.report = e.data;
      $scope.employeeTypes = e.data.employeeTypes || [];
      $scope.pieRenderVersion++;
      $scope.buildPieSlices(e.data);

    }, function() {
      $scope.error = 'Employee demographics could not be loaded.';
    });

  };

  $scope.load();

  $scope.searchy = function() {

    $scope.load({
      status_id        : $scope.filters.status_id,
      employee_type    : $scope.filters.employee_type
    });

  };

  $scope.reload = function() {

    $scope.filters = { status_id: null, employee_type: null };

    $scope.load();

  };

  $scope.percent = function(value) {

    var total = Number($scope.report && $scope.report.total);
    var count = Number(value);

    if (!isFinite(total) || total <= 0 || !isFinite(count)) return '0.00';

    return ((count / total) * 100).toFixed(2);

  };

  $scope.buildPieSlices = function(report) {

    var total = Number(report.total);
    if (!isFinite(total) || total <= 0) total = 0;

    var slices = [
      { key: 'male', label: 'Male', value: Number(report.male) },
      { key: 'female', label: 'Female', value: Number(report.female) },
      { key: 'other', label: 'Other / Not Recorded', value: Number(report.other) }
    ];
    var startAngle = -90;

    for (var i = 0; i < slices.length; i++) {
      var value = slices[i].value;
      if (!isFinite(value) || value < 0) value = 0;

      slices[i].value = value;
      slices[i].renderKey = $scope.pieRenderVersion + '-' + slices[i].key;
      slices[i].percent = total > 0 ? ((value / total) * 100).toFixed(2) : '0.00';

      var endAngle = total > 0 ? startAngle + (value / total) * 360 : startAngle;
      slices[i].path = value > 0 && total > 0
        ? $scope.pieSectorPath(startAngle, endAngle)
        : '';
      startAngle = endAngle;
    }

    $scope.pieSlices = slices;

  };

  $scope.pieSectorPath = function(startAngle, endAngle) {

    var span = endAngle - startAngle;
    if (span >= 359.999) {
      return 'M 100 100 L 100 10 A 90 90 0 1 1 100 190 A 90 90 0 1 1 100 10 Z';
    }

    var startRadians = startAngle * Math.PI / 180;
    var endRadians = endAngle * Math.PI / 180;
    var startX = 100 + 90 * Math.cos(startRadians);
    var startY = 100 + 90 * Math.sin(startRadians);
    var endX = 100 + 90 * Math.cos(endRadians);
    var endY = 100 + 90 * Math.sin(endRadians);
    var largeArc = span > 180 ? 1 : 0;

    return 'M 100 100 L ' + startX + ' ' + startY +
      ' A 90 90 0 ' + largeArc + ' 1 ' + endX + ' ' + endY + ' Z';

  };
    //print

  $scope.print = function () {

    var query = '?print=1';
    var statusId = $scope.filters.status_id;
    var employeeType = $scope.filters.employee_type;

    if (statusId !== null && statusId !== '') {
      query += '&status_id=' + encodeURIComponent(statusId);
    }

    if (employeeType !== null && employeeType !== '') {
      query += '&employee_type=' + encodeURIComponent(employeeType);
    }

    printTable(base + 'print/employee_demographic/' + query);

  }
  //export
  $scope.export = function() {
    var query = [];
    var statusId = $scope.filters.status_id;
    var employeeType = $scope.filters.employee_type;

    if (statusId !== null && statusId !== '') {
      query.push('status_id=' + encodeURIComponent(statusId));
    }

    if (employeeType !== null && employeeType !== '') {
      query.push('employee_type=' + encodeURIComponent(employeeType));
    }

    window.location.href = base + 'print/export_employee_demographic' +
      (query.length ? '?' + query.join('&') : '');
  };

  $scope.filterLabel = function(list, id) {

    if (!id || !list) return 'All';

    for (var i = 0; i < list.length; i++) {
      if (list[i].id == id) return list[i].name;
    }

    return 'All';

  };

});

app.controller('SalariesTaxController', function($scope,Select, SalariesTax,SalariesTaxSave) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'status' },function(e) {

    $scope.status = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  // load data

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    SalariesTax.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data; 

        $scope.months = e.months;

        $scope.periods = e.period;

        $scope.year = e.year;

        //paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);   

        $scope.printCondition = e.printCondition;     

      }

    });

  }
  
  $scope.load(); 

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $scope.employee_type_id = null;

    $scope.office_id = null;

    $scope.strSearch = '';

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.load();

  }

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        employee_type_id   : $scope.employee_type_id,

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate,

        office_id   : $scope.office_id,

        employee_type_id   : $scope.employee_type_id,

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
    
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }

    if(search.employee_type_id !== null && search.employee_type_id !== '' && search.employee_type_id !== undefined){

      $scope.employee_type_id = search.employee_type_id;

    }

    if(search.office_id !== null && search.office_id !== '' && search.office_id !== undefined){

      $scope.office_id = search.office_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      position_id : $scope.position_id,

      employee_type_id   : $scope.employee_type_id,

      office_id   : $scope.office_id

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.updateValue = function(data,index){ 

    bootbox.confirm('Are you sure you want to save this record of '+ data.name +'?', function(res){

      if(res) {

        $scope.convert(index);

        $scope.compute(index);

        SalariesTaxSave.save(data , function(e) {

          if (e.ok) {

            $.gritter.add({

              title : 'Successful!',

              text : e.msg

            });

            $scope.load();

          }else {

            $.gritter.add({

              title : 'Warning!',

              text : e.msg

            });

          }

        });

      }

    });

  }

  $scope.convert = function(index){

    for (var i = 0; i <= 4; i++) {

      $scope.datas[index].sub[i].SalaryTaxSub.jan_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.jan_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.jan_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.jan_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.feb_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.feb_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.feb_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.feb_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.mar_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.mar_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.mar_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.mar_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.apr_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.apr_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.apr_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.apr_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.may_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.may_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.may_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.may_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.jun_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.jun_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.jun_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.jun_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.jul_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.jul_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.jul_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.jul_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.aug_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.aug_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.aug_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.aug_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.sep_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.sep_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.sep_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.sep_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.oct_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.oct_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.oct_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.oct_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.nov_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.nov_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.nov_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.nov_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.dec_first = number_format($scope.datas[index].sub[i].SalaryTaxSub.dec_first, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.dec_second = number_format($scope.datas[index].sub[i].SalaryTaxSub.dec_second, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.loyalty_award = number_format($scope.datas[index].sub[i].SalaryTaxSub.loyalty_award, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.month_13th_14th = number_format($scope.datas[index].sub[i].SalaryTaxSub.month_13th_14th, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.monetized_vl = number_format($scope.datas[index].sub[i].SalaryTaxSub.monetized_vl, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.retro = number_format($scope.datas[index].sub[i].SalaryTaxSub.retro, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.cpcs = number_format($scope.datas[index].sub[i].SalaryTaxSub.cpcs, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.honoraria = number_format($scope.datas[index].sub[i].SalaryTaxSub.honoraria, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.income_previous_employer = number_format($scope.datas[index].sub[i].SalaryTaxSub.income_previous_employer, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.loyalty_token = number_format($scope.datas[index].sub[i].SalaryTaxSub.loyalty_token, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.pbb_2 = number_format($scope.datas[index].sub[i].SalaryTaxSub.pbb_2, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.month_13th = number_format($scope.datas[index].sub[i].SalaryTaxSub.month_13th, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.month_14th = number_format($scope.datas[index].sub[i].SalaryTaxSub.month_14th, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.hazard_pay = number_format($scope.datas[index].sub[i].SalaryTaxSub.hazard_pay, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.pei = number_format($scope.datas[index].sub[i].SalaryTaxSub.pei, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.sri = number_format($scope.datas[index].sub[i].SalaryTaxSub.sri, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.honoraria_2 = number_format($scope.datas[index].sub[i].SalaryTaxSub.honoraria_2, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.cash_gift = number_format($scope.datas[index].sub[i].SalaryTaxSub.cash_gift, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.non_taxable_ceiling = number_format($scope.datas[index].sub[i].SalaryTaxSub.non_taxable_ceiling, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.monetized_vl_sl_2 = number_format($scope.datas[index].sub[i].SalaryTaxSub.monetized_vl_sl_2, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.uniform_allowance = number_format($scope.datas[index].sub[i].SalaryTaxSub.uniform_allowance, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.loyalty_award_2 = number_format($scope.datas[index].sub[i].SalaryTaxSub.loyalty_award_2, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.anniverssary = number_format($scope.datas[index].sub[i].SalaryTaxSub.anniverssary, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.pera = number_format($scope.datas[index].sub[i].SalaryTaxSub.pera, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.personal_exemption = number_format($scope.datas[index].sub[i].SalaryTaxSub.personal_exemption, 2, '.', '');

      $scope.datas[index].sub[i].SalaryTaxSub.tax_due = number_format($scope.datas[index].sub[i].SalaryTaxSub.tax_due, 2, '.', '');

    }

  }

  $scope.compute = function(index){

    for (var i = 0; i <= 4; i++) {

      jan_to_nov = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.jan_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.jan_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.feb_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.feb_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.mar_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.mar_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.apr_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.apr_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.may_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.may_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.jun_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.jun_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.jul_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.jul_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.aug_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.aug_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.sep_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.sep_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.oct_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.oct_second) +

                parseFloat($scope.datas[index].sub[i].SalaryTaxSub.nov_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.nov_second);

      all_earnings = jan_to_nov + (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.loyalty_award) || 0) + 

                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.month_13th_14th) || 0) +

                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.monetized_vl) || 0) + 

                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.retro) || 0) +

                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.cpcs) || 0) + 

                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.honoraria) || 0) +
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.hazard_pay) || 0) + 
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.pei) || 0) +
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.sri) || 0) + 
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.honoraria_2) || 0) +
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.cash_gift) || 0) + 
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.monetized_vl_sl) || 0) +
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.monetized_vl_sl_2) || 0) + 
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.loyalty_token) || 0) +
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.pbb) || 0) + 
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.pbb_2) || 0) +
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.month_13th) || 0) + 
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.month_14th) || 0) +
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.uniform_allowance) || 0) + 
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.loyalty_award_2) || 0) +
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.anniverssary) || 0) + 
                                  
                                  (parseFloat($scope.datas[index].sub[i].SalaryTaxSub.pera) || 0);
    

      $scope.datas[index].sub[i].SalaryTaxSub.tax_held_jan_nov = parseFloat(jan_to_nov) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.loyalty_award) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.month_13th_14th) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.monetized_vl) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.retro) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.cpcs) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.honoraria);

      $scope.datas[index].sub[i].SalaryTaxSub.withholding_tax_basis = parseFloat(all_earnings);

      $scope.datas[index].sub[i].SalaryTaxSub.taxable_rate_base = calculateTaxableRateBase(all_earnings);
      
      function calculateTaxableRateBase(all_earnings) {

        let taxable_rate_base = 0;

        const non_taxable_limit = Math.min($scope.datas[index].sub[i].SalaryTaxSub.total_non_taxable_benefits, 90000);

        let taxable_income = all_earnings - non_taxable_limit; 

        if (taxable_income <= 250000) {

            taxable_rate_base = 0; // None

        } else if (taxable_income > 250000 && taxable_income <= 400000) {

            taxable_rate_base = (taxable_income - 250000) * 0.15; // 15% of excess over 250,000

        } else if (taxable_income > 400000 && taxable_income <= 800000) {

            taxable_rate_base = 22500 + (taxable_income - 400000) * 0.20; // 22,500 + 20% of excess over 400,000

        } else if (taxable_income > 800000 && taxable_income <= 2000000) {

            taxable_rate_base = 102500 + (taxable_income - 800000) * 0.25; // 102,500 + 25% of excess over 800,000

        } else if (taxable_income > 2000000 && taxable_income <= 8000000) {

            taxable_rate_base = 402500 + (taxable_income - 2000000) * 0.30; // 402,500 + 30% of excess over 2,000,000

        } else if (taxable_income > 8000000) {

            taxable_rate_base = 2202500 + (taxable_income - 8000000) * 0.35; // 2,202,500 + 35% of excess over 8,000,000

        }
    
        return taxable_rate_base;

    }
      
      $scope.datas[index].sub[i].SalaryTaxSub.tax_held_dec = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.dec_first) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.dec_second) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.pbb);

      $scope.datas[index].sub[i].SalaryTaxSub.tax_held_as_of = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.tax_held_jan_nov) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.tax_held_dec);

      $scope.datas[index].sub[i].SalaryTaxSub.tax_held_for_year = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.tax_held_as_of) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.income_previous_employer);

      $scope.datas[index].sub[i].SalaryTaxSub.total_taxable_benefits = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.loyalty_token) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.pbb_2) +

                                                                       parseFloat($scope.datas[index].sub[i].SalaryTaxSub.month_13th) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.month_14th) +

                                                                       parseFloat($scope.datas[index].sub[i].SalaryTaxSub.hazard_pay) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.pei) +

                                                                       parseFloat($scope.datas[index].sub[i].SalaryTaxSub.sri) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.honoraria_2) +

                                                                       parseFloat($scope.datas[index].sub[i].SalaryTaxSub.cash_gift);

      $scope.datas[index].sub[i].SalaryTaxSub.net_taxable_benefits = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.total_taxable_benefits) - parseFloat($scope.datas[index].sub[i].SalaryTaxSub.non_taxable_ceiling);

      $scope.datas[index].sub[i].SalaryTaxSub.total_non_taxable_benefits = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.monetized_vl_sl_2) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.uniform_allowance) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.loyalty_award_2) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.anniverssary) + parseFloat($scope.datas[index].sub[i].SalaryTaxSub.pera);

      $scope.datas[index].sub[i].SalaryTaxSub.total_taxable_salary_benefits = $scope.datas[index].sub[i].SalaryTaxSub.tax_held_for_year;

      if(i == 0 || i == 1){

        $scope.datas[index].sub[i].SalaryTaxSub.net_taxable = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.total_taxable_salary_benefits) - parseFloat($scope.datas[index].sub[i].SalaryTaxSub.personal_exemption);

      }

      if(i == 1){

        $scope.datas[index].sub[i].SalaryTaxSub.tax_still_due = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.tax_due) - parseFloat($scope.datas[index].sub[i].SalaryTaxSub.net_taxable);

        $scope.datas[index].sub[i].SalaryTaxSub.tax = parseFloat($scope.datas[index].sub[i].SalaryTaxSub.tax_still_due) / 7;

      }

    }

  }

  $scope.printVl = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/monthly_leave_credit_accrual_vl?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/monthly_leave_credit_accrual_vl');

    }

  }

  $scope.printSl = function(){

    if ($scope.printCondition !== ''){

      printTable(base + 'print/monthly_leave_credit_accrual_sl?print=1' + $scope.printCondition);

    }else{

      printTable(base + 'print/monthly_leave_credit_accrual_sl');

    }

  }

});