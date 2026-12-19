<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Edit Product</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="">Product</a></li>
                                <li class="breadcrumb-item active">Edit</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="live-preview">
                                <form action="<?= base_url(); ?>Admin/updateProduct/<?= $product_details['id']; ?>"
                                      method="POST"
                                      enctype="multipart/form-data">

                                <div class="row gy-4">

                                    <div class="col-12">
                                        <h5 class="bg-light p-2 fw-bold">Product Basic Details</h5>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">Product Name *</label>
                                        <input type="text" name="product_name" id="product_name" class="form-control" required 
                                               value="<?= htmlspecialchars($product_details['product_name'] ?? '') ?>" onkeyup="generateSlug(this.value)">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">Category *</label>
                                        <select name="category_id" class="form-select" required>
                                            <option value="">Select Category</option>
                                            <?php foreach ($category as $cat): ?>
                                                <option value="<?= $cat->id ?>" <?= ($product_details['category_id'] == $cat->id) ? 'selected' : '' ?>>
                                                    <?= $cat->category_name ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">Product Type</label>
                                        <input type="text" name="product_type" list="psProductTypeOptions" class="form-control" placeholder="e.g. Standard Print, Large Format, Custom Apparel"
                                               value="<?= htmlspecialchars($product_details['product_type'] ?? '') ?>">
                                        <datalist id="psProductTypeOptions">
                                            <option value="Standard Print">
                                            <option value="Large Format">
                                            <option value="Photo Print">
                                            <option value="Custom Apparel">
                                            <option value="Packaging">
                                            <option value="Corporate Gift">
                                            <option value="Digital / NFC">
                                        </datalist>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="1" <?= ($product_details['status'] == 1) ? 'selected' : '' ?>>Active</option>
                                            <option value="0" <?= ($product_details['status'] == 0) ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                    </div>


                                    <div class="col-12">
                                        <h5 class="bg-light p-2 fw-bold">Pricing & Printing Logic</h5>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="fw-bold">Pricing Type *</label>
                                        <select name="pricing_type" id="pricing_type" class="form-select" required onchange="togglePricingFields()">
                                            <option value="fixed" <?= ($product_details['pricing_type'] == 'fixed') ? 'selected' : '' ?>>Fixed Price (e.g., Mugs, T-Shirts)</option>
                                            <option value="tiered" <?= ($product_details['pricing_type'] == 'tiered') ? 'selected' : '' ?>>Tiered / Volume Price (e.g., Flyers, Cards)</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="fw-bold">Pricing Unit *</label>
                                        <select name="pricing_unit" class="form-select" required>
                                            <option value="piece" <?= (($product_details['pricing_unit'] ?? 'piece') == 'piece') ? 'selected' : '' ?>>Per Piece / Pack</option>
                                            <option value="sqm" <?= (($product_details['pricing_unit'] ?? 'piece') == 'sqm') ? 'selected' : '' ?>>Per Sq. Meter (Large Format)</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="fw-bold">Minimum Order Quantity (MOQ) *</label>
                                        <input type="number" name="moq" class="form-control" min="1" required
                                               value="<?= $product_details['moq'] ?? 1 ?>">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="fw-bold">Production Cost (QAR)</label>
                                        <input type="number" step="0.01" min="0" name="base_cost" class="form-control" placeholder="0.00"
                                               value="<?= $product_details['base_cost'] ?? '0.00' ?>">
                                    </div>

                                    <div class="col-md-4 mt-3">
                                        <label class="fw-bold">Turnaround Time</label>
                                        <input type="text" name="turnaround_time" class="form-control" placeholder="e.g., 2-3 business days"
                                               value="<?= htmlspecialchars($product_details['turnaround_time'] ?? '') ?>">
                                    </div>

                                    <div id="fixed_price_wrapper" class="row mt-3 mx-0 px-0">
                                        <div class="col-md-6">
                                            <label class="fw-bold">Base Price (QAR)</label>
                                            <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00"
                                                   value="<?= $product_details['price'] ?? '' ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fw-bold">Discount Price (QAR)</label>
                                            <input type="number" step="0.01" name="discount_price" class="form-control" placeholder="0.00"
                                                   value="<?= $product_details['discount_price'] ?? '' ?>">
                                        </div>
                                    </div>

                                    <div id="tiered_price_wrapper" class="col-12 mt-3" style="display:none;">
                                        <label class="fw-bold d-block mb-2 text-primary">Volume / Tiered Pricing Matrix</label>
                                        <table class="table table-bordered align-middle" id="tier_table">
                                            <thead>
                                                <tr class="table-secondary">
                                                    <th>Min Quantity</th>
                                                    <th>Max Quantity</th>
                                                    <th>Price Per Unit (QAR)</th>
                                                    <th style="width: 80px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($tiers)): ?>
                                                    <?php foreach ($tiers as $tier): ?>
                                                        <tr>
                                                            <td><input type="number" name="tier_min[]" class="form-control" value="<?= $tier['min_qty'] ?>"></td>
                                                            <td><input type="number" name="tier_max[]" class="form-control" value="<?= $tier['max_qty'] ?>"></td>
                                                            <td><input type="number" step="0.01" name="tier_price[]" class="form-control" value="<?= $tier['price'] ?>"></td>
                                                            <td><button type="button" class="btn btn-danger remove-tier w-100">X</button></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td><input type="number" name="tier_min[]" class="form-control" placeholder="1"></td>
                                                        <td><input type="number" name="tier_max[]" class="form-control" placeholder="100"></td>
                                                        <td><input type="number" step="0.01" name="tier_price[]" class="form-control" placeholder="5.00"></td>
                                                        <td><button type="button" class="btn btn-danger remove-tier w-100">X</button></td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                        <button type="button" class="btn btn-dark btn-sm" id="add_tier_row">+ Add Price Tier</button>
                                    </div>


                                    <div class="col-12">
                                        <h5 class="bg-light p-2 fw-bold">Product Images</h5>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="fw-bold">Main Image</label><br>
                                        <?php if (!empty($product_details['main_image'])): ?>
                                            <div class="mb-2 position-relative d-inline-block">
                                                <img src="<?= base_url('uploads/products/'.$product_details['main_image']) ?>" class="img-thumbnail" style="max-height:120px;">
                                                <br><button type="button" onclick="deleteImage('main', <?= $product_details['id'] ?>)" class="btn btn-danger btn-sm mt-2">Delete Asset</button>
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="main_image" class="form-control mt-2" accept="image/*">
                                    </div>

                                    <div class="col-md-8">
                                        <label class="fw-bold">Gallery Images</label><br>
                                        <div class="row border p-2 rounded bg-light mx-0 mb-2" id="gallery_container">
                                            <?php if (!empty($gallery)): ?>
                                                <?php foreach ($gallery as $img): ?>
                                                    <div class="col-3 text-center mb-2" id="img_<?= $img['id'] ?>">
                                                        <img src="<?= base_url('uploads/products/' . $img['image']) ?>" class="img-thumbnail mb-1" style="height:80px; width:100%; object-fit:cover;">
                                                        <button type="button" class="btn btn-danger btn-sm w-100" onclick="deleteGalleryImage(<?= $img['id'] ?>)">Remove</button>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <p class="text-muted mb-0 p-1">No gallery imagery loaded for this product profile.</p>
                                            <?php endif; ?>
                                        </div>
                                        <input type="file" name="gallery[]" class="form-control" multiple accept="image/*">
                                    </div>


                                    <div class="col-12">
                                        <h5 class="bg-light p-2 fw-bold">Product Technical Specifications (Optional)</h5>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">Artwork File Requirement</label>
                                        <select name="requires_file_upload" class="form-select">
                                            <option value="1" <?= (isset($product_details['requires_file_upload']) && $product_details['requires_file_upload'] == 1) ? 'selected' : '' ?>>Yes (Customer must upload design/PDF)</option>
                                            <option value="0" <?= (isset($product_details['requires_file_upload']) && $product_details['requires_file_upload'] == 0) ? 'selected' : '' ?>>No (Ready-made product)</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">Paper Type / Material Finish</label>
                                        <input type="text" name="paper_type" class="form-control" placeholder="e.g., 350gsm Matt, Ceramic, Vinyl"
                                               value="<?= htmlspecialchars($product_details['paper_type'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="fw-bold">Dimensions / Size</label>
                                        <input type="text" name="size" class="form-control" placeholder="e.g., A4, 90x50mm, 11oz"
                                               value="<?= htmlspecialchars($product_details['size'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="fw-bold">Color Options</label>
                                        <input type="text" name="color" class="form-control" placeholder="e.g., Full Color, Black & White"
                                               value="<?= htmlspecialchars($product_details['color'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="fw-bold">Finishing Touches</label>
                                        <input type="text" name="material" class="form-control" placeholder="e.g., Die-Cut, Foil Stamping, Gloss Lamination"
                                               value="<?= htmlspecialchars($product_details['material'] ?? '') ?>">
                                    </div>


                                    <div class="col-12">
                                        <h5 class="bg-light p-2 fw-bold">Product Content Descriptions</h5>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="fw-bold">Short Description</label>
                                        <textarea name="short_description" class="form-control" rows="2"><?= htmlspecialchars($product_details['short_description'] ?? '') ?></textarea>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="fw-bold">Full Description *</label>
                                        <textarea class="ckeditor-classic" name="description" id="description"><?= $product_details['description'] ?? '' ?></textarea>
                                    </div>


                                    <div class="col-12">
                                        <h5 class="bg-warning text-dark p-2 fw-bold">🚀 Advanced SEO Settings (Search Engine Optimization)</h5>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">Focus Keyphrase / Target Keyword</label>
                                        <input type="text" name="seo_focus_keyword" class="form-control" placeholder="e.g., business card printing doha"
                                               value="<?= htmlspecialchars($product_details['seo_focus_keyword'] ?? '') ?>">
                                        <small class="text-muted">The primary search term you want this product to rank for on Google.</small>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">SEO Slug (URL Customization) *</label>
                                        <input type="text" name="seo_slug" id="seo_slug" class="form-control" placeholder="e.g., custom-business-cards-qatar" required
                                               value="<?= htmlspecialchars($product_details['seo_slug'] ?? '') ?>">
                                        <small class="text-muted">Clean, keyword-focused URL string. Hyphens only, no spaces.</small>
                                    </div>

                                    <div class="col-md-12 mt-2">
                                        <label class="fw-bold">Meta Title Tag *</label>
                                        <input type="text" name="seo_title" class="form-control" placeholder="e.g., Premium Business Card Printing in Doha, Qatar | BrandName"
                                               value="<?= htmlspecialchars($product_details['seo_title'] ?? '') ?>">
                                        <small class="text-muted">Target length: 50-60 characters. Maximize local impact by matching services to regional locations.</small>
                                    </div>

                                    <div class="col-md-12 mt-2">
                                        <label class="fw-bold">Meta Description *</label>
                                        <textarea name="seo_description" class="form-control" rows="3" 
                                                  placeholder="Looking for high-quality business cards in Qatar? We offer premium finishes with fast delivery across Doha."><?= htmlspecialchars($product_details['seo_description'] ?? '') ?></textarea>
                                        <small class="text-muted">Target length: 150-160 characters.</small>
                                    </div>

                                    <div class="col-md-12 mt-2">
                                        <label class="fw-bold">SEO Keywords (Legacy Tags)</label>
                                        <textarea name="seo_keywords" class="form-control" rows="2" placeholder="printing tags, mug printing qatar"><?= htmlspecialchars($product_details['seo_keywords'] ?? '') ?></textarea>
                                    </div>

                                    <div class="col-md-6 mt-2">
                                        <label class="fw-bold">Meta Robots</label>
                                        <select name="meta_robots" class="form-select">
                                            <option value="index, follow" <?= ($product_details['meta_robots'] == 'index, follow') ? 'selected' : '' ?>>Index, Follow (Standard Public Page)</option>
                                            <option value="noindex, follow" <?= ($product_details['meta_robots'] == 'noindex, follow') ? 'selected' : '' ?>>Noindex, Follow (Hidden from search)</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mt-2">
                                        <label class="fw-bold">Custom Canonical URL</label>
                                        <input type="url" name="canonical_url" class="form-control" placeholder="Leave empty to use standard product page URL"
                                               value="<?= htmlspecialchars($product_details['canonical_url'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-12 mt-2">
                                        <label class="fw-bold text-primary">Structured Schema Markup (JSON-LD JSON)</label>
                                        <textarea name="schema_markup" class="form-control text-monospace" rows="4" placeholder='{"@context": "https://schema.org/", "@type": "Product"}'><?= $product_details['schema_markup'] ?? '' ?></textarea>
                                    </div>


                                    <div class="col-12 mt-2">
                                        <h5 class="bg-light p-2 fw-bold">📱 Social Media Optimization (Open Graph Assets)</h5>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">OG Title (Social App Link Heading)</label>
                                        <input type="text" name="og_title" class="form-control" placeholder="Title layout displayed when sharing via messenger links"
                                               value="<?= htmlspecialchars($product_details['og_title'] ?? '') ?>">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bold">OG Thumbnail Preview Image</label><br>
                                        <?php if (!empty($product_details['og_image'])): ?>
                                            <div class="mb-2 d-inline-block">
                                                <img src="<?= base_url('uploads/products_og/'.$product_details['og_image']) ?>" class="img-thumbnail" style="max-height:100px;">
                                                <br><button type="button" onclick="deleteImage('og', <?= $product_details['id'] ?>)" class="btn btn-danger btn-sm mt-1">Delete OG Asset</button>
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="og_image" class="form-control" accept="image/*">
                                    </div>

                                    <div class="col-md-12 mt-2">
                                        <label class="fw-bold">OG Description</label>
                                        <textarea name="og_description" class="form-control" rows="2" placeholder="Clean visual hook description for cross-platform feeds."><?= htmlspecialchars($product_details['og_description'] ?? '') ?></textarea>
                                    </div>


                                    <div class="col-12 text-end mt-4">
                                        <hr>
                                        <button type="submit" class="btn btn-primary px-4 py-2">Update Product Profile</button>
                                        <a href="<?= base_url()?>Admin/viewProducts" class="btn btn-danger px-4 py-2">Cancel</a>
                                    </div>

                                </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($this->session->flashdata('message')): ?>
    <div style="padding: 15px; margin-bottom: 20px; border-radius: 4px; color: #fff; background-color: <?php echo $this->session->flashdata('status') ? '#28a745' : '#dc3545'; ?>;">
        <?php echo $this->session->flashdata('message'); ?>
    </div>
