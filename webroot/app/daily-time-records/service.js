app.factory("DailyTimeRecord", function($resource) {

  return $resource( api + "daily_time_records/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("DailyTimeRecordSync", function($resource) {

  return $resource( api + "daily_time_records/sync/:id", { id: '@id' }, {

  });

});

app.factory("DailyTimeRecordSyncLogs", function($resource) {

  return $resource( api + "daily_time_records/sync_logs/:id", { id: '@id' }, {

  });

});


app.factory("DailyTimeRecordCompute", function($resource) {

  return $resource( api + "daily_time_records/compute/:id", { id: '@id' }, {

  });

});

app.factory("DailyTimeRecordSub", function($resource) {

  return $resource( api + "daily_time_record_subs/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    save: { method: 'POST' },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("DtrApprove", function($resource) {

  return $resource( api + "daily_time_records/approved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("DtrApproveAll", function($resource) {

  return $resource( api + "daily_time_records/approved_all/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("DailyTimeRecordRemoveImport", function($resource) {

  return $resource( api + "daily_time_records/remove_import/:id", { id: '@id' }, {

  });

});

app.factory("CashAdvancePayment", function($resource) {

  return $resource( api + "cash_advances/CashAdvancePay/:id", { id: '@id' }, {

  });

});

app.factory("CashAdvancePaymentView", function($resource) {

  return $resource( api + "cash_advances/CashAdvancePayView/:id", { id: '@id' }, {

  });

});

app.factory("ValePayment", function($resource) {

  return $resource( api + "vales/ValePayment/:id", { id: '@id' }, {

  });

});

app.factory("MealPayment", function($resource) {

  return $resource( api + "meals/MealPayment/:id", { id: '@id' }, {

  });

});

app.factory("LoanPayment", function($resource) {

  return $resource( api + "loans/LoanPayment/:id", { id: '@id' }, {

  });

});

app.factory("SocialSecurityPayment", function($resource) {

  return $resource( api + "social_security_systems/SocialSecurityPayment/:id", { id: '@id' }, {

  });

});

app.factory("PhilHealthPayment", function($resource) {

  return $resource( api + "philhealths/PhilHealthPayment/:id", { id: '@id' }, {

  });

});

app.factory("TaxPayment", function($resource) {

  return $resource( api + "taxes/TaxPayment/:id", { id: '@id' }, {

  });

});