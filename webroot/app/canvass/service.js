 app.factory("Canvass", function($resource) {

  return $resource( api + "canvasses/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});