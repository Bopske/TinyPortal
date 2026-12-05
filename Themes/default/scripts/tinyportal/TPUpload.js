function tpUploadHasAllowedExtension(filename, accept) {
    const dot = filename.lastIndexOf('.');
    return dot !== -1 && accept.split(',').includes(filename.slice(dot).toLowerCase());
}

const tpUploadInputSelector = 'input[type="file"][data-tp-upload-type-error]';

async function tpUploadQuicklistImage(input, file) {
    const form = input.form;
    const data = new FormData();
    data.append('image', file);
    data.append(input.dataset.tpSessionVar, input.dataset.tpSessionId);

    input.disabled = true;
    try {
        const response = await fetch(input.dataset.tpQuicklistUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: data,
        });
        if (!response.ok) {
            throw new Error('Image upload failed');
        }

        const result = await response.json();
        if ((result.success !== true && result.success !== 'true') || typeof result.data !== 'string' || !result.data) {
            throw new Error('Invalid image upload response');
        }

        const imageUrl = new URL(result.data, document.baseURI);
        const filename = imageUrl.pathname.split('/').pop();
        for (const list of form.querySelectorAll('.tp_quicklist .tp_thumb')) {
            if (Array.from(list.querySelectorAll('img')).some((image) => image.src === imageUrl.href)) {
                continue;
            }

            const image = document.createElement('img');
            image.src = imageUrl.href;
            image.alt = filename;
            image.title = filename;
            list.append(image);
        }
    } catch {
        alert(input.dataset.tpUploadFailed);
    } finally {
        input.value = '';
        input.disabled = false;
    }
}

async function tpUploadArticleIcon(input, file) {
    const form = input.form;
    const data = new FormData();
    data.append('image', file);
    data.append(input.dataset.tpSessionVar, input.dataset.tpSessionId);

    const preventSubmit = (event) => {
        event.preventDefault();
        event.stopImmediatePropagation();
    };
    form.addEventListener('submit', preventSubmit, true);
    input.disabled = true;

    try {
        const response = await fetch(input.dataset.tpArticleIconUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: data,
        });
        if (!response.ok) {
            throw new Error('Article icon upload failed');
        }
        const {filename, url} = await response.json();
        if (typeof filename !== 'string' || !filename || typeof url !== 'string' || !url) {
            throw new Error('Invalid article icon upload response');
        }

        const select = form.querySelector('#tp_article_illustration');
        if (select) {
            select.add(new Option(filename, filename, false, true));
            select.dispatchEvent(new Event('change', {bubbles: true}));
            form.querySelector('#tp-illu').src = url;
            form.querySelector('.tp_article_icon img').src = url;
        } else {
            const list = document.getElementById('tp_article_icon_list');
            const template = document.getElementById('tp_article_icon_template');
            const card = template.content.cloneNode(true);
            const image = card.querySelector('img');
            image.src = url;
            image.alt = filename;
            image.title = filename;
            card.querySelector('[name="tp_article_delete_icon"]').value = filename;
            card.querySelector('[data-tp-icon-filename]').textContent = filename;
            list.prepend(card);
        }
    } catch {
        alert(input.dataset.tpUploadFailed);
    } finally {
        input.value = '';
        input.disabled = false;
        form.removeEventListener('submit', preventSubmit, true);
    }
}

document.addEventListener('change', async (event) => {
    const input = event.target;
    if (!input.matches(tpUploadInputSelector)) {
        return;
    }

    const file = input.files[0];
    const invalid = file && !tpUploadHasAllowedExtension(file.name, input.accept);
    input.setCustomValidity(invalid ? input.dataset.tpUploadTypeError : '');
    if (invalid) {
        input.reportValidity();
    } else if (file && input.dataset.tpArticleIconUrl) {
        await tpUploadArticleIcon(input, file);
    } else if (file && input.dataset.tpQuicklistUrl) {
        await tpUploadQuicklistImage(input, file);
    } else if (file && input.hasAttribute('data-tp-upload-auto-submit')) {
        const invalidUpload = input.form.querySelector(tpUploadInputSelector + ':invalid');
        if (invalidUpload) {
            invalidUpload.reportValidity();
        } else {
            input.form.submit();
        }
    }
});

document.addEventListener('reset', (event) => {
    event.target.querySelectorAll(tpUploadInputSelector).forEach((input) => input.setCustomValidity(''));
});

const tpCreateDownloadTopic = document.getElementById('create_topic');
if (tpCreateDownloadTopic) {
    const topicOptions = tpCreateDownloadTopic.form.querySelectorAll('[data-tp-download-topic-option]');
    const updateTopicOptions = () => {
        for (const option of topicOptions) {
            option.hidden = !tpCreateDownloadTopic.checked;
        }
    };

    updateTopicOptions();
    tpCreateDownloadTopic.addEventListener('change', updateTopicOptions);
    window.addEventListener('pageshow', updateTopicOptions);
}
