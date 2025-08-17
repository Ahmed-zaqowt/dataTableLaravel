<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>


<script>
    // add user | add admin // add cat // ,,,,,,,,,,,

 $(document).on('submit', '.addForm', function(event) {
            event.preventDefault();
            var data = new FormData(this);
            let url = $(this).attr('action');
            let method = $(this).attr('method');

            $('input').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            $.ajax({
                type: method,
                cache: false,
                contentType: false,
                processData: false,
                url: url,
                data: data,

                success: function(result) {
                    $("#addModal").modal('hide');
                    $('#addForm').trigger("reset");
                    table.draw()
                },
                error: function(data) {
                    if (data.status === 422) {
                        var response = data.responseJSON;
                        $.each(response.errors, function(key, value) {
                            var str = (key.split("."));
                            if (str[1] === '0') {
                                key = str[0] + '[]';
                            }
                            $('[name="' + key + '"], [name="' + key + '[]"]').addClass(
                                'is-invalid');
                            $('[name="' + key + '"], [name="' + key + '[]"]').closest(
                                '.form-group').find('.invalid-feedback').html(value[0]);
                        });
                    } else {
                        console.log('ahmed');
                    }
                }
            });
        });

          $('#updateForm').on('submit', function(event) {

            event.preventDefault();
            var data = new FormData(this);
            let url = $(this).attr('action');
            let method = $(this).attr('method');

            $('input').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            $.ajax({
                type: method,
                cache: false,
                contentType: false,
                processData: false,
                url: url,
                data: data,

                success: function(result) {
                    $("#updateModal").modal('hide');
                    $('#updateForm').trigger("reset");
                    table.draw()
                },
                error: function(data) {
                    if (data.status === 422) {
                        var response = data.responseJSON;
                        $.each(response.errors, function(key, value) {
                            var str = (key.split("."));
                            if (str[1] === '0') {
                                key = str[0] + '[]';
                            }
                            $('[name="' + key + '"], [name="' + key + '[]"]').addClass(
                                'is-invalid');
                            $('[name="' + key + '"], [name="' + key + '[]"]').closest(
                                '.form-group').find('.invalid-feedback').html(value[0]);
                        });
                    } else {
                        console.log('ahmed');
                    }
                }
            });
        })


        $(document).ready(function() {
            $(document).on('click', '.delete_btn', function(event) {
                event.preventDefault();
                var button = $(this)
                var id = button.data('id');
                var url = button.data('url');

                swal({
                    title: "هل أنت متأكد؟",
                    text: "هل ترغب حقاً في حذف هذا العنصر؟",
                    icon: "warning",
                    buttons: {
                        cancel: {
                            text: "إلغاء",
                            value: false,
                            visible: true,
                            className: "custom-cancel-btn",
                            closeModal: true,
                        },
                        confirm: {
                            text: " احذف",
                            value: true,
                            visible: true,
                            className: "custom-confirm-btn",
                            closeModal: true,
                        }
                    },
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        var url = button.data('url');
                        $.ajax({
                            url: url,
                            method: "POST",
                            data: {
                                id: id,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(res) {
                                table.draw();
                            }
                        });
                    } else {
                        toastr.error('تم إلغاء عملية الحذف');
                    }
                });



            });
        });
</script>
</body>
</html>
