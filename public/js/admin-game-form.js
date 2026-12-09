document.querySelectorAll('[data-image-preview]').forEach((preview) => {
  const input = document.getElementById(preview.dataset.imagePreview);
  const message = document.querySelector(`[data-image-preview-message="${preview.dataset.imagePreview}"]`);
  if (!input || !message) return;

  const updatePreview = () => {
    const value = input.value.trim();
    preview.classList.remove('is-visible');
    message.textContent = value ? 'Loading image preview...' : 'Paste a direct image URL to preview it.';
    preview.removeAttribute('src');

    if (!value) return;

    try {
      const url = new URL(value);
      if (!['http:', 'https:'].includes(url.protocol)) {
        message.textContent = 'Use an HTTP or HTTPS image URL.';
        return;
      }
      preview.src = url.href;
    } catch {
      message.textContent = 'Enter a valid HTTP or HTTPS image URL.';
    }
  };

  preview.addEventListener('load', () => {
    preview.classList.add('is-visible');
    message.textContent = 'Image preview';
  });
  preview.addEventListener('error', () => {
    preview.classList.remove('is-visible');
    message.textContent = 'Image could not be loaded from this URL.';
  });
  input.addEventListener('input', updatePreview);
  if (preview.getAttribute('src')) {
    message.textContent = 'Loading image preview...';
    if (preview.complete) {
      preview.classList.toggle('is-visible', preview.naturalWidth > 0);
      message.textContent = preview.naturalWidth > 0
        ? 'Image preview'
        : 'Image could not be loaded from this URL.';
    }
  }
});

const galleryInput = document.getElementById('galleryUrls');
const galleryPreviews = document.querySelector('[data-gallery-previews]');

if (galleryInput && galleryPreviews) {
  const renderGalleryPreviews = () => {
    galleryPreviews.replaceChildren();

    const urls = [...new Set(galleryInput.value
      .split(/\r?\n/)
      .map((url) => url.trim())
      .filter(Boolean))];

    if (urls.length === 0) {
      galleryPreviews.textContent = 'Screenshot previews will appear here.';
      galleryPreviews.classList.remove('has-previews');
      return;
    }

    galleryPreviews.classList.add('has-previews');

    urls.forEach((value, index) => {
      const card = document.createElement('div');
      card.className = 'gallery-url-preview';

      const image = document.createElement('img');
      image.alt = `Screenshot preview ${index + 1}`;
      image.loading = 'lazy';

      const caption = document.createElement('span');
      caption.textContent = `Screenshot ${index + 1}`;

      try {
        const url = new URL(value);
        if (!['http:', 'https:'].includes(url.protocol)) {
          throw new TypeError('Unsupported image URL protocol');
        }

        image.src = url.href;
        image.addEventListener('error', () => {
          image.classList.add('is-unavailable');
          caption.textContent = `Screenshot ${index + 1} could not be loaded`;
        }, { once: true });
      } catch {
        image.classList.add('is-unavailable');
        caption.textContent = `Screenshot ${index + 1} has an invalid URL`;
      }

      card.append(image, caption);
      galleryPreviews.append(card);
    });
  }

  galleryInput.addEventListener('input', renderGalleryPreviews);
}
