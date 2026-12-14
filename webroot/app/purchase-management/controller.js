app.controller('PurchaseManagementsController', function($scope, PurchaseManagement, Select) {

  $scope.get_office = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 1;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.office = e.data;

        $scope.conditionsPrintOffice = e.conditionsPrint;

        // paginator

        $scope.office_paginator  = e.paginator;

        $scope.office_pages = paginator($scope.office_paginator, 5);

      }

    });

  }
  
  $scope.get_equipment = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 2;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.equipment = e.data;

        $scope.conditionsPrintEquipment = e.conditionsPrint;
        // paginator

        $scope.equipment_paginator  = e.paginator;

        $scope.equipment_pages = paginator($scope.equipment_paginator, 5);

      }

    });

  }

  $scope.get_fixture = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 3;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.fixture = e.data;

        $scope.conditionsPrintFixture = e.conditionsPrint;

        // paginator

        $scope.fixture_paginator  = e.paginator;

        $scope.fixture_pages = paginator($scope.fixture_paginator, 5);

      }

    });

  }

  $scope.get_marketing = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 4;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.marketing = e.data;

        $scope.conditionsPrintMarketing = e.conditionsPrint;

        // paginator

        $scope.marketing_paginator  = e.paginator;

        $scope.marketing_pages = paginator($scope.marketing_paginator, 5);

      }

    });

  }

  $scope.get_vehicle = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 5;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.vehicle = e.data;

        $scope.conditionsPrintVehicle = e.conditionsPrint;

        // paginator

        $scope.vehicle_paginator  = e.paginator;

        $scope.vehicle_pages = paginator($scope.vehicle_paginator, 5);

      }

    });

  }

  $scope.get_benefit = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 6;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.benefit = e.data;

        $scope.conditionsPrintBenefit = e.conditionsPrint;

        // paginator

        $scope.benefit_paginator  = e.paginator;

        $scope.benefit_pages = paginator($scope.benefit_paginator, 5);

      }

    });

  }

  $scope.get_irsupplies = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = 7;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.irsupplies = e.data;

        $scope.conditionsPrintIrsupplies = e.conditionsPrint;

        // paginator

        $scope.irsupplies_paginator  = e.paginator;

        $scope.irsupplies_pages = paginator($scope.irsupplies_paginator, 5);

      }

    });

  }

  $scope.load = function(options){

    $scope.get_office(options);

    $scope.get_equipment(options);

    $scope.get_fixture(options);

    $scope.get_marketing(options);

    $scope.get_vehicle(options);

    $scope.get_benefit(options);

    $scope.get_irsupplies(options);

  }

  $scope.load();

  $scope.reload = function(){

    $scope.searchTxt = null;

    $scope.get_office();

    $scope.get_equipment();

    $scope.marketing();

    $scope.get_fixture();

    $scope.get_vehicle();

    $scope.get_benefit();

    $scope.get_irsupplies();

  }

  $scope.searching = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();

    }

  }

  $scope.print = function(){

    if (typeof $scope.conditionsPrintOffice !== 'undefined' && $scope.conditionsPrintOffice !== ''){

      printTable(base + 'print/office?print=1' + $scope.conditionsPrintOffice);
    
    }else{

      printTable(base + 'print/office?print=1');

    }

  }

  $scope.print_equipment = function(){

    if (typeof $scope.conditionsPrintEquipment !== 'undefined' && $scope.conditionsPrintEquipment !== ''){

      printTable(base + 'print/office?print=1' + $scope.conditionsPrintEquipment);
    
    }else{

      printTable(base + 'print/office?print=1');

    }

  }

  $scope.print_fixture = function(){

    if (typeof $scope.conditionsPrintFixture !== 'undefined' && $scope.conditionsPrintFixture !== ''){

      printTable(base + 'print/office?print=1' + $scope.conditionsPrintFixture);
    
    }else{

      printTable(base + 'print/office?print=1');

    }

  }

  $scope.print_marketing = function(){

    if (typeof $scope.conditionsPrintMarketing !== 'undefined' && $scope.conditionsPrintMarketing !== ''){

      printTable(base + 'print/office?print=1' + $scope.conditionsPrintMarketing);
    
    }else{

      printTable(base + 'print/office?print=1');

    }

  }

  $scope.print_vehicle = function(){

    if (typeof $scope.conditionsPrintVehicle !== 'undefined' && $scope.conditionsPrintVehicle !== ''){

      printTable(base + 'print/vehicle?print=1' + $scope.conditionsPrintVehicle);
    
    }else{

      printTable(base + 'print/vehicle?print=1');

    }

  }

  $scope.print_benefit = function(){

    if (typeof $scope.conditionsPrintBenefit !== 'undefined' && $scope.conditionsPrintBenefit !== ''){

      printTable(base + 'print/office?print=1' + $scope.conditionsPrintBenefit);
    
    }else{

      printTable(base + 'print/office?print=1');

    }

  }

  // remove

  $scope.remove = function(data) {

    Select.get({ code: 'check-item-id', id: data.id },function(e) {

      $scope.count = e.data;

      if($scope.count < 1) {

        bootbox.confirm('Are you sure you want to delete ' + data.item_name + '?', function(b) {

          if (b) {

            PurchaseManagement.remove({ id: data.id }, function(e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text:   'Data has been deleted!',

                });

                window.location = '#/purchase-management';  

                $scope.load();

              }

            });

          }

        });

      } 

      else {

        $.gritter.add({

          title: 'Warning!',

          text:  'Data cannot be deleted',

        });

      }

    });
    
  }

});

