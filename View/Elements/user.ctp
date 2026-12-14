<?php
// Helper function to properly format position/office title
function formatPosition($text) {
    // Convert to lowercase first
    $text = strtolower($text);
    // Capitalize first letter of each word
    $text = ucwords($text);
    // Fix word after opening parenthesis
    $text = preg_replace_callback('/\(\s*([a-z])/', function($m) {
        return '(' . strtoupper($m[1]);
    }, $text);
    // Fix roman numerals (ordered longest first to avoid partial matches)
    $text = preg_replace_callback('/\b(xiii|xii|xi|viii|vii|vi|iv|iii|ii|ix|x|i)\b/i', function($m) {
        return strtoupper($m[0]);
    }, $text);
    return $text;
}
?>

<?php if($currentUser['Role']['code'] == 'employee'){ ?>

  <div class="user-info">
    <div class="list-group">
      <a href="#news-and-events" class="list-group-item active"> HOME </a>
    <!--   <a href="#" class="list-group-item uppercase"><?php echo date('F d, Y') ?></a> -->
      <a class="list-group-item">
        <div class="user-image">
          <?php if (is_null($currentUser['User']['image'])) { ?>
          <img height="200" width="200" src="<?php echo $this->base ?>/assets/img/user-male.jpg" class="img-circle img-responsive">
          <?php } else { ?>
          <img height="200" width="200" src="<?php echo $this->base . '/uploads/users/'.$currentUser['User']['id'].'/'.$currentUser['User']['image']; ?>" class="img-circle img-responsive">
          <?php  }?>
        </div>
      </a>
      <a class="list-group-item">
        <h2><?php echo ucwords(strtolower($currentUser['User']['first_name'])) . ' ' . ucwords(strtolower($currentUser['User']['last_name'])) ?></h2>
        <h4><?php echo formatPosition($currentUser['Employee']['position']) ?><br></h4>
        <h4><?php echo formatPosition($currentUser['Employee']['office']) ?><br></h4>
        <h4><?php echo fdate($currentUser['Employee']['birthdate'],'F d, Y') ?><br></h4>
        <h4><?php echo $currentUser['Employee']['contact_no'] ?><br></h4>
        <h4><?php echo $currentUser['Employee']['email'] ?><br></h4>
      </a>

      <?php if($currentUser['Employee']['employmentStatusId'] != 6 && $currentUser['Employee']['employmentStatusId'] != 11 ){  ?>
        <a class="list-group-item">

          <strong><h4><u>Leave Credit Balance</u></h4><br></strong>
          <p style="text-align: left; margin-left: 50px">Sick Leave - <?php echo fnumber($currentUser['Employee']['sl'],3) ?></p>
          <p style="text-align: left; margin-left: 50px">Vacation Leave - <?php echo fnumber($currentUser['Employee']['vl'],3) ?></p>
          <p style="text-align: left; margin-left: 50px">Special Leave Program - <?php echo fnumber($currentUser['Employee']['spl'] ?? 0, 3) ?></p>

        </a>
      <?php } ?>
    </div>
    <div class="sign-out">
      <!-- <div class="col-md-6">
        <a href="<?php echo Router::url(array('controller'=>'main', 'action'=>'lock')) ?>" class="logout">
          <i class="fa fa-lock"></i> LOCK ACCOUNT
        </a>
      </div> -->
      <div class="col-md-6">
        <a href="<?php echo Router::url(array('controller'=>'main', 'action'=>'logout')) ?>" class="logout">
          <i class="fa fa-sign-out"></i> SIGN OUT
        </a>
      </div>
      <div class="clearfix"></div>
    </div>
    <!-- <div id="time"><?php echo date('F-d-Y h:i A')?></div> -->
  </div>


<?php }else{ ?>

  <div class="user-info">
    <div class="list-group">
      <a href="#" class="list-group-item active">HOME </a>
      <a href="#" class="list-group-item uppercase"><?php echo date('F d, Y') ?></a>
      <a href="#" class="list-group-item"><?php echo ucwords(strtolower($currentUser['User']['first_name'])) . ' ' . ucwords(strtolower($currentUser['User']['last_name'])) ?> </a>
      <a class="list-group-item">
        <div class="user-image">
          <?php if (is_null($currentUser['User']['image'])) { ?>
          <img height="200" width="200" src="<?php echo $this->base ?>/assets/img/user-male.jpg" class="img-circle img-responsive">
          <?php } else { ?>
          <img height="200" width="200" src="<?php echo $this->base . '/uploads/users/'.$currentUser['User']['id'].'/'.$currentUser['User']['image']; ?>" class="img-circle img-responsive">
          <?php  }?>
        </div>
      </a>
      <a href="javascript:void(0)" class="list-group-item">Date Created: <?php echo date('F, d Y h:i A', strtotime($this->Session->read('Auth.User.modified'))) ?></a>
    </div>
    <div class="sign-out">
      <!-- <div class="col-md-6">
        <a href="<?php echo Router::url(array('controller'=>'main', 'action'=>'lock')) ?>" class="logout">
          <i class="fa fa-lock"></i> LOCK ACCOUNT
        </a>
      </div> -->
      <div class="col-md-6">
        <a href="<?php echo Router::url(array('controller'=>'main', 'action'=>'logout')) ?>" class="logout">
          <i class="fa fa-sign-out"></i> SIGN OUT
        </a>
      </div>
      <div class="clearfix"></div>
    </div>
    <!-- <div id="time"><?php echo date('F-d-Y h:i A')?></div> -->
  </div>

<?php } ?>