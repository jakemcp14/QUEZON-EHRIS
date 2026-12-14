app.config(function($routeProvider) {

  $routeProvider

    .when('/performance-monitoring-written-tasks', {

    templateUrl: tmp + 'performance_monitoring_written_tasks__index',

    controller: 'PerformanceMonitoringWrittenTaskController',

  })

  .when('/performance-monitoring-written-tasks/add', {

    templateUrl: tmp + 'performance_monitoring_written_tasks__add',

    controller: 'PerformanceMonitoringWrittenTaskAddController',

  })

  .when('/performance-monitoring-written-tasks/view/:id', {

    templateUrl: tmp + 'performance_monitoring_written_tasks__view',

    controller: 'PerformanceMonitoringWrittenTaskViewController',

  })

  .when('/performance-monitoring-written-tasks/edit/:id', {

    templateUrl: tmp + 'performance_monitoring_written_tasks__edit',

    controller: 'PerformanceMonitoringWrittenTaskEditController',

  });

});


