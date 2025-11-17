
<?php  $this->load->view('auth/management_view') ?>

<div id="device-container"></div>

<script>
function fetchDevices() {
  fetch("<?= base_url('auth/management/getDevice') ?>")
    .then(res => res.json())
    .then(devices => {
      let html = "";
      devices.sort((a, b) => b.status - a.status); 
      
      devices.forEach(d => {
        html += `<div class="device ${d.status == 1 ? 'active' : 'inactive'}">
                  ${d.name} - ${d.status == 1 ? "Active" : "Inactive"}
                </div>`;
      });

      document.getElementById("device-container").innerHTML = html;
    })
    .catch(err => console.error(err))
    .finally(() => {
      setTimeout(fetchDevices, 5000);
    });
}

fetchDevices();
</script>

