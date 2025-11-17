<?php $this->load->view("sidebar") ?>

<!-- /top navigation -->
<div style="height:80px">


<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>Dashboard</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="iconly-Home icli svg-color"></i></a>
                    </li>
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active"><a href="<?= base_url('auth/Dashboard') ?>">Dashboard</a></li>
                </ol>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("auth/dashboard_view") ?>

<div class="clearfix"></div>
<!-- footer content -->
<?php $this->load->view("footer") ?>
<!-- /footer content -->

<script> src="<?= base_url(); ?>assets/js/datatable/datatable-extension/custom.js?v=1"></script>

<script>
async function loadAndRenderChart(withAnimation = true) {
  try {
    const url = `<?= base_url("auth/dashboard/get_realtime_dashboard") ?>`;
    const res = await fetch(url);
    const json = await res.json();

    const rawData = json.daily_device_activity;
    if (!rawData || !rawData.length) return;

    const map = {};
    const devices = new Set();
    const allDates = new Set();

    rawData.forEach(({ date, device_name, tower_name, total_masuk }) => {
      const label = `${device_name} Tower ${tower_name}`;
      devices.add(label);
      allDates.add(date);
      map[label] = map[label] || {};
      map[label][date] = parseInt(total_masuk) || 0;
    });

    const sortedDates = Array.from(allDates).sort();
    const chartSeries = [];
    const summaryList = [];

    const seriesColors = [
      AdmiroAdminConfig.secondary,
      AdmiroAdminConfig.primary,
      "#00B8D9", "#36B37E", "#FF5630", "#6554C0", "#F4C542", "#B554A6"
    ];

    Array.from(devices).forEach((label, index) => {
      const data = sortedDates.map(date => map[label][date] ?? 0);
      const last = data[data.length - 1] ?? 0;
      const prev = data[data.length - 2] ?? 0;
      const diff = last - prev;
      const percentage = prev !== 0 ? ((diff / prev) * 100).toFixed(1) : (last > 0 ? 100 : 0);
      const up = diff > 0;

      const trendClass = up ? 'font-success' : 'font-danger';
      const trendIcon = up ? 'fa-chevron-up' : 'fa-chevron-down';
      const color = seriesColors[index % seriesColors.length];

      chartSeries.push({
        name: label,
        data: data
      });

      summaryList.push(`
        <li class="statistic-icon me-3 mb-2 custom-legend" data-series="${label}" style="min-width:200px; cursor:pointer;">
          <div>
            <div class="statistic-content d-flex align-items-center">
              <span class="legend-dot" style="background-color:${color}; margin-right:6px;"></span> ${label}
            </div>
            <div class="statistic-num text-end ${trendClass} d-flex align-items-center">
              <h5 class="mb-0">${last.toLocaleString()}</h5>
              <div class="ms-2 d-flex align-items-center">
                <span>${Math.abs(percentage)}%</span>
                <i class="fa-solid ${trendIcon} ms-1"></i>
              </div>
            </div>
          </div>
        </li>
      `);
    });
    const statListEl = document.getElementById("chart-statistics-list");
    statListEl.innerHTML = summaryList.join("");

    const options = {
      series: chartSeries,
      chart: {
        type: "line",
        height: 367,
        animations: { enabled: withAnimation },
        toolbar: { show: false },
        parentHeightOffset: 0
      },
      stroke: {
        curve: "smooth",
        width: 4
      },
      colors: seriesColors,
      dataLabels: { enabled: false },
      markers: {
        size: 4,
        strokeWidth: 2,
        hover: { size: 7 }
      },
      grid: {
        strokeDashArray: 0,
        padding: { top: 30, right: 50, bottom: 20 },
        xaxis: { lines: { show: true } }
      },
      xaxis: {
        type: "category",
        categories: sortedDates,
        labels: {
          style: {
            fontSize: '14px',
            fontWeight: 500,
            colors: "#AAA3A0"
          }
        },
        axisBorder: { show: true }
      },
      yaxis: {
        labels: {
          style: {
            fontSize: '14px',
            fontWeight: 500,
            colors: "#AAA3A0"
          }
        }
      },
      tooltip: {
        shared: false,
        intersect: true,
        custom: function({ series, seriesIndex, dataPointIndex, w }) {
          const category = w.globals.categoryLabels[dataPointIndex];
          const items = w.config.series.map((s, i) => {
            const value = s.data[dataPointIndex];
            return `<div><span style="color:${w.globals.colors[i]};">●</span> ${s.name}: <b>${value}</b></div>`;
          }).join("");
          return `<div style="padding:5px 10px;"><strong>${category}</strong>${items}</div>`;
        }
      },
      legend: { show: true }
    };

    const chartEl = document.querySelector("#chart-school-performance");
    chartEl.innerHTML = "";
    const ChartEl = new ApexCharts(chartEl, options);
    await ChartEl.render();
    document.querySelectorAll(".custom-legend").forEach(el => {
      el.addEventListener("click", () => {
        const seriesName = el.getAttribute("data-series");
        ChartEl.toggleSeries(seriesName);
        el.classList.toggle("disabled");
      });
    });

  } catch (err) {
    console.error("Gagal render chart:", err);
  } finally {
    setTimeout(() => loadAndRenderChart(false), 5000);
  }
}

