<?php if($currentUser['Role']['code'] == 'employee'){ ?>

	<?php echo $this->element('employee') ?>

<?php }else{ ?>

	<?php echo $this->element('dashboard') ?>

<?php } ?>