<!DOCTYPE html>
<html lang="pt">
<body style="font-family: Segoe UI, Arial, sans-serif; background:#f6f6f3; padding:24px; color:#1b2432">
    <div style="max-width:560px;margin:auto;background:#fff;border-radius:14px;padding:24px;border:1px solid #e3e3dc">
        <h2 style="margin:0 0 4px">Nova mensagem de contacto</h2>
        <p style="color:#6b7280;margin:0 0 18px">CasaLuz — loja online de iluminação e tomadas</p>

        <p style="margin:0 0 6px"><strong>Nome:</strong> {{ $dados['nome'] }}</p>
        <p style="margin:0 0 6px"><strong>Email:</strong> {{ $dados['email'] }}</p>
        <p style="margin:0 0 18px"><strong>Assunto:</strong> {{ $dados['assunto'] }}</p>

        <div style="background:#fbfbf8;border:1px solid #e3e3dc;border-radius:10px;padding:14px;white-space:pre-line">
{{ $dados['mensagem'] }}
        </div>
    </div>
</body>
</html>
