{{-- resources/views/student_card.blade.php --}}
@php
  /**
   * Ensure DomPDF can read images: either use data URIs (below) or absolute filesystem paths.
   * Adjust paths if your images live elsewhere.
   */

  // Logo
  $logoPath = public_path('frontend/img/ips.png');
  $logoData = '';
  if (file_exists($logoPath) && is_readable($logoPath)) {
      $ext = pathinfo($logoPath, PATHINFO_EXTENSION);
      $logoData = 'data:image/'.$ext.';base64,'.base64_encode(file_get_contents($logoPath));
  }

  // Student photo (uploaded)
  $photoPath = public_path('uploads/' . ($student->profile_image ?? ''));
  $photoData = '';
  if (!empty($student->profile_image) && file_exists($photoPath) && is_readable($photoPath)) {
      $ext = pathinfo($photoPath, PATHINFO_EXTENSION);
      $photoData = 'data:image/'.$ext.';base64,'.base64_encode(file_get_contents($photoPath));
  } else {
      // placeholder
      $placeholderPath = public_path('images/avatar-placeholder.png');
      if (file_exists($placeholderPath) && is_readable($placeholderPath)) {
          $photoData = 'data:image/png;base64,'.base64_encode(file_get_contents($placeholderPath));
      }
  }

  // Principal signature (optional)
  $principal_signature_data = '';
  if (!empty($principal_signature) && file_exists($principal_signature) && is_readable($principal_signature)) {
      $ext = pathinfo($principal_signature, PATHINFO_EXTENSION);
      $principal_signature_data = 'data:image/'.$ext.';base64,'.base64_encode(file_get_contents($principal_signature));
  }

  // Director signature (optional)
  $director_signature_data = '';
  if (!empty($director_signature) && file_exists($director_signature) && is_readable($director_signature)) {
      $ext = pathinfo($director_signature, PATHINFO_EXTENSION);
      $director_signature_data = 'data:image/'.$ext.';base64,'.base64_encode(file_get_contents($director_signature));
  }
