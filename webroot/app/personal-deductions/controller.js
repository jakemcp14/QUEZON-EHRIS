app.controller(
  "PersonalDeductionsController",
  function ($scope, PersonalDeduction, Select, $timeout) {
    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",
      autoclose: true,
      todayHighlight: true,
    });

    // Initialize currentTab - default to "1" if not set
    $scope.currentTab = sessionStorage.getItem("tabItem") || "1";

    // Set active tab on page load
    $timeout(function () {
      if ($scope.currentTab === "2") {
        $("#tab-1").removeClass("active");
        $("#tab-2").addClass("active");
        $("#withholding-tax").removeClass("active");
        $("#premiums").addClass("active");
      }
    }, 100);

    $scope.saveTab = function (data) {
      console.log("Tab clicked:", data); // Debug log

      $scope.currentTab = data.toString();
      sessionStorage.setItem("tabItem", data);

      // Clear search and filters when switching tabs
      $scope.strSearch = "";
      $scope.dateToday = null;
      $scope.startDate = null;
      $scope.endDate = null;
      $scope.advanceSearch = false;
      $scope.search = {};

      // Update active tab classes
      if (data === "1") {
        $("#tab-1").addClass("active");
        $("#tab-2").removeClass("active");
      } else {
        $("#tab-2").addClass("active");
        $("#tab-1").removeClass("active");
      }

      // Reload data when tab changes
      $scope.load();
    };

    Select.get({ code: "offices" }, function (e) {
      $scope.offices = e.data;
    });

    $scope.load = function (options) {
      options = typeof options !== "undefined" ? options : {};

      // IMPORTANT: Always include the current tab in the request
      options.status_tab = $scope.currentTab;

      console.log("Loading data with options:", options); // Debug log

      PersonalDeduction.query(options, function (e) {
        console.log("API Response:", e); // Debug log
        if (e.ok) {
          $scope.datas = e.data;
          $scope.paginator = e.paginator;
          $scope.pages = paginator($scope.paginator, 5);
        }
      });
    };

    // Load data on initialization
    $scope.load();

    $scope.reload = function () {
      $scope.search = {};
      $scope.advanceSearch = false;
      $scope.strSearch = "";
      $scope.dateToday = null;
      $scope.startDate = null;
      $scope.endDate = null;
      // Keep the current tab when reloading
      $scope.load();
    };

    $scope.searching = function (search) {
      search = typeof search !== "undefined" ? search : "";

      if (search.length > 0) {
        $scope.load({
          search: search,
        });
      } else {
        $scope.load();
      }
    };

    $scope.advanceSearch = false;

    $scope.advance_search = function () {
      $scope.search = {};

      $(".monthpicker").datepicker({
        format: "MM",
        autoclose: true,
        minViewMode: "months",
        maxViewMode: "months",
      });

      $(".input-daterange").datepicker({
        format: "mm/dd/yyyy",
      });

      $("#advance-search-modal").modal("show");
    };

    $scope.searchFilter = function (search) {
      $scope.filter = false;
      $scope.advanceSearch = true;
      $scope.searchTxt = "";
      $scope.dateToday = null;
      $scope.startDate = null;
      $scope.endDate = null;

      if (search.filterBy == "today") {
        $scope.dateToday = Date.parse($scope.today).toString("yyyy-MM-dd");
        $scope.load({
          date: $scope.dateToday,
        });
      } else if (search.filterBy == "date") {
        $scope.dateToday = Date.parse(search.date).toString("yyyy-MM-dd");
        $scope.load({
          date: $scope.dateToday,
        });
      } else if (search.filterBy == "month") {
        date = $(".monthpicker").datepicker("getDate");
        year = date.getFullYear();
        month = date.getMonth() + 1;
        lastDay = new Date(year, month, 0);
        if (month < 10) month = "0" + month;
        $scope.startDate = year + "-" + month + "-01";
        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
        $scope.load({
          startDate: $scope.startDate,
          endDate: $scope.endDate,
        });
      } else if (search.filterBy == "this-month") {
        date = new Date();
        year = date.getFullYear();
        month = date.getMonth() + 1;
        lastDay = new Date(year, month, 0);
        if (month < 10) month = "0" + month;
        $scope.startDate = year + "-" + month + "-01";
        $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
        $scope.load({
          startDate: $scope.startDate,
          endDate: $scope.endDate,
        });
      } else if (search.filterBy == "custom-range") {
        $scope.startDate = search.startDate;
        $scope.endDate = search.endDate;
        $scope.load({
          startDate: $scope.startDate,
          endDate: $scope.endDate,
        });
      }

      $("#advance-search-modal").modal("hide");
    };

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.employee_number + "?",
        function (b) {
          if (b) {
            PersonalDeduction.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",
                  text: e.msg,
                });
                $scope.load({
                  page: $scope.paginator.page,
                });
              } else {
                $.gritter.add({
                  title: "Warning!",
                  text: e.msg,
                });
              }
            });
          }
        }
      );
    };

    $scope.print = function () {
      date = "";
      tab = "&status_tab=" + $scope.currentTab;

      if ($scope.advanceSearch) {
        if ($scope.search.filterBy == "today") {
          date = "&date=" + $scope.dateToday;
        } else if ($scope.search.filterBy == "date") {
          date = "&date=" + $scope.dateToday;
        } else if ($scope.search.filterBy == "month") {
          date =
            "&startDate=" + $scope.startDate + "&endDate=" + $scope.endDate;
        } else if ($scope.search.filterBy == "this-month") {
          date =
            "&startDate=" + $scope.startDate + "&endDate=" + $scope.endDate;
        } else if ($scope.search.filterBy == "custom-range") {
          date =
            "&startDate=" +
            $scope.search.startDate +
            "&endDate=" +
            $scope.search.endDate;
        }
      }

      if (typeof $scope.strSearch !== "undefined" && $scope.strSearch !== "") {
        printTable(
          base +
            "print/personal_deductions?search=" +
            $scope.strSearch +
            date +
            tab
        );
      } else {
        printTable(base + "print/personal_deductions?print=1" + date + tab);
      }
    };

    $scope.printPremiums = function () {
      $scope.print();
    };

    $scope.import = function (id) {
      printTable(base + "print/import_employee_deductions");
    };
  }
);

