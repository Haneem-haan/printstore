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
                                <h4 class="mb-sm-0">Blog </h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="">Blog</a></li>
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
                                        <h5 class="card-title mb-0 flex-grow-1">Blog</h5>
                                        <div class="flex-shrink-0">
                                           <div class="d-flex flex-wrap gap-2">
                                                <button class="btn btn-danger add-btn" data-bs-toggle="modal" data-bs-target="#addWork"><i class="ri-add-line align-bottom me-1"></i>Add Blog</button>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive table-card mb-4">
                                        <table class="table align-middle table-nowrap mb-0" id="blog_table">
                                            <thead class="table-light text-muted">
                                                <tr>
                                                    <th  style="width:20px">Sl No</th>
                                                    <th  style="width:450px">Blog</th>
                                                    <th  style="width:550px">Heading</th>
                                                    <th  style="width:150px">Description</th>
                                                    <th>Action</th>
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

                    <div class="modal fade flip" id="deletebanner" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/deleteBlog/">
                                <div class="modal-body p-5 text-center">
                                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                                    <div class="mt-4 text-center">
                                        <h4>You are about to delete a blog ?</h4>
                                        <p class="text-muted fs-14 mb-4">Deleting a blog will remove all of
                                            your information from our database.</p>
                                           <input type="hidden"  name="id" id="banner_id">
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
                     <div class="modal fade" id="editCategory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-light p-3">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
                                </div>
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/editCategory/">
                                    <div class="modal-body" id="createForm">
                                        <div class="mb-3">
                                             <label for="projectName-field" class="form-label">Category Name</label>
                                            <input type="text" id="updated_category_name" name="updated_category_name" class="form-control" placeholder="Category name" required />
                                            <input type="hidden" id="category_id" name="category_id" class="form-control" placeholder="Category name" required />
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
                                    <h5 class="modal-title" id="exampleModalLabel">Add Blog</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
                                </div>
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/addBlog/"  enctype="multipart/form-data">
                                    <div class="modal-body" id="createForm">
                                        <div class="mb-3">
                                             <label for="projectName-field" class="form-label">Blog Image</label>	<p id="fileInfo"></p> 
                                            <input name="image" id ="bannerImages" class="form-control"  type="file" accept="image/png, image/gif, image/jpeg"/ style="border-color: #ccc5c5;" onchange="checkFileDetails()" accept="image/*" / 	required>
                                        </div>
                                        <div class="mb-3">
                                             <label for="projectName-field" class="form-label">Heading</label>
                                             <input type="text" class="form-control" id="headings" name="heading" value=""style="border-color: #ccc5c5;" required>
                                          </div>
                                        <div class="mb-3">
                                             <label for="projectName-field" class="form-label">Description</label></label>
                                            <textarea name="shot_description" class="ckeditor-classic" id="shot_descriptions"required></textarea>
                                            	
                                        </div>
                                        </div>
                                    <div class="modal-footer">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-success" id="id="submit-btn"">Add</button>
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
        <div class="modal fade modal-add-contact" id="editBanner" tabindex="-1" role="dialog"
						aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
						<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
							<div class="modal-content" style="width: 636px; margin-left: 111px;">
								<form action="<?php echo base_url(); ?>Admin/editBlog" method="post" enctype="multipart/form-data">
									<div class="modal-header px-4">
										<h5 class="modal-title" id="exampleModalCenterTitle">Edit Blog</h5>
									</div>

									<div class="modal-body px-4">
									     <input type="hidden" name="id" id="banner_ID" value="">
										<div class="form-group row mb-6">
										   <div class="mb-3">
										 <label for="Phone-field" class="form-label">Edit Blog Image</label>
										
										<input name="image" id ="imageName" class="form-control"  type="file" accept="image/png, image/gif, image/jpeg"/ style="border-color: #ccc5c5;" onchange="checkFileDetails2()" accept="image/*" / > 
										<p id="fileInfo1"></p> 
										</div>
													
											<div class="col-lg-5 col-md-5 col-sm-6" style="margin-left: 165px;">
											<div class="card-wrapper">
												<div class="card-container">
													<div class="card-top">
													 <img class="card-image" id="bannerImagePreview" src="" style="height:200px;width:200px">
													</div>
												
													<div class="card-action">
														<!--<div class="card-edit"><i class="mdi mdi-circle-edit-outline"></i></div>-->
													</div>
												</div>
											</div>
										</div>
											<div class="row mb-2">
											<div class="col-md-12">
												<div class="form-group">
													<label for="firstName">Heading</label>
													<input type="text" class="form-control" id="heading" name="heading" value=""style="border-color: #ccc5c5;"  >
												</div>
											</div>
										</div>
										
											<div class="row mb-2">
										<div class="col-md-12">
												<label class="firstName">Shot Description</label>
												<textarea name="shot_description"class="class="ckeditor-classic"" id="shot_description" ></textarea>
											</div>
										</div>
										</div>
										<div class="modal-footer px-4">
										<button type="button" class="btn btn-secondary btn-pill"
											data-bs-dismiss="modal">Cancel</button>
										<button type="submit" class="btn btn-primary btn-pill" id="submit-btn1">update</button>
									</div>
									</div>
								
								</form>
							</div>
						</div>
					</div>	
