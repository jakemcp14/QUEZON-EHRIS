app.controller('AccomplishmentReportController', function($scope, AccomplishmentReport) {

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

    AccomplishmentReport.query(options, function(e) {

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

    AccomplishmentReport.query(options, function(e) {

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

    AccomplishmentReport.query(options, function(e) {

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

    AccomplishmentReport.query(options, function(e) {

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

    AccomplishmentReport.query(options, function(e) {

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

        AccomplishmentReport.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

});

app.controller('AccomplishmentReportAddController', function($scope, AccomplishmentReport,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom'

  })

  $scope.data = {

    AccomplishmentReport : {},

    AccomplishmentReportSub : [],

    AccomplishmentReportImage : []

  }

  Select.get({ code: 'accomplishment-report-no' }, function(e) {
 
    $scope.data.AccomplishmentReport.control_no = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      $scope.data.AccomplishmentReport.employee_name = response.data.Employee.full_name;

      $scope.data.AccomplishmentReport.emp_num = response.data.Employee.employeeNumber;

      $scope.data.AccomplishmentReport.position = response.data.PlantillaPosition.name;

      $scope.data.AccomplishmentReport.contact = response.data.Employee.contact_no; 

      $scope.data.AccomplishmentReport.designation = response.data.Employee.designation;

    });

  });

  $scope.computeTime = function(){

    ot_hour = $scope.record.ot_pay_hour > 0 ? $scope.record.ot_pay_hour : 0;

    ot_minutes = $scope.record.ot_pay_minute > 0 ? $scope.record.ot_pay_minute : 0;

    coc_hour = $scope.record.coc_hour > 0 ? $scope.record.coc_hour : 0;

    coc_minutes = $scope.record.coc_minute > 0 ? $scope.record.coc_minute : 0;

    tmp = ot_hour + coc_hour;

    tmp1 = ot_minutes + coc_minutes;

    d = parseInt(tmp1 / 60);

    tmp2 = tmp1;

    if(d > 0){

      tmp2 -= (d * 60);

    }

    time = tmp + d;
    
    time2 = time + ':' + tmp2;

    $scope.record.ot_pay_coc = time2;
    
  }

  // add record

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      var thisData = new Date(data.date);

      data.day = thisData.getDate();

      data.day_word = new Date(data.date).toLocaleString('en-us', {weekday:'short'});

      ot_hour = data.ot_pay_hour > 0 ? data.ot_pay_hour : 0;

      ot_minutes = data.ot_pay_minute > 0 ? data.ot_pay_minute : 0;

      coc_hour = data.coc_hour > 0 ? data.coc_hour : 0;

      coc_minutes = data.coc_minute > 0 ? data.coc_minute : 0;

      data.ot_pay = ot_hour + ':' + ot_minutes;

      data.coc = coc_hour + ':' + coc_minutes;

      $scope.data.AccomplishmentReportSub.push(data);
      
      ot_pay_hour = 0;

      ot_pay_minute = 0;

      coc_hour = 0;

      coc_minutes = 0;

      if($scope.data.AccomplishmentReportSub.length > 0){

        $.each($scope.data.AccomplishmentReportSub,function(i,value){

          coc_hour += value.coc_hour > 0 ? value.coc_hour : 0;

          coc_minutes += value.coc_minute > 0 ? value.coc_minute : 0;

          ot_pay_hour += value.ot_pay_hour > 0 ? value.ot_pay_hour : 0;

          ot_pay_minute += value.ot_pay_minute > 0 ? value.ot_pay_minute : 0;

        });

      }

      //COC

      tmp = coc_hour;

      tmp1 = coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_coc = time2;

      //COC
      tmp = ot_pay_hour;

      tmp1 = ot_pay_minute;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot = time2;

      //TOTAL

      tmp = ot_pay_hour + coc_hour;

      tmp1 = ot_pay_minute + coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot_coc = time2;

      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      var thisData = new Date(data.date);

      data.day = thisData.getDate();

      data.day_word = new Date(data.date).toLocaleString('en-us', {weekday:'short'});

      ot_hour = data.ot_pay_hour > 0 ? data.ot_pay_hour : 0;

      ot_minutes = data.ot_pay_minute > 0 ? data.ot_pay_minute : 0;

      coc_hour = data.coc_hour > 0 ? data.coc_hour : 0;

      coc_minutes = data.coc_minute > 0 ? data.coc_minute : 0;

      data.ot_pay = ot_hour + ':' + ot_minutes;

      data.coc = coc_hour + ':' + coc_minutes;

      $scope.data.AccomplishmentReportSub[data.index] = data;

      ot_pay_hour = 0;

      ot_pay_minute = 0;

      coc_hour = 0;

      coc_minutes = 0;

      if($scope.data.AccomplishmentReportSub.length > 0){

        $.each($scope.data.AccomplishmentReportSub,function(i,value){

          coc_hour += value.coc_hour > 0 ? value.coc_hour : 0;

          coc_minutes += value.coc_minute > 0 ? value.coc_minute : 0;

          ot_pay_hour += value.ot_pay_hour > 0 ? value.ot_pay_hour : 0;

          ot_pay_minute += value.ot_pay_minute > 0 ? value.ot_pay_minute : 0;

        });

      }

      //COC

      tmp = coc_hour;

      tmp1 = coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_coc = time2;

      //COC
      tmp = ot_pay_hour;

      tmp1 = ot_pay_minute;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot = time2;

      //TOTAL

      tmp = ot_pay_hour + coc_hour;

      tmp1 = ot_pay_minute + coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot_coc = time2;
      
      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

    	$scope.data.AccomplishmentReportSub.splice(index,1);

    }

  }

  $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.AccomplishmentReportImage.push({

        images  : $scope.files,

      });  

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'accomplishment-report-no' }, function(e) {
     
        $scope.data.AccomplishmentReport.control_no = e.data;

        AccomplishmentReport.save($scope.data, function(e) {

          if (e.ok == 1) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/accomplishment-reports';

          } else if(e.ok == 2) {
      
            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          } else {
      
            $('#save').attr('disabled', false);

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

app.controller('AccomplishmentReportViewController', function($scope, $routeParams, DeleteSelected, AccomplishmentReport, Select) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    AccomplishmentReport.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.accomplishmentImage = e.accomplishmentImage;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){
  
    printTable(base + 'print/accomplishment_reports_view/'+id);

  } 

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.control_no +' ?', function(c) {

      if (c) {

        AccomplishmentReport.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/accomplishment-reports";

          }

        });

      }

    });

  } 

});

app.controller('AccomplishmentReportEditController', function($scope, $routeParams, AccomplishmentReport, AccomplishmentReportImage, AccomplishmentReportRemoveImage, Employee, Select) {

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

    placement: 'bottom'

  })

  $scope.data = {

    AccomplishmentReport : {},

    AccomplishmentReportSub : [],

    AccomplishmentReportImage : []

  }

  // load

  $scope.load = function() {

    AccomplishmentReport.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.accomplishmentImage = e.accomplishmentImage;

    });

  }

  $scope.load();

  $scope.computeTime = function(){

    ot_hour = $scope.record.ot_pay_hour > 0 ? $scope.record.ot_pay_hour : 0;

    ot_minutes = $scope.record.ot_pay_minute > 0 ? $scope.record.ot_pay_minute : 0;

    coc_hour = $scope.record.coc_hour > 0 ? $scope.record.coc_hour : 0;

    coc_minutes = $scope.record.coc_minute > 0 ? $scope.record.coc_minute : 0;

    tmp = ot_hour + coc_hour;

    tmp1 = ot_minutes + coc_minutes;

    d = parseInt(tmp1 / 60);

    tmp2 = tmp1;

    if(d > 0){

      tmp2 -= (d * 60);

    }
    
    time = tmp + d;
    
    time2 = time + ':' + tmp2;

    $scope.record.ot_pay_coc = time2;
    
  }

  // add record

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      var thisData = new Date(data.date);

      data.day = thisData.getDate();

      data.day_word = new Date(data.date).toLocaleString('en-us', {weekday:'short'});

      ot_hour = data.ot_pay_hour > 0 ? data.ot_pay_hour : 0;

      ot_minutes = data.ot_pay_minute > 0 ? data.ot_pay_minute : 0;

      coc_hour = data.coc_hour > 0 ? data.coc_hour : 0;

      coc_minutes = data.coc_minute > 0 ? data.coc_minute : 0;

      data.ot_pay = ot_hour + ':' + ot_minutes;

      data.coc = coc_hour + ':' + coc_minutes;

      $scope.data.AccomplishmentReportSub.push(data);

      ot_pay_hour = 0;

      ot_pay_minute = 0;

      coc_hour = 0;

      coc_minutes = 0;

      if($scope.data.AccomplishmentReportSub.length > 0){

        $.each($scope.data.AccomplishmentReportSub,function(i,value){

          coc_hour += value.coc_hour > 0 ? value.coc_hour : 0;

          coc_minutes += value.coc_minute > 0 ? value.coc_minute : 0;

          ot_pay_hour += value.ot_pay_hour > 0 ? value.ot_pay_hour : 0;

          ot_pay_minute += value.ot_pay_minute > 0 ? value.ot_pay_minute : 0;

        });

      }

      //COC

      tmp = coc_hour;

      tmp1 = coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_coc = time2;

      //COC
      tmp = ot_pay_hour;

      tmp1 = ot_pay_minute;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot = time2;

      //TOTAL

      tmp = ot_pay_hour + coc_hour;

      tmp1 = ot_pay_minute + coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot_coc = time2;
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      var thisData = new Date(data.date);

      data.day = thisData.getDate();

      data.day_word = new Date(data.date).toLocaleString('en-us', {weekday:'short'});

      ot_hour = data.ot_pay_hour > 0 ? data.ot_pay_hour : 0;

      ot_minutes = data.ot_pay_minute > 0 ? data.ot_pay_minute : 0;

      coc_hour = data.coc_hour > 0 ? data.coc_hour : 0;

      coc_minutes = data.coc_minute > 0 ? data.coc_minute : 0;

      data.ot_pay = ot_hour + ':' + ot_minutes;

      data.coc = coc_hour + ':' + coc_minutes;

      $scope.data.AccomplishmentReportSub[data.index] = data;

      ot_pay_hour = 0;

      ot_pay_minute = 0;

      coc_hour = 0;

      coc_minutes = 0;

      if($scope.data.AccomplishmentReportSub.length > 0){

        $.each($scope.data.AccomplishmentReportSub,function(i,value){

          coc_hour += value.coc_hour > 0 ? value.coc_hour : 0;

          coc_minutes += value.coc_minute > 0 ? value.coc_minute : 0;

          ot_pay_hour += value.ot_pay_hour > 0 ? value.ot_pay_hour : 0;

          ot_pay_minute += value.ot_pay_minute > 0 ? value.ot_pay_minute : 0;

        });

      }

      //COC

      tmp = coc_hour;

      tmp1 = coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_coc = time2;

      //COC
      tmp = ot_pay_hour;

      tmp1 = ot_pay_minute;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot = time2;

      //TOTAL

      tmp = ot_pay_hour + coc_hour;

      tmp1 = ot_pay_minute + coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot_coc = time2;
      
      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

    	$scope.data.AccomplishmentReportSub.splice(index,1);

    }

  }

  $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.AccomplishmentReportImage = [];

    angular.forEach(files, function(file, e){

      $scope.AccomplishmentReportImage.push({

        images      : file.name,

        accomplishment_report_id   : $scope.id,

        url         : file.url,

        _file       : file._file,

        $$hashKey   : file.$$hashKey

      });

    });
    
    AccomplishmentReportImage.save($scope.AccomplishmentReportImage, function(e) {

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

        AccomplishmentReportRemoveImage.delete({ id: image.id }, function(e) {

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

      Select.get({ code: 'accomplishment-report-no' }, function(e) {
     
        $scope.data.AccomplishmentReport.control_no = e.data;

      	AccomplishmentReport.update({id:$scope.id}, $scope.data, function(e) {

          if (e.ok == 1) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/accomplishment-reports';

          } else if(e.ok == 2) {
      
            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          } else {
      
            $('#save').attr('disabled', false);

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

app.controller('AdminAccomplishmentReportController', function($scope, AccomplishmentReport) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    AccomplishmentReport.query(options, function(e) {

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

    AccomplishmentReport.query(options, function(e) {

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

    AccomplishmentReport.query(options, function(e) {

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

    AccomplishmentReport.query(options, function(e) {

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

    AccomplishmentReport.query(options, function(e) {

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

        AccomplishmentReport.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/accomplishment_reports?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/accomplishment_reports?print=1');

    }

  }

});

app.controller('AdminAccomplishmentReportAddController', function($scope, AccomplishmentReport,Employee, Select) {

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom'

  })

  $scope.data = {

    AccomplishmentReport : {},

    AccomplishmentReportSub : [],

    AccomplishmentReportImage : []

  }

  Select.get({ code: 'accomplishment-report-no' }, function(e) {
 
    $scope.data.AccomplishmentReport.control_no = e.data;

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

    $scope.data.AccomplishmentReport.employee_id = $scope.employee.id;

    $scope.data.AccomplishmentReport.employee_name = $scope.employee.name;

    $scope.data.AccomplishmentReport.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.AccomplishmentReport.employee_id }, function(response) {

      $scope.data.AccomplishmentReport.contact = response.data.Employee.contact_no; 

      $scope.data.AccomplishmentReport.position = response.data.PlantillaPosition.name;

      $scope.data.AccomplishmentReport.designation = response.data.Employee.designation;

    });

  }

  $scope.computeTime = function(){

    ot_hour = $scope.record.ot_pay_hour > 0 ? $scope.record.ot_pay_hour : 0;

    ot_minutes = $scope.record.ot_pay_minute > 0 ? $scope.record.ot_pay_minute : 0;

    coc_hour = $scope.record.coc_hour > 0 ? $scope.record.coc_hour : 0;

    coc_minutes = $scope.record.coc_minute > 0 ? $scope.record.coc_minute : 0;

    tmp = ot_hour + coc_hour;

    tmp1 = ot_minutes + coc_minutes;

    d = parseInt(tmp1 / 60);

    tmp2 = tmp1;

    if(d > 0){

      tmp2 -= (d * 60);

    }

    time = tmp + d;
    
    time2 = time + ':' + tmp2;

    $scope.record.ot_pay_coc = time2;
    
  }

  // add record

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      var thisData = new Date(data.date);

      data.day = thisData.getDate();

      data.day_word = new Date(data.date).toLocaleString('en-us', {weekday:'short'});

      ot_hour = data.ot_pay_hour > 0 ? data.ot_pay_hour : 0;

      ot_minutes = data.ot_pay_minute > 0 ? data.ot_pay_minute : 0;

      coc_hour = data.coc_hour > 0 ? data.coc_hour : 0;

      coc_minutes = data.coc_minute > 0 ? data.coc_minute : 0;

      data.ot_pay = ot_hour + ':' + ot_minutes;

      data.coc = coc_hour + ':' + coc_minutes;

      $scope.data.AccomplishmentReportSub.push(data);

      ot_pay_hour = 0;

      ot_pay_minute = 0;

      coc_hour = 0;

      coc_minutes = 0;

      if($scope.data.AccomplishmentReportSub.length > 0){

        $.each($scope.data.AccomplishmentReportSub,function(i,value){

          coc_hour += value.coc_hour > 0 ? value.coc_hour : 0;

          coc_minutes += value.coc_minute > 0 ? value.coc_minute : 0;

          ot_pay_hour += value.ot_pay_hour > 0 ? value.ot_pay_hour : 0;

          ot_pay_minute += value.ot_pay_minute > 0 ? value.ot_pay_minute : 0;

        });

      }

      //COC

      tmp = coc_hour;

      tmp1 = coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_coc = time2;

      //COC
      tmp = ot_pay_hour;

      tmp1 = ot_pay_minute;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot = time2;

      //TOTAL

      tmp = ot_pay_hour + coc_hour;

      tmp1 = ot_pay_minute + coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot_coc = time2;
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      var thisData = new Date(data.date);

      data.day = thisData.getDate();

      data.day_word = new Date(data.date).toLocaleString('en-us', {weekday:'short'});

      ot_hour = data.ot_pay_hour > 0 ? data.ot_pay_hour : 0;

      ot_minutes = data.ot_pay_minute > 0 ? data.ot_pay_minute : 0;

      coc_hour = data.coc_hour > 0 ? data.coc_hour : 0;

      coc_minutes = data.coc_minute > 0 ? data.coc_minute : 0;

      data.ot_pay = ot_hour + ':' + ot_minutes;

      data.coc = coc_hour + ':' + coc_minutes;

      $scope.data.AccomplishmentReportSub[data.index] = data;

      ot_pay_hour = 0;

      ot_pay_minute = 0;

      coc_hour = 0;

      coc_minutes = 0;

      if($scope.data.AccomplishmentReportSub.length > 0){

        $.each($scope.data.AccomplishmentReportSub,function(i,value){

          coc_hour += value.coc_hour > 0 ? value.coc_hour : 0;

          coc_minutes += value.coc_minute > 0 ? value.coc_minute : 0;

          ot_pay_hour += value.ot_pay_hour > 0 ? value.ot_pay_hour : 0;

          ot_pay_minute += value.ot_pay_minute > 0 ? value.ot_pay_minute : 0;

        });

      }

      //COC

      tmp = coc_hour;

      tmp1 = coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_coc = time2;

      //COC
      tmp = ot_pay_hour;

      tmp1 = ot_pay_minute;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot = time2;

      //TOTAL

      tmp = ot_pay_hour + coc_hour;

      tmp1 = ot_pay_minute + coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot_coc = time2;
      
      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

    	$scope.data.AccomplishmentReportSub.splice(index,1);

    }

  }

  $scope.saveImages = function (files) {

    if(files == undefined){

      files = '';

    }

    if(files.length > 0){

      $scope.data.AccomplishmentReportImage.push({

        images  : $scope.files,

      });  

    }

  } 

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'accomplishment-report-no' }, function(e) {
     
        $scope.data.AccomplishmentReport.control_no = e.data;

        AccomplishmentReport.save($scope.data, function(e) {

          if (e.ok == 1) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/accomplishment-reports';

          } else if(e.ok == 2) {
      
            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          } else {
      
            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          }

        });

      });

    }  

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.AccomplishmentReport.employee_id == undefined || $scope.data.AccomplishmentReport.employee_id == null || $scope.data.AccomplishmentReport.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

    	Select.get({ code: 'accomplishment-report-no' }, function(e) {
     
        $scope.data.AccomplishmentReport.control_no = e.data;

        AccomplishmentReport.save($scope.data, function(e) {

          if (e.ok == 1) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/admin-accomplishment-reports';

          } else if(e.ok == 2) {
      
            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

          } else {
      
            $('#save').attr('disabled', false);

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

app.controller('AdminAccomplishmentReportViewController', function($scope, $routeParams, DeleteSelected, AccomplishmentReport, Select, AccomplishmentReportApprove,AccomplishmentReportConfirm,AccomplishmentReportDisapproved,AccomplishmentReportCancel) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    AccomplishmentReport.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.accomplishmentImage = e.accomplishmentImage;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){
  
    printTable(base + 'print/accomplishment_reports_view/'+id);

  } 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.control_no + '?', function(e){

      if(e) {

        AccomplishmentReportApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Accomplishment Report has been endorsed!'

            });

          }

          window.location = "#/admin-accomplishment-reports";

        });

      }

    });

  }

  $scope.confirm = function(data){

    bootbox.confirm('Are you sure you want to confirm application ' +  data.control_no + '?', function(e){

      if(e) {

        AccomplishmentReportConfirm.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Accomplishment Report has been approved!'

            });

            window.location = "#/admin-accomplishment-reports";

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

            AccomplishmentReportCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Accomplishment Report has been cancelled.'

                });

                $scope.load();

                window.location = "#/admin-accomplishment-reports";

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

            AccomplishmentReportDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Accomplishment Report has been disapproved.'

                });

                $scope.load();

                window.location = "#/admin-accomplishment-reports";

              }

            });

          }

        });

      }

    });

  }

  $scope.viewDetails = function(sub){

    $scope.datax = sub;

    $('#view-dtr-modal').modal('show');

  }

});

