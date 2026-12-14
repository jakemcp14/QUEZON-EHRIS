 app.factory("PagIbig", function($resource) {

  return $resource( api + "pag_ibigs/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