<?php endif; ?>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>

<script src="<?php echo base_url();?>assets/libs/%40ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script>
<script>
    ClassicEditor
        .create( document.querySelector( '#description' ) )
        .then( editor => { console.log( editor ); } )
        .catch( error => { console.error( error ); } );
</script>

<script>
// Dynamic Interface Pricing Adjuster
function togglePricingFields() {
    const pricingType = document.getElementById('pricing_type').value;
    const fixedWrapper = document.getElementById('fixed_price_wrapper');
    const tieredWrapper = document.getElementById('tiered_price_wrapper');

    if (pricingType === 'tiered') {
        fixedWrapper.style.display = 'none';
        tieredWrapper.style.display = 'block';
    } else {
        fixedWrapper.style.display = 'flex';
        tieredWrapper.style.display = 'none';
    }
}

// Ensure interface state defaults cleanly on window render hook execution
window.addEventListener('DOMContentLoaded', togglePricingFields);

// Volume Matrix Array Inserter
document.getElementById('add_tier_row').addEventListener('click', function() {
    const tbody = document.querySelector('#tier_table tbody');
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td><input type="number" name="tier_min[]" class="form-control"></td>
        <td><input type="number" name="tier_max[]" class="form-control"></td>
        <td><input type="number" step="0.01" name="tier_price[]" class="form-control"></td>
        <td><button type="button" class="btn btn-danger remove-tier w-100">X</button></td>
    `;
    tbody.appendChild(newRow);
});

// Row Deletion Element Listener 
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('remove-tier')) {
        e.target.closest('tr').remove();
    }
});

// Automatic SEO Friendly URL String Generator
function generateSlug(text) {
    let slug = text.toLowerCase()
                  .replace(/[^a-z0-9\s-]/g, '') // Clear odd syntax characters
                  .replace(/\s+/g, '-')         // Convert breaks/spaces into hyphens
                  .replace(/-+/g, '-');         // Deduplicate messy double hyphens
    document.getElementById('seo_slug').value = slug;
}

// Image File Async Unlink Logic
function deleteImage(type, id, imageName = '') {
    if (!confirm("Are you sure you want to delete this asset file?")) return;

    $.ajax({
        url: "<?= base_url('Admin/deleteImageAjax') ?>",
        type: "POST",
        data: { type: type, id: id, image: imageName },
        dataType: "json",
        success: function(res) {
            if (res.status === true) {
                alert("Deleted successfully");
                location.reload();
            } else {
                alert(res.message);
            }
        }
    });
}

function deleteGalleryImage(id) {
    if (!confirm("Delete this gallery image?")) return;

    $.ajax({
        url: "<?= base_url('Admin/deleteGalleryImageAjax') ?>",
        type: "POST",
        data: { id: id },
        dataType: "json",
        success: function(res) {
            if (res.status) {
                $("#img_" + id).remove();
            } else {
                alert(res.message);
            }
        },
        error: function() {
            alert("Something went wrong processing request.");
        }
    });
}
</script>