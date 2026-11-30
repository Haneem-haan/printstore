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
                                <h4 class="mb-sm-0">All Products</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="">All Products</a></li>
                                        <li class="breadcrumb-item active">List</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card" id="tasksList">
                                <div class="card-header border-0">
                                    <div class="d-flex align-items-center">
                                        <h5 class="card-title mb-0 flex-grow-1">All Products</h5>
                                        <div class="flex-shrink-0">
                                           <div class="d-flex flex-wrap gap-2">
                                                <a href="<?php echo base_url();?>Admin/addProject"><button class="btn btn-danger add-btn"><i class="ri-add-line align-bottom me-1"></i>Add Product</button></a>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                               <!--<div class="card-body border border-dashed border-end-0 border-start-0">-->
                               <!--     <form>-->
                               <!--         <div class="row g-3">-->
                               <!--             <div class="col-xxl-5 col-sm-12">-->
                               <!--                 <div class="search-box">-->
                               <!--                     <input type="text" class="form-control search bg-light border-light" placeholder="Search for tasks or something..."   id="custom_search" name="custom_search">-->
                               <!--                     <i class="ri-search-line search-icon"></i>-->
                               <!--                 </div>-->
                               <!--             </div>-->
                               <!--             <div class="col-xxl-2 col-sm-4">-->
                               <!--                 <input type="date" class="form-control bg-light border-light" name="from_date"  id="from_date"/>-->
                               <!--             </div>-->
                               <!--             <div class="col-xxl-2 col-sm-4">-->
                               <!--                 <input type="date" class="form-control bg-light border-light" name="to_date"  id="to_date"/>-->
                               <!--             </div>-->
                               <!--             <div class="col-xxl-2 col-sm-4">-->
                               <!--                 <div class="input-light">-->
                               <!--                    <select name="custom_staff_id" id="custom_staff_id" class="form-select mb-3" aria-label=".form-select-lg example">-->
                               <!--             <option value="" selected>Select a Staff Member</option>-->
                               <!--             <?php foreach ($staffList as $staff) : ?>-->
                               <!--                 <option value="<?php echo $staff->id; ?>"><?php echo $staff->staff_name; ?></option>-->
                               <!--             <?php endforeach; ?>-->
                               <!--         </select>-->
                               <!--                 </div>-->
                               <!--             </div>-->
                                            <!--end col-->
                               <!--             <div class="col-xxl-1 col-sm-4">-->
                               <!--                 <button type="button" class="btn btn-primary w-100" onclick="searchFilter();"> <i class="ri-equalizer-fill me-1 align-bottom"></i>-->
                               <!--                     Filters-->
                               <!--                 </button>-->
                               <!--             </div>-->
                                            <!--end col-->
                               <!--         </div>-->
                                        <!--end row-->
                               <!--     </form>-->
                               <!-- </div>-->
                                <!--end card-body-->
                                <div class="card-body">
                                    <div class="table-responsive table-card mb-4">
                                        <table class="table align-middle table-nowrap mb-0" id="tbl_all_details">
                                            <thead class="table-light text-muted">
                                                <tr>
                                                    <th class="sort" data-sort="id">Sl No</th>
                                                    <th class="sort" data-sort="project_name">Product Name & Photo </th>
                                                    <th class="sort" data-sort="tasks_name">Category</th>
                                                    <th class="sort" data-sort="assignedto">Slug</th>
                                                    <th class="sort" data-sort="due_date">Price</th>
                                                    <th class="sort" data-sort="due_date">MOQ</th>
                                                    <th class="sort" data-sort="due_date">Time</th>
                                                    <th class="sort" data-sort="priority">Status</th>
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

                    <div class="modal fade flip" id="deleteProduct" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/deleteProduct/">
                                <div class="modal-body p-5 text-center">
                                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                                    <div class="mt-4 text-center">
                                        <h4>You are about to delete a product ?</h4>
                                        <p class="text-muted fs-14 mb-4">Deleting a product will remove all of
                                            your information from our database.</p>
                                            <input type="hidden" name="product_id" id="product_id">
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
                    <div class="modal fade flip" id="approveWork" tabindex="-1" aria-hidden="true">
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
                     <div class="modal fade" id="editWork" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-light p-3">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Work</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
                                </div>
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/editWorkById/">
                                    <div class="modal-body" id="createForm">
										<input type="hidden" name="work_id" id="work_id">
                                         <div class="mb-3">
                                            <label for="Name-field" class="form-label">Name</label>
                                            <input type="text" name="name" id="new_name" value="" class="form-control" placeholder="Enter Name" />
                                        </div>
                                        <div class="mb-3">
                                            <label for="Destignation-field" class="form-label">Phone Number</label>
                                            <input type="text" name="phone_number" value="" id="phone_number" class="form-control" placeholder="Enter Phone Number" />
                                        </div>
                                        <div class="mb-3">
                                             <label for="Employee-field" class="form-label">Productioned Total kilograms.</label>
                                             <input type="number" name="total_kg" value="" id="total_kg" class="form-control" placeholder="Enter Employee ID" />
                                             </div>
                                             <div class="mb-3">
                                                 <label for="Email-field" class="form-label">Total Amount Earned</label>
                                                 <input type="text" name="amount_earned" value="" id="amount_earned" class="form-control" placeholder="Enter Email ID" />
                                                 </div>
                                             <div class="mb-3">
                                                 <label for="Email-field" class="form-label">Commision Per KG</label>
                                                 <input type="text" name="per_kg_commision" value="" id="per_kg_commision" class="form-control" placeholder="Enter Email ID" />
                                                 </div>
                                                 </div>
                                    <div class="modal-footer">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-success" id="add-btn">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="addWork" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-light p-3">
                                    <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
                                </div>
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/addProduct/" enctype="multipart/form-data">
                                    <div class="modal-body" id="createForm">
                                         <div class="mb-3">
                                             <label for="Employee-field" class="form-label">Product Name</label>
                                             <input type="text" name="product_name"  id="product_name" class="form-control" placeholder="Enter Product Name" />
                                             </div>
                                         <div class="mb-3">
                                             <label for="Employee-field" class="form-label">Product Image</label>
                                             <input type="file" name="product_image" id="product_image" class="form-control" placeholder="Enter Product Name" />
                                             </div>
                                         <div class="mb-3">
                                            <label for="Name-field" class="form-label">Select Category</label>
                                           <select name="category_id" id="category_id" class="form-select mb-3" aria-label=".form-select-lg example">
                                            <option value="" selected>Select a Category</option>
                                            <?php foreach ($category as $cat) : ?>
                                                <option value="<?php echo $cat->id; ?>"><?php echo $cat->category_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        </div>
                                        <div class="mb-3">
                                             <label for="Employee-field" class="form-label">Price</label>
                                             <input type="number" name="price" value="" id="price" class="form-control" placeholder="Enter Price" />
                                             </div>
                                            <div class="mb-3">
                                             <label for="Employee-field" class="form-label">Description</label>
                                             <textarea class="form-control"  name="description" id="description" ></textarea>
                                             </div>
                                             <div class="mb-3">
                                             <label for="Employee-field" class="form-label">Stock update</label>
                                            <select name="is_instock" id="is_instock" class="form-select mb-3" aria-label=".form-select-lg example">
                                            <option value="" selected>Select Stock Update</option>
                                             <option value="yes" >Yes</option>
                                              <option value="no" >No</option>
                                        </select>
                                             </div>
                                             
                                                 
                                                 </div>
                                    <div class="modal-footer">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-success" id="add-btn">Update</button>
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
<!--<script type="javascript" src="https://dev.login2.in/arafa_pappadam/<php echo base_url();?>assets/libs/flatpickr/flatpickr.min.js"></script>-->
<script>
$(document).ready(function() {
 $('#tbl_all_details').DataTable({
		"ScrollX": '100%',
		"ScrollY": '100%',
		'processing': true,
		 'serverSide': true,
          'serverMethod': 'post',
          'ajax': {
             'url':'<?=base_url()?>Admin/allProducts',
			"type": "POST",
			"data":function(d){
			    },
          },
        
    });
});
	function edit_work(id)
	 {
		  $.ajax({
        url: "<?php echo base_url('Admin/getWorkById'); ?>",
        type: "post",
        data: {id:id},
        success: function(result){
            if(result){
                var data = JSON.parse(result);
				  $('#work_id').val(data.id);
				  $('#new_name').val(data.staff_name);
                  $('#phone_number').val(data.phone_number);
			      $('#total_kg').val(data.produced_kg);
			      $('#per_kg_commision').val(data.commision);
			      $('#amount_earned').val(data.total_amount);
            }else
			{ alert("Please Try Again Later");
            }
        }
    })
	 }

function delete_product(id)
{
    document.getElementById('product_id').value = id;
}

    function searchFilter(){
        var table = $('#tbl_all_details').DataTable();
        table.ajax.reload();
   }
</script>