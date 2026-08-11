<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }
    .stat-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid var(--border);
        padding: 22px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 18px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 14px 25px -5px rgba(0,0,0,0.08); }
    
    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
    .stat-icon.green { background: #dcfce7; color: #15803d; }
    .stat-icon.blue { background: #dbeafe; color: #1d4ed8; }
    .stat-icon.purple { background: #f3e8ff; color: #7e22ce; }
    .stat-icon.amber { background: #fef3c7; color: #b45309; }

    .stat-val { font-size: 26px; font-weight: 800; color: var(--text-main); line-height: 1.1; margin-top: 4px; }
    .stat-title { font-size: 13px; font-weight: 600; color: var(--text-muted); }

    .pipeline-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 28px;
    }
    .pipeline-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid var(--border);
        padding: 14px;
        text-align: center;
    }
    .pipeline-count { font-size: 20px; font-weight: 800; color: var(--primary); }
    .pipeline-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-top: 4px; }
</style>

<!-- 1. Top Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fa-solid fa-dollar-sign"></i>
        </div>
        <div>
            <div class="stat-title">Total Revenue</div>
            <div class="stat-val"><?= $app_settings['currency_symbol'] . number_format($stats['total_revenue'], 2); ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa-solid fa-cart-flatbed-suitcases"></i>
        </div>
        <div>
            <div class="stat-title">Total Orders</div>
            <div class="stat-val"><?= $stats['total_orders']; ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <div class="stat-title">Total Customers</div>
            <div class="stat-val"><?= $stats['total_customers']; ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon amber">
            <i class="fa-solid fa-tags"></i>
        </div>
        <div>
            <div class="stat-title">Active Coupons</div>
            <div class="stat-val"><?= $stats['active_coupons']; ?></div>
        </div>
    </div>
</div>

<!-- 2. Order Status Pipeline Counts -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-list-check" style="color:var(--primary); margin-right:8px;"></i> Live Order Status Overview</h3>
        <a href="<?= site_url('admin/orders'); ?>" class="btn btn-secondary btn-sm" style="font-size:12px;">View All Orders &rarr;</a>
    </div>

    <?php
    $status_counts = array(
        'orderPlaced' => 0,
        'pickedUp' => 0,
        'inWashing' => 0,
        'qualityCheck' => 0,
        'readyForDelivery' => 0,
        'outForDelivery' => 0,
        'delivered' => 0,
        'cancelled' => 0
    );
    foreach ($recent_orders as $ord) {
        if (isset($status_counts[$ord['status']])) {
            $status_counts[$ord['status']]++;
        }
    }
    ?>

    <div class="pipeline-grid">
        <div class="pipeline-card">
            <div class="pipeline-count"><?= $status_counts['orderPlaced']; ?></div>
            <div class="pipeline-label">Placed</div>
        </div>
        <div class="pipeline-card">
            <div class="pipeline-count"><?= $status_counts['pickedUp']; ?></div>
            <div class="pipeline-label">Picked Up</div>
        </div>
        <div class="pipeline-card">
            <div class="pipeline-count"><?= $status_counts['inWashing']; ?></div>
            <div class="pipeline-label">Washing</div>
        </div>
        <div class="pipeline-card">
            <div class="pipeline-count"><?= $status_counts['qualityCheck']; ?></div>
            <div class="pipeline-label">Quality Check</div>
        </div>
        <div class="pipeline-card">
            <div class="pipeline-count"><?= $status_counts['readyForDelivery']; ?></div>
            <div class="pipeline-label">Ready</div>
        </div>
        <div class="pipeline-card">
            <div class="pipeline-count"><?= $status_counts['outForDelivery']; ?></div>
            <div class="pipeline-label">Out Delivery</div>
        </div>
        <div class="pipeline-card">
            <div class="pipeline-count" style="color:#16a34a;"><?= $status_counts['delivered']; ?></div>
            <div class="pipeline-label">Delivered</div>
        </div>
    </div>
</div>

<!-- 3. Recent Orders Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary); margin-right:8px;"></i> Recent Customer Orders</h3>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Pickup Date & Slot</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recent_orders)): ?>
                    <?php foreach (array_slice($recent_orders, 0, 6) as $order): ?>
                        <tr>
                            <td><strong style="color:var(--primary);"><?= $order['id']; ?></strong></td>
                            <td>
                                <div><strong><?= htmlspecialchars($order['customer_name']); ?></strong></div>
                                <div style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($order['customer_phone']); ?></div>
                            </td>
                            <td>
                                <div><?= date('d M Y', strtotime($order['pickup_date'])); ?></div>
                                <div style="font-size:12px; color:var(--text-muted);"><?= $order['pickup_time_slot']; ?></div>
                            </td>
                            <td><strong><?= $app_settings['currency_symbol'] . number_format($order['total_amount'], 2); ?></strong></td>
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
                            <td>
                                <a href="<?= site_url('admin/order_detail/' . $order['id']); ?>" class="btn btn-secondary" style="padding:6px 12px; font-size:12px;">
                                    View Details &rarr;
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--text-muted);">No customer orders found in system yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
