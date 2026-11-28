<?php
// Redirect auth/login.blade.php ke login_petugas
// File ini harusnya tidak pernah dipanggil langsung karena
// route('login') sudah diarahkan ke login_petugas.blade.php
?>
{{-- Fallback: redirect ke halaman login petugas --}}
<script>window.location.replace('/login');</script>
<meta http-equiv="refresh" content="0;url=/login">
