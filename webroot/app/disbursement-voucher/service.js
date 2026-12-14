app.factory("DisbursementVoucher", function($resource) {

  return $resource( api + "disbursement_vouchers/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});

