<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Achat de medicament | Yerodabi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Dreams Technologies">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ URL::asset('') }}assets/img/favicon.png">

    <!-- Apple Icon -->
    <link rel="apple-touch-icon" href="{{ URL::asset('') }}assets/img/apple-icon.png">

    <!-- Theme Config Js -->
    <script src="{{ URL::asset('') }}assets/js/theme-script.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/css/bootstrap.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Font Awosome Icon CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/fontawesome/css/all.min.css">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/select2/css/select2.min.css">

    <!-- Daterangepikcer CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/daterangepicker/daterangepicker.css">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/css/bootstrap-datetimepicker.min.css">

    <!-- Simplebar CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/plugins/simplebar/simplebar.min.css">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/css/dataTables.bootstrap5.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ URL::asset('') }}assets/css/style.css" id="app-style">

    <style>
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            border-bottom: none;
            padding-bottom: 0;
        }

        .modal-title {
            font-weight: 700;
            font-size: 1.2rem;
        }

        .service-summary {
            background: #f3f4f6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .service-summary h6 {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .service-summary p {
            font-size: 0.9rem;
            color: #6b7280;
        }

        .price-label {
            color: #2563eb;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .payment-method label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
        }

        .payment-method input[type="radio"] {
            accent-color: #2563eb;
            transform: scale(1.2);
        }

        .payment-method label:hover {
            background-color: #f9fafb;
        }

        .btn-pay {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-pay:hover {
            background-color: #1d4ed8;
        }

        .ssl-note {
            font-size: 0.85rem;
            color: #6b7280;
            text-align: center;
            margin-top: 10px;
        }
    </style>

</head>

<body>

    <!-- Begin Wrapper -->
    <div class="main-wrapper">

        @include('admin.layouts.header')

        @include('doctor.layouts.menu-doctor')

        <div class="page-wrapper">

            <!-- Start Content -->
            <div class="content">

                <!-- Start Page Header -->
                <div
                    class="d-flex align-items-sm-center flex-sm-row flex-column gap-2 pb-3 mb-3 border-1 border-bottom">
                    <div class="flex-grow-1">
                        <h4 class="fw-bold mb-0"> Achat Médicaments </h4>
                    </div>
                    <div class="text-end d-flex">
                        <!-- dropdown-->
                        <div class="dropdown me-1">
                            <a href="javascript:void(0);"
                                class="btn btn-md fs-14 fw-normal border bg-white rounded text-dark d-inline-flex align-items-center"
                                data-bs-toggle="dropdown">
                                Exporter<i class="ti ti-chevron-down ms-2"></i>
                            </a>
                            <ul class="dropdown-menu p-2">
                                <li>
                                    <a class="dropdown-item" href="patient-appointments.html#">Telecharger en PDF</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="patient-appointments.html#">Telecharger en Excel</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- End Page Header -->

                <!--  Start Filter -->
                <div class=" d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="search-set mb-3">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <div class="table-search d-flex align-items-center mb-0">
                                    <div class="search-input">
                                        <a href="javascript:void(0);" class="btn-searchset"></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex right-content align-items-center flex-wrap mb-3">
                            <div class="input-icon-start position-relative">
                                <span class="input-icon-addon text-dark">
                                    <i class="ti ti-calendar-event"></i>
                                </span>
                                <input type="text" class="form-control form-control-sm bookingrange">
                            </div>
                        </div>
                    </div>
                </div>
                <!--  End Filter -->

                <!--  Start Table -->
                <div class="table-responsive" style="overflow-x:auto;">
                    <table class="table table-striped table-bordered nowrap w-100 datatable">
                        <thead class="thead-light">
                            <tr>
                                <th class="no-sort">
                                    Date de livraison
                                </th>
                                <th>Patient</th>
                                <th>Adresse livraison</th>
                                <th>Prix</th>
                                <th>Mode de paiement</th>
                                <th>Statut</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>30 Apr 2025</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ url('patients-doctor-details') }}" class="avatar avatar-md me-2">
                                            <img src="{{ URL::asset('') }}assets/img/doctors/doctor-01.jpg"
                                                alt="product" class="rounded-circle">
                                        </a>
                                        <a href="{{ url('patients-doctor-details') }}"
                                            class="text-dark fw-semibold">
                                        {!! wordwrap(e("Yapi n'guessan kouassi theodore"), 20, '<br>') !!}</a>
                                    </div>
                                </td>
                                <td>
                                    In-person
                                </td>
                                <td>
                                    <p>Ordonnance : </p>
                                    <p>Livraison : </p>
                                </td>
                                <td>
                                    Wave
                                </td>
                                <td>
                                    <span
                                        class="badge badge-soft-primary rounded text-primary fw-medium fs-13">Valider</span>
                                    <span
                                        class="badge badge-soft-secondary rounded text-secondary fw-medium fs-13">Payer</span>
                                    <span class="badge badge-soft-warning rounded text-warning fw-medium fs-13">En
                                        attente de livraison</span>
                                    <span class="badge badge-soft-danger rounded text-danger fw-medium fs-13">Non
                                        disponible</span>
                                    <span
                                        class="badge badge-soft-success rounded text-success fw-medium fs-13">Livrer</span>
                                </td>
                                {{--  si nondisponible bouton delete, si valider bouton payer et detail, si payer et livrer bouton details, --}}
                                <td class="action-item">
                                    <button class="btn btn-icon btn-secondary" data-bs-toggle="modal"
                                        data-bs-target="#view_details">
                                        <i class="ti ti-eye"></i>
                                    </button>
                                    <button class="btn btn-icon btn-info" data-bs-toggle="modal"
                                        data-bs-target="#edit_appointment">
                                        <i class="ti ti-send"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!--  End Table -->

            </div>
            <!-- End Content -->

            @include('admin.layouts.footer')

        </div>

    </div>
    <!-- End Wrapper -->

    <div id="new_appointment" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="standard-modalLabel" aria-hidden="true">
        <div class="modal-dialog" style="text-align: left;">
            <form action="#" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="standard-modalLabel">Achat Médicaments</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted mb-3">Finalisez votre réservation pour <strong>Achat Médicaments</strong>
                        </p>

                        <div class="service-summary d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Achat Médicaments</h6>
                                <p>Commande et livraison de médicaments</p>
                            </div>
                            <div class="text-end">
                                <span class="price-label">Sur devis</span>
                                <p class="text-muted small mb-0">Livraison 3–5j</p>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Ordonnance</label>
                                <input type="file" class="form-control" placeholder="Jean Dupont">
                            </div>
                        </div>
                        <hr>
                        <strong>Ou</strong>
                        <hr>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Nom du médicament</label>
                                <input type="text" class="form-control" placeholder="Paracétamol, Ibuprofène...">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Adresse de livraison</label>
                                <input type="text" class="form-control"
                                    placeholder="123 Rue de Paris, 75000 Paris">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <div>
                                    <label class="form-label mb-1 text-dark fs-14 fw-medium">Rajout</label>
                                    <textarea rows="4" class="form-control rounded"> </textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class=" d-flex justify-content-between align-items-center gap-2"
                            style="padding-left: 20px; padding-right: 20px;">
                            <a data-bs-dismiss="modal" href="javascript:void(0);"
                                class="btn btn-light btm-md">Annuler</a>
                            <button type="submit" class="btn btn-primary btm-md">Demander un devis</button>
                        </div>
                    </div>
                    <br>
                </div>
            </form>
        </div>
    </div>

    <div id="view_details" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="standard-modalLabel"
        aria-hidden="true">
        <div class="modal-dialog" style="text-align: left;">
            <form action="#" method="post">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="standard-modalLabel">Achat Médicaments</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h6 class="bg-light py-2 px-3 text-dark fw-bold"> Paiement </h6>
                        <div class="service-summary d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Achat Médicaments</h6>
                                <p>Mobile Money - Wave</p>
                            </div>
                            <div class="text-end">
                                <span class="price-label">120€</span>
                                <p class="text-muted small mb-0">TTC</p>
                            </div>
                        </div>
                        <h6 class="bg-light py-2 px-3 text-dark fw-bold"> Patient </h6>

                        <div
                            class="d-flex align-items-center justify-content-between flex-wrap gap-2 bg-light p-3 rounded my-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar avatar-lg">
                                    <img src="{{ URL::asset('') }}assets/img/doctors/doctor-01.jpg" alt="doctor-01"
                                        class="img-fluid img1 rounded-circle">
                                </div>
                                <h6 class="fs-14 fw-semibold m-0"> Dr. Emily Carter </h6>
                            </div>
                        </div>

                        <h6 class="bg-light py-2 px-3 text-dark fw-bold"> Détails </h6>
                        <div class="">
                            <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between">
                                Ordonnance
                                <span class="text-body fw-normal"> Nom des medicaments si non le fichier </span>
                            </p>
                            <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between">
                                Adresse de livraison <span class="text-body fw-normal"> 09:00 AM - 11:00 AM </span>
                            </p>
                            <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between">
                                Date de livraison
                                <span class="text-body fw-normal"> Consultation en ligne </span>
                            </p>
                            <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between">
                                Rajout
                                <span class="text-body fw-normal"> Consultation en ligne </span>
                            </p>
                            <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between">
                                Statut
                                <span class="fw-medium badge badge-soft-success rounded text-success"> Livrer
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="">
                        <div class=" d-flex justify-content-between align-items-center gap-2"
                            style="padding-left: 20px; padding-right: 20px;">
                            <a data-bs-dismiss="modal" href="javascript:void(0);"
                                class="btn btn-light btm-md">Compris</a>
                        </div>
                    </div>
                    <br>
                </div>
            </form>
        </div>
    </div>

    <div id="edit_appointment" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="standard-modalLabel" aria-hidden="true">
        <div class="modal-dialog" style="text-align: left;">
            <form action="#" method="post">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="standard-modalLabel">Achat Médicaments</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Prix</label>
                                <input type="number" class="form-control" placeholder="">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <div>
                                    <label class="form-label mb-1 text-dark fs-14 fw-medium">Autres infos</label>
                                    <textarea rows="4" class="form-control rounded"> </textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class=" d-flex justify-content-between align-items-center gap-2"
                            style="padding-left: 20px; padding-right: 20px;">
                            <a data-bs-dismiss="modal" href="javascript:void(0);"
                                class="btn btn-light btm-md">Annuler</a>
                            <button type="submit" class="btn btn-primary btm-md">Envoyer</button>
                        </div>
                    </div>
                    <br>
                </div>
            </form>
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ URL::asset('') }}assets/js/jquery-3.7.1.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ URL::asset('') }}assets/js/bootstrap.bundle.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <!-- Simplebar JS -->
    <script src="{{ URL::asset('') }}assets/plugins/simplebar/simplebar.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <!-- Select2 JS -->
    <script src="{{ URL::asset('') }}assets/plugins/select2/js/select2.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <!-- Daterangepikcer JS -->
    <script src="{{ URL::asset('') }}assets/js/moment.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>
    <script src="{{ URL::asset('') }}assets/plugins/daterangepicker/daterangepicker.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <!-- Datetimepicker JS -->
    <script src="{{ URL::asset('') }}assets/js/moment.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>
    <script src="{{ URL::asset('') }}assets/js/bootstrap-datetimepicker.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <!-- Datatable JS -->
    <script src="{{ URL::asset('') }}assets/js/jquery.dataTables.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>
    <script src="{{ URL::asset('') }}assets/js/dataTables.bootstrap5.min.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <!-- Main JS -->
    <script src="{{ URL::asset('') }}assets/js/script.js" type="30f5a804e03b2041212a3fd9-text/javascript"></script>

    <script src="{{ URL::asset('') }}assets/rocket-loader.min.js" data-cf-settings="30f5a804e03b2041212a3fd9-|49" defer>
    </script>
</body>

</html>
