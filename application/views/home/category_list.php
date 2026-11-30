<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>
<style>
    div#tbl_all_details_wrapper {
    padding: 20px;
}
</style>
 <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Category</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="">Categories</a></li>
                                        <li class="breadcrumb-item active">List</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <!--end row-->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card" id="tasksList">
                                <div class="card-header border-0">
                                    <div class="d-flex align-items-center">
                                        <h5 class="card-title mb-0 flex-grow-1">Category</h5>
                                        <div class="flex-shrink-0">
                                           <div class="d-flex flex-wrap gap-2">
                                                <button class="btn btn-danger add-btn" data-bs-toggle="modal" data-bs-target="#addCategory"><i class="ri-add-line align-bottom me-1"></i>Add Category</button>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive table-card mb-4">
                                        <table class="table align-middle table-nowrap mb-0" id="tbl_all_details">
                                            <thead class="table-light text-muted">
                                                <tr>
                                                    <th class="sort" data-sort="id">Sl No</th>
                                                    <th class="sort" data-sort="project_name">Category Name</th>
                                                    <th class="sort" data-sort="client_name">Status</th>
                                                    <th class="sort" data-sort="priority">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="list form-check-all">
                                            </tbody>
                                        </table>
                                        <!--end table-->
                                        
                                    </div>
                                   
                                </div>
                                <!--end card-body-->
                            </div>
                            <!--end card-->
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->

                    <div class="modal fade flip" id="deleteCategory" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/deleteCategory/">
                                <div class="modal-body p-5 text-center">
                                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                                    <div class="mt-4 text-center">
                                        <h4>You are about to delete a category ?</h4>
                                        <p class="text-muted fs-14 mb-4">Deleting a category will remove all of
                                            your information from our database.</p>
                                            <input type="hidden" name="delete_work" id="delete_work">
                                        <div class="hstack gap-2 justify-content-center remove">
                                            <button class="btn btn-link btn-ghost-success fw-medium text-decoration-none" id="deleteRecord-close" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</button>
                                            <button type="submit" class="btn btn-danger" id="delete-record">Yes, Delete It</button>
                                        </div>
                                    </div>
                                </div>
                              </form>
                            </div>
                        </div>
                    </div>
                    <!--end delete modal -->
                    <div class="modal" id="approveWork" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/approveWork/">
                                <div class="modal-body p-5 text-center">
                                   <lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:120px;height:120px"></lord-icon>
                                    <div class="mt-4 text-center">
                                        	<input type="hidden" name="approve_work" id="approve_work">
                                        <h4>You are about to approve a work ?</h4>
                                        <!--<p class="text-muted fs-14 mb-4">Deleting a work will remove all of-->
                                        <!--    your information from our database.</p>-->
                                        <div class="hstack gap-2 justify-content-center remove">
                                            <button class="btn btn-link btn-ghost-success fw-medium text-decoration-none" id="deleteRecord-close" data-bs-dismiss="modal">
                                                <i class="ri-close-line me-1 align-middle"></i> Close</button>
                                            <button class="btn btn-success" id="delete-record">Yes, Approve It</button>
                                        </div>
                                    </div>
                                </div>
                               </form>
                            </div>
                        </div>
                    </div>
                   <div class="modal fade" id="editCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-light p-3">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" id="editform"
                  action="<?php echo base_url()?>Admin/editCategory/"
                  enctype="multipart/form-data">

                <div class="modal-body">

                    <!-- BASIC -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Category Name</label>
                            <input type="text" id="updated_category_name" name="category_name" class="form-control" required>
                            <input type="hidden" id="category_id" name="category_id">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Parent Category</label>
                            <select id="parent_id" name="parent_id" class="form-control">
                                <option value="0">Main Category</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control">
                        </div>
                    </div>

                    <hr>

                    <!-- SEO -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>SEO Slug</label>
                            <input type="text" id="seo_slug" name="seo_slug" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>SEO Title</label>
                            <input type="text" id="seo_title" name="seo_title" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Meta Robots</label>
                            <input type="text" id="meta_robots" name="meta_robots" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>SEO Description</label>
                            <textarea id="seo_description" name="seo_description" class="form-control"></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>SEO Keywords</label>
                            <textarea id="seo_keywords" name="seo_keywords" class="form-control"></textarea>
                        </div>
                    </div>

                    <hr>

                    <!-- CONTENT -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Short Description</label>
                            <textarea id="short_description" name="short_description" class="form-control"></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Tags</label>
                            <textarea id="tags" name="tags" class="form-control"></textarea>
                        </div>
                    </div>

                    <hr>

                    <!-- OG -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>OG Title</label>
                            <input type="text" id="og_title" name="og_title" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>OG Description</label>
                            <textarea id="og_description" name="og_description" class="form-control"></textarea>
                        </div>
                    </div>

                    <hr>

                    <!-- IMAGES -->
                    <div class="row">

                        <div class="col-md-6 mb-3 text-center">
                            <label>Category Image (Colored)</label><br>
                            <img id="clr" src="" width="150" height="150" style="border:1px solid #ddd;"><br><br>
                            <input type="file" name="category_image_colored" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3 text-center">
                            <label>Category Image (Backgroundless)</label><br>
                            <img id="png" src="" width="150" height="150" style="border:1px solid #ddd;"><br><br>
                            <input type="file" name="category_image_backgroundless" class="form-control">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Image Alt Text</label>
                            <input type="text" id="image_alt_text" name="image_alt_text" class="form-control">
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Update Category</button>
                </div>

            </form>
        </div>
    </div>
