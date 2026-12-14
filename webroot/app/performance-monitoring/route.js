app.config(function($routeProvider) {

  $routeProvider

    .when('/performance-monitoring', {

    templateUrl: tmp + 'performance_monitoring__index',

    controller: 'PerformanceMonitoringController',

  });

});


