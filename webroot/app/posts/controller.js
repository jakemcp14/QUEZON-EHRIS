app.controller('PostController', function($scope, Post,PostCategory,PostSubCategory,PostComment, PostCommentApprove, PostCommentDisapprove) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  // load data

  $scope.loadPost = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Post.query(options, function(e) {

      if (e.ok) {

        $scope.datasPost = e.data;

        $scope.conditionsPrintPost = e.conditionsPrint;

        //pagination

        $scope.paginatorPost = e.paginator;

        $scope.pagesPost = paginator($scope.paginatorPost, 5);

      }

    });

  }

  $scope.loadPostCategory = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PostCategory.query(options, function(e) {

      if (e.ok) {

        $scope.datasPostCategory = e.data;

        $scope.paginatorPostCategory = e.paginator;

        $scope.pagesPostCategory = paginator($scope.paginatorPostCategory, 5);

      }

    });

  }

  $scope.loadPostSubCategory = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PostSubCategory.query(options, function(e) {

      if (e.ok) {

        $scope.datasPostSubCategory = e.data;

        $scope.paginatorPostSubCategory = e.paginator;

        $scope.pagesPostSubCategory = paginator($scope.paginatorPostSubCategory, 5);

      }

    });

  }

  $scope.loadPostCommentsPending = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 0;

    PostComment.query(options, function(e) {

      if (e.ok) {

        $scope.datasPostCommentsPending = e.data;

        $scope.conditionsPrintPostCommentsPending = e.conditionsPrint;

        //pagination

        $scope.paginatorPostCommentsPending = e.paginator;

        $scope.pagesPostCommentsPending = paginator($scope.paginatorPostCommentsPending, 5);

      }

    });

  }

  $scope.loadPostCommentsApproved = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['status'] = 1;

    PostComment.query(options, function(e) {

      if (e.ok) {

        $scope.datasPostCommentsApproved = e.data;

        $scope.conditionsPrintPostCommentsApproved = e.conditionsPrint;

        //pagination

        $scope.paginatorPostCommentsApproved = e.paginator;

        $scope.pagesPostCommentsApproved = paginator($scope.paginatorPostCommentsApproved, 5);

      }

    });

  }

  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

  }

  $scope.load = function(options){

    $scope.loadPost(options);

    $scope.loadPostCategory(options);

    $scope.loadPostSubCategory(options);

    $scope.loadPostCommentsPending(options);

    $scope.loadPostCommentsApproved(options);

  }

  $scope.load();

  $scope.searchy = function(search) {
    
    search = typeof search !== 'undefined' ?  search : '';

    $scope.searchTxts = search;

    if (search.length > 0){

      $scope.load({

        search    : search,

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });

    }else{

      $scope.load({

        date      : $scope.dateToday,

        startDate : $scope.startDate,

        endDate   : $scope.endDate

      });
    
    }
  
  }

  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({format: 'mm/dd/yyyy'});

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {
  
    $scope.filter = false;
   
    $scope.advanceSearch = true;
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    if (search.filterBy == 'today') {
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');
  
    }else if (search.filterBy == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') { 
    
      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');
    
    }

    $scope.load({

      date : $scope.dateToday,

      startDate : $scope.startDate,

      endDate : $scope.endDate

    });

    $('#advance-search-modal').modal('hide');
  
  } 

  $scope.printPost = function(){

    date = "";
    
    if ($scope.conditionsPrintPost !== '') {
    

      printTable(base + 'print/posts?print=1' + $scope.conditionsPrintPost);

    }else{

      printTable(base + 'print/posts?print=1');

    }

  }

  $scope.printPostCommentPending = function(){

    date = "";
    
    if ($scope.conditionsPrintPostCommentsPending !== '') {
    
      printTable(base + 'print/post_comments?print=1' + $scope.conditionsPrintPostCommentsPending);

    }else{

      printTable(base + 'print/post_comments?print=1');

    }

  }

  $scope.printPostCommentsApproved = function(){

    date = "";
    
    if ($scope.conditionsPrintPostCommentsApproved !== '') {
    
      printTable(base + 'print/post_comments?print=1' + $scope.conditionsPrintPostCommentsApproved);

    }else{

      printTable(base + 'print/post_comments?print=1');

    }

  }

  // remove 

  $scope.removePost = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.title +' ?', function(c) {

      if (c) {

        Post.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

  // remove 

  $scope.removePostCategory = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.CategoryName +' ?', function(c) {

      if (c) {

        PostCategory.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

  // remove 

  $scope.removePostSubCategory = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.CategoryName +' ?', function(c) {

      if (c) {

        PostSubCategory.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

  $scope.removePostComment = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.name +' ?', function(c) {

      if (c) {

        PostComment.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  } 

  $scope.approve = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.name + '?', function(e){

      if(e) {

        PostCommentApprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Comment has been approved.'

            });

          }

          $scope.load();

        });

      }

    });

  }

  $scope.disapprove = function(data){

    bootbox.confirm('Are you sure you want to approve application ' +  data.name + '?', function(e){

      if(e) {

        PostCommentDisapprove.get({id:data.id}, function(e){

          if(e.ok){

            $scope.load();

            $.gritter.add({

              title: 'Successful!',

              text: 'Comment has been approved.'

            });

          }

          $scope.load();

        });

      }

    });

  }
  
});

app.controller('PostAddController', function($scope, Post, Select) {

  $('#form').validationEngine('attach');

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Post : {},

  };

  Select.get({ code: 'tbl-categories' },function(e) {

    $scope.categories = e.data;

  });

  $scope.$on("fileSelected", function(event, args) {

    $scope.$apply(function() {

      $scope.data.Post.image = args;

    });

  });

  $scope.filterCategory = function(id){

    if(id !== undefined && id !== null && id !== ''){

      Select.get({ code: 'tbl-sub-categories',CategoryId : id },function(e) {

        $scope.subcategories = e.data;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      var value = $('#summernote').val();
      
      $scope.data.Post.PostDetails = value;

      $('#save').attr('disabled', true);

      Post.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/posts';

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }

});

app.controller('PostViewController', function($scope, Post, $routeParams) {

  $scope.data = {};

  $scope.id = $routeParams.id;

  // load 

  $scope.load = function() {

    Post.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.PostTitle +' ?', function(c) {

      if (c) {

        Post.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/posts";

          }

        });

      }

    });

  } 

});

app.controller('PostEditController', function($scope, Post, $routeParams, Select) {
  
  $('#form').validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Post : {

      date : $scope.today

    },

    PostSub : []

  };


  // load 

  $scope.load = function() {

    Post.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $('#summernote').summernote('code', $scope.data.Post.PostDetails);

      Select.get({ code: 'tbl-sub-categories',CategoryId : $scope.data.Post.CategoryId },function(e) {

        $scope.subcategories = e.data;

      });

    });

  }

  $scope.load();

  Select.get({ code: 'tbl-categories' },function(e) {

    $scope.categories = e.data;

  });

  $scope.$on("fileSelected", function(event, args) {

    $scope.$apply(function() {

      $scope.data.Post.image = args;

    });

  });

  $scope.filterCategory = function(id){

    if(id !== undefined && id !== null && id !== ''){

      Select.get({ code: 'tbl-sub-categories',CategoryId : id },function(e) {

        $scope.subcategories = e.data;

      });

    }

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $('#save').attr('disabled', true);

      var value = $('#summernote').val();
      
      $scope.data.Post.PostDetails = value;

      Post.update({ id : $scope.id }, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/posts';

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }

}); 
