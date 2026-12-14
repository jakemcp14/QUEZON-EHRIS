 app.factory("NationalAwardNomination", function($resource) {

  return $resource( api + "national_award_nominations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("NationalAwardNominationApprove", function($resource) {

  return $resource( api + "national_award_nominations/approved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("NationalAwardNominationDisapprove", function($resource) {

  return $resource( api + "national_award_nominations/disapproved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});



