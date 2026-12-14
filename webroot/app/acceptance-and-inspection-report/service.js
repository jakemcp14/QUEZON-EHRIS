app.factory("AcceptanceAndInspectionReport", function($resource) {

  return $resource( api + "acceptance_and_inspection_reports/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


app.factory("AirApprove", function($resource) {

  return $resource( api + "acceptance_and_inspection_reports/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AirConfirm", function($resource) {

  return $resource( api + "acceptance_and_inspection_reports/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AirDisapproved", function($resource) {

  return $resource( api + "acceptance_and_inspection_reports/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AirCancel", function($resource) {

  return $resource( api + "acceptance_and_inspection_reports/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});