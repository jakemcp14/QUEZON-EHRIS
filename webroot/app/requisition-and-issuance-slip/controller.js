app.controller('RequisitionAndIssuanceSlipController', function($scope, RequisitionAndIssuanceSlip,Select) {

  $scope.today     = Date.parse('today').toString('mm-dd-yyyy');

  $('.datepicker').datepicker({format: 'mm-dd-yyyy', autoclose: true});

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    RequisitionAndIssuanceSlip.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;


        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load2 = function(options) {

    $scope.searchTxt = '';

    options = typeof options !== 'undefined' ?  options : {};

    RequisitionAndIssuanceSlip.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;


        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.paginationLoad = function(options){

    if ($scope.paginator.prevPage) {

      $scope.load(options);

    }else if($scope.paginator.nextPage){

      $scope.load(options);

    }

  }

  $scope.load();

  $scope.advanceSearch = false;

  $scope.advance_search = function() {

    // $scope.search = {};

    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({

      format: 'MM',

      autoclose: true,

      minViewMode: 'months',

      maxViewMode: 'months'

    });

    $('.input-daterange').datepicker({

      format: 'yyyy-mm-dd'

    });

    $('.datepicker').datepicker('setDate', '');

    $('.monthpicker').datepicker('setDate', '');

    $('.input-daterange').datepicker('setDate', '');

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

      $scope.load({

        date: $scope.dateToday

      });

    }

    else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      $scope.load({

        date: $scope.dateToday

      });

    }

    else if (search.filterBy == 'month') {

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

    }

    else if (search.filterBy == 'this-month') {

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

    }

    else if (search.filterBy == 'custom-range') {

      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    } 



    $('#advance-search-modal').modal('hide');

  }

  $scope.search = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.advanceSearch = false;

      $scope.load({

        search: search

      });

    }else{

      $scope.load();

    }

  }

  $scope.print = function() {

    date = '';

    dates = '';

    if($scope.advanceSearch){

      if ($scope.search.filterBy == 'today') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'date') {

        dates="&date="+$scope.dateToday;

      }else if ($scope.search.filterBy == 'month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'this-month') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }else if ($scope.search.filterBy == 'custom-range') {

        dates="&startDate="+$scope.startDate+"&endDate="+$scope.endDate;

      }

    }

    if (typeof $scope.searchTxt != 'undefined' || $scope.searchTxt != null){

      printTable(base + 'print/issuances?search=' + $scope.searchTxt + dates);
    
    }else{

      printTable(base + 'print/issuances'+date);
    
    }

  }

});

