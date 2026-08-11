<div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
    <div>
        <!-- Order Items & Invoice breakdown -->
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Order #<?= $order['id']; ?> Items</h3>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])); ?></div>
                </div>
                <a href="<?= site_url('admin/orders'); ?>" class="btn btn-secondary" style="font-size:12px;">&larr; Back to Orders</a>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Service Item</th>
                            <th>Service Type</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($order['items'])): ?>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($item['product_name']); ?></strong></td>
                                    <td><span class="badge badge-inactive"><?= ucfirst($item['service_type']); ?></span></td>
                                    <td>$<?= number_format($item['unit_price'], 2); ?></td>
                                    <td><strong>x<?= $item['quantity']; ?></strong></td>
                                    <td><strong>$<?= number_format($item['total_price'], 2); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border); display:flex; justify-content:flex-end;">
                <div style="width:280px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px;">
                        <span style="color:var(--text-muted);">Subtotal:</span>
                        <strong>$<?= number_format($order['subtotal'], 2); ?></strong>
                    </div>
                    <?php if ($order['discount'] > 0): ?>
                        <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px; color:#16a34a;">
                            <span>Discount (<?= $order['applied_coupon_code']; ?>):</span>
                            <strong>-$<?= number_format($order['discount'], 2); ?></strong>
                        </div>
                    <?php endif; ?>
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px;">
                        <span style="color:var(--text-muted);">Tax (GST):</span>
                        <strong>$<?= number_format($order['tax'], 2); ?></strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:14px;">
                        <span style="color:var(--text-muted);">Delivery Fee:</span>
                        <strong>$<?= number_format($order['delivery_fee'], 2); ?></strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding-top:12px; border-top:2px solid var(--border); font-size:18px; font-weight:800; color:var(--primary);">
                        <span>Total Payable:</span>
                        <span>$<?= number_format($order['total_amount'], 2); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule & Address -->
        <div class="card">
            <h3 class="card-title" style="margin-bottom:16px;"><i class="fa-solid fa-truck-ramp-box" style="color:var(--primary); margin-right:8px;"></i> Pickup & Delivery Logistics</h3>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <div style="background:#f8fafc; padding:16px; border-radius:12px; border:1px solid var(--border);">
                    <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Pickup Date & Time</div>
                    <div style="font-size:15px; font-weight:700; margin-top:6px;"><?= date('l, d M Y', strtotime($order['pickup_date'])); ?></div>
                    <div style="font-size:13px; color:var(--primary); font-weight:600; margin-top:2px;"><?= $order['pickup_time_slot']; ?></div>
                </div>
                <div style="background:#f8fafc; padding:16px; border-radius:12px; border:1px solid var(--border);">
                    <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Delivery Date & Time</div>
                    <div style="font-size:15px; font-weight:700; margin-top:6px;"><?= date('l, d M Y', strtotime($order['delivery_date'])); ?></div>
                    <div style="font-size:13px; color:var(--primary); font-weight:600; margin-top:2px;"><?= $order['delivery_time_slot']; ?></div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <!-- Update Order Status Widget -->
        <div class="card" style="border-top:4px solid var(--primary);">
            <h3 class="card-title" style="margin-bottom:16px;"><i class="fa-solid fa-pen-to-square" style="color:var(--primary); margin-right:8px;"></i> Update Order Status</h3>
            <form action="<?= site_url('admin/update_order_status'); ?>" method="POST">
                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                <div style="margin-bottom:16px;">
                    <label style="display:block; font-size:12px; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Order Progress Status</label>
                    <select name="status" class="form-control" style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--border); font-size:14px; font-weight:600;">
                        <option value="orderPlaced" <?= ($order['status'] === 'orderPlaced') ? 'selected' : ''; ?>>1. Order Placed</option>
                        <option value="pickedUp" <?= ($order['status'] === 'pickedUp') ? 'selected' : ''; ?>>2. Clothes Picked Up</option>
                        <option value="inWashing" <?= ($order['status'] === 'inWashing') ? 'selected' : ''; ?>>3. In Cleaning / Washing</option>
                        <option value="qualityCheck" <?= ($order['status'] === 'qualityCheck') ? 'selected' : ''; ?>>4. Quality Check</option>
                        <option value="readyForDelivery" <?= ($order['status'] === 'readyForDelivery') ? 'selected' : ''; ?>>5. Ready for Delivery</option>
                        <option value="outForDelivery" <?= ($order['status'] === 'outForDelivery') ? 'selected' : ''; ?>>6. Out for Delivery</option>
                        <option value="delivered" <?= ($order['status'] === 'delivered') ? 'selected' : ''; ?>>7. Delivered</option>
                        <option value="cancelled" <?= ($order['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                    <i class="fa-solid fa-floppy-disk"></i> Save & Send Email
                </button>
            </form>
        </div>

        <!-- Payment Status Control Widget -->
        <div class="card" style="border-top:4px solid #16a34a;">
            <h3 class="card-title" style="margin-bottom:16px;"><i class="fa-solid fa-credit-card" style="color:#16a34a; margin-right:8px;"></i> Payment Status & Control</h3>
            
            <div style="background:#f8fafc; padding:14px; border-radius:10px; border:1px solid var(--border); margin-bottom:16px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <span style="font-size:13px; font-weight:600; color:var(--text-muted);">Payment Status:</span>
                    <?php if (($order['payment_status'] ?? 'unpaid') === 'paid'): ?>
                        <span class="badge badge-active"><i class="fa-solid fa-circle-check"></i> PAID</span>
                    <?php else: ?>
                        <span class="badge badge-cancelled"><i class="fa-solid fa-clock"></i> UNPAID</span>
                    <?php endif; ?>
                </div>

                <div style="font-size:13px; margin-bottom:6px;">
                    <strong>Method:</strong> <?= htmlspecialchars($order['payment_method']); ?>
                </div>

                <?php if (!empty($order['transaction_id'])): ?>
                    <div style="font-size:12px; color:var(--text-muted); font-family:monospace; background:#e2e8f0; padding:4px 8px; border-radius:6px; word-break:break-all;">
                        Txn ID: <?= htmlspecialchars($order['transaction_id']); ?>
                    </div>
                <?php endif; ?>
            </div>

            <form action="<?= site_url('admin/update_payment_status'); ?>" method="POST">
                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                <?php if (($order['payment_status'] ?? 'unpaid') === 'paid'): ?>
                    <input type="hidden" name="payment_status" value="unpaid">
                    <button type="submit" class="btn btn-secondary" style="width:100%; justify-content:center; color:#dc2626; background:#fee2e2;">
                        <i class="fa-solid fa-ban"></i> Mark Order as UNPAID
                    </button>
                <?php else: ?>
                    <input type="hidden" name="payment_status" value="paid">
                    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; background:#16a34a;">
                        <i class="fa-solid fa-check"></i> Mark Order as PAID
                    </button>
                <?php endif; ?>
            </form>
        </div>

        <!-- Customer Info -->
        <div class="card">
            <h3 class="card-title" style="margin-bottom:16px;"><i class="fa-solid fa-user" style="color:var(--primary); margin-right:8px;"></i> Customer Info</h3>
            <div style="font-size:14px; line-height:1.8;">
                <div><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']); ?></div>
                <div><strong>Phone:</strong> <?= htmlspecialchars($order['customer_phone']); ?></div>
                <div><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']); ?></div>
                <?php if (!empty($order['instructions'])): ?>
                    <div style="margin-top:12px; padding-top:12px; border-top:1px solid var(--border);">
                        <strong>Instructions:</strong>
                        <div style="font-size:13px; color:var(--text-muted); background:#f8fafc; padding:10px; border-radius:8px; margin-top:4px;">
                            <?= htmlspecialchars($order['instructions']); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Address Info -->
        <div class="card">
            <h3 class="card-title" style="margin-bottom:16px;"><i class="fa-solid fa-location-dot" style="color:var(--primary); margin-right:8px;"></i> Delivery Address</h3>
            <div style="font-size:14px; color:#334155; line-height:1.6;">
                <?php if (!empty($order['address'])): ?>
                    <div><strong>Street:</strong> <?= htmlspecialchars($order['address']['street'] ?? ''); ?></div>
                    <div><strong>City & Zip:</strong> <?= htmlspecialchars($order['address']['city'] ?? '') . ' ' . htmlspecialchars($order['address']['zipCode'] ?? ''); ?></div>
                    <?php if (!empty($order['address']['landmark'])): ?>
                        <div><strong>Landmark:</strong> <?= htmlspecialchars($order['address']['landmark']); ?></div>
                    <?php endif; ?>
                <?php else: ?>
                    <div>Address not detailed.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
