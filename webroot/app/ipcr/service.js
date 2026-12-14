 app.factory("Ipcr", function($resource) {

  return $resource( api + "ipcrs/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

