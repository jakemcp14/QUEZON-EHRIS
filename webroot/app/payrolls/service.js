app.factory("Payroll", function($resource) {

  return $resource( api + "payrolls/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


 app.factory("PayrollRecord", function($resource) {
  return $resource( api + "payroll_records/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});







