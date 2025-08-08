<style>
  .plan-card {
    border-radius: 8px;
    color: white;
    padding: 30px 20px;
    margin-bottom: 30px;
  }
  .plan-premium { background-color: #004c6d; }
  .plan-standard { background-color: #c81e4d; }
  .plan-epaper { background-color: #017c61; }
  .subscribe-btn {
    background-color: transparent;
    border: 1px solid white;
    color: white;
    padding: 8px 16px;
    margin-top: 15px;
    border-radius: 4px;
    transition: all 0.3s;
  }
  .subscribe-btn:hover {
    background-color: white;
    color: inherit;
  }
</style>
<div class="text-center mb-4">
  <small class="text-muted">Professional Subscriptions</small>
  <h1 class="fw-bold">Pricing & Plans</h1>
  <p class="mb-4">A flexible pricing model that adapts to your organisation’s needs.</p>
  <div class="btn-group mb-4">
    <button class="btn btn-success">Annual Subscription</button>
    <button class="btn btn-danger">Bi-Annual Subscription</button>
    <button class="btn btn-secondary">Quarterly Subscription</button>
  </div>
  <h3 class="fw-bold mt-3">Annual Plans</h3>
</div>

<div class="row text-center">
  <!-- Premium -->
  <div class="col-md-4">
    <div class="plan-card plan-premium">
      <h2>Premium</h2>
      <h3>₦ 45000</h3>
      <p>then ₦ 45000 every year, Cancel anytime.</p>
      <hr style="border-color: rgba(255,255,255,0.2);">
      <p>Everything in Standard</p>
      <p>Unlimited access to BusinessDay news served by award-winning writers and editors</p>
      <p>Selected businessday insights</p>
      <p>Access to two A-list Businessday events</p>
      <button class="subscribe-btn">Subscribe Now</button>
    </div>
  </div>

  <!-- Standard -->
  <div class="col-md-4">
    <div class="plan-card plan-standard">
      <h2>Standard</h2>
      <h3>₦ 37500</h3>
      <p>then ₦ 37500 every year Cancel anytime</p>
      <hr style="border-color: rgba(255,255,255,0.2);">
      <p>Everything in ePaper</p>
      <p>Access to premium content</p>
      <p>Access to selected businessday events</p>
      <p>Premium customized newsletters</p>
      <button class="subscribe-btn">Subscribe Now</button>
    </div>
  </div>

  <!-- ePaper -->
  <div class="col-md-4">
    <div class="plan-card plan-epaper">
      <h2>ePaper</h2>
      <h3>₦ 25000</h3>
      <p>then ₦ 25000 every year Cancel anytime</p>
      <hr style="border-color: rgba(255,255,255,0.2);">
      <p>eCopy</p>
      <p>Access to premium content</p>
      <p>Market open and close subscriber-only newsletters</p>
      <p>Morning Rundown and Market close</p>
      <button class="subscribe-btn">Subscribe Now</button>
    </div>
  </div>
</div>
