app.directive('ngFile', function () {

  return {

    scope: true,        //create a new scope

    link: function (scope, el, attrs) {

      el.bind('change', function (event) {

        var files = event.target.files;

        //iterate files since 'multiple' may be specified on the element

        for (var i = 0; i < files.length; i++) {

          //emit event upward

          scope.$emit("fileSelected", { file: files[i] });

        }

      });

    }

  };

});

app.directive('numbersOnly', function () {

  return {

    require: 'ngModel',

    link: function (scope, element, attr, ngModelCtrl) {

      function fromUser(text) {

        if (text) {

          var transformedInput = text.replace(/[^0-9]/g, '');

          if (transformedInput !== text) {

            ngModelCtrl.$setViewValue(transformedInput);

            ngModelCtrl.$render();

          }

          return transformedInput;

        }

        return undefined;

      }

      ngModelCtrl.$parsers.push(fromUser);

    }

  };

});

app.directive('decimal', function () {

  return {

    require: "ngModel",

    link: function (scope, elem, attr, ctrl) {

      $(elem).inputmask({

        alias: 'decimal'

        , groupSeparator: ','

        , autoGroup: true

        , rightAlign: false

      });
      elem.on('keyup', function () {
        scope.$apply(function () {
          ctrl.$setViewValue(elem.val());
        });
      });
    }
  };
});

app.directive('number', function () {

  return {

    restrict: 'A',

    require: 'ngModel',

    link: function (scope, element, attr, ngModel) {

      element.on('keypress', function (evt) {

        var charCode = (evt.which) ? evt.which : event.keyCode;

        if ((charCode < 48 || charCode > 57))

          return false;

        return true;

      });



      element.on('blur', function (evt) {

        if (ngModel.$viewValue == '' || isNaN(ngModel.$viewValue))

          result = 0;

        else

          result = parseInt(ngModel.$viewValue);

        return scope.$apply(function () {

          $(element).val(result);

          return ngModel.$setViewValue(result);

        });

      });

    }

  };

});



app.directive('passbooknumber', function () {

  return {

    restrict: 'A',

    require: 'ngModel',

    link: function (scope, element, attr, ngModel) {

      element.on('keypress', function (evt) {

        var charCode = (evt.which) ? evt.which : event.keyCode;

        if ((charCode < 48 || charCode > 57))

          return false;

        return true;

      });



      element.on('blur', function (evt) {

        if (ngModel.$viewValue == '' || isNaN(ngModel.$viewValue))

          result = '';

        else

          result = parseInt(ngModel.$viewValue);

        return scope.$apply(function () {

          $(element).val(result);

          return ngModel.$setViewValue(result);

        });

      });

    }

  };

});



app.directive('ornumber', function () {

  return {

    restrict: 'A',

    require: 'ngModel',

    link: function (scope, element, attr, ngModel) {

      element.on('keypress', function (evt) {

        var charCode = (evt.which) ? evt.which : event.keyCode;

        if ((charCode < 48 || charCode > 57))

          return false;

        return true;

      });



      element.on('blur', function (evt) {

        if (ngModel.$viewValue == '' || isNaN(ngModel.$viewValue))

          result = '';

        else

          result = ngModel.$viewValue;

        return scope.$apply(function () {

          $(element).val(result);

          return ngModel.$setViewValue(result);

        });

      });

    }

  };

});



app.directive('icheck', function ($timeout, $parse) {

  return {

    require: 'ngModel',

    link: function ($scope, element, $attrs, ngModel) {

      return $timeout(function () {

        var value;

        value = $attrs['value'];



        $scope.$watch($attrs['ngModel'], function (newValue) {

          $(element).iCheck('update');

        });

        return $(element).iCheck({

          checkboxClass: 'icheckbox_square-blue',

          radioClass: 'iradio_square-blue'



        }).on('ifChanged', function (event) {

          if ($(element).attr('type') === 'checkbox' && $attrs['ngModel']) {

            $scope.$apply(function () {

              return ngModel.$setViewValue(event.target.checked);

            });

          }

          if ($(element).attr('type') === 'radio' && $attrs['ngModel']) {

            return $scope.$apply(function () {

              return ngModel.$setViewValue(value);

            });

          }

        });

      });

    }

  };

});



