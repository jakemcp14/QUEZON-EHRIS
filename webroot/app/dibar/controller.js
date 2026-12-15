app.controller('DibarController', function($scope, Dibar) {

  $scope.dibars = [];
  $scope.conditionsPrint = '';
  $scope.dateToday = undefined;
  $scope.startDate = undefined;
  $scope.endDate = undefined;
  $scope.search = { filterBy: 'today' };

  $scope.load = function(options) {
    options = options || {};
    options.page = options.page || 1;
    options.search = typeof options.search === 'undefined' ? ($scope.strSearch || '') : options.search;

    if (options.date) {
      $scope.dateToday = options.date;
    }
    if (options.startDate) {
      $scope.startDate = options.startDate;
      $scope.endDate = options.endDate;
    }

    Dibar.query(options, function(response) {
      $scope.dibars = response.data || [];
      $scope.conditionsPrint = response.conditionsPrint || '';
      $scope.paginator = response.paginator;
      $scope.pages = paginator($scope.paginator, 10);
    }, function() {
      $.gritter.add({ title: 'Error!', text: 'Unable to load DIBAR records.' });
    });
  };

  $scope.searchy = function(search) {
    $scope.dateToday = undefined;
    $scope.startDate = undefined;
    $scope.endDate = undefined;
    $scope.load({ page: 1, search: search || '' });
  };

  $scope.reload = function() {
    $scope.strSearch = '';
    $scope.dateToday = undefined;
    $scope.startDate = undefined;
    $scope.endDate = undefined;
    $scope.load({ page: 1, search: '' });
  };

  $scope.advance_search = function() {
    $('.datepicker').datepicker({
      format: 'mm/dd/yyyy',
      autoclose: true,
      todayHighlight: true
    });
    $('.monthpicker').datepicker({
      format: 'mm/yyyy',
      autoclose: true,
      minViewMode: 'months',
      maxViewMode: 'years'
    });
    $('.input-daterange').datepicker({
      format: 'yyyy-mm-dd',
      autoclose: true
    });
    $('#advance-search-modal').modal('show');
  };

  $scope.searchFilter = function(search) {
    var options = { page: 1, search: $scope.strSearch || '' };
    var today = new Date();
    var year = today.getFullYear();
    var month = ('0' + (today.getMonth() + 1)).slice(-2);
    var day = ('0' + today.getDate()).slice(-2);
    var todayValue = year + '-' + month + '-' + day;

    $scope.dateToday = undefined;
    $scope.startDate = undefined;
    $scope.endDate = undefined;

    if (search.filterBy === 'today') {
      options.date = todayValue;
    } else if (search.filterBy === 'date') {
      options.date = toIsoDate(search.date);
      if (!options.date) {
        $.gritter.add({ title: 'Warning!', text: 'Enter a valid date.' });
        return;
      }
    } else if (search.filterBy === 'custom-range') {
      options.startDate = toIsoDate(search.startDate);
      options.endDate = toIsoDate(search.endDate);
      if (!options.startDate || !options.endDate || options.startDate > options.endDate) {
        $.gritter.add({ title: 'Warning!', text: 'Enter a valid date range.' });
        return;
      }
    } else if (search.filterBy === 'this-month') {
      options.startDate = year + '-' + month + '-01';
      options.endDate = year + '-' + month + '-' +
        ('0' + new Date(year, today.getMonth() + 1, 0).getDate()).slice(-2);
    } else if (search.filterBy === 'month') {
      var monthParts = String(search.month || '').split(/[\/-]/);
      var selectedYear = monthParts[0].length === 4 ? monthParts[0] : monthParts[1];
      var selectedMonth = monthParts[0].length === 4 ? monthParts[1] : monthParts[0];
      if (/^\d{4}$/.test(selectedYear || '') && Number(selectedMonth) >= 1 && Number(selectedMonth) <= 12) {
        selectedMonth = ('0' + selectedMonth).slice(-2);
        options.startDate = selectedYear + '-' + selectedMonth + '-01';
        options.endDate = selectedYear + '-' + selectedMonth + '-' +
          ('0' + new Date(Number(selectedYear), Number(selectedMonth), 0).getDate()).slice(-2);
      } else {
        $.gritter.add({ title: 'Warning!', text: 'Enter a valid month.' });
        return;
      }
    }

    $('#advance-search-modal').modal('hide');
    $scope.load(options);
  };

  $scope.print = function() {
    printTable(base + 'print/generation_dibar?print=1' + $scope.conditionsPrint);
  };

  $scope.remove = function(data) {
    swal({
      title: 'Are you sure?',
      text: 'This DIBAR record will be removed.',
      type: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, remove it',
      closeOnConfirm: false
    }, function() {
      Dibar.delete({ id: data.id }, function(response) {
        if (response.ok) {
          swal('Removed!', response.msg, 'success');
          var options = { page: $scope.paginator.page, search: $scope.strSearch || '' };
          if ($scope.dateToday) {
            options.date = $scope.dateToday;
          } else if ($scope.startDate && $scope.endDate) {
            options.startDate = $scope.startDate;
            options.endDate = $scope.endDate;
          }
          $scope.load(options);
        } else {
          swal('Error!', response.msg, 'error');
        }
      }, function() {
        swal('Error!', 'Unable to remove the DIBAR record.', 'error');
      });
    });
  };

  function toIsoDate(value) {
    var parts = String(value || '').split(/[\/-]/);
    if (parts.length !== 3) {
      return '';
    }
    var year;
    var month;
    var day;
    if (parts[0].length === 4) {
      year = Number(parts[0]);
      month = Number(parts[1]);
      day = Number(parts[2]);
    } else {
      year = Number(parts[2]);
      month = Number(parts[0]);
      day = Number(parts[1]);
    }
    var date = new Date(year, month - 1, day);
    if (!year || date.getFullYear() !== year || date.getMonth() !== month - 1 || date.getDate() !== day) {
      return '';
    }
    return year + '-' + ('0' + month).slice(-2) + '-' + ('0' + day).slice(-2);
  }

  $scope.load({ page: 1 });

});

