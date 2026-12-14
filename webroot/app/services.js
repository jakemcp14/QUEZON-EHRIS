app.factory("Select", function ($resource) {
    return $resource(api + 'select', {}, {
        query: { method: 'GET', isArray: false },
        update: { method: 'PUT' }
    });
});

app.service('TimeLogService', function($http) {
    this.getTimeLogs = function() {
        return $http.get('/api/timelogs/fetch');
    };
});


app.factory("ForgotPassword", function ($resource) {
    return $resource(api + 'forgot_password', {}, {
        query: { method: 'GET', isArray: false },
        update: { method: 'PUT' }
    });
});

app.factory("RetrievePassword", function ($resource) {
    return $resource(api + 'retrieve_password', {}, {
        query: { method: 'GET', isArray: false },
        update: { method: 'PUT' }
    });
});

app.factory("Register", function ($resource) {
    return $resource(api + 'register', {}, {
        query: { method: 'GET', isArray: false },
        update: { method: 'PUT' }
    });
});

app.factory("JobOpportunityApply", function ($resource) {
    return $resource(
        api + "publication_vacant_positions/apply/:id",
        { id: "@id" },
        {
            query: { method: "GET", isArray: false },
        }
    );
});

app.factory("JobApplicationApi", function ($resource) {
    return $resource(api + "walk_in_applicants/biotime_get_transactions/:id", { id: '@id' }, {
    });
});
app.factory("BioTimeService", function ($http, $q, $timeout) {
    const baseUrl = "http://192.168.1.100:4370";
    const username = "mcpadmin";
    const password = "admin101";

    let jwtToken = null;
    let tokenExpiry = null;
    let lastTimestamp = null; // Store last punch_time to fetch only new logs
    let isPolling = false;

    /**
     * Login to BioTime and get JWT token
     */
    function login() {
        const deferred = $q.defer();

        $http.post(baseUrl + "/jwt-api-token-auth/", {
            username: username,
            password: password
        }).then(function (res) {
            jwtToken = res.data.token;
            // JWT tokens typically expire after 1 hour, refresh before expiry
            tokenExpiry = Date.now() + (55 * 60 * 1000); // 55 minutes
            console.log("BioTime login successful");
            deferred.resolve(jwtToken);
        }).catch(function (err) {
            console.error("BioTime login failed", err);
            jwtToken = null;
            tokenExpiry = null;
            deferred.reject(err);
        });

        return deferred.promise;
    }

    /**
     * Check if token is valid and refresh if needed
     */
    function ensureValidToken() {
        if (!jwtToken || (tokenExpiry && Date.now() >= tokenExpiry)) {
            console.log("Token expired or invalid, refreshing...");
            return login();
        }
        return $q.resolve(jwtToken);
    }

    /**
     * Fetch transactions since lastTimestamp
     */
    function fetchTransactions() {
        const deferred = $q.defer();

        if (isPolling) {
            deferred.resolve([]); // Skip if already polling
            return deferred.promise;
        }

        isPolling = true;

        ensureValidToken().then(function (token) {
            let params = {
                page_size: 1000,
                page: 1
            };

            // Only fetch new records since last timestamp
            if (lastTimestamp) {
                params.start_time = lastTimestamp;
            }
            params.end_time = new Date().toISOString().replace('T', ' ').substring(0, 19);

            $http({
                method: 'GET',
                url: baseUrl + "/iclock/api/transactions/",
                headers: {
                    'Authorization': 'JWT ' + token
                },
                params: params,
                timeout: 10000 // 10 second timeout
            }).then(function (res) {
                const data = res.data.data || res.data || [];

                // Update lastTimestamp to the most recent transaction
                if (data.length > 0) {
                    // Sort by punch_time to get the latest
                    const sorted = data.sort(function (a, b) {
                        return new Date(b.punch_time) - new Date(a.punch_time);
                    });
                    lastTimestamp = sorted[0].punch_time;
                    console.log("Fetched " + data.length + " new transactions");
                }

                isPolling = false;
                deferred.resolve(data);
            }).catch(function (err) {
                console.error("Error fetching BioTime transactions", err);
                isPolling = false;

                // If authentication error, clear token and retry
                if (err.status === 401) {
                    jwtToken = null;
                    tokenExpiry = null;
                }

                deferred.reject(err);
            });
        }).catch(function (err) {
            isPolling = false;
            deferred.reject(err);
        });

        return deferred.promise;
    }

    /**
     * Get the last timestamp (for debugging)
     */
    function getLastTimestamp() {
        return lastTimestamp;
    }

    /**
     * Reset last timestamp (useful for full resync)
     */
    function resetLastTimestamp() {
        lastTimestamp = null;
        console.log("Last timestamp reset");
    }

    return {
        login: login,
        fetchTransactions: fetchTransactions,
        getLastTimestamp: getLastTimestamp,
        resetLastTimestamp: resetLastTimestamp
    };
});



// app.factory("BioTimeEmployees", function($resource) {
//   return $resource( api + 'biotime_attendances/get_biotime_employees', {}, { 
//     query: { method: 'GET', isArray: false }
//   });
// });

