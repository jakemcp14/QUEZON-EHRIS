app.controller('StockCardController', function($scope, Select,PurchaseManagement) {

  Select.get({code: 'stock-item-categories'}, function(e){

    $scope.category = e.data;

    if($scope.category.length > 0){

      $scope.currentCategory = e.data[0].id;

      $scope.load();

    }

  });

  $scope.SelectCategory = function(index,category){

    $scope.currentCategory = category.id;

    $scope.currentIndex = index;

    $scope.load();

  }

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['type'] = $scope.currentCategory;

    PurchaseManagement.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.reload = function(options) {

    $scope.searchTxt = '';

    $scope.load();

  }

  $scope.search = function(search) {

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

    if ($scope.searchTxt !== undefined && $scope.searchTxt != null){

      printTable(base + 'print/stock_card?search='+$scope.searchTxt + '&type=' + $scope.currentCategory);
    
    }else{

      printTable(base + 'print/stock_card?type=' + $scope.currentCategory);

    }

  }

});

app.controller('StockCardViewController', function($scope, $routeParams, PurchaseManagement,EditPurchaseManagement, Select) {
  
  $scope.id = $routeParams.id;

  // load inventories

  $scope.load = function() {

    $scope.isProperty = $routeParams.property !== undefined ? true : false;

    PurchaseManagement.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.mgmt = true;

    });

  }

  $scope.load();

  $scope.print = function(stock) {

    printTable(base + 'print/stock_card_view/'+ $scope.id + '?stock_id=' + stock.id);

  }

  $scope.updateData = function(id,value){
    
    EditPurchaseManagement.update({id: id}, value, function(e){ 

      if (e.ok) {

        $.gritter.add({

          title: 'Successful',

          text : e.msg

        });

      }else{

        $.gritter.add({

          title: 'Warning',

          text : 'Failed to update'

        });

      }
          
    });

  }

});