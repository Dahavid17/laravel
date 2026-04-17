<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #1b0038, #40029e);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    form {
        background: white;
        padding: 30px;
        border-radius: 15px;
        width: 350px;
        box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
    }

    form label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: 0.3s;
    }

    input:focus {
        border-color: #9025fc;
        outline: none;
        box-shadow: 0px 0px 5px rgba(134, 37, 252, 0.5);
    }

    button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 10px;
        background: #5906ac;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #7f1ad8;
        transform: scale(1.03);
    }
</style>

<form method='POST' action='/usuario/salvar'>
    @csrf
    Nome: <input type='text' id='nome' name='nome'>
    <p id="mensagemNome"></p>
    Email: <input type='text' id='email' name='email'>
    CEP: <input type='text' id='cep' name='cep'>
    Rua: <input type='text' id='rua' name='rua'>
    Bairro: <input type='text' id='bairro' name='bairro'>
    Cidade: <input type='text' id='cidade' name='cidade'>
    Estado: <input type='text' id='estado' name='estado'>
    <button id="salvar">Salvar</button>
</form>

<script>
    document.getElementById('cep').addEventListener('blur', function() {
        var cep = this.value.replace(/\D/g, '');
        if (cep.length === 8) {
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(r=> r.json())
                .then(d => {
                    if (d.erro){alert('CEP inválido');
                    return;}
                        document.getElementById('rua').value = d.logradouro;
                        document.getElementById('bairro').value = d.bairro;
                        document.getElementById('cidade').value = d.localidade;
                        document.getElementById('estado').value = d.uf;
                    } 
                );
        }
    }
);


let salvar = document.getElementById('salvar');
salvar.addEventListener('click', function(event) {
    event.preventDefault();
    let nome = document.getElementById('nome').value;
    let email = document.getElementById('email').value;
    let cep = document.getElementById('cep').value;

    if (!nome || !email || !cep) {
        alert('Por favor, preencha todos os campos.');
        return;
    }

    event.target.form.submit();
});

let nome = document.getElementById('nome');
let mensagemNome = document.getElementById('mensagemNome');
nome.addEventListener("keyup", function (){
    if (nome.value.trim() === "") {
        alert('O campo nome não pode estar vazio.');
        return;
    }
})
</script>