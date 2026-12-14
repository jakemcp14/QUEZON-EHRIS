
// app.factory("Setting", function($resource) {
	// return $resource( api + "settings/:id", { id: '@id', search: '@search' }, {
		// query: { method: 'GET', isArray: false },
		// update: { method: 'PUT' },
		// search: { method: 'GET' },
	// });
// });
// app.factory("Discount", function($resource) {
	// return $resource( api + "discounts/:id", { id: '@id', search: '@search' }, {
		// query: { method: 'GET', isArray: false },
		// update: { method: 'PUT' },
		// search: { method: 'GET' },
	// });
// });
// app.factory("Charge", function($resource) {
	// return $resource( api + "charges/:id", { id: '@id', search: '@search' }, {
		// query: { method: 'GET', isArray: false },
		// update: { method: 'PUT' },
		// search: { method: 'GET' },
	// });
// });



// app.config(function($routeProvider) {
  // $routeProvider
  // .when('/charges', {
    // templateUrl: base + '/settings/charges',
    // controller: 'ChargeController',
  // })
  // .when('/settings/addcharges', {
    // templateUrl: base + '/settings/addcharges',
    // controller: 'SettingAddRoomChargesController',
  // })
  // .when('/settings/chargesedit/:id', {
    // templateUrl: base + '/settings/chargesedit',
    // controller: 'SettingEditRoomChargesController',
  // });
// });

//controller

// app.controller('SettingRoomTypeController', function($scope,RoomType){
	// RoomType.query(function(data) {
		// $scope.datas = data.result;
	// });
	
	// $scope.remove = function(data){
		// console.log($scope.data)
		// msg = confirm('Are you sure you want to delete?');
		// if(msg){
			// RoomType.remove({ id:data.id }, function(e){
				// if(e.response){
					// $.gritter.add({ title: 'Successful!', text: e.message });
					// $scope.datas.splice( $scope.datas.indexOf(data), 1 );
				// }
			// });
			
		// } 
	// }
	
// });


// app.controller('SettingDiscountController', function($scope,Discount){
	// Discount.query(function(data) {
		// $scope.datas = data.result;
	// });
	// $scope.remove = function(data){
		// console.log($scope.data)
		// msg = confirm('Are you sure you want to delete?');
		// if(msg){
			// Discount.remove({ id:data.id }, function(e){
				// if(e.response){
					// $.gritter.add({ title: 'Successful!', text: e.message });
					// $scope.datas.splice( $scope.datas.indexOf(data), 1 );
				// }
			// });
			
		// } 
	// }
// });
// app.controller('ChargeController', function($scope, Charge){
	// Charge.query(function(data) {
		// $scope.datas = data.result;
	// });
	// $scope.remove = function(data){
		// console.log($scope.data)
		// msg = confirm('Are you sure you want to delete?');
		// if(msg){
			// Charge.remove({ id:data.id }, function(e){
				// if(e.response){
					// $.gritter.add({ title: 'Successful!', text: e.message });
					// $scope.datas.splice( $scope.datas.indexOf(data), 1 );
				// }
			// });
			
		// } 
	// }
// });
// app.controller('SettingAddRoomChargesController', function($scope,Charge){
	// $scope.save = function(){
	// console.log($scope.data);
	// valid = $("#form").validationEngine('validate');
		// if(valid){
		// Charge.save($scope.data, function(e){
			// if(e.response){
				// $.gritter.add({ title: 'Successful!', text: e.message });
				// window.location = '#settings/charges';
			// }
		// });
	  // }
	// }
// });
// app.controller('SettingAddRoomTypesController', function($scope,RoomType){
	// $scope.save = function(){
		// console.log($scope.data);
		// valid = $("#form").validationEngine('validate');
		// if(valid){
		// RoomType.save($scope.data, function(e){
			// if(e.response){
				// $.gritter.add({ title: 'Successful!', text: e.message });
				// window.location = '#settings/roomtypes';
			// }
		// });
	  // }
	// }
// });
// app.controller('SettingAddDiscountsController', function($scope,Discount){
	// $scope.save = function(){
		// console.log($scope.data);
		// valid = $("#form").validationEngine('validate');
		// if(valid){
		// Discount.save($scope.data, function(e){
			// if(e.response){
				// $.gritter.add({ title: 'Successful!', text: e.message });
				// window.location = '#settings/discounts';
			// }
		// });
	  // }
	// }
// });
// app.controller('SettingEditRoomTypesController', function($scope,$stateParams,RoomType){
	// RoomType.get({id:$stateParams.id}, function(e){
		// $scope.data = e.result;
	// });
	
	// $scope.save = function(){
		// valid = $("#form").validationEngine('validate');
		// if(valid){
		// RoomType.update({id:$stateParams.id}, $scope.data, function(e){
			// if(e.response){
				// $.gritter.add({ title: 'Successful!', text: e.message });
				// window.location = '#settings/roomtypes';
			// }
		// });
	  // }
	// }
// });
// app.controller('SettingEditDiscountsController', function($scope,$stateParams,Discount){
	// Discount.get({id:$stateParams.id}, function(e){
		// $scope.data = e.result;
	// });
	// $scope.save = function(){
		// valid = $("#form").validationEngine('validate');
		// if(valid){
		// Discount.update({id:$stateParams.id}, $scope.data, function(e){
			// if(e.response){
				// $.gritter.add({ title: 'Successful!', text: e.message });
				// window.location = '#settings/discounts';
			// }
		// });
	  // }
	// }
// });
// app.controller('SettingEditRoomChargesController', function($scope,$stateParams,Charge){
	// Charge.get({id:$stateParams.id}, function(e){
		// $scope.data = e.result;
	// });
	// $scope.save = function(){
		// valid = $("#form").validationEngine('validate');
		
		// if(valid){
		// Charge.update({id:$stateParams.id}, $scope.data, function(e){
			// if(e.response){
				// $.gritter.add({ title: 'Successful!', text: e.message });
				// window.location = '#settings/charges';
			// }
		// });
	  // }
	// }
// });





