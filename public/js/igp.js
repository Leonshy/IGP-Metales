/**
 * IGP Metales — Frontend JS
 */
(function () {
  'use strict';

  // ── Navbar scroll effect ──
  const navbar = document.getElementById('mainNavbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
  }

  // ── Smooth scroll para anclas ──
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ── Lightbox ──
  const lbModal   = document.getElementById('igpLightbox');
  const lbBody    = document.getElementById('igpLightboxBody');
  const lbFooter  = document.getElementById('igpLightboxFooter');
  const lbTitle   = document.getElementById('igpLightboxTitle');
  const lbDesc    = document.getElementById('igpLightboxDesc');

  if (lbModal) {
    const lb = new bootstrap.Modal(lbModal);

    document.addEventListener('click', function (e) {
      const trigger = e.target.closest('.igp-lightbox-trigger');
      if (!trigger) return;
      e.preventDefault();

      const type  = trigger.dataset.type;
      const title = trigger.dataset.title || '';
      const desc  = trigger.dataset.desc  || '';

      lbTitle.textContent = title;
      lbDesc.textContent  = desc;
      lbFooter.style.setProperty('display', (title || desc) ? 'flex' : 'none', 'important');

      if (type === 'image') {
        const src = trigger.dataset.src;
        lbBody.innerHTML = '<img src="' + src + '" alt="' + title + '" class="img-fluid rounded" style="max-height:80vh;object-fit:contain">';
      } else if (type === 'video') {
        const url = trigger.dataset.videoUrl || '';
        let embed = '';
        // YouTube
        const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
        // Vimeo
        const vmMatch = url.match(/vimeo\.com\/(\d+)/);
        if (ytMatch) {
          embed = '<div class="ratio ratio-16x9"><iframe src="https://www.youtube.com/embed/' + ytMatch[1] + '?autoplay=1" allow="autoplay;fullscreen" allowfullscreen class="rounded"></iframe></div>';
        } else if (vmMatch) {
          embed = '<div class="ratio ratio-16x9"><iframe src="https://player.vimeo.com/video/' + vmMatch[1] + '?autoplay=1" allow="autoplay;fullscreen" allowfullscreen class="rounded"></iframe></div>';
        } else if (url) {
          embed = '<div class="ratio ratio-16x9"><video src="' + url + '" controls autoplay class="w-100 rounded"></video></div>';
        } else {
          embed = '<p class="text-white-50">Video no disponible.</p>';
        }
        lbBody.innerHTML = embed;
      }

      lb.show();
    });

    // Limpiar contenido al cerrar (detiene el video)
    lbModal.addEventListener('hidden.bs.modal', function () {
      lbBody.innerHTML = '';
    });
  }

  // ── Lazy load fallback ──
  if ('loading' in HTMLImageElement.prototype) {
    // nativo
  } else {
    const imgs = document.querySelectorAll('img[loading="lazy"]');
    imgs.forEach(function (img) {
      img.src = img.dataset.src || img.src;
    });
  }

})();