</div>
                    <div class="modal fade" id="addCategory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-light p-3">
                <h5 class="modal-title" id="exampleModalLabel">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
            </div>

            <form method="POST" id="editform" name="editform"
                  action="<?php echo base_url()?>Admin/addCategory/"
                  enctype="multipart/form-data">

                <div class="modal-body" id="createForm" style="max-height: 70vh; overflow-y: auto;">

                    <h6 class="text-muted mb-3">Basic Info</h6>

                    <!-- CATEGORY NAME -->
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" id="category_name" class="form-control"
                               placeholder="Category name" required />
                    </div>

                    <!-- PARENT CATEGORY -->
                    <div class="mb-3">
                        <label class="form-label">Parent Category</label>
                        <select name="parent_id" class="form-control">
                            <option value="0">-- None (Top Level) --</option>
                            <?php if (!empty($categories)) : foreach ($categories as $cat) : ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['category_name']; ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>

                    <!-- STATUS -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <!-- OPTIONAL: ORDER -->
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0" />
                    </div>

                    <hr class="my-4">
                    <h6 class="text-muted mb-3">SEO Settings</h6>

                    <!-- SLUG (IMPORTANT FOR SEO URL) -->
                    <div class="mb-3">
                        <label class="form-label">SEO Slug (URL)</label>
                        <input type="text" name="seo_slug" id="seo_slug" class="form-control"
                               placeholder="e.g. mug-printing-qatar" />
                        <small class="text-muted">Auto-generated from category name. Edit if needed.</small>
                    </div>

                    <!-- SEO TITLE -->
                    <div class="mb-3">
                        <label class="form-label">SEO Title</label>
                        <input type="text" name="seo_title" id="seo_title" class="form-control"
                               maxlength="60"
                               placeholder="Best Mug Printing in Qatar" />
                        <small class="text-muted"><span id="seo_title_count">0</span>/60 characters</small>
                    </div>

                    <!-- SEO DESCRIPTION -->
                    <div class="mb-3">
                        <label class="form-label">SEO Meta Description</label>
                        <textarea name="seo_description" id="seo_description" class="form-control" rows="3"
                                  maxlength="160"
                                  placeholder="High-quality custom printing services in Qatar..."></textarea>
                        <small class="text-muted"><span id="seo_description_count">0</span>/160 characters</small>
                    </div>

                    <!-- KEYWORDS (OPTIONAL) -->
                    <div class="mb-3">
                        <label class="form-label">SEO Keywords</label>
                        <input type="text" name="seo_keywords" class="form-control"
                               placeholder="mug printing, gift printing, Qatar printing" />
                    </div>

                    <!-- META ROBOTS -->
                    <div class="mb-3">
                        <label class="form-label">Search Engine Visibility</label>
                        <select name="meta_robots" class="form-control">
                            <option value="index,follow">Index, Follow (default)</option>
                            <option value="noindex,follow">No Index, Follow</option>
                            <option value="noindex,nofollow">No Index, No Follow</option>
                        </select>
                    </div>

                    <!-- OPTIONAL: SHORT DESCRIPTION FOR FRONTEND -->
                    <div class="mb-3">
                        <label class="form-label">Short Description (Homepage SEO)</label>
                        <textarea name="short_description" class="form-control" rows="2"
                                  placeholder="Quick description shown on homepage"></textarea>
                    </div>

                    <!-- OPTIONAL: TAGS -->
                    <div class="mb-3">
                        <label class="form-label">Category Tags</label>
                        <input type="text" name="tags" class="form-control"
                               placeholder="printing, gifts, mugs, premium" />
                    </div>

                    <hr class="my-4">
                    <h6 class="text-muted mb-3">Social Sharing (Open Graph)</h6>

                    <!-- OG TITLE -->
                    <div class="mb-3">
                        <label class="form-label">OG Title (Social Share)</label>
                        <input type="text" name="og_title" class="form-control"
                               placeholder="Leave blank to use SEO Title" />
                    </div>

                    <!-- OG DESCRIPTION -->
                    <div class="mb-3">
                        <label class="form-label">OG Description (Social Share)</label>
                        <textarea name="og_description" class="form-control" rows="2"
                                  placeholder="Leave blank to use SEO Meta Description"></textarea>
                    </div>

                    <hr class="my-4">
                    <h6 class="text-muted mb-3">Images</h6>

                    <!-- CATEGORY IMAGE COLORED -->
                    <div class="mb-3">
                        <label class="form-label">Category Image (Color)</label>
                        <input type="file" name="category_image_colored" class="form-control" required />
                    </div>

                    <!-- CATEGORY PNG (TRANSPARENT) -->
                    <div class="mb-3">
                        <label class="form-label">Category Image (PNG Transparent)</label>
                        <input type="file" name="category_image_backgroundless" class="form-control" />
                    </div>

                    <!-- IMAGE ALT TEXT -->
                    <div class="mb-3">
                        <label class="form-label">Image Alt Text</label>
                        <input type="text" name="image_alt_text" class="form-control"
                               placeholder="e.g. Custom mug printing services Qatar" />
                        <small class="text-muted">Used for both images. Important for image search & accessibility.</small>
                    </div>

                </div>

                <div class="modal-footer">
                    <div class="hstack gap-2 justify-content-end">
                        <button type="submit" class="btn btn-success" id="add-btn">Submit</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>


                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

        </div>
