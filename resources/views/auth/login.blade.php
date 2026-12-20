
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso | CLAN OF GAMERS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #09090f;
            color: white;
            font-family: Arial, sans-serif;
        }

        .login-box {
            width: 380px;
            max-width: 92%;
            padding: 35px;
            background: #171720;
            border: 1px solid #30303b;
            border-radius: 15px;
        }

        h1 {
            text-align: center;
            color: #00ffcc;
            font-size: 27px;
        }

        p {
            text-align: center;
            color: #999;
        }

        label {
            display: block;
            margin: 20px 0 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border-radius: 7px;
            border: 1px solid #383844;
            background: #101018;
            color: white;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #00ffcc;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .error {
            color: #ff5555;
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h1>CLAN OF GAMERS</h1>
    <p>Sistema de gestión gaming</p>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <label>Nombre de usuario</label>
        <input
            type="text"
            name="username"
            value="{{ old('username') }}"
            placeholder="Ingresa tu usuario"
            required
            autofocus
        >

        <label>Contraseña</label>
        <input
            type="password"
            name="password"
            placeholder="Ingresa tu contraseña"
            required
        >

        <button type="submit">
            INICIAR SESIÓN
        </button>
    </form>

</div>

</body>
</html>