app.controller(
  "PersonalDeductionsAddController",
  function ($scope, PersonalDeduction, Select) {
    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.deductionStatus = sessionStorage.getItem("tabItem");
    console.log("DADADADA", $scope.deductionStatus);

    $scope.data = {
      PersonalDeduction: {
        date: $scope.today,
        status_tab: $scope.deductionStatus,
      },

      PersonalDeductionSub: [],
    };

    Select.get({ code: "deduction" }, function (e) {
      $scope.deductions = e.data;
    });

    $scope.getType = function (id) {
      if ($scope.deductions.length > 0) {
        $.each($scope.deductions, function (i, val) {
          if (id == val.id) {
            $scope.deduction.type = val.value;
          }
        });
      }
    };

    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["code"] = "search-employees";

      Select.query(options, function (e) {
        $scope.employees = e.data.result;

        $scope.employee = {};

        // paginator

        $scope.paginator = e.data.paginator;

        $scope.pages = paginator($scope.paginator, 10);

        $("#searched-employee-modal").modal("show");
      });
    };

    $scope.selected = function (employee) {
      $scope.employee = {
        id: employee.id,

        code: employee.code,

        name: employee.name,

        type: employee.type,

        // carry these over from the API result
        philhealth_bracket: employee.phil_health_deduction,

        pagibig_bracket: employee.pagibig_deduction,
      };
    };

    $scope.employeeData = function (id) {
      $scope.data.PersonalDeduction.employee_id = $scope.employee.id;

      $scope.data.PersonalDeduction.employee_number = $scope.employee.code;

      $scope.data.PersonalDeduction.employee_name = $scope.employee.name;

      // auto-populate the deduction brackets
      $scope.data.PersonalDeduction.philhealth_bracket =
        $scope.employee.philhealth_bracket;

      $scope.data.PersonalDeduction.pagibig_bracket =
        $scope.employee.pagibig_bracket;
    };

    $scope.addDeduction = function () {
      $("#deduction_form").validationEngine("attach");

      $scope.deduction = {};

      $("#add-deduction-modal").modal("show");
    };

    $scope.saveDeduction = function (data) {
      valid = $("#deduction_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.PersonalDeductionSub.push(data);

        $("#add-deduction-modal").modal("hide");
      }
    };

    $scope.editDeduction = function (index, data) {
      $("#edit_deduction_form").validationEngine("attach");

      data.index = index;

      $scope.deduction = data;

      $("#edit-deduction-modal").modal("show");
    };

    $scope.updateDeduction = function (data) {
      valid = $("#edit_deduction_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.PersonalDeductionSub[data.index] = data;

        $("#edit-deduction-modal").modal("hide");
      }
    };

    $scope.removeDeduction = function (index) {
      $scope.data.PersonalDeductionSub.splice(index, 1);
    };

    $scope.bir_yes_change = function () {
      if ($scope.data.PersonalDeduction.bir_yes == true) {
        $scope.data.PersonalDeduction.bir_no = false;
      }
    };

    $scope.bir_no_change = function () {
      if ($scope.data.PersonalDeduction.bir_no == true) {
        $scope.data.PersonalDeduction.bir_yes = false;
      }
    };

    $scope.pagibig_yes_change = function () {
      if ($scope.data.PersonalDeduction.pagibig_yes == true) {
        $scope.data.PersonalDeduction.pagibig_no = false;
      }
    };

    $scope.pagibig_no_change = function () {
      if ($scope.data.PersonalDeduction.pagibig_no == true) {
        $scope.data.PersonalDeduction.pagibig_yes = false;
      }
    };

    $scope.philhealth_yes_change = function () {
      if ($scope.data.PersonalDeduction.philhealth_yes == true) {
        $scope.data.PersonalDeduction.philhealth_no = false;
      }
    };

    $scope.philhealth_no_change = function () {
      if ($scope.data.PersonalDeduction.philhealth_no == true) {
        $scope.data.PersonalDeduction.philhealth_yes = false;
      }
    };

    $scope.gsis_yes_change = function () {
      if ($scope.data.PersonalDeduction.gsis_yes) {
        $scope.data.PersonalDeduction.gsis_no = false;
        $scope.calculateGsis();
      }
    };

    $scope.gsis_no_change = function () {
      if ($scope.data.PersonalDeduction.gsis_no) {
        $scope.data.PersonalDeduction.gsis_yes = false;
      }
    };

    $scope.calculateGsis = function () {
      if ($scope.data.PersonalDeduction.gsis_yes) {
        var salary = parseFloat(
          ("" + $scope.data.PersonalDeduction.basic_salary).replace(/,/g, "")
        );

        if (!isNaN(salary) && salary > 0) {
          $scope.data.PersonalDeduction.gsis_personal_share = number_format(
            salary * 0.09,
            2,
            ".",
            ""
          );
          $scope.data.PersonalDeduction.gsis_government_share = number_format(
            salary * 0.12,
            2,
            ".",
            ""
          );
        }
      }
    };

    $scope.$watch(
      "data.PersonalDeduction.basic_salary",
      function (newValue, oldValue) {
        if (newValue !== oldValue) {
          $scope.calculateGsis();
        }
      }
    );

    $scope.sss_yes_change = function () {
      if ($scope.data.PersonalDeduction.sss_yes == true) {
        $scope.data.PersonalDeduction.sss_no = false;
      }
    };

    $scope.sss_no_change = function () {
      if ($scope.data.PersonalDeduction.sss_no == true) {
        $scope.data.PersonalDeduction.sss_yes = false;
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        $scope.data.PersonalDeduction.bir_bracket = number_format(
          $scope.data.PersonalDeduction.bir_bracket,
          2,
          ".",
          ""
        );

        $scope.data.PersonalDeduction.pagibig_bracket = number_format(
          $scope.data.PersonalDeduction.pagibig_bracket,
          2,
          ".",
          ""
        );

        $scope.data.PersonalDeduction.philhealth_bracket = number_format(
          $scope.data.PersonalDeduction.philhealth_bracket,
          2,
          ".",
          ""
        );

        $scope.data.PersonalDeduction.basic_salary = number_format(
          $scope.data.PersonalDeduction.basic_salary || 0,
          2,
          ".",
          ""
        );

        $scope.data.PersonalDeduction.gsis_personal_share = number_format(
          $scope.data.PersonalDeduction.gsis_personal_share || 0,
          2,
          ".",
          ""
        );

        $scope.data.PersonalDeduction.gsis_government_share = number_format(
          $scope.data.PersonalDeduction.gsis_government_share || 0,
          2,
          ".",
          ""
        );

        $scope.data.PersonalDeduction.sss_bracket = number_format(
          $scope.data.PersonalDeduction.sss_bracket || 0,
          2,
          ".",
          ""
        );

        PersonalDeduction.save($scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/personal-deductions";
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });
          }
        });
      }
    };
  }
);

