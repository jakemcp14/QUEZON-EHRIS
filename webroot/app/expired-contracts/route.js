app.config(function($routeProvider) {

  $routeProvider

  .when('/expired-contracts', {

    templateUrl: tmp +'expired_contracts__index',

    controller: 'ExpiredContractsController',

  });

});