<?php echo $this->load->view('includes/footer.php','',TRUE);?>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script>
$(document).ready(function() {
 $('#tbl_all_details').DataTable({
		"ScrollX": '100%',
		"ScrollY": '100%',
		'processing': true,
		 'serverSide': true,
          'serverMethod': 'post',
          'ajax': {
             'url':'<?=base_url()?>Admin/categoryDetails',
			"type": "POST",
			"data":function(d){
				},
          },
        
    });
});
function edit_category(category_id)
{
    $.ajax({
        url: "<?php echo base_url('Admin/categoryDetailsById'); ?>",
        type: "post",
        data: { category_id: category_id },

        success: function(result)
        {
            try {
                var data = JSON.parse(result);

                if (data)
                {
                    // BASIC
                    $('#category_id').val(data.id);
                    $('#updated_category_name').val(data.category_name);
                    $('#parent_id').val(data.parent_id);
                    $('#status').val(data.status);
                    $('#sort_order').val(data.sort_order);

                    // SEO
                    $('#seo_slug').val(data.seo_slug);
                    $('#seo_title').val(data.seo_title);
                    $('#seo_description').val(data.seo_description);
                    $('#seo_keywords').val(data.seo_keywords);
                    $('#meta_robots').val(data.meta_robots);

                    // CONTENT
                    $('#short_description').val(data.short_description);
                    $('#tags').val(data.tags);

                    // OPEN GRAPH
                    $('#og_title').val(data.og_title);
                    $('#og_description').val(data.og_description);

                    // IMAGE ALT
                    $('#image_alt_text').val(data.image_alt_text);

                    // IMAGES
                    var baseUrl = "<?php echo base_url('uploads/categories/'); ?>";

                    if (data.category_image_backgroundless) {
                        $('#png').attr('src', baseUrl + data.category_image_backgroundless);
                    }

                    if (data.category_image_colored) {
                        $('#clr').attr('src', baseUrl + data.category_image_colored);
                    }
                }
                else
                {
                    alert("No data found");
                }
            }
            catch (e)
            {
                alert("Error parsing data: " + e.message);
            }
        },

        error: function(jqXHR, textStatus, errorThrown)
        {
            alert("AJAX request failed: " + textStatus);
        }
    });
}

	 function delete_category(id)
     { 
         $("#delete_work").val(id);
     }
    function searchFilter(){
        var table = $('#tbl_all_details').DataTable();
        table.ajax.reload();
   }

</script>

<script>
// Auto-generate slug from category name
document.getElementById('category_name').addEventListener('input', function () {
    const slugField = document.getElementById('seo_slug');
    // Only auto-fill if user hasn't manually typed something custom already
    if (!slugField.dataset.userEdited) {
        slugField.value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }
});

document.getElementById('seo_slug').addEventListener('input', function () {
    this.dataset.userEdited = "true";
});

// Character counters
function bindCounter(inputId, counterId) {
    const input = document.getElementById(inputId);
    const counter = document.getElementById(counterId);
    input.addEventListener('input', function () {
        counter.textContent = this.value.length;
    });
}
bindCounter('seo_title', 'seo_title_count');
bindCounter('seo_description', 'seo_description_count');
</script>