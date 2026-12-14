app.controller('NationalAwardBeneficiaryController', function($scope, NationalAwardBeneficiary,AgencyLevelAwardBeneficiary,IncentiveBeneficiary,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.getNational = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    NationalAwardBeneficiary.query(options, function(e) {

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

    AgencyLevelAwardBeneficiary.query(options, function(e) {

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

    IncentiveBeneficiary.query(options, function(e) {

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
    

      printTable(base + 'print/national_award_beneficiary?print=1' + $scope.conditionsPrintNational);

    }else{

      printTable(base + 'print/national_award_beneficiary?print=1');

    }

  }

  $scope.printAgency = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/agency_level_award_beneficiary?print=1' + $scope.conditionsPrintAgency);

    }else{

      printTable(base + 'print/agency_level_award_beneficiary?print=1');

    }

  }

  $scope.printIncentive = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/incentive_beneficiary?print=1' + $scope.conditionsPrintIncentive);

    }else{

      printTable(base + 'print/incentive_beneficiary?print=1');

    }

  }

  // remove 

  $scope.removeNational = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        NationalAwardBeneficiary.remove({ id: data.id }, function(e) {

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

        AgencyLevelAwardBeneficiary.remove({ id: data.id }, function(e) {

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

        IncentiveBeneficiary.remove({ id: data.id }, function(e) {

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

app.controller('NationalAwardBeneficiaryAddController', function($scope, NationalAwardBeneficiary,NationalAwardNomination, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    NationalAwardBeneficiary: {

      date : $scope.today

    },

    NationalAwardBeneficiarySub : [],

    NationalAwardNominationRequirement : [],

  };

  Select.get({ code: 'national-award-beneficiary-code' }, function(e) {

    $scope.data.NationalAwardBeneficiary.reference = e.data;

  });

  Select.get({ code: 'national-award-nomination' },function(e){

    $scope.nominations = e.data;

  });

  $scope.getNomination = function(id){

    $scope.data.NationalAwardBeneficiarySub = [];

    $scope.data.NationalAwardNominationRequirement = [];

    $scope.data.NationalAwardNominationReward = [];

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.NationalAwardNominationRequirement = value.requirements;
          
          $scope.data.NationalAwardNominationReward = value.rewards;

          $scope.data.NationalAwardBeneficiary.nominated_by_id = value.main.nominated_by_id;

          $scope.data.NationalAwardBeneficiary.nominated_by = value.main.nominated_by;

          $scope.data.NationalAwardBeneficiary.officeId = value.main.officeId;

          $scope.data.NationalAwardBeneficiary.national_award_id = value.main.national_award_id;

          if(value.subs.length > 0){

            $.each(value.subs,function(ii,values){

              $scope.data.NationalAwardBeneficiarySub.push({

                employee_id    : values.employee_id,

                employeeNumber : values.employeeNumber,

                employee_name  : values.employee_name,

                position       : values.position,

                approved_by_id : values.approved_by_id,

                disapproved_by_id : values.disapproved_by_id,

                status         : values.status,

                nomination_sub_id : values.id,

                nomination_sub_id : values.id,

                images         : values.images,

                reward         : 0.00

              });

            });

          }

        }

      });

    }

  }

  $scope.selectall = function() {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.NationalAwardBeneficiarySub) {

      $scope.data.NationalAwardBeneficiarySub[i].checked = bool;

      $scope.data.NationalAwardBeneficiarySub[i].reward = 0.00;

    }

  }

  $scope.convert = function(sub){

    if($scope.data.NationalAwardBeneficiarySub.length > 0){

      $.each($scope.data.NationalAwardBeneficiarySub,function(i,value){

        reward = number_format(value.reward, 2, '.', '');

        $scope.data.NationalAwardBeneficiarySub[i]['reward'] = reward;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'national-award-beneficiary-code' }, function(e) {

        $scope.data.NationalAwardBeneficiary.reference = e.data;

        $('#save').attr('disabled', true);

        $scope.convert();

        NationalAwardBeneficiary.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/national-award-beneficiary';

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

app.controller('NationalAwardBeneficiaryViewController', function($scope, NationalAwardBeneficiary,Select,TrainingRecomendation,NationalAwardBeneficiaryApprove,NationalAwardBeneficiaryDisapproved,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    NationalAwardBeneficiary.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.NationalAwardBeneficiarySub = e.data.NationalAwardBeneficiarySub;
      
      Select.get({ code: 'national-award-nomination',id : $scope.data.NationalAwardBeneficiary.nomination_id },function(e){

        $scope.nominations = e.data;

        $scope.getNominationLoad($scope.data.NationalAwardBeneficiary.nomination_id);

      });

    });

  }

  $scope.load();

  $scope.getNominationLoad = function(id){

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){

          $scope.data.NationalAwardNominationRequirement = value.requirements;
          
          $scope.data.NationalAwardNominationReward = value.rewards;

        }

      });

    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        NationalAwardBeneficiary.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/national-award-beneficiary";

          }

        });

      }

    });

  } 

  $scope.print = function(){

    printTable(base + 'print/print_attendance/' + $scope.id);

  }

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve ' +  data.reference + '?', function(e){

      if(e) {

        NationalAwardBeneficiaryApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'National Award Beneficiary has been approved.'

            });

          }

          window.location = "#/national-award-beneficiary";

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove ' +  data.reference + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            NationalAwardBeneficiaryDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'National Award Beneficiary has been disapproved.'

                });

                $scope.load();

                window.location = "#/national-award-beneficiary";

              }

            });

          }

        });

      }

    });

  }

});

