<style>
  .verification-container {
    background: #0B652D;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .verification-panel {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    border-radius: 15px;
    overflow: hidden;
    border: none;
    animation: slideIn 0.5s ease-out;
    max-width: 500px;
    width: 100%;
  }

  @keyframes slideIn {
    from {
      opacity: 0;
      transform: translateY(-20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .verification-panel .panel-heading {
    background: linear-gradient(135deg, #0B652D 0%, #0d7a36 100%);
    border: none;
    padding: 25px;
    text-align: center;
  }

  .verification-panel .panel-title {
    font-size: 22px;
    font-weight: 600;
    margin: 0;
    color: white;
  }

  .verification-panel .panel-body {
    padding: 40px;
    background: #fff;
  }

  .envelope-icon {
    margin: 20px 0;
    animation: bounce 2s infinite;
  }

  @keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
      transform: translateY(0);
    }
    40% {
      transform: translateY(-10px);
    }
    60% {
      transform: translateY(-5px);
    }
  }

  .verification-description {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 30px;
    text-align: center;
  }

  .token-input {
    font-size: 14px !important;
    letter-spacing: 8px !important;
    text-align: center;
    padding: 15px !important;
    border: 2px solid #e0e0e0 !important;
    border-radius: 8px !important;
    transition: all 0.3s ease;
    font-weight: 600;
    color: #0B652D;
  }

  .token-input:focus {
    border-color: #0B652D !important;
    box-shadow: 0 0 0 3px rgba(11, 101, 45, 0.1) !important;
    outline: none;
  }

  .verify-btn {
    background: linear-gradient(135deg, #0B652D 0%, #0d7a36 100%);
    border: none;
    padding: 12px;
    width: 100%;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(11, 101, 45, 0.3);
    color: white;
  }

  .verify-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(11, 101, 45, 0.4);
    background: linear-gradient(135deg, #0d7a36 0%, #0B652D 100%);
    color: white;
  }

  .verify-btn:active {
    transform: translateY(0);
  }

  .resend-section {
    margin-top: 25px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    text-align: center;
  }

  .resend-section p {
    margin-bottom: 10px;
    color: #666;
    font-size: 13px;
  }

  .resend-btn {
    color: #0B652D;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .resend-btn:hover {
    color: #0d7a36;
    text-decoration: none;
  }

  .resend-btn i {
    margin-right: 5px;
    transition: transform 0.3s ease;
  }

  .resend-btn:hover i {
    transform: rotate(180deg);
  }

  .back-btn {
    border-radius: 6px;
    padding: 8px 20px;
    transition: all 0.3s ease;
    color: #666;
  }

  .back-btn:hover {
    background: #f0f0f0;
    transform: translateX(-3px);
    text-decoration: none;
    color: #333;
  }

  .form-group {
    margin-bottom: 25px;
  }

  .control-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
    font-size: 14px;
    text-align: center;
    display: block;
  }

  .alert {
    border-radius: 8px;
    border: none;
    padding: 15px;
    margin-bottom: 20px;
    animation: fadeIn 0.5s ease-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
    }
    to {
      opacity: 1;
    }
  }

  .divider {
    margin: 25px 0;
    border-top: 1px solid #e0e0e0;
  }

  .verify-btn.loading {
    pointer-events: none;
    opacity: 0.7;
    position: relative;
  }

  .verify-btn.loading:after {
    content: "";
    position: absolute;
    width: 16px;
    height: 16px;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    margin: auto;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  @media (max-width: 768px) {
    .verification-container {
      padding: 10px;
    }

    .token-input {
      font-size: 22px !important;
      letter-spacing: 5px !important;
    }

    .verification-panel .panel-body {
      padding: 30px 20px;
    }
  }
</style>

<div class="verification-container">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="verification-panel">
          <div class="panel-heading">
            <h3 class="panel-title">
              <i class="fa fa-shield"></i> Email Verification
            </h3>
          </div>
          <div class="panel-body">
            <?php echo $this->Session->flash(); ?>
            
            <p class="text-center envelope-icon">
              <i class="fa fa-envelope fa-4x" style="color: #0B652D;"></i>
            </p>
            
            <p class="verification-description">
              A <strong>6-digit verification code</strong> has been sent to your email address.
              <br>Please enter it below to continue.
            </p>
            
            <?php echo $this->Form->create('User', array(
              'url' => array('controller' => 'main', 'action' => 'verify'),
              'class' => 'form-horizontal',
              'id' => 'verificationForm'
            )); ?>
            
            <div class="form-group">
              <label class="control-label">Verification Code</label>
              <div class="col-sm-4">
                <?php echo $this->Form->input('token', array(
                  'label' => false,
                  'class' => 'form-control token-input',
                  'placeholder' => '000000',
                  'maxlength' => 6,
                  'autocomplete' => 'off',
                  'required' => true,
                  'type' => 'text',
                  'pattern' => '[0-9]{6}',
                  'id' => 'tokenInput'
                )); ?>
              </div>
            </div>
            
            <div class="form-group">
              <div class="col-sm-12" style="text-align: center;">
                <button type="submit" class="btn btn-primary btn-block verify-btn" id="verifyBtn">
                  <i class="fa fa-check"></i> Verify Code
                </button>
              </div>
            </div>
            
            <?php echo $this->Form->end(); ?>
            
            <div class="resend-section">
              <p>Didn't receive the code?</p>
              <?php echo $this->Html->link(
                '<i class="fa fa-refresh"></i> Resend Code',
                array('controller' => 'main', 'action' => 'resendVerification'),
                array('class' => 'resend-btn', 'escape' => false)
              ); ?>
            </div>
            
            <hr class="divider">
            
            <div class="text-center">
              <?php echo $this->Html->link(
                '<i class="fa fa-arrow-left"></i> Back to Login',
                array('controller' => 'main', 'action' => 'login'),
                array('class' => 'btn btn-default btn-sm back-btn', 'escape' => false)
              ); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Auto-focus on token input
  document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('tokenInput').focus();
    
    // Only allow numbers in token input
    document.getElementById('tokenInput').addEventListener('input', function(e) {
      this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Add loading state on form submit
    document.getElementById('verificationForm').addEventListener('submit', function() {
      var btn = document.getElementById('verifyBtn');
      btn.classList.add('loading');
      btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Verifying...';
    });
  });
</script>