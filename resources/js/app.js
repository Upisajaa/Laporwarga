document.addEventListener('change', (event) => {
    const input = event.target.closest('[data-image-preview]');

    if (!input || !input.files?.length) {
        return;
    }

    const preview = document.querySelector(input.dataset.imagePreview);
    if (!preview) {
        return;
    }

    preview.replaceChildren(...Array.from(input.files, (file) => {
        const image = document.createElement('img');
        image.className = 'h-24 w-24 rounded-xl object-cover';
        image.alt = file.name;
        image.src = URL.createObjectURL(file);
        return image;
    }));
});
