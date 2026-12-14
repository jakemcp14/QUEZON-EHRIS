<div class="row">
  <div class="col-md-8">
    <div class="card mb-4">
      <div class="card-body">
        <h2 class="card-title">{{ data.Tblpost.PostTitle }}</h2>
        <p>
          <b> Category : </b> <a href="#/news-and-events/view/{{ data.id }}">{{ data.Tblcategories.CategoryName }}</a> 
          <b> Sub Category : </b> {{ data.Tblsubcategories.Subcategory }}
          <b> Posted on : </b> {{ data.Tblpost.PostingDate }}
        </p>
        <hr/>
        <img class="img-fluid rounded" style="margin-bottom: 10px" src="{{ data.Tblpost.imageSrc }}" alt="{{ data.Tblpost.PostTitle }}">
        <p class="card-text" ng-bind-html="data.Tblpost.PostDetails | trustAsHtml"></p>
      </div>
      <div class="card-footer text-muted"></div>
    </div>
  </div>
  <div class="col-md-8" ng-show = "datas.length <= 0">
    <?php echo 'No record found'; ?>
  </div>
  <div class="col-md-4">
    <div class="card my-4">
      <h4 class="card-header">Recent News</h4>
      <div class="card-body">
        <ul class="mb-0">
          <li ng-repeat = "rec in recent">
            <a href="#/news-and-events/view/{{ rec.pid }}">{{ rec.posttitle }}</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
<!---Comment Section --->

  

<div class="row" style="margin-top: -8%">
  <div class="col-md-8">
    <div class="card my-4">
      <h4 class="card-header"> Leave a Comment : </h4>
      <div class="card-body">
        <form id="form">
          <div class="form-group">
            <input type="text" ng-model = "data.Comment.name" class="form-control" placeholder="Enter your fullname" data-validation-engine="validate[required]">
          </div>
          <div class="form-group">
            <input type="text" ng-model = "data.Comment.email" class="form-control" placeholder="Enter your Valid email" data-validation-engine="validate[required]">
          </div>
          <div class="form-group">
            <textarea class="form-control" ng-model = "data.Comment.comment" rows="3" placeholder="Comment" data-validation-engine="validate[required]"></textarea>
          </div>
        </form>
        <button type="submit" class="btn btn-primary" id = "save" ng-click="save()"> Submit </button>
      </div>
    </div>
    <!---Comment Display Section --->

    <div class="media mb-4" ng-repeat="cmt in data.Tblcomments">
      <img ng-if="cmt.commentCount < 6" class="d-flex mr-3 rounded-circle" src="<?php echo $this->base ?>/assets/img/usericon.png" alt="">
      <div class="media-body">
        <h4 ng-if="cmt.commentCount < 6" class="mt-0">{{ cmt.name }}<br/>
          <span ng-if="cmt.commentCount < 6" style="font-size:11px;"><b> at {{ cmt.postingDate }}</b></span>
        </h4>
        <span ng-if="cmt.commentCount < 6">{{ cmt.comment }} </span>  

          
          <div id="accordion1" ng-if="cmt.commentCount > 5">
            <div>
              <div id="personal_information" class="collapse">
                <div ng-repeat="cmt in data.Tblcomments">
                  <img ng-if="cmt.commentCount > 5" style="float: left;" class="d-flex mr-3 rounded-circle" src="<?php echo $this->base ?>/assets/img/usericon.png" alt="">
                  <div class="media-body">
                    <h4 ng-if="cmt.commentCount > 5" class="mt-0">{{ cmt.name }}<br/>
                      <span ng-if="cmt.commentCount > 5" style="font-size:11px;"><b> at {{ cmt.postingDate }}</b></span>
                    </h4>
                    <span ng-if="cmt.commentCount > 5">{{ cmt.comment }} </span>  
                  </div>  
                </div>
              </div>
            </div>
          </div>
  
      </div>
    </div>

    <div id="accordion1" ng-if="commentCount > 5">
      <div style="cursor: pointer" data-toggle="collapse" data-parent="#accordion1" data-target="#personal_information">
        <div onclick="myFunction()">
          <h5 id="label" style="text-decoration: underline;">
            View more...
          </h5>
        </div>
      </div>
    </div>
    <br><br>
  </div>
</div>

<script type="text/javascript">

  function myFunction(){

    if(document.getElementById("label").innerHTML == 'View less...'){

      document.getElementById("label").innerHTML = 'View more...';

    }else{

      document.getElementById("label").innerHTML = 'View less...'; 

    }

  }

</script>