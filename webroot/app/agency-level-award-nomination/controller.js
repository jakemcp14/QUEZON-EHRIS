app.controller('AgencyLevelAwardNominationController', function($scope, AgencyLevelAwardNomination) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    AgencyLevelAwardNomination.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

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

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/agency_level_awards?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/agency_level_awards?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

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

});

app.controller('AgencyLevelAwardNominationAddController', function($scope, AgencyLevelAwardNomination,AgencyLevelAward, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    AgencyLevelAwardNomination: {

      date : $scope.today

    },

    AgencyLevelAwardNominationSub : [],

    AgencyLevelAwardNominationRequirement : [],

    AgencyLevelAwardNominationReward : []

  };

  Select.get({ code: 'agency-nomination-code' }, function(e) {

    $scope.data.AgencyLevelAwardNomination.reference = e.data;

  });

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'agency-level-award-proposals' }, function(e) {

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

  $scope.selectedNominated = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      name : employee.name

    }; 

  }

  $scope.nominatedByData = function(id) {

    $scope.data.AgencyLevelAwardNomination.nominated_by = $scope.employee.name;

    $scope.data.AgencyLevelAwardNomination.nominated_by_id = $scope.employee.id;

  }

  $scope.getAward = function(id){

    $scope.data.AgencyLevelAwardNominationRequirement = [];

    $scope.data.AgencyLevelAwardNominationReward = [];

    $scope.data.AgencyLevelAwardNominationSub = [];
    
    if(id !== undefined && id !== ""){

      AgencyLevelAward.get({ id: id }, function(e) {

        $scope.data.AgencyLevelAwardNomination.type = e.data.AgencyLevelAward.type;

        $scope.data.AgencyLevelAwardNomination.remarks = e.data.AgencyLevelAward.remarks;

        $scope.data.AgencyLevelAwardNominationSub = e.data.AgencyLevelAwardNominationSub;

        if(e.data.AgencyLevelAwardRequirement.length > 0){

          $.each(e.data.AgencyLevelAwardRequirement,function(i,value){

            $scope.data.AgencyLevelAwardNominationRequirement.push({

              criteria : value.criteria,

              attachment : value.attachment

            });

          });
        
        }

        if(e.data.AgencyLevelAwardReward.length > 0){

          $.each(e.data.AgencyLevelAwardReward,function(i,value){

            $scope.data.AgencyLevelAwardNominationReward.push({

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

      $scope.data.AgencyLevelAwardNominationSub.push(data);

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

      $scope.data.AgencyLevelAwardNominationSub[data.index] = data;

      $('#edit-employee-modal').modal('hide');
    
    }

  }  

  $scope.removeEmployee = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.AgencyLevelAwardNominationSub.splice(index,1);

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

      Select.get({ code: 'agency-nomination-code' }, function(e) {

        $scope.data.AgencyLevelAwardNomination.reference = e.data;

        $('#save').attr('disabled', true);

        AgencyLevelAwardNomination.save($scope.data, function(e) {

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

app.controller('AgencyLevelAwardNominationViewController', function($scope, AgencyLevelAwardNomination,AgencyLevelAwardNominationApprove,AgencyLevelAwardNominationDisapprove,AgencyLevelAwardSubRemoveImage,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    AgencyLevelAwardNomination.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getRecommendation($scope.data.AgencyLevelAwardNomination.training_recommendation_id);

    });

  }

  $scope.load();

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        AgencyLevelAwardNomination.remove({ id: data.id }, function(e) {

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

        AgencyLevelAwardNominationApprove.update({ id : data.id }, function(e){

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

        AgencyLevelAwardNominationDisapprove.update({ id : data.id }, function(e){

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

        AgencyLevelAwardSubRemoveImage.delete({ id: image.id }, function(e) {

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

app.controller('AgencyLevelAwardNominationEditController', function($scope, AgencyLevelAwardNomination,AgencyLevelAward,TrainingRecomendation, $routeParams, Select) {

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

    AgencyLevelAwardNomination: {

      date : $scope.today

    },

    AgencyLevelAwardNominationSub : [],

    AgencyLevelAwardNominationRequirement : []

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'agency-level-award-proposals' }, function(e) {

    $scope.proposals = e.data;

  });

  $scope.load = function() {

    AgencyLevelAwardNomination.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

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

    $scope.data.AgencyLevelAwardNomination.nominated_by = $scope.employee.name;

    $scope.data.AgencyLevelAwardNomination.nominated_by_id = $scope.employee.id;

  }

  

  $scope.getAward = function(id){

    $scope.data.AgencyLevelAwardNominationRequirement = [];

    $scope.data.AgencyLevelAwardNominationReward = [];

    if(id !== undefined && id !== ""){

      AgencyLevelAward.get({ id: id }, function(e) {

        $scope.data.AgencyLevelAwardNomination.type = e.data.AgencyLevelAward.type;

        $scope.data.AgencyLevelAwardNomination.remarks = e.data.AgencyLevelAward.remarks;

        $scope.data.AgencyLevelAwardNominationSub = e.data.AgencyLevelAwardNominationSub;

        if(e.data.AgencyLevelAwardRequirement.length > 0){

          $.each(e.data.AgencyLevelAwardRequirement,function(i,value){

            $scope.data.AgencyLevelAwardNominationRequirement.push({

              criteria : value.criteria,

              attachment : value.attachment

            });

          });
        
        }

        if(e.data.AgencyLevelAwardReward.length > 0){

          $.each(e.data.AgencyLevelAwardReward,function(i,value){

            $scope.data.AgencyLevelAwardNominationReward.push({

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

      $scope.data.AgencyLevelAwardNominationSub.push(data);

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

      $scope.data.AgencyLevelAwardNominationSub[data.index] = data;

      $('#edit-employee-modal').modal('hide');
    
    }

  }  

  $scope.removeEmployee = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.AgencyLevelAwardNominationSub.splice(index,1);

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

      AgencyLevelAwardNomination.update({id:$scope.id}, $scope.data, function(e) {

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
