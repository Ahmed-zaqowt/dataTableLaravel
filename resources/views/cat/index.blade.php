<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة المستخدمين</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('datatable_custom/css/vendor/dataTables.bootstrap5.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('datatable_custom/css/vendor/responsive.bootstrap5.css') }}" rel="stylesheet" type="text/css" />
</head>

<body dir="rtl">
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" style="color: " id="exampleModalLabel">اضافة منتج جديد </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{  route('admin.user.store') }}" class="addForm" id="addForm">
                        <div class="mb-2 form-group">
                            @csrf
                            <label class="form-label">@lang('  الاسم الكامل للمستخدم  ')</label>
                            <input placeholder="@lang('الاسم الكامل للمستخدم ')" name="fullname" class="form-control" type="text">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-2 form-group">
                            <label class="form-label">@lang('البريد الالكتروني')</label>
                            <input id="email" placeholder="@lang('البريد الالكتروني ')" name="email" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="modal-footer d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">@lang('اغلاق')</button>
                            <button type="submit" style="background-color: #7212df"
                                class="btn text-white">@lang('حفظ')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>




    <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">تعديل المنتج </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="updateForm" id="updateForm" enctype="multipart/form-data"
                        action="{{ route('admin.user.update') }}" method="POST">
                        @csrf

                        <input type="hidden" name="id" id="id" class="form-control">

                        <div class="mb-2 form-group">
                            <label class="form-label">@lang('اسم  ')</label>
                            <input id="edit_name"  name="name" class="form-control"
                                type="text">
                            <div class="invalid-feedback"></div>
                        </div>


                        <div class="mb-2 form-group">
                            <label class="form-label">@lang('الايميل   ')</label>
                            <input id="edit_email" name="email" class="form-control"
                                type="text">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="modal-footer d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">@lang('اغلاق')</button>
                            <button type="submit" style="background-color: #7212df"
                                class="btn text-white">@lang('تعديل')</button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
    <div class="container my-5">
        <h2 class="mb-4">المستخدمين</h2>

        <!-- زر إضافة مستخدم -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
            إضافة مستخدم
        </button>

        <!-- جدول المستخدمين -->
        <table id="datatable" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>الاسم</th>
                    <th>الايميل</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('datatable_custom/js/vendor/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('datatable_custom/js/vendor/dataTables.bootstrap5.js') }}"></script>
    <script src="{{ asset('datatable_custom/js/vendor/dataTables.responsive.min.js') }}"></script>

    <script>
        // تعريف الداتا تيبل على التصميم
        var table = $('#datatable').DataTable({
            // لها علاقة بجلب البيانات
            processing: true,
            serverSide: true,

            // بعطيه رابط القت داتا على اساس يجيب البيانات منها
            ajax: {
                url: "{{ route('admin.user.getdata') }}",
            },
            // مطابقة تماما للي موجودة بالتيبل
            columns: [{
                    data: "editname",
                    orderable: true,
                    searchable: true,
                },
                {
                    data: "email",
                    orderable: false,
                    searchable: false,
                },

                {
                    data: "action",
                    orderable: false,
                    searchable: false,
                },
            ],

            language: {
                url: "{{ asset('datatable_custom/i18n/ar.json') }}",
            }
        });
            $(document).ready(function() {
                $(document).on('click', '.update_btn', function(event) {
                    event.preventDefault();
                    var button = $(this)
                    var id = button.data('id');
                    var name = button.data('name');
                    var email = button.data('email');
                    $('#id').val(id);
                    $('#edit_name').val(name);
                    $('#edit_email').val(email);
                });
            });
    </script>
</body>

</html>
