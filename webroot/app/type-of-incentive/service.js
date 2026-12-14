 app.factory("TypeOfIncentive", function($resource) {

  return $resource( api + "type_of_incentives/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

