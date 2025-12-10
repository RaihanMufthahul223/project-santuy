<div class="container mt-5 pt-5" style="min-height: 80vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-people-fill text-primary"></i> User Management</h2>
        <a href="<?= BASEURL; ?>/admin" class="btn btn-outline-secondary btn-sm">Back to Deposits</a>
    </div>

    <div class="row">
        <div class="col-12">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="p-3">User Info</th>
                            <th>Plan</th>
                            <th>Current Balance</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['users'] as $user) : ?>
                            <tr>
                                <td class="p-3">
                                    <strong><?= Sanitizer::escape($user['username']); ?></strong><br>
                                    <small class="text-muted"><?= Sanitizer::escape($user['email']); ?></small>
                                </td>
                                <td>
                                    <?php if ($user['plan_id'] > 1): ?>
                                        <span class="badge bg-info text-dark">Invested</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Free</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <h5 class="fw-bold mb-1">$<?= number_format(Sanitizer::escape($user['balance']), 4); ?></h5>
                                    
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-success" 
                                                onclick="openBalanceModal(<?= Sanitizer::escape($user['id']); ?>, '<?= Sanitizer::escape($user['username']); ?>', 'add')">
                                            <i class="bi bi-plus-lg"></i> Add
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="openBalanceModal(<?= $user['id']; ?>, '<?= $user['username']; ?>', 'sub')">
                                            <i class="bi bi-dash-lg"></i> Cut
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-light text-muted"><i class="bi bi-pencil"></i> Edit</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="balanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitle">Update Balance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/admin/updateBalance" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="modalUserId">
                    <input type="hidden" name="type" id="modalType">
                    
                    <p id="modalText" class="mb-3">Enter amount for User...</p>
                    
                    <div class="input-group mb-3">
                        <span class="input-group-text">$</span>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" id="modalSubmitBtn">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>