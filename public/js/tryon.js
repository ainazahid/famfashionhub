/* ============================================================
   Fam Fashion Hub — AI Try-On client logic
   ============================================================ */

(function () {
    'use strict';

    const cfg = window.FFH_TRYON || {};
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    // ─── DOM refs ─────────────────────────────────────────────
    const tabs        = document.querySelectorAll('.ffh-tab');
    const panes       = document.querySelectorAll('.ffh-pane');

    const fileInput   = document.getElementById('ffh-file');
    const dropzone    = document.getElementById('ffh-dropzone');

    const video       = document.getElementById('ffh-video');
    const canvas      = document.getElementById('ffh-canvas');
    const startBtn    = document.getElementById('ffh-camera-start');
    const snapBtn     = document.getElementById('ffh-camera-snap');

    const previewWrap = document.getElementById('ffh-preview');
    const previewImg  = document.getElementById('ffh-preview-img');
    const previewRm   = document.getElementById('ffh-preview-remove');

    const generateBtn = document.getElementById('ffh-generate');
    const downloadBtn = document.getElementById('ffh-download');
    const placeholder = document.getElementById('ffh-placeholder');
    const loader      = document.getElementById('ffh-loader');
    const resultImg   = document.getElementById('ffh-result-img');
    const errorEl     = document.getElementById('ffh-error');

    // ─── State ────────────────────────────────────────────────
    let userImageDataUrl = null;   // data: URL of selected/captured photo
    let userImageFile    = null;   // File object if uploaded (preferred)
    let mediaStream      = null;

    // ─── Tabs ─────────────────────────────────────────────────
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;
            tabs.forEach(t => t.classList.toggle('is-active', t === tab));
            panes.forEach(p => p.classList.toggle('is-active', p.dataset.pane === target));

            // Stop camera if leaving the camera tab
            if (target !== 'camera') stopCamera();
        });
    });

    // ─── Upload ───────────────────────────────────────────────
    fileInput.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (file) handleFile(file);
    });

    ['dragenter', 'dragover'].forEach(evt => {
        dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.add('is-drag');
        });
    });
    ['dragleave', 'drop'].forEach(evt => {
        dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.remove('is-drag');
        });
    });
    dropzone.addEventListener('drop', (e) => {
        const file = e.dataTransfer.files?.[0];
        if (file && file.type.startsWith('image/')) handleFile(file);
    });

    function handleFile(file) {
        if (file.size > 8 * 1024 * 1024) {
            showError('That photo is over 8 MB. Please choose a smaller one.');
            return;
        }
        userImageFile = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            userImageDataUrl = e.target.result;
            showPreview(userImageDataUrl);
        };
        reader.readAsDataURL(file);
    }

    // ─── Camera ───────────────────────────────────────────────
    startBtn.addEventListener('click', async () => {
        try {
            mediaStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: false,
            });
            video.srcObject = mediaStream;
            startBtn.disabled = true;
            snapBtn.disabled = false;
            startBtn.textContent = 'Camera on';
        } catch (err) {
            showError('Could not access your camera: ' + err.message);
        }
    });

    snapBtn.addEventListener('click', () => {
        if (!mediaStream) return;
        const w = video.videoWidth;
        const h = video.videoHeight;
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, w, h);
        userImageDataUrl = canvas.toDataURL('image/jpeg', 0.92);
        userImageFile = null; // we'll send base64 instead
        showPreview(userImageDataUrl);
        stopCamera();
    });

    function stopCamera() {
        if (mediaStream) {
            mediaStream.getTracks().forEach(t => t.stop());
            mediaStream = null;
        }
        if (video) video.srcObject = null;
        startBtn.disabled = false;
        snapBtn.disabled  = true;
        startBtn.textContent = 'Start camera';
    }

    // ─── Preview ──────────────────────────────────────────────
    function showPreview(dataUrl) {
        previewImg.src = dataUrl;
        previewWrap.hidden = false;
        generateBtn.disabled = false;
        clearError();
    }

    previewRm.addEventListener('click', () => {
        userImageDataUrl = null;
        userImageFile = null;
        previewImg.src = '';
        previewWrap.hidden = true;
        generateBtn.disabled = true;
        if (fileInput) fileInput.value = '';
    });

    // ─── Generate ─────────────────────────────────────────────
    generateBtn.addEventListener('click', async () => {
        if (!userImageDataUrl && !userImageFile) {
            showError('Please add a photo first.');
            return;
        }

        clearError();
        placeholder.hidden = true;
        resultImg.hidden = true;
        downloadBtn.hidden = true;
        loader.hidden = false;
        generateBtn.disabled = true;
        generateBtn.textContent = 'Generating…';

        try {
            const fd = new FormData();
            fd.append('product_image_url', cfg.productImageUrl);
            fd.append('product_name', cfg.productName);
            if (cfg.productCategory) fd.append('product_category', cfg.productCategory);

            if (userImageFile) {
                fd.append('user_image', userImageFile);
            } else {
                fd.append('user_image_base64', userImageDataUrl);
            }

            const res = await fetch(cfg.generateUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: fd,
            });

            const data = await res.json();

            if (!res.ok || !data.success) {
                throw new Error(data.error || 'Something went wrong. Please try again.');
            }

            resultImg.src = data.image;
            resultImg.hidden = false;
            downloadBtn.href = data.image;
            downloadBtn.hidden = false;
        } catch (err) {
            placeholder.hidden = false;
            showError(err.message);
        } finally {
            loader.hidden = true;
            generateBtn.disabled = false;
            generateBtn.textContent = 'Try It On';
        }
    });

    // ─── Errors ───────────────────────────────────────────────
    function showError(msg) {
        errorEl.textContent = msg;
        errorEl.hidden = false;
    }

    function clearError() {
        errorEl.textContent = '';
        errorEl.hidden = true;
    }

    // Cleanup on navigation
    window.addEventListener('beforeunload', stopCamera);
})();
