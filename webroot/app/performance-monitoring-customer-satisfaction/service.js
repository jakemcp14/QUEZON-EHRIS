 app.factory("PerformanceMonitoringCustomerSatisfaction", function($resource) {

  return $resource( api + "performance_monitoring_customer_satisfactions/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

