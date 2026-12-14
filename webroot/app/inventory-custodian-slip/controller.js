app.controller('InventoryCustodianSlipController', function($scope, InventoryCustodianSlip) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ? options : {};

    InventoryCustodianSlip.query(options, function(e) {

      if (e.ok) {

        $scope.par = e.data;

        $scope.conditionsPrint = e.conditionsPrint;
        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  };

  $scope.load();

  $scope.advanceSearch = false;

  $scope.advance_search = function() {

    $scope.search = {};

    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({

      format: 'MM',

      autoclose: true,

      minViewMode: 'months',

      maxViewMode: 'months'

    });

    $('.input-daterange').datepicker({

      format: 'mm-dd-yyyy'

    });

    $('.datepicker').datepicker('setDate', '');

    $('.monthpicker').datepicker('setDate', '');

    $('.input-daterange').datepicker('setDate', '');

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {

    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.strSearch = '';

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    if (search.filterBy == 'today') {

      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');

      $scope.load({

        date: $scope.dateToday

      });

    }else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      $scope.load({

        date: $scope.dateToday

      });

    }else if (search.filterBy == 'month') {

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }else if (search.filterBy == 'this-month') {

      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }else if (search.filterBy == 'custom-range') {

      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    } 

    $('#advance-search-modal').modal('hide');

  }

  //search

  $scope.searchy = function(search,type = null) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){ 

      $scope.load({

        search: search,

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    } else{

      $scope.load({

        date : $scope.dateToday,

        startDate : $scope.startDate,

        endDate : $scope.endDate,

      });

    }

  }

  $scope.print = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/ics?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/ics?print=1');

    }

  }

});

app.controller('InventoryCustodianSlipAddController', function($scope, Select, InventoryCustodianSlip,PurchaseOrder,Fundcluster) {

  $("#form").validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.data = {

    InventoryCustodianSlip : {

      entity_name : "NATIONAL AUTHORITY FOR CHILD CARE",

      date : $scope.today

    },

    InventoryCustodianSlipSub: []

  };

  Select.get({ code: 'ics-code' },function(e) {

    $scope.data.InventoryCustodianSlip.ics_no = e.data;

  });

  Select.get({code: 'unitmeasure'}, function(e){

    $scope.unitmeasure = e.data;

  });

  Select.get({code: 'pr-fund-cluster'}, function(e){

    $scope.clusters = e.data;

  });

  Select.get({ code: 'ics-po' },function(e) {

    $scope.pos = e.data;

  });

  $scope.searchReceivedBy = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selectedReceived = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataReceived = function(id) {

    $scope.data.InventoryCustodianSlip.received_by_id = $scope.employee.id;

    $scope.data.InventoryCustodianSlip.received_by = $scope.employee.name;

  }

  $scope.searchReceivedFrom = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedReceivedFrom = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataReceivedFrom = function(id) {

    $scope.data.InventoryCustodianSlip.received_from_id = $scope.employee.id;

    $scope.data.InventoryCustodianSlip.received_from = $scope.employee.name;

  }

  $scope.getPoData = function(id){

    if(id !== undefined && id !== null){

      $scope.data.InventoryCustodianSlipSub = [];

      PurchaseOrder.get({ id: id }, function(e) {

        $scope.data.InventoryCustodianSlip.po_no = e.data.PurchaseOrder.po_no;
        
        if(e.data.PurchaseOrderSub.length > 0){

          $.each(e.data.PurchaseOrderSub,function(i,val){

            $scope.data.InventoryCustodianSlipSub.push({

              item_id     : val.item_id,

              item_no     : val.item_no,

              date_aquired : val.date_aquired,

              item_name   : val.item_name,

              um          : val.um,

              qty         : val.qty,

              description : val.description,

              item_price  : val.item_price,

              total_price : val.total_price,

              StockSub    : val.StockSub

            });

          });
          
        }

      });

    }

  }

  $scope.getCluster = function(id){

    if(id !== undefined && id !== null){

      Fundcluster.get({ id: id }, function(e) {

        $scope.data.InventoryCustodianSlip.cluster = e.data.FundCluster.name;
        
      });

    }

  }

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/inventory-custodian-slip'; 

      }

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'ics-code' },function(e) {

        $scope.data.InventoryCustodianSlip.ics_no = e.data;

        $('#save').attr('disabled', true);

        InventoryCustodianSlip.save($scope.data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = '#/inventory-custodian-slip';

          } else {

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

});

