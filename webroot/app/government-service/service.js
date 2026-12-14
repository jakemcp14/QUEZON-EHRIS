 app.factory("GovernmentService", function($resource) {

  return $resource( api + "government_services/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