app.controller('RequisitionAndIssuanceSlipAddController', function($scope,RequisitionAndIssuanceSlip,AcceptanceAndInspectionReport,PurchaseManagement, Select, Fundcluster, PurchaseRequest) {
 
  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

    endDate : $scope.today

  });

  $scope.data = {

    RequisitionAndIssuanceSlip:{

      date : $scope.today

    },

    RequisitionAndIssuanceSlipSub: []

  };

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.RequisitionAndIssuanceSlip.requested_by = e.data.value;

    $scope.data.RequisitionAndIssuanceSlip.requested_by_id = e.data.id;

  });

  Select.get({ code: 'mif-code' },function(e) {

    $scope.data.RequisitionAndIssuanceSlip.mif_no = e.data;

  });

  Select.get({ code: 'pr-items' },function(e) {

    $scope.items = e.data;

  });

  Select.get({ code: 'rr-mis' },function(e) {

    $scope.rr = e.data;

  });

  Select.get({ code: 'office-name' },function(e) {

    $scope.offices = e.data;

  });

  Select.get({code: 'pr-fund-cluster'}, function(e){

    $scope.clusters = e.data;

  });

  $scope.getDivision = function(id){

    if($scope.division.length > 0){

      $.each($scope.division,function(i,val){

        if(id == val.id){

          $scope.data.RequisitionAndIssuanceSlip.division_code = val.value;

        }

      });

    }

  }

  $scope.getOffice = function(id){

    if($scope.offices.length > 0){

      $.each($scope.offices,function(i,val){

        if(id == val.id){

          $scope.data.RequisitionAndIssuanceSlip.office_name = val.value;

        }

      });

    }

  }

  $scope.getAirData = function(id) {

    if(id !== undefined && id !== null){

      $scope.stockseries = [];

      $scope.data.RequisitionAndIssuanceSlipSub = [];

      $scope.items = [];

      AcceptanceAndInspectionReport.get({ id: id }, function(e) {

        $scope.data.RequisitionAndIssuanceSlip.rr_no = e.data.rr_no;

        $scope.data.RequisitionAndIssuanceSlip.entity_name = e.data.entity_name;

        $scope.data.RequisitionAndIssuanceSlip.division = e.data.pr.departmentId;

        $scope.getDivision($scope.data.RequisitionAndIssuanceSlip.division);

        $scope.data.RequisitionAndIssuanceSlip.cluster_id = e.data.pr.cluster_id;

        $scope.data.RequisitionAndIssuanceSlip.cluster_code = e.data.pr.cluster;

        $scope.data.RequisitionAndIssuanceSlip.office_id = e.data.pr.office_id;

        $scope.getOffice($scope.data.RequisitionAndIssuanceSlip.office_id);

        $scope.data.RequisitionAndIssuanceSlip.requested_by = e.data.pr.requested_by;

        $scope.data.RequisitionAndIssuanceSlip.requested_by_id = e.data.pr.requested_by_id;

        $scope.data.RequisitionAndIssuanceSlip.ppmp_id = e.data.pr.ppmp_id;

        $scope.data.RequisitionAndIssuanceSlip.ppmp_code = e.data.pr.ppmp_code;

        Select.get({code: 'ppmp-code',id : $scope.data.RequisitionAndIssuanceSlip.division }, function(e){

          $scope.ppmp = e.data;

        });

        $scope.itemIdhold = [];

        if(e.data.subs.length > 0){

          $.each(e.data.subs, function(i, val) {

            $scope.data.RequisitionAndIssuanceSlipSub.push({

              item_id           : val.item_id,

              item_no           : val.item_no,

              item_name         : val.item_name,

              qty               : val.qty,

              um                : val.um,

              description       : val.description,

              unit_cost         : val.unit_cost

            });

          });

        }
        
      });

    }

  }

  $scope.getSeries = function(stock_id,index){

    if($scope.stockseries.length > 0){

      $.each($scope.stockseries,function(i,value){

        $scope.stockseries[i].selected = 0;

        if(value.id == stock_id){

          $scope.data.RequisitionAndIssuanceSlipSub[index].stock_series = value.value;

        }

      });

    }

    if($scope.data.RequisitionAndIssuanceSlipSub.length > 0){

      $.each($scope.data.RequisitionAndIssuanceSlipSub,function(i,value){

        if($scope.stockseries.length > 0){

          $.each($scope.stockseries,function(ii,values){

            if(value.stocks == values.id){

              $scope.stockseries[ii].selected = 1;

            }

          });

        }

      });

    }

  }

  $scope.count = function(){

    $scope.ok = true;

    if($scope.data.RequisitionAndIssuanceSlipSub.length > 0){

      $.each($scope.data.RequisitionAndIssuanceSlipSub,function(i,value){

        if(value.issue_qty <= 0 || value.issue_qty == null || value.issue_qty == undefined){

          $scope.ok = false;

        }

      });

    }

  }

  $scope.save = function(data){ 

    valid = $("#form").validationEngine('validate');

    Select.get({ code: 'check-ris-no',ris_no : $scope.data.RequisitionAndIssuanceSlip.mif_no },function(response) {

      if(response.ok){

        $scope.count();

        if($scope.ok == false){

          $.gritter.add({

            title: 'Warning!',

            text: 'Quantity Issued is required.'

          });

        }else if (valid) {

          $scope.data.RequisitionAndIssuanceSlip.date = Date.parse($scope.data.RequisitionAndIssuanceSlip.date).toString('yyyy-MM-dd');

          $('#save').attr('disabled', true);

          RequisitionAndIssuanceSlip.save($scope.data , function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:e.msg

              });

              window.location = '#/property/material-issuance'; 

            }else {

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

              $('#save').attr('disabled', false);

            }

          });

        }

      }else {

        $.gritter.add({

          title: 'Warning!',

          text: response.msg

        });

      }

    });

  }

});

