app.controller('LeaveCreditController', function ($scope, LeaveCredit) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $scope.load = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    LeaveCredit.query(options, function (e) {

      if (e.ok) {

        $scope.number_credits = e.data;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.searchy = function (search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0) {

      $scope.load({

        search: search

      });

    } else {

      $scope.load();

    }

  }
  $scope.reload = function (options) {

    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.strSearch = '';

    $scope.load();

  }

  $scope.advanceSearch = false;

  $scope.advance_search = function () {

    $scope.search = {};

    $scope.advanceSearch = false;

    $('.monthpicker').datepicker({ format: 'MM', autoclose: true, minViewMode: 'months', maxViewMode: 'months' });

    $('.datepicker').datepicker({

      format: 'mm/dd/yyyy',

      autoclose: true,

      todayHighlight: true,

    });

    $('.input-daterange').datepicker({

      format: 'mm/dd/yyyy'

    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function (search) {

    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.searchTxt = '';

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    if (search.filterBy == 'today') {

      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');

      $scope.load({

        date: $scope.dateToday

      });

    } else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      $scope.load({

        date: $scope.dateToday

      });

    } else if (search.filterBy == 'month') {

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    } else if (search.filterBy == 'this-month') {

      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    } else if (search.filterBy == 'custom-range') {

      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    }

    $('#advance-search-modal').modal('hide');

  }

  $scope.print = function () {

    date = "";

    if ($scope.advanceSearch) {

      if ($scope.search.filterBy == 'today') {

        date = '&date=' + $scope.dateToday;

      } else if ($scope.search.filterBy == 'date') {

        date = '&date=' + $scope.dateToday;

      } else if ($scope.search.filterBy == 'month') {

        date = '&startDate=' + $scope.startDate + '&endDate=' + $scope.endDate;

      } else if ($scope.search.filterBy == 'this-month') {

        date = '&startDate=' + $scope.startDate + '&endDate=' + $scope.endDate;

      } else if ($scope.search.filterBy == 'custom-range') {

        date = '&startDate=' + $scope.search.startDate + '&endDate=' + $scope.search.endDate;

      }

    }

    if (typeof $scope.strSearch !== 'undefined' && $scope.strSearch !== '') {

      printTable(base + 'print/leave_credits?search=' + $scope.strSearch + date);

    } else {

      printTable(base + 'print/leave_credits?print=1' + date);

    }

  }


  $scope.load();

  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to remove ' + data.code + ' ?', function (c) {

      if (c) {

        LeaveCredit.remove({ id: data.id }, function (e) {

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

});

app.controller('LeaveCreditAddController', function ($scope, LeaveCredit, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $('.monthpicker').datepicker({

    format: 'MM',

    autoclose: true,

    minViewMode: 'months',

    maxViewMode: 'months'

  });

  $scope.data = {

    LeaveCredit: {

      date: $scope.today

    },

    LeaveCreditType: [],

    LeaveComputation: []

  };

  Select.get({ code: 'leave-credit' }, function (e) {

    $scope.data.LeaveCredit.code = e.data;

  });

  Select.get({ code: 'type-of-leaves-lc' }, function (e) {

    $scope.type_of_leaves = e.data;

  });

  $scope.searchEmployee = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['code'] = 'search-employees';

    Select.query(options, function (e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function (employee) {

    $scope.employee = {

      id: employee.id,

      code: employee.code,

      name: employee.name

    };

  }


  $scope.employeeData = function (id) {

    $scope.data.LeaveCredit.employee_id = $scope.employee.id;

    $scope.data.LeaveCredit.employee_name = $scope.employee.name;

  }

  //add computation

  $scope.addComputation = function () {

    $('#computation_form').validationEngine('attach');

    $scope.computation = {};

    $('#add-computation-modal').modal('show');

  }

  $scope.saveComputation = function (data) {

    valid = $("#computation_form").validationEngine('validate');

    if (valid) {

      leave_earned = 1.25;

      if (data.month == 'January') {

        lwp = 1;

        balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

        if (leave_earned >= data.no_of_leave) {

          lwop = 0;

        } else {

          lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

        }

        if (data.no_of_leave == 0) {

          lwp = 0;

        }

        if (balance < 0) {

          balance = 0;

        }

        $scope.data.LeaveComputation.push({

          month: data.month,

          leave_earned: leave_earned,

          lwp: lwp,

          lwop: lwop,

          balance: balance,

          no_of_leave: data.no_of_leave

        });

      } else {

        lwp = 1;

        if ($scope.data.LeaveComputation.length > 0) {

          index = $scope.data.LeaveComputation.length - 1;

          last_balance = $scope.data.LeaveComputation[index].balance;

          leave_earned = parseFloat(leave_earned) + parseFloat(last_balance);

          balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          if (leave_earned >= data.no_of_leave) {

            lwop = 0;

          } else {

            lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          }

          if (data.no_of_leave == 0) {

            lwp = 0;

          }

          if (balance < 0) {

            balance = 0;

          }

          $scope.data.LeaveComputation.push({

            month: data.month,

            leave_earned: leave_earned,

            lwp: lwp,

            lwop: lwop,

            balance: balance,

            no_of_leave: data.no_of_leave

          });

        } else {

          balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          if (balance < 0) {

            balance = 0;

          }

          if (leave_earned >= data.no_of_leave) {

            lwop = 0;

          } else {

            lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          }

          $scope.data.LeaveComputation.push({

            month: data.month,

            leave_earned: leave_earned,

            lwp: lwp,

            lwop: lwop,

            balance: balance,

            no_of_leave: data.no_of_leave

          });

        }

      }

      $('#add-computation-modal').modal('hide');

    }

  }

  $scope.editComputation = function (index, data) {

    $('#edit_computation_form').validationEngine('attach');

    data.index = index;

    $scope.computation = data;

    $('#edit-computation-modal').modal('show');

  }

  $scope.updateComputation = function (data) {

    valid = $("#edit_computation_form").validationEngine('validate');

    if (valid) {

      if (data.month == 'January') {

        lwp = 1;

        balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

        if (leave_earned >= data.no_of_leave) {

          lwop = 0;

        } else {

          lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

        }

        if (data.no_of_leave == 0) {

          lwp = 0;

        }

        if (balance < 0) {

          balance = 0;

        }

        data.leave_earned = leave_earned;

        data.lwp = lwp;

        data.lwop = lwop;

        data.balance = balance;

      } else {

        lwp = 1;

        if ($scope.data.LeaveComputation.length > 0) {

          index = $scope.data.LeaveComputation.length - 1;

          last_balance = $scope.data.LeaveComputation[index].balance;

          leave_earned = parseFloat(leave_earned) + parseFloat(last_balance);

          balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          if (leave_earned >= data.no_of_leave) {

            lwop = 0;

          } else {

            lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          }

          if (data.no_of_leave == 0) {

            lwp = 0;

          }

          if (balance < 0) {

            balance = 0;

          }

          data.leave_earned = leave_earned;

          data.lwp = lwp;

          data.lwop = lwop;

          data.balance = balance;

        } else {

          balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          if (balance < 0) {

            balance = 0;

          }

          if (leave_earned >= data.no_of_leave) {

            lwop = 0;

          } else {

            lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          }

          data.leave_earned = leave_earned;

          data.lwp = lwp;

          data.lwop = lwop;

          data.balance = balance;

        }

      }

      $scope.data.LeaveComputation[data.index] = data;

      $('#edit-computation-modal').modal('hide');

    }

  }

  $scope.removeComputation = function (index) {

    $scope.data.LeaveComputation.splice(index, 1);

  }

  //end add computation

  // add ProvincialDevelopment

  // $scope.addRecord = function() {

  //   $('#record_form').validationEngine('attach');

  //   $scope.record = {};

  //   $('#add-record-modal').modal('show');

  // }
  $scope.addRecord = function () {

    $('#record_form').validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  };
  // $scope.saveRecord = function (data) {

  //   valid = $("#record_form").validationEngine('validate');

  //   if (valid) {

  //     $scope.data.LeaveCreditType.push(data);

  //     $('#add-record-modal').modal('hide');

  //   }

  // }

  $scope.saveRecord = function (data) {

    valid = $("#record_form").validationEngine('validate');

    if (valid) {

      $scope.record = data;
      $scope.getType(data.leave_id);   // sets data.leave_type

      $scope.data.LeaveCreditType.push(data);

      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function (index, data) {

    $('#edit_record_form').validationEngine('attach');

    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }

  $scope.updateRecord = function (data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if (valid) {

      $scope.data.LeaveCreditType[data.index] = data;

      $('#edit-record-modal').modal('hide');

    }

  }

  $scope.removeRecord = function (index) {

    $scope.data.LeaveCreditType.splice(index, 1);

  }

  $scope.getType = function (id) {

    if ($scope.type_of_leaves.length > 0) {

      $.each($scope.type_of_leaves, function (i, value) {

        if (id == value.id) {

          $scope.record.leave_type = value.value;

        }

      });

    }

  }

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Select.get({ code: 'leave-credit' }, function (e) {

        $scope.data.LeaveCredit.code = e.data;

        LeaveCredit.save($scope.data, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/leave-credit';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg,

            });

          }

        });

      });

    }

  }

});

app.controller('LeaveCreditViewController', function ($scope, LeaveCredit, $routeParams) {

  $scope.id = $routeParams.id;

  $scope.index = 0;

  $scope.getDefaultPeriod = function () {
    var now = new Date();
    var month = now.toLocaleString('en-US', { month: 'long' });
    var year = now.getFullYear();
    return month + ' ' + year;
  };

  $scope.newComputation = { period: $scope.getDefaultPeriod(), particulars: '' };
  $scope.computations = [];

  $scope.load = function () {

    LeaveCredit.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

      if ($scope.data.LeaveCreditComputation && $scope.data.LeaveCreditComputation.length > 0) {

        $scope.setYear($scope.data.LeaveCreditComputation[0]);

      } else {

        var now = new Date();
        $scope.currentYear = now.getFullYear();
        $scope.lcyear = {
          year: $scope.currentYear,
          bf_vl_balance: 0,
          bf_sl_balance: 0,
          bc_vl_balance: 0,
          bc_sl_balance: 0,
          LeaveCreditComputation: []
        };
        $scope.data.LeaveCreditComputation = [];
        $scope.computations = [];
        $scope.updateCarryForwardBalances();
        $scope.recalcBalances();

      }

    });

  }

  $scope.load();

  $scope.saveComputations = function () {

    var year = $scope.currentYear;

    if (!year && $scope.computations && $scope.computations.length > 0) {

      var firstPeriod = $scope.computations[0].period || '';

      var parsed = Date.parse(firstPeriod);

      if (!isNaN(parsed)) {

        year = new Date(parsed).getFullYear();

      } else if (firstPeriod.length >= 4) {

        year = firstPeriod.substr(firstPeriod.length - 4);

      }

    }

    if (!year) {

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select a year or enter a valid period before saving.'

      });

      return;

    }

    // detect optional append flag (call saveComputations(true) to append)
    var append = false;
    if (arguments && arguments.length > 0) {
      append = !!arguments[0];
    }

    var computationsToSend = $scope.computations || [];
    if (append) {
      // only send the newly added row(s) - assume last pushed entry is what we want to append
      computationsToSend = [];
      if ($scope.computations && $scope.computations.length) {
        computationsToSend.push($scope.computations[$scope.computations.length - 1]);
        // derive year from the appended period if possible
        try {
          var p = computationsToSend[0].period;
          var parsed = new Date(p);
          if (!isNaN(parsed.getTime())) {
            year = parsed.getFullYear();
          } else if (typeof p === 'string') {
            var match = p.match(/^(\d{4})/);
            if (match) {
              year = parseInt(match[1], 10);
            }
          }
        } catch (e) { }
      }
    }

    var payload = {
      LeaveCredit: {
        id: $scope.id,
        current_year: year
      },
      LeaveCreditComputation: computationsToSend
    };

    if (append) {
      payload.LeaveCredit.append = 1;
    }

    LeaveCredit.update({ id: $scope.id }, payload, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Successful!',

          text: e.msg,

        });

        $scope.load();

        $scope.showCreditForm = false;

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  };

  $scope.addComputation = function () {

    $scope.computations = $scope.computations || [];

    if (!$scope.newComputation || !$scope.newComputation.period) {
      $scope.newComputation = { period: $scope.getDefaultPeriod() };
    }
    var periodInput = $scope.newComputation.period;
    var period = $scope.normalizePeriod(periodInput);
    if (!period) {
      $.gritter.add({ title: 'Warning!', text: 'Please enter a valid period (e.g. June 2026).' });
      return;
    }

    var vlEarned = parseFloat($scope.newComputation.vl_earned) || 0;
    var slEarned = parseFloat($scope.newComputation.sl_earned) || 0;
    var beginningVl = $scope.lcyear ? parseFloat($scope.lcyear.bf_vl_balance || 0) : 0;
    var beginningSl = $scope.lcyear ? parseFloat($scope.lcyear.bf_sl_balance || 0) : 0;
    var lastVl = $scope.computations.length ? parseFloat($scope.computations[$scope.computations.length - 1].vl_balance || 0) : beginningVl;
    var lastSl = $scope.computations.length ? parseFloat($scope.computations[$scope.computations.length - 1].sl_balance || 0) : beginningSl;

    var newEntry = {
      period: period,
      particulars: $scope.newComputation.particulars,
      vl_earned: vlEarned,
      vl_wp: 0,
      vl_balance: lastVl + vlEarned,
      vl_wop: 0,
      sl_earned: slEarned,
      sl_wp: 0,
      sl_balance: lastSl + slEarned,
      sl_wop: 0,
      action: $scope.newComputation.action
    };

    var lastEntry = $scope.computations.length ? $scope.computations[$scope.computations.length - 1] : null;
    if (lastEntry && lastEntry.period === newEntry.period && lastEntry.particulars === newEntry.particulars &&
      parseFloat(lastEntry.vl_earned || 0) === parseFloat(newEntry.vl_earned || 0) &&
      parseFloat(lastEntry.sl_earned || 0) === parseFloat(newEntry.sl_earned || 0)) {
      $.gritter.add({ title: 'Notice', text: 'Duplicate entry ignored.' });
      return;
    }

    $scope.computations.push(newEntry);
    $scope.recalcBalances();

    var parsed = new Date(period);
    if (!isNaN(parsed.getTime())) {
      $scope.currentYear = parsed.getFullYear();
    }

    $scope.saveComputations(true);
    $scope.newComputation = {
      period: $scope.getDefaultPeriod(),
      particulars: '',
      vl_earned: 0,
      sl_earned: 0,
      action: ''
    };

  };

  $scope.removeComputation = function (index) {

    if ($scope.computations && index >= 0 && index < $scope.computations.length) {

      $scope.computations.splice(index, 1);

      $scope.recalcBalances();

      $scope.saveComputations();

    }

  };

  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to remove ' + data.LeaveCredit.code + ' ?', function (c) {

      if (c) {

        LeaveCredit.remove({ id: data.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = "#/leave-credit";

          }

        });

      }

    });

  }

  $scope.getAbsValue = function (vl_wp, vl_wop) {
    var total = (parseFloat(vl_wp) || 0) + (parseFloat(vl_wop) || 0);
    // If total is very large and divisible by 10 (appears to be 10x oversized), correct it
    if (total >= 50 && parseFloat(total) % 10 === 0) {
      total = total / 10;
    }
    return total;
  }

  $scope.getLeaveCreditTypeBalances = function () {
    var balances = { vl: 0, sl: 0 };
    if (!$scope.data || !$scope.data.LeaveCreditType) {
      return balances;
    }

    angular.forEach($scope.data.LeaveCreditType, function (type) {
      var noOfLeave = parseFloat(type.no_of_leave) || 0;
      if (type.leave_id == 1 || (type.leave_type && /vacation/i.test(type.leave_type))) {
        balances.vl += noOfLeave;
      }
      if (type.leave_id == 3 || (type.leave_type && /sick/i.test(type.leave_type))) {
        balances.sl += noOfLeave;
      }
    });

    return balances;
  };

  $scope.updateCarryForwardBalances = function () {
    if (!$scope.lcyear) {
      return;
    }

    var balances = $scope.getLeaveCreditTypeBalances();

    if ((!$scope.lcyear.bf_vl_balance || parseFloat($scope.lcyear.bf_vl_balance) === 0) && balances.vl !== 0) {
      $scope.lcyear.bf_vl_balance = parseFloat(balances.vl.toFixed(3));
    }
    if ((!$scope.lcyear.bf_sl_balance || parseFloat($scope.lcyear.bf_sl_balance) === 0) && balances.sl !== 0) {
      $scope.lcyear.bf_sl_balance = parseFloat(balances.sl.toFixed(3));
    }
  };

  $scope.setYear = function (data) {

    $scope.currentYear = data.year;

    $scope.lcyear = data;

    $scope.computations = data.LeaveCreditComputation || [];

    $scope.updateCarryForwardBalances();

    $scope.recalcBalances();

  }

  $scope.showRowPeriod = function (computation, index) {
    if (!computation || !computation.period) {
      return false;
    }
    if (index === 0) {
      return true;
    }
    var prev = $scope.computations[index - 1];
    if (!prev || !prev.period) {
      return true;
    }
    var current = new Date(computation.period);
    var previous = new Date(prev.period);
    if (isNaN(current.getTime()) || isNaN(previous.getTime())) {
      return true;
    }
    var currentMonth = current.getMonth();
    var currentYear = current.getFullYear();
    var prevMonth = previous.getMonth();
    var prevYear = previous.getFullYear();
    if (currentMonth === prevMonth && currentYear === prevYear && $scope.isDeductionRow(computation) && $scope.isDeductionRow(prev)) {
      var currentParticulars = (computation.particulars || '').toString().trim();
      var prevParticulars = (prev.particulars || '').toString().trim();
      if (currentParticulars === prevParticulars) {
        return false;
      }
    }
    return true;
  }

  $scope.normalizePeriod = function (periodValue) {
    if (!periodValue) {
      return '';
    }
    periodValue = periodValue.toString().trim();

    if (/^\d{4}-\d{2}$/.test(periodValue)) {
      return periodValue + '-01';
    }
    if (/^\d{4}-\d{2}-\d{2}$/.test(periodValue)) {
      return periodValue;
    }

    var parsed = new Date(periodValue);
    if (!isNaN(parsed.getTime())) {
      var mm = ('0' + (parsed.getMonth() + 1)).slice(-2);
      var dd = ('0' + parsed.getDate()).slice(-2);
      return parsed.getFullYear() + '-' + mm + '-' + dd;
    }

    var monthNames = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];
    var monthYearMatch = periodValue.toLowerCase().match(/^([a-z]+)\s+(\d{4})$/);
    if (monthYearMatch) {
      var monthIndex = monthNames.indexOf(monthYearMatch[1]);
      if (monthIndex !== -1) {
        return monthYearMatch[2] + '-' + ('0' + (monthIndex + 1)).slice(-2) + '-01';
      }
    }

    return '';
  }

  $scope.isDeductionRow = function (computation) {
    if (!computation) return false;
    var deductionAmount = (computation.vl_wp || 0) + (computation.vl_wop || 0) + (computation.sl_wp || 0) + (computation.sl_wop || 0);
    return deductionAmount > 0 && (computation.vl_earned == 0 && computation.sl_earned == 0);
  }

  $scope.getPeriodText = function (computation, index) {
    if (!$scope.showRowPeriod(computation, index)) {
      return '';
    }
    if (!computation || !computation.period) {
      return '';
    }
    return $scope.formatPeriodText(computation.period);
  }

  $scope.formatPeriodText = function (periodValue) {
    if (!periodValue) return '';
    var value = periodValue.toString().trim();

    var ymdMatch = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
    if (ymdMatch) {
      var year = parseInt(ymdMatch[1], 10);
      var month = parseInt(ymdMatch[2], 10);
      return $scope.formatMonthYear(month, year);
    }

    var ymMatch = value.match(/^(\d{4})-(\d{2})$/);
    if (ymMatch) {
      var year = parseInt(ymMatch[1], 10);
      var month = parseInt(ymMatch[2], 10);
      return $scope.formatMonthYear(month, year);
    }

    var monthYearMatch = value.match(/^([A-Za-z]+)\s*(\d{4})?$/);
    if (monthYearMatch) {
      var monthName = monthYearMatch[1].toLowerCase();
      var month = $scope.monthNames.indexOf(monthName) + 1;
      if (month > 0) {
        var year = monthYearMatch[2] ? parseInt(monthYearMatch[2], 10) : (new Date().getFullYear());
        return $scope.formatMonthYear(month, year);
      }
    }

    var parsed = new Date(value);
    if (!isNaN(parsed.getTime())) {
      return parsed.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    }

    return value;
  }

  $scope.formatMonthYear = function (month, year) {
    if (!month || !year) return '';
    var monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    if (month < 1 || month > 12) return '';
    return monthNames[month - 1] + ' ' + year;
  }

  $scope.monthNames = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];

  // Edit Balance Brought Forward (BF)
  $scope.editingBF = false;
  $scope.startEditBF = function () {
    $scope.editingBF = true;
    $scope.bf_vl = parseFloat($scope.lcyear.bf_vl_balance) || 0;
    $scope.bf_sl = parseFloat($scope.lcyear.bf_sl_balance) || 0;
  }

  $scope.cancelBF = function () {
    $scope.editingBF = false;
  }

  $scope.saveBF = function () {
    // persist to scope
    $scope.lcyear.bf_vl_balance = parseFloat($scope.bf_vl) || 0;
    $scope.lcyear.bf_sl_balance = parseFloat($scope.bf_sl) || 0;
    $scope.recalcBalances();
    $scope.editingBF = false;
    $.gritter.add({ title: 'Updated', text: 'Balance brought forward updated.' });
  }

  $scope.recalcBalances = function () {
    // Recalculate running balances for the currently selected year
    var vl_balance = parseFloat($scope.lcyear.bf_vl_balance) || 0;
    var sl_balance = parseFloat($scope.lcyear.bf_sl_balance) || 0;

    if (!$scope.computations) return;

    for (var i = 0; i < $scope.computations.length; i++) {
      var c = $scope.computations[i];
      // add earned
      vl_balance += parseFloat(c.vl_earned || 0);
      sl_balance += parseFloat(c.sl_earned || 0);

      // subtract applied (if any)
      vl_balance -= parseFloat(c.vl_applied || 0);
      sl_balance -= parseFloat(c.sl_applied || 0);

      // subtract WP
      vl_balance -= parseFloat(c.vl_wp || 0);
      sl_balance -= parseFloat(c.sl_wp || 0);

      // ensure numeric precision
      c.vl_balance = parseFloat(vl_balance.toFixed(3));
      c.sl_balance = parseFloat(sl_balance.toFixed(3));
    }

    // set carried forward
    $scope.lcyear.bc_vl_balance = parseFloat(vl_balance.toFixed(3));
    $scope.lcyear.bc_sl_balance = parseFloat(sl_balance.toFixed(3));
  }

  $scope.print = function (id) {

    printTable(base + 'print/index_card/' + id);

  }

  $scope.printCoc = function (id) {

    printTable(base + 'print/index_card_coc/' + id);

  }

});

