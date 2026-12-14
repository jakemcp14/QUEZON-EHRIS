app.controller('UsersController', function ($scope, User) {

  $scope.user = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['User'] = 'user';

    User.query(options, function (e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.searchingUser = function (search, type = null) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0) {

      $scope.user({

        search: search

      });

    } else {

      $scope.user();

    }

  }

  $scope.searchingEmployee = function (search, type = null) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0) {

      $scope.employee({

        search: search

      });

    } else {

      $scope.employee();

    }

  }

  $scope.employee = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['User'] = 'employee';

    User.query(options, function (e) {

      if (e.ok) {

        $scope.data = e.data;

        $scope.paginatorEmployee = e.paginator;

        $scope.pagesEmployee = paginator($scope.paginatorEmployee, 5);

      }

    });

  }

  $scope.load = function (options) {

    $scope.user();

    $scope.employee();

  }

  $scope.load();

  $scope.search = function (search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0) $scope.load({

      search: search

    });

    else $scope.load();

  }

  // remove

  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to delete ' + data.name + ' ?', function (c) {

      if (c) {

        User.remove({ id: data.id }, function (e) {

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

app.controller('UsersAddController', function ($scope, User, $routeParams, Select) {

  $('#form').validationEngine('attach');

  Select.get({ code: 'user-logs-users' }, function (e) { });

  Select.get({ code: 'offices' }, function (e) {

    $scope.offices = e.data;

  });

  $scope.bool = [{ id: true, value: 'Yes' }, { id: false, value: 'No' }];

  $scope.data = {

    User: {

      image: null

    },

  };

  $scope.$on("fileSelected", function (event, args) {

    $scope.$apply(function () {

      $scope.data.User.image = args;

      d($scope.data.User.image);

    });

  });

  // get session

  Select.get({ code: 'session' }, function (e) {

    $scope.roleId = e.data.roleId;

  });

  // get branches

  Select.get({ code: 'branch' }, function (e) {

    $scope.branches = e.data;

  });

  // get roles

  Select.get({ code: 'roles' }, function (e) {

    $scope.roles = e.data;

  });

  $scope.getEmployee = function (id) {

    if ($scope.roles.length > 0) {

      $.each($scope.roles, function (i, val) {

        if (id == val.id) {

          $scope.role = val.value;

        }

      });

    }

  }

  $scope.searchEmployee = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['code'] = 'search-employees';

    Select.query(options, function (e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      // paginator

      $scope.paginator = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function (employee) {

    $scope.employee = {

      id: employee.id,

      code: employee.code,

      name: employee.code + ' - ' + employee.name + ' - (' + employee.type + ')'

    };

  }

  $scope.employeeData = function (id) {

    $scope.data.User.employeeId = $scope.employee.id;

    $scope.data.User.employee_name = $scope.employee.name;

  }

  $scope.save = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      d($scope.data)

      if ($scope.data.User.password != $scope.confirmPassword) {

        $.gritter.add({

          title: 'Warning!',

          text: 'Password does not match.',

        });

      } else {

        User.save($scope.data, function (e) {

          console.log("asd");

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = '#/users';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    }

  }

});

app.controller('UsersViewController', function ($scope, $routeParams, DeleteSelected, User, Select, UserPermission) {

  modalMaxHeight();

  $scope.id = $routeParams.id;

  $scope.data = {};

  $scope.data.PermissionSelection = [];

  $scope.data.UserPermission = [];

  // load 

  $scope.load = function () {

    User.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

      $scope.permissions_temp = $scope.data.PermissionSelection;

    });

  }

  $scope.load();

  $scope.removeselected = function () {

    $('.deletePermission').attr('disabled', true);

    permissiondelete = [];

    for (i in $scope.data.UserPermission) {

      if ($scope.data.UserPermission[i].selected) {

        permissiondelete.push({

          user_id: $scope.id,

          permission_id: $scope.data.UserPermission[i].id

        });

      }

    }

    if (permissiondelete.length <= 0) {

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select permission to delete.',

      });

      $('.deletePermission').attr('disabled', false);

    } else {

      bootbox.confirm('Are you sure you want to delete your selected permission ?', function (c) {

        if (c) {

          DeleteSelected.save({ permissiondelete: permissiondelete }, function (e) {

            $('.deletePermission').attr('disabled', false);

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text: e.msg

              });

              $scope.load();

            } else {

              $.gritter.add({

                title: 'Warning!',

                text: e.msg

              });

            }

          });

        } else {

          $('.deletePermission').attr('disabled', false);

        }

      });

    }

  }

  // remove 

  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to remove ' + data.name + ' ?', function (c) {

      if (c) {

        User.remove({ id: data.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = "#/users";

          }

        });

      }

    });

  }

  // add permission

  $scope.addPermission = function () {

    $('.savePermission').attr('disabled', false);

    $('#add-permission-modal').modal('show');

  }

  $scope.selectall = function () {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.PermissionSelection) {

      $scope.data.PermissionSelection[i].selected = bool;

    }

  }

  $scope.selectalldelete = function () {

    if ($scope.selectAlldelete) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.data.UserPermission) {

      $scope.data.UserPermission[i].selected = bool;

    }

  }

  $scope.savePermission = function () {

    $('.savePermission').attr('disabled', true);

    permissions = [];

    for (i in $scope.data.PermissionSelection) {

      if ($scope.data.PermissionSelection[i].selected) {

        permissions.push({

          user_id: $scope.id,

          permission_id: $scope.data.PermissionSelection[i].id

        });

      }

    }

    if (permissions.length <= 0) {

      $.gritter.add({

        title: 'Warning!',

        text: 'Please select permission to save.',

      });

      $('.savePermission').attr('disabled', false);

    } else {

      $('.savePermission').attr('disabled', true);

      UserPermission.save({ UserPermission: permissions }, function (e) {

        $('.savePermission').attr('disabled', true);

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text: e.msg

          });

          $scope.load();

          $('#add-permission-modal').modal('hide');

        } else {

          $.gritter.add({

            title: 'Warning!',

            text: e.msg

          });

        }

      });

    }

  }

  // remove user

  $scope.removePermission = function (permission) {

    bootbox.confirm('Are you sure you want to delete "' + permission.module + '-' + permission.action + '"?', function (c) {

      if (c) {

        UserPermission.remove({ id: permission.id }, function (e) {

          if (e.ok) {

            $.gritter.add({ title: 'Successful!', text: e.msg });

            $scope.load();

          }

        });

      }

    });

  };

  $scope.filterPermission = function (search) {

    temp = [];

    if (search.module) {

      angular.forEach($scope.permissions_temp, function (value, key) {

        if (value.module == search.module) {

          temp.push(value);

        }

      });

    }

    else if (search.action) {

      angular.forEach($scope.permissions_temp, function (value, key) {

        if (value.action == search.action) {

          temp.push(value);

        }

      });

    }

    $scope.data.PermissionSelection = temp;

  }

});

