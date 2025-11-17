<div class="device-container">
  <?php foreach($result as $device): ?>
    <div class="device-card">
      <div class="status-dot <?= ($device['status_dot'] == '1') ? 'active' : 'inactive' ?>"></div>
      <h5 class="device-title">
        <?= $device['device'] ?>
      </h5>
      <p class="device-detail"><?= $device['detail'] ?></p>
    </div>
  <?php endforeach; ?>
</div>

<style>
  .device-container {
    display: flex;
    flex-direction: column;   
    align-items: center;     
    gap: 16px;
    padding: 20px;
  }

  .device-card {
    background: #2c2c2c;
    color: #fff;
    padding: 16px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    text-align: center;
    position: relative;
    width: 300px;             
  }

  .status-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 auto 8px auto;
    box-shadow: 0 0 8px rgba(255, 255, 255, 0.5);
  }

  .status-dot.inactive {
    background-color:  #ff0000;
    box-shadow: 0 0 10px rgba(108, 117, 125, 0.7);
  }

  .status-dot.active {
    background-color: #00ff55; 
    box-shadow: 0 0 10px rgba(40,167,69,0.7);
  }

  .device-title {
    margin: 10px 0 5px;
    font-size: 24px;
    font-weight: bold;
  }

  .device-detail {
    font-size: 18px;
    color: #ddd;
  }
</style>
