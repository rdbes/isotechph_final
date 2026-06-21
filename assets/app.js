document.addEventListener('DOMContentLoaded', function () {
  function trackEvent(eventName, params = {}) {
    if (typeof window.gtag === 'function') {
      window.gtag('event', eventName, params);
    }
  }

  const themeToggle = document.getElementById('ThemeToggle');
  const themeIcon = document.getElementById('ThemeIcon');
  const themeIconBase = themeToggle ? (themeToggle.dataset.iconBase || 'assets/img/') : 'assets/img/';

  function applyTheme(theme) {
    if (theme === 'dark') {
      document.documentElement.classList.add('dark');
      if (themeIcon) themeIcon.src = themeIconBase + 'sun.webp';
    } else {
      document.documentElement.classList.remove('dark');
      if (themeIcon) themeIcon.src = themeIconBase + 'moon.webp';
    }
  }

  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      const isDark = document.documentElement.classList.contains('dark');
      const next = isDark ? 'light' : 'dark';
      localStorage.setItem('theme', next);
      applyTheme(next);
      trackEvent('theme_toggle', { theme: next });
    });
  }

  const savedTheme = localStorage.getItem('theme') ||
    (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  applyTheme(savedTheme);

  const hamburger = document.getElementById('Hamburger');
  const navLinks = document.getElementById('NavLinks');

  if (hamburger && navLinks) {
    hamburger.addEventListener('click', function () {
      const isOpen = !navLinks.classList.contains('hidden');
      navLinks.classList.toggle('hidden', isOpen);
      hamburger.setAttribute('aria-expanded', String(!isOpen));
    });

    hamburger.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        hamburger.click();
      }
    });
  }

  const counters = document.querySelectorAll('.counter');

  if (counters.length > 0) {
    const observerOptions = { threshold: 0.5 };

    const counterObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;

        const el = entry.target;
        const target = parseInt(el.getAttribute('data-target'), 10);
        const suffix = el.getAttribute('data-suffix') || '';

        const duration = 2000;
        let startTimestamp = null;

        const step = function (timestamp) {
          if (!startTimestamp) startTimestamp = timestamp;
          const progress = Math.min((timestamp - startTimestamp) / duration, 1);

          const easeOut = progress * (2 - progress);
          const current = Math.floor(easeOut * target);

          el.textContent = current + suffix;

          if (progress < 1) {
            window.requestAnimationFrame(step);
          } else {
            el.textContent = target + suffix;
          }
        };

        window.requestAnimationFrame(step);
        counterObserver.unobserve(el);
      });
    }, observerOptions);

    counters.forEach(function (counter) {
      counterObserver.observe(counter);
    });
  }


  const accordionHeaders = document.querySelectorAll('.accordion-header');

  accordionHeaders.forEach(function (header) {
    header.addEventListener('click', function () {
      const content = header.nextElementSibling;
      const isActive = header.classList.contains('active');
      const container = header.closest('.border');

      if (container) {
        container.querySelectorAll('.accordion-header.active').forEach(function (openHeader) {
          openHeader.classList.remove('active');
          openHeader.setAttribute('aria-expanded', 'false');
          const openContent = openHeader.nextElementSibling;
          if (openContent) openContent.style.maxHeight = null;
        });
      }

      if (!isActive) {
        header.classList.add('active');
        header.setAttribute('aria-expanded', 'true');
        if (content) content.style.maxHeight = content.scrollHeight + 'px';
      }
    });
  });


  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');

  if (filterBtns.length > 0 && galleryItems.length > 0) {
    galleryItems.forEach(item => item.classList.add('transition-all', 'duration-300'));

    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        const filterValue = this.getAttribute('data-filter');
        trackEvent('gallery_filter', { filter: filterValue });

        galleryItems.forEach(function (item) {
          if (filterValue === 'all' || item.classList.contains(filterValue)) {
            item.classList.remove('hidden');
            setTimeout(() => {
              item.classList.remove('opacity-0', 'scale-95');
              item.classList.add('opacity-100', 'scale-100');
            }, 10);
          } else {
            item.classList.remove('opacity-100', 'scale-100');
            item.classList.add('opacity-0', 'scale-95');
            setTimeout(() => item.classList.add('hidden'), 300);
          }
        });
      });
    });
  }


  const track = document.getElementById('testimonialTrack');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  if (track && prevBtn && nextBtn) {
    let currentIndex = 0;
    const cards = track.querySelectorAll('.testimonial-card');
    const total = cards.length;

    function goTo(index) {
      currentIndex = (index + total) % total;
      track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';
    }

    prevBtn.addEventListener('click', function () { goTo(currentIndex - 1); });
    nextBtn.addEventListener('click', function () { goTo(currentIndex + 1); });

    let autoplay = setInterval(function () { goTo(currentIndex + 1); }, 5000);

    [prevBtn, nextBtn].forEach(function (btn) {
      btn.addEventListener('click', function () {
        clearInterval(autoplay);
        autoplay = setInterval(function () { goTo(currentIndex + 1); }, 5000);
      });
    });
  }

  const checkboxes = document.querySelectorAll('.AuditCheckbox');
  const progressBar = document.getElementById('ProgressBar');
  const progressText = document.getElementById('ProgressText');
  const checklistMsg = document.getElementById('ChecklistMessage');
  const checklistCta = document.getElementById('ChecklistCta');

  if (checkboxes.length > 0 && progressBar) {
    function updateProgress() {
      const total = checkboxes.length;
      const checked = document.querySelectorAll('.AuditCheckbox:checked').length;
      const pct = Math.round((checked / total) * 100);

      progressBar.style.width = pct + '%';
      progressText.textContent = pct + '%';

      const inactiveClasses = ['bg-slate-300', 'text-slate-700', 'dark:bg-slate-700', 'dark:text-slate-300', 'pointer-events-none', 'opacity-80'];
      const activeClasses = ['bg-blue-700', 'text-white', 'hover:bg-blue-800'];

      if (pct === 0) {
        checklistMsg.textContent = 'Check a few boxes to see your status...';
        checklistCta.classList.remove(...activeClasses);
        checklistCta.classList.add(...inactiveClasses);
      } else {
        if (pct < 50) {
          checklistMsg.textContent = 'You\'re just getting started — there\'s work to do.';
        } else if (pct < 100) {
          checklistMsg.textContent = 'Good progress! A few gaps remain before your audit.';
        } else {
          checklistMsg.textContent = '🎉 Great! You look ready. Let\'s confirm with our experts.';
        }

        checklistCta.classList.remove(...inactiveClasses);
        checklistCta.classList.add(...activeClasses);
      }
    }

    checkboxes.forEach(function (cb) {
      cb.addEventListener('change', updateProgress);
    });
  }

  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function () {
      const action = form.getAttribute('action') || window.location.pathname;
      trackEvent('form_submit', { form_action: action });
    });
  });

  document.querySelectorAll('a[href*="contact.php"], a[href*="download_id"], a[href*="satisfaction.php"]').forEach(function (link) {
    link.addEventListener('click', function () {
      const href = link.getAttribute('href') || '';
      let eventName = 'cta_click';
      if (href.includes('download_id')) eventName = 'case_study_download';
      if (href.includes('satisfaction.php')) eventName = 'satisfaction_link_click';
      trackEvent(eventName, { link_url: href, link_text: (link.textContent || '').trim().slice(0, 80) });
    });
  });

  const readButton = document.getElementById('ReadPageButton');
  if (readButton && 'speechSynthesis' in window) {
    const readButtonLabel = readButton.querySelector('span');

    readButton.addEventListener('click', function () {
      if (window.speechSynthesis.speaking) {
        window.speechSynthesis.cancel();
        readButton.setAttribute('aria-pressed', 'false');
        readButton.classList.remove('w-36');
        if (readButtonLabel) readButtonLabel.textContent = 'Read Page';
        trackEvent('text_to_speech_stop');
        return;
      }

      const source = document.querySelector('main') || document.body;
      const text = source.innerText.replace(/\s+/g, ' ').trim().slice(0, 5000);
      if (!text) return;

      const utterance = new SpeechSynthesisUtterance(text);
      utterance.rate = 0.95;
      utterance.onend = function () {
        readButton.setAttribute('aria-pressed', 'false');
        readButton.classList.remove('w-36');
        if (readButtonLabel) readButtonLabel.textContent = 'Read Page';
      };

      window.speechSynthesis.speak(utterance);
      readButton.setAttribute('aria-pressed', 'true');
      readButton.classList.add('w-36');
      if (readButtonLabel) readButtonLabel.textContent = 'Stop';
      trackEvent('text_to_speech_start');
    });
  } else if (readButton) {
    readButton.hidden = true;
  }


});

function openVideoModal(url) {
  const modal = document.getElementById('videoModal');
  const iframe = document.getElementById('videoIframe');


  let videoId = "";
  if (url.includes("v=")) {
    videoId = url.split("v=")[1].split("&")[0];
  } else if (url.includes("youtu.be/")) {
    videoId = url.split("youtu.be/")[1];
  }

  if (videoId) {
    iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
  } else {
    console.error("Invalid YouTube URL provided.");
  }
}

function closeVideoModal() {
  const modal = document.getElementById('videoModal');
  const iframe = document.getElementById('videoIframe');

  modal.classList.add('hidden');
  modal.classList.remove('flex');
  iframe.src = "";
  document.body.style.overflow = 'auto';
}

const videoModal = document.getElementById('videoModal');
if (videoModal) {
  videoModal.addEventListener('click', function (e) {
    if (e.target === this) closeVideoModal();
  });
}
