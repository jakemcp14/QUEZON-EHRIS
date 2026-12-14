app.controller('OpcrIpcrController', function($scope, EmploymentClearance, OpcrIpcrRequest) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

     $scope.typeIdRequest = function(id) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type_id'] = id;


    $scope.load(options);

  }


  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    options['per_employee'] = 1;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;
        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.endorsed = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    options['per_employee'] = 1;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasEndorsed = e.data;

        $scope.conditionsPrintEndorsed = e.conditionsPrint;
        // paginator

        $scope.paginatorEndorsed  = e.paginator;

        $scope.pagesEndorsed = paginator($scope.paginatorEndorsed, 5);

      }

    });

  }

  $scope.approved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    options['per_employee'] = 1;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;
        // paginator

        $scope.paginatorApproved  = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.disapproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 3;

    options['per_employee'] = 1;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDisapproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved  = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.cancelled = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 4;

    options['per_employee'] = 1;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasCancelled = e.data;

        $scope.conditionsPrintCancelled = e.conditionsPrint;

        // paginator

        $scope.paginatorCancelled  = e.paginator;

        $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.pending(options);

    $scope.endorsed(options);

    $scope.approved(options);

    $scope.disapproved(options);

    $scope.cancelled(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searching = function(search,type = null) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){ 

      $scope.load({

        search: search,

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    } else{

      $scope.load({

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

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

    $scope.load({
    
      date : $scope.dateToday,
    
      startDate : $scope.startDate,
    
      endDate : $scope.endDate
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  // remove Leave

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.control_no + '?', function(b) {

      if (b) {

        OpcrIpcrRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });
    
  }
  
  $scope.print = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }
  
  $scope.printEndorsed = function(){

    if ($scope.conditionsPrintEndorsed !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrintEndorsed);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDisapproved !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrintDisapproved);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }
  
});

app.controller('OpcrIpcrAddController', function($scope, EmploymentClearance,Employee, Select, OpcrIpcrRequest) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  }); 

  $scope.data = {

    OpcrIpcrRequest : {},

    OpcrIpcrImage: []
    

  }

  Select.get({ code: 'opcr-ipcr-code' }, function(e) {
 
    $scope.data.OpcrIpcrRequest.control_no = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.OpcrIpcrRequest.employee_id = response.data.Employee.id;

      $scope.data.OpcrIpcrRequest.employee_name = response.data.Employee.full_name;

      $scope.data.OpcrIpcrRequest.employee_number = response.data.Employee.employeeNumber;

      $scope.data.OpcrIpcrRequest.contact = response.data.Employee.contact_no; 

      $scope.data.OpcrIpcrRequest.position_id = response.data.PlantillaPosition.id;

      $scope.data.OpcrIpcrRequest.position = response.data.PlantillaPosition.name;

      $scope.data.OpcrIpcrRequest.office_id = response.data.PlantillaOffice.id;

      $scope.data.OpcrIpcrRequest.office = response.data.PlantillaOffice.name;

    });

  });

   $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.OpcrIpcrImage.push({

        images  : $scope.files,

      });  

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'opcr-ipcr-code' }, function(e) {
     
        $scope.data.OpcrIpcrRequest.control_no = e.data;

        OpcrIpcrRequest.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/opcr-ipcr-request';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      });

    }  

  }

});

app.controller('OpcrIpcrViewController', function($scope, $routeParams, EmploymentClearance, Select, OpcrIpcrRequest) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    OpcrIpcrRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.print = function(id){
  
    printTable(base + 'print/employment_clearance_view/'+id);

  }

  $scope.printWithAmount = function(id){
  
    printTable(base + 'print/employment_certificate_view_with_amount/'+id);

  }

  $scope.load();  


  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        OpcrIpcrRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/employment-clearance";

          }

        });

      }

    });

  } 

});

