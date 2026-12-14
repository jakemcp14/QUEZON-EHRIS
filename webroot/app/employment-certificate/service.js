 app.factory("EmploymentCertificate", function($resource) {

  return $resource( api + "employment_certificates/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("EmploymentCertificateSaveAmount", function($resource) {

  return $resource( api + 'employment_certificates/save_amount/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Certify

app.factory("EmploymentCertificateEndorse", function($resource) {

  return $resource( api + 'employment_certificates/endorse/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Approval

app.factory("EmploymentCertificateApprove", function($resource) {

  return $resource( api + 'employment_certificates/approve/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Disapproval

app.factory("EmploymentCertificateDisapprove", function($resource) {  

  return $resource( api + 'employment_certificates/disapprove/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("EmploymentCertificateCancel", function($resource) {

  return $resource( api + "employment_certificates/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