app.controller(
  "PersonalDeductionsEditController",
  function ($scope, $routeParams, PersonalDeduction, Select) {
    $scope.id = $routeParams.id;

    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      PersonalDeduction: {},

      PersonalDeductionSub: [],
    };

    Select.get({ code: "deduction" }, function (e) {
      $scope.deductions = e.data;
    });

    $scope.load = function () {
      PersonalDeduction.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["code"] = "search-employees";

      Select.query(options, function (e) {
        $scope.employees = e.data.result;

        $scope.employee = {};

        // paginator

        $scope.paginator = e.data.paginator;

        $scope.pages = paginator($scope.paginator, 10);

        $("#searched-employee-modal").modal("show");
      });
    };

    $scope.selected = function (employee) {
      $scope.employee = {
        id: employee.id,

        code: employee.code,

        name: employee.name,

        type: employee.type,
      };
    };

    $scope.employeeData = function (id) {
      $scope.data.PersonalDeduction.employee_id = $scope.employee.id;

      $scope.data.PersonalDeduction.employee_number = $scope.employee.code;

      $scope.data.PersonalDeduction.employee_name = $scope.employee.name;
    };

    $scope.getType = function (id) {
      if ($scope.deductions.length > 0) {
        $.each($scope.deductions, function (i, val) {
          if (id == val.id) {
            $scope.deduction.type = val.value;
          }
        });
      }
    };

    $scope.addDeduction = function () {
      $("#deduction_form").validationEngine("attach");

      $scope.deduction = {};

      $("#add-deduction-modal").modal("show");
    };

    $scope.saveDeduction = function (data) {
      valid = $("#deduction_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.PersonalDeductionSub.push(data);

        $("#add-deduction-modal").modal("hide");
      }
    };

    $scope.editDeduction = function (index, data) {
      $("#edit_deduction_form").validationEngine("attach");

      data.index = index;

      $scope.deduction = data;

      $("#edit-deduction-modal").modal("show");
    };

    $scope.updateDeduction = function (data) {
      valid = $("#edit_deduction_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.PersonalDeductionSub[data.index] = data;

        $("#edit-deduction-modal").modal("hide");
      }
    };

    $scope.removeDeduction = function (index) {
      $scope.data.PersonalDeductionSub.splice(index, 1);
    };

    $scope.bir_yes_change = function () {
      if ($scope.data.PersonalDeduction.bir_yes == true) {
        $scope.data.PersonalDeduction.bir_no = false;
      }
    };

    $scope.bir_no_change = function () {
      if ($scope.data.PersonalDeduction.bir_no == true) {
        $scope.data.PersonalDeduction.bir_yes = false;
      }
    };

    $scope.pagibig_yes_change = function () {
      if ($scope.data.PersonalDeduction.pagibig_yes == true) {
        $scope.data.PersonalDeduction.pagibig_no = false;
      }
    };

    $scope.pagibig_no_change = function () {
      if ($scope.data.PersonalDeduction.pagibig_no == true) {
        $scope.data.PersonalDeduction.pagibig_yes = false;
      }
    };

    $scope.philhealth_yes_change = function () {
      if ($scope.data.PersonalDeduction.philhealth_yes == true) {
        $scope.data.PersonalDeduction.philhealth_no = false;
      }
    };

    $scope.philhealth_no_change = function () {
      if ($scope.data.PersonalDeduction.philhealth_no == true) {
        $scope.data.PersonalDeduction.philhealth_yes = false;
      }
    };

    $scope.gsis_yes_change = function () {
      if ($scope.data.PersonalDeduction.gsis_yes) {
        $scope.data.PersonalDeduction.gsis_no = false;
        $scope.calculateGsis();
      }
    };

    $scope.gsis_no_change = function () {
      if ($scope.data.PersonalDeduction.gsis_no) {
        $scope.data.PersonalDeduction.gsis_yes = false;
      }
    };

    $scope.calculateGsis = function () {
      if ($scope.data.PersonalDeduction.gsis_yes) {
        var salary = parseFloat(
          ("" + $scope.data.PersonalDeduction.basic_salary).replace(/,/g, "")
        );

        if (!isNaN(salary) && salary > 0) {
          $scope.data.PersonalDeduction.gsis_personal_share = number_format(
            salary * 0.09,
            2,
            ".",
            ""
          );
          $scope.data.PersonalDeduction.gsis_government_share = number_format(
            salary * 0.12,
            2,
            ".",
            ""
          );
        }
      }
    };

    $scope.$watch(
      "data.PersonalDeduction.basic_salary",
      function (newValue, oldValue) {
        if (newValue !== oldValue) {
          $scope.calculateGsis();
        }
      }
    );

    $scope.sss_yes_change = function () {
      if ($scope.data.PersonalDeduction.sss_yes == true) {
        $scope.data.PersonalDeduction.sss_no = false;
      }
    };

    $scope.sss_no_change = function () {
      if ($scope.data.PersonalDeduction.sss_no == true) {
        $scope.data.PersonalDeduction.sss_yes = false;
      }
    };

    $scope.update = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        $scope.data.PersonalDeduction.bir_bracket = number_format(
          $scope.data.PersonalDeduction.bir_bracket,
          2,
          ".",
          ""
        );

        $scope.data.PersonalDeduction.pagibig_bracket = number_format(
          $scope.data.PersonalDeduction.pagibig_bracket,
          2,
          ".",
          ""
        );

        $scope.data.PersonalDeduction.philhealth_bracket = number_format(
          $scope.data.PersonalDeduction.philhealth_bracket,
          2,
          ".",
          ""
        );

        PersonalDeduction.save({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/personal-deductions";
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });
          }
        });
      }
    };
  }
);