app.controller('OpcrIpcrEditController', function($scope, $routeParams, EmploymentClearance,Employee, Select, OpcrIpcrRequest, OpcrIpcrImage, OpcrIpcrRemoveImage) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    OpcrIpcrRequest : {}

  }

  // load

  $scope.load = function() {

    OpcrIpcrRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.opcrIpcrImage = e.data.OpcrIpcrImage;


    });

  }

  $scope.load();

    $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.OpcrIpcrImage = [];

    angular.forEach(files, function(file, e){

      $scope.OpcrIpcrImage.push({

        images      : file.name,

        opcr_ipcr_request_id  : $scope.id,

        // url         : file.url,

        // _file       : file._file,

        // $$hashKey   : file.$$hashKey

      });

    });
    
    OpcrIpcrImage.save($scope.OpcrIpcrImage, function(e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text:  e.msg,

        });

        $('#edit-upload-image').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text:  e.msg,

        });

      }

    });

  }

  $scope.removeImage = function(index,image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function(b) {

      if (b) {

        OpcrIpcrRemoveImage.delete({ id: image.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      OpcrIpcrRequest.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/employment-clearance';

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

app.controller('AdminOpcrIpcrController', function($scope, EmploymentClearance, OpcrIpcrRequest) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

    $scope.typeIdRequest = function(id) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type_id'] = id;


    $scope.load(options);

  }

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;
        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.endorsed = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasEndorsed = e.data;

        $scope.conditionsPrintEndorsed = e.conditionsPrint;
        // paginator

        $scope.paginatorEndorsed  = e.paginator;

        $scope.pagesEndorsed = paginator($scope.paginatorEndorsed, 5);

      }

    });

  }

  $scope.approved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;
        // paginator

        $scope.paginatorApproved  = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.disapproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 3;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDisapproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved  = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.cancelled = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 4;

    OpcrIpcrRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datasCancelled = e.data;

        $scope.conditionsPrintCancelled = e.conditionsPrint;

        // paginator

        $scope.paginatorCancelled  = e.paginator;

        $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);

      }

    });

  }

  $scope.load = function(options) {

    $scope.pending(options);

    $scope.endorsed(options);

    $scope.approved(options);

    $scope.disapproved(options);

    $scope.cancelled(options);

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.searching = function(search,type = null) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){ 

      $scope.load({

        search: search,

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    } else{

      $scope.load({

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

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

    $scope.load({
    
      date : $scope.dateToday,
    
      startDate : $scope.startDate,
    
      endDate : $scope.endDate
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 

  // remove Leave

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.control_no + '?', function(b) {

      if (b) {

        OpcrIpcrRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });
    
  }
  
  $scope.print = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }
  
  $scope.printEndorsed = function(){

    if ($scope.conditionsPrintEndorsed !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrintEndorsed);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDisapproved !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrintDisapproved);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/employment_certificates?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/employment_certificates?print=1');

    }

  }

});

app.controller('AdminOpcrIpcrAddController', function($scope, EmploymentClearance,Employee, Select, OpcrIpcrRequest) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    OpcrIpcrRequest : {},


    OpcrIpcrImage: []


  };

  Select.get({ code: 'opcr-ipcr-code' }, function(e) {
 
    $scope.data.OpcrIpcrRequest.control_no = e.data;

  });

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeData = function(id) {

    $scope.data.OpcrIpcrRequest.employee_id = $scope.employee.id;

    $scope.data.OpcrIpcrRequest.employee_name = $scope.employee.name;

    $scope.data.OpcrIpcrRequest.employee_number = $scope.employee.code;

    Employee.get({ id: $scope.data.OpcrIpcrRequest.employee_id }, function(response) {

      $scope.data.OpcrIpcrRequest.contact = response.data.Employee.contact_no; 

      $scope.data.OpcrIpcrRequest.position_id = response.data.PlantillaPosition.id;

      $scope.data.OpcrIpcrRequest.position = response.data.PlantillaPosition.name;

      $scope.data.OpcrIpcrRequest.office_id = response.data.PlantillaOffice.id;

      $scope.data.OpcrIpcrRequest.office = response.data.PlantillaOffice.name;

    });

  }

   $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.OpcrIpcrImage.push({

        images  : $scope.files,

      });  

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.OpcrIpcrRequest.employee_id == undefined || $scope.data.OpcrIpcrRequest.employee_id == null || $scope.data.OpcrIpcrRequest.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {
      
      Select.get({ code: 'opcr-ipcr-code' }, function(e) {
     
        $scope.data.OpcrIpcrRequest.control_no = e.data;
  
        OpcrIpcrRequest.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/admin-opcr-ipcr-request';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      });

    }

  }

});