// app.factory("BioTimeAttendance", function($resource) {
//   return $resource( api + 'biotime_attendances/get_biotime_attendance', {}, { 
//     query: { method: 'GET', isArray: false, params: { start_date: '@start_date', end_date: '@end_date' } }
//   });
// });

// app.factory("BioTimeImport", function($resource) {
//   return $resource( api + 'biotime_attendances/import_to_dtr/:id', { id: '@id' }, { 
//     import: { method: 'POST', isArray: false }
//   });
// });

app.factory("BioTimeImportSync", function ($resource) {
    return $resource(api + 'biotime_attendances/import_and_sync/:id', { id: '@id' }, {
        importAndSync: { method: 'POST', isArray: false }
    });
});

// Add this to your services.js file

// Add this to your services.js file

// Add this to your services.js file

// Add this to your services.js file


// always required password
// app.factory('PasswordGuard', ['$q', '$http', '$rootScope', '$compile', function ($q, $http, $rootScope, $compile) {

//     var service = {
//         authenticated: false
//     };

//     // Function to create and show modal
//     function showPasswordModal() {
//         var deferred = $q.defer();

//         // Create modal HTML
//         var modalHtml =
//             '<div class="password-modal-overlay" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">' +
//             '    <div class="password-modal-content" style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.3); min-width: 400px;">' +
//             '        <h4 style="margin-top: 0;">Authentication Required</h4>' +
//             '        <form ng-submit="submitPassword()" name="passwordForm">' +
//             '            <div class="form-group">' +
//             '                <label for="modal-password">Please enter your password:</label>' +
//             '                <input type="password" ' +
//             '                       class="form-control" ' +
//             '                       id="modal-password" ' +
//             '                       ng-model="modalData.password" ' +
//             '                       placeholder="Enter password" ' +
//             '                       required ' +
//             '                       style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 3px;">' +
//             '            </div>' +
//             '            <div ng-show="modalData.errorMessage" style="color: red; margin: 10px 0; padding: 10px; background: #fee; border: 1px solid #fcc; border-radius: 3px;">' +
//             '                <strong>Error!</strong> {{modalData.errorMessage}}' +
//             '            </div>' +
//             '            <div style="text-align: right; margin-top: 15px;">' +
//             '                <button type="button" class="btn btn-default" ng-click="cancel()" style="padding: 8px 15px; margin-right: 5px; background: #f5f5f5; border: 1px solid #ccc; border-radius: 3px; cursor: pointer;">Cancel</button>' +
//             '                <button type="submit" class="btn btn-primary" ng-disabled="!passwordForm.$valid || modalData.isSubmitting" style="padding: 8px 15px; background: #337ab7; color: white; border: 1px solid #2e6da4; border-radius: 3px; cursor: pointer;">' +
//             '                    <span ng-show="modalData.isSubmitting">Verifying...</span>' +
//             '                    <span ng-hide="modalData.isSubmitting">Submit</span>' +
//             '                </button>' +
//             '            </div>' +
//             '        </form>' +
//             '    </div>' +
//             '</div>';

//         // Create new scope for modal
//         var modalScope = $rootScope.$new();
//         modalScope.modalData = {
//             password: '',
//             errorMessage: '',
//             isSubmitting: false
//         };

//         modalScope.submitPassword = function () {
//             modalScope.modalData.errorMessage = '';
//             modalScope.modalData.isSubmitting = true;

//             // Send password to CakePHP backend for verification
//             $http.post('/api/users/validatePassword', {
//                 password: modalScope.modalData.password
//             })
//                 .then(function (response) {
//                     modalScope.modalData.isSubmitting = false;

//                     if (response.data.valid) {
//                         // Password is correct, close modal with success
//                         closeModal(true);
//                     } else {
//                         // Password is incorrect
//                         modalScope.modalData.errorMessage = response.data.message || 'Invalid password. Please try again.';
//                         modalScope.modalData.password = ''; // Clear password field
//                     }
//                 })
//                 .catch(function (error) {
//                     modalScope.modalData.isSubmitting = false;
//                     modalScope.modalData.errorMessage = 'Error validating password. Please try again.';
//                     console.error('Password validation error:', error);
//                 });
//         };

//         modalScope.cancel = function () {
//             closeModal(false);
//         };

//         // Compile and append modal to body
//         var modalElement = $compile(modalHtml)(modalScope);
//         angular.element(document.body).append(modalElement);

//         // Focus on password input after a short delay
//         setTimeout(function () {
//             document.getElementById('modal-password').focus();
//         }, 100);

//         function closeModal(success) {
//             modalElement.remove();
//             modalScope.$destroy();

//             if (success) {
//                 deferred.resolve(true);
//             } else {
//                 deferred.reject('Authentication cancelled');
//             }
//         }

//         return deferred.promise;
//     }

//     // Main check function that will be called in route resolve
//     service.check = function () {
//         // ALWAYS show password modal for each route request
//         // No checking if already authenticated

//         // Show password modal and return promise
//         return showPasswordModal().then(function () {
//             return true;
//         });
//     };

