 app.factory("EmploymentClearance", function($resource) {

  return $resource( api + "employment_clearance/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("EmploymentClearanceSaveAmount", function($resource) {

  return $resource( api + 'employment_clearance/save_amount/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Certify

app.factory("EmploymentClearanceEndorse", function($resource) {

  return $resource( api + 'employment_clearance/endorse/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Approval

app.factory("EmploymentClearanceApprove", function($resource) {

  return $resource( api + 'employment_clearance/approve/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Disapproval

app.factory("EmploymentClearanceDisapprove", function($resource) {  

  return $resource( api + 'employment_clearance/disapprove/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("EmploymentClearanceCancel", function($resource) {

  return $resource( api + "employment_clearance/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

