app.factory("Ors", function($resource) {

  return $resource( api + "ors/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});

