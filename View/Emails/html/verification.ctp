<?php include 'variable.php'; ?>
<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
  <div style="background-color: #337ab7; color: white; padding: 20px; text-align: center;">
    <img src="<?php echo $base_url; ?>/assets/img/quezonlogo.png" alt="Quezon logo" style="width: 100px; height: auto; margin-bottom: 10px;">
    <h2>Email Verification</h2>
  </div>
  
  <div style="padding: 30px; background-color: #f9f9f9;">
    <h3>Hello <?php echo h($name); ?>,</h3>
    <p>Welcome! This is your first time logging in to EHRMIS.</p>
    <p>Please use the verification code below to complete your login:</p>
    
    <div style="background-color: white; border: 2px solid #337ab7; padding: 20px; text-align: center; margin: 20px 0;">
      <div style="font-size: 32px; font-weight: bold; letter-spacing: 10px; color: #337ab7;">
        <?php echo h($token); ?>
      </div>
    </div>
    
    <p><strong>This code is valid for 30 minutes.</strong></p>
    <p>If you didn't attempt to log in, please ignore this email or contact your system administrator.</p>
  </div>
  
  <div style="text-align: center; padding: 20px; color: #666; font-size: 12px; background-color: #f0f0f0;">
    <p>This is an automated message from EHRMIS. Please do not reply to this email.</p>
  </div>
</div>