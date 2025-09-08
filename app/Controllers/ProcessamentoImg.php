<?php

namespace App\Controllers;

class ProcessamentoImg extends BaseController
{
    public function processarImagem()
    {
        // 2) confere extensão permitida
        $tmp = $_FILES['imagem']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $allow = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allow)) {
            return "Formato não permitido.";
        }

        // 3) garante pasta de destino
        $upDir = ROOTPATH . 'public/assets/uploads/'; // use public para servir depois
        if (!is_dir($upDir)) {
            mkdir($upDir, 0777, true);
        }

        // 4) monta nome final e move
        $filename = 'upload_' . time() . '.' . $ext;
        $finalPath = $upDir . $filename;
        if (!move_uploaded_file($tmp, $finalPath)) {
            return "Erro ao salvar imagem.";
        }

        // 5) processa dados das colunas enviadas pelo formulário
        $coluna1 = $_POST['coluna1'] ?? 'Coluna 1';
        $coluna2 = $_POST['coluna2'] ?? 'Coluna 2';
        $coluna3 = $_POST['coluna3'] ?? 'Coluna 3';

        // 6) chama o script python para OCR
        $python_script = ROOTPATH . 'app/Scripts/easyocr_script.py';
        $python_executable = 'python'; // ou 'python3' dependendo do seu servidor

        $command = escapeshellcmd($python_executable) . ' ' . escapeshellarg($python_script) . ' ' . escapeshellarg($finalPath);
        $output = shell_exec($command);

        $response_data = json_decode($output, true);
        if (!$response_data || !isset($response_data['success']) || !$response_data['success']) {
            $error_message = $response_data['error'] ?? 'Erro desconhecido na execução do EasyOCR.';
            return "Erro ao extrair texto: " . $error_message;
        }

        $texto = $response_data['text'] ?? '';

        // 7) salva resultado OCR em .txt
        $outDir = ROOTPATH . 'writable/texts/';
        if (!is_dir($outDir)) {
            mkdir($outDir, 0777, true);
        }
        $baseName = pathinfo($finalPath, PATHINFO_FILENAME);
        file_put_contents($outDir . $baseName . '.txt', $texto);

        // 8) monta prompt para IA
        $prompt = 'Corrija a ortografia do seguinte texto: "' . $texto . '".
Retorne exatamente neste formato PHP:

[
    ["' . $coluna1 . '", "' . $coluna2 . '", "' . $coluna3 . '"]
];

Instruções obrigatórias:
1. Não adicione comentários, explicações ou texto fora do array PHP.
2. Use aspas duplas para todos os valores.
3. Corrija apenas a ortografia dos nomes dos produtos, mantendo os preços como estão.
4. Mantenha a primeira linha do array com os nomes das colunas.
5. Não crie textos adicionais dentro do array, apenas os dados corrigidos.
6. Pegue os dados relacionados as colunas e organize corretamente no array PHP.';

        // 9) envia para o ollama
        $data = [
            "model" => "mistral:7b",
            "prompt" => $prompt
        ];

        $ch = curl_init('http://127.0.0.1:11434/api/generate');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $response = curl_exec($ch);
        curl_close($ch);

        // 10) processa resposta da IA
        $output_ia = "";
        foreach (explode("\n", $response) as $line) {
            if (trim($line) !== "") {
                $jsonLine = json_decode($line, true);
                if (isset($jsonLine['response'])) {
                    $output_ia .= $jsonLine['response'];
                }
            }
        }

        $output_ia = trim($output_ia);
        $output_ia = preg_replace('/^```php|```$/m', '', $output_ia);

        $produtos = eval ('return ' . $output_ia . ';');

        // 11) gera Excel e força download
        $arquivo = "resultado.xls";
        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename=\"$arquivo\"");
        header("Cache-Control: max-age=0");

        echo "<table border='1'>";
        foreach ($produtos as $linha) {
            echo "<tr>";
            foreach ($linha as $celula) {
                echo "<td>" . htmlspecialchars($celula) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";

        exit;
    }
}
