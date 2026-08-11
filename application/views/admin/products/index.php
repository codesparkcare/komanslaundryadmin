<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-shirt" style="color:var(--primary); margin-right:8px;"></i> Laundry Services & Multi-Tier Pricing</h3>
        <button class="btn btn-primary" onclick="openAddProductModal()">
            <i class="fa-solid fa-plus"></i> Add New Product / Service
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Product / Service</th>
                    <th>Category</th>
                    <th>Wash & Fold</th>
                    <th>Wash & Iron</th>
                    <th>Steam Iron</th>
                    <th>Dry Clean</th>
                    <th>Tags</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <img src="<?= htmlspecialchars($prod['image_url']); ?>" style="width:44px; height:44px; border-radius:10px; object-fit:cover; border:1px solid var(--border);">
                                    <div>
                                        <strong><?= htmlspecialchars($prod['title']); ?></strong>
                                        <div style="font-size:11px; color:var(--text-muted); max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars($prod['description']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-placed"><?= htmlspecialchars($prod['category_title'] ? $prod['category_title'] : $prod['category_id']); ?></span></td>
                            <td>$<?= number_format($prod['wash_fold_price'], 2); ?></td>
                            <td><strong style="color:var(--primary);">$<?= number_format($prod['wash_iron_price'], 2); ?></strong></td>
                            <td>$<?= number_format($prod['steam_iron_price'], 2); ?></td>
                            <td><strong style="color:#7e22ce;">$<?= number_format($prod['dry_clean_price'], 2); ?></strong></td>
                            <td>
                                <?php if ($prod['is_popular'] == 1): ?>
                                    <span class="badge badge-quality">⭐ Popular</span>
                                <?php else: ?>
                                    <span style="color:var(--text-muted); font-size:12px;">Standard</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($prod['is_active'] == 1): ?>
                                    <span class="badge badge-active">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Disabled</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-secondary" style="padding:6px 10px; font-size:12px;" onclick='editProduct(<?= json_encode($prod); ?>)'>
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <a href="<?= site_url('admin/delete_product/' . $prod['id']); ?>" class="btn btn-danger" style="padding:6px 10px; font-size:12px;" onclick="return confirm('Are you sure you want to delete this product?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9" style="text-align:center; padding:30px; color:var(--text-muted);">No products found in catalog.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for Add/Edit Product -->
<div id="productModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(15,23,42,0.7); backdrop-filter:blur(4px); z-index:999; align-items:center; justify-content:center; padding:20px; overflow-y:auto;">
    <div class="card" style="width:100%; max-width:600px; margin:20px auto; max-height:90vh; overflow-y:auto;">
        <div class="card-header">
            <h3 class="card-title" id="prodModalTitle">Add New Product / Service</h3>
            <button type="button" style="background:none; border:none; font-size:20px; cursor:pointer;" onclick="closeModal('productModal')">&times;</button>
        </div>
        <form action="<?= site_url('admin/save_product'); ?>" method="POST">
            <input type="hidden" name="id" id="prod_id">
            
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Item Title</label>
                    <input type="text" name="title" id="prod_title" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="e.g. Formal Cotton Shirt" required>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Category</label>
                    <select name="category_id" id="prod_category" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="background:#f8fafc; padding:14px; border-radius:12px; border:1px solid var(--border); margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:700; color:var(--primary); margin-bottom:10px;">Service Price Points ($)</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div>
                        <label style="font-size:12px; color:var(--text-muted);">Wash & Fold ($)</label>
                        <input type="number" step="0.01" name="wash_fold_price" id="prod_wf_price" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="2.50">
                    </div>
                    <div>
                        <label style="font-size:12px; color:var(--text-muted);">Wash & Iron ($)</label>
                        <input type="number" step="0.01" name="wash_iron_price" id="prod_wi_price" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="3.50">
                    </div>
                    <div>
                        <label style="font-size:12px; color:var(--text-muted);">Steam Iron ($)</label>
                        <input type="number" step="0.01" name="steam_iron_price" id="prod_si_price" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="1.50">
                    </div>
                    <div>
                        <label style="font-size:12px; color:var(--text-muted);">Dry Clean ($)</label>
                        <input type="number" step="0.01" name="dry_clean_price" id="prod_dc_price" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="5.00">
                    </div>
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Image URL</label>
                <input type="url" name="image_url" id="prod_image" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="https://images.unsplash.com/...">
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Description</label>
                <textarea name="description" id="prod_desc" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; height:70px;" placeholder="Crisp washing, starch treatment..."></textarea>
            </div>

            <div style="display:flex; gap:20px; margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="is_popular" id="prod_popular" value="1" style="width:16px; height:16px;">
                    Popular Item (Shown on Home)
                </label>
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="is_active" id="prod_active" value="1" checked style="width:16px; height:16px;">
                    Active Service
                </label>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('productModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddProductModal() {
    document.getElementById('prodModalTitle').innerText = 'Add New Product / Service';
    document.getElementById('prod_id').value = '';
    document.getElementById('prod_title').value = '';
    document.getElementById('prod_wf_price').value = '2.50';
    document.getElementById('prod_wi_price').value = '3.50';
    document.getElementById('prod_si_price').value = '1.50';
    document.getElementById('prod_dc_price').value = '5.00';
    document.getElementById('prod_image').value = '';
    document.getElementById('prod_desc').value = '';
    document.getElementById('prod_popular').checked = false;
    document.getElementById('prod_active').checked = true;
    openModal('productModal');
}

function editProduct(prod) {
    document.getElementById('prodModalTitle').innerText = 'Edit Product / Service';
    document.getElementById('prod_id').value = prod.id;
    document.getElementById('prod_title').value = prod.title;
    document.getElementById('prod_category').value = prod.category_id;
    document.getElementById('prod_wf_price').value = prod.wash_fold_price;
    document.getElementById('prod_wi_price').value = prod.wash_iron_price;
    document.getElementById('prod_si_price').value = prod.steam_iron_price;
    document.getElementById('prod_dc_price').value = prod.dry_clean_price;
    document.getElementById('prod_image').value = prod.image_url;
    document.getElementById('prod_desc').value = prod.description;
    document.getElementById('prod_popular').checked = prod.is_popular == 1;
    document.getElementById('prod_active').checked = prod.is_active == 1;
    openModal('productModal');
}
</script>