<?php echo $this->load->view('includes/footer.php','',TRUE);?>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<!--<script type="javascript" src="https://dev.login2.in/arafa_pappadam/<php echo base_url();?>assets/libs/flatpickr/flatpickr.min.js"></script>-->
<script src="<?php echo base_url();?>assets/libs/%40ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script>
<script>
    ClassicEditor
            .create( document.querySelector( '#shot_descriptions' ) )
            .then( editor => {
                    console.log( editor );
            } )
            .catch( error => {
                    console.error( error );
            } );
</script>
<script>
    ClassicEditor
            .create( document.querySelector( '#shot_description' ) )
            .then( editor => {
                    console.log( editor );
            } )
            .catch( error => {
                    console.error( error );
            } );
</script>

	<script type="text/javascript">
$(document).ready(function() {
    $('#blog_table').DataTable({
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'scrollY': '100%',
        'ajax': {
            'url': '<?=base_url()?>Admin/getBlogList',
            'type': 'POST',
            'data': function(d) {
              },
        },
    });
});

function getBanner_list(id)
	 {
		$.ajax({
        url: "<?php echo base_url();?>Admin/get_Blog",
        type: "post",
        data: {id:id},
        success: function(result){
            if(result){
                var data = JSON.parse(result);
				  $('#banner_ID').val(data.id);
				  $('#bannerImage').val(data.image);
                  $('#heading').val(data.heading);
                  $('#shot_description').val(data.shot_description);
                  if (data.image) {
                    var imageSrc = '<?php echo base_url(); ?>assets/uploads/blog_image/' + data.image;
                    $('#bannerImagePreview').attr('src', imageSrc);
                     $('#imageName').text(data.image);
                } else {
                    
                    $('#bannerImagePreview').attr('src', '');
                }
                  
            }else
			{ alert("Please Try Again Later");

            }
        }
    });
  }
  
        function delete_banner(id)
       { 
        $("#banner_id").val(id);
       }
    
     function active_banner(id) {
     
      $("#activaebannerModal").modal("show");
      $("#active").val(id);
     }
    

     function deactive_banner(id) {
     
         $("#deactivaebannerModal").modal("show");
         $("#dactive").val(id);   
     }
      
     function toggleButton() {
      $('#ID').toggleClass('active');
      location.reload();
    }
    
    function checkFileDetails() {
        // alert("sdvn")
      document.getElementById('fileInfo').innerHTML ="";
      var fi = document.getElementById('bannerImages');
      var button = document.getElementById('submit-btn"');
      if (fi.files.length > 0) { // FIRST CHECK IF ANY FILE IS SELECTED.
        for (var i = 0; i <= fi.files.length - 1; i++) {
          var fileName, fileExtension, fileSize, fileType, dateModified;
          fileName = fi.files.item(i).name;
          fileExtension = fileName.replace(/^.*\./, '');
           readImageFile(fi.files.item(i));
        }
        function readImageFile(file) {
          var reader = new FileReader(); // Create a new instance.
          reader.onload = function (e) {
            var img = new Image();
            img.src = e.target.result;
    
            img.onload = function () {
              var width = this.width;
              var height = this.height;
    
              document.getElementById('fileInfo').innerHTML =
                document.getElementById('fileInfo').innerHTML + '<br /> ' +
                'Size: <b>' + Math.round((file.size / 1024)) + '</b> KB <br />' +
                'Width: <b>' + width + '</b> <br />' +
                'Height: <b>' + height + '</b> <br />';
              if (width === 1920 && height === 800) {
                button.removeAttribute('disabled'); 
              } else {
                   swal({
                            title: "oops!",
                            text: "Image must be size of 1920 x 800!",
                            icon: "error",
                            button: "OK",
                        });
                button.setAttribute('disabled', 'disabled');
              }
            };
          };
          reader.readAsDataURL(file);
        }
      }
    }
    
    function checkFileDetails2() {
      document.getElementById('fileInfo1').innerHTML ="";
      var fi = document.getElementById('imageName');
      var button = document.getElementById('submit-btn1"');
      if (fi.files.length > 0) { // FIRST CHECK IF ANY FILE IS SELECTED.
        for (var i = 0; i <= fi.files.length - 1; i++) {
          var fileName, fileExtension, fileSize, fileType, dateModified;
          fileName = fi.files.item(i).name;
          fileExtension = fileName.replace(/^.*\./, '');
           readImageFile(fi.files.item(i));
        }
        function readImageFile(file) {
          var reader = new FileReader(); // Create a new instance.
          reader.onload = function (e) {
            var img = new Image();
            img.src = e.target.result;
    
            img.onload = function () {
              var width = this.width;
              var height = this.height;
    
              document.getElementById('fileInfo1').innerHTML =
                document.getElementById('fileInfo1').innerHTML + '<br /> ' +
                'Size: <b>' + Math.round((file.size / 1024)) + '</b> KB <br />' +
                'Width: <b>' + width + '</b> <br />' +
                'Height: <b>' + height + '</b> <br />';
    
              // Check the width and height condition
              if (width === 1920 && height === 800) {
                button.removeAttribute('disabled'); // Enable the button
              } else {
                   swal({
                            title: "oops!",
                            text: "Image must be size of 1920 x 800!",
                            icon: "error",
                            button: "OK",
                        });
                button.setAttribute('disabled', 'disabled'); // Disable the button
                
              }
            };
          };
          reader.readAsDataURL(file);
        }
      }
    }
</script>