app.controller('AdminAccomplishmentReportEditController', function($scope, $routeParams, AccomplishmentReport, AccomplishmentReportImage, AccomplishmentReportRemoveImage,Employee, Select) {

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

    placement: 'bottom'

  })

  $scope.data = {

    AccomplishmentReport : {},

    AccomplishmentReportSub : [],

    AccomplishmentReportImage : []

  }

  // load

  $scope.load = function() {

    AccomplishmentReport.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.accomplishmentImage = e.accomplishmentImage;

    });

  }

  $scope.load();

  $scope.computeTime = function(){

    ot_hour = $scope.record.ot_pay_hour > 0 ? $scope.record.ot_pay_hour : 0;

    ot_minutes = $scope.record.ot_pay_minute > 0 ? $scope.record.ot_pay_minute : 0;

    coc_hour = $scope.record.coc_hour > 0 ? $scope.record.coc_hour : 0;

    coc_minutes = $scope.record.coc_minute > 0 ? $scope.record.coc_minute : 0;

    tmp = ot_hour + coc_hour;

    tmp1 = ot_minutes + coc_minutes;

    d = parseInt(tmp1 / 60);

    tmp2 = tmp1;

    if(d > 0){

      tmp2 -= (d * 60);

    }
    
    time = tmp + d;
    
    time2 = time + ':' + tmp2;

    $scope.record.ot_pay_coc = time2;
    
  }

  // add record

  $scope.addRecord = function() {

    $('#record_form').validationEngine('attach');
    
    $scope.record = {};

    $('#add-record-modal').modal('show');

  }
  
  $scope.saveRecord = function(data) {

    valid = $("#record_form").validationEngine('validate');

    if(valid){

      var thisData = new Date(data.date);

      data.day = thisData.getDate();

      data.day_word = new Date(data.date).toLocaleString('en-us', {weekday:'short'});

      ot_hour = data.ot_pay_hour > 0 ? data.ot_pay_hour : 0;

      ot_minutes = data.ot_pay_minute > 0 ? data.ot_pay_minute : 0;

      coc_hour = data.coc_hour > 0 ? data.coc_hour : 0;

      coc_minutes = data.coc_minute > 0 ? data.coc_minute : 0;

      data.ot_pay = ot_hour + ':' + ot_minutes;

      data.coc = coc_hour + ':' + coc_minutes;

      $scope.data.AccomplishmentReportSub.push(data);

      ot_pay_hour = 0;

      ot_pay_minute = 0;

      coc_hour = 0;

      coc_minutes = 0;

      if($scope.data.AccomplishmentReportSub.length > 0){

        $.each($scope.data.AccomplishmentReportSub,function(i,value){

          coc_hour += value.coc_hour > 0 ? value.coc_hour : 0;

          coc_minutes += value.coc_minute > 0 ? value.coc_minute : 0;

          ot_pay_hour += value.ot_pay_hour > 0 ? value.ot_pay_hour : 0;

          ot_pay_minute += value.ot_pay_minute > 0 ? value.ot_pay_minute : 0;

        });

      }

      //COC

      tmp = coc_hour;

      tmp1 = coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_coc = time2;

      //COC
      tmp = ot_pay_hour;

      tmp1 = ot_pay_minute;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot = time2;

      //TOTAL

      tmp = ot_pay_hour + coc_hour;

      tmp1 = ot_pay_minute + coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot_coc = time2;
      
      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function(index,data) {

    $('#edit_record_form').validationEngine('attach');
    
    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }
  
  $scope.updateRecord = function(data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if(valid){

      var thisData = new Date(data.date);

      data.day = thisData.getDate();

      data.day_word = new Date(data.date).toLocaleString('en-us', {weekday:'short'});

      ot_hour = data.ot_pay_hour > 0 ? data.ot_pay_hour : 0;

      ot_minutes = data.ot_pay_minute > 0 ? data.ot_pay_minute : 0;

      coc_hour = data.coc_hour > 0 ? data.coc_hour : 0;

      coc_minutes = data.coc_minute > 0 ? data.coc_minute : 0;

      data.ot_pay = ot_hour + ':' + ot_minutes;

      data.coc = coc_hour + ':' + coc_minutes;

      $scope.data.AccomplishmentReportSub[data.index] = data;

      ot_pay_hour = 0;

      ot_pay_minute = 0;

      coc_hour = 0;

      coc_minutes = 0;

      if($scope.data.AccomplishmentReportSub.length > 0){

        $.each($scope.data.AccomplishmentReportSub,function(i,value){

          coc_hour += value.coc_hour > 0 ? value.coc_hour : 0;

          coc_minutes += value.coc_minute > 0 ? value.coc_minute : 0;

          ot_pay_hour += value.ot_pay_hour > 0 ? value.ot_pay_hour : 0;

          ot_pay_minute += value.ot_pay_minute > 0 ? value.ot_pay_minute : 0;

        });

      }

      //COC

      tmp = coc_hour;

      tmp1 = coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_coc = time2;

      //COC
      tmp = ot_pay_hour;

      tmp1 = ot_pay_minute;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot = time2;

      //TOTAL

      tmp = ot_pay_hour + coc_hour;

      tmp1 = ot_pay_minute + coc_minutes;

      d = parseInt(tmp1 / 60);

      tmp2 = tmp1;

      if(d > 0){

        tmp2 -= (d * 60);

      }

      time = tmp + d;
      
      time2 = time + ':' + tmp2;

      $scope.data.AccomplishmentReport.total_ot_coc = time2;
      
      $('#edit-record-modal').modal('hide');

    }

  }
  
  $scope.removeRecord = function(index) {

    $scope.data.AccomplishmentReportSub.splice(index,1);

  }

  $scope.addImage = function() {

    var x = document.getElementById("upload_prev").innerHTML = " ";

    $('#edit-upload-image').modal('show');

  };

  $scope.saveImages = function (files) {
    
    $scope.AccomplishmentReportImage = [];

    angular.forEach(files, function(file, e){

      $scope.AccomplishmentReportImage.push({

        images      : file.name,

        accomplishment_report_id   : $scope.id,

        url         : file.url,

        _file       : file._file,

        $$hashKey   : file.$$hashKey

      });

    });
    
    AccomplishmentReportImage.save($scope.AccomplishmentReportImage, function(e) {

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

        AccomplishmentReportRemoveImage.delete({ id: image.id }, function(e) {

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

    if($scope.data.AccomplishmentReport.employee_id == undefined || $scope.data.AccomplishmentReport.employee_id == null || $scope.data.AccomplishmentReport.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {
    
  		AccomplishmentReport.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok == 1) {
    
          $('#save').attr('disabled', true);

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/admin-accomplishment-reports';

        } else if(e.ok == 2) {
    
          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        } else {
    
          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });
    
    }

  }

});

