<script type="text/javascript">
  
  function myFunction(){

    urls = (window.location.href.replace(window.location.origin,""));

    tmp_url = urls.substr(0,(urls.indexOf("/", 3) > 0 ? urls.indexOf("/", 3) : urls.length));

    var link = tmp_url.replace(/[`~!@#$%^&*()_|+\=?;:'",.<>\{\}\[\]\\\/]/gi, '');

    if(link != 'publication-vacant-positions-register' && link != 'publication-vacant-position'){

      window.location.href = "#/profile";

    }

  }

</script>

<script type="text/javascript">

  myFunction();

</script>

<div class="header">
  <div class="col-md-3">
    <div class="header-sub-wrapper">
      <a href="<?php echo Router::url(array('controller'=>'main', 'action'=>'index')) ?>" class="logo-link">
                <div id="logo"><img src="<?php echo $this->base ?>/assets/img/milagros.png" width="100" height="100"></div>
        <!-- <div id="title">Human Resource Management Information System</div>  -->
        <div id="title">Human Resource Information System</div> 
      </a>
    </div>
  </div>

  <div class="col-md-9">
    <div class="header-sub-wrapper-2">
      <div class="navbar navbar-default" role="navigation">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
        </div>
        <div class="navbar-collapse collapse">
          <ul class="nav navbar-nav navbar-right">
       
            <li>
              <a href="#/profile">
                <div class="menu-icon">
                  <i class="fa fa-user"></i>
                </div>
                <div> Profile </div>
              </a>
            </li>

            <li>
              <a href="#/publication-vacant-positions-register">
                <div class="menu-icon">
                  <i class="fa fa-archive"></i>
                </div>
                <div> Publication of Vacant Position </div>
              </a>
            </li>
        
          </ul>
        </div>
      </div>
    </div>
  </div>
  <?php echo $this->element('nav_profile') ?>
  <div class="clearfix"></div>
</div>

<style type="text/css">
  a {
    text-decoration: none;
  }

  li:hover,
  li:focus-within {
    cursor: pointer;
  }

  li:focus-within a {
    outline: none;
  }

  ul li ul {
    visibility: hidden;
    opacity: 0;
    min-width: 5rem;
    position: absolute;
    /*transition: all 0.5s ease;*/
    margin-top: 1rem;
    left: 0;
    display: none;
  }

  ul li ul li {
    clear: both;
    width: 100%;
  }

  ul li ul.dropdown-menu.closed { display: none; }
  ul li ul.dropdown-menu.open { 
    display: block; 
  }
  ul li ul.dropdown li{
    display: block;
  }
 
</style>

