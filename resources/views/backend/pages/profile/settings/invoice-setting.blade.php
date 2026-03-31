@extends('backend.layout.main')

@section('title', 'Admin Salary Settings')


@section('content')
	
    <!-- Page Wrapper -->
		<div class="page-wrapper">
			<div class="content">

				<!-- Breadcrumb -->
				<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
					<div class="my-auto mb-2">
						<h2 class="mb-1">Settings</h2>
					
					</div>
					<div class="head-icons ms-2">
						<a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
							<i class="ti ti-chevrons-up"></i>
						</a>
					</div>
				</div>
				<!-- /Breadcrumb -->



                  <ul class="nav nav-tabs nav-tabs-solid bg-transparent border-bottom mb-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.salary.settings') }}"><i
                            class="ti ti-settings me-2"></i>Salary setting </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link   " href="{{ route('admin.approval.settings') }}"><i class="ti ti-world-cog me-2"></i>Approval
                        Settings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  active" href="{{ route('admin.invoice.settings') }}"><i
                            class="ti ti-device-ipad-horizontal-cog me-2"></i>Invoice Settings</a>
                </li>

            </ul>

			
				<div class="row">
				
					<div class="col-xl-12">
						<div class="card">
							<div class="card-body">
								<div class="border-bottom mb-3 pb-3">
									<h4>Invoice Settings</h4>
								</div>
								<form action="https://smarthr.co.in/demo/html/template/profile-settings.html">
									<div class="border-bottom mb-3">
										<div class="row">
											<div class="col-md-12">
												<div>					
													
                                                    <div class="row">
                                                        <div class=" col-md-3">
                                                            <div class="mb-3">
                                                                <h6>Invoice Logo</h6>
                                                            </div>
                                                        </div>
                                                        <div class=" col-md-9">
                                                            <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">                                                
                                                                <div class="d-flex align-items-center justify-content-center og-upload bg-white rounded border border-dashed me-2 flex-shrink-0 text-dark frames">
                                                                    <i class="ti ti-photo text-gray-3 fs-16"></i>
                                                                </div>                                              
                                                                <div class="profile-upload">
                                                                    <div class="mb-2">
                                                                        <h6 class="mb-1">Logo</h6>
                                                                        <p class="fs-12">Recommended image size is 40px x 40px</p>
                                                                    </div>
                                                                    <div class="profile-uploader d-flex align-items-center">
                                                                        <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                                            Upload
                                                                            <input type="file" class="form-control image-sign" multiple="">
                                                                        </div>
                                                                        <a href="javascript:void(0);" class="btn btn-light btn-sm">Cancel</a>
                                                                    </div>
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
													<div class="row align-items-center">
                                                        <div class=" col-md-3">
                                                            <div class="mb-3">
                                                                <h6>Invoice Prefix</h6>
                                                            </div>
                                                        </div>
                                                        <div class=" col-md-5">
                                                           <div class="mb-3">
                                                            <input type="text" class="form-control">
                                                           </div>
                                                        </div>
                                                    </div>
													<div class="row align-items-center">
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <h6>Invoice Due</h6>
                                                            </div>
                                                        </div>
                                                        <div class=" col-md-5">
                                                           <div class="mb-3">
                                                            <select class="select">
																<option>Select</option>
																<option>5</option>
																<option>7</option>
															</select>
                                                           </div>
                                                        </div>
                                                        <div class=" col-md-5">
                                                            <h6 class="mb-3">Days</h6>
                                                        </div>
                                                    </div>
													<div class="row align-items-center">
                                                        <div class=" col-md-3">
                                                            <div class="mb-3 d-flex">
                                                                <h6>Invoice Round Off</h6>
                                                            </div>
                                                        </div>
                                                        <div class=" col-md-5">
                                                           <div class="mb-3">
                                                            <select class="select">
																<option>Select</option>
																<option>RoundOff Up</option>
																<option>RoundOff Down</option>
															</select>
                                                           </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="mb-3 d-flex">
                                                                <h6>Show Company Details</h6>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-5">
                                                           <div class="mb-3">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault2">
                                                            </div>
                                                           </div>
                                                        </div>
                                                    </div>
                                                    <div class="row align-items-center">
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <h6>Invoice Terms</h6>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-9">
                                                            <div class="mb-3">                                                
                                                               <div class="summernote"></div> 
                                                            </div>
                                                        </div>
                                                    </div>
												</div>
											</div>
										</div>
										
									</div>
									
									<div class="d-flex align-items-center justify-content-end">
										<button type="button" class="btn btn-outline-light border me-3">Cancel</button>
										<button type="submit" class="btn btn-primary">Save</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
				<p class="mb-0">2014 - 2025 &copy; SmartHR.</p>
				<p>Designed &amp; Developed By <a href="javascript:void(0);" class="text-primary">Dreams</a></p>
			</div>
		</div>
		<!-- /Page Wrapper -->


        @endsection