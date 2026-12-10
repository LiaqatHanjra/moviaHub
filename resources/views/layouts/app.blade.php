<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title', 'Watch TV Shows Online, Watch Movies Online')</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Watch movies & TV shows online or stream right to your smart TV, game console, PC, Mac, mobile, tablet and more.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap"
        rel="stylesheet">
    <!--[ Favicon]-->
    <link rel="icon" type="image/x-icon" href="{{ asset('backend/assets/images/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/assets/images/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('backend/assets/images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('backend/assets/images/favicon.png') }}">
    <link href="{{ asset('backend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}">


    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/flatpickr.min.css') }}">
    <!--[ Template main css file ]-->
    <link href="{{ asset('backend/assets/css/select2.min.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/movielover-admin.css') }}">
</head>

<body data-bvite="theme-CeruleanBlue" data-bs-theme="dark" class="layout-border svgstroke-a layout-default movielover-admin">
    <main class="container-fluid px-0" style="min-height: 100vh">
        @include('layouts.sidebar')
        @include('layouts.header')
        <div class="ps-md-4 pe-md-3 px-2 py-3 page-body">
            @yield('content')
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('backend/assets/bundles/libscripts.bundle.js') }}"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('backend/assets/bundles/select2.bundle.js') }}"></script>
    <script src="{{ asset('backend/assets/bundles/flatpickr.bundle.js') }}"></script>
    <script src="{{ asset('backend/assets/js/main.js') }}"></script>

    @yield('scripts')
    <script>
        window.submitFormAndReset = async function (form) {
            const button = form.querySelector('button[type="submit"]');
            const originalText = button ? button.innerHTML : '';
            if (button) {
                button.disabled = true;
                button.innerHTML = 'Processing...';
            }

            let notice = form.querySelector('.save-form-notice');
            if (!notice) {
                notice = document.createElement('div');
                notice.className = 'save-form-notice alert mt-3';
                notice.setAttribute('role', 'status');
                form.insertBefore(notice, form.firstChild);
            }
            notice.className = 'save-form-notice alert mt-3';
            notice.textContent = '';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });
                const data = await response.json().catch(function () { return {}; });
                if (!response.ok) {
                    const errors = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                    notice.classList.add('alert-danger');
                    notice.textContent = errors || data.message || 'Unable to save. Please check the form.';
                    return;
                }

                clearSavedForm(form);
                notice.classList.add('alert-success');
                notice.textContent = data.message || 'Saved successfully.';
            } catch (error) {
                notice.classList.add('alert-danger');
                notice.textContent = 'Unable to save. Please try again.';
            } finally {
                if (button) {
                    button.disabled = false;
                    button.innerHTML = originalText;
                }
            }
        };

        function clearSavedForm(form) {
            const keep = ['_token', '_method', 'entertainment_id', 'tvshow_id'];
            form.querySelectorAll('input, textarea, select').forEach(function (field) {
                if (keep.indexOf(field.name) !== -1) {
                    return;
                }
                if (field.type === 'checkbox' || field.type === 'radio') {
                    field.checked = field.defaultChecked;
                    return;
                }
                if (field.type === 'file') {
                    field.value = '';
                    return;
                }
                field.value = '';
            });
            form.querySelectorAll('img[id$="_preview"]').forEach(function (img) {
                img.removeAttribute('src');
                img.style.display = 'none';
            });
            form.querySelectorAll('[id$="_placeholder"]').forEach(function (placeholder) {
                placeholder.style.display = '';
            });
            if (window.jQuery) {
                window.jQuery(form).find('select.select2').val(null).trigger('change');
            }
        }
    </script>
</body>

</html>
