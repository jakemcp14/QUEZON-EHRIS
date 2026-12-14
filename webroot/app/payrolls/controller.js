app.controller('PayrollsIndexController', function($scope, PayrollRecord, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load payroll
  
  $scope.load = function(options) {
   
    options = typeof options !== 'undefined' ?  options : {};
  
    PayrollRecord.query(options, function(e) {
    
      if (e.ok) {
     
        $scope.data = e.data;
     
        $scope.conditionsPrint = e.conditionsPrint;

        // paginator
     
        $scope.paginator  = e.paginator;
     
        $scope.pages = paginator($scope.paginator, 5);
    
      }
  
    });
 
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

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.searchTxt = '';

    $scope.load();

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

  // remove employee

  $scope.remove = function(data) {
  
    bootbox.confirm('Are you sure you want to delete ' + data.code + '?', function(b) {

      if (b) {

        PayrollRecord.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load({

              page: $scope.paginator.page,

              search: $scope.searchTxt

            });

          }

        });

      }

    });

  }

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/payroll_records?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/payroll_records?print=1');

    }

  }

});

app.controller('PayrollsAddController', function($scope, $routeParams, Payroll,DailyTimeRecord, PayrollRecord, Select) {

  $('#form').validationEngine('attach');
  
  $('.datepicker').datepicker({

    format : 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  })

  $('.monthpicker').datepicker({

    format: "yyyy-mm", 

    minViewMode: "months", 

    autoclose: true, 

    pickTime: false

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.data = {

    PayrollRecord : {

      date : $scope.today,

      salary : true

    },
    
    PayrollRecordSub : [],
  
  }

  // get plantilla_office

  Select.query({code: 'plantilla_office'},function(e){

    $scope.plantillaoffice = e.data;

  });

  Select.get({code: 'payroll-code'}, function(e) {

    $scope.data.PayrollRecord.code = e.data;

  });

  Select.get({code: 'dtr-payroll-data'}, function(e) {

    $scope.dtrs = e.data;

  });

  Select.get({ code: 'status' },function(e) {

    $scope.status = e.data;

  });

  Select.query({code: 'pay-types'},function(e){

    $scope.pay_types = e.data;

    $scope.getHide(1);

  });

  $scope.getHide = function(type_id){

    if(type_id !== undefined && type_id !== '' && type_id !== null){

      if($scope.pay_types.length > 0){

        $.each($scope.pay_types,function(i,value){

          if(type_id == value.id){

            $scope.data.PayrollRecord.type = value.drop;

            $scope.data.PayrollRecord.pay_type = value.value;

            $scope.data.PayrollRecord.pay_type_id = value.type_id;

            $scope.data.PayrollRecord.pay_type_value = value.type;

          }

        });

      }

      if($scope.data.PayrollRecord.type == 'MONTHLY SALARY' || $scope.data.PayrollRecord.pay_type_value == 'PERA' || $scope.data.PayrollRecord.pay_type_value == 'RATA' || $scope.data.PayrollRecord.pay_type_value == 'EXTRAORDINARY'  || $scope.data.PayrollRecord.pay_type_value == 'SUBSISTENCE'){

        $scope.data.PayrollRecord.salary = true;

      }else{

        $scope.data.PayrollRecord.salary = false;

      }

    }

  }

  // $scope.getRange = function(date){

  //   date = $('.monthpicker').datepicker('getDate');
 
  //   year = date.getFullYear();
 
  //   month = date.getMonth() + 1;
 
  //   lastDay = new Date(year, month, 0);

  //   if (month < 10) month = '0' + month;
    
  //   $scope.data.PayrollRecord.startDate =  month + '/01/' + year;
    
  //   $scope.data.PayrollRecord.endDate =  month + '/' + lastDay.getDate() + '/' + year;

  // }

  $scope.getRange = function() {

    if ($scope.data.PayrollRecord.selectPeriod == 'first') {

      selection =  Date.parse($scope.data.PayrollRecord.month).toString('yyyy-MM');

      date  = new Date(selection);

      if(date.getMonth() == 0){

        year  = date.getFullYear() - 1;

        month = '12';
      
        if (month < 10 ) month = '0' + month;

        $scope.data.PayrollRecord.startDate = month + '/26/' + year;

        month = '01';

        year  = date.getFullYear();

        $scope.data.PayrollRecord.endDate   =  month +'/10/' + year;

      }else{

        month = date.getMonth();

        year  = date.getFullYear();
      
        if (month < 10 ) month = '0' + month;

        $scope.data.PayrollRecord.startDate = month + '/26/' + year;

        month = date.getMonth() + 1;

        $scope.data.PayrollRecord.endDate   =  month +'/10/' + year;

      }

    }

    if ($scope.data.PayrollRecord.selectPeriod == 'second') {

      selection =  Date.parse($scope.data.PayrollRecord.month).toString('yyyy-MM');

      date  = new Date(selection);

      year  = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);
    
      if (month < 10 ) month = '0' + month;

      $scope.data.PayrollRecord.startDate = month + '/11/' + year;

      $scope.data.PayrollRecord.endDate   =  month +'/25/' + year;

    } 

  }

  $scope.firstClick = 0;

  $scope.selectall = function() {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.datas.payroll) {

      $scope.datas.payroll[i].selected = bool;

      if($scope.firstClick == 1){

        if(bool == false){

          $scope.data.PayrollRecord.gross = 0;

          $scope.data.PayrollRecord.gross2 = 0;

          $scope.data.PayrollRecord.allowance = 0;

          $scope.data.PayrollRecord.net = 0;

          $scope.data.PayrollRecord.total = 0;

          $scope.data.PayrollRecord.allowance_2 = 0;

          $scope.data.PayrollRecord.total2 = 0;

          $scope.data.PayrollRecord.salary_differential = 0;

          $scope.data.PayrollRecord.basic = 0;

          $scope.data.PayrollRecord.deduction = 0;

          $scope.data.PayrollRecord.deduction_2 = 0;

          $scope.data.PayrollRecord.monetization = 0;

        }else{

          $scope.data.PayrollRecord.gross += parseFloat($scope.datas.payroll[i].rate_per_month);

          $scope.data.PayrollRecord.gross2 += parseFloat($scope.datas.payroll[i].old_rate_per_month);          

          $scope.data.PayrollRecord.allowance += parseFloat($scope.datas.payroll[i].allowances);

          $scope.data.PayrollRecord.allowance_2 += parseFloat($scope.datas.payroll[i].allowance_2);

          $scope.data.PayrollRecord.total2 += parseFloat($scope.datas.payroll[i].total2);

          $scope.data.PayrollRecord.net += parseFloat($scope.datas.payroll[i].net_income);

          $scope.data.PayrollRecord.total += parseFloat($scope.datas.payroll[i].total);

          $scope.data.PayrollRecord.salary_differential += parseFloat($scope.datas.payroll[i].salary_differential);

          $scope.data.PayrollRecord.deduction += parseFloat($scope.datas.payroll[i].deduction);

          $scope.data.PayrollRecord.deduction_2 += parseFloat($scope.datas.payroll[i].deduction_2);

          $scope.data.PayrollRecord.basic += parseFloat($scope.datas.payroll[i].basic);

          $scope.data.PayrollRecord.monetization += parseFloat($scope.datas.payroll[i].monetization);

          if($scope.data.PayrollRecord.type == 'MONTHLY SALARY'){

            $scope.data.PayrollRecord.gross += parseFloat($scope.datas.payroll[i].gross);
            
          }
          
        }

      }

    }

    $scope.firstClick = 1;

  }

  $scope.getDtr = function(id){

    if(id !== undefined){

      DailyTimeRecord.get({ id: id }, function(e){

        $scope.data.PayrollRecord.daily_time_record_code = e.data.DailyTimeRecord.code;

        $scope.data.PayrollRecord.employmentStatusId = e.data.DailyTimeRecord.employmentStatusId;

        $scope.data.PayrollRecord.month = e.data.DailyTimeRecord.month;

        $scope.data.PayrollRecord.startDate = e.data.DailyTimeRecord.startDate;

        $scope.data.PayrollRecord.endDate = e.data.DailyTimeRecord.endDate;

        $scope.data.PayrollRecord.selectPeriod = e.data.DailyTimeRecord.selectPeriod;

      });

    }

  }

  $scope.next = function() {

    valid = $('#form').validationEngine('validate');

    if (valid) {

      date = $('.monthpicker').datepicker('getDate');

      year  = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      $scope.month = ["January","February","March","April","May","June","July","August","September","October","November","December"];

      $scope.periodMonth = $scope.month[date.getMonth()];

      $scope.month = month;

      $scope.type = $scope.data.PayrollRecord.type;

      if($scope.data.PayrollRecord.type == 'OVERTIME'){

        code = 'dtr-records-ot';

      }else if($scope.data.PayrollRecord.type == 'ALLOWANCE'){

        if($scope.data.PayrollRecord.pay_type_value == 'RATA'){

          code = 'dtr-records-allowance-rata';

        }else{

          code = 'dtr-records-allowance';

        }

      }else if($scope.data.PayrollRecord.type == 'INCENTIVE'){

        code = 'dtr-records-incentive';

      }else if($scope.data.PayrollRecord.type == 'STEP INCREMENT'){

        code = 'dtr-records-nosi';

      }else if($scope.data.PayrollRecord.type == 'PROMOTION'){

        code = 'dtr-records-promotion';

      }else if($scope.data.PayrollRecord.type == 'MONETIZATION'){

        code = 'dtr-records-monetization';

      }else if($scope.data.PayrollRecord.employmentStatusId == 3){

        code = 'dtr-records-others';

      }else if($scope.data.PayrollRecord.type == 'BONUS'){

        code = 'dtr-records-bonus';

      }else{

        code = 'dtr-records';

      }
      
      Select.get({ 

        code : code, 

        month : month, 

        daily_time_record_id : $scope.data.PayrollRecord.daily_time_record_id, 

        employmentStatusId : $scope.data.PayrollRecord.employmentStatusId, 

        date : $scope.data.PayrollRecord.date, 

        startDate : $scope.data.PayrollRecord.startDate, 

        endDate : $scope.data.PayrollRecord.endDate, 

        officeId : $scope.data.PayrollRecord.officeId, 

        pay_type_id : $scope.data.PayrollRecord.pay_type_id, 

        selectPeriod : $scope.data.PayrollRecord.selectPeriod, 

      },function(e) {

        $scope.datas = e.data;


      

        $scope.data.PayrollRecord.basic = e.data.total.basic;

        $scope.data.PayrollRecord.totalHours = e.data.total.totalHours;

        $scope.data.PayrollRecord.dayDeduction = e.data.total.dayDeduction;

        $scope.data.PayrollRecord.gross = e.data.total.gross;

        $scope.data.PayrollRecord.gross2 = e.data.total.gross2;

        $scope.data.PayrollRecord.regular_ot = e.data.total.regular_ot;

        $scope.data.PayrollRecord.holiday_ot = e.data.total.holiday_ot;

        $scope.data.PayrollRecord.allowance = e.data.total.allowance;

        $scope.data.PayrollRecord.deduction = e.data.total.deduction;

        $scope.data.PayrollRecord.allowance_2 = e.data.total.allowance_2;

        $scope.data.PayrollRecord.deduction_2 = e.data.total.deduction_2;

        $scope.data.PayrollRecord.total = e.data.total.total;

        $scope.data.PayrollRecord.total2 = e.data.total.total2;

        $scope.data.PayrollRecord.net = e.data.total.net;

        $scope.data.PayrollRecord.salary_differential = e.data.total.salary_differential;

        $scope.data.PayrollRecord.monetization = e.data.total.monetization;

      }); 
      
      $('a[data-target="#payroll"]').tab('show');

    }

  }

  $scope.getTotal = function(index,data){

    if(data == true){

      $scope.data.PayrollRecord.gross += parseFloat($scope.datas.payroll[index].rate_per_month);

      $scope.data.PayrollRecord.gross2 += parseFloat($scope.datas.payroll[index].old_rate_per_month);

      $scope.data.PayrollRecord.salary_differential += parseFloat($scope.datas.payroll[index].salary_differential);

      $scope.data.PayrollRecord.allowance += parseFloat($scope.datas.payroll[index].allowances);

      $scope.data.PayrollRecord.net += parseFloat($scope.datas.payroll[index].net_income);

      $scope.data.PayrollRecord.deduction += parseFloat($scope.datas.payroll[index].deduction);

      $scope.data.PayrollRecord.deduction_2 += parseFloat($scope.datas.payroll[index].deduction_2);

      $scope.data.PayrollRecord.total2 += parseFloat($scope.datas.payroll[index].total2);

      $scope.data.PayrollRecord.total += parseFloat($scope.datas.payroll[index].total);

      $scope.data.PayrollRecord.allowance_2 += parseFloat($scope.datas.payroll[index].allowance_2);

      $scope.data.PayrollRecord.basic += parseFloat($scope.datas.payroll[index].basic);

      $scope.data.PayrollRecord.monetization += parseFloat($scope.datas.payroll[index].monetization);

      if($scope.data.PayrollRecord.type == 'MONTHLY SALARY'){

        $scope.data.PayrollRecord.gross += parseFloat($scope.datas.payroll[index].gross);
        
      }
      
    }else{

      $scope.data.PayrollRecord.gross -= parseFloat($scope.datas.payroll[index].rate_per_month);

      $scope.data.PayrollRecord.gross2 -= parseFloat($scope.datas.payroll[index].old_rate_per_month);

      $scope.data.PayrollRecord.salary_differential -= parseFloat($scope.datas.payroll[index].salary_differential);

      $scope.data.PayrollRecord.allowance -= parseFloat($scope.datas.payroll[index].allowances);

      $scope.data.PayrollRecord.net -= parseFloat($scope.datas.payroll[index].net_income);

      $scope.data.PayrollRecord.deduction -= parseFloat($scope.datas.payroll[index].deduction);

      $scope.data.PayrollRecord.deduction_2 -= parseFloat($scope.datas.payroll[index].deduction_2);

      $scope.data.PayrollRecord.total2 -= parseFloat($scope.datas.payroll[index].total2);

      $scope.data.PayrollRecord.allowance_2 -= parseFloat($scope.datas.payroll[index].allowance_2);

      $scope.data.PayrollRecord.total -= parseFloat($scope.datas.payroll[index].total);

      $scope.data.PayrollRecord.basic -= parseFloat($scope.datas.payroll[index].basic);

      $scope.data.PayrollRecord.monetization -= parseFloat($scope.datas.payroll[index].monetization);

      if($scope.data.PayrollRecord.type == 'MONTHLY SALARY'){

        $scope.data.PayrollRecord.gross -= parseFloat($scope.datas.payroll[index].gross);
        
      }

    }

  }

  $scope.backSheet = function(){

    $('a[data-target="#period"]').tab('show');

  }

  $scope.viewDetails = function(data){

    $scope.sub = data;

    $('#view-payroll-modal').modal('show');

  }

  // save 

  $scope.save = function(data) {

    valid = $("#form").validationEngine('validate');

    Select.get({ code: 'validate-payroll' ,payroll_id:$scope.id, type_id : $scope.data.PayrollRecord.type_id,month : $scope.data.PayrollRecord.month,startDate : $scope.data.PayrollRecord.startDate,endDate : $scope.data.PayrollRecord.endDate, period:$scope.data.PayrollRecord.selectPeriod,pay_type_value:$scope.data.PayrollRecord.pay_type_value},function(e) {

      if(e.data.ok){

        if (valid) {

          Select.get({code: 'payroll-code'}, function(e) {

            $scope.data.PayrollRecord.code = e.data;

            $('#save').attr('disabled', true);

            $scope.data.PayrollRecordSub = data;

            PayrollRecord.save($scope.data, function(e) {

              console.log('Payroll save response', e);
              if (e.debug) {
                console.log('Payroll save debug:', e.debug);
              }

              if (e.ok) {

                $.gritter.add({

                  title : 'Successful!',

                  text  :  'Payroll has been saved',

                });

                window.location = '#/payrolls/view/'+e.id;

              } else {

                var message = e.msg || 'Payroll save failed';
                if (e.debug && e.debug.length) {
                  message += '\nDebug: ' + JSON.stringify(e.debug);
                }

                $.gritter.add({

                  title : 'Warning!',

                  text  :  message

                });

              }

            });

          });

        }

      }else {

        $.gritter.add({

          title: 'Warning!',

          text: e.data.msg

        });   

      }

    });

  }

});

