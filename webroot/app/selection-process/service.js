 app.factory("SelectionProcess", function($resource) {

  return $resource( api + "selection_processes/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

