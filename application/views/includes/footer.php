<footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © MAX TOOLS UAE.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by Nyxtry.
                            </div>

                        </div>

                    </div>

                </div>

            </footer>

        </div>

        <!-- end main content-->



    </div>

    <!-- END layout-wrapper -->







    <!--start back-to-top-->

    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">

        <i class="ri-arrow-up-line"></i>

    </button>

    <!--end back-to-top-->



    <!--preloader-->

    <div id="preloader">

        <div id="status">

            <div class="spinner-border text-primary avatar-sm" role="status">

                <span class="visually-hidden">Loading...</span>

            </div>

        </div>

    </div>



<!--
    <div class="customizer-setting d-none d-md-block">

        <div class="btn-info btn-rounded shadow-lg btn btn-icon btn-lg p-2" data-bs-toggle="offcanvas" data-bs-target="#theme-settings-offcanvas" aria-controls="theme-settings-offcanvas">

            <i class='mdi mdi-spin mdi-cog-outline fs-22'></i>

        </div>

    </div>
-->

    <!-- JAVASCRIPT -->
<script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/simplebar/simplebar.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/node-waves/waves.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/libs/feather-icons/feather.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/js/pages/plugins/lord-icon-2.1.0.js"></script>

    <script src="<?php echo base_url(); ?>assets/js/plugins.js"></script>



    <!-- apexcharts -->

    <script src="<?php echo base_url(); ?>assets/libs/apexcharts/apexcharts.min.js"></script>


    <!-- projects js -->

    <script src="<?php echo base_url(); ?>assets/js/pages/dashboard-projects.init.js"></script>

	<!-- button right-->
	 <script src="<?php echo base_url(); ?>assets/css/mainpage.js"></script>

    <!-- App js -->
    <script src="<?php echo base_url(); ?>assets/js/app.js"></script>

	<!--datatable-->
	<script src="<?php echo base_url(); ?>assets/dataTable/js/jquery-3.5.1.js"></script>
	<script src="<?php echo base_url(); ?>assets/dataTable/js/jquery.dataTables.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/dataTable/js/dataTables.bootstrap.min.js"></script>	

<!--sweet alert-->
<script src="<?php echo base_url(); ?>assets/sweet-alert/sweetalert.min.js"></script>

<script type="text/javascript">
    $(document).ready(function () {
		var currURL="<?php echo base_url(); ?>";
		var a = currURL.split('/');
		var newURL = currURL.replace(a[a.length-2] + '/', '');
		
        <?php
        if ($this->session->flashdata('flashError')) {
            ?>
                    swal({
                        title: "Error",
                        text: "<?php echo $this->session->flashdata('flashError') ?>",
                        icon: "error",
                        button: "OK",
                    });
            <?php
        }
        ?>
        <?php
        if ($this->session->flashdata('flashSuccess')) {
            ?>
                    swal({
                        title: "Success",
                        text: "<?php echo $this->session->flashdata('flashSuccess') ?>",
                        icon: "success",
                        button: "OK",
                    });
            <?php 
        } 
        ?>
		//////////////////////REMOVE QUery String From Url////////////
		
    });
</script>

    