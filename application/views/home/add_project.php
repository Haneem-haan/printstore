<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>
<div class="main-content">
	<div class="page-content">
		<div class="container-fluid">
		   <div class="row">
				<div class="col-12">
					<div class="page-title-box d-sm-flex align-items-center justify-content-between">
						<h4 class="mb-sm-0">Add Project</h4>

						<div class="page-title-right">
							<ol class="breadcrumb m-0">
								<li class="breadcrumb-item"><a href="">Product</a></li>
								<li class="breadcrumb-item active">Add</li>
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
		              										<form action="<?php echo base_url(); ?>Admin/addProduct"
      method="POST"
      enctype="multipart/form-data">

<div class="row gy-4">

    <!-- ================= BASIC INFO ================= -->
    <div class="col-12">
        <h5 class="bg-light p-2 fw-bold">Product Basic Details</h5>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Product Name *</label>
        <input type="text" name="product_name" id="product_name" class="form-control" required onkeyup="generateSlug(this.value)">
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Category *</label>
        <select name="category_id" class="form-select" required>
            <option value="">Select Category</option>
            <?php foreach ($category as $cat): ?>
                <option value="<?= $cat->id ?>"><?= $cat->category_name ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Product Type</label>
        <input type="text" name="product_type" list="psProductTypeOptions" class="form-control" placeholder="e.g. Standard Print, Large Format, Custom Apparel">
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
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>


    <!-- ================= PRICING & PRINT LOGIC ================= -->
    <div class="col-12">
        <h5 class="bg-light p-2 fw-bold">Pricing & Printing Logic</h5>
    </div>

    <div class="col-md-3">
        <label class="fw-bold">Pricing Type *</label>
        <select name="pricing_type" id="pricing_type" class="form-select" required onchange="togglePricingFields()">
            <option value="fixed" selected>Fixed Price (e.g., Mugs, T-Shirts)</option>
            <option value="tiered">Tiered / Volume Price (e.g., Flyers, Cards)</option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="fw-bold">Pricing Unit *</label>
        <select name="pricing_unit" class="form-select" required>
            <option value="piece" selected>Per Piece / Pack</option>
            <option value="sqm">Per Sq. Meter (Large Format)</option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="fw-bold">Minimum Order Quantity (MOQ) *</label>
        <input type="number" name="moq" class="form-control" value="1" min="1" required>
    </div>

    <div class="col-md-3">
        <label class="fw-bold">Production Cost (QAR)</label>
        <input type="number" step="0.01" min="0" name="base_cost" class="form-control" value="0.00" placeholder="Cost per unit/sq.m">
    </div>

    <div class="col-md-4 mt-3">
        <label class="fw-bold">Turnaround Time</label>
        <input type="text" name="turnaround_time" class="form-control" placeholder="e.g., 2-3 business days">
    </div>

    <!-- Toggle Element: Fixed Price Fields -->
    <div id="fixed_price_wrapper" class="row mt-3 mx-0 px-0">
        <div class="col-md-6">
            <label class="fw-bold">Base Price (QAR)</label>
            <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00">
        </div>
        <div class="col-md-6">
            <label class="fw-bold">Discount Price (QAR)</label>
            <input type="number" step="0.01" name="discount_price" class="form-control" placeholder="0.00">
        </div>
    </div>

    <!-- Toggle Element: Dynamic Tiered Pricing Table -->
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
                <tr>
                    <td><input type="number" name="tier_min[]" class="form-control" placeholder="1"></td>
                    <td><input type="number" name="tier_max[]" class="form-control" placeholder="100"></td>
                    <td><input type="number" step="0.01" name="tier_price[]" class="form-control" placeholder="5.00"></td>
                    <td><button type="button" class="btn btn-danger remove-tier w-100">X</button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-dark btn-sm" id="add_tier_row">+ Add Price Tier</button>
    </div>


    <!-- ================= MEDIA/IMAGES ================= -->
    <div class="col-12">
        <h5 class="bg-light p-2 fw-bold">Product Images</h5>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Main Image *</label>
        <input type="file" name="main_image" class="form-control" accept="image/*" required>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Gallery Images (Optional)</label>
        <input type="file" name="gallery[]" class="form-control" multiple accept="image/*">
    </div>


    <!-- ================= PRINTING SPECS & OPTIONS ================= -->
    <div class="col-12">
        <h5 class="bg-light p-2 fw-bold">Product Technical Specifications (Optional)</h5>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Artwork File Requirement</label>
        <select name="requires_file_upload" class="form-select">
            <option value="1" selected>Yes (Customer must upload design/PDF)</option>
            <option value="0">No (Ready-made product)</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Paper Type / Material Finish</label>
        <input type="text" name="paper_type" class="form-control" placeholder="e.g., 350gsm Matt, Ceramic, Vinyl">
    </div>

    <div class="col-md-4">
        <label class="fw-bold">Dimensions / Size</label>
        <input type="text" name="size" class="form-control" placeholder="e.g., A4, 90x50mm, 11oz">
    </div>

    <div class="col-md-4">
        <label class="fw-bold">Color Options</label>
        <input type="text" name="color" class="form-control" placeholder="e.g., Full Color, Black & White">
    </div>

    <div class="col-md-4">
        <label class="fw-bold">Finishing Touches</label>
        <input type="text" name="material" class="form-control" placeholder="e.g., Die-Cut, Foil Stamping, Gloss Lamination">
    </div>


    <!-- ================= CONTENT ================= -->
    <div class="col-12">
        <h5 class="bg-light p-2 fw-bold">Product Content Descriptions</h5>
    </div>

    <div class="col-md-12">
        <label class="fw-bold">Short Description</label>
        <textarea name="short_description" class="form-control" rows="2"></textarea>
    </div>

    <div class="col-md-12">
        <label class="fw-bold">Full Description *</label>
        <textarea class="ckeditor-classic" name="description" id="description"></textarea>
    </div>


    <!-- ================= ADVANCED SEO SECTION ================= -->
    <div class="col-12">
        <h5 class="bg-warning text-dark p-2 fw-bold">🚀 Advanced SEO Settings (Search Engine Optimization)</h5>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">Focus Keyphrase / Target Keyword</label>
        <input type="text" name="seo_focus_keyword" class="form-control" placeholder="e.g., business card printing doha">
        <small class="text-muted">The primary search term you want this product to rank for on Google.</small>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">SEO Slug (URL Customization) *</label>
        <input type="text" name="seo_slug" id="seo_slug" class="form-control" placeholder="e.g., custom-business-cards-qatar" required>
        <small class="text-muted">Clean, keyword-focused URL string. Hyphens only, no spaces.</small>
    </div>

    <div class="col-md-12 mt-2">
        <label class="fw-bold">Meta Title Tag *</label>
        <input type="text" name="seo_title" class="form-control" placeholder="e.g., Premium Business Card Printing in Doha, Qatar | BrandName">
        <small class="text-muted">Target length: 50-60 characters. Maximize local impact by matching services to regional locations.</small>
    </div>

    <div class="col-md-12 mt-2">
        <label class="fw-bold">Meta Description *</label>
        <textarea name="seo_description" class="form-control" rows="3" 
                  placeholder="Looking for high-quality business cards in Qatar? We offer premium finishes with fast delivery across Doha. Order your custom prints today!"></textarea>
        <small class="text-muted">Target length: 150-160 characters. Write a clear call-to-action to maximize search engine click-throughs.</small>
    </div>

    <div class="col-md-12 mt-2">
        <label class="fw-bold">SEO Keywords (Legacy Tags)</label>
        <textarea name="seo_keywords" class="form-control" rows="2" placeholder="printing tags, mug printing qatar, flyer design doha"></textarea>
    </div>

    <div class="col-md-6 mt-2">
        <label class="fw-bold">Meta Robots</label>
        <select name="meta_robots" class="form-select">
            <option value="index, follow" selected>Index, Follow (Standard Public Page)</option>
            <option value="noindex, follow">Noindex, Follow (Hidden from search, links crawlable)</option>
        </select>
    </div>

    <div class="col-md-6 mt-2">
        <label class="fw-bold">Custom Canonical URL</label>
        <input type="url" name="canonical_url" class="form-control" placeholder="Leave empty to use standard product page URL">
        <small class="text-muted">Prevents duplicate keyword cannibalization if similar options point to the same source product.</small>
    </div>

    <div class="col-md-12 mt-2">
        <label class="fw-bold text-primary">Structured Schema Markup (JSON-LD JSON)</label>
        <textarea name="schema_markup" class="form-control text-monospace" rows="4" placeholder='{"@context": "https://schema.org/", "@type": "Product", "name": "Custom Mug Printing"}'></textarea>
        <small class="text-muted">Advanced block for embedding explicit data structures (pricing, currency definitions, reviews) directly onto Google Search Results.</small>
    </div>


    <!-- ================= SOCIAL MEDIA ENGAGEMENT (OPEN GRAPH) ================= -->
    <div class="col-12 mt-2">
        <h5 class="bg-light p-2 fw-bold">📱 Social Media Optimization (Open Graph Assets)</h5>
    </div>

    <div class="col-md-6">
        <label class="fw-bold">OG Title (Social App Link Heading)</label>
        <input type="text" name="og_title" class="form-control" placeholder="Title layout displayed when sharing via WhatsApp / Facebook">
    </div>

    <div class="col-md-6">
        <label class="fw-bold">OG Thumbnail Preview Image</label>
        <input type="file" name="og_image" class="form-control" accept="image/*">
        <small class="text-muted">Crucial card layout element. The absolute display graphic when product targets are referenced via messenger link drops.</small>
    </div>

    <div class="col-md-12 mt-2">
        <label class="fw-bold">OG Description</label>
        <textarea name="og_description" class="form-control" rows="2" placeholder="Clean visual hook description for cross-platform feeds."></textarea>
    </div>


    <!-- ================= ACTIONS / SUBMIT ================= -->
    <div class="col-12 text-end mt-4">
        <hr>
        <button type="submit" class="btn btn-primary px-4 py-2">Save & Publish Product</button>
        <a href="<?= base_url()?>Admin/viewProducts" class="btn btn-danger px-4 py-2">Cancel</a>
    </div>

</div>
</form>

<!-- ================= SYSTEM INTERACTIVE SCRIPTS ================= -->

                                        <!--end row-->
                                    </div>
								</div>
							</div>
						</div>
					</div>
                        
                  
					
<!--end card-->
				</div>
<!--end col-->
</div>
<!--end row-->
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
            .then( editor => {
                    console.log( editor );
            } )
            .catch( error => {
                    console.error( error );
            } );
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
</script>