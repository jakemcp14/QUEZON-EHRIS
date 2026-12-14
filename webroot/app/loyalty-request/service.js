app.factory("LoyaltyRequest", function($resource) {
  return $resource( api + "loyalty_requests/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

app.factory("LoyaltyRequestSaveAmount", function($resource) {
  return $resource( api + 'loyalty_requests/save_amount/:id', {id:'@id'}, {
    query: { method: 'GET', isArray: false },
    save: { method: 'POST' },  // Added explicit save method
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

//Endorse (not Certify)
app.factory("LoyaltyRequestEndorse", function($resource) {
  return $resource( api + 'loyalty_requests/endorse/:id', {id:'@id'}, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

//Approval
app.factory("LoyaltyRequestApprove", function($resource) {
  return $resource( api + 'loyalty_requests/approve/:id', {id:'@id'}, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

//Disapproval
app.factory("LoyaltyRequestDisapprove", function($resource) {  
  return $resource( api + 'loyalty_requests/disapprove/:id', {id:'@id'}, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

app.factory("LoyaltyRequestCancel", function($resource) {
  return $resource( api + "loyalty_requests/cancel/:id", { id: '@id' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});