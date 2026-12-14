app.controller('NationalAwardNominationController', function($scope, NationalAwardNomination,AgencyLevelAwardNomination,IncentiveNomination,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.getNational = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    NationalAwardNomination.query(options, function(e) {

      if (e.ok) {

        $scope.nationals = e.data;

        $scope.conditionsPrintNational = e.conditionsPrint;

        $scope.paginatorNational = e.paginator;

        $scope.pagesNational = paginator($scope.paginatorNational, 5);

      }

    });

  }

  $scope.getAgency = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    AgencyLevelAwardNomination.query(options, function(e) {

      if (e.ok) {

        $scope.agencies = e.data;

        $scope.conditionsPrintAgency = e.conditionsPrint;

        $scope.paginatorAgency = e.paginator;

        $scope.pagesAgency = paginator($scope.paginatorAgency, 5);

      }

    });

  }

  $scope.getIncentive = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    IncentiveNomination.query(options, function(e) {

      if (e.ok) {

        $scope.incentives = e.data;

        $scope.conditionsPrintIncentive = e.conditionsPrint;

        $scope.paginatorIncentive = e.paginator;

        $scope.pagesIncentive = paginator($scope.paginatorIncentive, 5);

      }

    });

  }

  $scope.load = function(options){

    options = typeof options !== 'undefined' ?  options : {};

    $scope.getNational(options);

    $scope.getAgency(options);

    $scope.getIncentive(options);

  }
  
  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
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
 
    $('.input-daterange').datepicker({format: 'mm/dd/yyyy'});

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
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
    
      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');
    
    }

    $scope.load({

      date : $scope.dateToday,

      startDate : $scope.startDate,

      endDate : $scope.endDate

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.printNational = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/national_award_nomination?print=1' + $scope.conditionsPrintNational);

    }else{

      printTable(base + 'print/national_award_nomination?print=1');

    }

  }

  $scope.printAgency = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/agency_level_award_nomination?print=1' + $scope.conditionsPrintAgency);

    }else{

      printTable(base + 'print/agency_level_award_nomination?print=1');

    }

  }

  $scope.printIncentive = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/incentive_nomination?print=1' + $scope.conditionsPrintIncentive);

    }else{

      printTable(base + 'print/incentive_nomination?print=1');

    }

  }

  // remove 

  $scope.removeNational = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        NationalAwardNomination.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

  $scope.removeAgency = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        AgencyLevelAwardNomination.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

  $scope.removeIncentive = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        IncentiveNomination.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

});

