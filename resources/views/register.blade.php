<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiante</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }

        body {
            background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)), 
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .register-container {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 550px;
            overflow: hidden;
        }

        /* Encabezado Azul */
        .form-header {
            background-color: #00bdf2;
            padding: 26px 20px;
            text-align: center;
            color: #ffffff;
        }

        .form-header h2 {
            font-size: 16px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .form-header h1 {
            font-size: 24px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-body {
            padding: 30px 35px;
        }

        .sub-title-wrapper {
            text-align: center;
            margin-bottom: 25px;
        }

        .sub-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e3a8a;
            background-color: #e0f2fe;
            display: inline-block;
            padding: 8px 18px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .alert-success {
            background-color: #f0fdf4;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            border: 2px solid #bbf7d0;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
        }

        /* Grid de dos columnas */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .full-width {
            grid-column: span 2;
        }

        
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 13px 14px;
            border: 2px solid #1e293b;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s;
        }

        input::placeholder {
            color: #94a3b8;
            font-weight: 500;
        }

        input:focus, select:focus {
            border-color: #00bdf2;
        }

        /* Checkbox */
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            margin: 22px 0;
        }

        .checkbox-group input {
            margin-top: 2px;
            margin-right: 12px;
            width: 16px;
            height: 16px;
            border: 2px solid #1e293b;
            cursor: pointer;
        }

        .checkbox-group label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            line-height: 1.4;
            cursor: pointer;
        }

        /* Botón de Enviar Azul Oscuro */
        button {
            width: 100%;
            padding: 15px;
            background-color: #1d4ed8;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            letter-spacing: 0.5px;
        }

        button:hover {
            background-color: #1e40af;
        }

        button:active {
            transform: scale(0.99);
        }

        @media (max-width: 480px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .full-width {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="form-header">
        <h2>Miles de estudiantes</h2>
        <h1>Ya construyen su futuro</h1>
    </div>

    <div class="form-body">
        <div class="sub-title-wrapper">
            <div class="sub-title">Solicita Información Aquí</div>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf
            
            <div class="form-grid">
                <div class="form-group">
                    <input type="text" id="name" name="name" placeholder="Nombres" required>
                </div>

                <div class="form-group">
                    <input type="email" id="email" name="email" placeholder="Correo electrónico" required>
                </div>

                <div class="form-group">
                    <input type="password" id="password" name="password" placeholder="Contraseña" required>
                </div>

                <div class="form-group">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmar contraseña" required>
                </div>

                <div class="form-group full-width">
                    <select name="career_id" id="career_id" required>
                        <option value="" disabled selected>Selecciona la carrera de interés</option>
                        @foreach($careers as $career)
                            <option value="{{ $career->id }}">{{ $career->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" name="terms_accepted" id="terms_accepted" value="1" required>
                <label for="terms_accepted">Acepto las políticas de privacidad y condiciones de uso de datos institucionales</label>
            </div>

            <button type="submit">Enviar</button>
        </form>
    </div>
</div>

</body>
</html>