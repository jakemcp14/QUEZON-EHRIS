app.controller('CompetenciesAssessmentController', function($scope, CompetenciesAssessment) {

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

    CompetenciesAssessment.query(options, function(e) {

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

    CompetenciesAssessment.query(options, function(e) {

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

    CompetenciesAssessment.query(options, function(e) {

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

    CompetenciesAssessment.query(options, function(e) {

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

    CompetenciesAssessment.query(options, function(e) {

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

        CompetenciesAssessment.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

});

app.controller('CompetenciesAssessmentAddController', function($scope, CompetenciesAssessment,Employee, Select) {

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

    CompetenciesAssessment : {},

    CompetenciesAssessmentSub : [],

    CompetenciesAssessmentAnswer : []

  }

  Select.get({ code: 'competency-assessment-no' }, function(e) {
 
    $scope.data.CompetenciesAssessment.control_no = e.data;

    Employee.get({ id: e.employeeId }, function(response) {

      console.log(response.data);

      $scope.data.CompetenciesAssessment.employee_id = response.data.Employee.id;

      $scope.data.CompetenciesAssessment.employee_name = response.data.Employee.full_name;

      $scope.data.CompetenciesAssessment.emp_num = response.data.Employee.employeeNumber;

      $scope.data.CompetenciesAssessment.position_id = response.data.Employee.PlantillaPositionId;

      $scope.data.CompetenciesAssessment.position_name = response.data.PlantillaPosition.name;

      $scope.data.CompetenciesAssessment.office_id = response.data.Employee.officeId;

      $scope.data.CompetenciesAssessment.office_name = response.data.PlantillaOffice.name;

    });

  });

  Select.get({ code: 'competency-assessments' }, function(e) {
 
    $scope.competencies = e.data;

    if($scope.competencies.length > 0){

      $.each($scope.competencies, function(i,val){

        $scope.data.CompetenciesAssessmentSub.push({

          competency_id : val.id,

          competency : val.competency

        });

        $.each(val.sub, function(index,values){

          $scope.data.CompetenciesAssessmentAnswer.push({

            competency_id : val.id,

            description : values.description,

            assessment : null

          });

        });

      });

    }

  });

  $scope.getAssessment = function(data){

    if($scope.data.CompetenciesAssessmentAnswer.length > 0){

      $.each($scope.data.CompetenciesAssessmentAnswer, function(index,values){

        if(data.description == values.description){

          $scope.data.CompetenciesAssessmentAnswer[index].assessment = data.assessment;

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'competency-assessment-no' }, function(e) {
     
        $scope.data.CompetenciesAssessment.control_no = e.data;

        CompetenciesAssessment.save($scope.data, function(e) {

          if (e.ok) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/competencies-assessment';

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

app.controller('CompetenciesAssessmentViewController', function($scope, $routeParams, DeleteSelected, CompetenciesAssessment, Select) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    CompetenciesAssessment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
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

        CompetenciesAssessment.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/competencies-assessment";

          }

        });

      }

    });

  } 

});

app.controller('CompetenciesAssessmentEditController', function($scope, $routeParams, CompetenciesAssessment,Employee, Select) {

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

    CompetenciesAssessment : {},

    CompetenciesAssessmentSub : [],

    CompetenciesAssessmentAnswer : []

  }

  // load

  $scope.load = function() {

    CompetenciesAssessment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.getAssessment = function(data){

    if($scope.data.CompetenciesAssessmentAnswer.length > 0){

      $.each($scope.data.CompetenciesAssessmentAnswer, function(index,values){

        if(data.description == values.description){

          $scope.data.CompetenciesAssessmentAnswer[index].assessment = data.assessment;

        }

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      CompetenciesAssessment.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });
      
          $('#save').attr('disabled', true);

          window.location = '#/competencies-assessment';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,
            
          });
      
          $('#save').attr('disabled', false);

        }

      }); 
    
    }

  }

});

app.controller('AdminCompetenciesAssessmentController', function($scope, CompetenciesAssessment) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.pending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    CompetenciesAssessment.query(options, function(e) {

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

    CompetenciesAssessment.query(options, function(e) {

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

    CompetenciesAssessment.query(options, function(e) {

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

    CompetenciesAssessment.query(options, function(e) {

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

    CompetenciesAssessment.query(options, function(e) {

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

        CompetenciesAssessment.remove({ id: data.id }, function(e) {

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
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintPending);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

  $scope.printApproved = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintApproved);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

  $scope.printConfirmed = function(){

    if ($scope.conditionsPrintApproved !== '') {
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintConfirmed);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

  $scope.printDisapproved = function(){

    if ($scope.conditionsPrintDispproved !== '') {
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintDispproved);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

  $scope.printCancelled = function(){

    if ($scope.conditionsPrintCancelled !== '') {
    
      printTable(base + 'print/competency_assessments?print=1' + $scope.conditionsPrintCancelled);

    }else{

      printTable(base + 'print/competency_assessments?print=1');

    }

  }

});

app.controller('AdminCompetenciesAssessmentAddController', function($scope, CompetenciesAssessment,Employee, Select) {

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

    CompetenciesAssessment : {},

    CompetenciesAssessmentSub : [],

    CompetenciesAssessmentAnswer : []

  }

  Select.get({ code: 'competency-assessment-no' }, function(e) {
 
    $scope.data.CompetenciesAssessment.control_no = e.data;

  });

  Select.get({ code: 'competency-assessments' }, function(e) {
 
    $scope.competencies = e.data;

    // console.log($scope.competencies);

    if($scope.competencies.length > 0){

      $.each($scope.competencies, function(i,val){

        $scope.data.CompetenciesAssessmentSub.push({

          competency_id : val.id,

          competency : val.competency

        });

        $.each(val.sub, function(index,values){

          $scope.data.CompetenciesAssessmentAnswer.push({

            competency_id : val.id,

            description : values.description,

            assessment : null

          });

        });

      });

    }

  });

  $scope.getAssessment = function(data){

    if($scope.data.CompetenciesAssessmentAnswer.length > 0){

      $.each($scope.data.CompetenciesAssessmentAnswer, function(index,values){

        if(data.description == values.description){

          $scope.data.CompetenciesAssessmentAnswer[index].assessment = data.assessment;

        }

      });

    }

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

    $scope.data.CompetenciesAssessment.employee_id = $scope.employee.id;

    $scope.data.CompetenciesAssessment.employee_name = $scope.employee.name;

    $scope.data.CompetenciesAssessment.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.CompetenciesAssessment.employee_id }, function(response) {

      $scope.data.CompetenciesAssessment.position_id = response.data.Employee.PlantillaPositionId;

      $scope.data.CompetenciesAssessment.position_name = response.data.PlantillaPosition.name;

      $scope.data.CompetenciesAssessment.office_id = response.data.Employee.officeId;

      $scope.data.CompetenciesAssessment.office_name = response.data.PlantillaOffice.name;

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if($scope.data.CompetenciesAssessment.employee_id == undefined || $scope.data.CompetenciesAssessment.employee_id == null || $scope.data.CompetenciesAssessment.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      Select.get({ code: 'competency-assessment-no' }, function(e) {
     
        $scope.data.CompetenciesAssessment.control_no = e.data;

        CompetenciesAssessment.save($scope.data, function(e) {

          if (e.ok) {
      
            $('#save').attr('disabled', true);

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/admin-competencies-assessment';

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

app.controller('AdminCompetenciesAssessmentViewController', function($scope, $routeParams, CompetenciesAssessment, Select, CompetenciesAssessmentApprove,CompetenciesAssessmentConfirm,CompetenciesAssessmentDisapproved,CompetenciesAssessmentCancel) {

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    CompetenciesAssessment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;
 
    });

  }

  $scope.load(); 

  $scope.print = function(id){
  
    printTable(base + 'print/accomplishment_reports_view/'+id);

  } 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve assessment ' +  data.control_no + '?', function(e){

      if(e) {

        CompetenciesAssessmentApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Competency Assessment has been approved.'

            });

          }

          window.location = "#/admin-competencies-assessment";

        });

      }

    });

  }

  $scope.confirm = function(data){

    bootbox.confirm('Are you sure you want to confirm assessment ' +  data.control_no + '?', function(e){

      if(e) {

        CompetenciesAssessmentConfirm.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Competenciy Assessment has been confirmed.'

            });

            window.location = "#/admin-competencies-assessment";

          }

        });

      }

    });

  }

  $scope.cancel = function(data){  

    bootbox.confirm('Are you sure you want to cancel assessment ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            CompetenciesAssessmentCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Competency Assessment has been cancelled.'

                });

                $scope.load();

                window.location = "#/admin-competencies-assessment";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove assessment ' +  data.control_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            CompetenciesAssessmentDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Competency Assessment has been disapproved.'

                });

                $scope.load();

                window.location = "#/admin-competencies-assessment";

              }

            });

          }

        });

      }

    });

  }

});

