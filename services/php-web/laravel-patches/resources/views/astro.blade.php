@extends('layouts.app')

@section('content')
<div class="container py-4">
  <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
    <h2 class="mb-2"><i class="fas fa-star me-3"></i>Астрономические События</h2>
    <p class="text-muted">Исследуйте небесные тела и астрономические объекты</p>
  </div>

  <div class="control-panel mb-4">
    <div class="row g-3">
      <div class="col-lg-2 col-md-4">
        <div class="input-group-custom">
          <i class="fas fa-map-marker-alt input-icon"></i>
          <input id="astroLat" type="number" step="0.0001" class="form-control" placeholder="Широта" value="55.7558">
        </div>
      </div>
      <div class="col-lg-2 col-md-4">
        <div class="input-group-custom">
          <i class="fas fa-map-marker-alt input-icon"></i>
          <input id="astroLon" type="number" step="0.0001" class="form-control" placeholder="Долгота" value="37.6176">
        </div>
      </div>
      <div class="col-lg-2 col-md-4">
        <div class="input-group-custom">
          <i class="fas fa-calendar input-icon"></i>
          <input id="astroDays" type="number" class="form-control" placeholder="Дней" value="7">
        </div>
      </div>
      <div class="col-lg-2 col-md-4">
        <div class="input-group-custom">
          <i class="fas fa-list-ol input-icon"></i>
          <input id="astroLimit" type="number" class="form-control" placeholder="Лимит" value="50">
        </div>
      </div>
      <div class="col-lg-2 col-md-4">
        <button id="astroLoad" class="btn btn-primary w-100">
          <i class="fas fa-sync-alt me-2"></i>Загрузить
        </button>
      </div>
      <div class="col-lg-2 col-md-4">
        <div class="input-group-custom">
          <i class="fas fa-search input-icon"></i>
          <input id="astroSearch" class="form-control" placeholder="Поиск">
        </div>
      </div>
    </div>

    <div class="row g-3 mt-2">
      <div class="col-auto">
        <select id="astroSort" class="form-select">
          <option value="asc"><i class="fas fa-sort-alpha-up"></i> По имени ↑</option>
          <option value="desc"><i class="fas fa-sort-alpha-down"></i> По имени ↓</option>
        </select>
      </div>
      <div class="col-auto">
        <div class="results-counter">
          <i class="fas fa-info-circle me-2"></i>
          <span id="resultsCount">0</span> объектов найдено
        </div>
      </div>
    </div>
  </div>

  <div class="table-container">
    <div id="loadingSpinner" class="loading-spinner" style="display: none;">
      <div class="spinner"></div>
      <p>Загрузка данных...</p>
    </div>
    <table class="table table-striped">
      <thead>
        <tr>
          <th><i class="fas fa-signature me-2"></i>Название</th>
          <th><i class="fas fa-tag me-2"></i>Тип</th>
          <th><i class="fas fa-weight-hanging me-2"></i>Масса</th>
        </tr>
      </thead>
      <tbody id="astroBody"></tbody>
    </table>
  </div>
</div>

