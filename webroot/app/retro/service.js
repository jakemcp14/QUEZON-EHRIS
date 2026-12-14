app.factory("Retro", function($resource) {

  return $resource( api + "retros/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
app.factory("RetroApprove", function($resource) {

  return $resource( api + "retros/approved/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
app.factory("RetroDisapproved", function($resource) {

  return $resource( api + "retros/disapproved/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


//  app.factory("PayrollRecord", function($resource) {
//   return $resource( api + "payroll_records/:id", { id: '@id', search: '@search' }, {
//     query: { method: 'GET', isArray: false },
//     update: { method: 'PUT' },
//     search: { method: 'GET' },
//   });
// });







