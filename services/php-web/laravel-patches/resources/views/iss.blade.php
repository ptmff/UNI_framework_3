@extends('layouts.app')

@section('content')
<div class="container py-4">
  <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
    <h2 class="mb-2"><i class="fas fa-satellite me-3"></i>Международная Космическая Станция</h2>
    <p class="text-muted">Отслеживание МКС в реальном времени</p>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="iss-card" style="animation: fadeInUp 0.8s ease-out 0.1s backwards;">
        <div class="card-header-custom">
          <h5><i class="fas fa-map-marked-alt me-2"></i>Положение МКС</h5>
          <div class="live-indicator">
            <span class="pulse-dot"></span>
            <span>LIVE</span>
          </div>
        </div>
        <div class="card-body p-0">
          <div id="map"></div>
        </div>
      </div>

      <div class="iss-card mt-4" style="animation: fadeInUp 0.8s ease-out 0.2s backwards;">
        <div class="card-header-custom">
          <h5><i class="fas fa-chart-line me-2"></i>Телеметрия</h5>
        </div>
        <div class="card-body">
          @if(!empty($last['payload']))
            <div class="row g-3">
              <div class="col-md-6">
                <div class="telemetry-box">
                  <div class="telemetry-icon"><i class="fas fa-crosshairs"></i></div>
                  <div class="telemetry-data">
                    <div class="telemetry-label">Широта</div>
                    <div class="telemetry-value">{{ number_format($last['payload']['latitude'] ?? 0, 4) }}°</div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="telemetry-box">
                  <div class="telemetry-icon"><i class="fas fa-crosshairs"></i></div>
                  <div class="telemetry-data">
                    <div class="telemetry-label">Долгота</div>
                    <div class="telemetry-value">{{ number_format($last['payload']['longitude'] ?? 0, 4) }}°</div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="telemetry-box">
                  <div class="telemetry-icon"><i class="fas fa-arrow-up"></i></div>
                  <div class="telemetry-data">
                    <div class="telemetry-label">Высота</div>
                    <div class="telemetry-value">{{ number_format($last['payload']['altitude'] ?? 0, 2) }} км</div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="telemetry-box">
                  <div class="telemetry-icon"><i class="fas fa-tachometer-alt"></i></div>
                  <div class="telemetry-data">
                    <div class="telemetry-label">Скорость</div>
                    <div class="telemetry-value">{{ number_format($last['payload']['velocity'] ?? 0, 2) }} км/ч</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="mt-3 text-center">
              <small class="text-muted"><i class="fas fa-clock me-2"></i>Обновлено: {{ $last['fetched_at'] ?? '—' }}</small>
            </div>
          @else
            <div class="text-center text-muted py-4">
              <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
              <p>Нет данных телеметрии</p>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="iss-card" style="animation: fadeInUp 0.8s ease-out 0.3s backwards;">
        <div class="card-header-custom">
          <h5><i class="fas fa-project-diagram me-2"></i>Тренд Движения</h5>
        </div>
        <div class="card-body">
          @if(!empty($trend))
            <div class="trend-stats">
              <div class="trend-item">
                <div class="trend-icon" style="background: {{ ($trend['movement'] ?? false) ? 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)' : 'linear-gradient(135deg, #ee0979 0%, #ff6a00 100%)' }};">
                  <i class="fas {{ ($trend['movement'] ?? false) ? 'fa-check' : 'fa-times' }}"></i>
                </div>
                <div>
                  <div class="trend-label">Статус</div>
                  <div class="trend-value">{{ ($trend['movement'] ?? false) ? 'В движении' : 'Статично' }}</div>
                </div>
              </div>

              <div class="trend-item">
                <div class="trend-icon">
                  <i class="fas fa-ruler"></i>
                </div>
                <div>
                  <div class="trend-label">Смещение</div>
                  <div class="trend-value">{{ number_format($trend['delta_km'] ?? 0, 3) }} км</div>
                </div>
              </div>

              <div class="trend-item">
                <div class="trend-icon">
                  <i class="fas fa-hourglass-half"></i>
                </div>
                <div>
                  <div class="trend-label">Интервал</div>
                  <div class="trend-value">{{ $trend['dt_sec'] ?? 0 }} сек</div>
                </div>
              </div>

              <div class="trend-item">
                <div class="trend-icon">
                  <i class="fas fa-shipping-fast"></i>
                </div>
                <div>
                  <div class="trend-label">Расчётная скорость</div>
                  <div class="trend-value">{{ $trend['velocity_kmh'] ?? '—' }} км/ч</div>
                </div>
              </div>
            </div>
          @else
            <div class="text-center text-muted py-4">
              <i class="fas fa-chart-line fa-2x mb-2"></i>
              <p>Нет данных о движении</p>
            </div>
          @endif
        </div>
      </div>

      <div class="iss-card mt-4" style="animation: fadeInUp 0.8s ease-out 0.4s backwards;">
        <div class="card-header-custom">
          <h5><i class="fas fa-link me-2"></i>Быстрые ссылки</h5>
        </div>
        <div class="card-body">
          <a href="/osdr" class="quick-link-btn">
            <i class="fas fa-database"></i>
            <span>База данных OSDR</span>
            <i class="fas fa-arrow-right ms-auto"></i>
          </a>
          <a href="/astro" class="quick-link-btn">
            <i class="fas fa-star"></i>
            <span>Астрономические события</span>
            <i class="fas fa-arrow-right ms-auto"></i>
          </a>
          <a href="/jwst" class="quick-link-btn">
            <i class="fas fa-telescope"></i>
            <span>Изображения JWST</span>
            <i class="fas fa-arrow-right ms-auto"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .iss-card {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
  }

  .iss-card:hover {
    border-color: rgba(102, 126, 234, 0.4);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
  }

  .card-header-custom {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.3) 0%, rgba(118, 75, 162, 0.3) 100%);
    padding: 1.25rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(102, 126, 234, 0.2);
  }

  .card-header-custom h5 {
    margin: 0;
    color: #e2e8f0;
    font-weight: 600;
    font-size: 1.1rem;
  }

  .live-indicator {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #10b981;
    font-weight: 600;
    font-size: 0.9rem;
  }

  .pulse-dot {
    width: 10px;
    height: 10px;
    background: #10b981;
    border-radius: 50%;
    animation: pulse-animation 2s infinite;
  }

  @keyframes pulse-animation {
    0%, 100% {
      box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    50% {
      box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
    }
  }

  #map {
    height: 450px;
    width: 100%;
  }

  .telemetry-box {
    background: rgba(102, 126, 234, 0.1);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 12px;
    padding: 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
  }

  .telemetry-box:hover {
    background: rgba(102, 126, 234, 0.15);
    transform: translateY(-3px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
  }

  .telemetry-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.3rem;
    flex-shrink: 0;
  }

  .telemetry-data {
    flex: 1;
  }

  .telemetry-label {
    color: #94a3b8;
    font-size: 0.85rem;
    margin-bottom: 0.25rem;
  }

  .telemetry-value {
    color: #e2e8f0;
    font-size: 1.3rem;
    font-weight: 700;
    font-family: 'Orbitron', monospace;
  }

  .trend-stats {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  .trend-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(102, 126, 234, 0.05);
    border-radius: 12px;
    border: 1px solid rgba(102, 126, 234, 0.1);
    transition: all 0.3s ease;
  }

  .trend-item:hover {
    background: rgba(102, 126, 234, 0.1);
    transform: translateX(5px);
  }

  .trend-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
  }

  .trend-label {
    color: #94a3b8;
    font-size: 0.85rem;
    margin-bottom: 0.25rem;
  }

  .trend-value {
    color: #e2e8f0;
    font-size: 1.1rem;
    font-weight: 600;
  }

  .quick-link-btn {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(102, 126, 234, 0.1);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 12px;
    color: #e2e8f0;
    text-decoration: none;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
  }

  .quick-link-btn:last-child {
    margin-bottom: 0;
  }

  .quick-link-btn:hover {
    background: rgba(102, 126, 234, 0.2);
    transform: translateX(5px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
    color: #fff;
  }

  .quick-link-btn i:first-child {
    font-size: 1.5rem;
    color: #667eea;
  }

  .quick-link-btn span {
    flex: 1;
    font-weight: 500;
  }
</style>
@endsection

<script>
document.addEventListener('DOMContentLoaded', async function () {
  // ====== карта и графики МКС (как раньше) ======
  if (typeof L !== 'undefined' && typeof Chart !== 'undefined') {
    const last = @json(($iss['payload'] ?? []));
    let lat0 = Number(last.latitude || 0), lon0 = Number(last.longitude || 0);
    const map = L.map('map', { attributionControl:false }).setView([lat0||0, lon0||0], lat0?3:2);
    L.tileLayer('https://{s}.tile.openstreetmap.de/{z}/{x}/{y}.png', { noWrap:true }).addTo(map);
    const trail  = L.polyline([], {weight:3}).addTo(map);
    const marker = L.marker([lat0||0, lon0||0]).addTo(map).bindPopup('МКС');

    const speedChart = new Chart(document.getElementById('issSpeedChart'), {
      type: 'line', data: { labels: [], datasets: [{ label: 'Скорость', data: [] }] },
      options: { responsive: true, scales: { x: { display: false } } }
    });
    const altChart = new Chart(document.getElementById('issAltChart'), {
      type: 'line', data: { labels: [], datasets: [{ label: 'Высота', data: [] }] },
      options: { responsive: true, scales: { x: { display: false } } }
    });

    async function loadTrend() {
      try {
        const r = await fetch('/api/iss/trend?limit=240');
        const js = await r.json();
        const pts = Array.isArray(js.points) ? js.points.map(p => [p.lat, p.lon]) : [];
        if (pts.length) {
          trail.setLatLngs(pts);
          marker.setLatLng(pts[pts.length-1]);
        }
        const t = (js.points||[]).map(p => new Date(p.at).toLocaleTimeString());
        speedChart.data.labels = t;
        speedChart.data.datasets[0].data = (js.points||[]).map(p => p.velocity);
        speedChart.update();
        altChart.data.labels = t;
        altChart.data.datasets[0].data = (js.points||[]).map(p => p.altitude);
        altChart.update();
      } catch(e) {}
    }
    loadTrend();
    setInterval(loadTrend, 15000);
  }
});
</script>
