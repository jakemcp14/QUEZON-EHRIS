 app.factory("LeaveCancellationRequest", function($resource) {

  return $resource( api + "leave_cancellation_requests/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("LeaveCancellationRequestApprove", function($resource) {

  return $resource( api + "leave_cancellation_requests/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("LeaveCancellationRequestConfirm", function($resource) {

  return $resource( api + "leave_cancellation_requests/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("LeaveCancellationRequestDisapproved", function($resource) {

  return $resource( api + "leave_cancellation_requests/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("LeaveCancellationRequestCancel", function($resource) {

  return $resource( api + "leave_cancellation_requests/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

