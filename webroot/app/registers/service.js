app.factory("Registers", function($resource) {

  return $resource( api + 'registers/:id', {id:'@id', search: '@search'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: {method: 'GET'}

  });

});