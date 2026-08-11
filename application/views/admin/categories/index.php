<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-layer-group" style="color:var(--primary); margin-right:8px;"></i> Laundry Categories</h3>
        <button class="btn btn-primary" onclick="openAddCategoryModal()">
            <i class="fa-solid fa-plus"></i> Add New Category
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>ID Key</th>
                    <th>Icon</th>
                    <th>Total Items</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:14px;">
                                    <img src="<?= htmlspecialchars($cat['image_url']); ?>" style="width:48px; height:48px; border-radius:10px; object-fit:cover; border:1px solid var(--border);">
                                    <div>
                                        <strong><?= htmlspecialchars($cat['title']); ?></strong>
                                        <div style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($cat['description']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><code><?= htmlspecialchars($cat['id']); ?></code></td>
                            <td><span class="badge badge-inactive"><i class="fa-solid fa-tag"></i> <?= htmlspecialchars($cat['icon']); ?></span></td>
                            <td><strong><?= $cat['item_count']; ?> Products</strong></td>
                            <td>
                                <?php if ($cat['is_active'] == 1): ?>
                                    <span class="badge badge-active">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-secondary" style="padding:6px 10px; font-size:12px;" onclick='editCategory(<?= json_encode($cat); ?>)'>
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>
                                <a href="<?= site_url('admin/delete_category/' . $cat['id']); ?>" class="btn btn-danger" style="padding:6px 10px; font-size:12px;" onclick="return confirm('Are you sure you want to delete this category?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--text-muted);">No categories available.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for Add/Edit Category -->
<div id="categoryModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(15,23,42,0.7); backdrop-filter:blur(4px); z-index:999; align-items:center; justify-content:center; padding:20px;">
    <div class="card" style="width:100%; max-width:500px; margin:0;">
        <div class="card-header">
            <h3 class="card-title" id="catModalTitle">Add New Category</h3>
            <button type="button" style="background:none; border:none; font-size:20px; cursor:pointer;" onclick="closeModal('categoryModal')">&times;</button>
        </div>
        <form action="<?= site_url('admin/save_category'); ?>" method="POST">
            <input type="hidden" name="id" id="cat_db_id">
            
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Category Title</label>
                <input type="text" name="title" id="cat_title" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="e.g. Mens Wear" required>
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Category ID / Key (lowercase, no spaces)</label>
                <input type="text" name="cat_id" id="cat_key_id" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="e.g. mens">
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Icon Name (Material / FontAwesome)</label>
                <input type="text" name="icon" id="cat_icon" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="checkroom">
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Image URL</label>
                <input type="url" name="image_url" id="cat_image" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="https://images.unsplash.com/...">
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Description</label>
                <textarea name="description" id="cat_desc" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; height:80px;" placeholder="Category summary..."></textarea>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="is_active" id="cat_active" value="1" checked style="width:16px; height:16px;">
                    Active Category
                </label>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('categoryModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Category</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddCategoryModal() {
    document.getElementById('catModalTitle').innerText = 'Add New Category';
    document.getElementById('cat_db_id').value = '';
    document.getElementById('cat_title').value = '';
    document.getElementById('cat_key_id').value = '';
    document.getElementById('cat_icon').value = 'checkroom';
    document.getElementById('cat_image').value = '';
    document.getElementById('cat_desc').value = '';
    document.getElementById('cat_active').checked = true;
    openModal('categoryModal');
}

function editCategory(cat) {
    document.getElementById('catModalTitle').innerText = 'Edit Category';
    document.getElementById('cat_db_id').value = cat.id;
    document.getElementById('cat_title').value = cat.title;
    document.getElementById('cat_key_id').value = cat.id;
    document.getElementById('cat_icon').value = cat.icon;
    document.getElementById('cat_image').value = cat.image_url;
    document.getElementById('cat_desc').value = cat.description;
    document.getElementById('cat_active').checked = cat.is_active == 1;
    openModal('categoryModal');
}
</script>