app.controller('AdminCompetenciesAssessmentEditController', function($scope, $routeParams, CompetenciesAssessment,Employee, Select) {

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

    CompetenciesAssessment : {},

    CompetenciesAssessmentSub : [],

    CompetenciesAssessmentAnswer : []

  }

  Select.get({ code: 'competency-assessments' }, function(e) {
 
    $scope.competencies = e.data;

  });

  // load

  $scope.load = function() {

    CompetenciesAssessment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      console.log($scope.data);

    });

  }

  $scope.load();

  $scope.getAssessment = function(data){

    if($scope.data.CompetenciesAssessmentAnswer.length > 0){

      $.each($scope.data.CompetenciesAssessmentAnswer, function(index,values){

        if(data.description == values.description){

          $scope.data.CompetenciesAssessmentAnswer[index].assessment = data.assessment;

        }

      });

    }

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

    $scope.data.CompetenciesAssessment.employee_id = $scope.employee.id;

    $scope.data.CompetenciesAssessment.employee_name = $scope.employee.name;

    $scope.data.CompetenciesAssessment.emp_num = $scope.employee.code;

    Employee.get({ id: $scope.data.CompetenciesAssessment.employee_id }, function(response) {

      $scope.data.CompetenciesAssessment.position_id = response.data.Employee.PlantillaPositionId;

      $scope.data.CompetenciesAssessment.position_name = response.data.PlantillaPosition.name;

      $scope.data.CompetenciesAssessment.office_id = response.data.Employee.officeId;

      $scope.data.CompetenciesAssessment.office_name = response.data.PlantillaOffice.name;

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if($scope.data.CompetenciesAssessment.employee_id == undefined || $scope.data.CompetenciesAssessment.employee_id == null || $scope.data.CompetenciesAssessment.employee_id == ''){

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select employee to proceed.',

      });

    } else if (valid) {

      CompetenciesAssessment.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });
      
          $('#save').attr('disabled', true);

          window.location = '#/admin-competencies-assessment';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,
            
          });
      
          $('#save').attr('disabled', false);

        }

      }); 
    
    }

  }

});

