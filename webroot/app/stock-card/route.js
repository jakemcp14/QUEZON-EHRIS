app.config(function($routeProvider) {
 
  $routeProvider
 
  .when('/stock-card', {
    
    templateUrl: tmp + 'stock_card__index',

    controller: 'StockCardController',
    
  })

  .when('/stock-card/view/:id', {

    templateUrl: tmp + 'stock_card__view',

    controller: 'StockCardViewController',

  });

});


