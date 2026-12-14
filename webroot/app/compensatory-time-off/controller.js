app.controller('CompensatoryTimeOffController', function($scope, CompensatoryTimeOff) {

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

    CompensatoryTimeOff.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrintPending = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.approved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    options['per_employee'] = 1;

    CompensatoryTimeOff.query(options, function(e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;

        // paginator

        $scope.paginatorApproved  = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.confirmed = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 4;

    options['per_employee'] = 1;

    CompensatoryTimeOff.query(options, function(e) {

      if (e.ok) {

        $scope.datasConfirmed = e.data;

        $scope.conditionsPrintConfirmed = e.conditionsPrint;

        // paginator

        $scope.paginatorConfirmed  = e.paginator;

        $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);

      }

    });

  }

  $scope.disapproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    options['per_employee'] = 1;

    CompensatoryTimeOff.query(options, function(e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDispproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved  = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.cancelled = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 3;

    options['per_employee'] = 1;

    CompensatoryTimeOff.query(options, function(e) {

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

    $scope.approved(options);

    $scope.confirmed(options);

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

  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.control_no + '?', function(b) {

      if (b) {

        CompensatoryTimeOff.remove({ id: data.id }, function(e) {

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

    if ($scope.conditionsPrintPending !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

});

app.controller('CompensatoryTimeOffAddController', function($scope, CompensatoryTimeOff,AccomplishmentReport, Employee, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  })

  $scope.data = {

    CompensatoryTimeOff : {

      date_applied : $scope.today

    },

    CompensatoryTimeOffAr : [],

    CompensatoryTimeOffSub : [],

    CompensatoryTimeOffImage: []

  }

  Select.get({ code: 'cto-no' }, function(e) {
 
    $scope.data.CompensatoryTimeOff.control_no = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.CompensatoryTimeOff.employee_id = e.employeeId;

      $scope.data.CompensatoryTimeOff.employee_name = response.data.Employee.full_name;

      $scope.data.CompensatoryTimeOff.emp_num = response.data.Employee.employeeNumber;

      $scope.data.CompensatoryTimeOff.position = response.data.PlantillaPosition.name;

      $scope.data.CompensatoryTimeOff.contact = response.data.Employee.contact_no; 

      $scope.data.CompensatoryTimeOff.designation = response.data.Employee.designation;

      $scope.data.CompensatoryTimeOff.office = response.data.PlantillaOffice.name;

    });

  });

  $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.CompensatoryTimeOffImage.push({

        images  : $scope.files,

      });  

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'validate-cto',employee_id : $scope.data.CompensatoryTimeOff.employee_id,date_applied : $scope.data.CompensatoryTimeOff.date_applied,no_of_hours : $scope.data.CompensatoryTimeOff.no_of_hours }, function(res) {
   
        if(res.data.ok){

          Select.get({ code: 'cto-no' }, function(e) {
       
            $scope.data.CompensatoryTimeOff.control_no = e.data;

            CompensatoryTimeOff.save($scope.data, function(e) {

              if (e.ok) {
          
                $('#save').attr('disabled', true);

                $.gritter.add({

                  title: 'Successful!',

                  text:  e.msg,

                });

                window.location = '#/compensatory-time-off';

              } else {
          
                $('#save').attr('disabled', false);

                $.gritter.add({

                  title: 'Warning!',

                  text:  e.msg,

                });

              }

            });

          });

        }else{
          
          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  res.data.msg,

          });

        }

      });

    }  

  }

});

app.controller('CompensatoryTimeOffViewController', function($scope, $routeParams, DeleteSelected, CompensatoryTimeOff, Select) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    CompensatoryTimeOff.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.ctoImage = e.ctoImage;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){
  
    printTable(base + 'print/cto_view/'+id);

  } 

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        CompensatoryTimeOff.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/compensatory-time-off";

          }

        });

      }

    });

  } 

});

