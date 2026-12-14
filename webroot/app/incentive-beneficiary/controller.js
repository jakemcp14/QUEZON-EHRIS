app.controller('IncentiveBeneficiaryController', function($scope, IncentiveBeneficiary, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    IncentiveBeneficiary.query(options, function(e) {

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
    

      printTable(base + 'print/incentive_beneficiary?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/incentive_beneficiary?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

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

app.controller('IncentiveBeneficiaryAddController', function($scope, IncentiveBeneficiary,AgencyLevelAward, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    IncentiveBeneficiary: {

      date : $scope.today

    },

    IncentiveBeneficiarySub : [],

    IncentiveRequirement : [],

    IncentiveReward : [],

  };

  Select.get({ code: 'incentive-beneficiary-code' }, function(e) {

    $scope.data.IncentiveBeneficiary.reference = e.data;

  });

  Select.get({ code: 'incentive-nomination' },function(e){

    $scope.nominations = e.data;

  });

  $scope.getNomination = function(id){

    $scope.data.IncentiveBeneficiarySub = [];

    $scope.data.IncentiveRequirement = [];

    $scope.data.IncentiveReward = [];

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.IncentiveRequirement = value.requirements;
          
          $scope.data.IncentiveReward = value.rewards;

          $scope.data.IncentiveBeneficiary.nominated_by_id = value.main.nominated_by_id;

          $scope.data.IncentiveBeneficiary.nominated_by = value.main.nominated_by;

          $scope.data.IncentiveBeneficiary.officeId = value.main.officeId;

          $scope.data.IncentiveBeneficiary.incentive_id = value.main.award_id;

          if(value.subs.length > 0){

            $.each(value.subs,function(ii,values){

              $scope.data.IncentiveBeneficiarySub.push({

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

    for (i in $scope.data.IncentiveBeneficiarySub) {

      $scope.data.IncentiveBeneficiarySub[i].checked = bool;

      $scope.data.AgencyLevelAwardBeneficiarySub[i].reward = 0.00;

    }

  }

  $scope.convert = function(sub){

    if($scope.data.IncentiveBeneficiarySub.length > 0){

      $.each($scope.data.IncentiveBeneficiarySub,function(i,value){

        reward = number_format(value.reward, 2, '.', '');

        $scope.data.IncentiveBeneficiarySub[i]['reward'] = reward;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'incentive-beneficiary-code' }, function(e) {

        $scope.data.IncentiveBeneficiary.reference = e.data;

        $('#save').attr('disabled', true);

        $scope.convert();

        IncentiveBeneficiary.save($scope.data, function(e) {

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

app.controller('IncentiveBeneficiaryViewController', function($scope, IncentiveBeneficiary,Select,TrainingRecomendation,IncentiveBeneficiaryApprove,IncentiveBeneficiaryDisapproved,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    IncentiveBeneficiary.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.AgencyLevelAwardBeneficiarySub = e.data.AgencyLevelAwardBeneficiarySubEdit;

      console.log($scope.data);
      
      Select.get({ code: 'incentive-nomination',id : $scope.data.IncentiveBeneficiary.nomination_id },function(e){

        $scope.nominations = e.data;

        $scope.getNominationLoad($scope.data.IncentiveBeneficiary.nomination_id);

      });

    });

  }

  $scope.load();

  $scope.getNominationLoad = function(id){

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){

          $scope.data.IncentiveRequirement = value.requirements;
          
          $scope.data.IncentiveReward = value.rewards;

        }

      });

    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        IncentiveBeneficiary.remove({ id: data.id }, function(e) {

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

        IncentiveBeneficiaryApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Incentive Beneficiary has been approved.'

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

            IncentiveBeneficiaryDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Incentive Beneficiary has been disapproved.'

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

app.controller('IncentiveBeneficiaryEditController', function($scope, IncentiveBeneficiary,TrainingRecomendation, $routeParams, Select) {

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

    IncentiveBeneficiary: {

      date : $scope.today

    },

    IncentiveBeneficiarySub : [],

    IncentiveRequirement : [],

    IncentiveReward : []

  };

  $scope.load = function() {

    IncentiveBeneficiary.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      Select.get({ code: 'incentive-nomination',id : $scope.data.IncentiveBeneficiary.nomination_id },function(e){

        $scope.nominations = e.data;

        $scope.getNominationLoad($scope.data.IncentiveBeneficiary.nomination_id);

      });

    });

  }

  $scope.getNominationLoad = function(id){

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){

          $scope.data.IncentiveRequirement = value.requirements;
          
          $scope.data.IncentiveReward = value.rewards;

        }

      });

    }

  }

  $scope.load();

  $scope.getNomination = function(id){

    $scope.data.IncentiveBeneficiarySub = [];

    $scope.data.IncentiveRequirement = [];

    $scope.data.IncentiveReward = [];

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.IncentiveRequirement = value.requirements;
          
          $scope.data.IncentiveReward = value.rewards;

          $scope.data.IncentiveBeneficiary.nominated_by_id = value.main.nominated_by_id;

          $scope.data.IncentiveBeneficiary.nominated_by = value.main.nominated_by;

          $scope.data.IncentiveBeneficiary.officeId = value.main.officeId;

          $scope.data.IncentiveBeneficiary.incentive_id = value.main.award_id;

          if(value.subs.length > 0){

            $.each(value.subs,function(ii,values){

              $scope.data.IncentiveBeneficiarySub.push({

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

    for (i in $scope.data.IncentiveBeneficiarySub) {

      $scope.data.IncentiveBeneficiarySub[i].checked = bool;

      $scope.data.IncentiveBeneficiarySub[i].reward = 0.00;

    }

  }

  $scope.convert = function(sub){

    if($scope.data.IncentiveBeneficiarySub.length > 0){

      $.each($scope.data.IncentiveBeneficiarySub,function(i,value){

        reward = number_format(value.reward, 2, '.', '');

        $scope.data.IncentiveBeneficiarySub[i]['reward'] = reward;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.convert();

      IncentiveBeneficiary.update({id:$scope.id}, $scope.data, function(e) {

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