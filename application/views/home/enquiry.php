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
                                <h4 class="mb-sm-0">Enquiry</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="">Enquiry</a></li>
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
                                        <h5 class="card-title mb-0 flex-grow-1">Enquiry</h5>
                                        <div class="flex-shrink-0">
                                           </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive table-card mb-4">
                                        <table class="table align-middle table-nowrap mb-0" id="tbl_all_details">
                                            <thead class="table-light text-muted">
                                                <tr>
                                                    <th class="sort" data-sort="id">Sl No</th>
                                                    <th class="sort" data-sort="project_name">Name</th>
                                                    <th class="sort" data-sort="client_name">Email</th>
                                                    <th class="sort" data-sort="client_name">Subject</th>
                                                    <th class="sort" data-sort="client_name">Message</th>
                                                    <th class="sort" data-sort="client_name">Enquired On</th>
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

                    <div class="modal fade flip" id="deleteOrder" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form  method="POST" id="editform" name="editform" action="<?php echo base_url()?>Admin/deleteEnquiry/">
                                <div class="modal-body p-5 text-center">
                                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                                    <div class="mt-4 text-center">
                                        <h4>You are about to delete a enquiry ?</h4>
                                        <p class="text-muted fs-14 mb-4">Deleting a enquiry will remove all of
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
             'url':'<?=base_url()?>Admin/getEnquiryDetails',
			"type": "POST",
			"data":function(d){
				},
          },
        
    });
});
	 function delete_work(id)
     { 
         $("#delete_work").val(id);
     }
</script>