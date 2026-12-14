 app.factory("LeaveApplication", function($resource) {

  return $resource( api + "leave_applications/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

//Certify

app.factory("LeaveApplicationCertify", function($resource) {

  return $resource( api + 'leave_applications/certify/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Approval

app.factory("LeaveApplicationApprove", function($resource) {

  return $resource( api + 'leave_applications/approve/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Disapproval

app.factory("LeaveApplicationDisapprove", function($resource) {  

  return $resource( api + 'leave_applications/disapprove/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("LeaveApplicationCancel", function($resource) {

  return $resource( api + "leave_applications/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

