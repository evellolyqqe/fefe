@extends('layout')

@section('content')

<br>


<table class="table1">
    <tr>
        <th colspan="2" class="login-header"><h1>Login</h1></th>
    </tr>

    <form action="/aksi_login" method="post">
        @csrf

        <tr>
            <td class="texting">
                Username: <br>
                <input type="text" name="u" id="u">
            </td>
        </tr>

        <tr>
            <td class="texting">
                Password: <br>
                <input type="password" name="p" id="p">
            </td>
        </tr>

        <tr>
            <td>
                <button type="submit" class="btn">Login</button>
            </td>
        </tr>

        <tr>
            <td>
                <a href="/register" class="btn">Sign Up</a>
            </td>
        </tr>

    </form>
</table>



<div class="modal fade" id="s" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Info</h5></div>
            <div class="modal-body text-center">
                Please fill in username and password.
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div> 
    </div>
</div>


<div class="modal fade" id="wr" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Info</h5></div>
            <div class="modal-body text-center">
                Wrong username and/or password.
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



 @if (session('login_error'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('wr')).show();
    });
</script>
@endif

@endsection
