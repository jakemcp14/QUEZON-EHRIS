 app.factory("PositionProfiling", function($resource) {

  return $resource( api + "position_profilings/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