loadAndRenderChart(true);		

//visitor-chart

AdmiroAdminConfig.success = '#28a745'; 
AdmiroAdminConfig.danger  = '#dc3545'; 

const seriesColors = [
  AdmiroAdminConfig.primary,   
  AdmiroAdminConfig.secondary, 
  AdmiroAdminConfig.success,   
  AdmiroAdminConfig.danger     
];

const chartOptions = (colors) => ({
  series: [
    { name: "Device Access", data: [20, 60, 50, 70, 40, 80, 35] },
    { name: "Card Access", data: [80, 40, 50, 30, 60, 20, 65] },
  ],
  chart: {
    type: "bar",
    height: 110,
    stacked: true,
    stackType: "100%",
    toolbar: { show: false },
    animations: { enabled: false }
  },
  plotOptions: {
    bar: { horizontal: false, columnWidth: "40px", borderRadius: 0 }
  },
  grid: { show: false },
  dataLabels: { enabled: false },
  legend: { show: false },
  colors: colors,
  xaxis: {
    categories: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
    labels: { show: false },
    axisBorder: { show: false },
    axisTicks: { show: false }
  },
  yaxis: { labels: { show: false } },
  tooltip: {
    custom: function({ series, dataPointIndex }) {
      const days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
      const deviceAccess = series[0][dataPointIndex];
      const cardAccess = series[1][dataPointIndex];
      const total = deviceAccess + cardAccess;

      return `
        <div style="background: #333; color: white; padding: 10px; border-radius: 5px; font-size: 12px;">
          <div style="font-weight: bold; margin-bottom: 5px;">${days[dataPointIndex]}</div>
          <div>Device: ${deviceAccess} akses</div>
          <div>Kartu: ${cardAccess} akses</div>
          <div style="border-top: 1px solid #666; margin-top: 5px; padding-top: 5px;">
            <strong>Total: ${total} akses</strong>
          </div>
        </div>
      `;
    }
  }
});

const chartIds = [
  { id: "chart-tenant", colors: [AdmiroAdminConfig.secondary, "#faded1"] },
  { id: "chart-card", colors: [AdmiroAdminConfig.secondary, "#faded1"] },
  { id: "chart-device", colors: [AdmiroAdminConfig.secondary, "#faded1"] },
  { id: "chart-masuk", colors: [AdmiroAdminConfig.success, "#d4fcd7"] },
  { id: "chart-gagal", colors: [AdmiroAdminConfig.danger, "#fcdcdc"] }
];

let charts = {};

