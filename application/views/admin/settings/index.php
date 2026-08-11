<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-sliders" style="color:var(--primary); margin-right:8px;"></i> General App Business Settings</h3>
    </div>

    <form action="<?= site_url('admin/save_settings'); ?>" method="POST">
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px; margin-bottom:16px;">
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Laundry App Brand Name</label>
                <input type="text" name="app_name" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= htmlspecialchars($app_settings['app_name']); ?>" required>
            </div>
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Currency Symbol</label>
                <input type="text" name="currency_symbol" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= htmlspecialchars($app_settings['currency_symbol']); ?>" required>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap:16px; margin-bottom:20px;">
            <div>
                <label style="font-size:12px; font-weight:600;">Tax / GST Rate (e.g. 0.05 for 5%)</label>
                <input type="number" step="0.001" name="tax_rate" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="<?= htmlspecialchars($app_settings['tax_rate']); ?>" required>
            </div>
            <div>
                <label style="font-size:12px; font-weight:600;">Standard Delivery Fee ($)</label>
                <input type="number" step="0.01" name="standard_delivery_fee" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="<?= htmlspecialchars($app_settings['standard_delivery_fee']); ?>" required>
            </div>
            <div>
                <label style="font-size:12px; font-weight:600;">Express Delivery Fee ($)</label>
                <input type="number" step="0.01" name="express_delivery_fee" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="<?= htmlspecialchars($app_settings['express_delivery_fee']); ?>" required>
            </div>
            <div>
                <label style="font-size:12px; font-weight:600;">Free Delivery Min Order ($)</label>
                <input type="number" step="0.01" name="min_order_free_delivery" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="<?= htmlspecialchars($app_settings['min_order_free_delivery']); ?>" required>
            </div>
        </div>

        <!-- Dynamic Payment Gateways Configuration Card -->
        <div style="background:#f8fafc; padding:20px; border-radius:12px; border:1px solid var(--border); margin-bottom:24px;">
            <h4 style="font-size:15px; font-weight:700; color:var(--primary); margin-bottom:14px;">
                <i class="fa-solid fa-credit-card" style="margin-right:6px;"></i> Payment Gateway Controls & Razorpay Setup
            </h4>

            <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:16px; margin-bottom:16px;">
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; background:white; padding:10px 14px; border-radius:8px; border:1px solid var(--border);">
                    <input type="checkbox" name="enable_cod" value="1" <?= ($app_settings['enable_cod'] ?? 1) == 1 ? 'checked' : ''; ?> style="width:16px; height:16px;">
                    Enable Cash on Delivery (COD)
                </label>

                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; background:white; padding:10px 14px; border-radius:8px; border:1px solid var(--border);">
                    <input type="checkbox" name="enable_online_payment" value="1" <?= ($app_settings['enable_online_payment'] ?? 1) == 1 ? 'checked' : ''; ?> style="width:16px; height:16px;">
                    Enable Online Payment Mode
                </label>

                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer; background:white; padding:10px 14px; border-radius:8px; border:1px solid var(--border);">
                    <input type="checkbox" name="enable_razorpay" value="1" <?= ($app_settings['enable_razorpay'] ?? 1) == 1 ? 'checked' : ''; ?> style="width:16px; height:16px;">
                    Enable Razorpay Gateway
                </label>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                <div>
                    <label style="display:block; font-size:12px; font-weight:700; color:var(--text-muted); margin-bottom:4px;">Razorpay Key ID</label>
                    <input type="text" name="razorpay_key_id" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; font-family:monospace;" value="<?= htmlspecialchars($app_settings['razorpay_key_id'] ?? 'rzp_test_laundry123'); ?>" placeholder="rzp_test_...">
                </div>

                <div>
                    <label style="display:block; font-size:12px; font-weight:700; color:var(--text-muted); margin-bottom:4px;">Razorpay Key Secret</label>
                    <input type="password" name="razorpay_key_secret" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; font-family:monospace;" value="<?= htmlspecialchars($app_settings['razorpay_key_secret'] ?? 'secret_key_123'); ?>" placeholder="••••••••••••">
                </div>
            </div>
        </div>

        <div style="margin-bottom:24px;">
            <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Pickup & Delivery Time Slots (One per line)</label>
            <?php
            $slots_text = implode("\n", json_decode($app_settings['time_slots'], true) ?? []);
            ?>
            <textarea name="time_slots" class="form-control" style="width:100%; padding:12px; border:1px solid var(--border); border-radius:8px; height:120px; font-family:monospace;" required><?= htmlspecialchars($slots_text); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> Save App & Payment Settings
        </button>
    </form>
</div>
