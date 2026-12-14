 app.factory("PtwarKrasKpi", function($resource) {

  return $resource( api + "ptwar_kras_kpis/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

