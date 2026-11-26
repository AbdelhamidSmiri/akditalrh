// Local QR rendering for MFA enrolment: the TOTP secret never leaves the server/browser.
// Usage: <div data-qr="otpauth://..."></div>  → replaced by an inline SVG.
import qrcode from 'qrcode-generator';

document.querySelectorAll('[data-qr]').forEach((el) => {
  const qr = qrcode(0, 'M');
  qr.addData(el.dataset.qr);
  qr.make();
  el.innerHTML = qr.createSvgTag({ cellSize: 6, margin: 2, scalable: true });
  const svg = el.querySelector('svg');
  if (svg) {
    svg.setAttribute('role', 'img');
    svg.setAttribute('aria-label', el.dataset.qrLabel || 'QR code');
  }
});
