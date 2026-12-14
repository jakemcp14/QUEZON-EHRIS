app.config(function($routeProvider) {

  $routeProvider

    .when('/performance-monitoring-customer-satisfaction', {

    templateUrl: tmp + 'performance_monitoring_customer_satisfaction__index',

    controller: 'PerformanceMonitoringCustomerSatisfactionController',

  })

  .when('/performance-monitoring-customer-satisfaction/add', {

    templateUrl: tmp + 'performance_monitoring_customer_satisfaction__add',

    controller: 'PerformanceMonitoringCustomerSatisfactionAddController',

  })

  .when('/performance-monitoring-customer-satisfaction/view/:id', {

    templateUrl: tmp + 'performance_monitoring_customer_satisfaction__view',

    controller: 'PerformanceMonitoringCustomerSatisfactionViewController',

  })

  .when('/performance-monitoring-customer-satisfaction/edit/:id', {

    templateUrl: tmp + 'performance_monitoring_customer_satisfaction__edit',

    controller: 'PerformanceMonitoringCustomerSatisfactionEditController',

  });

});


