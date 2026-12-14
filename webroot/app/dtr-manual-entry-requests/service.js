 app.factory("DtrManualEntryRequest", function($resource) {

  return $resource( api + "dtr_manual_entry_requests/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("DtrManualEntryRequestApprove", function($resource) {

  return $resource( api + "dtr_manual_entry_requests/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("DtrManualEntryRequestConfirm", function($resource) {

  return $resource( api + "dtr_manual_entry_requests/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("DtrManualEntryRequestDisapproved", function($resource) {

  return $resource( api + "dtr_manual_entry_requests/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("DtrManualEntryRequestCancel", function($resource) {

  return $resource( api + "dtr_manual_entry_requests/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

