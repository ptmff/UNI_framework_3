@extends('layouts.app')

@section('content')
<div class="container pb-5">
  <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
    <h2 class="mb-2"><i class="fas fa-telescope me-3"></i>Телескоп Джеймса Вебба</h2>
    <p class="text-muted">Исследуйте потрясающие изображения далёкого космоса</p>
  </div>

  <div class="filter-card mb-4" style="animation: fadeInUp 0.8s ease-out 0.1s backwards;">
    <h5 class="filter-title"><i class="fas fa-filter me-2"></i>Фильтры</h5>
    <form id="jwstFilter">
      <div class="row g-3">
        <div class="col-lg-2 col-md-4">
          <label class="filter-label">Источник</label>
          <select class="form-select" name="source" id="srcSel">
            <option value="jpg" selected>Все JPG</option>
            <option value="suffix">По суффиксу</option>
            <option value="program">По программе</option>
          </select>
        </div>
        <div class="col-lg-2 col-md-4">
          <label class="filter-label">Параметр</label>
          <input type="text" class="form-control" name="suffix" id="suffixInp" placeholder="_cal / _thumb" style="display:none">
          <input type="text" class="form-control" name="program" id="progInp" placeholder="2734" style="display:none">
          <div id="placeholder" class="form-control" style="color: #64748b;">—</div>
        </div>
        <div class="col-lg-2 col-md-4">
          <label class="filter-label">Инструмент</label>
          <select class="form-select" name="instrument">
            <option value="">Любой</option>
            <option>NIRCam</option><option>MIRI</option><option>NIRISS</option><option>NIRSpec</option><option>FGS</option>
          </select>
        </div>
        <div class="col-lg-2 col-md-4">
          <label class="filter-label">Показать</label>
          <select class="form-select" name="perPage">
            <option>12</option><option selected>24</option><option>36</option><option>48</option>
          </select>
        </div>
        <div class="col-lg-2 col-md-4">
          <label class="filter-label">&nbsp;</label>
          <button class="btn btn-primary w-100" type="submit">
            <i class="fas fa-search me-2"></i>Применить
          </button>
        </div>
      </div>
    </form>
  </div>

  <div id="jwstInfo" class="info-badge mb-3" style="animation: fadeInUp 0.8s ease-out 0.2s backwards;">
    <i class="fas fa-info-circle me-2"></i>
    <span id="infoText">Загрузка...</span>
  </div>

  <div class="jwst-gallery-container" style="animation: fadeInUp 1s ease-out 0.3s backwards;">
    <button class="gallery-nav gallery-prev" type="button" aria-label="Previous">
      <i class="fas fa-chevron-left"></i>
    </button>
    <div id="jwstTrack" class="jwst-gallery"></div>
    <button class="gallery-nav gallery-next" type="button" aria-label="Next">
      <i class="fas fa-chevron-right"></i>
    </button>
  </div>
</div>