<style>
  .control-panel {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 16px;
    padding: 2rem;
    animation: fadeInUp 0.8s ease-out 0.2s backwards;
  }

  .input-group-custom {
    position: relative;
  }

  .input-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #667eea;
    z-index: 10;
    pointer-events: none;
  }

  .input-group-custom .form-control,
  .input-group-custom .form-select {
    padding-left: 2.5rem;
  }

  .results-counter {
    background: rgba(102, 126, 234, 0.15);
    border: 1px solid rgba(102, 126, 234, 0.3);
    color: #e2e8f0;
    padding: 0.6rem 1.2rem;
    border-radius: 10px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
  }

  .table-container {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 16px;
    overflow: hidden;
    animation: fadeInUp 1s ease-out 0.4s backwards;
    position: relative;
    min-height: 400px;
  }

  .table {
    margin-bottom: 0;
  }

  .table thead th {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.4) 0%, rgba(118, 75, 162, 0.4) 100%);
    color: #fff;
    font-weight: 600;
    padding: 1rem;
    border: none;
    font-size: 1rem;
  }

  .table tbody tr {
    animation: fadeInRow 0.5s ease-out backwards;
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
  }

  @keyframes fadeInRow {
    from {
      opacity: 0;
      transform: translateX(-20px);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  .table tbody tr:nth-child(1) { animation-delay: 0.05s; }
  .table tbody tr:nth-child(2) { animation-delay: 0.1s; }
  .table tbody tr:nth-child(3) { animation-delay: 0.15s; }
  .table tbody tr:nth-child(4) { animation-delay: 0.2s; }
  .table tbody tr:nth-child(5) { animation-delay: 0.25s; }

  .table tbody td {
    padding: 1rem;
    color: #e2e8f0;
    border: none;
  }

  .loading-spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    z-index: 10;
  }

  .spinner {
    width: 60px;
    height: 60px;
    border: 4px solid rgba(102, 126, 234, 0.2);
    border-top-color: #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 1rem;
  }

  @keyframes spin {
    to { transform: rotate(360deg); }
  }

  .btn-primary {
    position: relative;
    z-index: 1;
  }

  .btn-primary i {
    transition: transform 0.3s ease;
  }

  .btn-primary:hover i {
    transform: rotate(180deg);
  }
</style>

<script>
let rows = [];

function updateCounter() {
  const count = rows.length;
  document.getElementById('resultsCount').textContent = count;
}

function render(data) {
  const body = document.getElementById('astroBody');
  body.innerHTML = '';
  
  if(data.length === 0) {
    body.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-5"><i class="fas fa-search me-2"></i>Нет данных для отображения</td></tr>';
    return;
  }

  data.forEach((r, index) => {
    const row = document.createElement('tr');
    row.style.animationDelay = (index * 0.05) + 's';
    row.innerHTML = `
      <td><i class="fas fa-meteor me-2" style="color: #667eea;"></i>${r.englishName ?? '—'}</td>
      <td><span class="badge bg-primary">${r.bodyType ?? '—'}</span></td>
      <td>${r.mass?.massValue ?? '—'}</td>
    `;
    body.appendChild(row);
  });
}

function showLoading(show) {
  document.getElementById('loadingSpinner').style.display = show ? 'block' : 'none';
}

function loadEvents() {
  const lat = document.getElementById('astroLat').value;
  const lon = document.getElementById('astroLon').value;
  const days = document.getElementById('astroDays').value;
  const limit = document.getElementById('astroLimit').value;

  showLoading(true);

  fetch(`/api/astro/events?lat=${lat}&lon=${lon}&days=${days}&limit=${limit}`)
    .then(r => r.json())
    .then(data => {
      showLoading(false);
      if(data.ok === false) {
        alert('❌ Ошибка: ' + data.error);
        return;
      }
      rows = data;
      render(rows);
      updateCounter();
    })
    .catch(err => {
      showLoading(false);
      alert('❌ Ошибка загрузки данных');
      console.error(err);
    });
}

document.getElementById('astroLoad').addEventListener('click', loadEvents);

document.getElementById('astroSearch').addEventListener('input', e => {
  const q = e.target.value.toLowerCase();
  const filtered = rows.filter(r =>
    (r.englishName ?? '').toLowerCase().includes(q) ||
    (r.bodyType ?? '').toLowerCase().includes(q)
  );
  render(filtered);
});

document.getElementById('astroSort').addEventListener('change', e => {
  const sorted = [...rows].sort((a,b)=>{
    const A = a.englishName ?? '';
    const B = b.englishName ?? '';
    return e.target.value === 'asc'
      ? A.localeCompare(B)
      : B.localeCompare(A);
  });
  render(sorted);
});

// Загрузка при старте
loadEvents();
</script>
@endsection
