 app.factory("EmployeeIncentive", function($resource) {

  return $resource( api + "employee_incentives/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("EmployeeIncentiveMultiple", function($resource) {

  return $resource( api + 'employee_incentives/multiple/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