app.controller('RequisitionAndIssuanceSlipViewController', function($scope, $routeParams, RequisitionAndIssuanceSlip, Select,RequisitionAndIssuanceSlipApproved) {
  
  $scope.materialId = $routeParams.id;
  
  $scope.load = function() {
  	
    RequisitionAndIssuanceSlip.get({ id: $scope.materialId }, function(e) {

      $scope.data = e.data;

      $scope.subs = e.data.subs;

    });

  }

  $scope.load();

  $scope.print = function(){

    printTable(base + 'print/issuance_pdf/'+$scope.materialId);

  }

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve ' + data.mis_no + '?', function(b){

      if(b) {

        RequisitionAndIssuanceSlipApproved.update({id:data.id}, function(e){

          if(e.ok){

            $.gritter.add({ title: 'Successful!', text: e.msg });

            $scope.load();

            window.location = '#/property/material-issuance'; 

          } else {

            $.gritter.add({ title: 'Warning!', text: e.msg });

            $scope.load();

            window.location = '#/property/material-issuance'; 

          }   

        });


      }

    });

  }

});

app.controller('RequisitionAndIssuanceSlipEditController', function($scope, $routeParams,RequisitionAndIssuanceSlip,PurchaseManagement, Select, AcceptanceAndInspectionReport) {
 
  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

    endDate : $scope.today

  });

  $scope.data = {

    RequisitionAndIssuanceSlip:{

      date : $scope.today

    },

    RequisitionAndIssuanceSlipSub: []

  };

  Select.get({ code: 'mif-code' },function(e) {

    $scope.data.RequisitionAndIssuanceSlip.mif_no = e.data;

  });

  Select.get({ code: 'departments' },function(e) {

    $scope.departments = e.data;

    $scope.division = e.data;

  });

  Select.get({ code: 'pr-items' },function(e) {

    $scope.items = e.data;

  });

  Select.get({ code: 'rr-mis' },function(e) {

    $scope.rr = e.data;

  });

  Select.get({ code: 'office-name' },function(e) {

    $scope.offices = e.data;

  });

  Select.get({code: 'pr-fund-cluster'}, function(e){

    $scope.clusters = e.data;

  });

  $scope.materialId = $routeParams.id;
  
  $scope.load = function() {
    
    RequisitionAndIssuanceSlip.get({ id: $scope.materialId }, function(e) {

      $scope.data.RequisitionAndIssuanceSlip = e.data;

      $scope.data.RequisitionAndIssuanceSlipSub = e.data.RequisitionAndIssuanceSlipSub;

      Select.get({code: 'ppmp-code',id : $scope.data.RequisitionAndIssuanceSlip.division }, function(e){

        $scope.ppmp = e.data;

      });
    
      Select.get({ code: 'rr-mis',id : $scope.data.RequisitionAndIssuanceSlip.rr_id },function(e) {

        $scope.rr = e.data;

      });

    });

  }

  $scope.load();

  $scope.getDivision = function(id){

    if($scope.division.length > 0){

      $.each($scope.division,function(i,val){

        if(id == val.id){

          $scope.data.RequisitionAndIssuanceSlip.division_code = val.value;

        }

      });

    }

  }

  $scope.getOffice = function(id){

    if($scope.offices.length > 0){

      $.each($scope.offices,function(i,val){

        if(id == val.id){

          $scope.data.RequisitionAndIssuanceSlip.office_name = val.value;

        }

      });

    }

  }

  $scope.getRrData = function(id) {

    if(id !== undefined && id !== null){

      $scope.stockseries = [];

      $scope.data.RequisitionAndIssuanceSlipSub = [];

      $scope.items = [];

      AcceptanceAndInspectionReport.get({ id: id }, function(e) {

        $scope.data.RequisitionAndIssuanceSlip.rr_no = e.data.rr_no;

        $scope.data.RequisitionAndIssuanceSlip.entity_name = e.data.entity_name;

        $scope.data.RequisitionAndIssuanceSlip.division = e.data.pr.departmentId;

        $scope.getDivision($scope.data.RequisitionAndIssuanceSlip.division);

        $scope.data.RequisitionAndIssuanceSlip.cluster_id = e.data.pr.cluster_id;

        $scope.data.RequisitionAndIssuanceSlip.cluster_code = e.data.pr.cluster;

        $scope.data.RequisitionAndIssuanceSlip.office_id = e.data.pr.office_id;

        $scope.getOffice($scope.data.RequisitionAndIssuanceSlip.office_id);

        $scope.data.RequisitionAndIssuanceSlip.requested_by = e.data.pr.requested_by;

        $scope.data.RequisitionAndIssuanceSlip.requested_by_id = e.data.pr.requested_by_id;

        $scope.data.RequisitionAndIssuanceSlip.ppmp_id = e.data.pr.ppmp_id;

        $scope.data.RequisitionAndIssuanceSlip.ppmp_code = e.data.pr.ppmp_code;

        Select.get({code: 'ppmp-code',id : $scope.data.RequisitionAndIssuanceSlip.division }, function(e){

          $scope.ppmp = e.data;

        });

        $scope.itemIdhold = [];

        if(e.data.subs.length > 0){

          console.log(e.data.subs)

          $.each(e.data.subs, function(i, val) {

            $scope.data.RequisitionAndIssuanceSlipSub.push({

              item_id           : val.item_id,

              item_no           : val.item_no,

              item_name         : val.item_name,

              qty               : val.qty,

              um                : val.um,

              description       : val.description,

              unit_cost         : val.unit_cost

            });

          });

        }
        
      });

    }

  }

  $scope.getSeries = function(stock_id,index){

    if($scope.stockseries.length > 0){

      $.each($scope.stockseries,function(i,value){

        $scope.stockseries[i].selected = 0;

        if(value.id == stock_id){

          $scope.data.RequisitionAndIssuanceSlipSub[index].stock_series = value.value;

        }

      });

    }

    if($scope.data.RequisitionAndIssuanceSlipSub.length > 0){

      $.each($scope.data.RequisitionAndIssuanceSlipSub,function(i,value){

        if($scope.stockseries.length > 0){

          $.each($scope.stockseries,function(ii,values){

            if(value.stocks == values.id){

              $scope.stockseries[ii].selected = 1;

            }

          });

        }

      });

    }

  }

  $scope.count = function(){

    $scope.ok = true;

    if($scope.data.RequisitionAndIssuanceSlipSub.length > 0){

      $.each($scope.data.RequisitionAndIssuanceSlipSub,function(i,value){

        if(value.issue_qty <= 0 || value.issue_qty == null || value.issue_qty == undefined){

          $scope.ok = false;

        }

      });

    }

  }

  $scope.save = function(data){ 
    
    valid = $("#form").validationEngine('validate');

    Select.get({ code: 'check-ris-no',ris_no : $scope.data.RequisitionAndIssuanceSlip.mif_no,id : $scope.materialId },function(response) {

      if(response.ok){

        $scope.count();

        if($scope.ok == false){

          $.gritter.add({

            title: 'Warning!',

            text: 'Quantity Issued is required.'

          });

        }else if (valid) {

          $scope.data.RequisitionAndIssuanceSlip.date = Date.parse($scope.data.RequisitionAndIssuanceSlip.date).toString('yyyy-MM-dd');

          $('#save').attr('disabled', true);

          RequisitionAndIssuanceSlip.update({ id: $scope.materialId }, $scope.data, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:e.msg

              });

              window.location = '#/property/material-issuance'; 

            }else {

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

              $('#save').attr('disabled', false);

            }

          });

        }

      }else {

        $.gritter.add({

          title: 'Warning!',

          text: response.msg

        });

      }

    });

  }

});


