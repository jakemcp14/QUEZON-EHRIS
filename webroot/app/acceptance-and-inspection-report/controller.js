app.controller('AcceptanceAndInspectionReportController', function($scope, AcceptanceAndInspectionReport) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    AcceptanceAndInspectionReport.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.load();

  $scope.searching = function(search,type = null) {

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

  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
    $scope.searchTxt = '';
   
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
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;

    }

    $scope.load({
    
      date : $scope.dateToday,
    
      startDate : $scope.startDate,
    
      endDate : $scope.endDate
    
    });

    $('#advance-search-modal').modal('hide');
  
  } 
  
  $scope.print = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/acceptance_and_inspection_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/acceptance_and_inspection_report?print=1');

    }

  }

});

app.controller('AcceptanceAndInspectionReportAddController', function($scope, AcceptanceAndInspectionReport,PropertyAcknowledgementReceipt,InventoryCustodianSlip, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

    endDate: Date.parse('today'),

  });

	$scope.data = {

		AcceptanceAndInspectionReport : {

      type : 'PAR',

      date : $scope.today

    },

    AcceptanceAndInspectionReportSub:[]

	};

  Select.get({ code: 'air-codes' },function(e) {

    $scope.data.AcceptanceAndInspectionReport.air_no = e.data;

  });

  Select.get({code: 'users-info'}, function(e){

    $scope.data.AcceptanceAndInspectionReport.prepared_by = e.data.value;

    $scope.data.AcceptanceAndInspectionReport.prepared_by_id = e.data.id;

  });

  $scope.getType = function(type){

    if(type == 'PAR'){

      Select.get({code: 'air-par'}, function(e){

        $scope.requests = e.data;

      });

    }else if(type == 'ICS'){

      Select.get({code: 'air-ics'}, function(e){

        $scope.requests = e.data;

      });

    }

  }

  $scope.getData = function(id){

    if(id != null && id != undefined && id != ''){

      $scope.data.AcceptanceAndInspectionReportSub = [];

      $scope.data.AcceptanceAndInspectionReport.requests_id = null;

      $scope.data.AcceptanceAndInspectionReport.request_no = null;

      $scope.data.AcceptanceAndInspectionReport.supplier_id = null;

      $scope.data.AcceptanceAndInspectionReport.supplier_name = null;

      $scope.data.AcceptanceAndInspectionReport.entity_name = null;

      $scope.data.AcceptanceAndInspectionReport.cluster_id = null;

      $scope.data.AcceptanceAndInspectionReport.cluster = null;

      $scope.data.AcceptanceAndInspectionReport.division_name = null;

      $scope.data.AcceptanceAndInspectionReport.section_name = null;

      $scope.data.AcceptanceAndInspectionReport.po_date = null;

      $scope.data.AcceptanceAndInspectionReport.po_id = null;

      $scope.data.AcceptanceAndInspectionReport.po_no = null;

      if($scope.data.AcceptanceAndInspectionReport.type == 'PAR'){
      
        PropertyAcknowledgementReceipt.get({ id: id }, function(e) {

          $scope.data.AcceptanceAndInspectionReport.request_no = e.data.PropertyAcknowledgementReceipt.par_no;

          $scope.data.AcceptanceAndInspectionReport.supplier_id = e.data.PurchaseOrder.supplier_id;

          $scope.data.AcceptanceAndInspectionReport.supplier_name = e.data.PurchaseOrder.supplier_name;

          $scope.data.AcceptanceAndInspectionReport.entity_name = e.data.PropertyAcknowledgementReceipt.entity_name;

          $scope.data.AcceptanceAndInspectionReport.cluster_id = e.data.PropertyAcknowledgementReceipt.cluster_id;

          $scope.data.AcceptanceAndInspectionReport.cluster = e.data.PropertyAcknowledgementReceipt.cluster;

          $scope.data.AcceptanceAndInspectionReport.division_name = e.data.PurchaseOrder.division_name;

          $scope.data.AcceptanceAndInspectionReport.section_name = e.data.PurchaseOrder.section_name;

          $scope.data.AcceptanceAndInspectionReport.po_date = e.data.PurchaseOrder.date;

          $scope.data.AcceptanceAndInspectionReport.po_id = e.data.PurchaseOrder.id;

          $scope.data.AcceptanceAndInspectionReport.po_no = e.data.PurchaseOrder.po_no;

          if(e.data.PropertyAcknowledgementReceiptSubTmp.length > 0){

            $.each(e.data.PropertyAcknowledgementReceiptSubTmp,function(i,val){

              if(val.StockSub.length > 0){

                $.each(val.StockSub,function(ii,vall){

                  $scope.data.AcceptanceAndInspectionReportSub.push({

                    item_id         : val.PropertyAcknowledgementReceiptSub.item_id,

                    stock_id        : vall.id,

                    stock_no        : vall.stock_no,

                    item_no         : val.PropertyAcknowledgementReceiptSub.item_no,

                    item_name       : val.PropertyAcknowledgementReceiptSub.item_name,

                    item_price      : val.PropertyAcknowledgementReceiptSub.item_price,

                    total_price     : val.PropertyAcknowledgementReceiptSub.item_price,

                    description     : val.PropertyAcknowledgementReceiptSub.description,

                    um              : val.PropertyAcknowledgementReceiptSub.um,

                    qty             : vall.qty,

                    qty_received    : vall.qty,

                    date_aquired    : val.PropertyAcknowledgementReceiptSub.date_aquired

                  });

                });

              }

            });

          }
      
        });

      }else if($scope.data.AcceptanceAndInspectionReport.type == 'ICS'){

        InventoryCustodianSlip.get({ id: id }, function(e) {

          $scope.data.AcceptanceAndInspectionReport.request_no = e.data.InventoryCustodianSlip.ics_no;

          $scope.data.AcceptanceAndInspectionReport.supplier_id = e.data.PurchaseOrder.supplier_id;

          $scope.data.AcceptanceAndInspectionReport.supplier_name = e.data.PurchaseOrder.supplier_name;

          $scope.data.AcceptanceAndInspectionReport.entity_name = e.data.InventoryCustodianSlip.entity_name;

          $scope.data.AcceptanceAndInspectionReport.cluster_id = e.data.InventoryCustodianSlip.cluster_id;

          $scope.data.AcceptanceAndInspectionReport.cluster = e.data.InventoryCustodianSlip.cluster;

          $scope.data.AcceptanceAndInspectionReport.division_name = e.data.PurchaseOrder.division_name;

          $scope.data.AcceptanceAndInspectionReport.section_name = e.data.PurchaseOrder.section_name;

          $scope.data.AcceptanceAndInspectionReport.po_date = e.data.PurchaseOrder.date;

          $scope.data.AcceptanceAndInspectionReport.po_id = e.data.PurchaseOrder.id;

          $scope.data.AcceptanceAndInspectionReport.po_no = e.data.PurchaseOrder.po_no;

          if(e.data.InventoryCustodianSlipSubTmp.length > 0){

            $.each(e.data.InventoryCustodianSlipSubTmp,function(i,val){

              $scope.data.AcceptanceAndInspectionReportSub.push({

                item_id         : val.item_id,

                stock_id        : val.id,

                stock_no        : val.stock_no,

                item_no         : val.item_no,

                item_name       : val.item_name,

                item_price      : val.item_price,

                total_price     : val.item_price,

                description     : val.description,

                um              : val.um,

                qty             : val.qty,

                qty_received    : val.qty,

                date_aquired    : val.date_aquired

              });

            });

          }
      
        });

      }

    }
    
  }

  $scope.getType($scope.data.AcceptanceAndInspectionReport.type);

  $scope.searchInspection = function(options) {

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

  $scope.selectedInspection = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataInspection = function(id) {

    $scope.data.AcceptanceAndInspectionReport.inspect_comm_id = $scope.employee.id;

    $scope.data.AcceptanceAndInspectionReport.inspect_comm = $scope.employee.name;

  }

  $scope.searchCustodian = function(options) {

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

  $scope.selectedCustodian = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataCustodian = function(id) {

    $scope.data.AcceptanceAndInspectionReport.prop_custodian_id = $scope.employee.id;

    $scope.data.AcceptanceAndInspectionReport.prop_custodian = $scope.employee.name;

  }

  $scope.selectallitems = function() {

    if ($scope.selectAllItem) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.AcceptanceAndInspectionReportSub) {

      $scope.data.AcceptanceAndInspectionReportSub[i].selected = bool;

    }

  } 

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/acceptance-and-inspection-report'; 

      }

    });

  }

	$scope.save = function(data){ 

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      Select.get({ code: 'air-codes' },function(e) {

        $scope.data.AcceptanceAndInspectionReport.air_no = e.data;

        $('#save').attr('disabled', true);

        AcceptanceAndInspectionReport.save($scope.data , function(e) {

          if (e.ok) {

            $.gritter.add({

              title : 'Successful!',

              text : e.msg

            });

             window.location = '#/acceptance-and-inspection-report'; 

          }else {

            $.gritter.add({

              title : 'Warning!',

              text : e.msg

            });

            $('#save').attr('disabled', false);

          }

        });

      });

    }

  }

});

