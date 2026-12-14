 app.factory("AgencyLevelAwardNomination", function($resource) {

  return $resource( api + "agency_level_award_nominations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AgencyLevelAwardNominationApprove", function($resource) {

  return $resource( api + "agency_level_award_nominations/approved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("AgencyLevelAwardNominationDisapprove", function($resource) {

  return $resource( api + "agency_level_award_nominations/disapproved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});



