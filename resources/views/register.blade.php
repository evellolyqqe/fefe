<!DOCTYPE html>
<html>
<head>
     <link rel="icon" href="{{ asset('foto/baobei.jpg') }}" type="image/png">

    <title>Register</title>

    <link rel="stylesheet" href="{{ asset('css/register.css') }}">

</head>
<body>

<!-- =============================Table================================ -->
  
        <center>
        <table>
            <tr>
                <th colspan="2"><h1>Login</h1></th>
            </tr>
            <form action="/registersave" method="post">
                @csrf
                <tr>
                    <td>Username: <br>
                        <input type="text" name="u">
                    </td>
                </tr>
                <tr>
                    <td>Password: <br>
                        <input type="password" name="p">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" value="Register" class="btn">
                    </td>
                </tr>
            </form>
        </table>

        <a href="/login" class="btn btn-outline">Already Have an Account?</a>
    </center>

</body>
</html>