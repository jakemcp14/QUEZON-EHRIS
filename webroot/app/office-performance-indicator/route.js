app.config(function($routeProvider) {

  $routeProvider

    .when('/office-performance-indicator', {

    templateUrl: tmp + 'office_performance_indicator__index',

    controller: 'OfficePerformanceMonitoringController',

  })

  .when('/office-performance-indicator/add', {

    templateUrl: tmp + 'office_performance_indicator__add',

    controller: 'OfficePerformanceMonitoringAddController',

  })

  .when('/office-performance-indicator/view/:id', {

    templateUrl: tmp + 'office_performance_indicator__view',

    controller: 'OfficePerformanceMonitoringViewController',

  })

  .when('/office-performance-indicator/edit/:id', {

    templateUrl: tmp + 'office_performance_indicator__edit',

    controller: 'OfficePerformanceMonitoringEditController',

  });

});


