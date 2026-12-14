function toNum(val) {
  if (val === null || val === undefined || val === '') return 0;
  var n = parseFloat(String(val).replace(/,/g, ''));
  return isNaN(n) ? 0 : n;
}
app.controller('SssController', function ($scope, SocialSecuritySystem) {

  // load phils

  $scope.load = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    SocialSecuritySystem.query(options, function (e) {

      if (e.ok) {

        $scope.datas = e.data;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  // remove phil

  $scope.remove = function (phil) {

    bootbox.confirm('Are you sure you want to delete this ?', function (c) {

      if (c) {

        SocialSecuritySystem.remove({ id: phil.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.print = function () {

    printTable(base + 'print/sss');

  }

});

app.controller('SssAddController', function ($scope, SocialSecuritySystem) {

  $('#form').validationEngine('attach');

  // $scope.compute = function (data) {

  //   tmp = number_format(data, 2, '.', '');

  //   $scope.data.SocialSecuritySystem.er_regular = tmp * 0.085;

  //   $scope.data.SocialSecuritySystem.ee_regular = tmp * 0.045;

  //   $scope.data.SocialSecuritySystem.total_regular = $scope.data.SocialSecuritySystem.er_regular + $scope.data.SocialSecuritySystem.ee_regular;

  // }

    $scope.compute = function(data){
      var tmp = toNum(data);
      var s = $scope.data.SocialSecuritySystem;

      s.er_regular = tmp * 0.085;
      s.ee_regular = tmp * 0.045;
      s.total_regular = s.er_regular + s.ee_regular;
    }

  // $scope.computaTotals = function (data) {

  //   if ($scope.data.SocialSecuritySystem.employee_compensation != null || $scope.data.SocialSecuritySystem.employee_compensation != '') {

  //     employee_compensation = number_format($scope.data.SocialSecuritySystem.employee_compensation, 2, '.', '');

  //     provident_fund = number_format($scope.data.SocialSecuritySystem.provident_fund, 2, '.', '');

  //     $scope.data.SocialSecuritySystem.total_ee = (parseFloat(employee_compensation) + parseFloat(provident_fund)) * 0.045;

  //     $scope.data.SocialSecuritySystem.total_er = (parseFloat(employee_compensation) + parseFloat(provident_fund)) * 0.085;

  //     $scope.data.SocialSecuritySystem.total = parseFloat($scope.data.SocialSecuritySystem.total_ee) + parseFloat($scope.data.SocialSecuritySystem.total_er);

  //   }

  // }
  $scope.computaTotals = function (data) {
    var s = $scope.data.SocialSecuritySystem;
    var base = toNum(s.employee_compensation) + toNum(s.provident_fund);

    s.total_ee = base * 0.045;
    s.total_er = base * 0.085;
    s.total = s.total_ee + s.total_er;
  }

  // $scope.computeEmployee = function(data){

  //   $scope.data.SocialSecuritySystem.total_employee = parseFloat($scope.data.SocialSecuritySystem.er_employee) + parseFloat($scope.data.SocialSecuritySystem.ee_employee);

  // }

  // $scope.computeMandatory = function(data){

  //   $scope.data.SocialSecuritySystem.total_mandatory = parseFloat($scope.data.SocialSecuritySystem.er_mandatory) + parseFloat($scope.data.SocialSecuritySystem.ee_mandatory);

  // }

  $scope.computeEmployee = function (data) {
    $scope.data.SocialSecuritySystem.total_employee =
      toNum($scope.data.SocialSecuritySystem.er_employee) +
      toNum($scope.data.SocialSecuritySystem.ee_employee);
  }

  $scope.computeMandatory = function (data) {
    $scope.data.SocialSecuritySystem.total_mandatory =
      toNum($scope.data.SocialSecuritySystem.er_mandatory) +
      toNum($scope.data.SocialSecuritySystem.ee_mandatory);
  }

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.SocialSecuritySystem.salaryRange1 = number_format($scope.data.SocialSecuritySystem.salaryRange1, 2, '.', '');

      $scope.data.SocialSecuritySystem.salaryRange2 = number_format($scope.data.SocialSecuritySystem.salaryRange2, 2, '.', '');

      $scope.data.SocialSecuritySystem.employee_compensation = number_format($scope.data.SocialSecuritySystem.employee_compensation, 2, '.', '');

      $scope.data.SocialSecuritySystem.provident_fund = number_format($scope.data.SocialSecuritySystem.provident_fund, 2, '.', '');

      var s = $scope.data.SocialSecuritySystem;

      s.er_employee = number_format(toNum(s.er_employee), 2, '.', '');
      s.ee_employee = number_format(toNum(s.ee_employee), 2, '.', '');
      s.total_employee = number_format(toNum(s.total_employee), 2, '.', '');
      s.er_mandatory = number_format(toNum(s.er_mandatory), 2, '.', '');
      s.ee_mandatory = number_format(toNum(s.ee_mandatory), 2, '.', '');
      s.total_mandatory = number_format(toNum(s.total_mandatory), 2, '.', '');

      SocialSecuritySystem.save($scope.data, function (e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg,

          });

          window.location = '#/social-security-system';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text: e.msg,

          });

        }

      });

    }

  }

});

app.controller('SssEditController', function ($scope, $routeParams, SocialSecuritySystem) {

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach')

  // load 

  $scope.load = function () {

    SocialSecuritySystem.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

    });

  }

  // $scope.compute = function (data) {

  //   tmp = number_format(data, 2, '.', '');

  //   $scope.data.SocialSecuritySystem.er_regular = tmp * 0.085;

  //   $scope.data.SocialSecuritySystem.ee_regular = tmp * 0.045;

  //   $scope.data.SocialSecuritySystem.total_regular = $scope.data.SocialSecuritySystem.er_regular + $scope.data.SocialSecuritySystem.ee_regular;

  // }
      $scope.compute = function(data){
      var tmp = toNum(data);
      var s = $scope.data.SocialSecuritySystem;

      s.er_regular = tmp * 0.085;
      s.ee_regular = tmp * 0.045;
      s.total_regular = s.er_regular + s.ee_regular;
    }

  $scope.computaTotals = function (data) {

    if ($scope.data.SocialSecuritySystem.employee_compensation != null || $scope.data.SocialSecuritySystem.employee_compensation != '') {

      employee_compensation = number_format($scope.data.SocialSecuritySystem.employee_compensation, 2, '.', '');

      provident_fund = number_format($scope.data.SocialSecuritySystem.provident_fund, 2, '.', '');

      $scope.data.SocialSecuritySystem.total_ee = (parseFloat(employee_compensation) + parseFloat(provident_fund)) * 0.045;

      $scope.data.SocialSecuritySystem.total_er = (parseFloat(employee_compensation) + parseFloat(provident_fund)) * 0.085;

      $scope.data.SocialSecuritySystem.total = parseFloat($scope.data.SocialSecuritySystem.total_ee) + parseFloat($scope.data.SocialSecuritySystem.total_er);

      console.log($scope.data.SocialSecuritySystem.total_ee);

      console.log($scope.data.SocialSecuritySystem.total_er);

    }

  }

  // $scope.computeEmployee = function (data) {

  //   $scope.data.SocialSecuritySystem.total_employee = parseFloat($scope.data.SocialSecuritySystem.er_employee) + parseFloat($scope.data.SocialSecuritySystem.ee_employee);

  // }

  // $scope.computeMandatory = function (data) {

  //   $scope.data.SocialSecuritySystem.total_mandatory = parseFloat($scope.data.SocialSecuritySystem.er_mandatory) + parseFloat($scope.data.SocialSecuritySystem.ee_mandatory);

  // }


  $scope.computeEmployee = function (data) {
    $scope.data.SocialSecuritySystem.total_employee =
      toNum($scope.data.SocialSecuritySystem.er_employee) +
      toNum($scope.data.SocialSecuritySystem.ee_employee);
  }

  $scope.computeMandatory = function (data) {
    $scope.data.SocialSecuritySystem.total_mandatory =
      toNum($scope.data.SocialSecuritySystem.er_mandatory) +
      toNum($scope.data.SocialSecuritySystem.ee_mandatory);
  }


  $scope.load();

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      $scope.data.SocialSecuritySystem.edit = 'edit';

      $scope.data.SocialSecuritySystem.salaryRange1 = number_format($scope.data.SocialSecuritySystem.salaryRange1, 2, '.', '');

      $scope.data.SocialSecuritySystem.salaryRange2 = number_format($scope.data.SocialSecuritySystem.salaryRange2, 2, '.', '');

      $scope.data.SocialSecuritySystem.employee_compensation = number_format($scope.data.SocialSecuritySystem.employee_compensation, 2, '.', '');

      $scope.data.SocialSecuritySystem.provident_fund = number_format($scope.data.SocialSecuritySystem.provident_fund, 2, '.', '');

      var s = $scope.data.SocialSecuritySystem;

      s.er_employee = number_format(toNum(s.er_employee), 2, '.', '');
      s.ee_employee = number_format(toNum(s.ee_employee), 2, '.', '');
      s.total_employee = number_format(toNum(s.total_employee), 2, '.', '');
      s.er_mandatory = number_format(toNum(s.er_mandatory), 2, '.', '');
      s.ee_mandatory = number_format(toNum(s.ee_mandatory), 2, '.', '');
      s.total_mandatory = number_format(toNum(s.total_mandatory), 2, '.', '');

      SocialSecuritySystem.save($scope.data, function (e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg,

          });

          window.location = '#/social-security-system';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text: e.msg,

          });

        }

      });

    }

  }

});