app.directive('ngEnter', function () {

  return function (scope, element, attrs) {

    element.bind("keydown keypress", function (event) {

      if (event.which === 13) {

        scope.$apply(function () {

          scope.$eval(attrs.ngEnter);

        });



        event.preventDefault();

      }

    });

  };

});

app.directive('ngFileModel', ['$parse', function ($parse) {

  return {

    restrict: 'A',

    link: function (scope, element, attrs) {

      var model = $parse(attrs.ngFileModel);

      var isMultiple = attrs.multiple;

      var modelSetter = model.assign;

      element.bind('change', function () {

        var values = [];

        angular.forEach(element[0].files, function (item) {

          var value = {

            // File Name 

            name: item.name,

            //File Size 

            size: item.size,

            //File URL to view 

            url: URL.createObjectURL(item),

            // File Input Value 

            _file: item

          };

          values.push(value);

        });

        scope.$apply(function () {

          if (isMultiple) {

            modelSetter(scope, values);

          } else {

            modelSetter(scope, values[0]);

          }

        });

      });

    }

  };

}]);


// maintenance.directive.js
app.directive('maintenanceMode', function () {
  return {
    restrict: 'A',
    link: function (scope, element, attrs) {
      var maintenanceElement;

      // Get attribute values with defaults
      var isModal = attrs.maintenanceModal !== 'false'; // Default to modal for button usage
      var title = attrs.maintenanceTitle || 'Feature Under Maintenance';
      var message = attrs.maintenanceMessage || "This feature is currently under maintenance. Please try again later.";
      var estimatedTime = attrs.maintenanceEstimatedTime || '';
      var contactEmail = attrs.maintenanceContactEmail || '';
      var showCloseButton = attrs.maintenanceShowClose !== 'false';

      // If maintenance-mode has a value, watch it for visibility
      if (attrs.maintenanceMode) {
        scope.$watch(function () {
          return scope.$eval(attrs.maintenanceMode);
        }, function (isVisible) {
          if (isVisible) {
            showMaintenance();
          } else {
            hideMaintenance();
          }
        });
      } else {
        // If no value, trigger on click
        element.on('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          showMaintenance();
        });
      }

      function showMaintenance() {
        if (maintenanceElement) {
          return; // Already shown
        }

        // Build the HTML
        var html =
          '<div class="' + (isModal ? 'maintenance-modal-container' : 'maintenance-page-container') + '">' +
          (isModal ? '<div class="maintenance-backdrop"></div>' : '') +
          '<div class="' + (isModal ? 'maintenance-modal-content' : 'maintenance-page-content') + '">' +
          (isModal && showCloseButton ?
            '<button class="maintenance-close-btn" aria-label="Close">' +
            '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
            '<line x1="18" y1="6" x2="6" y2="18"></line>' +
            '<line x1="6" y1="6" x2="18" y2="18"></line>' +
            '</svg>' +
            '</button>' : '') +
          '<div class="maintenance-icon-container">' +
          '<svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
          '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>' +
          '</svg>' +
          '</div>' +
          '<h2 class="maintenance-title">' + title + '</h2>' +
          '<p class="maintenance-message">' + message + '</p>' +
          (estimatedTime ?
            '<div class="maintenance-time-info">' +
            '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
            '<circle cx="12" cy="12" r="10"></circle>' +
            '<polyline points="12 6 12 12 16 14"></polyline>' +
            '</svg>' +
            '<span>Estimated time: ' + estimatedTime + '</span>' +
            '</div>' : '') +
          (contactEmail ?
            '<div class="maintenance-contact-info">' +
            '<p>Need help? Contact us at <a href="mailto:' + contactEmail + '">' + contactEmail + '</a></p>' +
            '</div>' : '') +
          '</div>' +
          '</div>';

        // Create element and append to body
        maintenanceElement = angular.element(html);
        angular.element(document.body).append(maintenanceElement);

        // Bind close button click
        if (isModal && showCloseButton) {
          var closeBtn = maintenanceElement.find('.maintenance-close-btn');
          closeBtn.on('click', function () {
            hideMaintenance();
            if (attrs.maintenanceOnClose) {
              scope.$eval(attrs.maintenanceOnClose);
              scope.$apply();
            }
          });

          // Close on backdrop click
          var backdrop = maintenanceElement.find('.maintenance-backdrop');
          backdrop.on('click', function () {
            hideMaintenance();
            if (attrs.maintenanceOnClose) {
              scope.$eval(attrs.maintenanceOnClose);
              scope.$apply();
            }
          });
        }

        injectStyles();
      }

      function hideMaintenance() {
        if (maintenanceElement) {
          maintenanceElement.remove();
          maintenanceElement = null;
        }
      }

      function injectStyles() {
        if (document.getElementById('maintenance-styles')) {
          return;
        }

        var style = document.createElement('style');
        style.id = 'maintenance-styles';
        style.innerHTML = `
            /* Page Container */
            .maintenance-page-container {
              position: fixed;
              top: 0;
              left: 0;
              right: 0;
              bottom: 0;
              background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
              display: flex;
              align-items: center;
              justify-content: center;
              z-index: 9999;
            }
            
            .maintenance-page-content {
              background: white;
              border-radius: 16px;
              padding: 48px;
              max-width: 600px;
              width: 90%;
              text-align: center;
              box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            }
            
            /* Modal Container */
            .maintenance-modal-container {
              position: fixed;
              top: 0;
              left: 0;
              right: 0;
              bottom: 0;
              display: flex;
              align-items: center;
              justify-content: center;
              z-index: 9999;
            }
            
            .maintenance-backdrop {
              position: absolute;
              top: 0;
              left: 0;
              right: 0;
              bottom: 0;
              background: rgba(0, 0, 0, 0.5);
              backdrop-filter: blur(4px);
              cursor: pointer;
            }
            
            .maintenance-modal-content {
              position: relative;
              background: white;
              border-radius: 16px;
              padding: 40px;
              max-width: 500px;
              width: 90%;
              text-align: center;
              box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
              z-index: 10000;
              animation: modalFadeIn 0.3s ease-out;
            }
            
            @keyframes modalFadeIn {
              from {
                opacity: 0;
                transform: scale(0.95) translateY(-10px);
              }
              to {
                opacity: 1;
                transform: scale(1) translateY(0);
              }
            }
            
            /* Close Button */
            .maintenance-close-btn {
              position: absolute;
              top: 16px;
              right: 16px;
              background: transparent;
              border: none;
              cursor: pointer;
              color: #666;
              padding: 8px;
              border-radius: 8px;
              transition: all 0.2s;
            }
            
            .maintenance-close-btn:hover {
              background: #f3f4f6;
              color: #333;
            }
            
            /* Icon */
            .maintenance-icon-container {
              display: inline-block;
              padding: 20px;
              background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
              border-radius: 50%;
              margin-bottom: 24px;
            }
            
            .maintenance-icon-container svg {
              display: block;
              color: white;
            }
            
            /* Title */
            .maintenance-title {
              font-size: 28px;
              font-weight: 700;
              color: #1f2937;
              margin: 0 0 16px 0;
            }
            
            /* Message */
            .maintenance-message {
              font-size: 16px;
              color: #6b7280;
              line-height: 1.6;
              margin: 0 0 24px 0;
            }
            
            /* Time Info */
            .maintenance-time-info {
              display: inline-flex;
              align-items: center;
              gap: 8px;
              padding: 12px 20px;
              background: #f3f4f6;
              border-radius: 8px;
              color: #4b5563;
              font-size: 14px;
              margin-bottom: 20px;
            }
            
            .maintenance-time-info svg {
              color: #667eea;
            }
            
            /* Contact Info */
            .maintenance-contact-info {
              padding-top: 20px;
              border-top: 1px solid #e5e7eb;
              margin-top: 20px;
            }
            
            .maintenance-contact-info p {
              font-size: 14px;
              color: #6b7280;
              margin: 0;
            }
            
            .maintenance-contact-info a {
              color: #667eea;
              text-decoration: none;
              font-weight: 600;
            }
            
            .maintenance-contact-info a:hover {
              text-decoration: underline;
            }
          `;
        document.head.appendChild(style);
      }

      // Cleanup on scope destroy
      scope.$on('$destroy', function () {
        hideMaintenance();
      });
    }
  };
});