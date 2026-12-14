 app.factory("IncentiveBeneficiary", function($resource) {

  return $resource( api + "incentive_beneficiaries/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("IncentiveBeneficiaryApprove", function($resource) {

  return $resource( api + "incentive_beneficiaries/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("IncentiveBeneficiaryDisapproved", function($resource) {

  return $resource( api + "incentive_beneficiaries/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});



