document.addEventListener("DOMContentLoaded", function () {

    // 👁️ Controle de visualizar/esconder senha (mantido do original)
    const senha = document.getElementById("senha");
    const toggle = document.getElementById("toggleSenha");

    if (senha && toggle) {
        toggle.addEventListener("click", () => {
            if (senha.type === "password") {
                senha.type = "text";
                toggle.classList.remove("fa-eye");
                toggle.classList.add("fa-eye-slash");
            } else {
                senha.type = "password";
                toggle.classList.remove("fa-eye-slash");
                toggle.classList.add("fa-eye");
            }
        });
    }

    // ❤️ Requisição Assíncrona (AJAX) para o sistema de Curtidas
    const botoes = document.querySelectorAll(".btn-like");

    botoes.forEach(function (botao) {
        botao.addEventListener("click", function () {
            const postId = botao.getAttribute("data-id");
            const icone = botao.querySelector(".icone");
            const contador = botao.querySelector(".like-count");

            // Organiza os dados para simular o envio de um form
            const formData = new FormData();
            formData.append("ajax_action", "curtir");
            formData.append("post_id", postId);

            // CORREÇÃO: Ajustado o caminho para a subpasta do Laragon
            fetch("/rede-social-mvc/feed", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Altera a interface dinamicamente conforme a resposta do PHP
                if (data.status === "curtido") {
                    botao.classList.add("liked");
                    if (icone) icone.textContent = "❤️";
                } else if (data.status === "descurtido") {
                    botao.classList.remove("liked");
                    if (icone) icone.textContent = "🤍";
                }
                // Atualiza o contador com o número preciso vindo do banco de dados
                if (contador) contador.textContent = data.total_curtidas;
            })
            .catch(error => {
                console.error("Erro no processamento do AJAX:", error);
            });
        });
    });

});