document.addEventListener('DOMContentLoaded', () => {
  const drawAboutBlur = (canvas) => {
    const context = canvas.getContext('2d');

    if (!context) {
      return;
    }

    const rect = canvas.getBoundingClientRect();
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const width = Math.max(Math.round(rect.width), 1);
    const height = Math.max(Math.round(rect.height), 1);

    canvas.width = Math.round(width * dpr);
    canvas.height = Math.round(height * dpr);

    const viewBoxWidth = 2684;
    const viewBoxHeight = 2381;
    const scaleX = width / viewBoxWidth;
    const scaleY = height / viewBoxHeight;
    const blur = 100 * ((scaleX + scaleY) / 2);

    context.setTransform(dpr, 0, 0, dpr, 0, 0);
    context.clearRect(0, 0, width, height);
    context.save();
    context.scale(scaleX, scaleY);
    context.globalAlpha = 0.6;
    context.filter = `blur(${blur}px)`;
    context.transform(0.999968, 0.0079428, 0.0079428, -0.999968, 192.163, 2171.35);

    const gradient = context.createLinearGradient(1141.62, 0, 1141.62, 1980.44);
    gradient.addColorStop(0, '#0B0B0B');
    gradient.addColorStop(0.451923, 'rgba(11, 11, 11, 0.3)');
    gradient.addColorStop(0.783654, '#232B1A');
    gradient.addColorStop(1, '#42522E');

    context.fillStyle = gradient;
    context.beginPath();
    context.ellipse(1141.62, 990.218, 1141.62, 990.218, 0, 0, Math.PI * 2);
    context.fill();
    context.restore();
  };

  document.querySelectorAll('.about__blur, .community__blur, .merch__blur').forEach((canvas) => {
    if (!(canvas instanceof HTMLCanvasElement)) {
      return;
    }

    drawAboutBlur(canvas);

    if ('ResizeObserver' in window) {
      const observer = new ResizeObserver(() => {
        drawAboutBlur(canvas);
      });

      observer.observe(canvas);
    } else {
      window.addEventListener('resize', () => {
        drawAboutBlur(canvas);
      });
    }
  });

  document.querySelectorAll('.dropdown').forEach((dropdown) => {
    const button = dropdown.querySelector('.dropdown__title');

    if (!button) {
      return;
    }

    button.setAttribute('aria-expanded', dropdown.classList.contains('active') ? 'true' : 'false');

    button.addEventListener('click', () => {
      const isActive = dropdown.classList.toggle('active');

      button.setAttribute('aria-expanded', isActive ? 'true' : 'false');
    });
  });

  document.addEventListener('click', (event) => {
    document.querySelectorAll('.dropdown.active').forEach((dropdown) => {
      if (dropdown.contains(event.target)) {
        return;
      }

      dropdown.classList.remove('active');
      dropdown.querySelector('.dropdown__title')?.setAttribute('aria-expanded', 'false');
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
      return;
    }

    document.querySelectorAll('.dropdown.active').forEach((dropdown) => {
      dropdown.classList.remove('active');
      dropdown.querySelector('.dropdown__title')?.setAttribute('aria-expanded', 'false');
    });
  });

  document.querySelectorAll('.header__burger').forEach((burger) => {
    const button = burger.querySelector('.header__burger__button');

    if (!button) {
      return;
    }

    button.setAttribute('aria-expanded', burger.classList.contains('active') ? 'true' : 'false');

    button.addEventListener('click', () => {
      const isActive = burger.classList.toggle('active');

      button.setAttribute('aria-expanded', isActive ? 'true' : 'false');
    });
  });

  document.querySelectorAll('.hero__content').forEach((gallery) => {
    const mainImages = Array.from(gallery.querySelectorAll('.hero__content__image img'));
    const thumbnails = Array.from(gallery.querySelectorAll('.hero__content__navigation__images__item'));
    const prevButton = gallery.querySelector('.hero__content__navigation__list ._prev');
    const nextButton = gallery.querySelector('.hero__content__navigation__list ._next');
    const title = gallery.querySelector('[data-hero-title]');
    const length = gallery.querySelector('[data-hero-length]');
    const material = gallery.querySelector('[data-hero-material]');
    const label = gallery.querySelector('[data-hero-label]');
    const link = gallery.querySelector('[data-hero-link]');
    const slidesCount = Math.max(mainImages.length, thumbnails.length);
    const autoplayDelay = 8500;
    const autoplayEnabled = slidesCount > 1;

    if (!slidesCount) {
      return;
    }

    let activeIndex = 0;
    let autoplayFrame = null;
    let autoplayStartedAt = 0;

    mainImages.forEach((image, index) => {
      const thumbnail = thumbnails[index];

      if (thumbnail && !thumbnail.getAttribute('src') && image.getAttribute('src')) {
        thumbnail.setAttribute('src', image.getAttribute('src'));
      }

      if (thumbnail && !image.getAttribute('src') && thumbnail.getAttribute('src')) {
        image.setAttribute('src', thumbnail.getAttribute('src'));
      }
    });

    const setActiveSlide = (index) => {
      activeIndex = (index + slidesCount) % slidesCount;

      mainImages.forEach((image, imageIndex) => {
        const isActive = imageIndex === activeIndex;

        image.classList.toggle('is-active', isActive);
        image.setAttribute('aria-hidden', isActive ? 'false' : 'true');
      });

      thumbnails.forEach((thumbnail, thumbnailIndex) => {
        const isActive = thumbnailIndex === activeIndex;

        thumbnail.classList.toggle('is-active', isActive);
        thumbnail.setAttribute('aria-current', isActive ? 'true' : 'false');
        thumbnail.style.setProperty('--hero-gallery-progress', '0%');
      });

      const activeImage = mainImages[activeIndex];

      if (activeImage) {
        const labelText = activeImage.dataset.label || '';

        if (title) {
          title.textContent = activeImage.dataset.title || '';
        }

        if (length) {
          length.textContent = activeImage.dataset.length || '';
        }

        if (material) {
          material.textContent = activeImage.dataset.material || '';
        }

        if (label) {
          label.textContent = labelText;
          label.hidden = !labelText;
        }

        if (link && activeImage.dataset.url) {
          link.setAttribute('href', activeImage.dataset.url);
        }
      }
    };

    const stopAutoplay = () => {
      if (autoplayFrame) {
        cancelAnimationFrame(autoplayFrame);
        autoplayFrame = null;
      }
    };

    const startAutoplay = () => {
      if (!autoplayEnabled) {
        return;
      }

      stopAutoplay();
      autoplayStartedAt = performance.now();

      const tick = (timestamp) => {
        const progress = Math.min((timestamp - autoplayStartedAt) / autoplayDelay, 1);
        const activeThumbnail = thumbnails[activeIndex];

        if (activeThumbnail) {
          activeThumbnail.style.setProperty('--hero-gallery-progress', `${progress * 100}%`);
        }

        if (progress >= 1) {
          setActiveSlide(activeIndex + 1);
          autoplayStartedAt = timestamp;
        }

        autoplayFrame = requestAnimationFrame(tick);
      };

      autoplayFrame = requestAnimationFrame(tick);
    };

    const goToSlide = (index) => {
      setActiveSlide(index);
      startAutoplay();
    };

    thumbnails.forEach((thumbnail, index) => {
      thumbnail.setAttribute('aria-label', `Показать изображение ${index + 1}`);

      thumbnail.addEventListener('click', () => {
        goToSlide(index);
      });

      thumbnail.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          goToSlide(index);
        }
      });
    });

    prevButton?.addEventListener('click', () => {
      goToSlide(activeIndex - 1);
    });

    nextButton?.addEventListener('click', () => {
      goToSlide(activeIndex + 1);
    });

    setActiveSlide(0);
    startAutoplay();
  });

  const merchList = document.querySelector('.merch-list');
  const ScrollTriggerPlugin = window.ScrollTrigger || window.gsap?.plugins?.ScrollTrigger;

  if (merchList && window.gsap && ScrollTriggerPlugin) {
    const merchItems = Array.from(merchList.querySelectorAll('.merch__item'));
    const rootFontSize = parseFloat(window.getComputedStyle(document.documentElement).fontSize) || 16;
    const columnOffsets = [8, 16, 24];
    const itemsPerRow = 3;

    gsap.registerPlugin(ScrollTriggerPlugin);

    const merchTimeline = gsap.timeline({
      scrollTrigger: {
        trigger: merchList,
        start: 'top bottom',
        end: 'center top',
        scrub: true,
        markers: false,
        invalidateOnRefresh: true,
      },
    });

    for (let rowStart = 0; rowStart < merchItems.length; rowStart += itemsPerRow) {
      const rowItems = merchItems.slice(rowStart, rowStart + itemsPerRow);
      const animatedRowItems = rowStart === 0 ? rowItems.slice(1) : rowItems;
      const rowIndex = rowStart / itemsPerRow;

      if (!animatedRowItems.length) {
        continue;
      }

      merchTimeline.fromTo(
        animatedRowItems,
        {
          y: (_, item) => columnOffsets[merchItems.indexOf(item) % columnOffsets.length] * rootFontSize,
        },
        {
          y: 0,
          ease: 'none',
          duration: 0.75,
        },
        rowIndex * 0.55
      );
    }

    window.addEventListener('load', () => {
      ScrollTriggerPlugin.refresh();
    });
  }
});
