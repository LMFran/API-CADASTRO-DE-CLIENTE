const apiUrl = "http://localhost/projeto-api-clientes/api";

const formCliente = document.getElementById("formCliente");
const tabelaClientes = document.getElementById("tabelaClientes");
const clienteId = document.getElementById("clienteId");
const nome = document.getElementById("nome");
const email = document.getElementById("email");
const telefone = document.getElementById("telefone");
const cidade = document.getElementById("cidade");
const btnSalvar = document.getElementById("btnSalvar");

async function listarClientes() {
  try {
    const resposta = await fetch(`${apiUrl}/listar.php`);
    const dados = await resposta.json();

    tabelaClientes.innerHTML = "";

    dados.clientes.forEach((cliente) => {
      const linha = document.createElement("tr");

      linha.innerHTML = `
        <td>${cliente.id}</td>
        <td>${cliente.nome}</td>
        <td>${cliente.email}</td>
        <td>${cliente.telefone}</td>
        <td>${cliente.cidade}</td>
        <td>
          <button class="btn-editar" onclick="prepararEdicao(${cliente.id}, '${cliente.nome}', '${cliente.email}', '${cliente.telefone}', '${cliente.cidade}')">
            Editar
          </button>
          <button class="btn-excluir" onclick="excluirCliente(${cliente.id})">
            Excluir
          </button>
        </td>
      `;

      tabelaClientes.appendChild(linha);
    });
  } catch (erro) {
    alert("Erro ao listar clientes.");
    console.error(erro);
  }
}

formCliente.addEventListener("submit", async function (evento) {
  evento.preventDefault();

  const dadosCliente = {
    nome: nome.value,
    email: email.value,
    telefone: telefone.value,
    cidade: cidade.value
  };

  try {
    let resposta;

    if (clienteId.value) {
      resposta = await fetch(`${apiUrl}/atualizar.php?id=${clienteId.value}`, {
        method: "PUT",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(dadosCliente)
      });

      alert("Cliente atualizado com sucesso!");
    } else {
      resposta = await fetch(`${apiUrl}/cadastrar.php`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(dadosCliente)
      });

      alert("Cliente cadastrado com sucesso!");
    }

    await resposta.json();

    formCliente.reset();
    clienteId.value = "";
    btnSalvar.textContent = "Cadastrar Cliente";

    listarClientes();
  } catch (erro) {
    alert("Erro ao salvar cliente.");
    console.error(erro);
  }
});

function prepararEdicao(id, nomeCliente, emailCliente, telefoneCliente, cidadeCliente) {
  clienteId.value = id;
  nome.value = nomeCliente;
  email.value = emailCliente;
  telefone.value = telefoneCliente;
  cidade.value = cidadeCliente;

  btnSalvar.textContent = "Atualizar Cliente";

  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
}

async function excluirCliente(id) {
  const confirmar = confirm("Tem certeza que deseja excluir este cliente?");

  if (!confirmar) {
    return;
  }

  try {
    await fetch(`${apiUrl}/excluir.php?id=${id}`, {
      method: "DELETE"
    });

    alert("Cliente excluído com sucesso!");
    listarClientes();
  } catch (erro) {
    alert("Erro ao excluir cliente.");
    console.error(erro);
  }
}

listarClientes();