app.controller('CompensatoryTimeOffEditController', function($scope, $routeParams, CompensatoryTimeOff,AccomplishmentReport,Employee,CompensatoryTimeOffImage, CompensatoryTimeOffRemoveImage, Select) {

  $scope.id = $routeParams.id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  })

  $scope.data = {

    CompensatoryTimeOff : {},

    CompensatoryTimeOffSub : [],

    CompensatoryTimeOffImage: []

  }

  // load

  $scope.load = function() {

    CompensatoryTimeOff.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.ctoImage = e.ctoImage;

    });

  }

  $scope.getTotalDays = function(data){

    if($scope.data.CompensatoryTimeOff.period_from != undefined && $scope.data.CompensatoryTimeOff.period_to){

      const date1 = new Date($scope.data.CompensatoryTimeOff.period_from);

      const date2 = new Date($scope.data.CompensatoryTimeOff.period_to);

      const diffTime = Math.abs(date2 - date1);

      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 

      // console.log(diffTime + " milliseconds");
      
      // console.log(diffDays + " days");

      $scope.data.CompensatoryTimeOff.no_of_days = diffDays;

    }

  }

  $scope.load();

  $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.CompensatoryTimeOffImage = [];

    angular.forEach(files, function(file, e){

      $scope.CompensatoryTimeOffImage.push({

        images      : file.name,

        cto_id      : $scope.id,

        url         : file.url,

        _file       : file._file,

        $$hashKey   : file.$$hashKey

      });

    });
    
    CompensatoryTimeOffImage.save($scope.CompensatoryTimeOffImage, function(e) {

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

        CompensatoryTimeOffRemoveImage.delete({ id: image.id }, function(e) {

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

      Select.get({ code: 'validate-cto',employee_id : $scope.data.CompensatoryTimeOff.employee_id,date_applied : $scope.data.CompensatoryTimeOff.date_applied,no_of_hours : $scope.data.CompensatoryTimeOff.no_of_hours }, function(res) {
   
        if(res.data.ok){

          CompensatoryTimeOff.update({id:$scope.id}, $scope.data, function(e) {

            if (e.ok) {
        
              $('#save').attr('disabled', true);

              $.gritter.add({

                title: 'Successful!',

                text:  e.msg,

              });

              window.location = '#/compensatory-time-off';

            } else {
        
              $('#save').attr('disabled', false);

              $.gritter.add({

                title: 'Warning!',

                text:  e.msg,

              });

            }

          });

        }else{
          
          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  res.data.msg,

          });

        }

      });

    }  

  }

});

