{{-- resources/views/admin/student_fees/create.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Fee Collection</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    input[type="checkbox"].form-check-input { appearance: auto !important; opacity: 1 !important; width: 1.2em; height: 1.2em; margin: auto; }
    .form-check { display:flex; justify-content:center; align-items:center; }
    .text-muted { font-size:0.85rem; }
    .location-size-input { margin-top:6px; }
    .amount-hidden { visibility: hidden; } /* hide amount but preserve layout */
    .month-checkbox.already-paid + .amount-span { opacity: 0.6; }
</style>
</head>
<body>
<div class="container mt-4">
    <h4 class="mb-3">Fee Collection Form</h4>

    <form method="POST" action="{{ route('fees.store') }}">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student->id }}">

        <div class="row mb-4">
            <div class="col-sm">
                <label class="form-label">Academic Year</label>
                <select class="form-select" name="academic_year_id" required>
                    @foreach (\App\Models\AcademicYear::all() as $year)
                        <option value="{{ $year->id }}">{{ $year->year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label class="form-label">Class</label>
                <input type="text" class="form-control" name="class" value="{{ $student->class }}" readonly>
            </div>
        </div>

        @php
            $locationRequiredTypes = [
                'transport','transport fee','dress','dress fee',
                'sweater','sweater fee','blazer','blazer fee',
                'tai','belt'
            ];

            $class = \App\Models\Sclass::where('class_name_in_words', $student->class)->first();
            $feeTypes = \App\Models\FeeType::all();
            $feeStructuresForClass = $class ? \App\Models\FeeStructure::where('sclass_id', $class->id)->get() : collect();

            // Prepare feeMap (JS-friendly)
            $feeMap = [];
            foreach ($feeStructuresForClass as $fs) {
                $feeMap[$fs->id] = [
                    'id' => $fs->id,
                    'fee_type' => $fs->fee_type,
                    'location_size' => $fs->location_size,
                    'april' => (float) $fs->april,
                    'may' => (float) $fs->may,
                    'june' => (float) $fs->june,
                    'july' => (float) $fs->july,
                    'august' => (float) $fs->august,
                    'september' => (float) $fs->september,
                    'october' => (float) $fs->october,
                    'november' => (float) $fs->november,
                    'december' => (float) $fs->december,
                    'january' => (float) $fs->january,
                    'february' => (float) $fs->february,
                    'march' => (float) $fs->march,
                ];
            }

            // Paid months grouped by fee_structure_id and by fee_type (for fallback)
            $paidMonthsByStructure = \App\Models\StudentFee::where('student_id', $student->id)
                ->get()
                ->groupBy('fee_structure_id')
                ->map(fn($items) => $items->pluck('month')->map('strtolower')->toArray());

            $paidMonthsByType = \App\Models\StudentFee::where('student_id', $student->id)
                ->get()
                ->groupBy('fee_type')
                ->map(fn($items) => $items->pluck('month')->map('strtolower')->toArray());
        @endphp

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th style="min-width:220px">Fee Type</th>
                        @foreach (['april','may','june','july','august','september','october','november','december','january','february','march'] as $month)
                            <th>{{ ucfirst($month) }}</th>
                        @endforeach
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($feeTypes->isEmpty())
                        <tr><td colspan="14" class="text-center">No fee types defined.</td></tr>
                    @endif

                    @foreach ($feeTypes as $feeType)
                        @php
                            $typeName = $feeType->name;
                            $structures = $feeStructuresForClass->where('fee_type', $typeName)->values();
                            $requiresLocation = in_array(strtolower($typeName), $locationRequiredTypes);
                            $defaultStructure = $structures->first(fn($s) => is_null($s->location_size) || trim($s->location_size) === '');
                            $firstStructure = $structures->first();
                        @endphp

                        <tr data-fee-type="{{ $typeName }}" data-requires-location="{{ $requiresLocation ? 1 : 0 }}" @if($defaultStructure) data-default-structure="{{ $defaultStructure->id }}" @endif>
                            <td style="vertical-align: top; text-align:left;">
                                <strong>{{ $typeName }}</strong>

                                @if ($requiresLocation)
                                    @if ($structures->isNotEmpty())
                                        <select class="form-select form-select-sm mt-1 location-select" data-fee-type="{{ $typeName }}">
                                            <option value="">-- Select Location / Size --</option>
                                            @foreach($structures as $st)
                                                <option value="{{ $st->id }}">{{ $st->location_size ?? 'Default' }}</option>
                                            @endforeach
                                            <option value="__other__">Other (type)</option>
                                        </select>
                                        <input type="text" class="form-control form-control-sm mt-1 location-size-custom d-none" placeholder="Type location/size (use when Other)">
                                    @else
                                        <input type="text" class="form-control form-control-sm mt-1 location-size-custom always-visible" placeholder="Enter Location / Size">
                                    @endif
                                @else
                                    @if ($firstStructure)
                                        <input type="hidden" class="auto-fee-structure-id" value="{{ $firstStructure->id }}">
                                        <input type="hidden" name="fees[{{ $firstStructure->id }}][fee_type]" value="{{ $typeName }}">
                                        <input type="hidden" name="fees[{{ $firstStructure->id }}][location_size]" value="{{ $firstStructure->location_size ?? '' }}">
                                    @else
                                        <div class="text-muted small mt-1">No structure for this fee type in this class</div>
                                    @endif
                                @endif
                            </td>

                            @foreach (['april','may','june','july','august','september','october','november','december','january','february','march'] as $month)
                                <td>
                                    <div class="form-check">
                                        {{-- IMPORTANT: value attribute present so browser won't send "on" --}}
                                        <input type="checkbox"
                                               class="form-check-input month-checkbox"
                                               data-month="{{ $month }}"
                                               value="{{ $month }}"
                                               data-amount="0"
                                               disabled>
                                    </div>
                                    <span class="text-muted amount-span amount-hidden" data-month="{{ $month }}"> &nbsp; </span>
                                </td>
                            @endforeach

                            <td>
                                <input type="text" class="form-control total-field" readonly value="0.00">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mb-3">
            <label class="form-label">Payment Mode</label>
            <select class="form-select" name="payment_mode" id="payment_mode">
                <option value="Cash">Cash</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Cheque">Cheque</option>
                <option value="UPI">UPI</option>
            </select>
        </div>

        <div class="mb-3 d-none" id="bank_details">
            <label class="form-label">Bank Name</label>
            <input type="text" class="form-control" name="bank_name" placeholder="Enter Bank Name">
            <label class="form-label mt-2">Branch</label>
            <input type="text" class="form-control" name="branch" placeholder="Enter Branch">
            <label class="form-label mt-2">Check No</label>
            <input type="text" class="form-control" name="check_no" placeholder="Enter Check No">
        </div>

        <div class="mb-3">
            <label class="form-label">Remark</label>
            <textarea class="form-control" name="remark" rows="2" placeholder="Enter Remarks">NA</textarea>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
    </form>
</div>

{{-- Inject server data safely into JS --}}
{{-- <script>
    const feeMap = {!! json_encode($feeMap ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
    const paidMonthsByStructureSrc = {!! json_encode($paidMonthsByStructure ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
    const paidMonthsByTypeSrc = {!! json_encode($paidMonthsByType ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};

    // normalize maps: keys as strings, months lowercased
    const paidMonthsByStructure = (function(src) {
        const out = {};
        for (const k in (src || {})) {
            if (!Object.prototype.hasOwnProperty.call(src, k)) continue;
            out[String(k)] = (src[k] || []).map(m => String(m || '').toLowerCase());
        }
        return out;
    })(paidMonthsByStructureSrc);

    const paidMonthsByType = (function(src) {
        const out = {};
        for (const k in (src || {})) {
            if (!Object.prototype.hasOwnProperty.call(src, k)) continue;
            out[String(k).toLowerCase()] = (src[k] || []).map(m => String(m || '').toLowerCase());
        }
        return out;
    })(paidMonthsByTypeSrc);

    const fmt = n => '₹' + parseFloat(n || 0).toFixed(2);

    document.addEventListener('DOMContentLoaded', () => {
        // Update totals for each row - counts only months selected now (not already-paid)
        function updateTotals() {
            document.querySelectorAll('tbody tr').forEach(row => {
                let total = 0;
                row.querySelectorAll('.month-checkbox').forEach(cb => {
                    if (cb.checked && !cb.classList.contains('already-paid')) {
                        total += parseFloat(cb.dataset.amount || 0);
                    }
                });
                const totalField = row.querySelector('.total-field');
                if (totalField) totalField.value = total.toFixed(2);
            });
        }

        // Re-attach change listeners cleanly (cloning prevents dup listeners)
        function attachCheckboxHandlers() {
            document.querySelectorAll('.month-checkbox').forEach(cb => {
                const newCb = cb.cloneNode(true);
                cb.parentNode.replaceChild(newCb, cb);
            });
            document.querySelectorAll('.month-checkbox').forEach(cb => cb.addEventListener('change', updateTotals));
        }

        // get paid list by structure or fallback to fee_type
        function getPaidList(structureId, feeType) {
            if (structureId && paidMonthsByStructure[String(structureId)]) {
                return paidMonthsByStructure[String(structureId)];
            }
            const key = String(feeType || '').toLowerCase();
            return paidMonthsByType[key] || [];
        }

        // enable a row with a specific fee_structure id
        function enableRowWithStructure(row, structureId) {
            const struct = feeMap[structureId];
            if (!struct) return disableRow(row);

            const feeType = row.getAttribute('data-fee-type') || '';
            const paidList = getPaidList(structureId, feeType).map(x => String(x).toLowerCase());

            const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
            const amountSpans = Array.from(row.querySelectorAll('.amount-span'));

            checkboxes.forEach(cb => {
                const mOriginal = String(cb.dataset.month || '');        // e.g. "april"
                const mkey = mOriginal.toLowerCase();
                cb.value = mOriginal;                                   // ensure browser sends correct month (not "on")
                cb.name = `fees[${structureId}][months][]`;
                cb.dataset.amount = struct[mkey] ?? 0;

                if (paidList.includes(mkey)) {
                    cb.checked = true;
                    cb.disabled = true;
                    cb.classList.add('already-paid');
                } else {
                    cb.checked = false;
                    cb.disabled = false;
                    cb.classList.remove('already-paid');
                }
            });

            amountSpans.forEach(span => {
                const mOriginal = String(span.dataset.month || '');
                const mkey = mOriginal.toLowerCase();
                span.classList.remove('amount-hidden');
                span.textContent = fmt(struct[mkey] ?? 0);
            });

            // insert hidden metadata so controller receives fee_type & location_size
            const prev = row.querySelector('.hidden-fee-ids');
            if (prev) prev.remove();
            const hidden = document.createElement('div');
            hidden.className = 'hidden-fee-ids d-none';
            const in1 = document.createElement('input'); in1.type='hidden'; in1.name = `fees[${structureId}][fee_type]`; in1.value = feeType; hidden.appendChild(in1);
            const in2 = document.createElement('input'); in2.type='hidden'; in2.name = `fees[${structureId}][location_size]`; in2.value = struct.location_size ?? ''; hidden.appendChild(in2);
            row.appendChild(hidden);

            attachCheckboxHandlers();
            updateTotals();
        }

        // fallback: enable row by fee type (find matching structure or show zero amounts & already-paid marks)
        function enableRowWithFeeType(row, feeType) {
            let matchedId = null;
            for (const id in feeMap) {
                if (Object.prototype.hasOwnProperty.call(feeMap, id) && String(feeMap[id].fee_type || '') === String(feeType)) {
                    matchedId = id;
                    break;
                }
            }
            if (matchedId) {
                enableRowWithStructure(row, matchedId);
                return;
            }

            // No matching structure — show paid months by fee_type but keep checkboxes disabled (no amount to collect)
            const paidList = getPaidList(null, feeType) || [];
            const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
            const amountSpans = Array.from(row.querySelectorAll('.amount-span'));
            checkboxes.forEach(cb => {
                const mOriginal = String(cb.dataset.month || '');
                const mkey = mOriginal.toLowerCase();
                cb.value = mOriginal;
                cb.removeAttribute('name');
                cb.dataset.amount = 0;
                if (paidList.includes(mkey)) {
                    cb.checked = true;
                    cb.disabled = true;
                    cb.classList.add('already-paid');
                } else {
                    cb.checked = false;
                    cb.disabled = true;
                    cb.classList.remove('already-paid');
                }
            });
            amountSpans.forEach(span => { span.classList.remove('amount-hidden'); span.textContent = fmt(0); });
            updateTotals();
        }

        // disable row but keep already-paid checkboxes checked & disabled
        function disableRow(row) {
            const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
            const amountSpans = Array.from(row.querySelectorAll('.amount-span'));
            checkboxes.forEach(cb => {
                const isAlreadyPaid = cb.classList.contains('already-paid');
                if (!isAlreadyPaid) {
                    cb.checked = false;
                    cb.disabled = true;
                } else {
                    cb.checked = true;
                    cb.disabled = true;
                }
                cb.removeAttribute('name');
                cb.dataset.amount = 0;
            });
            amountSpans.forEach(span => { span.classList.add('amount-hidden'); span.textContent = ' '; });
            const prev = row.querySelector('.hidden-fee-ids');
            if (prev) prev.remove();
            updateTotals();
        }

        // Initialize rows
        document.querySelectorAll('tbody tr').forEach(row => {
            const requires = row.getAttribute('data-requires-location') === '1';
            const defaultStructureId = row.getAttribute('data-default-structure');
            const feeType = row.getAttribute('data-fee-type') || '';

            if (requires) {
                const select = row.querySelector('.location-select');
                const custom = row.querySelector('.location-size-custom');

                if (defaultStructureId) {
                    enableRowWithStructure(row, defaultStructureId);
                } else {
                    // mark already-paid months by fee type, keep others disabled
                    const paidList = getPaidList(null, feeType);
                    const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
                    checkboxes.forEach(cb => {
                        const mOriginal = String(cb.dataset.month || '');
                        const mkey = mOriginal.toLowerCase();
                        cb.value = mOriginal;
                        if (paidList.includes(mkey)) {
                            cb.checked = true;
                            cb.disabled = true;
                            cb.classList.add('already-paid');
                        } else {
                            cb.checked = false;
                            cb.disabled = true;
                            cb.classList.remove('already-paid');
                        }
                    });
                    Array.from(row.querySelectorAll('.amount-span')).forEach(span => span.classList.add('amount-hidden'));
                }

                if (select) {
                    select.addEventListener('change', function() {
                        if (this.value === '') {
                            if (custom) custom.classList.add('d-none');
                            if (defaultStructureId) enableRowWithStructure(row, defaultStructureId);
                            else {
                                // revert to fee_type based paid marks
                                const paidList = getPaidList(null, feeType);
                                const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
                                checkboxes.forEach(cb => {
                                    const mOriginal = String(cb.dataset.month || '');
                                    const mkey = mOriginal.toLowerCase();
                                    cb.value = mOriginal;
                                    if (paidList.includes(mkey)) { cb.checked = true; cb.disabled = true; cb.classList.add('already-paid'); }
                                    else { cb.checked = false; cb.disabled = true; cb.classList.remove('already-paid'); }
                                    cb.removeAttribute('name');
                                    cb.dataset.amount = 0;
                                });
                                Array.from(row.querySelectorAll('.amount-span')).forEach(span => { span.classList.add('amount-hidden'); span.textContent = ' ';});
                            }
                        } else if (this.value === '__other__') {
                            if (custom) {
                                custom.classList.remove('d-none');
                                custom.value = '';
                                const onTyping = () => {
                                    if (custom.value.trim().length) {
                                        const tempId = 'other__' + Math.random().toString(36).slice(2,8);
                                        feeMap[tempId] = {
                                            id: tempId,
                                            location_size: custom.value.trim(),
                                            april:0, may:0, june:0, july:0, august:0, september:0,
                                            october:0, november:0, december:0, january:0, february:0, march:0,
                                            fee_type: feeType
                                        };
                                        enableRowWithStructure(row, tempId);
                                    } else {
                                        if (defaultStructureId) enableRowWithStructure(row, defaultStructureId); else disableRow(row);
                                    }
                                };
                                custom.removeEventListener('input', onTyping);
                                custom.addEventListener('input', onTyping);
                            } else {
                                if (defaultStructureId) enableRowWithStructure(row, defaultStructureId); else disableRow(row);
                            }
                        } else {
                            if (custom) custom.classList.add('d-none');
                            enableRowWithStructure(row, this.value);
                        }
                    });
                }

            } else {
                // Not location required: either auto-bind a structure or fallback to fee_type amounts
                const autoInput = row.querySelector('.auto-fee-structure-id');
                if (autoInput) {
                    const structId = String(autoInput.value);
                    if (feeMap[structId]) enableRowWithStructure(row, structId);
                    else enableRowWithFeeType(row, feeType);
                } else {
                    enableRowWithFeeType(row, feeType);
                }
            }
        });

        // initial handlers + totals
        attachCheckboxHandlers();
        updateTotals();

        // Payment mode toggle
        const paymentMode = document.getElementById('payment_mode');
        if (paymentMode) {
            paymentMode.addEventListener('change', function () {
                const bankDetails = document.getElementById('bank_details');
                if (["Bank Transfer", "Cheque"].includes(this.value)) bankDetails.classList.remove('d-none');
                else bankDetails.classList.add('d-none');
            });
        }
    });
</script> --}}



{{-- Replace your existing script block with this: --}}
{{-- <script>
    const feeMap = {!! json_encode($feeMap ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
    const paidMonthsByStructureSrc = {!! json_encode($paidMonthsByStructure ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
    const paidMonthsByTypeSrc = {!! json_encode($paidMonthsByType ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};

    const paidMonthsByStructure = (function(src) {
        const out = {};
        for (const k in (src || {})) {
            if (!Object.prototype.hasOwnProperty.call(src, k)) continue;
            out[String(k)] = (src[k] || []).map(m => String(m || '').toLowerCase());
        }
        return out;
    })(paidMonthsByStructureSrc);

    const paidMonthsByType = (function(src) {
        const out = {};
        for (const k in (src || {})) {
            if (!Object.prototype.hasOwnProperty.call(src, k)) continue;
            out[String(k).toLowerCase()] = (src[k] || []).map(m => String(m || '').toLowerCase());
        }
        return out;
    })(paidMonthsByTypeSrc);

    const fmt = n => '₹' + parseFloat(n || 0).toFixed(2);

    document.addEventListener('DOMContentLoaded', () => {
        // grand total hidden input (create once)
        function ensureGrandTotalInput() {
            let g = document.querySelector('input[name="total_amount"]');
            if (!g) {
                g = document.createElement('input');
                g.type = 'hidden';
                g.name = 'total_amount';
                g.value = '0.00';
                document.querySelector('form').appendChild(g);
            }
            return g;
        }
        const grandTotalInput = ensureGrandTotalInput();

        // Update totals for each row - counts only months selected now (not already-paid)
        function updateTotals() {
            let grandTotal = 0;
            document.querySelectorAll('tbody tr').forEach(row => {
                let total = 0;
                const structureId = row._currentStructureId || null;
                // sum of checked, collectible months
                row.querySelectorAll('.month-checkbox').forEach(cb => {
                    if (cb.checked && !cb.classList.contains('already-paid')) {
                        total += parseFloat(cb.dataset.amount || 0);
                    }
                });
                const totalField = row.querySelector('.total-field');
                if (totalField) totalField.value = total.toFixed(2);
                grandTotal += total;
                // also update (or create) per-row hidden total
                const rowHiddenTotal = row.querySelector('input[name^="fees["][name$="[total]"]');
                if (rowHiddenTotal) rowHiddenTotal.value = total.toFixed(2);
            });
            grandTotalInput.value = grandTotal.toFixed(2);
        }

        // Utility: find/create the hidden container for a row where we'll place hidden inputs
        function getOrCreateHiddenContainer(row, structureId, feeType) {
            let prev = row.querySelector('.hidden-fee-ids');
            if (prev) prev.remove(); // always recreate to keep names accurate for dynamic "other__" ids
            const hidden = document.createElement('div');
            hidden.className = 'hidden-fee-ids d-none';
            // fee_type & location_size metadata
            const in1 = document.createElement('input'); in1.type='hidden'; in1.name = `fees[${structureId}][fee_type]`; in1.value = feeType; hidden.appendChild(in1);
            const in2 = document.createElement('input'); in2.type='hidden'; in2.name = `fees[${structureId}][location_size]`; in2.value = (feeMap[structureId] ? (feeMap[structureId].location_size ?? '') : ''); hidden.appendChild(in2);
            // per-row total hidden
            const in3 = document.createElement('input'); in3.type='hidden'; in3.name = `fees[${structureId}][total]`; in3.value = '0.00'; hidden.appendChild(in3);

            row.appendChild(hidden);
            return hidden;
        }

        // Create hidden input representing amount for a given month checkbox
        function createAmountHidden(hiddenContainer, structureId, month, amount) {
            // remove any existing with same month first
            const existing = hiddenContainer.querySelector(`input[name="fees[${structureId}][amounts][]"][data-month="${month}"]`);
            if (existing) existing.remove();
            const inAmt = document.createElement('input');
            inAmt.type = 'hidden';
            inAmt.name = `fees[${structureId}][amounts][]`;
            inAmt.value = parseFloat(amount || 0).toFixed(2);
            inAmt.setAttribute('data-month', month);
            hiddenContainer.appendChild(inAmt);

            // also ensure a companion month field exists (so server can pair amounts with months)
            const existingMonth = hiddenContainer.querySelector(`input[name="fees[${structureId}][months][]"][data-month="${month}"]`);
            if (!existingMonth) {
                const inMonth = document.createElement('input');
                inMonth.type = 'hidden';
                inMonth.name = `fees[${structureId}][months][]`;
                inMonth.value = month;
                inMonth.setAttribute('data-month', month);
                hiddenContainer.appendChild(inMonth);
            }
        }

        function removeAmountHidden(hiddenContainer, structureId, month) {
            const a = hiddenContainer.querySelector(`input[name="fees[${structureId}][amounts][]"][data-month="${month}"]`);
            if (a) a.remove();
            const m = hiddenContainer.querySelector(`input[name="fees[${structureId}][months][]"][data-month="${month}"]`);
            if (m) m.remove();
        }

        // Re-attach change listeners cleanly (cloning prevents dup listeners)
        function attachCheckboxHandlers() {
            document.querySelectorAll('.month-checkbox').forEach(cb => {
                const newCb = cb.cloneNode(true);
                cb.parentNode.replaceChild(newCb, cb);
            });

            document.querySelectorAll('.month-checkbox').forEach(cb => {
                cb.addEventListener('change', function() {
                    // find the row and the current structure id bound to it
                    const row = this.closest('tr');
                    const structureId = row._currentStructureId || row.getAttribute('data-default-structure') || null;
                    let hiddenContainer = row.querySelector('.hidden-fee-ids');
                    if (!hiddenContainer && structureId) {
                        // if metadata is not present (maybe row enabled by fee type fallback), create one
                        hiddenContainer = getOrCreateHiddenContainer(row, structureId, row.getAttribute('data-fee-type') || '');
                    }

                    const month = String(this.dataset.month || '').toLowerCase();
                    const amount = this.dataset.amount || 0;

                    if (this.checked && !this.classList.contains('already-paid')) {
                        // create hidden inputs for this checked month
                        if (hiddenContainer && structureId) createAmountHidden(hiddenContainer, structureId, month, amount);
                    } else {
                        // remove hidden inputs
                        if (hiddenContainer && structureId) removeAmountHidden(hiddenContainer, structureId, month);
                    }

                    updateTotals();
                });
            });
        }

        // get paid list by structure or fallback to fee_type
        function getPaidList(structureId, feeType) {
            if (structureId && paidMonthsByStructure[String(structureId)]) {
                return paidMonthsByStructure[String(structureId)];
            }
            const key = String(feeType || '').toLowerCase();
            return paidMonthsByType[key] || [];
        }

        // enable a row with a specific fee_structure id
        function enableRowWithStructure(row, structureId) {
            const struct = feeMap[structureId];
            if (!struct) return disableRow(row);

            row._currentStructureId = structureId; // store for handlers
            const feeType = row.getAttribute('data-fee-type') || '';
            const paidList = getPaidList(structureId, feeType).map(x => String(x).toLowerCase());

            const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
            const amountSpans = Array.from(row.querySelectorAll('.amount-span'));

            // ensure hidden container exists for metadata & per-month amounts
            const hiddenContainer = getOrCreateHiddenContainer(row, structureId, feeType);

            // remove any old amount/month hidden inputs (we recreated container)
            // already done by getOrCreateHiddenContainer (it removes any prev)

            checkboxes.forEach(cb => {
                const mOriginal = String(cb.dataset.month || '');        // e.g. "april"
                const mkey = mOriginal.toLowerCase();
                cb.value = mOriginal;                                   // ensure browser sends correct month (not "on")
                cb.name = `fees[${structureId}][months][]`;
                cb.dataset.amount = struct[mkey] ?? 0;

                if (paidList.includes(mkey)) {
                    cb.checked = true;
                    cb.disabled = true;
                    cb.classList.add('already-paid');
                    // already-paid months should not add amounts to the form (they are historically paid)
                    removeAmountHidden(hiddenContainer, structureId, mkey);
                } else {
                    // make them unchecked by default and allow user to check
                    if (!cb.classList.contains('already-paid')) {
                        cb.checked = false;
                        cb.disabled = false;
                    }
                    cb.classList.remove('already-paid');
                    // if checked (user action) the change handler will create amount hidden
                }
            });

            amountSpans.forEach(span => {
                const mOriginal = String(span.dataset.month || '');
                const mkey = mOriginal.toLowerCase();
                span.classList.remove('amount-hidden');
                span.textContent = fmt(struct[mkey] ?? 0);
            });

            attachCheckboxHandlers();
            updateTotals();
        }

        // fallback: enable row by fee type (find matching structure or show zero amounts & already-paid marks)
        function enableRowWithFeeType(row, feeType) {
            let matchedId = null;
            for (const id in feeMap) {
                if (Object.prototype.hasOwnProperty.call(feeMap, id) && String(feeMap[id].fee_type || '') === String(feeType)) {
                    matchedId = id;
                    break;
                }
            }
            if (matchedId) {
                enableRowWithStructure(row, matchedId);
                return;
            }

            // No matching structure — show paid months by fee_type but keep checkboxes disabled (no amount to collect)
            const paidList = getPaidList(null, feeType) || [];
            const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
            const amountSpans = Array.from(row.querySelectorAll('.amount-span'));

            // remove any previous metadata since no real structureId exists
            const prev = row.querySelector('.hidden-fee-ids');
            if (prev) prev.remove();
            // create a pseudo-structureId as 'type__{lowercase}' so server can still receive something if needed
            const pseudoId = 'type__' + (feeType || 'unknown').toLowerCase().replace(/\s+/g, '_');
            row._currentStructureId = pseudoId;
            // create metadata container (amounts will be zero)
            const hiddenContainer = getOrCreateHiddenContainer(row, pseudoId, feeType);

            checkboxes.forEach(cb => {
                const mOriginal = String(cb.dataset.month || '');
                const mkey = mOriginal.toLowerCase();
                cb.value = mOriginal;
                cb.name = `fees[${pseudoId}][months][]`;
                cb.dataset.amount = 0;
                if (paidList.includes(mkey)) {
                    cb.checked = true;
                    cb.disabled = true;
                    cb.classList.add('already-paid');
                } else {
                    cb.checked = false;
                    cb.disabled = true;
                    cb.classList.remove('already-paid');
                }
            });
            amountSpans.forEach(span => { span.classList.remove('amount-hidden'); span.textContent = fmt(0); });
            updateTotals();
        }

        // disable row but keep already-paid checkboxes checked & disabled
        function disableRow(row) {
            row._currentStructureId = null;
            const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
            const amountSpans = Array.from(row.querySelectorAll('.amount-span'));
            checkboxes.forEach(cb => {
                const isAlreadyPaid = cb.classList.contains('already-paid');
                if (!isAlreadyPaid) {
                    cb.checked = false;
                    cb.disabled = true;
                } else {
                    cb.checked = true;
                    cb.disabled = true;
                }
                cb.removeAttribute('name');
                cb.dataset.amount = 0;
            });
            amountSpans.forEach(span => { span.classList.add('amount-hidden'); span.textContent = ' '; });
            const prev = row.querySelector('.hidden-fee-ids');
            if (prev) prev.remove();
            updateTotals();
        }

        // Initialize rows
        document.querySelectorAll('tbody tr').forEach(row => {
            const requires = row.getAttribute('data-requires-location') === '1';
            const defaultStructureId = row.getAttribute('data-default-structure');
            const feeType = row.getAttribute('data-fee-type') || '';

            if (requires) {
                const select = row.querySelector('.location-select');
                const custom = row.querySelector('.location-size-custom');

                if (defaultStructureId) {
                    enableRowWithStructure(row, defaultStructureId);
                } else {
                    // mark already-paid months by fee type, keep others disabled
                    const paidList = getPaidList(null, feeType);
                    const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
                    checkboxes.forEach(cb => {
                        const mOriginal = String(cb.dataset.month || '');
                        const mkey = mOriginal.toLowerCase();
                        cb.value = mOriginal;
                        if (paidList.includes(mkey)) {
                            cb.checked = true;
                            cb.disabled = true;
                            cb.classList.add('already-paid');
                        } else {
                            cb.checked = false;
                            cb.disabled = true;
                            cb.classList.remove('already-paid');
                        }
                    });
                    Array.from(row.querySelectorAll('.amount-span')).forEach(span => span.classList.add('amount-hidden'));
                }

                if (select) {
                    select.addEventListener('change', function() {
                        if (this.value === '') {
                            if (custom) custom.classList.add('d-none');
                            if (defaultStructureId) enableRowWithStructure(row, defaultStructureId);
                            else {
                                // revert to fee_type based paid marks
                                const paidList = getPaidList(null, feeType);
                                const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
                                checkboxes.forEach(cb => {
                                    const mOriginal = String(cb.dataset.month || '');
                                    const mkey = mOriginal.toLowerCase();
                                    cb.value = mOriginal;
                                    if (paidList.includes(mkey)) { cb.checked = true; cb.disabled = true; cb.classList.add('already-paid'); }
                                    else { cb.checked = false; cb.disabled = true; cb.classList.remove('already-paid'); }
                                    cb.removeAttribute('name');
                                    cb.dataset.amount = 0;
                                });
                                Array.from(row.querySelectorAll('.amount-span')).forEach(span => { span.classList.add('amount-hidden'); span.textContent = ' ';});
                            }
                        } else if (this.value === '__other__') {
                            if (custom) {
                                custom.classList.remove('d-none');
                                custom.value = '';
                                const onTyping = () => {
                                    if (custom.value.trim().length) {
                                        const tempId = 'other__' + Math.random().toString(36).slice(2,8);
                                        feeMap[tempId] = {
                                            id: tempId,
                                            location_size: custom.value.trim(),
                                            april:0, may:0, june:0, july:0, august:0, september:0,
                                            october:0, november:0, december:0, january:0, february:0, march:0,
                                            fee_type: feeType
                                        };
                                        enableRowWithStructure(row, tempId);
                                    } else {
                                        if (defaultStructureId) enableRowWithStructure(row, defaultStructureId); else disableRow(row);
                                    }
                                };
                                custom.removeEventListener('input', onTyping);
                                custom.addEventListener('input', onTyping);
                            } else {
                                if (defaultStructureId) enableRowWithStructure(row, defaultStructureId); else disableRow(row);
                            }
                        } else {
                            if (custom) custom.classList.add('d-none');
                            enableRowWithStructure(row, this.value);
                        }
                    });
                }

            } else {
                // Not location required: either auto-bind a structure or fallback to fee_type amounts
                const autoInput = row.querySelector('.auto-fee-structure-id');
                if (autoInput) {
                    const structId = String(autoInput.value);
                    if (feeMap[structId]) enableRowWithStructure(row, structId);
                    else enableRowWithFeeType(row, feeType);
                } else {
                    enableRowWithFeeType(row, feeType);
                }
            }
        });

        // initial handlers + totals
        attachCheckboxHandlers();
        updateTotals();

        // Payment mode toggle
        const paymentMode = document.getElementById('payment_mode');
        if (paymentMode) {
            paymentMode.addEventListener('change', function () {
                const bankDetails = document.getElementById('bank_details');
                if (["Bank Transfer", "Cheque"].includes(this.value)) bankDetails.classList.remove('d-none');
                else bankDetails.classList.add('d-none');
            });
        }
    });
</script> --}}


<script>
const feeMap = {!! json_encode($feeMap ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
const paidMonthsByStructureSrc = {!! json_encode($paidMonthsByStructure ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
const paidMonthsByTypeSrc = {!! json_encode($paidMonthsByType ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};

const paidMonthsByStructure = (function(src) {
    const out = {};
    for (const k in (src || {})) {
        if (!Object.prototype.hasOwnProperty.call(src, k)) continue;
        out[String(k)] = (src[k] || []).map(m => String(m || '').toLowerCase());
    }
    return out;
})(paidMonthsByStructureSrc);

const paidMonthsByType = (function(src) {
    const out = {};
    for (const k in (src || {})) {
        if (!Object.prototype.hasOwnProperty.call(src, k)) continue;
        out[String(k).toLowerCase()] = (src[k] || []).map(m => String(m || '').toLowerCase());
    }
    return out;
})(paidMonthsByTypeSrc);

const fmt = n => '₹' + parseFloat(n || 0).toFixed(2);

document.addEventListener('DOMContentLoaded', () => {

    // ensure grand total hidden input exists
    function ensureGrandTotalInput() {
        let g = document.querySelector('input[name="total_amount"]');
        if (!g) {
            g = document.createElement('input');
            g.type = 'hidden';
            g.name = 'total_amount';
            g.value = '0.00';
            (document.querySelector('form') || document.body).appendChild(g);
        }
        return g;
    }
    const grandTotalInput = ensureGrandTotalInput();

    // create container for hidden inputs per row (recreates each time to avoid duplicates)
    function getOrCreateHiddenContainer(row, structureId, feeType) {
        const prev = row.querySelector('.hidden-fee-ids');
        if (prev) prev.remove();
        const hidden = document.createElement('div');
        hidden.className = 'hidden-fee-ids d-none';
        const in1 = document.createElement('input'); in1.type='hidden'; in1.name = `fees[${structureId}][fee_type]`; in1.value = feeType; hidden.appendChild(in1);
        const in2 = document.createElement('input'); in2.type='hidden'; in2.name = `fees[${structureId}][location_size]`; in2.value = (feeMap[structureId] ? (feeMap[structureId].location_size ?? '') : ''); hidden.appendChild(in2);
        const in3 = document.createElement('input'); in3.type='hidden'; in3.name = `fees[${structureId}][total]`; in3.value = '0.00'; hidden.appendChild(in3);
        row.appendChild(hidden);
        return hidden;
    }

    // ONLY hidden amount inputs (months are submitted from visible checkboxes)
    function createAmountHidden(hiddenContainer, structureId, monthKey, amount) {
        if (!hiddenContainer) return;
        const sel = `input[name="fees[${structureId}][amounts][]"][data-month="${monthKey}"]`;
        const existing = hiddenContainer.querySelector(sel);
        if (existing) existing.remove();
        const inAmt = document.createElement('input');
        inAmt.type = 'hidden';
        inAmt.name = `fees[${structureId}][amounts][]`;
        inAmt.value = parseFloat(amount || 0).toFixed(2);
        inAmt.setAttribute('data-month', monthKey);
        hiddenContainer.appendChild(inAmt);
    }
    function removeAmountHidden(hiddenContainer, structureId, monthKey) {
        if (!hiddenContainer) return;
        const sel = `input[name="fees[${structureId}][amounts][]"][data-month="${monthKey}"]`;
        const a = hiddenContainer.querySelector(sel);
        if (a) a.remove();
    }

    // sum totals (reads attributes, not dataset)
    function updateTotals() {
        let grandTotal = 0;
        document.querySelectorAll('tbody tr').forEach(row => {
            let total = 0;
            row.querySelectorAll('.month-checkbox').forEach(cb => {
                const isAlreadyPaid = cb.classList.contains('already-paid');
                // read attribute safely
                const amt = parseFloat(cb.getAttribute('data-amount') || '0') || 0;
                if (cb.checked && !isAlreadyPaid) total += amt;
            });
            const totalField = row.querySelector('.total-field');
            if (totalField) totalField.value = total.toFixed(2);

            // update hidden per-row total if present
            const structureId = row._currentStructureId || null;
            const hiddenContainer = row.querySelector('.hidden-fee-ids');
            if (hiddenContainer && structureId) {
                const rowTotalInput = hiddenContainer.querySelector(`input[name="fees[${structureId}][total]"]`);
                if (rowTotalInput) rowTotalInput.value = total.toFixed(2);
            }

            grandTotal += total;
        });
        grandTotalInput.value = grandTotal.toFixed(2);
    }

    // event delegation: handle checkbox changes at tbody level
    const tbody = document.querySelector('tbody');
    if (tbody) {
        tbody.addEventListener('change', function(e) {
            const target = e.target;
            if (!target.matches('.month-checkbox')) return;
            const row = target.closest('tr');
            const structureId = row._currentStructureId || row.getAttribute('data-default-structure') || null;
            let hiddenContainer = row.querySelector('.hidden-fee-ids');
            if (!hiddenContainer && structureId) hiddenContainer = getOrCreateHiddenContainer(row, structureId, row.getAttribute('data-fee-type') || '');

            const monthKey = String(target.getAttribute('data-month') || '').toLowerCase();
            const amount = target.getAttribute('data-amount') || 0;

            if (target.checked && !target.classList.contains('already-paid')) {
                // add hidden amount so server gets matching order: months[] (checkboxes) + amounts[] (hidden)
                if (hiddenContainer && structureId) createAmountHidden(hiddenContainer, structureId, monthKey, amount);
            } else {
                if (hiddenContainer && structureId) removeAmountHidden(hiddenContainer, structureId, monthKey);
            }

            updateTotals();
        });
    }

    function getPaidList(structureId, feeType) {
        if (structureId && paidMonthsByStructure[String(structureId)]) {
            return paidMonthsByStructure[String(structureId)].map(x => String(x || '').toLowerCase());
        }
        const key = String(feeType || '').toLowerCase();
        return (paidMonthsByType[key] || []).map(x => String(x || '').toLowerCase());
    }

    // enable row by concrete structure
    function enableRowWithStructure(row, structureId) {
        const struct = feeMap[structureId];
        if (!struct) return disableRow(row);

        row._currentStructureId = structureId;
        const feeType = row.getAttribute('data-fee-type') || '';
        const paidList = getPaidList(structureId, feeType);

        const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
        const amountSpans = Array.from(row.querySelectorAll('.amount-span'));

        // recreate hidden container for this row/structure
        const hiddenContainer = getOrCreateHiddenContainer(row, structureId, feeType);

        checkboxes.forEach(cb => {
            const mOriginal = String(cb.getAttribute('data-month') || '');
            const mkey = mOriginal.toLowerCase();
            cb.value = mOriginal;
            // set attribute explicitly (so clone/DOM operations keep it)
            cb.setAttribute('data-amount', String(struct[mkey] ?? 0));

            if (paidList.includes(mkey)) {
                cb.checked = true;
                cb.disabled = true;
                cb.classList.add('already-paid');
                cb.removeAttribute('name'); // don't submit already-paid months (prevents duplicates)
                // ensure no hidden amount for already-paid historical months
                removeAmountHidden(hiddenContainer, structureId, mkey);
            } else {
                // collectible months should have name so they submit months[] when checked
                cb.setAttribute('name', `fees[${structureId}][months][]`);
                cb.disabled = false;
                cb.classList.remove('already-paid');
                // if the checkbox is already checked (user may have used back button), ensure hidden amount created
                if (cb.checked) createAmountHidden(hiddenContainer, structureId, mkey, cb.getAttribute('data-amount') || 0);
                else removeAmountHidden(hiddenContainer, structureId, mkey);
            }
        });

        amountSpans.forEach(span => {
            const mOriginal = String(span.getAttribute('data-month') || '');
            const mkey = mOriginal.toLowerCase();
            span.classList.remove('amount-hidden');
            span.textContent = fmt(struct[mkey] ?? 0);
        });

        updateTotals();
    }

    // fallback when only fee_type available
    function enableRowWithFeeType(row, feeType) {
        // try to find a structure first
        let matchedId = null;
        for (const id in feeMap) {
            if (Object.prototype.hasOwnProperty.call(feeMap, id) && String(feeMap[id].fee_type || '') === String(feeType)) {
                matchedId = id; break;
            }
        }
        if (matchedId) { enableRowWithStructure(row, matchedId); return; }

        // pseudo id unique per row to avoid cross-row collisions
        const rowIdx = row.dataset.rowIndex || (Array.from(row.parentNode.children).indexOf(row));
        const pseudoId = `type__${(feeType || 'unknown').toLowerCase().replace(/\s+/g,'_')}__r${rowIdx}`;
        row._currentStructureId = pseudoId;

        // recreate hidden container (amounts will be zero)
        const prev = row.querySelector('.hidden-fee-ids');
        if (prev) prev.remove();
        const hiddenContainer = getOrCreateHiddenContainer(row, pseudoId, feeType);

        const paidList = getPaidList(null, feeType);
        const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
        const amountSpans = Array.from(row.querySelectorAll('.amount-span'));

        checkboxes.forEach(cb => {
            const mOriginal = String(cb.getAttribute('data-month') || '');
            const mkey = mOriginal.toLowerCase();
            cb.value = mOriginal;
            cb.removeAttribute('name'); // no collectible months when no concrete structure
            cb.setAttribute('data-amount', '0');
            if (paidList.includes(mkey)) {
                cb.checked = true;
                cb.disabled = true;
                cb.classList.add('already-paid');
                removeAmountHidden(hiddenContainer, pseudoId, mkey);
            } else {
                cb.checked = false;
                cb.disabled = true;
                cb.classList.remove('already-paid');
                removeAmountHidden(hiddenContainer, pseudoId, mkey);
            }
        });

        amountSpans.forEach(span => { span.classList.remove('amount-hidden'); span.textContent = fmt(0); });

        updateTotals();
    }

    function disableRow(row) {
        row._currentStructureId = null;
        const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
        const amountSpans = Array.from(row.querySelectorAll('.amount-span'));
        checkboxes.forEach(cb => {
            const isAlreadyPaid = cb.classList.contains('already-paid');
            if (!isAlreadyPaid) { cb.checked = false; cb.disabled = true; }
            else { cb.checked = true; cb.disabled = true; }
            cb.removeAttribute('name');
            cb.setAttribute('data-amount', '0');
        });
        amountSpans.forEach(span => { span.classList.add('amount-hidden'); span.textContent = ' '; });
        const prev = row.querySelector('.hidden-fee-ids'); if (prev) prev.remove();
        updateTotals();
    }

    // initialize stable row indexes
    document.querySelectorAll('tbody tr').forEach((row, idx) => row.dataset.rowIndex = idx);

    // initialize each row according to attributes
    document.querySelectorAll('tbody tr').forEach(row => {
        const requires = row.getAttribute('data-requires-location') === '1';
        const defaultStructureId = row.getAttribute('data-default-structure');
        const feeType = row.getAttribute('data-fee-type') || '';

        if (requires) {
            const select = row.querySelector('.location-select');
            const custom = row.querySelector('.location-size-custom');

            if (defaultStructureId) enableRowWithStructure(row, defaultStructureId);
            else {
                const paidList = getPaidList(null, feeType);
                const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
                checkboxes.forEach(cb => {
                    const mOriginal = String(cb.getAttribute('data-month') || '');
                    const mkey = mOriginal.toLowerCase();
                    cb.value = mOriginal;
                    if (paidList.includes(mkey)) {
                        cb.checked = true; cb.disabled = true; cb.classList.add('already-paid');
                        cb.removeAttribute('name');
                    } else {
                        cb.checked = false; cb.disabled = true; cb.classList.remove('already-paid');
                        cb.removeAttribute('name');
                    }
                });
                Array.from(row.querySelectorAll('.amount-span')).forEach(span => span.classList.add('amount-hidden'));
            }

            if (select) {
                select.addEventListener('change', function() {
                    if (this.value === '') {
                        if (custom) custom.classList.add('d-none');
                        if (defaultStructureId) enableRowWithStructure(row, defaultStructureId);
                        else {
                            const paidList = getPaidList(null, feeType);
                            const checkboxes = Array.from(row.querySelectorAll('.month-checkbox'));
                            checkboxes.forEach(cb => {
                                const mOriginal = String(cb.getAttribute('data-month') || '');
                                const mkey = mOriginal.toLowerCase();
                                cb.value = mOriginal;
                                if (paidList.includes(mkey)) { cb.checked = true; cb.disabled = true; cb.classList.add('already-paid'); cb.removeAttribute('name'); }
                                else { cb.checked = false; cb.disabled = true; cb.classList.remove('already-paid'); cb.removeAttribute('name'); }
                                cb.setAttribute('data-amount', '0');
                            });
                            Array.from(row.querySelectorAll('.amount-span')).forEach(span => { span.classList.add('amount-hidden'); span.textContent = ' ';});
                        }
                    } else if (this.value === '__other__') {
                        if (custom) {
                            custom.classList.remove('d-none'); custom.value = '';
                            const onTyping = () => {
                                if (custom.value.trim().length) {
                                    const tempId = 'other__' + Math.random().toString(36).slice(2,8);
                                    feeMap[tempId] = {
                                        id: tempId,
                                        location_size: custom.value.trim(),
                                        april:0, may:0, june:0, july:0, august:0, september:0,
                                        october:0, november:0, december:0, january:0, february:0, march:0,
                                        fee_type: feeType
                                    };
                                    enableRowWithStructure(row, tempId);
                                } else {
                                    if (defaultStructureId) enableRowWithStructure(row, defaultStructureId); else disableRow(row);
                                }
                            };
                            custom.removeEventListener('input', onTyping);
                            custom.addEventListener('input', onTyping);
                        } else {
                            if (defaultStructureId) enableRowWithStructure(row, defaultStructureId); else disableRow(row);
                        }
                    } else {
                        if (custom) custom.classList.add('d-none');
                        enableRowWithStructure(row, this.value);
                    }
                });
            }
        } else {
            const autoInput = row.querySelector('.auto-fee-structure-id');
            if (autoInput) {
                const structId = String(autoInput.value);
                if (feeMap[structId]) enableRowWithStructure(row, structId);
                else enableRowWithFeeType(row, feeType);
            } else {
                enableRowWithFeeType(row, feeType);
            }
        }
    });

    // initial totals
    updateTotals();

    // payment mode toggle unchanged
    const paymentMode = document.getElementById('payment_mode');
    if (paymentMode) {
        paymentMode.addEventListener('change', function () {
            const bankDetails = document.getElementById('bank_details');
            if (["Bank Transfer", "Cheque"].includes(this.value)) bankDetails.classList.remove('d-none');
            else bankDetails.classList.add('d-none');
        });
    }
});
</script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