<style>
  .filter-card {
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 16px;
    padding: 1.5rem;
  }

  .filter-title {
    color: #e2e8f0;
    font-weight: 600;
    margin-bottom: 1.25rem;
  }

  .filter-label {
    color: #94a3b8;
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
    display: block;
  }

  .info-badge {
    background: rgba(102, 126, 234, 0.15);
    border: 1px solid rgba(102, 126, 234, 0.3);
    border-radius: 12px;
    padding: 1rem 1.5rem;
    color: #e2e8f0;
    display: inline-flex;
    align-items: center;
    font-weight: 500;
  }

  .jwst-gallery-container {
    position: relative;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 16px;
    padding: 2rem 4rem;
    overflow: hidden;
  }

  .jwst-gallery {
    display: flex;
    gap: 1.5rem;
    overflow-x: auto;
    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;
    padding: 1rem 0;
    scrollbar-width: thin;
    scrollbar-color: #667eea rgba(15, 23, 42, 0.5);
  }

  .jwst-gallery::-webkit-scrollbar {
    height: 8px;
  }

  .jwst-gallery::-webkit-scrollbar-track {
    background: rgba(15, 23, 42, 0.5);
    border-radius: 10px;
  }

  .jwst-gallery::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
  }

  .jwst-item {
    flex: 0 0 280px;
    scroll-snap-align: start;
    background: rgba(30, 41, 59, 0.6);
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    animation: imageZoomIn 0.6s ease-out backwards;
  }

  @keyframes imageZoomIn {
    from {
      opacity: 0;
      transform: scale(0.8);
    }
    to {
      opacity: 1;
      transform: scale(1);
    }
  }

  .jwst-item:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4), 0 0 60px rgba(102, 126, 234, 0.3);
    border-color: rgba(102, 126, 234, 0.6);
    z-index: 10;
  }

  .jwst-item a {
    display: block;
    text-decoration: none;
    color: inherit;
  }

  .jwst-item img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    transition: transform 0.4s ease;
  }

  .jwst-item:hover img {
    transform: scale(1.1);
  }

  .jwst-cap {
    padding: 1rem;
    font-size: 0.85rem;
    color: #94a3b8;
    line-height: 1.4;
    background: rgba(15, 23, 42, 0.8);
    min-height: 60px;
    display: flex;
    align-items: center;
  }

  .gallery-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 1.2rem;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
  }

  .gallery-nav:hover {
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.6);
  }

  .gallery-prev {
    left: 1rem;
  }

  .gallery-next {
    right: 1rem;
  }

  .loading-state {
    text-align: center;
    padding: 3rem;
    color: #94a3b8;
  }

  .loading-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    animation: spin 2s linear infinite;
  }

  @keyframes spin {
    to { transform: rotate(360deg); }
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
document.addEventListener('DOMContentLoaded', async function () {
  const track = document.getElementById('jwstTrack');
  const info  = document.getElementById('infoText');
  const form  = document.getElementById('jwstFilter');
  const srcSel = document.getElementById('srcSel');
  const sfxInp = document.getElementById('suffixInp');
  const progInp= document.getElementById('progInp');
  const placeholder = document.getElementById('placeholder');

  function toggleInputs(){
    sfxInp.style.display  = (srcSel.value==='suffix')  ? '' : 'none';
    progInp.style.display = (srcSel.value==='program') ? '' : 'none';
    placeholder.style.display = (srcSel.value==='jpg') ? '' : 'none';
  }
  srcSel.addEventListener('change', toggleInputs); toggleInputs();

  async function loadFeed(qs){
    track.innerHTML = '<div class="loading-state"><i class="fas fa-spinner"></i><p>Загрузка изображений...</p></div>';
    info.textContent = 'Загрузка...';
    
    try{
      const url = '/api/jwst/feed?'+new URLSearchParams(qs).toString();
      const r = await fetch(url);
      const js = await r.json();
      track.innerHTML = '';
      
      if(!js.items || js.items.length === 0) {
        track.innerHTML = '<div class="loading-state"><i class="fas fa-image"></i><p>Нет изображений для отображения</p></div>';
        info.textContent = 'Нет данных';
        return;
      }

      (js.items||[]).forEach((it, index)=>{
        const fig = document.createElement('figure');
        fig.className = 'jwst-item m-0';
        fig.style.animationDelay = (index * 0.05) + 's';
        fig.innerHTML = `
          <a href="${it.link||it.url}" target="_blank" rel="noreferrer">
            <img loading="lazy" src="${it.url}" alt="JWST" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22280%22 height=%22280%22%3E%3Crect fill=%22%23667eea%22 width=%22280%22 height=%22280%22/%3E%3Ctext fill=%22%23fff%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22%3ENo Image%3C/text%3E%3C/svg%3E'">
          </a>
          <figcaption class="jwst-cap">${(it.caption||'Без описания').replaceAll('<','&lt;')}</figcaption>`;
        track.appendChild(fig);
      });
      
      info.innerHTML = `<strong>Источник:</strong> ${js.source} · <strong>Показано:</strong> ${js.count||0} изображений`;
    }catch(e){
      track.innerHTML = '<div class="loading-state" style="color: #ef4444;"><i class="fas fa-exclamation-triangle"></i><p>Ошибка загрузки данных</p></div>';
      info.textContent = 'Ошибка загрузки';
      console.error(e);
    }
  }

  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    const fd = new FormData(form);
    loadFeed(Object.fromEntries(fd.entries()));
  });

  document.querySelector('.gallery-prev').addEventListener('click', ()=> track.scrollBy({left:-600, behavior:'smooth'}));
  document.querySelector('.gallery-next').addEventListener('click', ()=> track.scrollBy({left: 600, behavior:'smooth'}));

  // Initial load
  loadFeed({source:'jpg', perPage:24});
});
</script>
@endsection
