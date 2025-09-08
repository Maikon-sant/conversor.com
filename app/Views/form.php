<!DOCTYPE html>
<html lang="pt-br">

<?php include 'mod_head.php'; ?>

<body>

    <div class="container mt-5">
        <h2 class="mb-4 text-primary">Upload de Imagem</h2>

        <form action="uploadImagemInicial" method="POST" enctype="multipart/form-data" id="uploadForm">
            <!-- Coluna 1 -->
            <label>Coluna 1:</label>
            <input type="text" name="coluna1" required>

            <!-- Coluna 2 -->
            <label>Coluna 2:</label>
            <input type="text" name="coluna2" required>

            <!-- Coluna 3 -->
            <label>Coluna 3:</label>
            <input type="text" name="coluna3">

            <div class="upload-area" id="uploadArea">
                <i class="bi bi-cloud-arrow-up-fill"></i>
                <p class="mb-0 text-secondary">Arraste e solte sua imagem aqui<br>ou clique para selecionar</p>
                <input type="file" name="imagem" id="fileInput" accept="image/*" style="display: none;">
            </div>

            <img id="preview" class="preview-img d-none" alt="Preview">
            <button type="submit" class="btn btn-primary mt-3">Enviar</button>
        </form>

    </div>

    <script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const preview = document.getElementById('preview');

        // Abrir seletor ao clicar na área
        uploadArea.addEventListener('click', () => fileInput.click());

        // Estilo ao arrastar por cima
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        // Remover estilo ao sair
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        // Soltar arquivo
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file) {
                fileInput.files = e.dataTransfer.files;
                showPreview(file);
            }
        });

        // Preview ao escolher arquivo
        fileInput.addEventListener('change', () => {
            if (fileInput.files[0]) {
                showPreview(fileInput.files[0]);
            }
        });

        // Exibe preview da imagem
        function showPreview(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }

        // Validação manual no submit
        document.getElementById("uploadForm").addEventListener("submit", function (e) {
            if (!fileInput.files.length) {
                e.preventDefault();
                alert("Por favor, selecione uma imagem antes de enviar.");
            }
        });
    </script>

</body>

</html>