app.controller('UsersEditController', function ($scope, $routeParams, User, Select) {

  $scope.data = {};

  $scope.bool = [{ id: true, value: 'Yes' }, { id: false, value: 'No' }];

  Select.get({ code: 'user-logs-users-edit' }, function (e) { });

  Select.get({ code: 'offices' }, function (e) {

    $scope.offices = e.data;

  });

  // get session

  Select.get({ code: 'session' }, function (e) {

    $scope.roleId = e.data.roleId;

  });

  // get branches

  Select.get({ code: 'branch' }, function (e) {

    $scope.branches = e.data;

  });

  // get roles

  Select.get({ code: 'roles' }, function (e) {

    $scope.roles = e.data;

  });

  $scope.getEmployee = function (id) {

    if ($scope.roles.length > 0) {

      $.each($scope.roles, function (i, val) {

        if (id == val.id) {

          $scope.role = val.value;

        }

      });

    }

  }



  $scope.searchEmployee = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['code'] = 'search-employees';

    Select.query(options, function (e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      // paginator

      $scope.paginator = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function (employee) {

    $scope.employee = {

      id: employee.id,

      code: employee.code,

      name: employee.code + ' - ' + employee.name + ' - (' + employee.type + ')'

    };

  }

  $scope.employeeData = function (id) {

    $scope.data.User.employeeId = $scope.employee.id;

    $scope.data.User.employee_name = $scope.employee.name;

  }

  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach')

  // load 

  $scope.load = function () {

    User.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

      console.log(e.data);

      $scope.userImage = e.data.User.image;

      $scope.data.User.password = '';

      $scope.confirmPassword = '';

      $scope.role = e.data.Role.name;

      $scope.data.User.employee_name = e.data.Employee.full_name;

    });

  }

  $scope.load();

  $scope.$on("fileSelected", function (event, args) {

    $scope.$apply(function () {

      $scope.data.User.image = args;

      $scope.data.User.image_name = null;

    });

  });

  $scope.update = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if ($scope.data.User.password != $scope.confirmPassword) {

        $.gritter.add({

          title: 'Warning!',

          text: 'Password does not match'

        });

      } else {

        User.update({ id: $scope.id }, $scope.data, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/users';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: e.msg,

            });

          }

        });

      }

    }

  }

});