app.controller('DibarFormController', function($scope, $routeParams, $location, Dibar, Select) {

  $('.datepicker').datepicker({
    format: 'mm/dd/yyyy',
    autoclose: true,
    todayHighlight: true
  });

  $scope.data = { Dibar: {}, DibarDecision: [] };
  $scope.record = {};
  $scope.editingRecordIndex = null;

  Select.get({ code: 'plantilla-positions' }, function(response) {
    $scope.positions = response.data || [];
  }, function() {
    $.gritter.add({ title: 'Error!', text: 'Unable to load positions.' });
  });

  $scope.searchEmployee = function(options) {
    options = options || {};
    options.code = 'search-employees';
    Select.query(options, function(response) {
      $scope.employees = response.data.result || [];
      $scope.employee = {};
      $scope.paginator = response.data.paginator;
      $scope.pages = paginator($scope.paginator, 10);
      $('#searched-employee-modal').modal('show');
    }, function() {
      $.gritter.add({ title: 'Error!', text: 'Unable to search employees.' });
    });
  };

  $scope.selected = function(employee) {
    $scope.employee = { id: employee.id, code: employee.code, name: employee.name };
  };

  $scope.employeeData = function() {
    if (!$scope.employee || !$scope.employee.id) {
      return;
    }
    $scope.data.Dibar.employee_id = $scope.employee.id;
    $scope.data.Dibar.employee_name = $scope.employee.name;
  };

  $scope.addRecord = function() {
    $scope.record = {};
    $scope.editingRecordIndex = null;
    $('#record-form').validationEngine('hide');
    $('#add-record-modal').modal('show');
  };

  $scope.getPosition = function(id) {
    var position = ($scope.positions || []).filter(function(option) {
      return String(option.id) === String(id);
    })[0];
    if (position) {
      $scope.record.position = position.value.split(' - (')[0];
    }
  };

  $scope.editRecord = function(index, record) {
    $scope.record = angular.copy(record);
    $scope.editingRecordIndex = index;
    var position = ($scope.positions || []).filter(function(option) {
      return option.value.indexOf(record.position) === 0;
    })[0];
    $scope.record.position_id = position ? position.id : null;
    $('#edit-record-modal').modal('show');
  };

  $scope.removeRecord = function(index) {
    $scope.data.DibarDecision.splice(index, 1);
  };

  $scope.saveRecord = function(record) {
    var editing = $scope.editingRecordIndex !== null;
    var form = editing ? '#edit-record-form' : '#record-form';
    if (!$(form).validationEngine('validate')) {
      return;
    }
    if (!record.position && record.position_id) {
      $scope.getPosition(record.position_id);
    }
    if (!record.position) {
      $.gritter.add({ title: 'Warning!', text: 'Please select a position.' });
      return;
    }
    var savedRecord = angular.copy(record);
    delete savedRecord.position_id;
    if (editing) {
      $scope.data.DibarDecision[$scope.editingRecordIndex] = savedRecord;
      $('#edit-record-modal').modal('hide');
    } else {
      $scope.data.DibarDecision.push(savedRecord);
      $('#add-record-modal').modal('hide');
    }
    $scope.record = {};
    $scope.editingRecordIndex = null;
  };

  $scope.save = function() {
    var valid = $('#form').validationEngine('validate');
    if (!$scope.data.Dibar.employee_id) {
      $.gritter.add({ title: 'Warning!', text: 'Please select an employee to proceed.' });
      return;
    }
    if (!valid) {
      return;
    }
    if ($routeParams.id) {
      Dibar.update({ id: $routeParams.id }, $scope.data, function(response) {
        if (response.ok) {
          $.gritter.add({ title: 'Successful!', text: response.msg });
          $location.path('/dibar');
        } else {
          $.gritter.add({ title: 'Error!', text: response.msg });
        }
      }, function() {
        $.gritter.add({ title: 'Error!', text: 'Unable to update the DIBAR record.' });
      });
    } else {
      Dibar.save($scope.data, function(response) {
        if (response.ok) {
          $.gritter.add({ title: 'Successful!', text: response.msg });
          $location.path('/dibar');
        } else {
          $.gritter.add({ title: 'Error!', text: response.msg });
        }
      }, function() {
        $.gritter.add({ title: 'Error!', text: 'Unable to save the DIBAR record.' });
      });
    }
  };

  if ($routeParams.id) {
    Dibar.get({ id: $routeParams.id }, function(response) {
      $scope.data = response.data;
      $scope.data.DibarDecision = $scope.data.DibarDecision || [];
      var employee = $scope.data.Employee || {};
      $scope.data.Dibar.employee_name = [
        employee.firstName,
        employee.middleName,
        employee.lastName,
        employee.extension
      ].filter(Boolean).join(' ');
    }, function() {
      $.gritter.add({ title: 'Error!', text: 'Unable to load the DIBAR record.' });
    });
  }

});

app.controller('DibarViewController', function($scope, $routeParams, $location, Dibar) {

  $scope.data = { Dibar: {}, DibarDecision: [] };

  Dibar.get({ id: $routeParams.id }, function(response) {
    $scope.data = response.data;
    $scope.data.DibarDecision = $scope.data.DibarDecision || [];
  }, function() {
    $.gritter.add({ title: 'Error!', text: 'Unable to load the DIBAR record.' });
  });

  $scope.remove = function(data) {
    swal({
      title: 'Are you sure?',
      text: 'This DIBAR record will be removed.',
      type: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, remove it',
      closeOnConfirm: false
    }, function() {
      Dibar.delete({ id: data.id }, function(response) {
        if (response.ok) {
          swal('Removed!', response.msg, 'success');
          $location.path('/dibar');
        } else {
          swal('Error!', response.msg, 'error');
        }
      }, function() {
        swal('Error!', 'Unable to remove the DIBAR record.', 'error');
      });
    });
  };

});
