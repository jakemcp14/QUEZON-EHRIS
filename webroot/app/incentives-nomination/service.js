 app.factory("IncentiveNomination", function($resource) {

  return $resource( api + "incentive_nominations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("IncentiveNominationApprove", function($resource) {

  return $resource( api + "incentive_nominations/approved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("IncentiveNominationDisapprove", function($resource) {

  return $resource( api + "incentive_nominations/disapproved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});



