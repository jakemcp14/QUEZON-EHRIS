app.controller('CanvassController', function($scope, Canvass,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

	$scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Canvass.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.total = e.total;

        $scope.conditionsPrint = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;

    $scope.strSearch = '';

    $scope.load();

  }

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

    if ($scope.conditionsPrintPending !== '') {
    
      printTable(base + 'print/canvass?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/canvass?print=1');

    }

  }

});

app.controller('CanvassAddController', function($scope,PurchaseRequest, Canvass,Supplier,Select) {
  
  $("#form").validationEngine('attach');
  
  $scope.today = Date.parse('today').toString('MM/dd/yyyy');
  
  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Canvass:{

      date : $scope.today,

      sub_total_price : 0.00,

      tax_condition_amount : 0.00,

      net_amount : 0.00,
 
      total_price : 0.00,

    },

    CanvassSub: []
  
  };

  Select.get({ code: 'canvass-codes' },function(e) {
    
    $scope.data.Canvass.canvass_no = e.data;

  });

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.Canvass.canvass_by = e.data.value;

  });

  Select.get({ code: 'suppliers-data' },function(e) {

    $scope.suppliers = e.data;

  });

  Select.get({ code: 'pr-no-canvass' },function(e) {

    $scope.requests = e.data;

  });
  
  $scope.selectallitems = function() {

    if ($scope.selectAllItem) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.CanvassSub) {

      $scope.data.CanvassSub[i].selected = bool;

    }

    $scope.compute();

  } 

  $scope.compute = function(){

    $scope.total_price = 0;

    if($scope.data.CanvassSub.length > 0){

      $.each($scope.data.CanvassSub,function(i,val){

        $amount = 0;

        $amount = number_format(val.item_price, 12, '.', ''); 

        $scope.data.CanvassSub[i].total_price = val.qty * $amount;

        if(val.selected){

          $scope.total_price += parseFloat(val.qty * $amount);

        }else{

          $scope.data.CanvassSub[i].total_price = 0;

        }

	    });

    }

    $scope.data.Canvass.sub_total_price = parseFloat($scope.total_price);

  }
  
  $scope.getSupplierName = function(id){

    Supplier.get({ id: id }, function(e){

      $scope.data.Canvass.supplier_name = e.data.Supplier.supplier_name;

    });

  }

  $scope.getPaymentTermData = function(id){

    if($scope.payment_terms.length > 0){

      $.each($scope.payment_terms,function(i,value){

        if(id == value.id){

          $scope.data.Canvass.payment_terms_name = value.description;

        }

      });

    }

  }

  $scope.getTaxConditionData = function(id){

    if($scope.tax_conditions.length > 0){

      $.each($scope.tax_conditions,function(i,value){

        if(id == value.id){

          $scope.data.Canvass.tax_condition_name = value.description;

        }

      });

    }

  }
    
  $scope.getRequestdata = function(id){

    if(id !== undefined && id !== '' && id !== null){

      $scope.data.CanvassSub = [];
      
      PurchaseRequest.get({ id: id }, function(e) {

        $scope.data.Canvass.pr_no = e.data.PurchaseRequest.pr_no;

        if(e.data.PurchaseRequestSub.length > 0){

          $.each(e.data.PurchaseRequestSub,function(i,val){

            $scope.data.CanvassSub.push({

              item_id     : val.item_id,

              item_no     : val.item_no,

              item_name   : val.item_name,

              um          : val.um,

              qty         : val.qty,

              description : val.description,

              item_price  : 0,
              
              total_price : 0

            });

          });
          
        }
   
      });

    }
  
  }

  $scope.countSelect = function(){

    $scope.count = 0;

    if($scope.data.CanvassSub.length > 0){

      $.each($scope.data.CanvassSub,function(i,val){

        if(val.selected){

          $scope.count += 1;

          $scope.data.CanvassSub[i].item_price = val.item_price;

        }

      });

    }

  }

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/canvass'; 

      }

    });

  }

	$scope.save = function(data){ 

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'canvass-codes' },function(e) {
        
        $scope.data.Canvass.canvass_no = e.data;

        if($scope.data.CanvassSub.length > 0){

          $.each($scope.data.CanvassSub,function(i,val){

            $scope.data.CanvassSub[i].item_price = number_format(val.item_price, 5, '.', '');

          });

        }

        $('#save').attr('disabled', true);

        Canvass.save($scope.data , function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:e.msg

            });

             window.location = '#/canvass'; 

          }else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

            $('#save').attr('disabled', false);

          }  

        })

      })

    }

  }

});

