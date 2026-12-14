app.config(function($routeProvider) {
  $routeProvider
  .when('/customer-logs', {
    templateUrl: tmp + 'customer_logs__index',
    controller: 'CustomerLogController',
  })
  .when('/customer-log/view/:id', {
    templateUrl: tmp + 'customer_logs__view',
    controller: 'CustomerLogViewController',
  })
  .when('/customer-log/add', {
    templateUrl: tmp + 'customer_logs__add',
    controller: 'CustomerLogAddController',
  })
  .when('/customer-log/edit/:id', {
    templateUrl: tmp + 'customer_logs__edit',
    controller: 'CustomerLogEditController',
  });
});