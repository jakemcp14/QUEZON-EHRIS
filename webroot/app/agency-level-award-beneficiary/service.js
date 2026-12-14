 app.factory("AgencyLevelAwardBeneficiary", function($resource) {

  return $resource( api + "agency_level_award_beneficiaries/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AgencyLevelAwardBeneficiaryApprove", function($resource) {

  return $resource( api + "agency_level_award_beneficiaries/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AgencyLevelAwardBeneficiaryDisapproved", function($resource) {

  return $resource( api + "agency_level_award_beneficiaries/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



