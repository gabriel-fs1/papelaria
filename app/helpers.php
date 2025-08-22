<?php
function gerarAvatar($nome, $sobrenome, $foto = null, $tamanho = 32)
{
    if ($foto) {
        $caminho = asset('img/fotos_perfil/' . $foto);
        return '<img src="' . $caminho . '" alt="Foto de Perfil" style="width: ' . $tamanho . 'px; height: ' . $tamanho . 'px; border-radius: 50%; object-fit: cover;">';
    }

    $iniciais = strtoupper(substr($nome, 0, 1) . substr($sobrenome, 0, 1));
    return '<div style="width: ' . $tamanho . 'px; height: ' . $tamanho . 'px; background: #3498db; color: white; font-weight: bold; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: ' . ($tamanho / 2) . 'px;">' . $iniciais . '</div>';
}

