<!DOCTYPE html>

<html
    lang="en"
    class="light-style layout-menu-fixed"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="../assets/"
    data-template="vertical-menu-template-free"
    >
    <head>
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
            />

        <title>Teacher Registration</title>

        <meta name="description" content="" />

        <!-- Favicon -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
        <link rel="icon" type="image/x-icon" href="{{url('public/assets/img/favicon/favicon.ico')}}" />

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
            rel="stylesheet"
            />

        <!-- Icons. Uncomment required icon fonts -->
        <link rel="stylesheet" href="{{url('public/assets/vendor/fonts/boxicons.css')}}" />

        <!-- Core CSS -->
        <link rel="stylesheet" href="{{url('public/assets/vendor/css/core.css')}}" class="template-customizer-core-css" />
        <link rel="stylesheet" href="{{url('public/assets/vendor/css/theme-default.css')}}" class="template-customizer-theme-css" />
        <link rel="stylesheet" href="{{url('public/assets/css/demo.css')}}" />

        <!-- Vendors CSS -->
        <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

        <!-- Page CSS -->

        <!-- Helpers -->
        <script src="../assets/vendor/js/helpers.js"></script>

        <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
        <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
        <script src="../assets/js/config.js"></script>
    </head>

    <body>
        <!-- Layout wrapper -->
        <div class="layout-wrapper layout-content-navbar">
            <div class="layout-container">
                <!-- Menu -->

                @include('includes.menu')
                <!-- / Menu -->

                <!-- Layout container -->
                <div class="layout-page">
                    <!-- Content wrapper -->
                    <div class="content-wrapper">
                        <!-- Content -->
                        <div class="card mb-4">
                            <h5 class="card-header">Enter Teacher Details</h5>
                            <div class="card-body">
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif

                                <form action="{{url('/teacherinsert')}}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" name="full_name" class="form-control" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" required />
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Phone Number</label>
                                            <input
                                                type="text"
                                                name="phone_number"
                                                class="form-control"
                                                pattern="\d{10}"
                                                maxlength="10"
                                                minlength="10"
                                                title="Please enter exactly 10 digits"
                                                required />


                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Gender</label>
                                            <select name="gender" class="form-select" required>
                                                <option value="">-- Select Gender --</option>
                                                <option>Male</option>
                                                <option>Female</option>
                                                <option>Other</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Date of Birth</label>
                                            <input type="date" name="date_of_birth" class="form-control" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Joining Date</label>
                                            <input type="date" name="joining_date" class="form-control" />
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Qualification</label>
                                            <input type="text" name="qualification" class="form-control" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Specialization</label>
                                            <input type="text" name="specialization" class="form-control" />
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Experience (Years)</label>
                                            <input type="number" name="experience_years" class="form-control" min="0" />
                                        </div>
                                        <div id="assignment-rows">
                                            <div class="row mb-3 assignment-row">
                                                <!-- Subjects -->
                                                <div class="col-md-3">
                                                    <label class="form-label">Subjects</label>
                                                    <select class="form-select" name="subject_ids[]" required>
                                                        <option value="">-- Select Subject --</option>
                                                        @foreach($subjects as $subject)
                                                        <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Class -->
                                                <div class="col-md-2">
                                                    <label class="form-label">Class</label>
                                                    <select name="class_ids[]" class="form-select" required>
                                                        <option value="">-- Select Class --</option>
                                                        @foreach($classes as $class)
                                                        <option value="{{ $class->id }}">{{ $class->class }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                 <div class="col-md-3">
                                                    <label class="form-label">Short Name</label>
                                                    <select name="shotname[]" class="form-select" >
                                                        <option value="">-- Select Short Name --</option>
                                                       @foreach($shortnames as $shortname)
                                                        <option value="{{ $shortname->id }}">{{ $shortname->shortname }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <!-- Section -->
                                                <div class="col-md-2">
                                                    <label class="form-label">Section</label>
                                                    <select name="sections[]" class="form-select" required>
                                                        <option value="">-- Select Section --</option>
                                                        @foreach(range('A', 'G') as $section)
                                                        <option value="{{ $section }}">{{ $section }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Add Row Button -->
                                        <div class="mb-3">
                                            <button type="button" class="btn btn-sm btn-success" id="add-assignment-row">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <!-- Add Row Button -->

                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea name="address" class="form-control" rows="3"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Submit
                                    </button>
                                    <a href="{{url('/teacherlist')}}" class="btn btn-dark">Show data</a>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- / Content -->
                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->
    <!-- jQuery (MUST be before Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 CSS + JS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Bootstrap 4 Theme for Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />

    <script>
$(document).ready(function () {
    $('#multiple-select-custom-field').select2({
        theme: 'bootstrap4',
        width: '100%',
        placeholder: $('#multiple-select-custom-field').data('placeholder'),
        closeOnSelect: false,
        tags: false
    });
});
    </script>
    <script>
        let rowIndex = 1;

        $('#add-assignment-row').on('click', function () {
            let newRow = $('.assignment-row:first').clone();

            // Update the subject_ids name with new index
            //newRow.find('select[name^="subject_ids"]').attr('name', `subject_ids[]`);

            // Clear selected values
            newRow.find('select').val('');

            // Add remove button only if it doesn’t exist
            if (newRow.find('.remove-row').length==0) {
                newRow.append(`
                 <div class="col-md-2 d-flex align-items-end">
                     <button type="button" class="btn btn-sm btn-danger remove-row">
                         <i class="fas fa-xmark"></i> 
                     </button>
                 </div>
             `);
            }

            $('#assignment-rows').append(newRow);
            
        });

        // Remove row if "Remove" is clicked and more than 1 row exists
        $(document).on('click', '.remove-row', function () {
            if ($('.assignment-row').length > 1) {
                $(this).closest('.assignment-row').remove();
            }
        });
    </script>
    <script>
        document.addEventListener('change', function (e) {
    if (e.target.matches('select[name="class_ids[]"]')) {
        const row = e.target.closest('.assignment-row');
        const classValue = parseInt(e.target.value);
        const shortnameSelect = row.querySelector('select[name="shotname[]"]');

        if (classValue >= 1 && classValue <= 10) {
            shortnameSelect.value = '';
            shortnameSelect.disabled = true;
        } else {
            shortnameSelect.disabled = false;
        }
    }
});
    </script>
</body>
</html>
