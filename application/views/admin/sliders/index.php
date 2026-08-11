<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-images" style="color:var(--primary); margin-right:8px;"></i> Home Banner Carousel Sliders</h3>
        <button class="btn btn-primary" onclick="openAddSliderModal()">
            <i class="fa-solid fa-plus"></i> Add New Slider
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Sort</th>
                    <th>Banner Content</th>
                    <th>Promo Code</th>
                    <th>Background Theme</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($sliders)): ?>
                    <?php foreach ($sliders as $slide): ?>
                        <tr>
                            <td><strong style="font-size:16px; color:var(--primary);"><?= $slide['sort_order']; ?></strong></td>
                            <td>
                                <div style="display:flex; align-items:center; gap:14px;">
                                    <img src="<?= htmlspecialchars($slide['image_url']); ?>" style="width:72px; height:44px; border-radius:8px; object-fit:cover; border:1px solid var(--border);">
                                    <div>
                                        <strong><?= htmlspecialchars($slide['title']); ?></strong>
                                        <div style="font-size:12px; color:var(--text-muted);"><?= htmlspecialchars($slide['subtitle']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-placed"><?= htmlspecialchars($slide['promo_code']); ?></span></td>
                            <td><span class="badge badge-inactive"><?= ucfirst($slide['bg_theme']); ?></span></td>
                            <td>
                                <?php if ($slide['is_active'] == 1): ?>
                                    <span class="badge badge-active">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-secondary" style="padding:6px 10px; font-size:12px;" onclick='editSlider(<?= json_encode($slide); ?>)'>
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>
                                <a href="<?= site_url('admin/delete_slider/' . $slide['id']); ?>" class="btn btn-danger" style="padding:6px 10px; font-size:12px;" onclick="return confirm('Delete slider banner?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--text-muted);">No slider banners added.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for Add/Edit Slider -->
<div id="sliderModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(15,23,42,0.7); backdrop-filter:blur(4px); z-index:999; align-items:center; justify-content:center; padding:20px;">
    <div class="card" style="width:100%; max-width:500px; margin:0;">
        <div class="card-header">
            <h3 class="card-title" id="slideModalTitle">Add New Banner Slider</h3>
            <button type="button" style="background:none; border:none; font-size:20px; cursor:pointer;" onclick="closeModal('sliderModal')">&times;</button>
        </div>
        <form action="<?= site_url('admin/save_slider'); ?>" method="POST">
            <input type="hidden" name="id" id="slide_id">

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Banner Title</label>
                <input type="text" name="title" id="slide_title" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="e.g. Flat $10 OFF" required>
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Subtitle / Tagline</label>
                <input type="text" name="subtitle" id="slide_sub" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="On your 1st Laundry & Dry Clean Order">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; margin-bottom:14px;">
                <div>
                    <label style="font-size:12px; font-weight:600;">Promo Code</label>
                    <input type="text" name="promo_code" id="slide_code" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" placeholder="WELCOME100">
                </div>
                <div>
                    <label style="font-size:12px; font-weight:600;">Theme</label>
                    <select name="bg_theme" id="slide_theme" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;">
                        <option value="purple">Purple Gradient</option>
                        <option value="blue">Blue Gradient</option>
                        <option value="teal">Teal Gradient</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:12px; font-weight:600;">Sort Order</label>
                    <input type="number" name="sort_order" id="slide_sort" class="form-control" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:6px;" value="1">
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Background Image URL</label>
                <input type="url" name="image_url" id="slide_image" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;" placeholder="https://images.unsplash.com/...">
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; cursor:pointer;">
                    <input type="checkbox" name="is_active" id="slide_active" value="1" checked style="width:16px; height:16px;">
                    Active Banner
                </label>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('sliderModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Slider</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddSliderModal() {
    document.getElementById('slideModalTitle').innerText = 'Add New Banner Slider';
    document.getElementById('slide_id').value = '';
    document.getElementById('slide_title').value = '';
    document.getElementById('slide_sub').value = '';
    document.getElementById('slide_code').value = 'WELCOME100';
    document.getElementById('slide_theme').value = 'purple';
    document.getElementById('slide_sort').value = '1';
    document.getElementById('slide_image').value = '';
    document.getElementById('slide_active').checked = true;
    openModal('sliderModal');
}

function editSlider(slide) {
    document.getElementById('slideModalTitle').innerText = 'Edit Banner Slider';
    document.getElementById('slide_id').value = slide.id;
    document.getElementById('slide_title').value = slide.title;
    document.getElementById('slide_sub').value = slide.subtitle;
    document.getElementById('slide_code').value = slide.promo_code;
    document.getElementById('slide_theme').value = slide.bg_theme;
    document.getElementById('slide_sort').value = slide.sort_order;
    document.getElementById('slide_image').value = slide.image_url;
    document.getElementById('slide_active').checked = slide.is_active == 1;
    openModal('sliderModal');
}
</script>
