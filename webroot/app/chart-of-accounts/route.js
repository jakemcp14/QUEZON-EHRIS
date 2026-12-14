app.config(function($routeProvider) {
  $routeProvider
  .when('/chart-of-accounts', {
    templateUrl: tmp + 'accounts__all',
    controller: 'ChartAccountController',
  });
});





