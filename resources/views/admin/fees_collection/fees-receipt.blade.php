@extends('layouts.app')

@section('content_one')
<div class="container" id="receiptContainer" style="width: 190mm; max-width: 100%; height: fit-content; position: relative; margin: 0 auto; box-sizing: border-box;">

    <div class="card mt-3" style="font-family: sans-serif; border: 1px solid #111; padding: 12px;">

        <!-- ===== MATCHED HEADER START ===== -->
        <div class="receipt-page" style="padding: 8px;">

            <!-- Top small row: Reg No (left) and UDISE (right) -->
            <div class="header-top" style="display:flex; justify-content:space-between; align-items:flex-start; font-size:12px; margin-bottom:6px;">
                <div class="reg-no" style="text-align:left;">
                    <strong>Reg No.</strong> 20310212022111115041
                </div>
                <div class="udise" style="text-align:right;">
                    <strong>UDISE :</strong> 10011101602
                </div>
            </div>

            <!-- Main header row: left logo, centered school name block, right QR -->
            <div class="header-main" style="display:flex; align-items:center; justify-content:space-between; gap: 12px;">

                <!-- Left logo -->
                <div class="header-left" style="width: 120px; display:flex; align-items:center; justify-content:flex-start;">
                    <img src="{{ asset('frontend/img/ips.png') }}" alt="Logo" style="width: 70px; height: 70px; object-fit:contain;">
                </div>

                <!-- Center big school-name area -->
                <div class="header-center" style="flex:1; text-align:center; padding: 4px 8px;">
                    <!-- Large stamped-like name -->
                    <div style="display:inline-block;">
                        <h1 style="font-size:30px; margin:0; font-weight:800; letter-spacing:2px; text-transform:uppercase;">
                            INDIAN PUBLIC SCHOOL
                        </h1>

                        <!-- Sub-heading/address lines, centered -->
                        <div style="margin-top:6px;">
                            <div style="font-size:14px; font-weight:600;">Naugawa Chowk, Yogapatti - 845452</div>
                            <div style="font-size:13px; margin-top:3px;">
                                Mob. 9771782335, 9931482335 &nbsp;&nbsp; | &nbsp;&nbsp;
                                <a href="https://ipsyogapatti.com/" target="_blank" style="text-decoration:none; color:#007bff;">https://ipsyogapatti.com/</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right QR (or small logo/QR) -->
                @php
                    // Build public link
                    $nameSlug = rawurlencode(trim($student->first_name . '-' . $student->last_name));
                    $rollSlug = rawurlencode($student->roll_number ?? 'na');
                    $ts = now()->format('YmdHis');
                    $domain = rtrim(config('app.url', url('/')), '/');
                    $publicLink = "{$domain}/fee/{$nameSlug}-{$rollSlug}-{$ts}";

                    // Generate SVG QR server-side (simple-qrcode)
                    try {
                        $svg = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(250)->generate($publicLink);
                        $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($svg);
                    } catch (\Throwable $e) {
                        $qrSize = 250;
                        $qrDataUri = "https://chart.googleapis.com/chart?cht=qr&chs={$qrSize}x{$qrSize}&chl=" . rawurlencode($publicLink) . "&choe=UTF-8";
                    }
                @endphp

                <!-- Right: only the QR (clickable) -->
                <div class="header-right" style="width:200px; display:flex; align-items:center; justify-content:flex-end;">
                    <a href="{{ $publicLink }}" target="_blank" title="Scan to view fee details" style="display:block;">
                        <img src="{{ $qrDataUri }}" alt="QR Code"
                             style="width:140px; height:140px; border:1px solid #ccc; padding:6px; background:#fff; border-radius:4px; display:block;">
                    </a>
                </div>

            </div>

            <!-- Thin separator line below header -->
            <div style="border-top: 2px solid #111; margin-top: 10px;"></div>
        </div>
        <!-- ===== MATCHED HEADER END ===== -->

        <div class="card-body" style="padding-top: 12px;">
            <!-- Student Details -->
            <h5>Student Details:</h5>

            <div class="row mb-3" style="display:flex; flex-wrap:wrap;">
                <div class="col-md-3" style="flex: 0 0 25%; box-sizing:border-box; padding:6px;"><strong>Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</div>
                <div class="col-md-3" style="flex: 0 0 25%; box-sizing:border-box; padding:6px;"><strong>Roll Number:</strong> {{ $student->roll_number }}</div>
                <div class="col-md-3" style="flex: 0 0 25%; box-sizing:border-box; padding:6px;"><strong>Class:</strong> {{ $student->class }}</div>
                <div class="col-md-3" style="flex: 0 0 25%; box-sizing:border-box; padding:6px;"><strong>Section:</strong> {{ $student->section ?? 'N/A' }}</div>
            </div>

            @php
                $parent_info = \App\Models\ParentInformation::where('student_id', $student->id)->first();
                $parent = $parent_info ?? null;
            @endphp

            <div class="row mb-3" style="display:flex; flex-wrap:wrap;">
                <div class="col-md-3" style="flex: 0 0 50%; box-sizing:border-box; padding:6px;"><strong>Date:</strong> {{ now()->format('d M Y') }}</div>
                <div class="col-md-3" style="flex: 0 0 50%; box-sizing:border-box; padding:6px;"><strong>Admission Number:</strong> {{ $student->admission_number ?? 'N/A' }}</div>
                <div class="col-md-3" style="flex: 0 0 50%; box-sizing:border-box; padding:6px;"><strong>Father Name:</strong> {{ $parent_info->father_name ?? 'N/A' }}</div>
                {{-- <div class="col-md-3" style="flex: 0 0 50%; box-sizing:border-box; padding:6px;"><strong>Mother Name:</strong> {{ $parent->mother_name ?? 'N/A' }}</div> --}}
            </div>

            <!-- Fee Details -->
            <h5>Fee Details:</h5>
            <div style="overflow-x:auto;">
                <table class="table table-striped" style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th style="width: 5%;">#</th>
                            <th style="width: 55%;">Fees Type</th>
                            <th style="width: 20%;">Month</th>
                            <th style="width: 20%;">Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = 0;
                            $index = 1;
                        @endphp

                        @foreach ($fees as $fee)
                            @php
                                $amount = isset($fee['total']) ? floatval($fee['total']) : 0;
                                $total += $amount;
                                $months = isset($fee['months']) && is_array($fee['months']) ? implode(', ', $fee['months']) : '-';
                            @endphp
                            <tr>
                                <td>{{ $index++ }}</td>
                                <td>{{ $fee['fee_type'] ?? 'N/A' }}</td>
                                <td>{{ $months }}</td>
                                <td>₹{{ number_format($amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-right" style="text-align:right;">
                <h4 style="margin:6px 0;"><strong>Total:</strong> ₹{{ number_format($total, 2) }}</h4>
                <h5 style="margin:6px 0;">Amount in Words: {{ ucfirst(convertNumberToWords((int)$total)) }} Rupees Only</h5>
            </div>

            <!-- Download button -->
            <div class="text-right mt-3 no-print" style="text-align:right; margin-top:12px;">
                <button id="downloadPdfBtn" class="btn btn-success">
                    Download PDF
                </button>
            </div>

        </div>
    </div>
</div>

<style>
    /* Force header to stack correctly and mimic the photo */
    .receipt-page { width: 100%; box-sizing: border-box; overflow: visible; }
    .header-top strong { font-weight:600; }

    .header-center h1 { font-family: "Times New Roman", serif; }

    /* responsive preview */
    @media (max-width: 1200px) {
        .header-left img, .header-right img { width: 64px; height:64px; }
        .header-center h1 { font-size: 22px; }
    }

    /* PRINT - ensure header prints correctly and map to A4 */
    @media print {
        body * { visibility: hidden; }
        #receiptContainer, #receiptContainer * { visibility: visible; }
        #receiptContainer { position:absolute; left:0; top:0; width:190mm !important; box-sizing: border-box; }
        .no-print { display:none !important; }

        .header-left img, .header-right img { width: 85px !important; height:85px !important; object-fit:contain; }
        .header-center h1 { font-size: 26px !important; letter-spacing:1px; }

        table { width:100% !important; border-collapse: collapse !important; }
        table th, table td { padding:6px !important; border:1px solid #ddd !important; }

        /* avoid breaking header or QR across page breaks */
        .header-main, .receipt-page { page-break-inside: avoid; -webkit-page-break-inside: avoid; }
    }

    /* table cells wrap */
    table td, table th { word-wrap: break-word; vertical-align: top; }
</style>

@php
    function convertNumberToWords($number) {
        $words = [
            0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four',
            5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine',
            10 => 'ten', 11 => 'eleven', 12 => 'twelve', 13 => 'thirteen',
            14 => 'fourteen', 15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen',
            18 => 'eighteen', 19 => 'nineteen', 20 => 'twenty',
            30 => 'thirty', 40 => 'forty', 50 => 'fifty', 60 => 'sixty',
            70 => 'seventy', 80 => 'eighty', 90 => 'ninety'
        ];

        if ($number < 21) return $words[$number];

        if ($number < 100) {
            return $words[10 * floor($number / 10)] . ($number % 10 ? ' ' . $words[$number % 10] : '');
        }

        if ($number < 1000) {
            return $words[floor($number / 100)] . ' hundred' . ($number % 100 ? ' and ' . convertNumberToWords($number % 100) : '');
        }

        if ($number < 1000000) {
            return convertNumberToWords(floor($number / 1000)) . ' thousand' . ($number % 1000 ? ' ' . convertNumberToWords($number % 1000) : '');
        }

        return $number;
    }
@endphp

<!-- html2pdf bundle -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>

<script>
    (function () {
        const btn = document.getElementById('downloadPdfBtn');
        if (!btn) return;

        btn.addEventListener('click', function (e) {
            e.preventDefault();

            // Disable & give user feedback
            btn.disabled = true;
            btn.innerText = 'Preparing PDF...';

            const element = document.getElementById('receiptContainer');
            if (!element) {
                alert('Receipt container not found.');
                btn.disabled = false;
                btn.innerText = 'Download PDF';
                return;
            }

            const name = "{{ preg_replace('/\\s+/', '_', $student->first_name . '_' . $student->last_name) }}";
            const roll = "{{ $student->roll_number ?? 'na' }}";
            const ts = (new Date()).toISOString().slice(0,19).replace(/[:T]/g, '-'); // YYYY-MM-DD-HH-MM-SS
            const filename = `${name}_${roll}_${ts}.pdf`;

            // html2pdf options tuned for A4
            const opt = {
                margin:       [8, 8, 10, 8], // top,right,bottom,left (mm-ish)
                filename:     filename,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  {
                    scale: 2.5,      // higher scale for better quality; lower if memory is an issue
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

            // Hide the download button from the DOM before capture so it doesn't appear in PDF
            // store original display to restore on error
            const originalBtnDisplay = btn.style.display || '';
            // hide immediately
            btn.style.display = 'none';

            // Temporarily force the container to print-width in mm so html2pdf maps layout to A4 accurately
            const originalWidth = element.style.width;
            element.style.width = '190mm';

            // small delay to let browser apply styles (helps html2canvas measure correctly)
            setTimeout(() => {
                html2pdf().set(opt).from(element).save().then(() => {
                    // success -> restore width (not necessary to restore button because we'll redirect)
                    element.style.width = originalWidth || '';
                    // Redirect after download completes
                    window.location.href = "{{ route('dashboard') }}";
                }).catch((err) => {
                    console.error(err);
                    // restore UI state on error
                    element.style.width = originalWidth || '';
                    btn.style.display = originalBtnDisplay;
                    btn.disabled = false;
                    btn.innerText = 'Download PDF';
                    alert('Failed to generate PDF. Check console for details.');
                });
            }, 120);
        });
    })();
</script>


@endsection
