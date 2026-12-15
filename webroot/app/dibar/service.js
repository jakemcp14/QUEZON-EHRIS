app.factory("Dibar", function($resource) {

  return $resource(api + "dibars/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});
