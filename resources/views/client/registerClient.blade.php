@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layouts/adminLayout')
@section('title', 'admin')

@section('content')
<div class="">
    <!-- Header with Tabs -->
    <div class="w-full">
        <div class="">
            <div class="grid spacing-y-2 align-items-center">
                <div><h4 class="">Company Details / General</h4></div>
                
                <!-- <div class="flex py-3 justify-start  w-full gap-2" id="pills-tab" role="tablist">
                    <button class="rounded p-1 px-2 bg-[#0667c8] text-white nav-link active" id="general-tab" role="tab" data-bs-toggle="pill" data-bs-target="#general" type="button" >General</button>
                    <button class="rounded p-1 px-2 bg-[#0667c8] text-white nav-link active nav-link" id="year-end-tab" data-bs-toggle="pill" data-bs-target="#year-end" type="button" role="tab">Year End Management</button>
                    <button class="rounded p-1 px-2 bg-[#0667c8] text-white nav-link active nav-link" id="mbrs-tab" data-bs-toggle="pill" data-bs-target="#mbrs" type="button" role="tab">Mbrs</button>
                </div> -->
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: COMPANY INFO -->
        <div class="lg:px-10">
            <div class="card h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0 fw-bold text-dark">COMPANY INFO</h5>
                </div>
                <div class="card-body">
                    <!-- CORPORATE INFO Section -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bx bx-buildings me-2 text-primary" style="font-size: 1.2rem;"></i>
                            <h6 class="mb-0 fw-bold text-dark">CORPORATE INFO</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_name" class="form-label fw-medium">Company Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="company_name" value="Custech Company">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="former_name" class="form-label fw-medium">Former Name</label>
                                <input type="text" class="form-control" id="former_name" value="DEF sdn.bhd">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_reg_no" class="form-label fw-medium">Company Registration No. <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="company_reg_no" value="A1234567890">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="former_reg_no" class="form-label fw-medium">Former Registration No.</label>
                                <input type="text" class="form-control" id="former_reg_no" value="BA100000">
                            </div>
                        </div>
                    </div>

                    <!-- ADDRESS INFO Section -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bx bx-home me-2 text-primary" style="font-size: 1.2rem;"></i>
                            <h6 class="mb-0 fw-bold text-dark">ADDRESS INFO</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="address_line1" class="form-label fw-medium">Address Line 1 <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="address_line1" value="123 Dummy St">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="address_line2" class="form-label fw-medium">Address Line 2</label>
                                <input type="text" class="form-control" id="address_line2" value="Apt 4B">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="zip" class="form-label fw-medium">Zip <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="zip" value="12345">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="city" class="form-label fw-medium">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="city" value="Dummytown">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="state" class="form-label fw-medium">State <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="state" value="Dummyprovince">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="country" class="form-label fw-medium">Country <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="country" value="Dummyland">
                            </div>
                        </div>
                    </div>

                    <!-- CONTACT INFO Section -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bx bx-phone me-2 text-primary" style="font-size: 1.2rem;"></i>
                            <h6 class="mb-0 fw-bold text-dark">CONTACT INFO</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="contact_person" class="form-label fw-medium">Contact Person</label>
                                <input type="text" class="form-control" id="contact_person" value="ABC sdn.bhd">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="mobile_phone" class="form-label fw-medium">Mobile Phone</label>
                                <div class="input-group">
                                    <select class="form-select" style="max-width: 100px;">
                                        <option value="+60" selected>+60</option>
                                        <option value="+1">+1</option>
                                        <option value="+44">+44</option>
                                    </select>
                                    <input type="text" class="form-control" id="mobile_phone" value="1234567890">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="business_email" class="form-label fw-medium">Business E-mail</label>
                                <input type="email" class="form-control" id="business_email" value="example@domain.com">
                            </div>
                        </div>
                    </div>

                    <!-- INDUSTRY DETAILS Section -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bx bx-cog me-2 text-primary" style="font-size: 1.2rem;"></i>
                            <h6 class="mb-0 fw-bold text-dark">INDUSTRY DETAILS</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="industry_sector" class="form-label fw-medium">INDUSTRY SECTOR</label>
                                <select class="form-select" id="industry_sector">
                                    <option value="">Select Industry Sector</option>
                                    <option value="technology">Technology</option>
                                    <option value="manufacturing">Manufacturing</option>
                                    <option value="finance">Finance</option>
                                    <option value="healthcare">Healthcare</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="industry_code" class="form-label fw-medium">INDUSTRY CODE</label>
                                <input type="text" class="form-control" id="industry_code" placeholder="Search by code or description...">
                            </div>
                        </div>
                    </div>

                    <!-- Update Button -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-primary px-4">
                            Update
                        </button>
                    </div>
                </div>
            </div>
        </div>

       
    </div>
</div>

<style>
.card {
    border: 1px solid #e7e7e7;
    box-shadow: none;
    border-radius: 8px;
}

.card-header {
    background-color: white;
    border-bottom: 1px solid #e7e7e7;
    padding: 1.5rem 1.5rem 0 1.5rem;
}

.card-body {
    padding: 1.5rem;
}

.text-primary {
    color: #696cff !important;
}

.form-label {
    color: #5f6d7e;
    font-size: 0.875rem;
}

.form-control, .form-select {
    border: 1px solid #d9d9d9;
    border-radius: 6px;
    padding: 0.75rem;
    font-size: 0.875rem;
}

.form-control:focus, .form-select:focus {
    border-color: #696cff;
    box-shadow: 0 0 0 0.2rem rgba(105, 108, 255, 0.25);
}

.btn-primary {
    background-color: #696cff;
    border-color: #696cff;
    border-radius: 6px;
    font-weight: 500;
    padding: 0.75rem 1.5rem;
}

.btn-primary:hover {
    background-color: #5f5cf1;
    border-color: #5f5cf1;
}

.form-check-input:checked {
    background-color: #696cff;
    border-color: #696cff;
}

.form-check-input:focus {
    border-color: #696cff;
    box-shadow: 0 0 0 0.2rem rgba(105, 108, 255, 0.25);
}

.nav-pills .nav-link {
    color: #5f6d7e;
    border-radius: 6px;
    padding: 0.5rem 1rem;
    margin-left: 0.5rem;
}

.nav-pills .nav-link.active {
    background-color: #696cff;
    color: white;
}

.nav-pills .nav-link:hover {
    color: #696cff;
}

.form-switch .form-check-input {
    width: 3rem;
    height: 1.5rem;
}

.form-switch .form-check-input:checked {
    background-color: #696cff;
    border-color: #696cff;
}

.form-switch .form-check-input:not(:checked) {
    background-color: #e7e7e7;
    border-color: #d9d9d9;
}
</style>
@endsection
