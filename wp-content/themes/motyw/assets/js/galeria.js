document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.nocleg__galeria').forEach(gallery => {
    const links = [...gallery.querySelectorAll('[data-gallery-image]')];
    const dialog = gallery.querySelector('[data-gallery-dialog]');
    if (!links.length || !dialog?.showModal) return;

    const image = dialog.querySelector('[data-gallery-current]');
    const count = dialog.querySelector('[data-gallery-count]');
    let index = 0;

    function show(next) {
      index = (next + links.length) % links.length;
      image.src = links[index].href;
      image.alt = links[index].querySelector('img')?.alt || '';
      count.textContent = `Zdjęcie ${index + 1} z ${links.length}`;
    }

    links.forEach((link, position) => {
      link.addEventListener('click', event => {
        event.preventDefault();
        show(position);
        dialog.showModal();
      });
    });

    dialog.querySelector('[data-gallery-prev]').addEventListener('click', () => show(index - 1));
    dialog.querySelector('[data-gallery-next]').addEventListener('click', () => show(index + 1));
    dialog.querySelector('[data-gallery-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
      if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('keydown', event => {
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        show(index - 1);
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        show(index + 1);
      }
    });
  });

  document.querySelectorAll('.mphb_sc_search_results-wrapper .mphb-room-type-images').forEach(gallery => {
    const main = gallery.querySelector('.mphb-gallery-main-slider');
    if (!main || typeof HTMLDialogElement === 'undefined' || !HTMLDialogElement.prototype.showModal) return;

    const links = [...main.querySelectorAll('.gallery-item:not(.clone) a')];
    const photos = [...new Map(links.map(link => [link.href, {
      src: link.href,
      alt: link.querySelector('img')?.alt || ''
    }])).values()];
    if (!photos.length) return;

    const dialog = document.createElement('dialog');
    dialog.className = 'nocleg__lightbox';
    dialog.setAttribute('aria-label', 'Galeria zdjęć noclegu');
    dialog.innerHTML = '<button class="nocleg__lightbox-zamknij" type="button" aria-label="Zamknij galerię" data-gallery-close>×</button><button class="nocleg__lightbox-strzalka" type="button" aria-label="Poprzednie zdjęcie" data-gallery-prev>‹</button><figure><img alt="" data-gallery-current><figcaption aria-live="polite" data-gallery-count></figcaption></figure><button class="nocleg__lightbox-strzalka" type="button" aria-label="Następne zdjęcie" data-gallery-next>›</button>';
    gallery.append(dialog);

    const image = dialog.querySelector('[data-gallery-current]');
    const count = dialog.querySelector('[data-gallery-count]');
    let index = 0;
    function show(next) {
      index = (next + photos.length) % photos.length;
      image.src = photos[index].src;
      image.alt = photos[index].alt;
      count.textContent = `Zdjęcie ${index + 1} z ${photos.length}`;
    }

    main.addEventListener('click', event => {
      const link = event.target.closest('a');
      if (!link || !main.contains(link)) return;
      const position = photos.findIndex(photo => photo.src === link.href);
      if (position < 0) return;
      event.preventDefault();
      show(position);
      dialog.showModal();
    }, true);
    dialog.querySelector('[data-gallery-prev]').addEventListener('click', () => show(index - 1));
    dialog.querySelector('[data-gallery-next]').addEventListener('click', () => show(index + 1));
    dialog.querySelector('[data-gallery-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
      if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('keydown', event => {
      if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
        event.preventDefault();
        show(index + (event.key === 'ArrowLeft' ? -1 : 1));
      }
    });
  });
});
