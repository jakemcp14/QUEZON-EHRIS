app.controller('EmploymentCertificateController', function($scope, EmploymentCertificate) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    options['per_employee'] = 1;

    EmploymentCertificate.query(options, function(e) {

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

    EmploymentCertificate.query(options, function(e) {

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

    EmploymentCertificate.query(options, function(e) {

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

    EmploymentCertificate.query(options, function(e) {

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

    EmploymentCertificate.query(options, function(e) {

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

        EmploymentCertificate.remove({ id: data.id }, function(e) {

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

app.controller('EmploymentCertificateAddController', function($scope, EmploymentCertificate,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    EmploymentCertificate : {}

  }

  Select.get({ code: 'employment-certificate-code' }, function(e) {
 
    $scope.data.EmploymentCertificate.control_no = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.EmploymentCertificate.employee_id = response.data.Employee.id;

      $scope.data.EmploymentCertificate.employee_name = response.data.Employee.full_name;

      $scope.data.EmploymentCertificate.employee_number = response.data.Employee.employeeNumber;

      $scope.data.EmploymentCertificate.contact = response.data.Employee.contact_no; 

      $scope.data.EmploymentCertificate.position_id = response.data.PlantillaPosition.id;

      $scope.data.EmploymentCertificate.position = response.data.PlantillaPosition.name;

      $scope.data.EmploymentCertificate.office_id = response.data.PlantillaOffice.id;

      $scope.data.EmploymentCertificate.office = response.data.PlantillaOffice.name;

    });

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'employment-certificate-code' }, function(e) {
     
        $scope.data.EmploymentCertificate.control_no = e.data;

        EmploymentCertificate.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/employment-certificate';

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

app.controller('EmploymentCertificateViewController', function($scope, $routeParams, EmploymentCertificate, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    EmploymentCertificate.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.print = function(id){
  
    printTable(base + 'print/employment_certificate_view/'+id);

  }

  $scope.printWithAmount = function(id){
  
    printTable(base + 'print/employment_certificate_view_with_amount/'+id);

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        EmploymentCertificate.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/employment-certificate";

          }

        });

      }

    });

  } 

});

app.controller('EmploymentCertificateEditController', function($scope, $routeParams, EmploymentCertificate,Employee, Select) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    EmploymentCertificate : {}

  }

  // load

  $scope.load = function() {

    EmploymentCertificate.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      EmploymentCertificate.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/employment-certificate';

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

app.controller('AdminEmploymentCertificateController', function($scope, EmploymentCertificate) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    EmploymentCertificate.query(options, function(e) {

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

    EmploymentCertificate.query(options, function(e) {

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

    EmploymentCertificate.query(options, function(e) {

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

    EmploymentCertificate.query(options, function(e) {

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

    EmploymentCertificate.query(options, function(e) {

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

        EmploymentCertificate.remove({ id: data.id }, function(e) {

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

app.controller('AdminEmploymentCertificateAddController', function($scope, EmploymentCertificate,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    EmploymentCertificate : {}

  };

  Select.get({ code: 'employment-certificate-code' }, function(e) {
 
    $scope.data.EmploymentCertificate.control_no = e.data;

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

    $scope.data.EmploymentCertificate.employee_id = $scope.employee.id;

    $scope.data.EmploymentCertificate.employee_name = $scope.employee.name;

    $scope.data.EmploymentCertificate.employee_number = $scope.employee.code;

    Employee.get({ id: $scope.data.EmploymentCertificate.employee_id }, function(response) {

      $scope.data.EmploymentCertificate.contact = response.data.Employee.contact_no; 

      $scope.data.EmploymentCertificate.position_id = response.data.PlantillaPosition.id;

      $scope.data.EmploymentCertificate.position = response.data.PlantillaPosition.name;

      $scope.data.EmploymentCertificate.office_id = response.data.PlantillaOffice.id;

      $scope.data.EmploymentCertificate.office = response.data.PlantillaOffice.name;

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.EmploymentCertificate.employee_id == undefined || $scope.data.EmploymentCertificate.employee_id == null || $scope.data.EmploymentCertificate.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {
      
      Select.get({ code: 'employment-certificate-code' }, function(e) {
     
        $scope.data.EmploymentCertificate.control_no = e.data;
  
        EmploymentCertificate.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/admin-employment-certificate';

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

app.controller('AdminEmploymentCertificateViewController', function($scope, EmploymentCertificate, $routeParams,EmploymentCertificateSaveAmount,EmploymentCertificateEndorse, EmploymentCertificateApprove, EmploymentCertificateDisapprove, EmploymentCertificateCancel) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

    EmploymentCertificate.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.saveAmount = function(){

    bootbox.confirm('Are you sure you want to save amount details?', function(e){

      if(e) {

        $scope.data.EmploymentCertificate.basic_salary = number_format($scope.data.EmploymentCertificate.basic_salary, 2, '.', '');

        $scope.data.EmploymentCertificate.pera = number_format($scope.data.EmploymentCertificate.pera, 2, '.', '');

        $scope.data.EmploymentCertificate.uniform_allowance = number_format($scope.data.EmploymentCertificate.uniform_allowance, 2, '.', '');

        $scope.data.EmploymentCertificate.mid_year_bonus = number_format($scope.data.EmploymentCertificate.mid_year_bonus, 2, '.', '');

        $scope.data.EmploymentCertificate.year_end_bonus = number_format($scope.data.EmploymentCertificate.year_end_bonus, 2, '.', '');

        $scope.data.EmploymentCertificate.cash_gift = number_format($scope.data.EmploymentCertificate.cash_gift, 2, '.', '');

        EmploymentCertificateSaveAmount.save({id:$scope.id}, $scope.data, function(e){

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

        EmploymentCertificateEndorse.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = "#/admin-employment-certificate";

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

        EmploymentCertificateApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = "#/admin-employment-certificate";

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

            EmploymentCertificateCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Employment Certificate has been succesfully cancelled.'

                });

                $scope.load();

                window.location = "#/admin-employment-certificate";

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

            EmploymentCertificateDisapprove.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Employment Certificate has been succesfully disapproved.'

                });

                $scope.load();

                window.location = "#/admin-employment-certificate";

              }

            });

          }

        });

      }

    });

  }

  $scope.print = function(id){
  
    printTable(base + 'print/employment_certificate_view/'+id);

  }

  $scope.printWithAmount = function(id){
  
    printTable(base + 'print/employment_certificate_view_with_amount/'+id);

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        LeaveApplication.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/admin-employment-certificate";

          }

        });

      }

    });

  } 

});

app.controller('AdminEmploymentCertificateEditController', function($scope, EmploymentCertificate,Employee, Select, $routeParams, Select) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $scope.data = {

    EmploymentCertificate : {}

  };

  $scope.load = function() {
 
    EmploymentCertificate.get({ id: $scope.id }, function(e) {
 
      $scope.data = e.data;
 
    });
 
  }
 
  $scope.load();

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

    $scope.data.EmploymentCertificate.employee_id = $scope.employee.id;

    $scope.data.EmploymentCertificate.employee_name = $scope.employee.name;

    $scope.data.EmploymentCertificate.employee_number = $scope.employee.code;

    Employee.get({ id: $scope.data.EmploymentCertificate.employee_id }, function(response) {

      $scope.data.EmploymentCertificate.contact = response.data.Employee.contact_no; 

      $scope.data.EmploymentCertificate.position_id = response.data.PlantillaPosition.id;

      $scope.data.EmploymentCertificate.position = response.data.PlantillaPosition.name;

      $scope.data.EmploymentCertificate.office_id = response.data.PlantillaOffice.id;

      $scope.data.EmploymentCertificate.office = response.data.PlantillaOffice.name;

    });

  }
 
  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if($scope.data.EmploymentCertificate.employee_id == undefined || $scope.data.EmploymentCertificate.employee_id == null || $scope.data.EmploymentCertificate.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      EmploymentCertificate.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/admin-employment-certificate';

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
