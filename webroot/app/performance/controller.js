app.controller('AssesmentController', function($scope, Assesment) {

  // load data
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Assesment.query(options, function(e) {

      if (e.ok) {

        $scope.assesment = e.data;

        //pagination
        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

    $scope.print = function(){

    if (typeof $scope.strSearch !== 'undefined' && $scope.strSearch !== '')

    printTable(base + 'print/assesment?search='+$scope.strSearch);

    else

    printTable(base + 'print/assesment');

  }

    $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();

    }

  }

  $scope.load();
    // remove 

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        Assesment.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 
});

app.controller('AssesmentAddController', function($scope, Assesment, Select) {

  // $scope.data = {

  //   Description: []

  // };

    $scope.data = {

    Assesment: {

      image: null

    },

    Description: []

  };

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({ code: 'category' }, function(e) {

      $scope.category = e.data;

  });

  Select.get({ code: 'ref_no' }, function(e) {

      $scope.data.Assesment.reference = e.data;

  });

  $scope.addDescription = function() {

    $scope.adata = {};

    $('#add-benificiary-modal').modal('show');  

  }
    //save
  $scope.saveDescription = function(adata){
   
    valid = $("#formModal").validationEngine('validate');

    if(valid){

      $scope.data.Description.push(adata);

      $('#add-benificiary-modal').modal('hide');  

    }
  }

  $scope.editDescription = function(index, data){

    $('#editformModal').validationEngine('attach');

    data.index = index;

    $scope.adata = data;

  $('#edit-benificiary-modal').modal('show');

  }

  //save edit
  $scope.updateDescription = function(data, index) {

    valid = $('#editformModal').validationEngine('validate');

    if(valid){

      $scope.data.Description[data.index] = data;

      $('#edit-benificiary-modal').modal('hide');  

    }

  }

  //remove benificiary
  $scope.removeDescription = function(index){

    $scope.data.Description.splice(index,1);

  }

  $scope.getCategory = function(id){

    if($scope.category.length > 0){

      $.each($scope.category,function(i,val){

        if(id == val.id){

          $scope.data.Assesment.category = val.value;
        }
      });
    }
  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Assesment.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/assesment';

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

app.controller('AssesmentViewController', function($scope, Assesment, $routeParams) {

  $scope.data = {};

  $scope.data.Description = [];

  $scope.id = $routeParams.id;

  // load 
  $scope.load = function() {

    Assesment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        Assesment.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/assesment";

          }

        });

      }

    });

  } 
;

});

app.controller('AssesmentEditController', function($scope, Assesment, $routeParams) {
    
    $scope.id = $routeParams.id;

    $scope.adata = [];

    $scope.data = {

    Description: []

  };

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.addDescription = function() {

    $scope.adata = {};

    $('#add-benificiary-modal').modal('show');  

  }

    //save
  $scope.saveDescription = function(adata){
   
    valid = $("#formModal").validationEngine('validate');

    if(valid){

      $scope.data.Description.push(adata);

      $('#add-benificiary-modal').modal('hide');  

    }
  }


  $scope.editDescription = function(index, data){

    $('#editformModal').validationEngine('attach');

    data.index = index;

    $scope.adata = data;

  $('#edit-benificiary-modal').modal('show');

  }

  //save edit
  $scope.updateDescription = function(data, index) {

    valid = $('#editformModal').validationEngine('validate');

    if(valid){

      $scope.data.Description[data.index] = data;

      $('#edit-benificiary-modal').modal('hide');  

    }

  }

  //remove benificiary
  $scope.removeDescription = function(index){

    $scope.data.Description.splice(index,1);
    
  }


  $("#form").validationEngine('attach');

  // load 
  $scope.load = function() {

    Assesment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.Description = e.data['Description'];

      if($scope.data.Description == null){

        $scope.data.Description  = [];

      }

      $scope.putIndex();

    });

  }

  $scope.load();


  $scope.putIndex = function(){

  if($scope.data.Description.length > 0){

      index = 0;

      $.each($scope.data.Description,function(key,val){

        if(val.visible != 0){

          index += 1;

          $scope.data.Description[key].index = index;
          
        }

      });

    }

  }

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

        Assesment.update({id:$scope.id}, $scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/assesment';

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
