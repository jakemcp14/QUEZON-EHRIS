 app.factory("PerformanceMonitoringNonWrittenTask", function($resource) {

  return $resource( api + "performance_monitoring_non_written_tasks/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

