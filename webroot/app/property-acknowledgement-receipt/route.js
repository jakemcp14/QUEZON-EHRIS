app.config(function($routeProvider) {

  $routeProvider

  .when('/property-acknowledgement-receipt', {

    templateUrl: tmp + 'property_acknowledgement_receipt__index',

    controller: 'PropertyAcknowledgementReceiptController',

  })

 .when('/property-acknowledgement-receipt/view/:id', {

   templateUrl: tmp + 'property_acknowledgement_receipt__view',

   controller: 'PropertyAcknowledgementReceiptViewController',

 })

  .when('/property-acknowledgement-receipt/edit/:id', {

   templateUrl: tmp + 'property_acknowledgement_receipt__edit',

   controller: 'PropertyAcknowledgementReceiptEditController',

 })

  .when('/property-acknowledgement-receipt/add', {

    templateUrl: tmp + 'property_acknowledgement_receipt__add',

    controller: 'PropertyAcknowledgementReceiptAddController',

  });

});