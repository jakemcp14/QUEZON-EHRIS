// app.factory("BeginningBalance", function($resource) {
//   return $resource( api + "beginning-balances/:id", { id: '@id' }, {
//     query: { method: 'GET', isArray: false },
//     update: { method: 'PUT' },
//     search: { method: 'GET' },
//   });
// });

// app.factory("TrialBalance", function($resource) {
//   return $resource( api + "trial-balances/:id", { id: '@id' }, {
//     query: { method: 'GET', isArray: false },
//     update: { method: 'PUT' },
//     search: { method: 'GET' },
//   });
// });

// app.factory("BalanceSheet", function($resource) {
//   return $resource( api + "balance-sheets/:id", { id: '@id' }, {
//     query: { method: 'GET', isArray: false },
//     update: { method: 'PUT' },
//     search: { method: 'GET' },
//   });
// });

// app.factory("CashBook", function($resource) {
//   return $resource( api + "cash-books/:id", { id: '@id', search: '@search' }, {
//     query: { method: 'GET', isArray: false },
//     update: { method: 'PUT' },
//     search: { method: 'GET' },
//   });
// });