function generateWeeklyAccessData(totalAccess) {
  const days = 7;
  const deviceData = [];
  const cardData = [];

  for (let i = 0; i < days; i++) {
    const baseDaily = Math.floor(totalAccess * (0.8 + Math.random() * 0.4));
    const dailyAccess = Math.max(1, baseDaily + Math.floor(Math.random() * 20) - 10);
    const deviceAccess = Math.floor(dailyAccess * (0.55 + Math.random() * 0.2));
    const cardAccess = dailyAccess - deviceAccess;

    deviceData.push(Math.max(0, deviceAccess));
    cardData.push(Math.max(0, cardAccess));
  }
  return { deviceAccess: deviceData, cardAccess: cardData };
}

function initializeCharts() {
  chartIds.forEach(({ id, colors }) => {
    const el = document.querySelector(`#${id}`);
    if (el) {
      if (charts[id]) charts[id].destroy();
      charts[id] = new ApexCharts(el, chartOptions(colors));
      charts[id].render();
    }
  });
}

function getPercent(value) {
  const max = 1000;
  return Math.round((value / max) * 100);
}

function updateChartData(stats) {
  Object.keys(charts).forEach(chartId => {
    const type = chartId.replace('chart-', '');
    if (stats[type] !== undefined) {
      const weekly = generateWeeklyAccessData(stats[type]);
      charts[chartId].updateSeries([
        { name: "Device Access", data: weekly.deviceAccess },
        { name: "Card Access", data: weekly.cardAccess }
      ]);
    }
  });
}

function updateRealtimeData() {
  fetch(`<?= base_url("auth/dashboard/get_realtime_dashboard") ?>`)
    .then(res => res.json())
    .then(data => {
      const stats = {
        tenant: data.tenant_count || 0,
        card: data.card_count || 0,
        device: data.device_count || 0,
        masuk: data.today_success || 0,
        gagal: data.today_failed || 0
      };

      Object.entries(stats).forEach(([key, value]) => {
        const countEl = document.getElementById(`${key}-count`);
        if (countEl) countEl.textContent = value;
        const badgeEl = document.getElementById(`${key}-badge`);
        if (badgeEl) badgeEl.textContent = getPercent(value) + '%';
      });

      updateChartData(stats);
    })
    .catch(() => {
      ['tenant', 'card', 'device', 'masuk', 'gagal'].forEach(type => {
        const countEl = document.getElementById(`${type}-count`);
        const badgeEl = document.getElementById(`${type}-badge`);
        if (countEl) countEl.textContent = '-';
        if (badgeEl) badgeEl.textContent = '-%';
      });
    })
    .finally(() => {

      setTimeout(updateRealtimeData, 5000);
    });
}

document.addEventListener('DOMContentLoaded', function() {
  initializeCharts();
  updateRealtimeData();

  const refreshBtn = document.querySelector('.refresh-btn, #refreshBtn');
  if (refreshBtn) {
    refreshBtn.addEventListener('click', updateRealtimeData);
  }
});


