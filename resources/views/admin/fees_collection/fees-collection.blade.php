<!-- resources/views/fees/collect_fee.blade.php -->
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
