 app.factory("PayrollDeduction", function($resource) {

  return $resource( api + "payroll_deductions/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

