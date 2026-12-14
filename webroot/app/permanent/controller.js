app.controller("permanentController", function ($scope, Permanent, Select) {
  $scope.today = Date.parse("today").toString("MM/dd/yyyy");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,

    todayHighlight: true,
  });

  Select.get({ code: "plantilla-positions" }, function (e) {
    $scope.positions = e.data;
  });

  Select.get({ code: "offices" }, function (e) {
    $scope.offices = e.data;
  });

  $scope.load = function (options) {
    options = typeof options !== "undefined" ? options : {};

    options["appointment_status"] = "Permanent";

    Permanent.query(options, function (e) {
      if (e.ok) {
        $scope.datas = e.data;

        $scope.conditionPrint = e.conditionPrint;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);
      }
    });
  };

  $scope.load();

  $scope.reload = function (options) {
    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.position_id = null;

    $scope.office_id = null;

    $scope.strSearch = "";

    $scope.load();
  };

  $scope.searchy = function (search) {
    search = typeof search !== "undefined" ? search : "";

    if (search.length > 0) {
      $scope.load({
        search: search,
      });
    } else {
      $scope.load();
    }
  };

  $scope.advance_search = function () {
    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.position_id = null;

    $scope.office_id = null;

    $(".monthpicker").datepicker({
      format: "MM",

      autoclose: true,

      minViewMode: "months",

      maxViewMode: "months",
    });

    $(".input-daterange").datepicker({
      format: "yyyy-mm-dd",
    });

    $(".datepicker").datepicker("setDate", "");

    $(".monthpicker").datepicker("setDate", "");

    $(".input-daterange").datepicker("setDate", "");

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
      $scope.dateToday = Date.parse("today").toString("yyyy-MM-dd");

      $scope.today = Date.parse("today").toString("yyyy-MM-dd");

      $scope.dateToday = $scope.today;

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
    } else if (search.filterBy == "custom") {
      $scope.startDate = Date.parse(search.startDate).toString("yyyy-MM-dd");

      $scope.endDate = Date.parse(search.endDate).toString("yyyy-MM-dd");
    }

    if (
      search.office_id !== null &&
      search.office_id !== "" &&
      search.office_id !== undefined
    ) {
      $scope.office_id = search.office_id;
    }

    if (
      search.position_id !== null &&
      search.position_id !== "" &&
      search.position_id !== undefined
    ) {
      $scope.position_id = search.position_id;
    }

    $scope.load({
      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate,

      position_id: $scope.position_id,

      office_id: $scope.office_id,
    });

    $("#advance-search-modal").modal("hide");
  };

  $scope.print = function (level) {
    var url = base + "print/Permanent?print=1";
    var extra = $scope.conditionPrint || "";

    if (level === 2) {
      extra = extra + (extra && extra.indexOf("level=") === -1 ? "&" : "") + "level=2";
    }

    if (extra) {
      url += extra;
    }

    printTable(url);
  };

  $scope.printSecondLevel = function () {
    $scope.print(2);
  };

  $scope.remove = function (data) {
    bootbox.confirm(
      "Are you sure you want to delete this employee?",
      function (b) {
        if (b) {
          Permanent.remove({ id: data.id }, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              $scope.load({
                page: $scope.paginator.page,

                search: $scope.searchTxt,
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
});

app.controller(
  "permanentAddController",
  function ($scope, Permanent, Employee, Select) {
    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      Permanent: {},

      PermanentImage: [],
    };

    Select.get({ code: "item_number" }, function (e) {
      $scope.items = e.data;
    });

    Select.get({ code: "plantilla-positions" }, function (e) {
      $scope.positions = e.data;
    });

    Select.get({ code: "salary_grade" }, function (e) {
      $scope.grade = e.data;
    });

    Select.get({ code: "offices" }, function (e) {
      $scope.offices = e.data;
    });

    $scope.getOffice = function (id) {
      if ($scope.offices.length > 0) {
        $.each($scope.offices, function (i, val) {
          if (id == val.id) {
            $scope.data.Permanent.office_name = val.value;
          }
        });
      }
    };

    $scope.getItem = function (id) {
      if ($scope.items.length > 0) {
        $.each($scope.items, function (i, val) {
          if (id == val.id) {
            $scope.data.Permanent.item_number = val.value;
          }
        });
      }
    };

    $scope.getPosition = function (id) {
      if ($scope.positions.length > 0) {
        $.each($scope.positions, function (i, val) {
          if (id == val.id) {
            $scope.data.Permanent.position_name = val.value;
          }
        });
      }
    };

    $scope.getSalary = function () {
      if ($scope.grade.length > 0) {
        $.each($scope.grade, function (i, value) {
          if ($scope.data.Permanent.salary_grade_id == value.id) {
            if ($scope.data.Permanent.step == "1") {
              $scope.data.Permanent.actual = value.level1 * 12;
            } else if ($scope.data.Permanent.step == "2") {
              $scope.data.Permanent.actual = value.level2 * 12;
            } else if ($scope.data.Permanent.step == "3") {
              $scope.data.Permanent.actual = value.level3 * 12;
            } else if ($scope.data.Permanent.step == "4") {
              $scope.data.Permanent.actual = value.level4 * 12;
            } else if ($scope.data.Permanent.step == "5") {
              $scope.data.Permanent.actual = value.level5 * 12;
            } else if ($scope.data.Permanent.step == "6") {
              $scope.data.Permanent.actual = value.level6 * 12;
            } else if ($scope.data.Permanent.step == "7") {
              $scope.data.Permanent.actual = value.level7 * 12;
            } else if ($scope.data.Permanent.step == "8") {
              $scope.data.Permanent.actual = value.level8 * 12;
            }
          }
        });
      }
    };

    $scope.getSalaryGrade = function (id) {
      if ($scope.grade.length > 0) {
        $.each($scope.grade, function (i, val) {
          if (id == val.id) {
            $scope.data.Permanent.salary_grade = val.value;
          }
        });
      }
    };

    $scope.saveImages = function (files) {
      if (files == undefined) {
        files = "";
      }

      if (files.length > 0) {
        $scope.data.PermanentImage.push({
          images: $scope.files,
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
      };
    };

    $scope.employeeData = function (id) {
      $scope.data.Permanent.employee_id = $scope.employee.id;

      $scope.data.Permanent.employee_name = $scope.employee.name;

      Employee.get({ id: $scope.data.Permanent.employee_id }, function (e) {
        if (!e || !e.data || !e.data.Employee) {
          $.gritter.add({
            title: "Warning!",
            text: "Employee details could not be found.",
          });
          return;
        }

        var employee = e.data.Employee;
        var position = e.data.PlantillaPosition || {};

        $scope.data.Permanent.position_id =
          employee.PlantillaPositionId;

        $scope.data.Permanent.office_id = employee.officeId;

        $scope.data.Permanent.item_id = position.item_number_id;

        $scope.data.Permanent.salary_grade_id =
          position.salary_grade_id;

        $scope.data.Permanent.step = position.step;

        $scope.data.Permanent.date_appointment = employee.dateHired;

        $scope.getSalaryGrade($scope.data.Permanent.salary_grade_id);

        $scope.getOffice($scope.data.Permanent.office_id);

        $scope.getItem($scope.data.Permanent.item_id);

        $scope.getPosition($scope.data.Permanent.position_id);

        $scope.getSalary();
      });
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      // if (valid) {

      $scope.data.Permanent.authorized = number_format(
        $scope.data.Permanent.authorized,
        2,
        ".",
        ""
      );

      $scope.data.Permanent.actual = number_format(
        $scope.data.Permanent.actual,
        2,
        ".",
        ""
      );

      Permanent.save($scope.data, function (e) {
        if (e.ok) {
          $.gritter.add({
            title: "Successful!",

            text: e.msg,
          });

          window.location = "#/permanent";
        } else {
          $.gritter.add({
            title: "Warning!",

            text: e.msg,
          });
        }
      });

      // }
    };
  }
);

app.controller(
  "permanentEditController",
  function (
    $scope,
    $routeParams,
    Coterminous,
    Employee,
    CoterminousImage,
    CoterminousRemoveImage,
    Select
  ) {
    $scope.id = $routeParams.id;

    $scope.data = {
      Coterminous: {},

      CoterminousImage: [],
    };

    $("#form").validationEngine("attach");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    Select.get({ code: "item_number" }, function (e) {
      $scope.items = e.data;
    });

    Select.get({ code: "plantilla-positions" }, function (e) {
      $scope.positions = e.data;
    });

    Select.get({ code: "salary_grade" }, function (e) {
      $scope.grade = e.data;
    });

    Select.get({ code: "offices" }, function (e) {
      $scope.offices = e.data;
    });

    $scope.load = function () {
      Coterminous.get({ id: $scope.id }, function (e) {
        $scope.data.Coterminous = e.data.PlantillaPersonnel;

        $scope.coterminousImage = e.coterminousImage;
      });
    };

    $scope.load();

    console.log($scope.id);

    $scope.addImage = function () {
      var x = (document.getElementById("upload_prev").innerHTML = " ");

      $("#edit-upload-image").modal("show");
    };

    $scope.saveImages = function (files) {
      $scope.CoterminousImage = [];

      angular.forEach(files, function (file, e) {
        $scope.CoterminousImage.push({
          images: file.name,

          plantilla_personnel_id: $scope.id,

          url: file.url,

          _file: file._file,

          $$hashKey: file.$$hashKey,
        });
      });

      CoterminousImage.save($scope.CoterminousImage, function (e) {
        if (e.ok) {
          $.gritter.add({
            title: "Success!",

            text: e.msg,
          });

          $("#edit-upload-image").modal("hide");

          $scope.load();
        } else {
          $.gritter.add({
            title: "Warning!",

            text: e.msg,
          });
        }
      });
    };

    $scope.removeImage = function (index, image) {
      bootbox.confirm(
        "Are you sure you want to delete " + image.name + "?",
        function (b) {
          if (b) {
            CoterminousRemoveImage.delete({ id: image.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                $scope.load();
              }
            });
          }
        }
      );
    };

    $scope.getOffice = function (id) {
      if ($scope.offices.length > 0) {
        $.each($scope.offices, function (i, val) {
          if (id == val.id) {
            $scope.data.Coterminous.office_name = val.value;
          }
        });
      }
    };

    $scope.getItem = function (id) {
      if ($scope.items.length > 0) {
        $.each($scope.items, function (i, val) {
          if (id == val.id) {
            $scope.data.Coterminous.item_number = val.value;
          }
        });
      }
    };

    $scope.getPosition = function (id) {
      if ($scope.positions.length > 0) {
        $.each($scope.positions, function (i, val) {
          if (id == val.id) {
            $scope.data.Coterminous.position_name = val.value;
          }
        });
      }
    };

    $scope.getSalaryGrade = function (id) {
      if ($scope.grade.length > 0) {
        $.each($scope.grade, function (i, val) {
          if (id == val.id) {
            $scope.data.Coterminous.salary_grade = val.value;
          }
        });
      }
    };

    $scope.getSalary = function () {
      if ($scope.grade.length > 0) {
        $.each($scope.grade, function (i, value) {
          if ($scope.data.Coterminous.salary_grade_id == value.id) {
            if ($scope.data.Coterminous.step == "1") {
              $scope.data.Coterminous.actual = value.level1 * 12;
            } else if ($scope.data.Coterminous.step == "2") {
              $scope.data.Coterminous.actual = value.level2 * 12;
            } else if ($scope.data.Coterminous.step == "3") {
              $scope.data.Coterminous.actual = value.level3 * 12;
            } else if ($scope.data.Coterminous.step == "4") {
              $scope.data.Coterminous.actual = value.level4 * 12;
            } else if ($scope.data.Coterminous.step == "5") {
              $scope.data.Coterminous.actual = value.level5 * 12;
            } else if ($scope.data.Coterminous.step == "6") {
              $scope.data.Coterminous.actual = value.level6 * 12;
            } else if ($scope.data.Coterminous.step == "7") {
              $scope.data.Coterminous.actual = value.level7 * 12;
            } else if ($scope.data.Coterminous.step == "8") {
              $scope.data.Coterminous.actual = value.level8 * 12;
            }
          }
        });
      }
    };

    // $scope.saveImages = function (files) {

    //   if(files == undefined){

    //     files = '';

    //   }

    //   if(files.length > 0){

    //     $scope.data.CoterminousImage.push({

    //       images  : $scope.files,

    //     });

    //   }

    // }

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
      };
    };

    $scope.employeeData = function (id) {
      $scope.data.Coterminous.employee_id = $scope.employee.id;

      $scope.data.Coterminous.employee_name = $scope.employee.name;

      Employee.get({ id: $scope.data.Coterminous.employee_id }, function (e) {
        $scope.data.Coterminous.position_id =
          e.data.Employee.PlantillaPositionId;

        $scope.data.Coterminous.office_id = e.data.Employee.officeId;

        $scope.data.Coterminous.item_id =
          e.data.PlantillaPosition.item_number_id;

        $scope.data.Coterminous.salary_grade_id =
          e.data.PlantillaPosition.salary_grade_id;

        $scope.data.Coterminous.step = e.data.PlantillaPosition.step;

        $scope.data.Coterminous.date_appointment = e.data.Employee.dateHired;

        $scope.getSalaryGrade($scope.data.Coterminous.salary_grade_id);

        $scope.getItem($scope.data.Coterminous.item_id);

        $scope.getOffice($scope.data.Coterminous.office_id);

        $scope.getPosition($scope.data.Coterminous.position_id);

        $scope.getSalary();
      });
    };

    // save leave

    $scope.update = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        $scope.data.Coterminous.authorized = number_format(
          $scope.data.Coterminous.authorized,
          2,
          ".",
          ""
        );

        $scope.data.Coterminous.actual = number_format(
          $scope.data.Coterminous.actual,
          2,
          ".",
          ""
        );

        Coterminous.save({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/coterminous";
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
  "permanentViewController",
  function ($scope, $routeParams, Coterminous) {
    $scope.id = $routeParams.id;

    $scope.data = {};

    // load leaves
    $scope.load = function () {
      Coterminous.get({ id: $scope.id }, function (e) {
        $scope.data.Coterminous = e.data.PlantillaPersonnel;

        $scope.coterminousImage = e.coterminousImage;
      });
    };

    $scope.load();

    // remove leave
    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.ref_no + "?",
        function (b) {
          if (b) {
            Coterminous.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/coterminous";
              }
            });
          }
        }
      );
    };

    $scope.print = function (id) {
      printTable(base + "print/print_appointment/" + $scope.id);
    };
  }
);