app.controller('AcceptanceAndInspectionReportViewController', function($scope, $routeParams, AcceptanceAndInspectionReport,Select,AirApprove,AirConfirm,AirDisapproved,AirCancel) {

	$scope.id = $routeParams.id;

  // load inventories

  $scope.load = function() {

    AcceptanceAndInspectionReport.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' + data.air_no + '?', function(e){

      if(e) {

        AirApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Acceptance and Inspection Report has been approved.'

            });

          }

          window.location = "#/acceptance-and-inspection-report";

        });

      }

    });

  }

  $scope.confirm = function(data){

    bootbox.confirm('Are you sure you want to confirm application ' +  data.air_no + '?', function(e){

      if(e) {

        AirConfirm.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Acceptance and Inspection Report has been confirmed.'

            });

            window.location = "#/acceptance-and-inspection-report";

          }

        });

      }

    });

  }

  $scope.cancel = function(data){  

    bootbox.confirm('Are you sure you want to cancel application ' +  data.air_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            AirCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Acceptance and Inspection Report has been cancelled.'

                });

                $scope.load();

                window.location = "#/acceptance-and-inspection-report";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove application ' +  data.air_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            AirDisapproved.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Acceptance and Inspection Report has been disapproved.'

                });

                $scope.load();

                window.location = "#/acceptance-and-inspection-report";

              }

            });

          }

        });

      }

    });

  }

  $scope.print = function(){

    printTable(base + 'print/acceptance_and_inspection_pdf/' + $scope.id);

  }

});