app.controller(
  "PersonalDeductionsViewController",
  function ($scope, $routeParams, PersonalDeduction) {
    $scope.id = $routeParams.id;

    $scope.load = function () {
      PersonalDeduction.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.employee_number + "?",
        function (b) {
          if (b) {
            PersonalDeduction.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/personal-deductions";
              }
            });
          }
        }
      );
    };
  }
);

app.controller(
  "PersonalDeductionsMultipleController",
  function ($scope, DeductionMultiple, Select) {
    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",
      autoclose: true,
      todayHighlight: true,
    });

    // Get the current tab from sessionStorage
    $scope.deductionStatus = sessionStorage.getItem("tabItem") || "1";
    console.log("Current Tab Status:", $scope.deductionStatus);

    $scope.data = {
      PersonalDeduction: {
        date: $scope.today,
        status_tab: $scope.deductionStatus, // This will be sent to backend
      },
      PersonalDeductionSub: [],
      PersonalDeductionEmployee: [],
    };

    Select.get({ code: "deduction" }, function (e) {
      $scope.deductions = e.data;
    });

    Select.get({ code: "employee-list-allowances" }, function (e) {
      $scope.data.PersonalDeductionEmployee = e.data;
    });

    $scope.selectall = function () {
      if ($scope.selectAll) {
        bool = true;
      } else {
        bool = false;
      }

      for (i in $scope.data.PersonalDeductionEmployee) {
        $scope.data.PersonalDeductionEmployee[i].selected = bool;
      }
    };

    $scope.getType = function (id) {
      if ($scope.deductions.length > 0) {
        $.each($scope.deductions, function (i, val) {
          if (id == val.id) {
            $scope.deduction.type = val.value;
          }
        });
      }
    };

    $scope.addDeduction = function () {
      $("#deduction_form").validationEngine("attach");
      $scope.deduction = {};
      $("#add-deduction-modal").modal("show");
    };

    $scope.saveDeduction = function (data) {
      valid = $("#deduction_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");
        $scope.data.PersonalDeductionSub.push(data);
        $("#add-deduction-modal").modal("hide");
      }
    };

    $scope.editDeduction = function (index, data) {
      $("#edit_deduction_form").validationEngine("attach");
      data.index = index;
      $scope.deduction = data;
      $("#edit-deduction-modal").modal("show");
    };

    $scope.updateDeduction = function (data) {
      valid = $("#edit_deduction_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");
        $scope.data.PersonalDeductionSub[data.index] = data;
        $("#edit-deduction-modal").modal("hide");
      }
    };

    $scope.removeDeduction = function (index) {
      $scope.data.PersonalDeductionSub.splice(index, 1);
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        let text = "Are you sure you want save to this record?";

        if (confirm(text) == true) {
          // Ensure status_tab is included in the save
          $scope.data.PersonalDeduction.status_tab = $scope.deductionStatus;

          console.log("Saving data:", $scope.data); // Debug log

          // Apply payroll deduction fields to each selected employee
          for (var i in $scope.data.PersonalDeductionEmployee) {
            var emp = $scope.data.PersonalDeductionEmployee[i];
            if (emp.selected) {
              emp.bir_bracket = number_format(
                $scope.data.PersonalDeduction.bir_bracket || 0,
                2,
                ".",
                ""
              );

              emp.pagibig_bracket = number_format(
                $scope.data.PersonalDeduction.pagibig_bracket || 0,
                2,
                ".",
                ""
              );

              emp.philhealth_bracket = number_format(
                $scope.data.PersonalDeduction.philhealth_bracket || 0,
                2,
                ".",
                ""
              );

              emp.basic_salary = number_format(
                $scope.data.PersonalDeduction.basic_salary || 0,
                2,
                ".",
                ""
              );

              emp.gsis_personal_share = $scope.data.PersonalDeduction.gsis_personal_share || "0.00";
              emp.gsis_government_share = $scope.data.PersonalDeduction.gsis_government_share || "0.00";

              emp.gsis_yes = $scope.data.PersonalDeduction.gsis_yes ? 1 : 0;
              emp.gsis_no = $scope.data.PersonalDeduction.gsis_no ? 1 : 0;

              emp.sss_bracket = number_format(
                $scope.data.PersonalDeduction.sss_bracket || 0,
                2,
                ".",
                ""
              );
            }
          }

          DeductionMultiple.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",
                text: e.msg,
              });
              window.location = "#/personal-deductions";
            } else {
              $.gritter.add({
                title: "Warning!",
                text: e.msg,
              });
            }
          });
        }
      }
    };
  }
);
