app.config(function($routeProvider) {
  
  $routeProvider
  
  .when('/requisition-and-issuance-slip', {
  
    templateUrl: tmp + 'requisition_and_issuance_slip__index',
  
    controller: 'RequisitionAndIssuanceSlipController',
  
  })
  
  .when('/requisition-and-issuance-slip/add', {
  
    templateUrl: tmp + 'requisition_and_issuance_slip__add',
  
    controller: 'RequisitionAndIssuanceSlipAddController',
  
  })
  .when('/requisition-and-issuance-slip/view/:id', {
  
    templateUrl: tmp + 'requisition_and_issuance_slip__view',
  
    controller: 'RequisitionAndIssuanceSlipViewController',
  
  })
  .when('/requisition-and-issuance-slip/edit/:id', {
  
    templateUrl: tmp + 'requisition_and_issuance_slip__edit',
  
    controller: 'RequisitionAndIssuanceSlipEditController',
  
  });

});


