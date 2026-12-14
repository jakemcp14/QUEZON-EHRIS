 app.factory("OfficePerformance", function($resource) {

  return $resource( api + "office_performances/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