app.controller('UsersEditProfileController', function ($scope, $routeParams, User, Select) {

  $scope.id = $routeParams.id;
  $scope.data = {};

  $scope.bool = [{ id: true, value: 'Yes' }, { id: false, value: 'No' }];

  Select.get({ code: 'user-logs-users-edit' }, function (e) { });

  Select.get({ code: 'offices' }, function (e) {

    $scope.offices = e.data;

  });

  // get session

  Select.get({ code: 'session' }, function (e) {

    $scope.roleId = e.data.roleId;

  });

  // get branches

  Select.get({ code: 'branch' }, function (e) {

    $scope.branches = e.data;

  });

  // get roles




  $scope.setpasswordRequest = function () {

    $request = {}


    $("#set-passsword-modal").modal('show');
  }

  $scope.setPassword = function (data) {

    $scope.data.User.requestpassword = data.requestpassword;



    User.update({ id: $scope.id }, $scope.data, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Successful!',

          text: 'Request Password has been successfully updated.',

        });

        window.location = '#/news-and-events';

      }

    });


  }


  Select.get({ code: 'roles' }, function (e) {

    $scope.roles = e.data;

  });

  $scope.getEmployee = function (id) {

    if ($scope.roles.length > 0) {

      $.each($scope.roles, function (i, val) {

        if (id == val.id) {

          $scope.role = val.value;

        }

      });

    }

  }

  $scope.searchEmployee = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    options['code'] = 'search-employees';

    Select.query(options, function (e) {

      $scope.employees = e.data.result;

      $scope.employee = {};

      // paginator

      $scope.paginator = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function (employee) {

    $scope.employee = {

      id: employee.id,

      code: employee.code,

      name: employee.code + ' - ' + employee.name + ' - (' + employee.type + ')'

    };

  }

  $scope.employeeData = function (id) {

    $scope.data.User.employeeId = $scope.employee.id;

    $scope.data.User.employee_name = $scope.employee.name;

  }


  $("#form").validationEngine('attach')

  // load 

  $scope.load = function () {

    User.get({ id: $scope.id }, function (e) {

      $scope.data = e.data;

      console.log(e.data);

      $scope.userImage = e.data.User.image;

      $scope.data.User.password = '';

      $scope.confirmPassword = '';

      $scope.role = e.data.Role.name;

      $scope.data.User.employee_name = e.data.Employee.full_name;

    });

  }

  $scope.load();

  $scope.$on("fileSelected", function (event, args) {

    $scope.$apply(function () {

      $scope.data.User.image = args;

      $scope.data.User.image_name = null;

    });

  });

  $scope.update = function () {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      if ($scope.data.User.password != $scope.confirmPassword) {

        $.gritter.add({

          title: 'Warning!',

          text: 'Password does not match'

        });

      } else {

        User.update({ id: $scope.id }, $scope.data, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: 'Profile has been successfully updated.',

            });

            window.location = '#/news-and-events';

          } else {

            $.gritter.add({

              title: 'Warning!',

              text: 'Profile cannot be updated this time.',

            });

          }

        });

      }

    }

  }

}); 