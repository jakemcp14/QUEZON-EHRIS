 app.factory("NationalAwardBeneficiary", function($resource) {

  return $resource( api + "national_award_beneficiaries/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("NationalAwardBeneficiaryApprove", function($resource) {

  return $resource( api + "national_award_beneficiaries/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("NationalAwardBeneficiaryDisapproved", function($resource) {

  return $resource( api + "national_award_beneficiaries/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