//radial chart
document.addEventListener('DOMContentLoaded', function () {
  let chart = null;
  let isFirstLoad = true;

  async function loadRadialChart() {
    try {
      const res = await fetch('<?= base_url("auth/dashboard/get_realtime_dashboard") ?>');
      const data = await res.json();

      const rawData = data.daily_device_activity || [];
      if (rawData.length === 0) return;

      const deviceMap = {};
      const totalMap = {};
      let totalMasukSemua = 0;

      rawData.forEach(({ device_name, tower_name, date, total_masuk }) => {
        const label = `${device_name} Tower ${tower_name}`;
        const total = parseInt(total_masuk) || 0;
        totalMasukSemua += total;

        if (!deviceMap[label]) deviceMap[label] = [];
        deviceMap[label].push({ date, total });

        if (!totalMap[label]) totalMap[label] = 0;
        totalMap[label] += total;
      });

      let topDevice = '';
      let topTotalMasuk = 0;
      for (const [label, total] of Object.entries(totalMap)) {
        if (total > topTotalMasuk) {
          topDevice = label;
          topTotalMasuk = total;
        }
      }

      document.getElementById("total-masuk-semua").textContent =
        `${totalMasukSemua.toLocaleString('id-ID')} Masuk`;
      document.getElementById("top-device-name").textContent = topDevice || '-';
      document.getElementById("top-device-total").textContent =
        `${topTotalMasuk.toLocaleString('id-ID')} Masuk`;

      let percentage = (topTotalMasuk / totalMasukSemua) * 100;
      percentage = Math.min(percentage, 100);

      const progressBar = document.querySelector(".progress-gradient-primary");
      if (progressBar) {
        progressBar.style.width = `${percentage.toFixed(1)}%`;
        progressBar.style.background = AdmiroAdminConfig.primary;
        progressBar.setAttribute("aria-valuenow", percentage.toFixed(1));
      }

      const salesStatsOption = {
        series: [percentage],
        chart: {
          height: 345,
          type: "radialBar",
          offsetY: 0,
          animations: { enabled: isFirstLoad }
        },
        stroke: {
          dashArray: 20,
          curve: "smooth",
          lineCap: "round"
        },
        grid: { padding: { top: 0, left: 0, right: 0, bottom: 0 } },
        plotOptions: {
          radialBar: {
            startAngle: -135,
            endAngle: 135,
            hollow: {
              size: "75%",
              image: "../assets/images/apexchart/radial-image.png",
              imageWidth: 200,
              imageHeight: 200,
              imageClipped: false,
            },
            track: {
              show: true,
              background: "var(--body-color)",
              strokeWidth: "97%",
              opacity: 0.4,
            },
            dataLabels: {
              show: true,
              name: {
                show: true,
                fontSize: "20px",
                fontWeight: 600
              },
              value: {
                show: true,
                fontFamily: '"Nunito Sans", sans-serif',
                fontWeight: 700,
                fontSize: "16px",
                color: "#292929",
                offsetY: 6,
                formatter: val => val.toFixed(1) + "%"
              }
            }
          }
        },
        labels: [topDevice || "Aktivitas Tertinggi"],
        colors: [AdmiroAdminConfig.primary],
        legend: { show: false },
        responsive: [
          { breakpoint: 1621, options: { chart: { height: 340 }, plotOptions: { radialBar: { hollow: { size: "75%", imageWidth: 170, imageHeight: 170 } } } } },
          { breakpoint: 1581, options: { chart: { height: 300 }, plotOptions: { radialBar: { dataLabels: { name: { fontSize: "14px" }, value: { fontSize: "16px" } } } } } },
          { breakpoint: 531, options: { chart: { height: 300 }, plotOptions: { radialBar: { hollow: { size: "70%", imageWidth: 150, imageHeight: 150 } } } } },
          { breakpoint: 426, options: { chart: { height: 280 }, plotOptions: { radialBar: { hollow: { size: "50%", imageWidth: 100, imageHeight: 100 } } } } }
        ]
      };

      if (chart) {
        chart.updateOptions(salesStatsOption, false, false);
        chart.updateSeries([percentage], false);
      } else {
        chart = new ApexCharts(document.querySelector("#salesStatsRadialChart"), salesStatsOption);
        chart.render();
      }
      const labelTanggal = document.getElementById("tanggal-hari-ini");
      if (labelTanggal) {
        const today = new Date();
        const past = new Date();
        past.setDate(today.getDate() - 6);
        const format = d => d.toLocaleDateString("id-ID", { day: '2-digit', month: 'short', year: 'numeric' });
        labelTanggal.textContent = `${format(past)} - ${format(today)}`;
      }

      isFirstLoad = false;
    } catch (err) {
      console.error('Gagal mengambil data:', err);
    } finally {
      setTimeout(loadRadialChart, 5000);
    }
  }

  loadRadialChart();
});

</script>






  