@endphp

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Student - {{ $student->first_name ?? '' }} {{ $student->last_name ?? '' }}</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <style>
    /* DomPDF-friendly: remove page margins */
    @page { margin: 0; }
    html,body { height:100%; margin:0; padding:0; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size:12px; color:#111; margin:0; padding:0; }

    /* Page container */
    .page { width:190mm; margin:0 auto; padding:18mm; box-sizing:border-box; position:relative; background:#fff; z-index:2; }

    /* header. table layout is stable for PDF engines */
    .header-table { width:100%; border-collapse:collapse; }
    .header-table td { vertical-align:middle; padding:0 6px; }
    .logo-td { width:120px; text-align:left; padding-left:0; }
    .center-td { text-align:center; padding:0 6px; }
    .photo-td { width:120px; text-align:right; padding-right:0; }

    .school-logo { width:96px; height:96px; object-fit:contain; display:block; border:1px solid #eee; background:#fff; padding:4px; }
    .student-photo { width:96px; height:96px; object-fit:cover; display:block; border-radius:6px; border:1px solid #ddd; background:#fff; }

    .school-name { font-size:18px; font-weight:800; letter-spacing:1px; text-transform:uppercase; margin:0; }
    .sub-info { font-size:11px; color:#333; margin-top:4px; line-height:1.15; }
    .separator { border-top:2px solid #111; margin-top:6px; }

    .content-table { width:100%; border-collapse:collapse; margin-top:8px; }
    .content-table td { vertical-align:top; padding:6px; box-sizing:border-box; }
    .left-col { width:62%; padding-right:8px; }
    .right-col { width:38%; padding-left:8px; }

    .label { font-weight:700; font-size:12px; margin-bottom:4px; display:block; }
    .muted { color:#666; font-size:11px; }

    .box { border:1px solid #eee; padding:8px; border-radius:6px; background:#fafafa; font-size:12px; }
    hr { border:none; border-top:1px solid #e9e9e9; margin:6px 0; }

    .sign-table { width:100%; border-collapse:collapse; margin-top:10px; }
    .sign-table td { vertical-align:bottom; padding:6px; }
    .sign-line { width:75%; border-top:1px dashed #333; margin:0 auto 6px auto; height:0; }
    .sign-image { max-width:170px; max-height:70px; display:block; margin:0 auto; }
    .issued-date { font-size:11px; color:#333; margin-top:6px; text-align:right; }

    /* Watermark (fixed so DomPDF repeats it on every page) */
    .watermark-fixed {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index:1; /* below .page which is z-index:2 */
      display:flex;
      align-items:center;
      justify-content:center;
      opacity:0.12;
      -webkit-print-color-adjust: exact;
    }
    .watermark-fixed svg { width:100%; height:100%; }
    .watermark-fixed text {
      fill: rgba(0,0,0,0.12);
      font-family: 'DejaVu Sans', Arial, sans-serif;
      font-weight:700;
      letter-spacing:2px;
      text-transform:uppercase;
    }

    /* small responsive tweaks for long content - useful even for PDFs */
    .section-title { font-weight:700; margin-top:6px; margin-bottom:4px; }
    .sign-name { font-weight:700; margin-top:4px; }
    .sign-title { font-size:11px; color:#666; }
  </style>
</head>

<body>
  {{-- Watermark placed first so it sits under the page content and repeats on every page --}}
  <div class="watermark-fixed" aria-hidden="true">
    <svg viewBox="0 0 800 800" preserveAspectRatio="xMidYMid slice">
      <defs>
        <path id="circle150" d="M 400,400 m -150,0 a 150,150 0 1,1 300,0 a 150,150 0 1,1 -300,0" />
        <path id="circle200" d="M 400,400 m -200,0 a 200,200 0 1,1 400,0 a 200,200 0 1,1 -400,0" />
        <path id="circle250" d="M 400,400 m -250,0 a 250,250 0 1,1 500,0 a 250,250 0 1,1 -500,0" />
        <path id="circle350" d="M 400,400 m -350,0 a 350,350 0 1,1 700,0 a 350,350 0 1,1 -700,0" />
      </defs>

      <text font-size="18">
        <textPath href="#circle150" startOffset="0%">
           Indian Public School Naugawa Yogapatti • Indian Public School Naugawa Yogapatti • Indian Public School Naugawa Yogapatti •
        </textPath>
      </text>

      <text font-size="22">
        <textPath href="#circle200" startOffset="35%">
           Indian Public School Naugawa Yogapatti • Indian Public School Naugawa Yogapatti • Indian Public School Naugawa Yogapatti •
        </textPath>
      </text>

      <text font-size="26">
        <textPath href="#circle250" startOffset="60%">
           Indian Public School Naugawa Yogapatti • Indian Public School Naugawa Yogapatti • Indian Public School Naugawa Yogapatti •
        </textPath>
      </text>

      <text font-size="30">
        <textPath href="#circle350" startOffset="80%">
           Indian Public School Naugawa Yogapatti • Indian Public School Naugawa Yogapatti • Indian Public School Naugawa Yogapatti •
        </textPath>
      </text>
    </svg>
  </div>

  {{-- Main page content --}}
  <div class="page">

    <!-- Header table: Logo | School name (center) | Student photo -->
    <table class="header-table">
      <tr>
        <td class="logo-td">
            @if(!empty($logoData))
              <img src="{{ $logoData }}" alt="School Logo" class="school-logo" />
            @else
              <div style="width:96px;height:96px;display:flex;align-items:center;justify-content:center;border:1px solid #eee;font-size:10px;color:#666;">
                Logo missing
              </div>
            @endif
        </td>

        <td class="center-td">
          <div style="display:inline-block;">
            <div class="school-name">INDIAN PUBLIC SCHOOL</div>
            <div class="sub-info" style="text-align: center">Naugawa Chowk, Yogapatti - 845452<br>Mob: 9771782335, 9931482335</div>
            <div style="margin-top:2px; font-size:11px; text-align: center;"><a href="https://ipsyogapatti.com">https://ipsyogapatti.com</a></div>
          </div>
        </td>

        <td class="photo-td">
          @if(!empty($photoData))
            <img src="{{ $photoData }}" alt="Student" class="student-photo" />
          @else
            <div class="student-photo" style="display:flex;align-items:center;justify-content:center;color:#777;">No Photo</div>
          @endif
        </td>
      </tr>
    </table>

    <div class="separator"></div>

    <table class="content-table">
      <tr>
        <td class="left-col">
          <div style="overflow:hidden;"></div>
          <div style="clear:both;"></div>

          <table style="width:100%; border-collapse:collapse; margin-top:6px;">
            <tr>
              <td style="width:34%;">
                <div class="label">Name</div>
                <div>{{ $student->first_name ?? '-' }} {{ $student->last_name ?? '' }}</div>
              </td>
              <td style="width:33%; padding-right:6px;">
                <div class="label">Class</div>
                <div>{{ $student->class ?? ($student->sclass->class_name_in_words ?? '-') }}</div>
              </td>
              <td style="width:33%; padding-right:6px;">
                <div class="label">Roll No</div>
                <div>{{ $student->roll_number ?? '-' }}</div>
              </td>
              <td style="width:34%;">
                <div class="label">DOB</div>
                <div>{{ optional($student->dob) ? \Carbon\Carbon::parse($student->dob)->format('d M, Y') : '-' }}</div>
              </td>
            </tr>
          </table>

          <hr>

          <div class="section-title">Parent / Guardian</div>
          <table style="width:100%; border-collapse:collapse; margin-top:6px;">
            <tr>
              <td style="width:33%; padding-right:6px;">
                <div class="label">Father</div>
                <div>{{ $parent_info->father_name ?? '-' }}</div>
                <div class="muted">{{ $parent_info->father_mobile_number ?? '-' }} | {{ $parent_info->father_email ?? '-' }}</div>
              </td>
              <td style="width:33%; padding-right:6px;">
                <div class="label">Mother</div>
                <div>{{ $parent_info->mother_name ?? '-' }}</div>
                <div class="muted">{{ $parent_info->mother_mobile_number ?? '-' }} | {{ $parent_info->mother_email ?? '-' }}</div>
              </td>
              <td style="width:34%;">
                <div class="label">Occupations</div>
                <div>{{ $parent_info->father_occupation ?? '-' }} / {{ $parent_info->mother_occupation ?? '-' }}</div>
              </td>
            </tr>
          </table>

          <hr>

          <div class="section-title">Address</div>
          <table style="width:100%; border-collapse:collapse; margin-top:6px;">
            <tr>
              <td style="width:50%; padding-right:6px;">
                <div class="label">Permanent</div>
                <div>{{ $address->permanent_address ?? '-' }}</div>
              </td>
              <td style="width:50%;">
                <div class="label">Current</div>
                <div>{{ $address->current_address ?? '-' }}</div>
              </td>
            </tr>
          </table>

          <hr>

          <div class="section-title">Bank Details</div>
          <table style="width:100%; border-collapse:collapse; margin-top:6px;">
            <tr>
              <td style="width:33%; padding-right:6px;">
                <div class="label">Account Number</div>
                <div>{{ $bank_info->account_number ?? '-' }}</div>
              </td>
              <td style="width:33%; padding-right:6px;">
                <div class="label">Account Holder</div>
                <div>{{ $bank_info->account_holder_name ?? '-' }}</div>
              </td>
              <td style="width:34%;">
                <div class="label">IFSC</div>
                <div>{{ $bank_info->ifsc_code ?? '-' }}</div>
              </td>
            </tr>
          </table>
        </td>

        <td class="right-col">
          <div class="box" style="margin-bottom:8px;">
            <div style="font-weight:700; margin-bottom:6px; font-size:13px;">Student Summary</div>
            <div style="margin-bottom:6px;"><strong>Name:</strong> {{ $student->first_name ?? '-' }} {{ $student->last_name ?? '-' }}</div>
            <div style="margin-bottom:6px;"><strong>Class:</strong> {{ $student->class ?? '-' }}</div>
            <div style="margin-bottom:6px;"><strong>Roll:</strong> {{ $student->roll_number ?? '-' }}</div>
            <div style="margin-bottom:6px;"><strong>DOB:</strong> {{ optional($student->dob) ? \Carbon\Carbon::parse($student->dob)->format('d M, Y') : '-' }}</div>
            <div style="margin-bottom:6px;"><strong>Gender:</strong> {{ $student->gender ?? '-' }}</div>
            <div style="margin-bottom:6px;"><strong>Blood:</strong> {{ $student->blood_group ?? '-' }}</div>
            <hr style="border:none; border-top:1px solid #eee; margin:8px 0;">
            <div style="font-size:11px; color:#555;">Generated: {{ now()->format('d M, Y') }}</div>
          </div>

          <div class="box" style="margin-bottom:8px; background:#fff;">
            <div style="font-weight:700; margin-bottom:6px; font-size:13px;">School Contact</div>
            <div class="muted">Naugawa Chowk, Yogapatti - 845452</div>
            <div class="muted">Mob: 9771782335, 9931482335</div>
            <div style="margin-top:8px;"><a href="https://ipsyogapatti.com">https://ipsyogapatti.com</a></div>
          </div>
        </td>
      </tr>
    </table>

    <table class="sign-table">
      <tr>
        <td style="width:50%; text-align:left;">
          <div class="sign-line"></div>
          @if(!empty($principal_signature_data))
            <img class="sign-image" src="{{ $principal_signature_data }}" alt="Principal signature">
          @endif
          <div class="sign-name">Principal</div>
          <div class="sign-title">Indian Public School</div>
        </td>
        <td style="width:50%; text-align:right;">
          <div class="sign-line" style="margin-left:auto;"></div>
          @if(!empty($director_signature_data))
            <img class="sign-image" src="{{ $director_signature_data }}" alt="Director signature">
          @endif
          <div class="sign-name">Director</div>
          <div class="sign-title">Indian Public School</div>
        </td>
      </tr>
    </table>

    <div class="issued-date"><strong>Date:</strong> {{ now()->format('d M, Y') }}</div>

  </div><!-- /.page -->

</body>
</html>
