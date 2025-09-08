<head>
    <meta charset="UTF-8">
    <title>Upload de Imagem com Estilo Azul</title>

    <!-- Bootstrap CSS + Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f0f8ff;
        }

        .upload-area {
            border: 2px dashed #0d6efd;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            border-radius: 10px;
            background-color: #eaf2fb;
            transition: background-color 0.3s;
            position: relative;
        }

        .upload-area.dragover {
            background-color: #d4e4ff;
        }

        .upload-area i {
            font-size: 48px;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .preview-img {
            max-width: 100%;
            height: auto;
            margin-top: 15px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
    </style>
</head>