app.controller('AdminCompensatoryTimeOffController', function($scope, CompensatoryTimeOff) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    CompensatoryTimeOff.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrintPending = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.approved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    CompensatoryTimeOff.query(options, function(e) {

      if (e.ok) {

        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;

        // paginator

        $scope.paginatorApproved  = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);

      }

    });

  }

  $scope.confirmed = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 4;

    CompensatoryTimeOff.query(options, function(e) {

      if (e.ok) {

        $scope.datasConfirmed = e.data;

        $scope.conditionsPrintConfirmed = e.conditionsPrint;

        // paginator

        $scope.paginatorConfirmed  = e.paginator;

        $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);

      }

    });

  }

  $scope.disapproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 2;

    CompensatoryTimeOff.query(options, function(e) {

      if (e.ok) {

        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDispproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved  = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);

      }

    });

  }

  $scope.cancelled = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 3;

    CompensatoryTimeOff.query(options, function(e) {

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

    $scope.approved(options);

    $scope.confirmed(options);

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

  // remove

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.control_no + '?', function(b) {

      if (b) {

        CompensatoryTimeOff.remove({ id: data.id }, function(e) {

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

    if ($scope.conditionsPrintPending !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/cto?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/cto?print=1');

    }

  }

});

app.controller('AdminCompensatoryTimeOffAddController', function($scope, CompensatoryTimeOff,AccomplishmentReport,Employee, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  })

  $scope.data = {

    CompensatoryTimeOff : {

      date_applied : $scope.today

    },

    CompensatoryTimeOffAr : [],

    CompensatoryTimeOffSub : [],

    CompensatoryTimeOffImage: []

  }

  Select.get({ code: 'cto-no' }, function(e) {
 
    $scope.data.CompensatoryTimeOff.control_no = e.data;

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

    $scope.data.CompensatoryTimeOff.employee_id = $scope.employee.id;

    $scope.data.CompensatoryTimeOff.employee_name = $scope.employee.name;

    $scope.data.CompensatoryTimeOff.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.CompensatoryTimeOff.employee_id }, function(response) {

      $scope.data.CompensatoryTimeOff.contact = response.data.Employee.contact_no; 

      $scope.data.CompensatoryTimeOff.position = response.data.PlantillaPosition.name;

      $scope.data.CompensatoryTimeOff.office = response.data.PlantillaOffice.name;

      $scope.data.CompensatoryTimeOff.designation = response.data.Employee.designation;

      Select.get({ code: 'coc-balance', id:$scope.data.CompensatoryTimeOff.employee_id }, function(e) {
 
        $scope.data.CompensatoryTimeOff.hours_earned = e.data;

      });

    });

  }

  $scope.getTotalDays = function(data){

    if($scope.data.CompensatoryTimeOff.period_from != undefined && $scope.data.CompensatoryTimeOff.period_to){

      const date1 = new Date($scope.data.CompensatoryTimeOff.period_from);

      const date2 = new Date($scope.data.CompensatoryTimeOff.period_to);

      const diffTime = Math.abs(date2 - date1);

      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 

      // console.log(diffTime + " milliseconds");

      // console.log(diffDays + " days");

      $scope.data.CompensatoryTimeOff.no_of_days = diffDays;

    }

  }

  $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.CompensatoryTimeOffImage.push({

        images  : $scope.files,

      });  

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'validate-cto',employee_id : $scope.data.CompensatoryTimeOff.employee_id,date_applied : $scope.data.CompensatoryTimeOff.date_applied,no_of_hours : $scope.data.CompensatoryTimeOff.no_of_hours }, function(res) {
   
        if(res.data.ok){

          Select.get({ code: 'cto-no' }, function(e) {
       
            $scope.data.CompensatoryTimeOff.control_no = e.data;

            CompensatoryTimeOff.save($scope.data, function(e) {

              if (e.ok) {
          
                $('#save').attr('disabled', true);

                $.gritter.add({

                  title: 'Successful!',

                  text:  e.msg,

                });

                window.location = '#/admin-compensatory-time-off';

              } else {
          
                $('#save').attr('disabled', false);

                $.gritter.add({

                  title: 'Warning!',

                  text:  e.msg,

                });

              }

            });

          });

        }else{
          
          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  res.data.msg,

          });

        }

      });

    }  

  }

});

app.controller('AdminCompensatoryTimeOffViewController', function($scope, $routeParams, DeleteSelected, CompensatoryTimeOff, Select, CompensatoryTimeOffApprove,CompensatoryTimeOffConfirm,CompensatoryTimeOffDisapproved,CompensatoryTimeOffCancel) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    CompensatoryTimeOff.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.ctoImage = e.ctoImage;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){
  
    printTable(base + 'print/cto_view/'+id);

  } 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.control_no + '?', function(e){

      if(e) {

        bootbox.prompt('Remarks', function(result){

          if(result){

            $scope.data = {

              remarks : result

            };

            CompensatoryTimeOffApprove.get({id:data.id}, function(e){

              if(e.ok){

                $scope.load();

                $.gritter.add({

                  title: 'Successful!',

                  text: 'Compensatory Time Off has been endorsed!'

                });

              }

              window.location = "#/admin-compensatory-time-off";

            });

          }

        });

      }

    });

  }

  $scope.confirm = function(data){

    bootbox.confirm('Are you sure you want to confirm application ' +  data.control_no + '?', function(e){

      if(e) {

        CompensatoryTimeOffConfirm.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Compensatory Time off has been approved!'

            });

            window.location = "#/admin-compensatory-time-off";

          }

        });

      }

    });

  }

  $scope.cancel = function(data){  

    bootbox.confirm('Are you sure you want to cancel application ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            CompensatoryTimeOffCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Compensatory Time-Off has been cancelled.'

                });

                $scope.load();

                window.location = "#/admin-compensatory-time-off";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove application ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            CompensatoryTimeOffDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Compensatory Time-Off has been disapproved.'

                });

                $scope.load();

                window.location = "#/admin-compensatory-time-off";

              }

            });

          }

        });

      }

    });

  }

});