app.controller('PayrollsViewController', function($scope, $routeParams, PayrollRecord, Select) {

  $('#form').validationEngine('attach');

  // parameter

  $scope.id = $routeParams.id;

  // load project

  $scope.load = function() {

    PayrollRecord.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.type = e.data.PayrollRecord.type;

      console.log(e)

      $('.payroll-container').addClass('table-wrapper');

    });

  }

  $scope.load();

  $scope.print_payslip = function(data) {

    date  = new Date();

    year  = date.getFullYear();

    month = date.getMonth();

    lastDay = new Date(year, month, 0);

    printTable(base + 'print/payslip/' + $scope.id + '?employee_id='+data.employee_id);

  }

  $scope.payslip = function(data) {

    printTable(base + 'print/payslip_all/'+$scope.data.PayrollRecord.id);

  }

  $scope.print = function(){

    if($scope.data.PayrollRecord.type == 'MONTHLY SALARY'){

      printTable(base + 'print/payroll_record/'+$routeParams.id); 

    }else if($scope.data.PayrollRecord.type == 'ALLOWANCE'){

      if($scope.data.PayrollRecord.pay_type_value == 'RATA'){

        printTable(base + 'print/payroll_record_allowance_rata/'+$routeParams.id); 

      }else{

        printTable(base + 'print/payroll_record_allowance/'+$routeParams.id); 

      }

    }else if($scope.data.PayrollRecord.type == 'MONETIZATION'){

      printTable(base + 'print/payroll_record_monetization/'+$routeParams.id); 

    }else if($scope.data.PayrollRecord.type == 'INCENTIVE'){

      printTable(base + 'print/payroll_record_incentive/'+$routeParams.id); 

    }else if($scope.data.PayrollRecord.type == 'STEP INCREMENT'){

      printTable(base + 'print/payroll_record_nosi/'+$routeParams.id); 

    }else if($scope.data.PayrollRecord.type == 'PROMOTION'){

      printTable(base + 'print/payroll_record_promotion/'+$routeParams.id); 

    }else{

      printTable(base + 'print/payroll_record_ot/'+$routeParams.id); 

    }

  } 

  $scope.viewDetails = function(data){

    $scope.sub = data;

    $('#view-payroll-modal').modal('show');

  }

  // remove employee

  $scope.remove = function(data) {
  
    bootbox.confirm('Are you sure you want to delete ' + data.PayrollRecord.code + '?', function(b) {

      if (b) {

        PayrollRecord.remove({ id: data.PayrollRecord.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/payrolls';

          }

        });

      }

    });

  }

});