app.controller('AdminOpcrIpcrViewController', function($scope, OpcrIpcrRequest, EmploymentClearance, $routeParams,EmploymentClearanceSaveAmount,EmploymentClearanceEndorse, EmploymentClearanceApprove, EmploymentClearanceDisapprove, EmploymentClearanceCancel) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

    OpcrIpcrRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.saveAmount = function(){

    bootbox.confirm('Are you sure you want to save amount details?', function(e){

      if(e) {

        $scope.data.OpcrIpcrRequest.basic_salary = number_format($scope.data.OpcrIpcrRequest.basic_salary, 2, '.', '');

        $scope.data.OpcrIpcrRequest.pera = number_format($scope.data.OpcrIpcrRequest.pera, 2, '.', '');

        $scope.data.OpcrIpcrRequest.uniform_allowance = number_format($scope.data.OpcrIpcrRequest.uniform_allowance, 2, '.', '');

        $scope.data.OpcrIpcrRequest.mid_year_bonus = number_format($scope.data.OpcrIpcrRequest.mid_year_bonus, 2, '.', '');

        $scope.data.OpcrIpcrRequest.year_end_bonus = number_format($scope.data.OpcrIpcrRequest.year_end_bonus, 2, '.', '');

        $scope.data.OpcrIpcrRequest.cash_gift = number_format($scope.data.OpcrIpcrRequest.cash_gift, 2, '.', '');

        EmploymentClearanceSaveAmount.save({id:$scope.id}, $scope.data, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.endorse = function(data){

    bootbox.confirm('Are you sure you want to endorse request ' +  data.control_no + '?', function(e){

      if(e) {

        OpcrIpcrRequestEndorse.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = "#/admin-opcr-ipcr-request";

          }else{

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve request ' +  data.control_no + '?', function(e){

      if(e) {

        OpcrIpcrRequestApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = "#/admin-opcr-ipcr-request";

          }else{

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    });

  }

  $scope.cancel = function(data){  

    bootbox.confirm('Are you sure you want to cancel request ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            OpcrIpcrRequestCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Employment Clearance has been succesfully cancelled.'

                });

                $scope.load();

                window.location = "#/admin-opcr-ipcr-request";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove request ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            OpcrIpcrRequestDisapprove.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Employment Clearance has been succesfully disapproved.'

                });

                $scope.load();

                window.location = "#/admin-opcr-ipcr-request";

              }

            });

          }

        });

      }

    });

  }

  $scope.print = function(id){
  
    printTable(base + 'print/employment_clearance_view/'+id);

  }

  $scope.printWithAmount = function(id){
  
    printTable(base + 'print/employment_clearance_view/'+id);

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        OpcrIpcrRequest.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/admin-opcr-ipcr-request";

          }

        });

      }

    });

  } 

});

app.controller('AdminOpcrIpcrEditController', function($scope, EmploymentClearance,Employee, Select, $routeParams, Select, OpcrIpcrRequest, OpcrIpcrImage, OpcrIpcrRemoveImage) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    OpcrIpcrRequest : {},

    OpcrIpcrImage: []
    

  };

  $scope.load = function() {
 
    OpcrIpcrRequest.get({ id: $scope.id }, function(e) {
 
      $scope.data = e.data;
      
      $scope.opcrIpcrImage = e.data.OpcrIpcrImage;
 
    });
 
  }
 
  $scope.load();


    $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.OpcrIpcrImage = [];

    angular.forEach(files, function(file, e){

      $scope.OpcrIpcrImage.push({

        images      : file.name,

        opcr_ipcr_request_id  : $scope.id,

        // url         : file.url,

        // _file       : file._file,

        // $$hashKey   : file.$$hashKey

      });

    });
    
    OpcrIpcrImage.save($scope.OpcrIpcrImage, function(e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text:  e.msg,

        });

        $('#edit-upload-image').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text:  e.msg,

        });

      }

    });

  }

  $scope.removeImage = function(index,image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function(b) {

      if (b) {

        OpcrIpcrRemoveImage.delete({ id: image.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeData = function(id) {

    $scope.data.OpcrIpcrRequest.employee_id = $scope.employee.id;

    $scope.data.OpcrIpcrRequest.employee_name = $scope.employee.name;

    $scope.data.OpcrIpcrRequest.employee_number = $scope.employee.code;

    Employee.get({ id: $scope.data.OpcrIpcrRequest.employee_id }, function(response) {

      $scope.data.OpcrIpcrRequest.contact = response.data.Employee.contact_no; 

      $scope.data.OpcrIpcrRequest.position_id = response.data.PlantillaPosition.id;

      $scope.data.OpcrIpcrRequest.position = response.data.PlantillaPosition.name;

      $scope.data.OpcrIpcrRequest.office_id = response.data.PlantillaOffice.id;

      $scope.data.OpcrIpcrRequest.office = response.data.PlantillaOffice.name;

    });

  }
 
  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if($scope.data.OpcrIpcrRequest.employee_id == undefined || $scope.data.OpcrIpcrRequest.employee_id == null || $scope.data.OpcrIpcrRequest.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      OpcrIpcrRequest.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/admin-opcr-ipcr-request';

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
