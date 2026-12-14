app.controller('IncentiveController', function($scope, Incentive) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Incentive.query(options, function(e) {

      if (e.ok) {

        $scope.incentives = e.data;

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
    

      printTable(base + 'print/incentives?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/incentives?print=1');

    }

  }

  // remove 

  $scope.remove = function(data) {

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

app.controller('IncentiveAddController', function($scope, Incentive, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Incentive : {

      date : $scope.today

    },

    IncentiveSub : [],

    IncentiveRequirement : [],

    IncentiveReward : [],

    IncentiveImage :[]

  };

  Select.get({code: 'incentive-code'}, function(e) {

    $scope.data.Incentive.code = e.data;

  });

  Select.get({ code: 'incentive' }, function(e) {

    $scope.award = e.data;

  });

  $scope.getType = function(id){

    if($scope.award.length > 0){

      $.each($scope.award,function(i,val){

        if(id == val.id){

          $scope.data.Incentive.type = val.value;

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

      $scope.data.IncentiveRequirement.push(data);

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

      $scope.data.IncentiveRequirement[data.index] = data;

      $('#edit-requirement-modal').modal('hide');
    
    }

  }  

  $scope.removeRequirement = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.IncentiveRequirement.splice(index,1);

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

      $scope.data.IncentiveReward.push(data);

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

      $scope.data.IncentiveReward[data.index] = data;

      $('#edit-reward-modal').modal('hide');
    
    }

  }  

  $scope.removeReward = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.IncentiveReward.splice(index,1);

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $('#save').attr('disabled', true);

      Select.get({code: 'incentive-code'}, function(e) {
  
        Incentive.save($scope.data, function(e) {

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

app.controller('IncentiveViewController', function($scope, Incentive,IncentiveSubRemoveImage,IncentiveApprove,IncentiveDisapprove,$routeParams) {

  $scope.id = $routeParams.id;

  // load 
  $scope.load = function() {

    Incentive.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.incentiveImage = e.incentiveImage;

    });

  }

  $scope.load();

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve ' + data.Employee.employeeNumber + '?', function(b){

      if(b) {

        IncentiveApprove.update({ id : data.id }, function(e){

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

        IncentiveDisapprove.update({ id : data.id }, function(e){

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

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.Incentive_person_name +' ?', function(c) {

      if (c) {

        Incentive.remove({ id: data.id }, function(e) {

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

  $scope.removeImage = function(index,image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function(b) {

      if (b) {

        IncentiveSubRemoveImage.delete({ id: image.id }, function(e) {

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

app.controller('IncentiveEditController', function($scope, Incentive, $routeParams, IncentiveImage, IncentiveRemoveImage, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Incentive : {

      date : $scope.today

    },

    IncentiveSub : [],

    IncentiveRequirement : [],

    IncentiveReward : [],

    IncentiveImage :[]

  };

  Select.get({ code: 'offices' },function(e){

    $scope.offices = e.data;

  });

  Select.get({ code: 'incentive' }, function(e) {

    $scope.award = e.data;

  });

  // load 
  $scope.load = function() {

    Incentive.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.incentiveImage = e.incentiveImage;

    });

  }

  $scope.load();

  $scope.getType = function(id){

    if($scope.award.length > 0){

      $.each($scope.award,function(i,val){

        if(id == val.id){

          $scope.data.Incentive.type = val.value;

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

      $scope.data.IncentiveRequirement.push(data);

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

      $scope.data.IncentiveRequirement[data.index] = data;

      $('#edit-requirement-modal').modal('hide');
    
    }

  }  

  $scope.removeRequirement = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.IncentiveRequirement.splice(index,1);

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

      $scope.data.IncentiveReward.push(data);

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

      $scope.data.IncentiveReward[data.index] = data;

      $('#edit-reward-modal').modal('hide');
    
    }

  }  

  $scope.removeReward = function(index,data) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.IncentiveReward.splice(index,1);

    }

  }

  $scope.save = function() {
 
    valid = $("#form").validationEngine('validate');
 
    if (valid) {
      
      Incentive.update({id:$scope.id}, $scope.data, function(e) {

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