app.controller('InventoryCustodianSlipEditController', function($scope, $routeParams, Select, InventoryCustodianSlip,PurchaseOrder,Fundcluster) {

  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.data = {

    InventoryCustodianSlip : {},

    InventoryCustodianSlipSub: []

  };

  Select.get({code: 'unitmeasure'}, function(e){

    $scope.unitmeasure = e.data;

  });

  Select.get({code: 'pr-fund-cluster'}, function(e){

    $scope.clusters = e.data;

  });

  // load data

  $scope.load = function() {

    InventoryCustodianSlip.get({ id: $routeParams.id }, function(e) {

      if (e.ok) {

        $scope.data = e.data;

        Select.get({ code: 'ics-po',id : $routeParams.id },function(e) {

          $scope.pos = e.data;

        });

      }

    });

  }

  $scope.load();

  $scope.searchReceivedBy = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selectedReceived = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataReceived = function(id) {

    $scope.data.InventoryCustodianSlip.received_by_id = $scope.employee.id;

    $scope.data.InventoryCustodianSlip.received_by = $scope.employee.name;

  }

  $scope.searchReceivedFrom = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee1-modal").modal('show');

    });

  }

  $scope.selectedReceivedFrom = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataReceivedFrom = function(id) {

    $scope.data.InventoryCustodianSlip.received_from_id = $scope.employee.id;

    $scope.data.InventoryCustodianSlip.received_from = $scope.employee.name;

  }

  $scope.getPoData = function(id){

    if(id !== undefined && id !== null){

      $scope.data.InventoryCustodianSlipSub = [];

      PurchaseOrder.get({ id: id }, function(e) {

        $scope.data.InventoryCustodianSlip.po_no = e.data.PurchaseOrder.po_no;
        
        if(e.data.PurchaseOrderSub.length > 0){

          $.each(e.data.PurchaseOrderSub,function(i,val){

            $scope.data.InventoryCustodianSlipSub.push({

              item_id     : val.item_id,

              item_no     : val.item_no,

              date_aquired : val.date_aquired,

              item_name   : val.item_name,

              um          : val.um,

              qty         : val.qty,

              description : val.description,

              item_price  : val.item_price,

              total_price : val.total_price,

              StockSub    : val.StockSub

            });

          });
          
        }

      });

    }

  }

  $scope.getCluster = function(id){

    if(id !== undefined && id !== null){

      Fundcluster.get({ id: id }, function(e) {

        $scope.data.InventoryCustodianSlip.cluster = e.data.FundCluster.name;
        
      });

    }

  }

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/inventory-custodian-slip'; 

      }

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if(valid) {

      InventoryCustodianSlip.update({id: $scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/inventory-custodian-slip';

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

app.controller('InventoryCustodianSlipViewController', function($scope, $routeParams, Select, InventoryCustodianSlip,IcsApproved) {

  $scope.id = $routeParams.id;

  $scope.load = function() {

    InventoryCustodianSlip.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.remove = function(data) {
    
    bootbox.confirm('Are you sure you want to remove '+ data.par_no +' ?', function(c) {

      if (c) {

        InventoryCustodianSlip.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/inventory-custodian-slip';

          }

        });

      }

    });

  } 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approved ICS ' + data.ics_no + '?', function(b){

      if(b) {

        IcsApproved.update({id:data.id}, function(e){

          if(e.ok){

            $.gritter.add({ title: 'Successful!', text: e.msg });

            $scope.load();

            window.location = '#/inventory-custodian-slip';

          } else {

            $.gritter.add({ title: 'Warning!', text: e.msg });

            $scope.load();

          }   

        });

      }

    });

  }

  $scope.print  = function (){

    printTable(base + 'print/ics_pdf/'+ $scope.id);

  }

});