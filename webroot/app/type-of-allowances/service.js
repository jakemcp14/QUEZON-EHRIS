 app.factory("TypeOfAllowance", function($resource) {

  return $resource( api + "type_of_allowances/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

