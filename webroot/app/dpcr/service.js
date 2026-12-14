 app.factory("Dpcr", function($resource) {

  return $resource( api + "dpcrs/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

