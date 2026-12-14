<style>
  .choice-container {
    background: linear-gradient(135deg, #0B652D 0%, #182923ff 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px 0;
  }

  .choice-panel {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    border-radius: 10px;
    overflow: hidden;
    border: none;
    animation: slideIn 0.5s ease-out;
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

  .choice-panel .panel-heading {
    background: linear-gradient(135deg, #0B652D 0%, #182923ff 100%);
    border: none;
    padding: 20px;
  }

  .choice-panel .panel-title {
    font-size: 20px;
    font-weight: 600;
    margin: 0;
    color:#ffffff;

  }

  .choice-panel .panel-body {
    padding: 40px 30px;
    background: #fff;
  }

  .choice-title {
    text-align: center;
    margin-bottom: 30px;
  }

  .choice-title h4 {
    color: #333;
    font-weight: 600;
    margin-bottom: 10px;
  }

  .choice-title p {
    color: #666;
    font-size: 14px;
  }

  .verification-option {
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
  }

  .verification-option:hover {
    border-color: #667eea;
    background: #f8f9ff;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
  }

  .verification-option.selected {
    border-color: #667eea;
    background: #f8f9ff;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
  }

  .verification-option input[type="radio"] {
    position: absolute;
    opacity: 0;
  }

  .option-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0B652D 0%, #182923ff 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 24px;
    color: white;
  }

  .option-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    text-align: center;
  }

  .option-description {
    font-size: 13px;
    color: #666;
    text-align: center;
    margin-bottom: 10px;
  }

  .masked-info {
    background: #f0f0f0;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
    font-family: monospace;
    color: #333;
    font-weight: 600;
  }

  .continue-btn {
    background: linear-gradient(135deg, #0B652D 0%, #182923ff 100%);
    border: none;
    padding: 14px;
    color:#ffffff;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    margin-top: 20px;
  }

  .continue-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    background: linear-gradient(135deg, #0B652D 0%, #182923ff 100%);
  }

  .continue-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
  }

  .back-link {
    text-align: center;
    margin-top: 20px;
  }

  .check-mark {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #667eea;
    color: white;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 16px;
  }

  .verification-option.selected .check-mark {
    display: flex;
  }

  @media (max-width: 768px) {
    .choice-panel .panel-body {
      padding: 30px 20px;
    }

    .verification-option {
      padding: 20px;
    }
  }
</style>

<div class="choice-container">
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
        <div class="panel panel-primary choice-panel">
          <div class="panel-heading">
            <h3 class="panel-title">
              <i class="fa fa-shield"></i> Security Verification
            </h3>
          </div>
          <div class="panel-body">
            <?php echo $this->Session->flash(); ?>
            
            <div class="choice-title">
              <h4>Choose Verification Method</h4>
              <p>Select how you'd like to receive your verification code</p>
            </div>
            
            <?php echo $this->Form->create('User', array(
              'url' => array('controller' => 'main', 'action' => 'verificationChoice'),
              'id' => 'choiceForm'
            )); ?>
            
            <div class="verification-option" data-method="email">
              <?php echo $this->Form->radio('method', array(
                'email' => ''
              ), array(
                'legend' => false,
                'value' => 'email'
              )); ?>
              <div class="check-mark">
                <i class="fa fa-check"></i>
              </div>
              <div class="option-icon">
                <i class="fa fa-envelope"></i>
              </div>
              <div class="option-title">Email Verification</div>
              <div class="option-description">
                We'll send a 6-digit code to your email
              </div>
              <div class="masked-info">
                <?php echo h($maskedEmail); ?>
              </div>
            </div>
            
            <div class="verification-option" data-method="sms">
              <?php echo $this->Form->radio('method', array(
                'sms' => ''
              ), array(
                'legend' => false,
                'value' => 'sms'
              )); ?>
              <div class="check-mark">
                <i class="fa fa-check"></i>
              </div>
              <div class="option-icon">
                <i class="fa fa-mobile"></i>
              </div>
              <div class="option-title">SMS Verification</div>
              <div class="option-description">
                We'll send a 6-digit code to your mobile number
              </div>
              <div class="masked-info">
                <?php echo h($maskedMobile); ?>
              </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block continue-btn" id="continueBtn" disabled>
              <i class="fa fa-arrow-right"></i> Continue
            </button>
            
            <?php echo $this->Form->end(); ?>
            
            <div class="back-link">
              <?php echo $this->Html->link(
                '<i class="fa fa-arrow-left"></i> Back to Login',
                array('controller' => 'main', 'action' => 'login'),
                array('class' => 'btn btn-link', 'escape' => false)
              ); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const options = document.querySelectorAll('.verification-option');
    const continueBtn = document.getElementById('continueBtn');
    const form = document.getElementById('choiceForm');
    
    options.forEach(option => {
      option.addEventListener('click', function() {
        // Remove selected class from all options
        options.forEach(opt => opt.classList.remove('selected'));
        
        // Add selected class to clicked option
        this.classList.add('selected');
        
        // Check the radio button
        const radio = this.querySelector('input[type="radio"]');
        radio.checked = true;
        
        // Enable continue button
        continueBtn.disabled = false;
      });
    });
    
    // Add loading state on submit
    form.addEventListener('submit', function() {
      continueBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending...';
      continueBtn.disabled = true;
    });
  });
</script>