app.controller('AgencyLevelAwardBeneficiaryController', function($scope, AgencyLevelAwardBeneficiary, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    AgencyLevelAwardBeneficiary.query(options, function(e) {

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
    

      printTable(base + 'print/agency_level_award_beneficiary?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/agency_level_award_beneficiary?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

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

});

app.controller('AgencyLevelAwardBeneficiaryAddController', function($scope, AgencyLevelAwardBeneficiary,AgencyLevelAward, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    AgencyLevelAwardBeneficiary: {

      date : $scope.today

    },

    AgencyLevelAwardBeneficiarySub : [],

    AgencyLevelAwardRequirement : [],

    AgencyLevelAwardReward : []

  };

  Select.get({ code: 'agency-level-award-beneficiary-code' }, function(e) {

    $scope.data.AgencyLevelAwardBeneficiary.reference = e.data;

  });

  Select.get({ code: 'agency-level-award-nomination' },function(e){

    $scope.nominations = e.data;

  });

  $scope.getNomination = function(id){

    $scope.data.AgencyLevelAwardBeneficiarySub = [];

    $scope.data.AgencyLevelAwardRequirement = [];

    $scope.data.AgencyLevelAwardReward = [];

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.AgencyLevelAwardRequirement = value.requirements;
          
          $scope.data.AgencyLevelAwardReward = value.rewards;

          $scope.data.AgencyLevelAwardBeneficiary.nominated_by_id = value.main.nominated_by_id;

          $scope.data.AgencyLevelAwardBeneficiary.nominated_by = value.main.nominated_by;

          $scope.data.AgencyLevelAwardBeneficiary.officeId = value.main.officeId;

          $scope.data.AgencyLevelAwardBeneficiary.agency_level_award_id = value.main.award_id;

          if(value.subs.length > 0){

            $.each(value.subs,function(ii,values){

              $scope.data.AgencyLevelAwardBeneficiarySub.push({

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

    for (i in $scope.data.AgencyLevelAwardBeneficiarySub) {

      $scope.data.AgencyLevelAwardBeneficiarySub[i].checked = bool;

      $scope.data.AgencyLevelAwardBeneficiarySub[i].reward = 0.00;

    }

  }

  $scope.convert = function(sub){

    if($scope.data.AgencyLevelAwardBeneficiarySub.length > 0){

      $.each($scope.data.AgencyLevelAwardBeneficiarySub,function(i,value){

        reward = number_format(value.reward, 2, '.', '');

        $scope.data.AgencyLevelAwardBeneficiarySub[i]['reward'] = reward;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'agency-level-award-beneficiary-code' }, function(e) {

        $scope.data.AgencyLevelAwardBeneficiary.reference = e.data;

        $('#save').attr('disabled', true);

        $scope.convert();

        AgencyLevelAwardBeneficiary.save($scope.data, function(e) {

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

app.controller('AgencyLevelAwardBeneficiaryViewController', function($scope, AgencyLevelAwardBeneficiary,Select,TrainingRecomendation,AgencyLevelAwardBeneficiaryApprove,AgencyLevelAwardBeneficiaryDisapproved,$routeParams) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 

  $scope.load = function() {

    AgencyLevelAwardBeneficiary.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.AgencyLevelAwardBeneficiarySub = e.data.AgencyLevelAwardBeneficiarySubEdit;

      console.log($scope.data);
      
      Select.get({ code: 'agency-level-award-nomination',id : $scope.data.AgencyLevelAwardBeneficiary.nomination_id },function(e){

        $scope.nominations = e.data;

        $scope.getNominationLoad($scope.data.AgencyLevelAwardBeneficiary.nomination_id);

      });

    });

  }

  $scope.load();

  $scope.getNominationLoad = function(id){

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){

          $scope.data.AgencyLevelAwardRequirement = value.requirements;

          $scope.data.AgencyLevelAwardReward = value.rewards;

        }

      });

    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.reference +' ?', function(c) {

      if (c) {

        AgencyLevelAwardBeneficiary.remove({ id: data.id }, function(e) {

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

        AgencyLevelAwardBeneficiaryApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Agency Level Award Beneficiary has been approved.'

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

            AgencyLevelAwardBeneficiaryDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Agency Level Award Beneficiary has been disapproved.'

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

app.controller('AgencyLevelAwardBeneficiaryEditController', function($scope, AgencyLevelAwardBeneficiary,TrainingRecomendation, $routeParams, Select) {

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

    AgencyLevelAwardBeneficiary: {

      date : $scope.today

    },

    AgencyLevelAwardBeneficiarySub : [],

    AgencyLevelAwardRequirement : [],

    AgencyLevelAwardReward : []

  };

  $scope.load = function() {

    AgencyLevelAwardBeneficiary.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      Select.get({ code: 'agency-level-award-nomination',id : $scope.data.AgencyLevelAwardBeneficiary.nomination_id },function(e){

        $scope.nominations = e.data;

        $scope.getNominationLoad($scope.data.AgencyLevelAwardBeneficiary.nomination_id);

      });

    });

  }

  $scope.getNominationLoad = function(id){

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){

          $scope.data.AgencyLevelAwardRequirement = value.requirements;

          $scope.data.AgencyLevelAwardReward = value.rewards;

        }

      });

    }

  }

  $scope.load();

  $scope.getNomination = function(id){

    $scope.data.AgencyLevelAwardBeneficiarySub = [];

    $scope.data.AgencyLevelAwardRequirement = [];

    $scope.data.AgencyLevelAwardReward = [];

    if($scope.nominations.length > 0){

      $.each($scope.nominations,function(i,value){

        if(value.id == id){
          
          $scope.data.AgencyLevelAwardRequirement = value.requirements;
          
          $scope.data.AgencyLevelAwardReward = value.rewards;

          $scope.data.AgencyLevelAwardBeneficiary.nominated_by_id = value.main.nominated_by_id;

          $scope.data.AgencyLevelAwardBeneficiary.nominated_by = value.main.nominated_by;

          $scope.data.AgencyLevelAwardBeneficiary.officeId = value.main.officeId;

          $scope.data.AgencyLevelAwardBeneficiary.agency_level_award_id = value.main.award_id;

          if(value.subs.length > 0){

            $.each(value.subs,function(ii,values){

              $scope.data.AgencyLevelAwardBeneficiarySub.push({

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

    for (i in $scope.data.AgencyLevelAwardBeneficiarySub) {

      $scope.data.AgencyLevelAwardBeneficiarySub[i].checked = bool;

      $scope.data.AgencyLevelAwardBeneficiarySub[i].reward = 0.00;

    }

  }

  $scope.convert = function(sub){

    if($scope.data.AgencyLevelAwardBeneficiarySub.length > 0){

      $.each($scope.data.AgencyLevelAwardBeneficiarySub,function(i,value){

        reward = number_format(value.reward, 2, '.', '');

        $scope.data.AgencyLevelAwardBeneficiarySub[i]['reward'] = reward;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.convert();

      AgencyLevelAwardBeneficiary.update({id:$scope.id}, $scope.data, function(e) {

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