app.controller('LeaveCreditEditController', function ($scope, LeaveCredit, $routeParams, Select) {

  $scope.id = $routeParams.id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

  });

  $('.monthpicker').datepicker({

    format: 'MM',

    autoclose: true,

    minViewMode: 'months',

    maxViewMode: 'months'

  });

  $scope.data = {

    LeaveCredit: {},

    LeaveCreditType: [],

    LeaveCreditComputation: []

  };

  Select.get({ code: 'type-of-leaves-lc' }, function (e) {

    $scope.type_of_leaves = e.data;

  });

  $scope.searchEmployee = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['code'] = 'search-employees';

    Select.query(options, function (e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      $scope.paginator = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function (employee) {

    $scope.employee = {

      id: employee.id,

      code: employee.code,

      name: employee.name

    };

  }


  $scope.employeeData = function (id) {

    $scope.data.LeaveCredit.employee_id = $scope.employee.id;

    $scope.data.LeaveCredit.employee_name = $scope.employee.name;

  }

  $scope.load = function () {

    LeaveCredit.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // add ProvincialDevelopment

  $scope.addRecord = function () {

    $('#record_form').validationEngine('attach');

    $scope.record = {};

    $('#add-record-modal').modal('show');

  }

  $scope.saveRecord = function (data) {

    valid = $("#record_form").validationEngine('validate');

    if (valid) {

      $scope.data.LeaveCreditType.push(data);

      $('#add-record-modal').modal('hide');

    }

  }

  $scope.editRecord = function (index, data) {

    $('#edit_record_form').validationEngine('attach');

    data.index = index;

    $scope.record = data;

    $('#edit-record-modal').modal('show');

  }

  $scope.updateRecord = function (data) {

    valid = $("#edit_record_form").validationEngine('validate');

    if (valid) {

      $scope.data.LeaveCreditType[data.index] = data;

      $('#edit-record-modal').modal('hide');

    }

  }

  $scope.removeRecord = function (index) {

    $scope.data.LeaveCreditType.splice(index, 1);

  }

  //add computation

  $scope.addComputation = function () {

    $('#computation_form').validationEngine('attach');

    $scope.computation = {};

    $('#add-computation-modal').modal('show');

  }

  $scope.saveComputation = function (data) {

    valid = $("#computation_form").validationEngine('validate');

    if (valid) {

      leave_earned = 1.25;

      if (data.month == 'January') {

        lwp = 1;

        balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

        if (leave_earned >= data.no_of_leave) {

          lwop = '-';

        } else {

          lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

        }

        if (data.no_of_leave == 0) {

          lwp = 0;

        }

        if (balance < 0) {

          balance = 0;

        }

        $scope.data.LeaveCreditComputation.push({

          month: data.month,

          leave_earned: leave_earned,

          lwp: lwp,

          lwop: lwop,

          balance: balance,

          no_of_leave: data.no_of_leave

        });

      } else {

        lwp = 1;

        if ($scope.data.LeaveCreditComputation.length > 0) {

          index = $scope.data.LeaveCreditComputation.length - 1;

          last_balance = $scope.data.LeaveCreditComputation[index].balance;

          leave_earned = parseFloat(leave_earned) + parseFloat(last_balance);

          balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          if (leave_earned >= data.no_of_leave) {

            lwop = 0;

          } else {

            lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          }

          if (data.no_of_leave == 0) {

            lwp = 0;

          }

          if (balance < 0) {

            balance = 0;

          }

          $scope.data.LeaveCreditComputation.push({

            month: data.month,

            leave_earned: leave_earned,

            lwp: lwp,

            lwop: lwop,

            balance: balance,

            no_of_leave: data.no_of_leave

          });

        } else {

          balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          if (balance < 0) {

            balance = 0;

          }

          if (leave_earned >= data.no_of_leave) {

            lwop = 0;

          } else {

            lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          }

          $scope.data.LeaveCreditComputation.push({

            month: data.month,

            leave_earned: leave_earned,

            lwp: lwp,

            lwop: lwop,

            balance: balance,

            no_of_leave: data.no_of_leave

          });

        }

      }

      $('#add-computation-modal').modal('hide');

    }

  }

  $scope.editComputation = function (index, data) {

    $('#edit_computation_form').validationEngine('attach');

    data.index = index;

    $scope.computation = data;

    $('#edit-computation-modal').modal('show');

  }

  $scope.updateComputation = function (data) {

    valid = $("#edit_computation_form").validationEngine('validate');

    if (valid) {

      if (data.month == 'January') {

        lwp = 1;

        balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

        if (leave_earned >= data.no_of_leave) {

          lwop = 0;

        } else {

          lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

        }

        if (data.no_of_leave == 0) {

          lwp = 0;

        }

        if (balance < 0) {

          balance = 0;

        }

        data.leave_earned = leave_earned;

        data.lwp = lwp;

        data.lwop = lwop;

        data.balance = balance;

      } else {

        lwp = 1;

        if ($scope.data.LeaveCreditComputation.length > 0) {

          index = $scope.data.LeaveCreditComputation.length - 1;

          last_balance = $scope.data.LeaveCreditComputation[index].balance;

          leave_earned = parseFloat(leave_earned) + parseFloat(last_balance);

          balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          if (leave_earned >= data.no_of_leave) {

            lwop = 0;

          } else {

            lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          }

          if (data.no_of_leave == 0) {

            lwp = 0;

          }

          if (balance < 0) {

            balance = 0;

          }

          data.leave_earned = leave_earned;

          data.lwp = lwp;

          data.lwop = lwop;

          data.balance = balance;

        } else {

          balance = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          if (balance < 0) {

            balance = 0;

          }

          if (leave_earned >= data.no_of_leave) {

            lwop = 0;

          } else {

            lwop = parseFloat(leave_earned) - parseFloat(data.no_of_leave);

          }

          data.leave_earned = leave_earned;

          data.lwp = lwp;

          data.lwop = lwop;

          data.balance = balance;

        }

      }

      $scope.data.LeaveCreditComputation[data.index] = data;

      $('#edit-computation-modal').modal('hide');

    }

  }

  $scope.removeComputation = function (index) {

    $scope.data.LeaveCreditComputation.splice(index, 1);

  }

  //end add computation

  $scope.getType = function (id) {

    if ($scope.type_of_leaves.length > 0) {

      $.each($scope.type_of_leaves, function (i, value) {

        if (id == value.id) {

          $scope.record.leave_type = value.value;

        }

      });

    }

  }

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      LeaveCredit.update({ id: $scope.id }, $scope.data, function (e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg,

          });

          window.location = '#/leave-credit';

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

app.controller('LeaveCreditEmployeeController', function ($scope, LeaveCredit, $routeParams, Select) {

  $scope.index = 0;

  $scope.load = function () {

    Select.get({ code: 'get-employee-id' }, function (e) {

      $scope.id = e.data.LeaveCredit.id;

      LeaveCredit.get({ id: $scope.id }, function (e) {

        $scope.data = e.data;

        if ($scope.data.LeaveCreditComputation.length > 0) {

          $scope.setYear($scope.data.LeaveCreditComputation[0]);

        }


      });

    });

  }

  $scope.load();


  $scope.setYear = function (data) {

    $scope.currentYear = data.year;

    $scope.lcyear = data;

    $scope.computations = data.LeaveCreditComputation;

  }

  $scope.print = function () {

    printTable(base + 'print/index_card/' + $scope.id);

  }

});

app.controller('CocEmployeeController', function ($scope, LeaveCredit, $routeParams, Select) {

  $scope.load = function () {

    Select.get({ code: 'get-employee-id' }, function (e) {

      $scope.id = e.data.LeaveCredit.id;

      LeaveCredit.get({ id: $scope.id }, function (e) {

        $scope.data = e.data;

      });

    });

  }

  $scope.load();


  $scope.print = function () {

    printTable(base + 'print/index_card_coc/' + $scope.id);

  }

});
