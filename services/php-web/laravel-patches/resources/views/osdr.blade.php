@extends('layouts.app')

@section('content')
<div class="container py-4">
  <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
    <h2 class="mb-2"><i class="fas fa-database me-3"></i>NASA Open Science Data Repository</h2>
    <p class="text-muted">База данных космических исследований и экспериментов</p>
  </div>

  <div class="osdr-controls mb-4" style="animation: fadeInUp 0.8s ease-out 0.1s backwards;">
    <div class="row g-3 align-items-center">
      <div class="col-lg-8">
        <div class="search-box">
          <i class="fas fa-search search-icon"></i>
          <input id="search" class="form-control" placeholder="Поиск по названию, dataset_id или описанию...">
        </div>
      </div>
      <div class="col-lg-4">
        <div class="source-badge">
          <i class="fas fa-server me-2"></i>
          <strong>Источник:</strong> {{ $src }}
        </div>
      </div>
    </div>
  </div>

  <div class="osdr-table-container" style="animation: fadeInUp 1s ease-out 0.2s backwards;">
    <div class="table-wrapper">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th><i class="fas fa-hashtag me-2"></i>ID</th>
            <th><i class="fas fa-barcode me-2"></i>Dataset ID</th>
            <th><i class="fas fa-heading me-2"></i>Название</th>
            <th><i class="fas fa-link me-2"></i>URL</th>
            <th><i class="fas fa-sync me-2"></i>Обновлено</th>
            <th><i class="fas fa-plus-circle me-2"></i>Добавлено</th>
            <th><i class="fas fa-code me-2"></i>Данные</th>
          </tr>
        </thead>
        <tbody>
        @forelse($items as $index => $row)
          <tr class="data-row" style="animation: fadeInRow 0.5s ease-out {{ $index * 0.05 }}s backwards;">
            <td><span class="id-badge">{{ $row['id'] }}</span></td>
            <td><code class="dataset-code">{{ $row['dataset_id'] ?? '—' }}</code></td>
            <td class="title-cell">
              <div class="title-text" title="{{ $row['title'] ?? '—' }}">
                {{ $row['title'] ?? '—' }}
              </div>
            </td>
            <td>
              @if(!empty($row['rest_url']))
                <a href="{{ $row['rest_url'] }}" target="_blank" rel="noopener" class="url-link">
                  <i class="fas fa-external-link-alt me-1"></i>Открыть
                </a>
              @else 
                <span class="text-muted">—</span>
              @endif
            </td>
            <td><span class="date-text">{{ $row['updated_at'] ?? '—' }}</span></td>
            <td><span class="date-text">{{ $row['inserted_at'] ?? '—' }}</span></td>
            <td>
              <button class="btn-json" data-bs-toggle="collapse" data-bs-target="#raw-{{ $row['id'] }}-{{ md5($row['dataset_id'] ?? (string)$row['id']) }}">
                <i class="fas fa-file-code me-1"></i>JSON
              </button>
            </td>
          </tr>
          <tr class="collapse json-row" id="raw-{{ $row['id'] }}-{{ md5($row['dataset_id'] ?? (string)$row['id']) }}">
            <td colspan="7">
              <div class="json-container">
                <div class="json-header">
                  <i class="fas fa-code me-2"></i>
                  <strong>Raw JSON Data</strong>
                  <button class="btn-copy-json" onclick="copyJson(this)" data-json='{{ json_encode($row['raw'] ?? [], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}'>
                    <i class="fas fa-copy me-1"></i>Копировать
                  </button>
                </div>
                <pre class="json-content">{{ json_encode($row['raw'] ?? [], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center empty-state">
              <i class="fas fa-inbox fa-3x mb-3"></i>
              <p>Нет данных для отображения</p>
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="results-info mt-3" style="animation: fadeInUp 1s ease-out 0.3s backwards;">
    <i class="fas fa-info-circle me-2"></i>
    <span id="resultsCount">{{ count($items) }}</span> записей найдено
  </div>
</div>

<style>
  .osdr-controls {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 16px;
    padding: 1.5rem;
  }

  .search-box {
    position: relative;
  }

  .search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #667eea;
    z-index: 10;
  }

  .search-box .form-control {
    padding-left: 2.75rem;
    height: 50px;
    font-size: 1rem;
  }

  .source-badge {
    background: rgba(102, 126, 234, 0.15);
    border: 1px solid rgba(102, 126, 234, 0.3);
    border-radius: 12px;
    padding: 0.75rem 1.25rem;
    color: #e2e8f0;
    text-align: center;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .osdr-table-container {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 16px;
    overflow: hidden;
  }

  .table-wrapper {
    overflow-x: auto;
  }

  .table {
    margin-bottom: 0;
  }

  .table thead th {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.4) 0%, rgba(118, 75, 162, 0.4) 100%);
    color: #fff;
    font-weight: 600;
    padding: 1.25rem 1rem;
    border: none;
    white-space: nowrap;
    position: sticky;
    top: 0;
    z-index: 10;
  }

  .data-row {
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

  .table tbody td {
    padding: 1rem;
    color: #e2e8f0;
    border: none;
    vertical-align: middle;
  }

  .id-badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-block;
  }

  .dataset-code {
    background: rgba(102, 126, 234, 0.15);
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    color: #a5b4fc;
    font-size: 0.9rem;
  }

  .title-cell {
    max-width: 400px;
  }

  .title-text {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .url-link {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
  }

  .url-link:hover {
    color: #f472b6;
    text-decoration: underline;
  }

  .date-text {
    color: #94a3b8;
    font-size: 0.9rem;
  }

  .btn-json {
    background: rgba(102, 126, 234, 0.2);
    border: 1px solid rgba(102, 126, 234, 0.3);
    color: #e2e8f0;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .btn-json:hover {
    background: rgba(102, 126, 234, 0.3);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
  }

  .json-row td {
    padding: 0 !important;
  }

  .json-container {
    background: rgba(10, 14, 39, 0.8);
    border-top: 2px solid rgba(102, 126, 234, 0.3);
    margin: 0;
  }

  .json-header {
    background: rgba(102, 126, 234, 0.2);
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border-bottom: 1px solid rgba(102, 126, 234, 0.2);
  }

  .btn-copy-json {
    background: rgba(102, 126, 234, 0.3);
    border: 1px solid rgba(102, 126, 234, 0.4);
    color: #e2e8f0;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-size: 0.85rem;
    cursor: pointer;
    margin-left: auto;
    transition: all 0.3s ease;
  }

  .btn-copy-json:hover {
    background: rgba(102, 126, 234, 0.5);
  }

  .json-content {
    color: #94a3b8;
    margin: 0;
    padding: 1.5rem;
    max-height: 400px;
    overflow: auto;
    font-size: 0.85rem;
    line-height: 1.6;
    background: transparent;
  }

  .empty-state {
    padding: 4rem 2rem !important;
    color: #64748b;
  }

  .empty-state i {
    color: #667eea;
    opacity: 0.5;
  }

  .results-info {
    background: rgba(102, 126, 234, 0.1);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 12px;
    padding: 1rem 1.5rem;
    color: #e2e8f0;
    display: inline-flex;
    align-items: center;
    font-weight: 500;
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<script>
const allRows = [...document.querySelectorAll('.data-row')];
const searchInput = document.getElementById('search');
const resultsCount = document.getElementById('resultsCount');

function updateResults() {
  const visible = allRows.filter(r => r.style.display !== 'none').length;
  resultsCount.textContent = visible;
}

searchInput.addEventListener('input', e => {
  const q = e.target.value.toLowerCase();
  allRows.forEach(r => {
    const text = r.innerText.toLowerCase();
    const shouldShow = text.includes(q);
    r.style.display = shouldShow ? '' : 'none';
    // Hide corresponding JSON row
    const nextRow = r.nextElementSibling;
    if(nextRow && nextRow.classList.contains('json-row')) {
      nextRow.style.display = shouldShow ? '' : 'none';
    }
  });
  updateResults();
});

function copyJson(btn) {
  const jsonData = btn.getAttribute('data-json');
  navigator.clipboard.writeText(jsonData).then(() => {
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check me-1"></i>Скопировано!';
    btn.style.background = 'rgba(16, 185, 129, 0.3)';
    setTimeout(() => {
      btn.innerHTML = originalText;
      btn.style.background = '';
    }, 2000);
  });
}
</script>

@endsection
