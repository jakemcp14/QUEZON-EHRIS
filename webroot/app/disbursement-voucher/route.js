app.config(function($routeProvider) {

  $routeProvider

  .when('/disbursement-voucher', {

    templateUrl: tmp + 'disbursement_voucher__index',

    controller: 'DisbursementVoucherController',

  })

  .when('/disbursement-voucher/view/:id', {

    templateUrl: tmp + 'disbursement_voucher__view',

    controller: 'DisbursementVoucherViewController',

  })

  .when('/disbursement-voucher/edit/:id', {

    templateUrl: tmp + 'disbursement_voucher__edit',

    controller: 'DisbursementVoucherEditController',

  })

  .when('/disbursement-voucher/add', {

    templateUrl: tmp + 'disbursement_voucher__add',

    controller: 'DisbursementVoucherAddController',

  });

});











