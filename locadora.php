<?php
class Midia {
    public $nome;
    public $categoria;

    public function __construct($nome, $categoria) {
        $this->nome = $nome;
        $this->categoria = $categoria;
    }

    public function mostrarDetalhes() {
        echo "Título do Filme: {$this->nome} | Categoria: {$this->categoria}\n";
    }
}
class Usuario {
    public $nome;
    public $anoNascimento;

    public function __construct($nome, $anoNascimento) {
        $this->nome = $nome;
        $this->anoNascimento = $anoNascimento;
    }

    public function mostrarDetalhes() {
        echo "Usuário: {$this->nome} | Ano de nascimento: {$this->anoNascimento}\n";
    }
}

$nomeFilme = readline("Informe o nome do Filme: ");
$categoriaFilme = readline("Informe a categoria de filme: ");

$nomeUsuario = readline("Informe o nome do usuário: ");
$anoNascimentoUsuario = readline("Informe o ano de nascimento do usuário: ");

$Filme = new Midia($nomeFilme, $categoriaFilme);
$usuario = new Usuario($nomeUsuario, $anoNascimentoUsuario);

echo "\n--- Informações Registradas ---\n";
$Filme->mostrarDetalhes();
$usuario->mostrarDetalhes();
?>
