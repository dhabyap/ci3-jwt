<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="card">
            <h2 class="text-center">LOGIN PAGE</h2>
            <div class="card-body">
                <form id="loginForm">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password">
                    </div>
                    <button type="submit" id="loginBtn" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

    <script>
        var base_url = '<?= base_url() ?>'
        $(document).ready(function () {
            const $loginForm = $('#loginForm');
            const $usernameInput = $('#username');
            const $passwordInput = $('#password');
            const $loginBtn = $('#loginBtn');

            $loginForm.on('submit', function (e) {
                e.preventDefault();

                const username = $usernameInput.val();
                const password = $passwordInput.val();

                $.ajax({
                    url: base_url + 'auth/submit',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        username: username,
                        password: password
                    },
                    success: function (res) {
                        if (res.success) {
                            alert(res.message);
                            setTimeout(() => {
                                window.location.href = base_url + 'home';
                            }, 1500);
                        } else {
                            alert(res.message);
                        }
                    },
                    error: function () {
                        alert('Terjadi kesalahan, coba lagi nanti.');
                    }
                });
            });
        });
    </script>

</body>

</html>