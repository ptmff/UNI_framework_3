@extends('layouts.app')

@section('content')
<div class="container py-5">
  <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
    <h1 class="display-3 mb-3" style="font-size: 3.5rem;">🌌 Космическая Панель</h1>
    <p class="lead text-muted" style="font-size: 1.2rem;">Исследуйте космос в реальном времени</p>
  </div>

  <div class="row g-4">
    <div class="col-md-6 col-lg-3" style="animation: fadeInUp 0.8s ease-out 0.1s backwards;">
      <a href="/iss" class="text-decoration-none">
        <div class="dashboard-card">
          <div class="dashboard-icon">
            <i class="fas fa-satellite"></i>
          </div>
          <h4>МКС</h4>
          <p class="text-muted">Отслеживание МКС в реальном времени</p>
          <div class="dashboard-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-6 col-lg-3" style="animation: fadeInUp 0.8s ease-out 0.2s backwards;">
      <a href="/jwst" class="text-decoration-none">
        <div class="dashboard-card">
          <div class="dashboard-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <i class="fas fa-telescope"></i>
          </div>
          <h4>Телескоп JWST</h4>
          <p class="text-muted">Последние изображения космоса</p>
          <div class="dashboard-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-6 col-lg-3" style="animation: fadeInUp 0.8s ease-out 0.3s backwards;">
      <a href="/astro" class="text-decoration-none">
        <div class="dashboard-card">
          <div class="dashboard-icon" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
            <i class="fas fa-star"></i>
          </div>
          <h4>Астрособытия</h4>
          <p class="text-muted">Небесные тела и события</p>
          <div class="dashboard-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-6 col-lg-3" style="animation: fadeInUp 0.8s ease-out 0.4s backwards;">
      <a href="/osdr" class="text-decoration-none">
        <div class="dashboard-card">
          <div class="dashboard-icon" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
            <i class="fas fa-database"></i>
          </div>
          <h4>NASA OSDR</h4>
          <p class="text-muted">База данных космических исследований</p>
          <div class="dashboard-arrow">
            <i class="fas fa-arrow-right"></i>
          </div>
        </div>
      </a>
    </div>
  </div>

  <div class="row mt-5 g-4">
    <div class="col-lg-8" style="animation: fadeInUp 1s ease-out 0.5s backwards;">
      <div class="info-card">
        <h4 class="mb-4"><i class="fas fa-rocket me-2"></i>Статистика системы</h4>
        <div class="row g-3">
          <div class="col-6">
            <div class="stat-box">
              <div class="stat-value">24/7</div>
              <div class="stat-label">Мониторинг</div>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box">
              <div class="stat-value">∞</div>
              <div class="stat-label">Данных</div>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box">
              <div class="stat-value">5+</div>
              <div class="stat-label">API интеграций</div>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box">
              <div class="stat-value">Live</div>
              <div class="stat-label">Обновления</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4" style="animation: fadeInUp 1s ease-out 0.6s backwards;">
      <div class="info-card" style="height: 100%;">
        <h4 class="mb-4"><i class="fas fa-info-circle me-2"></i>О проекте</h4>
        <p class="text-muted">
          Платформа для мониторинга космических объектов и событий в реальном времени с использованием API NASA и других космических агентств.
        </p>
        <div class="mt-4">
          <span class="badge bg-primary me-2">Real-time</span>
          <span class="badge bg-success me-2">API</span>
          <span class="badge bg-info">Space</span>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .dashboard-card {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 20px;
    padding: 2rem;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    height: 100%;
    cursor: pointer;
  }

  .dashboard-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(244, 114, 182, 0.1) 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
  }

  .dashboard-card:hover::before {
    opacity: 1;
  }

  .dashboard-card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 25px 50px rgba(102, 126, 234, 0.4), 0 0 80px rgba(102, 126, 234, 0.3);
    border-color: rgba(102, 126, 234, 0.6);
  }

  .dashboard-card:hover .dashboard-icon {
    transform: scale(1.1) rotate(5deg);
  }

  .dashboard-card:hover .dashboard-arrow {
    transform: translateX(10px);
    opacity: 1;
  }

  .dashboard-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
  }

  .dashboard-card h4 {
    color: #e2e8f0;
    margin-bottom: 0.5rem;
    font-weight: 600;
    font-size: 1.3rem;
  }

  .dashboard-card p {
    font-size: 0.95rem;
    margin-bottom: 0;
  }

  .dashboard-arrow {
    position: absolute;
    bottom: 2rem;
    right: 2rem;
    font-size: 1.5rem;
    color: #667eea;
    opacity: 0;
    transition: all 0.4s ease;
  }

  .info-card {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 20px;
    padding: 2rem;
  }

  .info-card h4 {
    color: #e2e8f0;
    font-weight: 600;
  }

  .stat-box {
    background: rgba(102, 126, 234, 0.1);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
  }

  .stat-box:hover {
    background: rgba(102, 126, 234, 0.2);
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
  }

  .stat-value {
    font-size: 2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #f472b6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
  }

  .stat-label {
    color: #94a3b8;
    font-size: 0.9rem;
    font-weight: 500;
  }

  .badge {
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 600;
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
@endsection
