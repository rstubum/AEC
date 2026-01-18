<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login Google Firebase</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .login-container {
            margin-top: 100px;
            max-width: 400px;
        }
    </style>
</head>

<body class="bg-light">

    <?php $role = isset($role) ? $role : 'user'; ?>
    <div class="container login-container bg-white p-4 shadow-sm rounded">
        <h3 class="text-center mb-4">Login System</h3>

        <div class="d-grid gap-2">
            <button id="btn-google-login" class="btn btn-outline-danger">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" class="me-2">
                Login dengan Google
            </button>
        </div>

        <div id="loading-msg" class="text-center mt-3" style="display:none;">
            <div class="spinner-border spinner-border-sm text-primary"></div> Memproses...
        </div>
    </div>


    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-auth-compat.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const firebaseConfig = {
            apiKey: "AIzaSyAbESB-jpqmQCLLfn2dlQXmpQw982pf9As",
            authDomain: "assalafiyyah-center-event.firebaseapp.com",
            projectId: "assalafiyyah-center-event",
            storageBucket: "assalafiyyah-center-event.firebasestorage.app",
            messagingSenderId: "560793338674",
            appId: "1:560793338674:web:de18dc8931b64880e90d2b",
            measurementId: "G-LLDV33HNPY"
        };

        window.addEventListener('load', () => {
            firebase.initializeApp(firebaseConfig);
            const auth = firebase.auth();
            const btnLogin = document.getElementById('btn-google-login');
            const loadingMsg = document.getElementById('loading-msg');

        btnLogin.addEventListener('click', async () => {
            btnLogin.disabled = true;
            loadingMsg.style.display = 'block';

            const provider = new firebase.auth.GoogleAuthProvider();

            try {
                const result = await auth.signInWithPopup(provider);
                const user = result.user;
                if (!user) throw new Error('No user returned from Firebase');
                const idToken = await user.getIdToken();
                await sendTokenToBackend(idToken);
            } catch (err) {
                console.error(err);
                Swal.fire('Error', err.message || 'Login canceled', 'error');
                btnLogin.disabled = false;
                loadingMsg.style.display = 'none';
            }
        });

        async function sendTokenToBackend(idToken) {
            const formData = new FormData();
            formData.append('idToken', idToken);
            formData.append('role', '<?php echo $role; ?>');
            formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');

            try {
                const response = await fetch("<?php echo site_url('auth/verify_google_login'); ?>", {
                    method: "POST",
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                if (!response.ok) {
                    const text = await response.text();
                    throw new Error(text || 'Server error');
                }

                // Read response text first because some servers return JSON with incorrect content-type
                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    throw new Error(text || 'Invalid response from server');
                }

                if (data.status === 'success') {
                    Swal.fire({
                        title: 'Login Berhasil!',
                        text: 'Selamat datang, ' + data.name,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire('Gagal!', data.message, 'error');
                    btnLogin.disabled = false;
                    loadingMsg.style.display = 'none';
                }
            } catch (err) {
                console.error('Error:', err);
                Swal.fire('Error!', 'Terjadi kesalahan komunikasi dengan server.', 'error');
                btnLogin.disabled = false;
                loadingMsg.style.display = 'none';
            }
        }

        });
    </script>

</body>

</html>