app.controller('CanvassViewController', function($scope, $routeParams, Canvass, Select) {
	
  $scope.id = $routeParams.id;

  $scope.data = {

    Canvass:{},

    CanvassSub: []

  };

  $scope.load = function() {

    Canvass.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.print = function() {

    printTable(base + 'print/canvass_view/'+ $scope.id);

  }

});

app.controller('CanvassEditController',function($scope, Canvass,PurchaseRequest,Select, $routeParams,Supplier) {

  $scope.canvassId = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM-dd-yyyy');

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm-dd-yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.decimal').inputmask({

    alias: 'decimal',

    groupSeparator: ',',

    autoGroup: true,

    rightAlign: false

  });

  $scope.data = {

    Canvass:{},

    CanvassSub: []

  };

  Select.get({ code: 'suppliers-data' },function(e) {

    $scope.suppliers = e.data;

  });

  // load inventories
  $scope.load = function() {

    Canvass.get({ id: $scope.canvassId }, function(e) {

      if (e.ok){

        $scope.data = e.data;

        $scope.data.CanvassSub = e.data.CanvassSubEdit;

        Select.get({ code: 'pr-no-canvass',canvass_id : $scope.canvassId },function(e) {

          $scope.requests = e.data;

        });
      }

    });

  }

  $scope.load();

  $scope.selectallitems = function() {

    if ($scope.selectAllItem) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.CanvassSub) {

      $scope.data.CanvassSub[i].selected = bool;

    }

    $scope.compute();

  } 

  $scope.compute = function(){

    $scope.total_price = 0;

    if($scope.data.CanvassSub.length > 0){

      $.each($scope.data.CanvassSub,function(i,val){

        $amount = 0;

        $amount = number_format(val.item_price, 12, '.', ''); 

        $scope.data.CanvassSub[i].total_price = val.qty * $amount;

        if(val.selected){

          $scope.total_price += parseFloat(val.qty * $amount);

        }else{

          $scope.data.CanvassSub[i].total_price = 0;

        }

      });

    }

    $scope.data.Canvass.sub_total_price = parseFloat($scope.total_price);

  }
  
  $scope.getSupplierName = function(id){

    Supplier.get({ id: id }, function(e){

      $scope.data.Canvass.supplier_name = e.data.Supplier.supplier_name;

    });

  }

  $scope.getPaymentTermData = function(id){

    if($scope.payment_terms.length > 0){

      $.each($scope.payment_terms,function(i,value){

        if(id == value.id){

          $scope.data.Canvass.payment_terms_name = value.description;

        }

      });

    }

  }

  $scope.getTaxConditionData = function(id){

    if($scope.tax_conditions.length > 0){

      $.each($scope.tax_conditions,function(i,value){

        if(id == value.id){

          $scope.data.Canvass.tax_condition_name = value.description;

        }

      });

    }

  }
    
  $scope.getRequestdata = function(id){

    if(id !== undefined && id !== '' && id !== null){

      $scope.data.CanvassSub = [];
      
      PurchaseRequest.get({ id: id }, function(e) {

        $scope.data.Canvass.pr_no = e.data.PurchaseRequest.pr_no;

          if(e.data.PurchaseRequestSub.length > 0){

            $.each(e.data.PurchaseRequestSub,function(i,val){

              $scope.data.CanvassSub.push({

                item_id     : val.item_id,

                item_no     : val.item_no,

                item_name   : val.item_name,

                um          : val.um,

                qty         : val.qty,

                description : val.description,

                item_price  : 0,
                
                total_price : 0

              });

            });
            
          }
   
      });

    }
  
  }

  $scope.countSelect = function(){

    $scope.count = 0;

    if($scope.data.CanvassSub.length > 0){

      $.each($scope.data.CanvassSub,function(i,val){

        if(val.selected){

          $scope.count += 1;

          $scope.data.CanvassSub[i].item_price = val.item_price;

        }

      });

    }

  }

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/canvass'; 

      }

    });

  }

  $scope.save = function(data){ 

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if($scope.data.CanvassSub.length > 0){

        $.each($scope.data.CanvassSub,function(i,val){

          $scope.data.CanvassSub[i].item_price = number_format(val.item_price, 2, '.', '');

        });

      }

      $('#save').attr('disabled', true);

      Canvass.update({ id: $scope.canvassId }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:e.msg

          });

           window.location = '#/canvass'; 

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