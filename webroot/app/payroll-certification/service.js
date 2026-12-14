 app.factory("PayrollCertification", function($resource) {

  return $resource( api + "payroll_certifications/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

