app.factory("ShortList", function($resource) {

  return $resource( api + "shortlisted_applicants/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },
  
    update: { method: 'PUT' },
  
    search: { method: 'GET' },
  
  });

});

app.factory("ShortListEmail", function($resource) {

  return $resource( api + "shortlisted_applicants/email/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("ShortListNext", function($resource) {

  return $resource( api + "shortlisted_applicants/next/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("ShortListDisapprove", function($resource) {

  return $resource( api + "shortlisted_applicants/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



