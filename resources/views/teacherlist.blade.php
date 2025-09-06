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

        <title>Teacher List</title>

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
                        <div class="card">
                            <h5 class="card-header">Teacher List</h5>
                            <div class="card-body">
                                <div class="table-responsive text-nowrap">

                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th><a href="teacheradd" target="_blank" class="btn btn-success ">Add New</a></th>
                                                <th>Id</th>
                                                <th>Teacher Name</th>
                                                <th>Subjects</th>
                                                <th>Qualification</th>
                                                <th>specialization</th>
                                                <th>Email</th>
                                                <th>Phone No</th>
                                                <th>Gender</th>
                                                <th>Dob</th>
                                                <th>Joined Date</th>
                                                <th>Experience</th>
                                                <th>Address</th>


                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($result as $r)
                                            <tr>
                                                <td>
                                                    <a href="{{url('/teacheredit/'.$r->id)}}"><i class="fa fa-pencil" aria-hidden="true"></i> |</a>
                                                    <a href="{{url('/teacherdelete/'.$r->id)}}" onclick="return confirm('Are you sure to delete')"><i class="fa fa-trash" aria-hidden="true"></i>
                                                    </a>

                                                </td>
                                                <td>{{$r->id}}</td>
                                                <td>{{$r->name}}</td>
                                                <td><?php
                                                    $subjects = explode(',', $r->subjects);
                                                    echo '<ol>';
                                                    foreach ($subjects as $subject) {
                                                        echo '<li>' . $subject . '</li>';
                                                    }
                                                    echo '</ol>';
                                                    ?></td>
                                                <td>{{$r->qualification}}</td>
                                                <td>{{$r->specialization}}</td>
                                                <td>{{$r->email}}</td>
                                                <td>{{$r->phone}}</td>
                                                <td>{{$r->gender}}</td>
                                                <td>{{$r->dob}}</td>
                                                <td>{{$r->joindate}}</td>
                                                <td>{{$r->experience}}</td>
                                                <td>{{$r->address}}</td>



                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
</body>
</html>