app.controller('AcceptanceAndInspectionReportEditController', function($scope,$routeParams,PropertyAcknowledgementReceipt, AcceptanceAndInspectionReport,InventoryCustodianSlip,PurchaseOrder, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true

  });

  $scope.count_ = 0;

  $scope.data = {

    AcceptanceAndInspectionReport : {

      type : 'PAR',

      delivery_date : $scope.today

    },

    AcceptanceAndInspectionReportSub:[]

  };

  // load inventories

  $scope.load = function() {

    AcceptanceAndInspectionReport.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.AcceptanceAndInspectionReportSub = e.data.AcceptanceAndInspectionReportSubEdit;

      $scope.getType($scope.data.AcceptanceAndInspectionReport.type);

    });

  }

  $scope.load();

  $scope.getType = function(type){

    if(type == 'PAR'){

      Select.get({code: 'air-par'}, function(e){

        $scope.requests = e.data;

      });

    }else if(type == 'ICS'){

      Select.get({code: 'air-ics'}, function(e){

        $scope.requests = e.data;

      });

    }

  }

  $scope.getData = function(id){

    if(id != null && id != undefined && id != ''){

      $scope.data.AcceptanceAndInspectionReportSub = [];

      $scope.data.AcceptanceAndInspectionReport.requests_id = null;

      $scope.data.AcceptanceAndInspectionReport.request_no = null;

      $scope.data.AcceptanceAndInspectionReport.supplier_id = null;

      $scope.data.AcceptanceAndInspectionReport.supplier_name = null;

      $scope.data.AcceptanceAndInspectionReport.entity_name = null;

      $scope.data.AcceptanceAndInspectionReport.cluster_id = null;

      $scope.data.AcceptanceAndInspectionReport.cluster = null;

      $scope.data.AcceptanceAndInspectionReport.division_name = null;

      $scope.data.AcceptanceAndInspectionReport.section_name = null;

      $scope.data.AcceptanceAndInspectionReport.po_date = null;

      $scope.data.AcceptanceAndInspectionReport.po_id = null;

      $scope.data.AcceptanceAndInspectionReport.po_no = null;

      if($scope.data.AcceptanceAndInspectionReport.type == 'PAR'){
      
        PropertyAcknowledgementReceipt.get({ id: id }, function(e) {

          $scope.data.AcceptanceAndInspectionReport.request_no = e.data.PropertyAcknowledgementReceipt.par_no;

          $scope.data.AcceptanceAndInspectionReport.supplier_id = e.data.PurchaseOrder.supplier_id;

          $scope.data.AcceptanceAndInspectionReport.supplier_name = e.data.PurchaseOrder.supplier_name;

          $scope.data.AcceptanceAndInspectionReport.entity_name = e.data.PropertyAcknowledgementReceipt.entity_name;

          $scope.data.AcceptanceAndInspectionReport.cluster_id = e.data.PropertyAcknowledgementReceipt.cluster_id;

          $scope.data.AcceptanceAndInspectionReport.cluster = e.data.PropertyAcknowledgementReceipt.cluster;

          $scope.data.AcceptanceAndInspectionReport.division_name = e.data.PurchaseOrder.division_name;

          $scope.data.AcceptanceAndInspectionReport.section_name = e.data.PurchaseOrder.section_name;

          $scope.data.AcceptanceAndInspectionReport.po_date = e.data.PurchaseOrder.date;

          $scope.data.AcceptanceAndInspectionReport.po_id = e.data.PurchaseOrder.id;

          $scope.data.AcceptanceAndInspectionReport.po_no = e.data.PurchaseOrder.po_no;

          if(e.data.PropertyAcknowledgementReceiptSubTmp.length > 0){

            $.each(e.data.PropertyAcknowledgementReceiptSubTmp,function(i,val){

              $scope.data.AcceptanceAndInspectionReportSub.push({

                item_id         : val.item_id,

                stock_id        : val.id,

                stock_no        : val.stock_no,

                item_no         : val.item_no,

                item_name       : val.item_name,

                item_price      : val.item_price,

                total_price     : val.item_price,

                description     : val.description,

                um              : val.um,

                qty             : val.qty,

                qty_received    : val.qty,

                date_aquired    : val.date_aquired

              });

            });

          }
      
        });

      }else if($scope.data.AcceptanceAndInspectionReport.type == 'ICS'){

        InventoryCustodianSlip.get({ id: id }, function(e) {

          $scope.data.AcceptanceAndInspectionReport.request_no = e.data.InventoryCustodianSlip.ics_no;

          $scope.data.AcceptanceAndInspectionReport.supplier_id = e.data.PurchaseOrder.supplier_id;

          $scope.data.AcceptanceAndInspectionReport.supplier_name = e.data.PurchaseOrder.supplier_name;

          $scope.data.AcceptanceAndInspectionReport.entity_name = e.data.InventoryCustodianSlip.entity_name;

          $scope.data.AcceptanceAndInspectionReport.cluster_id = e.data.InventoryCustodianSlip.cluster_id;

          $scope.data.AcceptanceAndInspectionReport.cluster = e.data.InventoryCustodianSlip.cluster;

          $scope.data.AcceptanceAndInspectionReport.division_name = e.data.PurchaseOrder.division_name;

          $scope.data.AcceptanceAndInspectionReport.section_name = e.data.PurchaseOrder.section_name;

          $scope.data.AcceptanceAndInspectionReport.po_date = e.data.PurchaseOrder.date;

          $scope.data.AcceptanceAndInspectionReport.po_id = e.data.PurchaseOrder.id;

          $scope.data.AcceptanceAndInspectionReport.po_no = e.data.PurchaseOrder.po_no;

          if(e.data.InventoryCustodianSlipSubTmp.length > 0){

            $.each(e.data.InventoryCustodianSlipSubTmp,function(i,val){

              $scope.data.AcceptanceAndInspectionReportSub.push({

                item_id         : val.item_id,

                stock_id        : val.id,

                stock_no        : val.stock_no,

                item_no         : val.item_no,

                item_name       : val.item_name,

                item_price      : val.item_price,

                total_price     : val.item_price,

                description     : val.description,

                um              : val.um,

                qty             : val.qty,

                qty_received    : val.qty,

                date_aquired    : val.date_aquired

              });

            });

          }
      
        });

      }

    }
    
  }

  $scope.searchInspection = function(options) {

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

  $scope.selectedInspection = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataInspection = function(id) {

    $scope.data.AcceptanceAndInspectionReport.inspect_comm_id = $scope.employee.id;

    $scope.data.AcceptanceAndInspectionReport.inspect_comm = $scope.employee.name;

  }

  $scope.searchCustodian = function(options) {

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

  $scope.selectedCustodian = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    };

  }

  $scope.employeeDataCustodian = function(id) {

    $scope.data.AcceptanceAndInspectionReport.prop_custodian_id = $scope.employee.id;

    $scope.data.AcceptanceAndInspectionReport.prop_custodian = $scope.employee.name;

  }

  $scope.selectallitems = function() {

    if ($scope.selectAllItem) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.AcceptanceAndInspectionReportSub) {

      $scope.data.AcceptanceAndInspectionReportSub[i].selected = bool;

    }

  } 

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/acceptance-and-inspection-report'; 

      }

    });

  }
  
  $scope.save = function(data){ 

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);
      
      AcceptanceAndInspectionReport.update({ id: $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:'Receiving Report has been saved'

          });

           window.location = '#/acceptance-and-inspection-report'; 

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


