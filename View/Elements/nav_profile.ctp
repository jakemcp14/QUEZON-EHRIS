<div class="enterprise-nav-profile">
  <div class="enterprise-nav-profile-user">
    <div class="enterprise-nav-profile-avatar">
      <?php if (empty($currentUser['User']['image'])): ?>
        <img src="<?php echo $this->base ?>/assets/img/user-male.jpg" alt="User profile">
      <?php else: ?>
        <img src="<?php echo $this->base ?>/uploads/users/<?php echo h($currentUser['User']['id']) ?>/<?php echo h($currentUser['User']['image']) ?>" alt="User profile">
      <?php endif ?>
    </div>
    <div class="enterprise-nav-profile-details">
      <strong><?php echo h(ucwords(strtolower(trim($currentUser['User']['first_name'] . ' ' . $currentUser['User']['last_name'])))) ?></strong>
      <span><?php echo h(ucwords(strtolower($currentUser['Role']['name']))) ?></span>
    </div>
  </div>
  <div class="enterprise-nav-profile-actions" id="enterprise-nav-profile-actions">
    <a class="enterprise-nav-profile-logout" href="<?php echo Router::url(array('controller' => 'main', 'action' => 'logout')) ?>">
      <i class="fa fa-sign-out"></i>
      <span>Sign out</span>
    </a>
  </div>
</div>
