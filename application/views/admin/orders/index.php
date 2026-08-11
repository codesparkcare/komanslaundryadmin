<div class="card">
    <div class="card-header" style="flex-wrap:wrap; gap:16px;">
        <h3 class="card-title"><i class="fa-solid fa-basket-shopping" style="color:var(--primary); margin-right:8px;"></i> Customer Orders</h3>

        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="<?= site_url('admin/orders'); ?>" class="btn <?= ($status_filter === 'all') ? 'btn-primary' : 'btn-secondary'; ?>" style="font-size:12px; padding:6px 12px;">All Orders</a>
            <a href="<?= site_url('admin/orders?status=orderPlaced'); ?>" class="btn <?= ($status_filter === 'orderPlaced') ? 'btn-primary' : 'btn-secondary'; ?>" style="font-size:12px; padding:6px 12px;">Placed</a>
            <a href="<?= site_url('admin/orders?status=inWashing'); ?>" class="btn <?= ($status_filter === 'inWashing') ? 'btn-primary' : 'btn-secondary'; ?>" style="font-size:12px; padding:6px 12px;">In Washing</a>
            <a href="<?= site_url('admin/orders?status=outForDelivery'); ?>" class="btn <?= ($status_filter === 'outForDelivery') ? 'btn-primary' : 'btn-secondary'; ?>" style="font-size:12px; padding:6px 12px;">Out Delivery</a>
            <a href="<?= site_url('admin/orders?status=delivered'); ?>" class="btn <?= ($status_filter === 'delivered') ? 'btn-primary' : 'btn-secondary'; ?>" style="font-size:12px; padding:6px 12px;">Delivered</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Phone / Email</th>
                    <th>Pickup Date</th>
                    <th>Total Price</th>
                    <th>Payment</th>
                    <th>Order Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong style="color:var(--primary);"><?= $order['id']; ?></strong></td>
                            <td><strong><?= htmlspecialchars($order['customer_name']); ?></strong></td>
                            <td>
                                <div><?= htmlspecialchars($order['customer_phone']); ?></div>
                                <div style="font-size:11px; color:var(--text-muted);"><?= htmlspecialchars($order['customer_email']); ?></div>
                            </td>
                            <td>
                                <div><?= date('d M Y', strtotime($order['pickup_date'])); ?></div>
                                <div style="font-size:11px; color:var(--text-muted);"><?= $order['pickup_time_slot']; ?></div>
                            </td>
                            <td><strong>$<?= number_format($order['total_amount'], 2); ?></strong></td>
                            <td>
                                <div>
                                    <?php if (($order['payment_status'] ?? 'unpaid') === 'paid'): ?>
                                        <span class="badge badge-active"><i class="fa-solid fa-circle-check"></i> PAID</span>
                                    <?php else: ?>
                                        <span class="badge badge-cancelled"><i class="fa-solid fa-clock"></i> UNPAID</span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size:11px; color:var(--text-muted); margin-top:2px;">
                                    <?= htmlspecialchars($order['payment_method']); ?>
                                </div>
                            </td>
                            <td>
                                <?php
                                $badge_class = 'badge-placed';
                                if ($order['status'] === 'pickedUp') $badge_class = 'badge-pickedup';
                                elseif ($order['status'] === 'inWashing') $badge_class = 'badge-washing';
                                elseif ($order['status'] === 'qualityCheck') $badge_class = 'badge-quality';
                                elseif ($order['status'] === 'readyForDelivery') $badge_class = 'badge-ready';
                                elseif ($order['status'] === 'outForDelivery') $badge_class = 'badge-delivery';
                                elseif ($order['status'] === 'delivered') $badge_class = 'badge-delivered';
                                elseif ($order['status'] === 'cancelled') $badge_class = 'badge-cancelled';
                                ?>
                                <span class="badge <?= $badge_class; ?>"><?= ucfirst(preg_replace('/(?<!^)[A-Z]/', ' $0', $order['status'])); ?></span>
                            </td>
                            <td style="display:flex; gap:6px;">
                                <a href="<?= site_url('admin/order_detail/' . $order['id']); ?>" class="btn btn-secondary" style="padding:6px 10px; font-size:12px;">
                                    <i class="fa-solid fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center; padding:30px; color:var(--text-muted);">No orders match the selected filter.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
