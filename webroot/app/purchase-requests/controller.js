app.controller('PurchaseRequestsController', function($scope,Select, PurchaseRequest,Select) {

  $scope.today = Date.parse('today').toString('mm-dd-yyyy');

  $('.datepicker').datepicker({format: 'mm-dd-yyyy', autoclose: true});

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PurchaseRequest.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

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

    $scope.searchTxt = '';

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

      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }else if (search.filterBy == 'department') {

      $scope.departmentId = search.departmentId;

      $scope.load({

        departmentId: $scope.departmentId

      });

    } 

    $('#advance-search-modal').modal('hide');

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ?  search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();

    }

  }


  $scope.print = function() {

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/purchase_request?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/purchase_request?print=1');

    }

  }

});

app.controller('PurchaseRequestsAddController', function($scope, PurchaseRequest,PurchaseManagement,Select) {

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

	$scope.data = {

		PurchaseRequest : {

      date : $scope.today
      
    },

		PurchaseRequestSub: []

	};

	Select.get({ code: 'pr-code' },function(e) {

    $scope.data.PurchaseRequest.pr_no = e.data;

  });

  Select.get({ code: 'users-info' },function(e) {

    $scope.data.PurchaseRequest.requested_by = e.data.value;

    $scope.data.PurchaseRequest.requested_by_id = e.data.id;

  });

  Select.get({code: 'plantilla_division'}, function(e){

    $scope.divisions = e.data;

  });

  Select.get({code: 'plantilla_section'}, function(e){

    $scope.sections = e.data;

  });

  $scope.checkid = function(id){

    $scope.count = 0;

    $.each($scope.data.PurchaseRequestSub,function(i,val){

      if(val.item_id == id){

        $scope.count += 1;

      }

    });

  }

  $scope.getItems = function(item_category){

    if(item_category !== null && item_category !== undefined && item_category !== ""){

      Select.get({code: 'pr-items',type : item_category}, function(e){

        $scope.items = e.data;

      });

    }

  }

  $scope.getItemData = function(id){

    if(id !== null && id !== undefined && id !== ""){

      PurchaseManagement.get({ id: id }, function(e) {

        $scope.record.item_name = e.data.Purchase.item_name;

        $scope.record.item_no = e.data.Purchase.item_no;

        $scope.record.description = e.data.Purchase.description;

        $scope.record.um = e.data.Purchase.um;

      });

    }

  }

  $scope.addRecord = function(a) {

    $("#record-modal").validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  }

  $scope.saveRecord = function(data){

    $scope.checkid(data.item_id);

    if($scope.count <= 0){

      valid = $("#record-modal").validationEngine('validate');

      if (valid) {

        $scope.data.PurchaseRequestSub.push(data);

        $('#add-record-modal').modal('hide');  

      }

    }else{

      $.gritter.add({

        title: 'Warning!',

        text: 'Item already exist.'

      });

    }
    
  }

  $scope.editRecord = function(index, data) {

    $("#edit-record").validationEngine('attach');

    data.old_id = data.item_id;

    $scope.record = {

      index : index,

      old_id : data.item_id,

      description : data.description,

      drop_to_select : data.drop_to_select,

      item_category : data.item_category,

      item_id : data.item_id,

      item_name : data.item_name,

      item_no : data.item_no,

      qty : data.qty,

      um : data.um

    };

    $scope.getItems(data.item_category);

    $('#edit-record-modal').modal('show');

  }

  $scope.updateRecord = function(data) {

    $scope.checkid(data.item_id);

    if($scope.count <= 0 || data.old_id == data.item_id){

      valid = $("#edit-record").validationEngine('validate');

      if (valid) {

        $scope.data.PurchaseRequestSub[data.index] = data

        $('#edit-record-modal').modal('hide');

      }

    }else{

      $.gritter.add({

        title: 'Warning!',

        text: 'Item already exist.'

      });

    }

  }

  $scope.removeRecord = function(index){

    $scope.data.PurchaseRequestSub.splice(index, 1);

  }

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/purchase-requests'; 

      }

    });

  }

  $scope.save = function(data){

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PurchaseRequest.save($scope.data , function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:e.msg

          });

           window.location = '#/purchase-requests'; 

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