app.controller('PayrollsEditController', function($scope, $routeParams, PayrollRecord,DailyTimeRecord, Select) {

  $('#form').validationEngine('attach');
  
  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format : 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  })
    
  $('.monthpicker').datepicker({

    format: "yyyy-mm", 

    minViewMode: "months", 

    autoclose: true, 

    pickTime: false

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.data = {

    PayrollRecord : {},
    
    PayrollRecordSub : [],
  
  }

  // get plantilla_office

  Select.query({code: 'plantilla_office'},function(e){

    $scope.plantillaoffice = e.data;

  });

  Select.get({ code: 'status' },function(e) {

    $scope.status = e.data;

  });

  $scope.load = function() {

    PayrollRecord.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;




      $scope.data.PayrollRecord.type_id = parseInt($scope.data.PayrollRecord.type_id);
      
      Select.get({code: 'dtr-payroll-data',dtr_id : $scope.data.PayrollRecord.daily_time_record_id}, function(e) {

        $scope.dtrs = e.data;

      });

      // $('.monthpicker').datepicker('setDate',$scope.data.PayrollRecord.month);

    });

  }

  $scope.load();

  Select.query({code: 'pay-types'},function(e){

    $scope.pay_types = e.data;

  });

  $scope.getHide = function(type_id){

    if(type_id !== undefined && type_id !== '' && type_id !== null){

      if($scope.pay_types.length > 0){

        $.each($scope.pay_types,function(i,value){

          if(type_id == value.id){

            $scope.data.PayrollRecord.type = value.drop;

            $scope.data.PayrollRecord.pay_type = value.value;

            $scope.data.PayrollRecord.allowance_id = value.allowance_id;

            $scope.data.PayrollRecord.allowance_type = value.type;

          }

        });

      }

      if($scope.data.PayrollRecord.type == 'MONTHLY SALARY' || $scope.data.PayrollRecord.pay_type_value == 'PERA' || $scope.data.PayrollRecord.pay_type_value == 'RATA'  || $scope.data.PayrollRecord.pay_type_value == 'EXTRAORDINARY'  || $scope.data.PayrollRecord.pay_type_value == 'SUBSISTENCE'){

        $scope.data.PayrollRecord.salary = true;

      }else{

        $scope.data.PayrollRecord.salary = false;

      }

    }

  }

  // $scope.getRange = function(date){

  //   date = $('.monthpicker').datepicker('getDate');
 
  //   year = date.getFullYear();
 
  //   month = date.getMonth() + 1;
 
  //   lastDay = new Date(year, month, 0);

  //   if (month < 10) month = '0' + month;
    
  //   $scope.data.PayrollRecord.startDate =  month + '/01/' + year;
    
  //   $scope.data.PayrollRecord.endDate =  month + '/' + lastDay.getDate() + '/' + year;

  // }

  $scope.getRange = function() {

    if ($scope.data.PayrollRecord.selectPeriod == 'first') {

      selection =  Date.parse($scope.data.PayrollRecord.month).toString('yyyy-MM');

      date  = new Date(selection);

      if(date.getMonth() == 0){

        year  = date.getFullYear() - 1;

        month = '12';
      
        if (month < 10 ) month = '0' + month;

        $scope.data.PayrollRecord.startDate = month + '/26/' + year;

        month = '01';

        year  = date.getFullYear();

        $scope.data.PayrollRecord.endDate   =  month +'/10/' + year;

      }else{

        month = date.getMonth();

        year  = date.getFullYear();
      
        if (month < 10 ) month = '0' + month;

        $scope.data.PayrollRecord.startDate = month + '/26/' + year;

        month = date.getMonth() + 1;

        $scope.data.PayrollRecord.endDate   =  month +'/10/' + year;

      }

    }

    if ($scope.data.PayrollRecord.selectPeriod == 'second') {

      selection =  Date.parse($scope.data.PayrollRecord.month).toString('yyyy-MM');

      date  = new Date(selection);

      year  = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);
    
      if (month < 10 ) month = '0' + month;

      $scope.data.PayrollRecord.startDate = month + '/11/' + year;

      $scope.data.PayrollRecord.endDate   =  month +'/25/' + year;

    } 

  }

  $scope.firstClick = 0;

  $scope.selectall = function() {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.datas.payroll) {

      $scope.datas.payroll[i].selected = bool;

      if($scope.firstClick == 1){

        if(bool == false){

          $scope.data.PayrollRecord.gross = 0;

          $scope.data.PayrollRecord.gross2 = 0;

          $scope.data.PayrollRecord.allowance = 0;

          $scope.data.PayrollRecord.net = 0;

          $scope.data.PayrollRecord.total = 0;

          $scope.data.PayrollRecord.allowance_2 = 0;

          $scope.data.PayrollRecord.total2 = 0;

          $scope.data.PayrollRecord.salary_differential = 0;

          $scope.data.PayrollRecord.basic = 0;

          $scope.data.PayrollRecord.deduction = 0;

          $scope.data.PayrollRecord.deduction_2 = 0;

          $scope.data.PayrollRecord.monetization = 0;

        }else{

          $scope.data.PayrollRecord.gross += parseFloat($scope.datas.payroll[i].rate_per_month);

          $scope.data.PayrollRecord.gross2 += parseFloat($scope.datas.payroll[i].old_rate_per_month);          

          $scope.data.PayrollRecord.allowance += parseFloat($scope.datas.payroll[i].allowances);

          $scope.data.PayrollRecord.allowance_2 += parseFloat($scope.datas.payroll[i].allowance_2);

          $scope.data.PayrollRecord.total2 += parseFloat($scope.datas.payroll[i].total2);

          $scope.data.PayrollRecord.net += parseFloat($scope.datas.payroll[i].net_income);

          $scope.data.PayrollRecord.total += parseFloat($scope.datas.payroll[i].total);

          $scope.data.PayrollRecord.salary_differential += parseFloat($scope.datas.payroll[i].salary_differential);

          $scope.data.PayrollRecord.deduction += parseFloat($scope.datas.payroll[i].deduction);

          $scope.data.PayrollRecord.deduction_2 += parseFloat($scope.datas.payroll[i].deduction_2);

          $scope.data.PayrollRecord.basic += parseFloat($scope.datas.payroll[i].basic);

          $scope.data.PayrollRecord.monetization += parseFloat($scope.datas.payroll[i].monetization);

          if($scope.data.PayrollRecord.type == 'MONTHLY SALARY'){

            $scope.data.PayrollRecord.gross += parseFloat($scope.datas.payroll[i].gross);
            
          }
          
        }

      }

    }

    $scope.firstClick = 1;

  }

  $scope.getDtr = function(id){

    if(id !== undefined){

      DailyTimeRecord.get({ id: id }, function(e){

        $scope.data.PayrollRecord.daily_time_record_code = e.data.DailyTimeRecord.code;

        $scope.data.PayrollRecord.employmentStatusId = e.data.DailyTimeRecord.employmentStatusId;

        $scope.data.PayrollRecord.month = e.data.DailyTimeRecord.month;

        $scope.data.PayrollRecord.startDate = e.data.DailyTimeRecord.startDate;

        $scope.data.PayrollRecord.endDate = e.data.DailyTimeRecord.endDate;

        $scope.data.PayrollRecord.selectPeriod = e.data.DailyTimeRecord.selectPeriod;


      });

    }

  }

  $scope.next = function() {

    valid = $('#form').validationEngine('validate');

    if (valid) {

      date = $('.monthpicker').datepicker('getDate');

      year  = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      $scope.month = ["January","February","March","April","May","June","July","August","September","October","November","December"];

      $scope.periodMonth = $scope.month[date.getMonth()];

      $scope.month = month;

      $scope.type = $scope.data.PayrollRecord.type;

      if($scope.data.PayrollRecord.type == 'OVERTIME'){

        code = 'dtr-records-ot';

      }else if($scope.data.PayrollRecord.type == 'ALLOWANCE'){

        if($scope.data.PayrollRecord.pay_type_value == 'RATA'){

          code = 'dtr-records-allowance-rata';

        }else{

          code = 'dtr-records-allowance';

        }

      }else if($scope.data.PayrollRecord.type == 'INCENTIVE'){

        code = 'dtr-records-incentive';

      }else if($scope.data.PayrollRecord.type == 'STEP INCREMENT'){

        code = 'dtr-records-nosi';

      }else if($scope.data.PayrollRecord.type == 'PROMOTION'){

        code = 'dtr-records-promotion';

      }else if($scope.data.PayrollRecord.type == 'MONETIZATION'){

        code = 'dtr-records-monetization';

      }else if($scope.data.PayrollRecord.employmentStatusId == 3){

        code = 'dtr-records-others';

      }else if($scope.data.PayrollRecord.type == 'BONUS'){

        code = 'dtr-records-bonus';

      }else{

        code = 'dtr-records';

      }
      
      Select.get({ 

        code : code, 

        month : month, 

        daily_time_record_id : $scope.data.PayrollRecord.daily_time_record_id, 

        employmentStatusId : $scope.data.PayrollRecord.employmentStatusId, 

        date : $scope.data.PayrollRecord.date, 

        startDate : $scope.data.PayrollRecord.startDate, 

        endDate : $scope.data.PayrollRecord.endDate, 

        officeId : $scope.data.PayrollRecord.officeId, 

        pay_type_id : $scope.data.PayrollRecord.pay_type_id, 

        selectPeriod : $scope.data.PayrollRecord.selectPeriod, 

        payroll_id : $scope.id,

      },function(e) {

        $scope.datas = e.data;

      console.log($scope.data);


        $scope.data.PayrollRecord.basic = e.data.total.basic;

        $scope.data.PayrollRecord.totalHours = e.data.total.totalHours;

        $scope.data.PayrollRecord.dayDeduction = e.data.total.dayDeduction;

        $scope.data.PayrollRecord.gross = e.data.total.gross;

        $scope.data.PayrollRecord.gross2 = e.data.total.gross2;

        $scope.data.PayrollRecord.regular_ot = e.data.total.regular_ot;

        $scope.data.PayrollRecord.holiday_ot = e.data.total.holiday_ot;

        $scope.data.PayrollRecord.allowance = e.data.total.allowance;

        $scope.data.PayrollRecord.deduction = e.data.total.deduction;

        $scope.data.PayrollRecord.allowance_2 = e.data.total.allowance_2;

        $scope.data.PayrollRecord.deduction_2 = e.data.total.deduction_2;

        $scope.data.PayrollRecord.total = e.data.total.total;

        $scope.data.PayrollRecord.total2 = e.data.total.total2;

        $scope.data.PayrollRecord.net = e.data.total.net;

        $scope.data.PayrollRecord.salary_differential = e.data.total.salary_differential;

        $scope.data.PayrollRecord.monetization = e.data.total.monetization;

        $scope.data.PayrollRecord.card_provider = e.data.total.card_provider;

      }); 
      
      $('a[data-target="#payroll"]').tab('show');

    }

  }

  $scope.getTotal = function(index,data){

    if(data == true){

      $scope.data.PayrollRecord.gross += parseFloat($scope.datas.payroll[index].rate_per_month);

      $scope.data.PayrollRecord.gross2 += parseFloat($scope.datas.payroll[index].old_rate_per_month);

      $scope.data.PayrollRecord.salary_differential += parseFloat($scope.datas.payroll[index].salary_differential);

      $scope.data.PayrollRecord.allowance += parseFloat($scope.datas.payroll[index].allowances);

      $scope.data.PayrollRecord.net += parseFloat($scope.datas.payroll[index].net_income);

      $scope.data.PayrollRecord.deduction += parseFloat($scope.datas.payroll[index].deduction);

      $scope.data.PayrollRecord.deduction_2 += parseFloat($scope.datas.payroll[index].deduction_2);

      $scope.data.PayrollRecord.total2 += parseFloat($scope.datas.payroll[index].total2);

      $scope.data.PayrollRecord.total += parseFloat($scope.datas.payroll[index].total);

      $scope.data.PayrollRecord.allowance_2 += parseFloat($scope.datas.payroll[index].allowance_2);

      $scope.data.PayrollRecord.basic += parseFloat($scope.datas.payroll[index].basic);

      $scope.data.PayrollRecord.monetization += parseFloat($scope.datas.payroll[index].monetization);

      if($scope.data.PayrollRecord.type == 'MONTHLY SALARY'){

        $scope.data.PayrollRecord.gross += parseFloat($scope.datas.payroll[index].gross);
        
      }
      
    }else{

      $scope.data.PayrollRecord.gross -= parseFloat($scope.datas.payroll[index].rate_per_month);

      $scope.data.PayrollRecord.gross2 -= parseFloat($scope.datas.payroll[index].old_rate_per_month);

      $scope.data.PayrollRecord.salary_differential -= parseFloat($scope.datas.payroll[index].salary_differential);

      $scope.data.PayrollRecord.allowance -= parseFloat($scope.datas.payroll[index].allowances);

      $scope.data.PayrollRecord.net -= parseFloat($scope.datas.payroll[index].net_income);

      $scope.data.PayrollRecord.deduction -= parseFloat($scope.datas.payroll[index].deduction);

      $scope.data.PayrollRecord.deduction_2 -= parseFloat($scope.datas.payroll[index].deduction_2);

      $scope.data.PayrollRecord.total2 -= parseFloat($scope.datas.payroll[index].total2);

      $scope.data.PayrollRecord.allowance_2 -= parseFloat($scope.datas.payroll[index].allowance_2);

      $scope.data.PayrollRecord.total -= parseFloat($scope.datas.payroll[index].total);

      $scope.data.PayrollRecord.basic -= parseFloat($scope.datas.payroll[index].basic);

      $scope.data.PayrollRecord.monetization -= parseFloat($scope.datas.payroll[index].monetization);

      if($scope.data.PayrollRecord.type == 'MONTHLY SALARY'){

        $scope.data.PayrollRecord.gross -= parseFloat($scope.datas.payroll[index].gross);
        
      }

    }

  }

  $scope.backSheet = function(){

    $('a[data-target="#period"]').tab('show');

  }

  $scope.viewDetails = function(data){

    $scope.sub = data;

    $('#view-payroll-modal').modal('show');

  }

  // save 

  $scope.save = function(data) {

    valid = $("#form").validationEngine('validate');

    Select.get({ code: 'validate-payroll' ,payroll_id:$scope.id, type_id : $scope.data.PayrollRecord.type_id,month : $scope.data.PayrollRecord.month,startDate : $scope.data.PayrollRecord.startDate,endDate : $scope.data.PayrollRecord.endDate, period:$scope.data.PayrollRecord.selectPeriod,pay_type_value:$scope.data.PayrollRecord.pay_type_value},function(e) {

      if(e.data.ok){

        if (valid) {

          $('#save').attr('disabled', true);
        
          $scope.data.PayrollRecordSub = data;

          PayrollRecord.save({ id:$scope.id },$scope.data, function(e) {

            if (e.ok) {

              $.gritter.add({

                title : 'Successful!',

                text  :  'Payroll has been updated',

              });

              window.location = '#/payrolls/view/'+e.id;

            } else {

              $.gritter.add({

                title : 'Warning!',

                text  :  e.msg

              });

            }

          });

        }

      }else {

        $.gritter.add({

          title: 'Warning!',

          text: e.data.msg

        });   

      }

    });

  }

});