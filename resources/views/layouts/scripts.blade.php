<!-- BEGIN: Vendor JS-->
<script>
    let assetsUrl = '{{ asset('app-assets/data') }}';
</script>

<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/i18n/i18n.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<script src="{{ asset('assets/js/afindo.js') }}"></script>

<!-- END: Theme JS-->
<script>
    function validateField(selector, message) {
        var field = $(selector);
        if (!field.val() || field.val().trim() === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Validasi',
                text: message,
                confirmButtonText: 'OK'
            });
            field.focus();
            return false;
        }
        return true;
    }

    function showConfirm(title, text) {
        return Swal.fire({
            title: title,
            text: text,
            type: 'warning',
            allowOutsideClick: false,
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        })
    }

    function showSwal(icon, title, text) {
        return Swal.fire({
            type: icon,
            title: title,
            text: text
        })
    }

    function post_response(url, data, callback) {
        $.ajax({
            type: "POST",
            url: url,
            data: data,
            dataType: "json",
            processData: false,
            contentType: false,
            cache: false,
            success: function(response) {
                callback(response)
            },
            error: function(xhr, status, error) {
                // console.log(xhr, status, error);
                {{-- @if (app()->isLocal())
                    console.log(xhr.responseJSON);
                @else --}}
                response_message = xhr.responseJSON.message || 'Gagal melakukan request!';
                showSwal('error', 'Gagal!', response_message);
                $('.loading.show').removeClass('show');
                {{-- @endif --}}
            }
        });
    }

    function get_response(url, data, callback) {
        $.ajax({
            type: "GET",
            url: url,
            data: data,
            dataType: "json",
            success: function(response) {
                callback(response)
            },
            error: function(xhr, status, error) {
                // console.log(xhr, status, error);
                @if (app()->isLocal())
                    console.log(xhr.responseJSON);
                @else
                    response_message = xhr.responseJSON.message || 'Gagal melakukan request!';
                    showSwal('error', 'Gagal!', response_message);
                @endif
            }
        });
    }
</script>
