app.config(function($routeProvider) {

  $routeProvider

    .when('/performance-monitoring-non-written-tasks', {

    templateUrl: tmp + 'performance_monitoring_non_written_tasks__index',

    controller: 'PerformanceMonitoringNonWrittenTaskController',

  })

  .when('/performance-monitoring-non-written-tasks/add', {

    templateUrl: tmp + 'performance_monitoring_non_written_tasks__add',

    controller: 'PerformanceMonitoringNonWrittenTaskAddController',

  })

  .when('/performance-monitoring-non-written-tasks/view/:id', {

    templateUrl: tmp + 'performance_monitoring_non_written_tasks__view',

    controller: 'PerformanceMonitoringNonWrittenTaskViewController',

  })

  .when('/performance-monitoring-non-written-tasks/edit/:id', {

    templateUrl: tmp + 'performance_monitoring_non_written_tasks__edit',

    controller: 'PerformanceMonitoringNonWrittenTaskEditController',

  });

});