app.controller('NationalAwardBeneficiaryEditController', function($scope, NationalAwardBeneficiary,TrainingRecomendation, $routeParams, Select) {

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

    NationalAwardBeneficiary: {

      date : $scope.today

    },

    NationalAwardBeneficiarySub : [],

    NationalAwardNominationRequirement : [],

  };

  $scope.load = function() {

    NationalAwardBeneficiary.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.NationalAwardBeneficiarySub = e.data.NationalAwardBeneficiarySubEdit;

      Select.get({ code: 'national-award-nomination',id : $scope.data.NationalAwardBeneficiary.nomination_id },function(e){

        $scope.nominations = e.data;

        $scope.getNominationLoad($scope.data.NationalAwardBeneficiary.nomination_id);

      });

    });

  }

  $scope.getNominationLoad = function(id){

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){

          $scope.data.NationalAwardNominationRequirement = value.requirements;

          $scope.data.NationalAwardNominationReward = value.rewards;

        }

      });

    }

  }

  $scope.load();

  $scope.getNomination = function(id){

    $scope.data.NationalAwardBeneficiarySub = [];

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){

          $scope.data.NationalAwardNominationRequirement = value.requirements;
          
          $scope.data.NationalAwardNominationReward = value.rewards;

          $scope.data.NationalAwardBeneficiary.nominated_by_id = value.main.nominated_by_id;

          $scope.data.NationalAwardBeneficiary.nominated_by = value.main.nominated_by;

          $scope.data.NationalAwardBeneficiary.officeId = value.main.officeId;

          $scope.data.NationalAwardBeneficiary.national_award_id = value.main.national_award_id;

          if(value.subs.length > 0){

            $.each(value.subs,function(ii,values){

              $scope.data.NationalAwardBeneficiarySub.push({

                employee_id    : values.employee_id,

                employeeNumber : values.employeeNumber,

                employee_name  : values.employee_name,

                position       : values.position,

                approved_by_id : values.approved_by_id,

                disapproved_by_id : values.disapproved_by_id,

                status         : values.status,

                nomination_sub_id : values.id,

                nomination_sub_id : values.id,

                images         : values.images,

                reward         : 0.00

              });

            });

          }

        }

      });

    }

  }

  $scope.selectall = function() {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.NationalAwardBeneficiarySub) {

      $scope.data.NationalAwardBeneficiarySub[i].checked = bool;

      $scope.data.NationalAwardBeneficiarySub[i].reward = 0.00;

    }

  }

  $scope.convert = function(sub){

    if($scope.data.NationalAwardBeneficiarySub.length > 0){

      $.each($scope.data.NationalAwardBeneficiarySub,function(i,value){

        reward = number_format(value.reward, 2, '.', '');

        $scope.data.NationalAwardBeneficiarySub[i]['reward'] = reward;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.convert();

      NationalAwardBeneficiary.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/national-award-beneficiary';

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