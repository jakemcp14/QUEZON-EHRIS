 app.factory("BuildOpcr", function($resource) {

  return $resource( api + "build_opcrs/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

