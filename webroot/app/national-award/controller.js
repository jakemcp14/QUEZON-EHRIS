app.controller('NationalAwardController', function($scope, NationalAward,AgencyLevelAward,Incentive) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.getNational = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    NationalAward.query(options, function(e) {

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

    AgencyLevelAward.query(options, function(e) {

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

    Incentive.query(options, function(e) {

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
    

      printTable(base + 'print/national_awards?print=1' + $scope.conditionsPrintNational);

    }else{

      printTable(base + 'print/national_awards?print=1');

    }

  }

  $scope.printAgency = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/agency_level_awards?print=1' + $scope.conditionsPrintAgency);

    }else{

      printTable(base + 'print/agency_level_awards?print=1');

    }

  }

  $scope.printIncentive = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/incentives?print=1' + $scope.conditionsPrintIncentive);

    }else{

      printTable(base + 'print/incentives?print=1');

    }

  }

  // remove 

  $scope.removeNational = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        NationalAward.remove({ id: data.id }, function(e) {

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

        AgencyLevelAward.remove({ id: data.id }, function(e) {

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

        Incentive.remove({ id: data.id }, function(e) {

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

app.controller('NationalAwardAddController', function($scope, NationalAward, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    NationalAward : {

      date : $scope.today

    },

    NationalAwardRequirement : [],

    NationalAwardReward : [],

    NationalAwardImage :[]

  };

  Select.get({code: 'national-award-code'}, function(e) {

    $scope.data.NationalAward.code = e.data;

  });

  Select.get({ code: 'award' }, function(e) {

    $scope.award = e.data;

  });

  $scope.getType = function(id){

    if($scope.award.length > 0){

      $.each($scope.award,function(i,val){

        if(id == val.id){

          $scope.data.NationalAward.type = val.value;

        }

      });

    }

  }

  $scope.addRequirement = function() {

    $('#add-requirement-form').validationEngine('attach');

    $scope.requirement = {};

    $('#add-requirement-modal').modal('show');

  } 

  $scope.saveRequirement = function (data) {

    valid = $("#add-requirement-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardRequirement.push(data);

      $('#add-requirement-modal').modal('hide');
    
    }

  }  

  $scope.editRequirement = function(index,data) {

    $('#edit-requirement-form').validationEngine('attach');

    $scope.requirement = {

      index : index,

      requirement : data.requirement,

      qualification : data.qualification,

      attachment : data.attachment

    };

    $('#edit-requirement-modal').modal('show');

  } 

  $scope.updateRequirement = function (data) {

    valid = $("#edit-requirement-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardRequirement[data.index] = data;

      $('#edit-requirement-modal').modal('hide');
    
    }

  }  

  $scope.removeRequirement = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.NationalAwardRequirement.splice(index,1);

    }

  }

  $scope.addReward = function() {

    $('#add-reward-form').validationEngine('attach');

    $scope.reward = {};

    $('#add-reward-modal').modal('show');

  } 

  $scope.saveReward = function (data) {

    valid = $("#add-reward-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardReward.push(data);

      $('#add-reward-modal').modal('hide');
    
    }

  }  

  $scope.editReward = function(index,data) {

    $('#edit-reward-form').validationEngine('attach');

    $scope.reward = {

      index : index,

      reward : data.reward

    };

    $('#edit-reward-modal').modal('show');

  } 

  $scope.updateReward = function (data) {

    valid = $("#edit-reward-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardReward[data.index] = data;

      $('#edit-reward-modal').modal('hide');
    
    }

  }  

  $scope.removeReward = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.NationalAwardReward.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $('#save').attr('disabled', true);

      Select.get({code: 'national-award-code'}, function(e) {

        $scope.data.NationalAward.code = e.data;
  
        NationalAward.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/national-award';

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

app.controller('NationalAwardViewController', function($scope, NationalAward, $routeParams) {

  $scope.id = $routeParams.id;

  // load 
  $scope.load = function() {

    NationalAward.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.nationalawardImage = e.nationalawardImage;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.NationalAward_person_name +' ?', function(c) {

      if (c) {

        NationalAward.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/national-award";

          }

        });

      }

    });

  } 

});

app.controller('NationalAwardEditController', function($scope, NationalAward, $routeParams, NationalAwardImage, NationalAwardRemoveImage, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    NationalAward : {

      date : $scope.today

    },

    NationalAwardRequirement : [],

    NationalAwardReward : [],

    NationalAwardImage :[]

  };

  // load 
  $scope.load = function() {

    NationalAward.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      console.log($scope.data);

      $scope.nationalawardImage = e.nationalawardImage;

    });

  }


  Select.get({ code: 'award' }, function(e) {

    $scope.award = e.data;

  });

  $scope.getType = function(id){

    if($scope.award.length > 0){

      $.each($scope.award,function(i,val){

        if(id == val.id){

          $scope.data.NationalAward.type = val.value;

        }

      });

    }

  }

  $scope.load();

  $scope.addRequirement = function() {

    $('#add-requirement-form').validationEngine('attach');

    $scope.requirement = {};

    $('#add-requirement-modal').modal('show');

  } 

  $scope.saveRequirement = function (data) {

    valid = $("#add-requirement-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardRequirement.push(data);

      $('#add-requirement-modal').modal('hide');
    
    }

  }  

  $scope.editRequirement = function(index,data) {

    $('#edit-requirement-form').validationEngine('attach');

    $scope.requirement = {

      index : index,

      requirement : data.requirement,

      qualification : data.qualification,

      attachment : data.attachment

    };

    $('#edit-requirement-modal').modal('show');

  } 

  $scope.updateRequirement = function (data) {

    valid = $("#edit-requirement-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardRequirement[data.index] = data;

      $('#edit-requirement-modal').modal('hide');
    
    }

  }  

  $scope.removeRequirement = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.NationalAwardRequirement.splice(index,1);

    }

  }

  $scope.addReward = function() {

    $('#add-reward-form').validationEngine('attach');

    $scope.reward = {};

    $('#add-reward-modal').modal('show');

  } 

  $scope.saveReward = function (data) {

    valid = $("#add-reward-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardReward.push(data);

      $('#add-reward-modal').modal('hide');
    
    }

  }  

  $scope.editReward = function(index,data) {

    $('#edit-reward-form').validationEngine('attach');

    $scope.reward = {

      index : index,

      reward : data.reward

    };

    $('#edit-reward-modal').modal('show');

  } 

  $scope.updateReward = function (data) {

    valid = $("#edit-reward-form").validationEngine('validate');

    if (valid) {

      $scope.data.NationalAwardReward[data.index] = data;

      $('#edit-reward-modal').modal('hide');
    
    }

  }  

  $scope.removeReward = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.NationalAwardReward.splice(index,1);

    }

  }

  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if (valid) {
 
      NationalAward.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/national-award';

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
