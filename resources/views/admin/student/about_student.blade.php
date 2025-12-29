{{-- resources/views/students/show.blade.php --}}
@extends('layouts.app')

@section('content_one')
<div class="content-body">
    <div class="container-fluid">
        <div class="page-header d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-0">Student Details</h3>
                <small class="text-muted">Profile & contact information</small>
            </div>

            <div>
                {{-- Primary: Server-side PDF (recommended) --}}
                <a id="serverDownloadBtn"
                   href="{{ route('students.download', $student->id) }}"
                   target="_blank"
                   class="btn btn-success me-2"
                   title="Download server-generated PDF (recommended)">
                    ⤓ Download PDF
                </a>


                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Back to list</a>
            </div>
        </div>

        <div id="receiptContainer"
             style="width: 190mm; max-width: 100%; margin: 0 auto; position: relative; box-sizing: border-box; background-color: #fff;">

            <div class="card mt-3"
                 style="font-family: sans-serif; border: 1px solid #111; padding: 12px; background:transparent; position:relative; z-index:2;">

                <div style="padding:8px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
                        <div style="width:140px; display:flex; align-items:center; justify-content:flex-start;">
                            @php
                                $smallImg = $student->profile_image ? asset('uploads/'.$student->profile_image) : asset('images/avatar-placeholder.png');
                            @endphp
                            <img src="{{ $smallImg }}" alt="Student" style="width:120px; height:120px; object-fit:cover; border-radius:6px; border:1px solid #ddd; background:#fff;" crossorigin="anonymous">
                        </div>

                        <div style="flex:1; text-align:center; padding:4px 8px;">
                            <h1 style="font-size:28px; margin:0; font-weight:800; letter-spacing:2px; text-transform:uppercase;">INDIAN PUBLIC SCHOOL</h1>
                            <div style="margin-top:6px; font-size:13px;">
                                <div style="font-size:14px; font-weight:600;">Naugawa Chowk, Yogapatti - 845452</div>
                                <div>Mob. 9771782335, 9931482335 &nbsp;|&nbsp; <a href="https://ipsyogapatti.com/" target="_blank" rel="noopener">https://ipsyogapatti.com/</a></div>
                            </div>
                        </div>

                        <div style="width:140px; display:flex; align-items:center; justify-content:flex-end;">
                            <img src="{{ asset('frontend/img/ips.png') }}" alt="Logo" style="width:120px; height:120px; object-fit:contain; border-radius:6px; border:1px solid #eee; padding:6px; background:#fff;" crossorigin="anonymous">
                        </div>
                    </div>

                    <div style="border-top:2px solid #111; margin-top:10px;"></div>
                </div>

                <div class="card-body" style="padding-top:12px; background: rgba(255,255,255,0.95); position:relative; z-index:3;">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <h5 class="mb-2">{{ $student->first_name }} {{ $student->last_name }}</h5>
                            <p class="mb-1"><strong>Admission #:</strong> {{ $student->admission_number ?? '-' }}</p>
                            <p class="mb-1"><strong>Class:</strong> {{ $student->class ?? ($student->sclass->class_name_in_words ?? '-') }}</p>
                            <p class="mb-1"><strong>Roll No:</strong> {{ $student->roll_number ?? '-' }}</p>
                        </div>

                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>DOB</strong>
                                    <div>{{ optional($student->dob) ? \Carbon\Carbon::parse($student->dob)->format('d M, Y') : '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <strong>Gender</strong>
                                    <div>{{ $student->gender ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <strong>Blood Group</strong>
                                    <div>{{ $student->blood_group ?? '-' }}</div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mt-3">Parent / Guardian</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Father</strong>
                                    <div>{{ $parent_info->father_name ?? '-' }}</div>
                                    <small class="text-muted">{{ $parent_info->father_mobile_number ?? '-' }} | {{ $parent_info->father_email ?? '-' }}</small>
                                </div>
                                <div class="col-md-4">
                                    <strong>Mother</strong>
                                    <div>{{ $parent_info->mother_name ?? '-' }}</div>
                                    <small class="text-muted">{{ $parent_info->mother_mobile_number ?? '-' }} | {{ $parent_info->mother_email ?? '-' }}</small>
                                </div>
                                <div class="col-md-4">
                                    <strong>Father Occupation</strong>
                                    <div>{{ $parent_info->father_occupation ?? '-' }}</div>
                                    <strong class="d-block mt-2">Mother Occupation</strong>
                                    <div>{{ $parent_info->mother_occupation ?? '-' }}</div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mt-3">Address</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Permanent</strong>
                                    <div>{{ $address->permanent_address ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <strong>Current</strong>
                                    <div>{{ $address->current_address ?? '-' }}</div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mt-3">Bank Details</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Account Number</strong>
                                    <div>{{ $bank_info->account_number ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <strong>Account Holder</strong>
                                    <div>{{ $bank_info->account_holder_name ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <strong>IFSC</strong>
                                    <div>{{ $bank_info->ifsc_code ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div> {{-- #receiptContainer --}}
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"
        integrity="sha512-YcsIP3fZb6b2E3VQmB9t8m5Vx2/4YgV1VzL3Q5wWbqkBHzQkN1bXw2g+JZk0x5k5G2u7p8fG2r2K7l+6VY2QvA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<style>
/* === watermark & print styles === */

/* watermark element (hidden on screen) */
#printWatermark {
  position: absolute;
  left: 50%;
  top: 50%;
  width: 320px;
  height: 320px;
  transform: translate(-50%, -50%) rotate(-8deg);
  display: none; /* visible only when printing / generating PDF */
  pointer-events: none;
  z-index: 9999;
  opacity: 0.12;
}

/* SVG circle text will use blue stroke/fill */
#printWatermark svg { width:100%; height:100%; }

/* When preparing for PDF (JS will add class .with-watermark to #receiptContainer) */
#receiptContainer.with-watermark #printWatermark { display: block; }

/* Hide interactive UI for print / PDF */
@media print {
  .page-header,
  .page-header ~ * .btn, /* any buttons in header */
  /* hide the Edit/Back/Download controls */
  a.btn, button.btn { display:none !important; }
  /* hide icons/images at the left and right of header */
  #receiptContainer img[alt="Student"], #receiptContainer img[alt="Logo"] { display:none !important; }

  /* hide decorative card border/shadow for cleaner print */
  .card { border: none !important; box-shadow: none !important; }

  /* show watermark for print */
  #printWatermark { display:block !important; }

  /* ensure only receipt content prints */
  body * { visibility: hidden; }
  #receiptContainer, #receiptContainer * { visibility: visible; }
  #receiptContainer { position: absolute; left: 0; top: 0; width: 190mm !important; box-sizing: border-box; }
}

/* For html2pdf capture: hide side columns while capturing (JS also toggles) */
#receiptContainer.collapse-sides img[alt="Student"],
#receiptContainer.collapse-sides img[alt="Logo"],
#receiptContainer.collapse-sides .col-md-3:first-child {
    display: none !important;
}

/* ensure watermark sits above receipt content when exported */
#receiptContainer { position: relative; }

/* small spinner inside button (keeps your previous visual) */
.btn-spinner { display:inline-flex; align-items:center; gap:8px; }
.btn-spinner .spinner { width:16px; height:16px; border:2px solid rgba(255,255,255,0.3); border-top-color:#fff; border-radius:50%; animation:spin .9s linear infinite; display:inline-block; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>

<!-- circular stamp SVG (blue) inserted inside receipt container so html2pdf picks it up -->
<div id="printWatermark" aria-hidden="true">
  <!-- SVG: circular ring + inner text repeated -->
  <svg viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet">
    <!-- outer circle -->
    <circle cx="250" cy="250" r="140" fill="none" stroke="#1976d2" stroke-width="18" />
    <!-- inner text circular path (top) -->
    <defs>
      <path id="txtPath" d="M110,250 a140,140 0 1,1 280,0 a140,140 0 1,1 -280,0" />
    </defs>

    <!-- top arced text -->
    <g transform="translate(0,0)">
      <text font-size="26" font-family="Arial, sans-serif" fill="#1976d2" font-weight="700">
        <textPath href="#txtPath" startOffset="6%" textLength="380">IPS — NAUGAWA — IPS — NAUGAWA</textPath>
      </text>
    </g>

    <!-- center bold label -->
    <text x="250" y="260" text-anchor="middle" font-size="34" font-family="Arial, sans-serif" fill="#1976d2" font-weight="800" letter-spacing="2">IPS</text>
    <text x="250" y="295" text-anchor="middle" font-size="16" font-family="Arial, sans-serif" fill="#1976d2" font-weight="600">NAUGAWA</text>
  </svg>
</div>

<script>
(function () {
    // get elements
    const clientBtn = document.getElementById('clientDownloadBtn');
    const serverBtn = document.getElementById('serverDownloadBtn');
    const receipt = document.getElementById('receiptContainer');
    const watermarkEl = document.getElementById('printWatermark');

    // ensure watermark node is inside the receipt container (so html2pdf picks it up).
    if (receipt && watermarkEl && watermarkEl.parentNode !== receipt) {
        receipt.appendChild(watermarkEl);
    }

    // Helper: show watermark + hide side elements
    function prepareForExport() {
        if (!receipt) return;
        receipt.classList.add('with-watermark', 'collapse-sides');
        // small inline style tweak to force A4 width mapping
        receipt.style.width = '190mm';
    }
    function restoreAfterExport() {
        if (!receipt) return;
        receipt.classList.remove('with-watermark', 'collapse-sides');
        receipt.style.width = '';
    }

    // PRINT button: show watermark via CSS @media print and call window.print()
    // (if you want a dedicated Print button, you can add <button id="printBtn">Print</button>)
    // I'll make serverDownloadBtn behave as "print" on Ctrl/Shift click: but keep simple: add a dedicated print trigger:
    // Add a temporary Print UI if not present
    let printBtn = document.querySelector('#printBtn');
    if (!printBtn) {
        printBtn = document.createElement('button');
        printBtn.id = 'printBtn';
        printBtn.type = 'button';
        printBtn.className = 'btn btn-outline-primary me-2';
        printBtn.innerText = '🖨️ Print';
        // append before Back button area (try to find the header button group)
        const header = document.querySelector('.page-header > div:last-child') || document.querySelector('.page-header');
        if (header) header.appendChild(printBtn);
    }

    printBtn.addEventListener('click', function () {
        prepareForExport();
        // allow layout to settle so @media print picks the watermark
        setTimeout(function () {
            window.print();
            // restore after a bit (print dialog may block; timeout ensures class removed when user returns)
            setTimeout(restoreAfterExport, 800);
        }, 200);
    });

    // CLIENT PDF (html2pdf) button
    if (clientBtn) {
        clientBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const btn = clientBtn;
            btn.disabled = true;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="btn-spinner"><span class="spinner"></span> Preparing PDF...</span>';

            prepareForExport();

            // filename generation (blade fills student data)
            const name = "{{ preg_replace('/\\s+/', '_', $student->first_name . '_' . $student->last_name) }}";
            const roll = "{{ $student->roll_number ?? 'na' }}";
            const ts = (new Date()).toISOString().slice(0,19).replace(/[:T]/g,'-');
            const filename = `${name}_${roll}_${ts}.pdf`;

            const opt = {
                margin:       [8, 8, 10, 8],
                filename:     filename,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  {
                    scale: 2.5,
                    useCORS: true,
                    logging: false,
                    scrollY: 0
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            // small delay to ensure watermark & collapse classes applied
            setTimeout(() => {
                html2pdf().set(opt).from(receipt).save().then(() => {
                    restoreAfterExport();
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }).catch(err => {
                    console.error(err);
                    restoreAfterExport();
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                    alert('PDF generation failed. Check console.');
                });
            }, 160);
        });
    }

    // SERVER download: note — server must embed watermark if you want it inside server-generated PDF.
    // Here we make server button download directly (no new tab) while passing a query param ?watermark=1
    if (serverBtn) {
        serverBtn.addEventListener('click', function (ev) {
            // prevent default anchor navigation — fetch blob and download
            ev.preventDefault();
            const url = serverBtn.getAttribute('href') || serverBtn.dataset.url;
            if (!url) { window.location = serverBtn.href; return; }

            // Ask server to include watermark by adding a query param
            const downloadUrl = url + (url.indexOf('?') === -1 ? '?watermark=1' : '&watermark=1');

            serverBtn.disabled = true;
            const old = serverBtn.innerHTML;
            serverBtn.innerHTML = '⤓ Preparing...';

            fetch(downloadUrl, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(resp => {
                if (!resp.ok) throw new Error('Server error ' + resp.status);
                return resp.blob();
            }).then(blob => {
                // filename fallback
                const name = "{{ preg_replace('/\\s+/', '_', $student->first_name . '_' . $student->last_name) }}";
                const roll = "{{ $student->roll_number ?? 'na' }}";
                const ts = new Date().toISOString().slice(0,19).replace(/[:T]/g,'-');
                const filename = `${name}_${roll}_${ts}.pdf`;

                const blobUrl = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = blobUrl;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(blobUrl);

                serverBtn.disabled = false;
                serverBtn.innerHTML = old;
            }).catch(err => {
                console.error(err);
                alert('Server download failed. If your server does not support watermarking, use the "Download (Browser)" button.');
                serverBtn.disabled = false;
                serverBtn.innerHTML = old;
            });

        });
    }

})();
</script>
@endsection



