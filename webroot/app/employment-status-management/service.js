 app.factory("EmploymentStatus", function($resource) {

  return $resource( api + "employment_statuses/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