//     // Reset authentication (useful for logout)
//     service.reset = function () {
//         service.authenticated = false;
//     };

//     return service;
// }]);


app.factory('PasswordGuard', ['$q', '$http', '$rootScope', '$compile', function ($q, $http, $rootScope, $compile) {

    var service = {
        authenticated: false
    };

    // Function to create and show modal
    function showPasswordModal() {
        var deferred = $q.defer();

        // Create modal HTML
        var modalHtml =
            '<div class="password-modal-overlay" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">' +
            '    <div class="password-modal-content" style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.3); min-width: 400px;">' +
            '        <h4 style="margin-top: 0;">Authentication Required</h4>' +
            '        <form ng-submit="submitPassword()" name="passwordForm">' +
            '            <div class="form-group">' +
            '                <label for="modal-password">Please enter your password:</label>' +
            '                <input type="password" ' +
            '                       class="form-control" ' +
            '                       id="modal-password" ' +
            '                       ng-model="modalData.password" ' +
            '                       placeholder="Enter password" ' +
            '                       required ' +
            '                       style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 3px;">' +
            '            </div>' +
            '            <div ng-show="modalData.errorMessage" style="color: red; margin: 10px 0; padding: 10px; background: #fee; border: 1px solid #fcc; border-radius: 3px;">' +
            '                <strong>Error!</strong> {{modalData.errorMessage}}' +
            '            </div>' +
            '            <div style="text-align: right; margin-top: 15px;">' +
            '                <button type="button" class="btn btn-default" ng-click="cancel()" style="padding: 8px 15px; margin-right: 5px; background: #f5f5f5; border: 1px solid #ccc; border-radius: 3px; cursor: pointer;">Cancel</button>' +
            '                <button type="submit" class="btn btn-primary" ng-disabled="!passwordForm.$valid || modalData.isSubmitting" style="padding: 8px 15px; background: #337ab7; color: white; border: 1px solid #2e6da4; border-radius: 3px; cursor: pointer;">' +
            '                    <span ng-show="modalData.isSubmitting">Verifying...</span>' +
            '                    <span ng-hide="modalData.isSubmitting">Submit</span>' +
            '                </button>' +
            '            </div>' +
            '        </form>' +
            '    </div>' +
            '</div>';

        // Create new scope for modal
        var modalScope = $rootScope.$new();
        modalScope.modalData = {
            password: '',
            errorMessage: '',
            isSubmitting: false
        };

        modalScope.submitPassword = function () {
            modalScope.modalData.errorMessage = '';
            modalScope.modalData.isSubmitting = true;

            // Send password to CakePHP backend for verification
            $http.post('/api/users/validatePassword', {
                password: modalScope.modalData.password
            })
                .then(function (response) {
                    modalScope.modalData.isSubmitting = false;

                    if (response.data.valid) {
                        // Password is correct, mark as authenticated
                        service.authenticated = true;
                        
                        // Store authentication in sessionStorage (persists during browser session)
                        sessionStorage.setItem('passwordGuardAuthenticated', 'true');
                        
                        // Close modal with success
                        closeModal(true);
                    } else {
                        // Password is incorrect
                        modalScope.modalData.errorMessage = response.data.message || 'Invalid password. Please try again.';
                        modalScope.modalData.password = ''; // Clear password field
                    }
                })
                .catch(function (error) {
                    modalScope.modalData.isSubmitting = false;
                    modalScope.modalData.errorMessage = 'Error validating password. Please try again.';
                    console.error('Password validation error:', error);
                });
        };

        modalScope.cancel = function () {
            closeModal(false);
        };

        // Compile and append modal to body
        var modalElement = $compile(modalHtml)(modalScope);
        angular.element(document.body).append(modalElement);

        // Focus on password input after a short delay
        setTimeout(function () {
            document.getElementById('modal-password').focus();
        }, 100);

        function closeModal(success) {
            modalElement.remove();
            modalScope.$destroy();

            if (success) {
                deferred.resolve(true);
            } else {
                deferred.reject('Authentication cancelled');
            }
        }

        return deferred.promise;
    }

    // Main check function that will be called in route resolve
    service.check = function () {
        var deferred = $q.defer();

        // Check if already authenticated in memory
        if (service.authenticated) {
            deferred.resolve(true);
            return deferred.promise;
        }

        // Check if authenticated in sessionStorage (for page refreshes)
        var sessionAuth = sessionStorage.getItem('passwordGuardAuthenticated');
        if (sessionAuth === 'true') {
            service.authenticated = true;
            deferred.resolve(true);
            return deferred.promise;
        }

        // Not authenticated, show password modal
        return showPasswordModal().then(function () {
            return true;
        });
    };

    // Reset authentication (useful for logout or when user wants to re-authenticate)
    service.reset = function () {
        service.authenticated = false;
        sessionStorage.removeItem('passwordGuardAuthenticated');
    };

    // Optional: Check authentication status without prompting
    service.isAuthenticated = function () {
        return service.authenticated || sessionStorage.getItem('passwordGuardAuthenticated') === 'true';
    };

    return service;
}]);