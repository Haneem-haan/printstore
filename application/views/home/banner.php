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
                                        <li class="breadcrumb-item"><a href="">Banner</a></li>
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
                                        <h5 class="card-title mb-0 flex-grow-1">Banner</h5>
                                        <div class="flex-shrink-0">
                                            </div>
                                    </div>
                                </div>
                                <div class="row" style="padding:8px">
                                 <form method="post" action="<?php echo base_url(); ?>Admin/addBanner" enctype="multipart/form-data">
					<div class="row">
					   
					     <h5 class="overlay-caption">Upload Banner Images</h5>
					    
						  <div class="col-xxl-4">
						      <input type="file" class="form-control" id="banner" name="banner[]" accept="image/png, image/gif, image/jpeg">
						  </div>
						<div class="col-xxl-4">
						      <input type="file" class="form-control" id="house_elivation" name="banner[]" accept="image/png, image/gif, image/jpeg">
						  </div>	
                        <div class="col-xxl-4">
						      <input type="file" class="form-control" id="house_elivation" name="banner[]" accept="image/png, image/gif, image/jpeg">
						       <!--<input type="text" class="form-control" id="house_elivation" name="hfgdfhd[]">-->
						      
						  </div>
                        <div class="col-xxl-4">
						      
						  </div>
					  <div class="col-xxl-4 mt-3 mb-2">
						       <button type="submit" class="btn btn-primary" style="margin-left: 150px;">Add Image</button>
						  </div>
						 
                            </div>
                         </form>
                                 </div>
                                 <div class="row">
                                                <?php foreach ($banner_images as $image): ?>
                                            <div class="element-item col-xxl-4 col-xl-4 col-sm-6 project designing development" data-category="designing development" >
                                                    <div class="gallery-box card"  >
                                                         <div class="card-header" style="padding:0px;">
                                                         <a data-bs-target="#deleteRecordModal" data-bs-toggle="modal" class="link-danger fs-15 btnRight"><i class="ri-delete-bin-line"  onClick="delete_doc(<?php echo $image->id ?>)"></i></a>
                                                         </div>
                                                         <div class="gallery-container">
                                                             <a class="image-popup" target="_blank" href="<?php echo base_url('assets/uploads/banner_images/' . $image->banner); ?>" title="">
                                                                <img class="gallery-img img-fluid mx-auto" src="<?php echo base_url('assets/uploads/banner_images/' . $image->banner); ?>" alt="">
                                                                <div class="gallery-overlay">
                                                                    <h5 class="overlay-caption"></h5>
                                                                </div>
                                                            </a>
                                                        </div>

                                                        <div class="box-content">
                                                            <div class="d-flex align-items-center mt-1">
                                                                <div class="flex-grow-1 text-muted"> <a href="#" class="text-body text-truncate"></a></div>
                                                                <div class="flex-shrink-0">
                                                                    <div class="d-flex gap-3">
                                                                        <button type="button" class="btn btn-sm fs-12 btn-link text-body text-decoration-none px-0">
                                                                        </button>
                                                                        <button type="button" class="btn btn-sm fs-12 btn-link text-body text-decoration-none px-0">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                          <?php endforeach; ?>
                                                </div>
                                <!--end card-body-->
                            </div>
                            <!--end card-->
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
<div class="modal fade zoomIn" id="deleteRecordModal" tabindex="-1" aria-labelledby="deleteRecordLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="btn-close" id="deleteRecord-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
</div>
<div class="modal-body p-5 text-center">
<form method="post" id="deleteForm"  >
<lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
<div class="mt-4 text-center">
	<h4 class="fs-semibold">You are about to delete ?</h4>
	<p class="text-muted fs-14 mb-4 pt-1">Are You Sure!</p>
	<div class="hstack gap-2 justify-content-center remove">
		<button type="button" class="btn btn-link link-success fw-medium text-decoration-none" data-bs-dismiss="modal">
			<i class="ri-close-line me-1 align-middle"></i> Close
		</button>
		<button type="submit" class="btn btn-danger" id="delete-record" >Yes, Delete It!!</button>
	</div>
</div>
</form>
</div>
</div>
</div>
</div>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
<script>
    		function delete_doc(id){
    	var url="<?php echo base_url(); ?>"+ "Admin/deleteBanner/"+id;
		$("#deleteForm").attr('action', url);
	}
    
    
</script>