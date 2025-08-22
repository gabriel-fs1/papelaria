
    <div id="boas-vindas" class="alert alert-success text-center">
        Seja bem-vindo(a) de volta! 🎉
    </div>

    <script>
        setTimeout(() => {
            const aviso = document.getElementById('boas-vindas');
            if (aviso) {
                aviso.style.transition = 'opacity 0.5s ease';
                aviso.style.opacity = 0;
                setTimeout(() => aviso.remove(), 500);
            }
        }, 3000); // 4 segundos
    </script>