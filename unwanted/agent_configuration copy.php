<?php
/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 5.0.1
* Copyright (c) 2010-2022 Touchmark De`Science
*
*/
include_once('jackus.php');
admin_reguser_protect();

$select_agentconfig_query = sqlQUERY_LABEL("SELECT `agent_config_id`, `site_logo`, `site_address`, `terms_condition`, `invoice_logo`, `invoice_gstin_no`, `invoice_address`, `quotation_no_format`, `cancellation_charge`, `margin_gst_percentage` FROM `dvi_agent_configuration` WHERE `deleted` = '0' and `agent_config_id`= '1'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
while ($fetch_config_data = sqlFETCHARRAY_LABEL($select_agentconfig_query)) :
	$site_logo = $fetch_config_data['site_logo'];
	$site_address = $fetch_config_data['site_address'];
	$terms_condition = $fetch_config_data['terms_condition'];
	$invoice_logo = $fetch_config_data['invoice_logo'];
	$invoice_gstin_no = $fetch_config_data['invoice_gstin_no'];
	$invoice_address = $fetch_config_data['invoice_address'];
	$quotation_no_format = $fetch_config_data['quotation_no_format'];
	$cancellation_charge = $fetch_config_data['cancellation_charge'];
	$margin_gst_percentage = $fetch_config_data['margin_gst_percentage'];
endwhile;
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
	<title><?php include_once(adminpublicpath('__pagetitle.php')); ?> | <?= $_SITETITLE; ?></title>
	<!-- Favicon -->
	<link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />
	<link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicon/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon/favicon-16x16.png">
	<link rel="manifest" href="assets/img/favicon/site.webmanifest">

	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;ampdisplay=swap" rel="stylesheet">

	<!-- Icons -->
	<link rel="stylesheet" href="assets/vendor/fonts/fontawesome.css" />
	<link rel="stylesheet" href="assets/vendor/fonts/tabler-icons.css" />
	<link rel="stylesheet" href="assets/vendor/fonts/flag-icons.css" />

	<!-- Core CSS -->
	<link rel="stylesheet" href="assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
	<link rel="stylesheet" href="assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
	<link rel="stylesheet" href="assets/css/demo.css" />
	<link rel="stylesheet" href="assets/vendor/js/bootstrap.min.js" />

	<!-- Vendors CSS -->
	<link rel="stylesheet" href="assets/vendor/libs/node-waves/node-waves.css" />
	<link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
	<link rel="stylesheet" href="assets/vendor/libs/typeahead-js/typeahead.css" />
	<link rel="stylesheet" href="assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css">
	<link rel="stylesheet" href="assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css">
	<link rel="stylesheet" href="assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css">
	<link rel="stylesheet" href="assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css">
	<link rel="stylesheet" href="assets/vendor/libs/flatpickr/flatpickr.css" />
	<link rel="stylesheet" href="assets/vendor/libs/tagify/tagify.css" />
	<link rel="stylesheet" href="assets/vendor/libs/toastr/toastr.css" />
	<!-- Row Group CSS -->
	<link rel="stylesheet" href="assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@latest/dist/apexcharts.css">
	<!-- Form Validation -->
	<link rel="stylesheet" href="assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
	<link rel="stylesheet" href="assets/css/_css_jquery.dataTables.min.css" />
	<link rel="stylesheet" href="assets/css/_1.13.6_css_jquery.dataTables.min.css" />
	<link rel="stylesheet" href="assets/css/style.css" />
	<link rel="stylesheet" type="text/css" href="assets/css/parsley_validation.css">
	<link rel="stylesheet" type="text/css" href="assets/js/selectize/selectize.bootstrap5.css">
	<link rel="stylesheet" href="assets/vendor/libs/bs-stepper/bs-stepper.css" />

	<!-- Bootstrap-timepicker CSS -->
	<link rel="stylesheet" href="assets/vendor/libs/bootstarp-timepicker/bootstrap-timepicker.min.css">
	<link rel="stylesheet" href="assets/vendor/libs/fullcalendar/fullcalendar.css" />
	<link rel="stylesheet" href="assets/vendor/css/pages/app-calendar.css" />
	<!-- Helpers -->
	<script src="assets/vendor/js/helpers.js"></script>
	<script src="assets/js/config.js"></script>
	<style>
		#chart {
			max-width: 160px;
			position: absolute;
			right: 2px;
			top: 8px;
		}
	</style>
</head>

<body>
	<div class="layout-wrapper layout-content-navbar ">
		<div class="layout-container">

			<!-- Menu -->
			<?php include_once('public/__sidebar.php'); ?>
			<!-- / Menu -->

			<!-- Layout container -->
			<div class="layout-page">
				<!-- Navbar -->
				<?php include_once('public/__topbar.php'); ?>
				<!-- / Navbar -->

				<!-- Content wrapper -->
				<div class="content-wrapper">

					<!-- Content -->
					<div class="container-xxl flex-grow-1 container-p-y">
						<div class=" d-flex justify-content-between align-items-center">
							<div>
								<h4>Global Settings</h4>
							</div>
						</div>


						<div class="row mt-3">
							<div class="col-md-12">
								<div class="card p-4">
									<div id="chart"></div>
									<form id="agent_configuration_setting" action="" method="POST" data-parsley-validate>
										<div class="row g-3 mt-2">
											<h5 class="text-primary m-0">General Configuration</h5>
											<div class="col-md-4">
												<label class="form-label" for="site_logo_upload">Logo Upload<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<input type="file" name="site_logo_upload" id="site_logo_upload" class="form-control required-field" />
												</div>
											</div>
											<div class="col-md-6">
												<div>
													<img src="uploads/agent_gallery/<?= $site_logo; ?>" class="rounded-3" width="65px" height="65px" />
												</div>
											</div>

											<div class="col-md-6">
												<label class="form-label" for="site_address">Address<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<textarea rows="3" id="site_address" name="site_address" placeholder="Enter the Address" class="form-control required-field" required><?= $site_address; ?></textarea>
												</div>
											</div>

											<div class="col-md-6">
												<label class="form-label" for="terms_condition">Terms and Condition<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<textarea rows="3" id="terms_condition" name="terms_condition" placeholder="Enter the Terms and condition" class="form-control required-field" required><?= $terms_condition; ?></textarea>
												</div>
											</div>
										</div>

										<div class="divider">
											<div class="divider-text">
												<i class="ti ti-star ti-sm text-primary"></i>
											</div>
										</div>

										<div class="row g-3 mt-2">
											<h5 class="text-primary m-0">Invoice Setting</h5>

											<div class="col-md-4">
												<label class="form-label" for="invoice_logo_upload">Invoice Logo Upload<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<input type="file" name="invoice_logo_upload" id="invoice_logo_upload" class="form-control required-field" />
												</div>
											</div>
											<div class="col-md-6">
												<div>
													<img src="uploads/agent_gallery/<?= $invoice_logo; ?>" class="rounded-3" width="65px" height="65px" />
												</div>
											</div>
											<div class="col-md-4">
												<label class="form-label" for="gst_in_number">GSTIN Number<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<input type="text" name="gst_in_number" id="gst_in_number" class="form-control required-field" placeholder="GSTIN Number" value="<?= $invoice_gstin_no; ?>" required />
												</div>
											</div>
											<div class="col-md-6">
												<label class="form-label" for="invoice_address">Invoice Address<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<textarea rows="3" id="invoice_address" name="invoice_address" placeholder="Enter the Address" class="form-control required-field" required><?= $invoice_address; ?></textarea>
												</div>

											</div>

										</div>

										<div class="divider">
											<div class="divider-text">
												<i class="ti ti-star ti-sm text-primary"></i>
											</div>
										</div>

										<div class="row g-3 mt-2 mb-2">
											<h5 class="text-primary m-0">Quotation Setting</h5>

											<div class="col-md-4">
												<label class="form-label" for="quotation_no_format">Quotation no format<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<input type="text" name="quotation_no_format" id="quotation_no_format" class="form-control required-field" placeholder="Quotation no format" value="<?= $quotation_no_format; ?>" required />
												</div>
											</div>
											<div class="col-md-4">
												<label class="form-label" for="cancellation_charge">Cancellation Charge<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<input type="text" name="cancellation_charge" id="cancellation_charge" class="form-control required-field" placeholder="Cancellation Charge" value="<?= $cancellation_charge; ?>" required />
												</div>
											</div>
											<div class="col-md-4">
												<label class="form-label" for="agent_margin">Margin<span class=" text-danger"> *</span></label>
												<div class="form-group">
													<input type="text" name="agent_margin" id="agent_margin" class="form-control required-field" placeholder="Margin" value="<?= $margin_gst_percentage ?>" required />
												</div>
											</div>

										</div>

										<div class="d-flex justify-content-center mt-4">
											<button type="submit" class="btn btn-primary waves-effect waves-light pe-3">
												<span class="ti-xs ti ti-device-floppy me-1"></span>Update
											</button>
										</div>

									</form>
								</div>
							</div>
						</div>

					</div>
					<!-- Footer -->
					<?php include_once('public/__footer.php'); ?>
					<!-- / Footer -->
				</div>
			</div>

		</div>
		<!-- / Layout page -->
	</div>
	<!-- / Layout wrapper -->

	<!-- Core JS -->
	<!-- build:js assets/vendor/js/core.js -->

	<script src="assets/vendor/libs/jquery/jquery.js"></script>
	<script src="assets/vendor/libs/popper/popper.js"></script>
	<script src="assets/vendor/js/bootstrap.js"></script>
	<script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
	<script src="assets/vendor/libs/i18n/i18n.js"></script>
	<script src="assets/vendor/libs/typeahead-js/typeahead.js"></script>
	<script src="assets/vendor/js/menu.js"></script>
	<script src="assets/vendor/libs/tagify/tagify.js"></script>
	<script src="assets/js/forms-tagify.js"></script>
	<script src="assets/vendor/libs/toastr/toastr.js"></script>

	<!-- endbuild -->
	<script src="assets/vendor/libs/flatpickr/flatpickr.js"></script>
	<!-- Form Validation -->
	<script src="assets/js/code.jquery.com_jquery-3.7.0.js"></script>
	<script src="assets/js/parsley.min.js"></script>
	<script src="assets/js/custom-common-script.js"></script>
	<script src="assets/js/easy-autocomplete.min.js"></script>
	<script src="assets/js/selectize/selectize.min.js"></script>
	<!-- Vendors JS -->
	<script src="assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>

	<script src="assets/js/jquery.easy-autocomplete.min.js"></script>
	<script src="assets/vendor/libs/bootstarp-timepicker/bootstrap-timepicker.min.js"></script>
	<script src="assets/js/_jquery.dataTables.min.js"></script>
	<script src="assets/js/_dataTables.buttons.min.js"></script>
	<script src="assets/js/_jszip_3.10.1_jszip.min.js"></script>
	<script src="assets/js/_pdfmake_0.1.53_pdfmake.min.js"></script>
	<script src="assets/js/_libs_pdfmake_0.1.53_vfs_fonts.js"></script>
	<script src="assets/js/_js_buttons.html5.min.js"></script>
	<script src="assets/js/ckeditor5.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/apexcharts@latest"></script>

	<script src="assets/vendor/libs/jquery-sticky/jquery-sticky.js"></script>
	<!-- Main JS -->
	<script src="assets/js/main.js"></script>

	<script>
		function calculatePercentage() {
			const totalFields = document.querySelectorAll('.required-field').length;
			const filledFields = Array.from(document.querySelectorAll('.required-field')).filter(field => field.value.trim() !== "").length;
			return Math.round((filledFields / totalFields) * 100);
		}

		function updateChart(percentage) {
			chart.updateSeries([percentage, 100 - percentage]);
		}

		var options = {
			series: [0, 100], // Initial percentage set to 0
			chart: {
				height: 180, // Set the desired height
				type: 'donut',
			},
			colors: ['#7231cfb5', 'lightgrey'], // purple and lightgrey
			plotOptions: {
				pie: {
					donut: {
						size: '80%',
						labels: {
							show: true,
							name: {
								show: false
							},
							value: {
								show: true,
								fontSize: '16px',
								fontFamily: 'Helvetica, Arial, sans-serif',
								fontWeight: 500,
								color: '#000',
								offsetY: 0,
								formatter: function(val, opts) {
									return opts.w.globals.series[opts.seriesIndex] + '%'; // Display the percentage value
								}
							},
							total: {
								show: true,
								showAlways: true,
								label: '',
								fontSize: '16px', // Adjust font size
								fontFamily: 'Helvetica, Arial, sans-serif',
								fontWeight: 600,
								color: '#FF5733',
								formatter: function(w) {
									return calculatePercentage() + '%'; // Display the percentage in the center
								}
							}
						}
					}
				}
			},
			dataLabels: {
				enabled: false
			},
			tooltip: {
				enabled: false
			},
			legend: {
				show: false
			}
		};

		var chart = new ApexCharts(document.querySelector("#chart"), options);
		chart.render();

		$(document).ready(function() {
			// Calculate and update the chart percentage on page load
			updateChart(calculatePercentage());

			// Event listeners to recalculate percentage on input changes
			$('.required-field').on('input change', function() {
				updateChart(calculatePercentage());
			});

			//AJAX FORM SUBMIT
			$("#agent_configuration_setting").submit(function(event) {
				var form = $('#agent_configuration_setting')[0];
				var data = new FormData(form);
				$.ajax({
					type: "post",
					url: 'engine/ajax/__ajax_manage_agent_configuration.php?type=agent_config',
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					timeout: 80000,
					dataType: 'json',
					encode: true,
				}).done(function(response) {
					if (!response.success) {
						//NOT SUCCESS RESPONSE
						if (response.errros.site_logo_upload_required) {
							TOAST_NOTIFICATION('warning', 'Site Logo Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
						} else if (response.errros.site_address_required) {
							TOAST_NOTIFICATION('warning', 'Site Address Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
						} else if (response.errros.terms_condition_required) {
							TOAST_NOTIFICATION('warning', 'Terms and Condition Required', 'Warning !!!', '', '', '', '', '', '', '', '', '', '');
						} else if (response.errros.invoice_logo_upload_required) {
							TOAST_NOTIFICATION('warning', 'Invoice logo Required', 'Warning !!!', '', '', '', '', '', '', '', '', '', '');
						} else if (response.errros.gst_in_number_required) {
							TOAST_NOTIFICATION('warning', 'GSTIN Number Required', 'Warning !!!', '', '', '', '', '', '', '', '', '', '');
						} else if (response.errros.invoice_address_required) {
							TOAST_NOTIFICATION('warning', 'Invoice Address Required', 'Warning !!!', '', '', '', '', '', '', '', '', '', '');
						} else if (response.errros.quotation_no_format_required) {
							TOAST_NOTIFICATION('warning', 'Quotation No Format Required', 'Warning !!!', '', '', '', '', '', '', '', '', '', '');
						} else if (response.errros.cancellation_charge_required) {
							TOAST_NOTIFICATION('warning', 'Cancellation Charge Required', 'Warning !!!', '', '', '', '', '', '', '', '', '', '');
						} else if (response.errros.agent_margin_required) {
							TOAST_NOTIFICATION('warning', 'Agent Margin Required', 'Warning !!!', '', '', '', '', '', '', '', '', '', '');
						}
					} else {
						//SUCCESS RESPOSNE
						if (response.result == true) {
							//RESULT SUCCESS
							TOAST_NOTIFICATION('success', 'Agent Configuration Updated', 'Success !!!', '', '', '', '', '', '', '', '', '');
							window.location.href = response.redirect_URL;

						} else if (response.result == false) {
							//RESULT FAILED
							TOAST_NOTIFICATION('success', 'Unable to Update Agent Configuration', 'Success !!!', '', '', '', '', '', '', '', '', '');
						}
					}
					if (response == "OK") {
						return true;
					} else {
						return false;
					}
				});
				event.preventDefault();
			});
		});
	</script>

</body>

</html>