app.controller('NationalAwardNominationAddController', function($scope, NationalAwardNomination,NationalAward, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    NationalAwardNomination: {

      date : $scope.today

    },

    NationalAwardNominationSub : [],

    NationalAwardNominationRequirement : [],

    NationalAwardNominationReward : []

  };

  Select.get({ code: 'national-nomination-code' }, function(e) {

    $scope.data.NationalAwardNomination.reference = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'loyalty-awardee' },function(e){

    $scope.employees_awardee = e.data;

  });



  Select.get({ code: 'national-award-proposals' }, function(e) {

    $scope.proposals = e.data;

  });



  $scope.searchNominee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.getPosition = function(data){

    
    $scope.filterData = $scope.employees_awardee.filter(function(emp) {
      if (emp.id == data) {
        $scope.record.position = emp.position;
        

        $scope.employee_name = emp.value;
        
        return true; 
      }
      return false; 
    });
    




  }

  $scope.selectedNominated = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      name : employee.name

    }; 

  }

  $scope.nominatedByData = function(id) {

    $scope.data.NationalAwardNomination.nominated_by = $scope.employee.name;

    $scope.data.NationalAwardNomination.nominated_by_id = $scope.employee.id;

  }

  $scope.getAward = function(id){

    $scope.data.NationalAwardNominationRequirement = [];

    $scope.data.NationalAwardNominationReward = [];

    $scope.data.NationalAwardNominationSub = [];
    
    if(id !== undefined && id !== ""){

      NationalAward.get({ id: id }, function(e) {

        $scope.data.NationalAwardNomination.type = e.data.NationalAward.type;

        $scope.data.NationalAwardNomination.remarks = e.data.NationalAward.remarks;

        $scope.data.NationalAwardNominationSub = e.data.NationalAwardNominationSub;

        if(e.data.NationalAwardRequirement.length > 0){

          $.each(e.data.NationalAwardRequirement,function(i,value){

            $scope.data.NationalAwardNominationRequirement.push({

              criteria : value.criteria,

              attachment : value.attachment

            });

          });
        
        }

        if(e.data.NationalAwardReward.length > 0){

          $.each(e.data.NationalAwardReward,function(i,value){

            $scope.data.NationalAwardNominationReward.push({

              reward : value.reward

            });

          });
        
        }

      });

    }

  }

  $scope.addEmployee = function() {

    $('#add-employee-form').validationEngine('attach');

    $scope.record = {
        
      // name: $scope.employee_name
      
    };

    console.log($scope.record );
    

    $('#add-employee-modal').modal('show');

  } 

  $scope.saveEmployee = function (data) {

    valid = $("#add-employee-form").validationEngine('validate');

    
    if (valid) {


      $scope.data.NationalAwardNominationSub.push(
        {
          position: data.position,
          employee_id: data.employee_id,
          employee_name: $scope.employee_name
        }
      );


    //  console.log($scope.data.NationalAwardNominationSub);
     

        

      $('#add-employee-modal').modal('hide');
    
    }

  }  

  $scope.editEmployee = function(index,data) {

    $('#edit-employee-form').validationEngine('attach');

    $scope.record = {

      index : index,

      employee_id : data.employee_id,

      employee_name : data.employee_name,

      position : data.position

    };

    $('#edit-employee-modal').modal('show');

  } 

  $scope.updateEmployee = function (data) {

    valid = $("#edit-employee-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardNominationSub[data.index] = data;

      $('#edit-employee-modal').modal('hide');
    
    }

  }  

  $scope.removeEmployee = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.NationalAwardNominationSub.splice(index,1);

    }

  }

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      position : employee.position,

      personal_email : employee.personal_email,

      contact_no : employee.contact_no,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.record.employee_id = $scope.employee.id;

    $scope.record.employee_name = $scope.employee.name;

    $scope.record.position = $scope.employee.position;

    $scope.record.contact_no = $scope.employee.contact_no;

    $scope.record.email = $scope.employee.personal_email;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'national-nomination-code' }, function(e) {

        $scope.data.NationalAwardNomination.reference = e.data;


 
        

        $('#save').attr('disabled', true);

        NationalAwardNomination.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/national-award-nomination';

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

app.controller('NationalAwardNominationViewController', function($scope, NationalAwardNomination,NationalAwardNominationApprove,NationalAwardNominationDisapprove,NationalAwardNominationSubRemoveImage,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    NationalAwardNomination.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getRecommendation($scope.data.NationalAwardNomination.training_recommendation_id);

    });

  }

  $scope.getRecommendation = function(id){

    if(id !== undefined && id !== ""){

      NationalAward.get({ id: id }, function(e) {

        $scope.data.NationalAwardNominationSub = e.data.NationalAwardNominationSub;

      });

    }

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        NationalAwardNomination.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/national-award-nomination";

          }

        });

      }

    });

  } 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve ' + data.Employee.employeeNumber + '?', function(b){

      if(b) {

        NationalAwardNominationApprove.update({ id : data.id }, function(e){

          if(e.ok){

            $.gritter.add({ 

              title: 'Successful!', 

              text: e.msg 

            });

            $scope.load();

          }   

        });

      }

    });

  }

  $scope.disapprove = function(data){

    bootbox.confirm('Are you sure you want to disapprove ' + data.Employee.employeeNumber + '?', function(b){

      if(b) {

        NationalAwardNominationDisapprove.update({ id : data.id }, function(e){

          if(e.ok){

            $.gritter.add({ 

              title: 'Successful!', 

              text: e.msg 

            });

            $scope.load();

          }   

        });

      }

    });

  }

  $scope.print_nominee = function(data){

    if($scope.data.TrainingTitle.ld_type == 'LOCAL TRAINING'){

      printTable(base + 'print/ltes_form/' + $scope.id + '?employee_id=' + data.employee_id);

    }else{

      printTable(base + 'print/ses_form/' + $scope.id + '?employee_id=' + data.employee_id);

    }

  }

  $scope.print = function(){

    printTable(base + 'print/print_nomination/' + $scope.id);

  }

  $scope.removeImage = function(index,image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function(b) {

      if (b) {

        NationalAwardNominationSubRemoveImage.delete({ id: image.id }, function(e) {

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

});

app.controller('NationalAwardNominationEditController', function($scope, NationalAwardNomination,NationalAward,TrainingRecomendation, $routeParams, Select) {

  $('#form').validationEngine('attach');

  modalMaxHeight();

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    NationalAwardNomination: {

      date : $scope.today

    },

    NationalAwardNominationSub : [],

    NationalAwardNominationRequirement : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'national-award-proposals' }, function(e) {

    $scope.proposals = e.data;

  });

  $scope.load = function() {

    NationalAwardNomination.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }


  Select.get({ code: 'loyalty-awardee' },function(e){

    $scope.employees_awardee = e.data;

  });


  $scope.load();



  $scope.getPosition = function(data){

    
    $scope.filterData = $scope.employees_awardee.filter(function(emp) {
      if (emp.id == data) {
        $scope.record.position = emp.position;
        

        $scope.employee_name = emp.value;
        
        return true; 
      }
      return false; 
    });
    
  }

  $scope.searchNominee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedNominated = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      name : employee.name

    }; 

  }

  $scope.nominatedByData = function(id) {

    $scope.data.NationalAwardNomination.nominated_by = $scope.employee.name;

    $scope.data.NationalAwardNomination.nominated_by_id = $scope.employee.id;

  }

  

  $scope.getAward = function(id){

    $scope.data.NationalAwardNominationRequirement = [];

    $scope.data.NationalAwardNominationReward = [];

    if(id !== undefined && id !== ""){

      NationalAward.get({ id: id }, function(e) {

        $scope.data.NationalAwardNomination.type = e.data.NationalAward.type;

        $scope.data.NationalAwardNomination.remarks = e.data.NationalAward.remarks;

        $scope.data.NationalAwardNominationSub = e.data.NationalAwardNominationSub;

        if(e.data.NationalAwardRequirement.length > 0){

          $.each(e.data.NationalAwardRequirement,function(i,value){

            $scope.data.NationalAwardNominationRequirement.push({

              criteria : value.criteria,

              attachment : value.attachment

            });

          });
        
        }

        if(e.data.NationalAwardReward.length > 0){

          $.each(e.data.NationalAwardReward,function(i,value){

            $scope.data.NationalAwardNominationReward.push({

              reward : value.reward

            });

          });
        
        }

      });

    }

  }

  $scope.addEmployee = function() {

    $('#add-employee-form').validationEngine('attach');

    $scope.record = {};

    $('#add-employee-modal').modal('show');

  } 

  $scope.saveEmployee = function (data) {

    valid = $("#add-employee-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardNominationSub.push(
        {
          position: data.position,
          employee_id: data.employee_id,
          employee_name: $scope.employee_name
        }
      );


      $('#add-employee-modal').modal('hide');
    
    }

  }  

  $scope.editEmployee = function(index,data) {

    $('#edit-employee-form').validationEngine('attach');


    console.log(data);
    $scope.record = {

      index : index,

      employee_id : data.employee_id,

      employee_name : $scope.employee_name,

      position : data.position

    };

    $('#edit-employee-modal').modal('show');

  } 

  $scope.updateEmployee = function (data) {

    valid = $("#edit-employee-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardNominationSub[data.index] = data;

      $('#edit-employee-modal').modal('hide');
    
    }

  }  

  $scope.removeEmployee = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.NationalAwardNominationSub.splice(index,1);

    }

  }

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      position : employee.position,

      personal_email : employee.personal_email,

      contact_no : employee.contact_no,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.record.employee_id = $scope.employee.id;

    $scope.record.employee_name = $scope.employee.name;

    $scope.record.position = $scope.employee.position;

    $scope.record.contact_no = $scope.employee.contact_no;

    $scope.record.email = $scope.employee.personal_email;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      NationalAwardNomination.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/national-award-nomination';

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