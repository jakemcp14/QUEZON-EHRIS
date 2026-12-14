 app.factory("ApprovalApplicant", function($resource) {

  return $resource( api + "approval_applicants/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