app.controller('PurchaseManagementsAddController', function($scope, PurchaseManagement, Select) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('yyyy-MM-dd');

  $('.datepicker').datepicker({

    format:    'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true,

  });

	$scope.data = {

		Purchase : {

      date : $scope.today

    }

	};

  Select.get({ code: 'item-codes' },function(e) {

    $scope.data.Purchase.item_no = e.data;

  });

	Select.get({ code: 'users-info' },function(e) {

    $scope.data.Purchase.prepared_by = e.data.value;

	});

  $scope.save = function(data){

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.Purchase.um == '' || $scope.data.Purchase.um == null){

        $.gritter.add({

          title: 'Warning!',

          text:'Please selec UM to proceed.'

        });

      }else{

        Select.get({ code: 'item-codes' },function(e) {

          $scope.data.Purchase.item_no = e.data;

          $('#save').attr('disabled', true);

          $scope.data.Purchase.type = 1;

          PurchaseManagement.save($scope.data , function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:e.msg

              });

              window.location = '#/purchase-management'; 

            }else {

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

              $('#save').attr('disabled', false);

            }

          });

        });

      }

    }

  }

});

app.controller('PurchaseManagementsEquipmentAddController', function($scope, PurchaseManagement, Select) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('yyyy-MM-dd');

  $('.datepicker').datepicker({

    format:    'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true,

  });


  $scope.data = {

    Purchase : {

      date : $scope.today

    }

  };

  Select.get({ code: 'equip-codes' },function(e) {

    $scope.data.Purchase.item_no = e.data;

  });

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.Purchase.prepared_by = e.data.value;

  });

  $scope.save = function(data){

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.Purchase.um == '' || $scope.data.Purchase.um == null){

        $.gritter.add({

          title: 'Warning!',

          text:'Please selec UM to proceed.'

        });

      }else{

        Select.get({ code: 'equip-codes' },function(e) {

          $scope.data.Purchase.item_no = e.data;

          $('#save').attr('disabled', true);

          $scope.data.Purchase.type = 2;

          PurchaseManagement.save($scope.data , function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:e.msg

              });

              window.location = '#/purchase-management'; 

            }else {

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

              $('#save').attr('disabled', false);

            }

          });

        });

      }

    }

  }

});

app.controller('PurchaseManagementsAddFixtureController', function($scope, PurchaseManagement, Select) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('yyyy-MM-dd');

  $('.datepicker').datepicker({

    format:    'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Purchase:{}

  };

  Select.get({ code: 'fix-codes' },function(e) {

    $scope.data.Purchase.item_no = e.data;

  });

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.Purchase.prepared_by = e.data.value;

  });

  $scope.save = function(data){

    $scope.data.Purchase.date=$scope.today; 

    $scope.data.Purchase.type=3;

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.Purchase.um == '' || $scope.data.Purchase.um == null){

        $.gritter.add({

          title: 'Warning!',

          text:'Please selec UM to proceed.'

        });

      }else{

        $('#save').attr('disabled', true);

        PurchaseManagement.save($scope.data , function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:e.msg

            });

             window.location = '#/purchase-management'; 

          }else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

            $('#save').attr('disabled', false);

          }

        });

      }

    }

  }

});

app.controller('PurchaseManagementsAddIrsuppliesController', function($scope, PurchaseManagement, Select) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('yyyy-MM-dd');

  $('.datepicker').datepicker({

    format:    'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Purchase:{}

  };

  Select.get({ code: 'irs-codes' },function(e) {

    $scope.data.Purchase.item_no = e.data;

  });

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.Purchase.prepared_by = e.data.value;

  });

  $scope.save = function(data){

    $scope.data.Purchase.date=$scope.today; 

    $scope.data.Purchase.type=7;

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.Purchase.um == '' || $scope.data.Purchase.um == null){

        $.gritter.add({

          title: 'Warning!',

          text:'Please selec UM to proceed.'

        });

      }else{

        $('#save').attr('disabled', true);

        PurchaseManagement.save($scope.data , function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:e.msg

            });

            window.location = '#/purchase-management'; 

          }else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

            $('#save').attr('disabled', false);

          }

        });

      }

    }

  }

});

