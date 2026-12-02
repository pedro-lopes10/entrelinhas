let usuarioId = localStorage.getItem("livora_usuario_id");

const perfilForm = document.getElementById("perfilForm");

perfilForm.addEventListener("submit", async (event) => {
    event.preventDefault();

    const nome = document.getElementById("nome").value.trim();
    const email = document.getElementById("email").value.trim();
    const mensagem = document.getElementById("mensagemPerfil");

    mensagem.textContent = "Salvando...";

    try {
        const resposta = await fetch("/api/cadastro.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({nome, email})
        });

        const dados = await resposta.json();

        if (!resposta.ok) throw new Error(dados.erro || "Erro ao salvar.");

        usuarioId = dados.id;
        localStorage.setItem("livora_usuario_id", usuarioId);

        document.getElementById("nomeExibido").textContent = nome;
        document.getElementById("emailExibido").textContent = email;
        document.getElementById("avatar").textContent = nome.charAt(0).toUpperCase();

        mensagem.textContent = dados.mensagem;
        carregarLivros();
    } catch (erro) {
        mensagem.textContent = erro.message;
    }
});

function abrirLivro(tipo) {
    if (!usuarioId) {
        document.getElementById("mensagemPerfil").textContent =
            "Cadastre o perfil antes de adicionar livros.";
        return;
    }

    document.getElementById("tipoLivro").value = tipo;
    document.getElementById("modalTitulo").textContent =
        tipo === "lido" ? "Adicionar livro lido" : "Adicionar livro à lista Quero ler";
    document.getElementById("modal").classList.remove("escondido");
}

function fecharLivro() {
    document.getElementById("modal").classList.add("escondido");
    document.getElementById("livroForm").reset();
    document.getElementById("mensagemLivro").textContent = "";
}

document.getElementById("livroForm").addEventListener("submit", async (event) => {
    event.preventDefault();

    const tipo = document.getElementById("tipoLivro").value;
    const titulo = document.getElementById("tituloLivro").value.trim();
    const autor = document.getElementById("autorLivro").value.trim();
    const mensagem = document.getElementById("mensagemLivro");

    mensagem.textContent = "Salvando...";

    try {
        const resposta = await fetch("/api/livro.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({
                usuario_id: Number(usuarioId),
                titulo,
                autor,
                tipo
            })
        });

        const dados = await resposta.json();

        if (!resposta.ok) throw new Error(dados.erro || "Erro ao salvar livro.");

        fecharLivro();
        carregarLivros();
    } catch (erro) {
        mensagem.textContent = erro.message;
    }
});

async function carregarLivros() {
    if (!usuarioId) return;

    try {
        const resposta = await fetch(`/api/livro.php?usuario_id=${usuarioId}`);
        const dados = await resposta.json();

        renderizarLista("listaLidos", dados.lidos, "Nenhum livro lido ainda.");
        renderizarLista("listaDesejados", dados.desejados, "Nenhum livro na lista Quero ler.");
    } catch (erro) {
        console.error(erro);
    }
}

function renderizarLista(id, livros, vazio) {
    const lista = document.getElementById(id);

    if (!livros.length) {
        lista.innerHTML = `<p class="vazio">${vazio}</p>`;
        return;
    }

    lista.innerHTML = livros.map(livro => `
        <article class="livro">
            <div class="capa">${escapeHtml(livro.titulo.charAt(0).toUpperCase())}</div>
            <div>
                <h3>${escapeHtml(livro.titulo)}</h3>
                <p>${escapeHtml(livro.autor)}</p>
            </div>
        </article>
    `).join("");
}

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

window.addEventListener("load", () => {
    if (usuarioId) carregarLivros();
});
