app.factory("SelfDailyTimeRecord", function($resource) {

  return $resource( api + "self_daily_time_records/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("DailyTimeRecordSync", function($resource) {

  return $resource( api + "daily_time_records/sync/:id", { id: '@id' }, {

  });

});

app.factory("DailyTimeRecordSub", function($resource) {

  return $resource( api + "daily_time_record_subs/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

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