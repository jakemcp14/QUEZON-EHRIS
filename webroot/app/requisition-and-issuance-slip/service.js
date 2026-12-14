 app.factory("RequisitionAndIssuanceSlip", function($resource) {

  return $resource( api + "requisition_and_issuance_slips/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("RequisitionAndIssuanceSlipApproved", function($resource) {

  return $resource( api + "requisition_and_issuance_slips/approved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});