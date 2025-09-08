import easyocr
import sys
import json
import torch

# Verifica se o caminho da imagem foi passado como argumento
if len(sys.argv) < 2:
    print(json.dumps({'error': 'Nenhum caminho de imagem fornecido.'}))
    sys.exit(1)

image_path = sys.argv[1]

try:
    # Verifica se CUDA está disponível
    #use_gpu = torch.cuda.is_available()

    # Cria o leitor (usa GPU se disponível)
    reader = easyocr.Reader(['pt'], gpu=True)

    # Lê a imagem
    results = reader.readtext(image_path)

    # Junta todas as linhas detectadas em uma única string
    full_text = " ".join([text for (bbox, text, prob) in results])

    response_data = {
        'success': True,
        'gpu_enabled': True,
        'text': full_text
    }

    print(json.dumps(response_data))

except Exception as e:
    error_data = {
        'success': False,
        'error': str(e)
    }
    print(json.dumps(error_data))
    sys.exit(1)
