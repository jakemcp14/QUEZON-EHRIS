app.controller('SalnController', function($scope, $routeParams, Employee, Select, Saln, $window) {

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    Saln : {

      date : $scope.today

    },

    SalnChildren : [],

    SalnReal : [],

    SalnPersonal : [],

    SalnLiability : [],

    SalnEntity : [],

    SalnRelative : []

  };

  // Employee.get({id:$scope.id},function(e){

  //   $scope.employee = e.data;

  // });

  Select.query({code: 'check-employee-saln', employee_id : $scope.id},function(e){

    Saln.get({id:e.data},function(x){

      $scope.data = x.data;

    });

  }); 

  $scope.print = function(id){
  
    printTable(base + 'print/saln_view/'+$scope.data.Saln.id);

  } 

  $window.scrollTo(0, 0);

});

app.controller('SalnEditController', function($scope, $routeParams, Employee, Select, Saln) {

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {

    Saln : {

      date : $scope.today

    },

    SalnChildren : [],

    SalnReal : [],

    SalnPersonal : [],

    SalnLiability : [],

    SalnEntity : [],

    SalnRelative : []

  };

  // Employee.get({id:$scope.id},function(e){

  //   $scope.employee = e.data;

  // });

  Select.query({code: 'check-employee-saln', employee_id : $scope.id},function(e){

    Saln.get({ id : e.data },function(x){

      $scope.data = x.data;

    });

  }); 

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/generation_ipcr?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/generation_ipcr?print=1');

    }

  }

  $scope.getAge = function(birthdate){

    if (birthdate) {

      const birthDate = new Date(birthdate);

      const today = new Date();

      let age = today.getFullYear() - birthDate.getFullYear();

      const monthDifference = today.getMonth() - birthDate.getMonth();

      if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) {

        age--;

      }

      $scope.children.age = age;

    }

  }

  // add children

  $scope.addChildren = function() {

    $('#children_form').validationEngine('attach');
    
    $scope.children = {};

    $('#add-children-modal').modal('show');

  }
  
  $scope.saveChildren = function(data) {

    valid = $("#children_form").validationEngine('validate');

    if(valid){

      $scope.data.SalnChildren.push(data);
      
      $('#add-children-modal').modal('hide');

    }

  }

  $scope.editChildren = function(index,data) {

    $('#edit_children_form').validationEngine('attach');

    $scope.children = {

      index  : index,

      name   : data.name,

      bdate  : data.bdate,

      age    : data.age,


    };

    $('#edit-children-modal').modal('show');

  }
  
  $scope.updateChildren = function(data) {

    valid = $("#edit_children_form").validationEngine('validate');

    if(valid){

      $scope.data.SalnChildren[data.index] = data;
      
      $('#edit-children-modal').modal('hide');

    }

  }
  
  $scope.removeChildren = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.SalnChildren.splice(index,1);

    }

  }

  // add real property

  $scope.addReal = function() {

    $('#real_form').validationEngine('attach');
    
    $scope.real = {};

    $('#add-real-modal').modal('show');

  }
  
  $scope.saveReal = function(data) {

    valid = $("#real_form").validationEngine('validate');

    if(valid){

      data.assesed_value = number_format(data.assesed_value, 2, '.', '');

      data.market_value = number_format(data.market_value, 2, '.', '');

      data.cost = number_format(data.cost, 2, '.', '');

      $scope.data.SalnReal.push(data);

      $scope.compute();
      
      $('#add-real-modal').modal('hide');

    }

  }

  $scope.editReal = function(index,data) {

    $('#edit_real_form').validationEngine('attach');

    $scope.real = {

      index         : index,

      description   : data.description,

      kind          : data.kind,

      location      : data.location,

      assesed_value : data.assesed_value,

      market_value  : data.market_value,

      year          : data.year,
 
      mode          : data.mode,

      cost          : data.cost,

    };

    $('#edit-real-modal').modal('show');

  }
  
  $scope.updateReal = function(data) {

    valid = $("#edit_real_form").validationEngine('validate');

    if(valid){

      data.assesed_value = number_format(data.assesed_value, 2, '.', '');

      data.market_value = number_format(data.market_value, 2, '.', '');

      data.cost = number_format(data.cost, 2, '.', '');

      $scope.data.SalnReal[data.index] = data;

      $scope.compute();
      
      $('#edit-real-modal').modal('hide');

    }

  }
  
  $scope.removeReal = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.SalnReal.splice(index,1);

      $scope.compute();

    }

  }

  // add personal properties

  $scope.addPersonal = function() {

    $('#personal_form').validationEngine('attach');
    
    $scope.personal = {};

    $('#add-personal-modal').modal('show');

  }
  
  $scope.savePersonal = function(data) {

    valid = $("#personal_form").validationEngine('validate');

    if(valid){

      data.cost = number_format(data.cost, 2, '.', '');

      $scope.data.SalnPersonal.push(data);

      $scope.compute();
      
      $('#add-personal-modal').modal('hide');

    }

  }

  $scope.editPersonal = function(index,data) {

    $('#edit_personal_form').validationEngine('attach');

    $scope.personal = {

      index       : index,

      description : data.description,
 
      year        : data.year,

      cost        : data.cost,


    };

    $('#edit-personal-modal').modal('show');

  }
  
  $scope.updatePersonal = function(data) {

    valid = $("#edit_personal_form").validationEngine('validate');

    if(valid){

      data.cost = number_format(data.cost, 2, '.', '');

      $scope.data.SalnPersonal[data.index] = data;

      $scope.compute();
      
      $('#edit-personal-modal').modal('hide');

    }

  }
  
  $scope.removePersonal = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.SalnPersonal.splice(index,1);

      $scope.compute();

    }

  }

  // add personal properties

  $scope.addLiability = function() {

    $('#liability_form').validationEngine('attach');
    
    $scope.liability = {};

    $('#add-liability-modal').modal('show');

  }
  
  $scope.saveLiability = function(data) {

    valid = $("#liability_form").validationEngine('validate');

    if(valid){

      data.balance = number_format(data.balance, 2, '.', '');

      $scope.data.SalnLiability.push(data);

      $scope.compute();
      
      $('#add-liability-modal').modal('hide');

    }

  }

  $scope.editLiability = function(index,data) {

    $('#edit_liability_form').validationEngine('attach');

    $scope.liability = {

      index       : index,

      nature      : data.nature,
 
      name        : data.name,

      balance     : data.balance,


    };

    $('#edit-liability-modal').modal('show');

  }
  
  $scope.updateLiability = function(data) {

    valid = $("#edit_liability_form").validationEngine('validate');

    if(valid){

      data.balance = number_format(data.balance, 2, '.', '');

      $scope.data.SalnLiability[data.index] = data;

      $scope.compute();
      
      $('#edit-liability-modal').modal('hide');

    }

  }
  
  $scope.removeLiability = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.SalnLiability.splice(index,1);

      $scope.compute();
      
    }

  }

  // add entity

  $scope.addEntity = function() {

    $('#entity_form').validationEngine('attach');
    
    $scope.entity = {};

    $('#add-entity-modal').modal('show');

  }
  
  $scope.saveEntity = function(data) {

    valid = $("#entity_form").validationEngine('validate');

    if(valid){

      $scope.data.SalnEntity.push(data);
      
      $('#add-entity-modal').modal('hide');

    }

  }

  $scope.editEntity = function(index,data) {

    $('#edit_entity_form').validationEngine('attach');

    $scope.entity = {

      index    : index,

      name     : data.name,

      address  : data.address,

      nature   : data.nature,

      date     : data.date,


    };

    $('#edit-entity-modal').modal('show');

  }
  
  $scope.updateEntity = function(data) {

    valid = $("#edit_entity_form").validationEngine('validate');

    if(valid){

      $scope.data.SalnEntity[data.index] = data;
      
      $('#edit-entity-modal').modal('hide');

    }

  }
  
  $scope.removeEntity = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.SalnEntity.splice(index,1);

    }

  }

  // add relative

  $scope.addRelative = function() {

    $('#relative_form').validationEngine('attach');
    
    $scope.relative = {};

    $('#add-relative-modal').modal('show');

  }
  
  $scope.saveRelative = function(data) {

    valid = $("#relative_form").validationEngine('validate');

    if(valid){

      $scope.data.SalnRelative.push(data);
      
      $('#add-relative-modal').modal('hide');

    }

  }

  $scope.editRelative = function(index,data) {

    $('#edit_relative_form').validationEngine('attach');

    $scope.relative = {

      index    : index,

      name         : data.name,

      relationship : data.relationship,
 
      position     : data.position,

      agency       : data.agency,


    };

    $('#edit-relative-modal').modal('show');

  }
  
  $scope.updateRelative = function(data) {

    valid = $("#edit_relative_form").validationEngine('validate');

    if(valid){

      $scope.data.SalnRelative[data.index] = data;
      
      $('#edit-relative-modal').modal('hide');

    }

  }
  
  $scope.removeRelative = function(index) {

    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {

      $scope.data.SalnRelative.splice(index,1);

    }

  }

  $scope.compute =  function(){

    $scope.data.Saln.real_cost = 0;

    if($scope.data.SalnReal.length > 0 ){

      $.each($scope.data.SalnReal,function(i,value){

        $scope.data.Saln.real_cost += parseFloat(value.cost);

      });

    }

    $scope.data.Saln.personal_cost = 0;

    if($scope.data.SalnPersonal.length > 0 ){

      $.each($scope.data.SalnPersonal,function(i,value){

        $scope.data.Saln.personal_cost += parseFloat(value.cost);

      });

    }

    $scope.data.Saln.liability_cost = 0;

    if($scope.data.SalnLiability.length > 0 ){

      $.each($scope.data.SalnLiability,function(i,value){

        $scope.data.Saln.liability_cost += parseFloat(value.balance);

      });

    }

    $scope.data.Saln.total_asset = (parseFloat($scope.data.Saln.real_cost) + parseFloat($scope.data.Saln.personal_cost)) - parseFloat($scope.data.Saln.liability_cost);

  }

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      Saln.update({ id : $scope.data.Saln.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/saln/'+$scope.id;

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