app.controller('AdminCompensatoryTimeOffEditController', function($scope, $routeParams, CompensatoryTimeOff,AccomplishmentReport,Employee,CompensatoryTimeOffImage, CompensatoryTimeOffRemoveImage, Select) {

  $scope.id = $routeParams.id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'left'

  })

  $scope.data = {

    CompensatoryTimeOff : {},

    CompensatoryTimeOffSub : [],

    CompensatoryTimeOffImage: []

  }

  // load

  $scope.load = function() {

    CompensatoryTimeOff.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.ctoImage = e.ctoImage;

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

    $scope.data.CompensatoryTimeOff.employee_id = $scope.employee.id;

    $scope.data.CompensatoryTimeOff.employee_name = $scope.employee.name;

    $scope.data.CompensatoryTimeOff.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.CompensatoryTimeOff.employee_id }, function(response) {

      $scope.data.CompensatoryTimeOff.contact = response.data.Employee.contact_no; 

      $scope.data.CompensatoryTimeOff.position = response.data.PlantillaPosition.name;

      $scope.data.CompensatoryTimeOff.office = response.data.PlantillaOffice.name;

      $scope.data.CompensatoryTimeOff.designation = response.data.Employee.designation;

    });

    Select.get({ code: 'coc-balance', id:$scope.data.CompensatoryTimeOff.employee_id }, function(e) {
 
      $scope.data.CompensatoryTimeOff.hours_earned = e.data;

    });

  }

  $scope.getTotalDays = function(data){

    if($scope.data.CompensatoryTimeOff.period_from != undefined && $scope.data.CompensatoryTimeOff.period_to){

      const date1 = new Date($scope.data.CompensatoryTimeOff.period_from);

      const date2 = new Date($scope.data.CompensatoryTimeOff.period_to);

      const diffTime = Math.abs(date2 - date1);

      const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 

      // console.log(diffTime + " milliseconds");
      
      // console.log(diffDays + " days");

      $scope.data.CompensatoryTimeOff.no_of_days = diffDays;

    }

  }

  $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.CompensatoryTimeOffImage = [];

    angular.forEach(files, function(file, e){

      $scope.CompensatoryTimeOffImage.push({

        images      : file.name,

        cto_id      : $scope.id,

        url         : file.url,

        _file       : file._file,

        $$hashKey   : file.$$hashKey

      });

    });
    
    CompensatoryTimeOffImage.save($scope.CompensatoryTimeOffImage, function(e) {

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

        CompensatoryTimeOffRemoveImage.delete({ id: image.id }, function(e) {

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

      Select.get({ code: 'validate-cto',employee_id : $scope.data.CompensatoryTimeOff.employee_id,date_applied : $scope.data.CompensatoryTimeOff.date_applied,no_of_hours : $scope.data.CompensatoryTimeOff.no_of_hours }, function(res) {
   
        if(res.data.ok){

          CompensatoryTimeOff.update({id:$scope.id}, $scope.data, function(e) {

            if (e.ok) {
        
              $('#save').attr('disabled', true);

              $.gritter.add({

                title: 'Successful!',

                text:  e.msg,

              });

              window.location = '#/admin-compensatory-time-off';

            } else {
        
              $('#save').attr('disabled', false);

              $.gritter.add({

                title: 'Warning!',

                text:  e.msg,

              });

            }

          });

        }else{
          
          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  res.data.msg,

          });

        }

      });

    }  

  }

});

