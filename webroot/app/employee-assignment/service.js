 app.factory("EmployeeAssignment", function($resource) {

  return $resource( api + "employee_assignments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

