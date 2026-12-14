 app.factory("PtwarPerformanceEvaluation", function($resource) {

  return $resource( api + "ptwar_performance_evaluations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