app.controller('PurchaseManagementsAddMarketingController', function($scope, PurchaseManagement, Select) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('yyyy-MM-dd');

  $('.datepicker').datepicker({

    format:    'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Purchase:{}

  };

  Select.get({ code: 'marketing-codes' },function(e) {

    $scope.data.Purchase.item_no = e.data;

  });

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.Purchase.prepared_by = e.data.value;

  });

  $scope.save = function(data){

    $scope.data.Purchase.date=$scope.today; 

    $scope.data.Purchase.type=4;

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.Purchase.um == '' || $scope.data.Purchase.um == null){

        $.gritter.add({

          title: 'Warning!',

          text:'Please selec UM to proceed.'

        });

      }else{

        $('#save').attr('disabled', true);

        PurchaseManagement.save($scope.data , function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:e.msg

            });

            window.location = '#/purchase-management'; 

          }else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

            $('#save').attr('disabled', false);

          }

        });

      }

    }

  }

});

app.controller('PurchaseManagementsAddVehicleController', function($scope, PurchaseManagement, Select) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('yyyy-MM-dd');

  $('.datepicker').datepicker({

    format:    'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Purchase:{}

  };

  Select.get({ code: 'v-codes' },function(e) {

    $scope.data.Purchase.unit_id = e.data;

  });

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.Purchase.prepared_by = e.data.value;

  });

  $scope.save = function(data){

    $scope.data.Purchase.date=$scope.today; 

    $scope.data.Purchase.type=5;

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PurchaseManagement.save($scope.data , function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:e.msg

          });

          window.location = '#/purchase-management'; 

        }else {

          $.gritter.add({

            title: 'Warning!',

            text: e.msg

          });

          $('#save').attr('disabled', false);

        }

      });

    }

  }

});
app.controller('PurchaseManagementsAddBenefitController', function($scope, PurchaseManagement, Select) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('yyyy-MM-dd');

  $('.datepicker').datepicker({

    format:    'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Purchase:{}

  };

  Select.get({ code: 'benefit-codes' },function(e) {

    $scope.data.Purchase.item_no = e.data;

  });

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.Purchase.prepared_by = e.data.value;

  });

  $scope.save = function(data){

    $scope.data.Purchase.date=$scope.today; 

    $scope.data.Purchase.type=6;

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.Purchase.um == '' || $scope.data.Purchase.um == null){

        $.gritter.add({

          title: 'Warning!',

          text:'Please selec UM to proceed.'

        });

      }else{

        $('#save').attr('disabled', true);

        PurchaseManagement.save($scope.data , function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:e.msg

            });

            window.location = '#/purchase-management'; 

          }else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

            $('#save').attr('disabled', false);

          }

        });

      }

    }

  }

});

app.controller('PurchaseManagementsViewController', function($scope, $routeParams, PurchaseManagement, Select) {

  $scope.id = $routeParams.id;

  // load inventories

  $scope.load = function() {

    PurchaseManagement.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove

  $scope.remove = function(data) {

    Select.get({ code: 'check-item-id', id: data.id },function(e) {

      $scope.count = e.data;

      if($scope.count < 1) {

        bootbox.confirm('Are you sure you want to delete ' + data.item_no + '?', function(b) {

          if (b) {

            PurchaseManagement.remove({ id: data.id }, function(e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text:   'Data has been deleted!',

                });

                window.location = '#/purchase-management';  

                $scope.load();

              }

            });

          }

        });

      } 

      else {

        $.gritter.add({

          title: 'Warning!',

          text:  'Data cannot be deleted',

        });

      }

    });
    
  }

  $scope.print = function() {

    printTable(base + 'print/mis/'+ $scope.materialId);

  }

});

app.controller('PurchaseManagementsEditController', function($scope, $routeParams, PurchaseManagement, Select) {

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'yyyy-mm-dd',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data={

    Purchase : {}

  };
    
  $scope.load = function() {

    PurchaseManagement.get({ id: $scope.id }, function(e) {

    if (e.ok)

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if(valid){

      PurchaseManagement.update({ id: $scope.id }, $scope.data, function(e) {

        if(e.ok){

          $.gritter.add({

            title: 'Successful!',

            text:  'Purchase has been updated.'

          });

          window.location = '#/purchase-management'; 

        }

      });

    }

  }

}); 