const menuToggle = document.querySelector('.menu-toggle');
const primaryNav = document.querySelector('#primary-nav');

menuToggle?.addEventListener('click', () => {
    const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isExpanded));
    menuToggle.setAttribute('aria-label', isExpanded ? 'Open navigation' : 'Close navigation');
    primaryNav?.classList.toggle('is-open', !isExpanded);
});

primaryNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.setAttribute('aria-label', 'Open navigation');
        primaryNav.classList.remove('is-open');
    });
});

const dashboardMenuToggle = document.querySelector('#dashboard-menu-toggle');
const dashboardSidebar = document.querySelector('#dashboard-sidebar');
const dashboardOverlay = document.querySelector('.dashboard-overlay');

function closeDashboardMenu() {
    dashboardSidebar?.classList.remove('is-open');
    dashboardOverlay?.classList.remove('is-visible');
    dashboardMenuToggle?.setAttribute('aria-expanded', 'false');
    dashboardMenuToggle?.setAttribute('aria-label', 'Open dashboard menu');
}

dashboardMenuToggle?.addEventListener('click', () => {
    const isExpanded = dashboardMenuToggle.getAttribute('aria-expanded') === 'true';
    dashboardMenuToggle.setAttribute('aria-expanded', String(!isExpanded));
    dashboardMenuToggle.setAttribute('aria-label', isExpanded ? 'Open dashboard menu' : 'Close dashboard menu');
    dashboardSidebar?.classList.toggle('is-open', !isExpanded);
    dashboardOverlay?.classList.toggle('is-visible', !isExpanded);
});

dashboardOverlay?.addEventListener('click', closeDashboardMenu);
dashboardSidebar?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeDashboardMenu);
});

const scanButton = document.querySelector('#scan-qr');
const scanPanel = document.querySelector('#scan-panel');
const scanMessage = document.querySelector('#scan-message');
const video = document.querySelector('#qr-video');
const codeInput = document.querySelector('#certificate-code');
const verificationMethod = document.querySelector('#verification-method');
const verificationForm = document.querySelector('.verify-form');
const stopScanButton = document.querySelector('#stop-scan');
let cameraStream;
let scanFrame;
let scanning = false;

function stopScanner() {
    scanning = false;
    if (scanFrame) {
        cancelAnimationFrame(scanFrame);
        scanFrame = undefined;
    }
    cameraStream?.getTracks().forEach((track) => track.stop());
    cameraStream = undefined;
    if (video) {
        video.srcObject = null;
    }
    if (scanPanel) {
        scanPanel.hidden = true;
    }
    scanButton?.removeAttribute('aria-pressed');
}

function getCertificateCode(value) {
    try {
        const url = new URL(value);
        const code = url.searchParams.get('certificate_code')
            || url.searchParams.get('code')
            || url.searchParams.get('token');

        return code || value;
    } catch {
        return value;
    }
}

async function scanFrameForCode(detector) {
    if (!scanning || !video || video.readyState < HTMLMediaElement.HAVE_CURRENT_DATA) {
        if (scanning) {
            scanFrame = requestAnimationFrame(() => scanFrameForCode(detector));
        }
        return;
    }

    try {
        const codes = await detector.detect(video);
        if (codes.length > 0 && codes[0].rawValue) {
            codeInput.value = getCertificateCode(codes[0].rawValue).trim();
            verificationMethod.value = 'QR_CODE';
            stopScanner();
            verificationForm?.requestSubmit();
            return;
        }
    } catch {
        stopScanner();
        if (scanMessage) {
            scanMessage.textContent = 'Could not read that QR code. Please enter the certificate ID instead.';
        }
        return;
    }

    scanFrame = requestAnimationFrame(() => scanFrameForCode(detector));
}

scanButton?.addEventListener('click', async () => {
    if (!('BarcodeDetector' in window) || !navigator.mediaDevices?.getUserMedia) {
        if (scanPanel) {
            scanPanel.hidden = false;
        }
        if (scanMessage) {
            scanMessage.textContent = 'QR scanning is not supported by this browser. Please enter the certificate ID manually.';
        }
        return;
    }

    try {
        const detector = new window.BarcodeDetector({ formats: ['qr_code'] });
        cameraStream = await navigator.mediaDevices.getUserMedia({
            audio: false,
            video: { facingMode: { ideal: 'environment' } },
        });
        video.srcObject = cameraStream;
        await video.play();
        scanning = true;
        scanPanel.hidden = false;
        scanButton.setAttribute('aria-pressed', 'true');
        scanMessage.textContent = 'Point your camera at the certificate QR code.';
        scanFrame = requestAnimationFrame(() => scanFrameForCode(detector));
    } catch (error) {
        stopScanner();
        scanPanel.hidden = false;
        scanMessage.textContent = error.name === 'NotAllowedError'
            ? 'Camera access was denied. Please allow camera access or enter the certificate ID manually.'
            : 'Could not start the camera. Please enter the certificate ID manually.';
    }
});

stopScanButton?.addEventListener('click', stopScanner);

window.addEventListener('pagehide', stopScanner);
verificationForm?.addEventListener('submit', stopScanner);
