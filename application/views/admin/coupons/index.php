<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-ticket" style="color:var(--primary); margin-right:8px;"></i> Promotional Coupons & Promo Codes</h3>
        <button class="btn btn-primary" onclick="openAddCouponModal()">
            <i class="fa-solid fa-plus"></i> Create New Coupon
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Promo Code</th>
                    <th>Title & Description</th>
                    <th>Discount</th>
                    <th>Min Order Value</th>
                    <th>First Order Only?</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($coupons)): ?>
                    <?php foreach ($coupons as $cp): ?>
                        <tr>
                            <td><strong style="background:#f1f5f9; padding:4px 8px; border-radius:6px; font-family:monospace; color:var(--primary);"><?= htmlspecialchars($cp['code']); ?></strong></td>
                            <td>
                                <strong><?= htmlspecialchars($cp['title']); ?></strong>
                                <div style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($cp['description']); ?></div>
                            </td>
                            <td>
                                <strong>
                                    <?= $cp['is_percentage'] == 1 ? $cp['discount_value'] . '%' : '$' . number_format($cp['discount_value'], 2); ?> OFF
                                </strong>
                            </td>
                            <td>$<?= number_format($cp['min_order_value'], 2); ?></td>
                            <td>
                                <?php if ($cp['is_first_order_only'] == 1): ?>
                                    <span class="badge badge-quality">Yes (1st Order)</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">All Users</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y', strtotime($cp['expiry_date'])); ?></td>
                            <td>
                                <?php if ($cp['is_active'] == 1): ?>
                                    <span class="badge badge-active">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Disabled</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-secondary" style="padding:6px 10px; font-size:12px;" onclick='editCoupon(<?= json_encode($cp); ?>)'>
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>
                                <a href="<?= site_url('admin/delete_coupon/' . $cp['id']); ?>" class="btn btn-danger" style="padding:6px 10px; font-size:12px;" onclick="return confirm('Are you sure you want to delete this coupon?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center; padding:30px; color:var(--text-muted);">No coupons created yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for Add/Edit Coupon -->
<div id="couponModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(15,23,42,0.7); backdrop-filter:blur(4px); z-index:999; align-items:center; justify-content:center; padding:20px; overflow-y:auto;">
    <div class="card" style="width:100%; max-width:550px; margin:20px auto;">
        <div class="card-header">
            <h3 class="card-title" id="cpModalTitle">Create New Coupon</h3>
            <button type="button" style="background:none; border:none; font-size:20px; cursor:pointer;" onclick="closeModal('couponModal')">&times;</button>
        </div>
        <form action="<?= site_url('admin/save_coupon'); ?>" method="POST">
            <input type="hidden" name="id" id="cp_id">

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Promo Code</label>
                    <input type="text" name="code" id="cp_code" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; text-transform:uppercase;" placeholder="WELCOME100" required>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Coupon Title</label>
                    <input type="text" name="title" id="cp_title" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="First Order Special" required>
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Description</label>
                <input type="text" name="description" id="cp_desc" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="Get $10 OFF on your first laundry order!">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; margin-bottom:14px;">
                <div>
                    <label style="font-size:12px; font-weight:600;">Discount Value</label>
                    <input type="number" step="0.01" name="discount_value" id="cp_value" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="10.00" required>
                </div>
                <div>
                    <label style="font-size:12px; font-weight:600;">Type</label>
                    <select name="is_percentage" id="cp_is_percent" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;">
                        <option value="0">Flat Amount ($)</option>
                        <option value="1">Percentage (%)</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:12px; font-weight:600;">Min Order ($)</label>
                    <input type="number" step="0.01" name="min_order_value" id="cp_min_order" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="20.00">
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Max Discount ($)</label>
                    <input type="number" step="0.01" name="max_discount_amount" id="cp_max_discount" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="10.00">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Expiry Date</label>
                    <input type="date" name="expiry_date" id="cp_expiry" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= date('Y-m-d', strtotime('+1 year')); ?>" required>
                </div>
            </div>

            <div style="display:flex; gap:20px; margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="is_first_order_only" id="cp_first_only" value="1" style="width:16px; height:16px;">
                    First Order Only
                </label>
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="is_active" id="cp_active" value="1" checked style="width:16px; height:16px;">
                    Active Coupon
                </label>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('couponModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Coupon</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddCouponModal() {
    document.getElementById('cpModalTitle').innerText = 'Create New Coupon';
    document.getElementById('cp_id').value = '';
    document.getElementById('cp_code').value = '';
    document.getElementById('cp_title').value = '';
    document.getElementById('cp_desc').value = '';
    document.getElementById('cp_value').value = '10.00';
    document.getElementById('cp_is_percent').value = '0';
    document.getElementById('cp_min_order').value = '20.00';
    document.getElementById('cp_max_discount').value = '10.00';
    document.getElementById('cp_first_only').checked = false;
    document.getElementById('cp_active').checked = true;
    openModal('couponModal');
}

function editCoupon(cp) {
    document.getElementById('cpModalTitle').innerText = 'Edit Coupon';
    document.getElementById('cp_id').value = cp.id;
    document.getElementById('cp_code').value = cp.code;
    document.getElementById('cp_title').value = cp.title;
    document.getElementById('cp_desc').value = cp.description;
    document.getElementById('cp_value').value = cp.discount_value;
    document.getElementById('cp_is_percent').value = cp.is_percentage;
    document.getElementById('cp_min_order').value = cp.min_order_value;
    document.getElementById('cp_max_discount').value = cp.max_discount_amount;
    document.getElementById('cp_expiry').value = cp.expiry_date;
    document.getElementById('cp_first_only').checked = cp.is_first_order_only == 1;
    document.getElementById('cp_active').checked = cp.is_active == 1;
    openModal('couponModal');
}
</script>