app.controller('PurchaseRequestsViewController', function($scope, $routeParams, PurchaseRequest, Select,PRApprove,PRDisapprove,PRCancel,PRConfirm) {

  $scope.id = $routeParams.id;

  // load

  $scope.load = function() {

    PurchaseRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.prImage = e.images;

    });

  }

  $scope.load();

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.pr_no + '?', function(e){

      if(e) {

        PRApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Purchase Request has been approved.'

            });

          }

          window.location = "#/purchase-requests";

        });

      }

    });

  }

  $scope.confirm = function(data){  

    bootbox.confirm('Are you sure you want to cancel application ' +  data.pr_no + '?', function(b){

      if(b) {

        PRConfirm.update({id:data.id},$scope.data, function(e){

          if(e.ok){

            $.gritter.add({

              title : 'Successful!',

              text : 'Purchase Request has been confirmed.'

            });

            $scope.load();

            window.location = "#/purchase-requests";

          }

        });

      }

    });

  }

  $scope.cancel = function(data){  

    bootbox.confirm('Are you sure you want to cancel application ' +  data.pr_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            PRCancel.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Purchase Request has been cancelled.'

                });

                $scope.load();

                window.location = "#/purchase-requests";

              }

            });

          }

        });

      }

    });

  }

  $scope.disapprove = function(data){  

    bootbox.confirm('Are you sure you want to disapprove application ' +  data.pr_no + '?', function(b){

      if(b) {

        bootbox.prompt('REASON ?', function(result){

          if(result){

            $scope.data = {

              explanation : result

            };

            PRDisapprove.update({id:data.id},$scope.data, function(e){

              if(e.ok){

                $.gritter.add({

                  title : 'Successful!',

                  text : 'Purchase Request has been disapproved.'

                });

                $scope.load();

                window.location = "#/purchase-requests";

              }

            });

          }

        });

      }

    });

  }

  $scope.print = function(id){
  
    printTable(base + 'print/purchase_request_view/'+id);

  } 

});

app.controller('PurchaseRequestsEditController', function($scope, $routeParams, PurchaseRequest,PurchaseManagement, Select) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.data = {

    PurchaseRequest : {},

    PurchaseRequestSub: []

  };

  Select.get({code: 'plantilla_division'}, function(e){

    $scope.divisions = e.data;

  });

  Select.get({code: 'plantilla_section'}, function(e){

    $scope.sections = e.data;

  });
  
  // load

  $scope.load = function() {

    PurchaseRequest.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.data.PurchaseRequestSub = e.data.PurchaseRequestSubEdit;

    });

  }

  $scope.load();

  $scope.checkid = function(id){

    $scope.count = 0;

    $.each($scope.data.PurchaseRequestSub,function(i,val){

      if(val.item_id == id){

        $scope.count += 1;

      }

    });

  }

  $scope.getItems = function(item_category){

    if(item_category !== null && item_category !== undefined && item_category !== ""){

      Select.get({code: 'pr-items',type : item_category}, function(e){

        $scope.items = e.data;

      });

    }

  }

  $scope.getItemData = function(id){

    if(id !== null && id !== undefined && id !== ""){

      PurchaseManagement.get({ id: id }, function(e) {

        $scope.record.item_name = e.Purchase.data.item_name;

        $scope.record.item_no = e.Purchase.data.item_no;

        $scope.record.description = e.Purchase.data.description;

        $scope.record.um = e.data.Purchase.um;

      });

    }

  }

  $scope.addRecord = function(a) {

    $("#record-modal").validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  }

  $scope.saveRecord = function(data){

    $scope.checkid(data.item_id);

    if($scope.count <= 0){

      valid = $("#record-modal").validationEngine('validate');

      if (valid) {

        $scope.data.PurchaseRequestSub.push(data);

        $('#add-record-modal').modal('hide');  

      }

    }else{

      $.gritter.add({

        title: 'Warning!',

        text: 'Item already exist.'

      });

    }
    
  }

  $scope.editRecord = function(index, data) {

    $("#edit-record").validationEngine('attach');

    data.old_id = data.item_id;

    $scope.record = {

      index : index,

      old_id : data.item_id,

      description : data.description,

      drop_to_select : data.drop_to_select,

      item_category : data.item_category,

      item_id : data.item_id,

      item_name : data.item_name,

      item_no : data.item_no,

      qty : data.qty,

      um : data.um

    };

    $scope.getItems(data.item_category);

    $('#edit-record-modal').modal('show');

  }

  $scope.updateRecord = function(data) {

    $scope.checkid(data.item_id);

    if($scope.count <= 0 || data.old_id == data.item_id){

      valid = $("#edit-record").validationEngine('validate');

      if (valid) {

        $scope.data.PurchaseRequestSub[data.index] = data

        $('#edit-record-modal').modal('hide');

      }

    }else{

      $.gritter.add({

        title: 'Warning!',

        text: 'Item already exist.'

      });

    }

  }

  $scope.removeRecord = function(index){

    $scope.data.PurchaseRequestSub.splice(index, 1);

  }

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/purchase-requests'; 

      }

    });

  }

  $scope.save = function(data){ 
    
    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      PurchaseRequest.update({ id: $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:e.msg

          });

           window.location = '#/purchase-requests'; 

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
