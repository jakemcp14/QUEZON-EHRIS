 app.factory("AuthorityToRenderOvertime", function($resource) {

  return $resource( api + "authority_to_render_overtimes/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AuthorityToRenderOvertimeApprove", function($resource) {

  return $resource( api + "authority_to_render_overtimes/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AuthorityToRenderOvertimeConfirm", function($resource) {

  return $resource( api + "authority_to_render_overtimes/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AuthorityToRenderOvertimeDisapproved", function($resource) {

  return $resource( api + "authority_to_render_overtimes/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AuthorityToRenderOvertimeCancel", function($resource) {

  return $resource( api + "authority_to_render_overtimes/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

