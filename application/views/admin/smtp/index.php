<div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fa-solid fa-paper-plane" style="color:var(--primary); margin-right:8px;"></i> Dynamic SMTP Email Server Settings</h3>
                <span class="badge <?= $smtp['enable_email'] == 1 ? 'badge-active' : 'badge-inactive'; ?>">
                    <?= $smtp['enable_email'] == 1 ? 'SMTP Mailer Active' : 'SMTP Mailer Disabled'; ?>
                </span>
            </div>

            <form action="<?= site_url('admin/save_smtp'); ?>" method="POST">
                <div style="margin-bottom:20px;">
                    <label style="display:flex; align-items:center; gap:10px; font-size:14px; font-weight:700; cursor:pointer; background:#f8fafc; padding:14px; border-radius:10px; border:1px solid var(--border);">
                        <input type="checkbox" name="enable_email" value="1" <?= $smtp['enable_email'] == 1 ? 'checked' : ''; ?> style="width:18px; height:18px;">
                        Enable Automatic Order Status Email Notifications
                    </label>
                </div>

                <div style="display:grid; grid-template-columns: 2fr 1fr; gap:16px; margin-bottom:16px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">SMTP Host Server</label>
                        <input type="text" name="host" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= htmlspecialchars($smtp['host']); ?>" placeholder="smtp.gmail.com" required>
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">SMTP Port</label>
                        <input type="number" name="port" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= htmlspecialchars($smtp['port']); ?>" placeholder="587" required>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">SMTP Username / Account Email</label>
                        <input type="email" name="username" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= htmlspecialchars($smtp['username']); ?>" required>
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">SMTP Password / App Key</label>
                        <input type="password" name="password" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= htmlspecialchars($smtp['password']); ?>" required>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:24px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Sender Display Name</label>
                        <input type="text" name="sender_name" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= htmlspecialchars($smtp['sender_name']); ?>" placeholder="Komans Laundry Services" required>
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Sender Email Address</label>
                        <input type="email" name="sender_email" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" value="<?= htmlspecialchars($smtp['sender_email']); ?>" placeholder="notifications@komanslaundry.com" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Save SMTP Credentials
                </button>
            </form>
        </div>
    </div>

    <div>
        <div class="card" style="border-top:4px solid #06b6d4;">
            <h3 class="card-title" style="margin-bottom:16px;"><i class="fa-solid fa-vial" style="color:#06b6d4; margin-right:8px;"></i> Live SMTP Test</h3>
            <p style="font-size:13px; color:var(--text-muted); margin-bottom:16px; line-height:1.5;">
                Dispatch a test email to verify your SMTP server host, authentication, and port configuration.
            </p>

            <form action="<?= site_url('admin/test_smtp'); ?>" method="POST">
                <div style="margin-bottom:14px;">
                    <label style="display:block; font-size:12px; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Recipient Email</label>
                    <input type="email" name="test_email" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="your.name@example.com" value="<?= $this->session->userdata('admin_email'); ?>" required>
                </div>

                <button type="submit" class="btn btn-secondary" style="width:100%; justify-content:center; background:#e0f2fe; color:#0369a1;">
                    <i class="fa-solid fa-paper-plane"></i> Dispatch Test Email
                </button>
            </form>
        </div>
    </div>
</div>
