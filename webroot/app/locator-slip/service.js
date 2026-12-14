 app.factory("LocatorSlip", function($resource) {

  return $resource( api + "locator_slips/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("LocatorSlipApprove", function($resource) {

  return $resource( api + "locator_slips/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("LocatorSlipConfirm", function($resource) {

  return $resource( api + "locator_slips/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("LocatorSlipDisapproved", function($resource) {

  return $resource( api + "locator_slips/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("LocatorSlipCancel", function($resource) {

  return $resource( api + "locator_slips/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

