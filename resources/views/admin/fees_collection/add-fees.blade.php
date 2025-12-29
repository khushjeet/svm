@extends('layouts.app')

@section('content_one')
<div class="container" style="width: 1200px; height: 1200px;">
    <h3 class="mb-3">Students List</h3>
    <div class="card p-4">
        <form>
            <div class="row">
                <div class="col-md-4">
                    <label for="class" class="form-label">Class <span class="text-danger">*</span></label>
                    <select id="class" class="form-control">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="academic_year" class="form-label">Academic Year <span class="text-danger">*</span></label>
                    <select id="academic_year" class="form-control">
                        <option>2024-2025</option>
                        <option>2023-2024</option>
                    </select>
                </div>
                <div class="col-md-4 mt-4">
                    <button type="submit" class="btn btn-primary">Filter Record</button>
                </div>
            </div>
        </form>
        <hr>
        <table class="table table-bordered" id="studentsTable">
            <thead>
                <tr>
                    <th>S. No.</th>
                    <th>Fee Collect</th>
                    <th>Image</th>
                    <th>Admission No.</th>
                    <th>Student Name</th>
                    <th>Father Name</th>
                    <th>Mother Name</th>
                    <th>Gender</th>
                    <th>DOA</th>
                    <th>DOB</th>
                    <th>Mobile Number</th>
                    <th>Class</th>
                    <th>Address</th>
                    <th>Caste Category</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <!-- Collect Fee Button -->
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#collectFeeModal">
                           Collect Fee
                        </button>
                    </td>
                    <td><img src="{{ asset('images/student1.jpg') }}" width="50"></td>
                    <td>BNAP/1</td>
                    <td>Shshank</td>
                    <td>Test</td>
                    <td>Test</td>
                    <td>Male</td>
                    <td>2024-05-05</td>
                    <td>2024-05-03</td>
                    <td>88888888</td>
                    <td>1</td>
                    <td>India</td>
                    <td>General</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Collect Fee Modal -->
<div class="modal fade" id="collectFeeModal" tabindex="-1" aria-labelledby="collectFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="collectFeeModalLabel">Collect Fee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST">
                    @csrf
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Fee Type</th>
                                <th>Amount</th>
                                <th>Select</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Bus Fee</td>
                                <td>200</td>
                                <td><input type="checkbox" name="fees[bus]" value="200"></td>
                            </tr>
                            <tr>
                                <td>Exam Fee</td>
                                <td>500</td>
                                <td><input type="checkbox" name="fees[exam]" value="500"></td>
                            </tr>
                            <tr>
                                <td>Lab Fee</td>
                                <td>1200</td>
                                <td><input type="checkbox" name="fees[lab]" value="1200"></td>
                            </tr>
                            <tr>
                                <td>Security Fee</td>
                                <td>100</td>
                                <td><input type="checkbox" name="fees[security]" value="100"></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mb-3">
                        <label for="payment_mode" class="form-label">Payment Mode</label>
                        <select class="form-control" id="payment_mode" name="payment_mode">
                            <option value="Cash">Cash</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="check_no" class="form-label">Check No</label>
                        <input type="text" class="form-control" id="check_no" name="check_no">
                    </div>

                    <div class="mb-3">
                        <label for="branch" class="form-label">Branch</label>
                        <input type="text" class="form-control" id="branch" name="branch">
                    </div>

                    <div class="mb-3">
                        <label for="bank_name" class="form-label">Bank Name</label>
                        <input type="text" class="form-control" id="bank_name" name="bank_name">
                    </div>

                    <div class="mb-3">
                        <label for="remark" class="form-label">Remark</label>
                        <textarea class="form-control" id="remark" name="remark">NA</textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Submit</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#studentsTable').DataTable();
    });
</script>
@endsection
