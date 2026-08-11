<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-users" style="color:var(--primary); margin-right:8px;"></i> App Customer Roster</h3>
        <span class="badge badge-placed"><?= count($customers); ?> Total Customers</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Phone Number</th>
                    <th>Email Address</th>
                    <th>Total Orders</th>
                    <th>Status</th>
                    <th>Registered On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $cust): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <img src="<?= $cust['avatar'] ? $cust['avatar'] : 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=200&q=80'; ?>" style="width:36px; height:36px; border-radius:50%; object-fit:cover;">
                                    <strong><?= htmlspecialchars($cust['name']); ?></strong>
                                </div>
                            </td>
                            <td><strong><?= htmlspecialchars($cust['phone']); ?></strong></td>
                            <td><?= htmlspecialchars($cust['email']) ? htmlspecialchars($cust['email']) : '<em style="color:var(--text-muted);">Not provided</em>'; ?></td>
                            <td><span class="badge badge-ready"><?= $cust['total_orders']; ?> Orders</span></td>
                            <td>
                                <?php if ($cust['is_active'] == 1): ?>
                                    <span class="badge badge-active">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Disabled</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y', strtotime($cust['created_at'])); ?></td>
                            <td>
                                <a href="<?= site_url('admin/toggle_customer_status/' . $cust['id']); ?>" class="btn <?= ($cust['is_active'] == 1) ? 'btn-secondary' : 'btn-primary'; ?>" style="padding:6px 12px; font-size:12px;">
                                    <?= ($cust['is_active'] == 1) ? '<i class="fa-solid fa-ban"></i> Deactivate' : '<i class="fa-solid fa-check"></i> Activate'; ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center; padding:30px; color:var(--text-muted);">No customers found in database.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
