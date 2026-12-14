app.config(function($routeProvider) {

  $routeProvider

  .when('/job-orders', {

    templateUrl: tmp +'job_orders__index',

    controller: 'JobOrdersController',

  })

  .when('/job-orders/add', {

    templateUrl: tmp + 'job_orders__add',

    controller: 'JobOrdersAddController',

  })

  .when('/job-orders/edit/:id', {

    templateUrl: tmp + 'job_orders__edit',

    controller: 'JobOrdersEditController',

  })

  .when('/job-orders/view/:id', {

    templateUrl: tmp + 'job_orders__view',

    controller: 'JobOrdersViewController',

  });

});