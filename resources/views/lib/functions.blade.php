<?php
function gerarAvatar($nome, $sobrenome, $foto = null) {
    if (!empty($foto)) {
        return "<img src='public/fotos_perfil/$foto' alt='Foto' style='width:32px; height:32px; border-radius:50%; object-fit:cover;'>";
    } else {
        $iniciais = strtoupper($nome[0] . $sobrenome[0]);
        return "<div class='avatar'>$iniciais</div>";
    }
}
