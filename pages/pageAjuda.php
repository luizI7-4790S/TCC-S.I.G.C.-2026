<?php
session_start();
include "../controller/conecta.php";
$id = $_SESSION['id'];

// De cara já verifica se tem sessão existente
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];
    $sqlAdmin = "SELECT * FROM administrador WHERE id= '$id'";
    $resAdmin = mysqli_query($conn, $sqlAdmin);
    $dadosAdmin = mysqli_fetch_assoc($resAdmin);
    $_SESSION["tema"] = $dadosAdmin["tema"];
} else {
    header('Location:login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual do Sistema</title>
    <?php
    include "../source/verStyle.php";
    $tema = buscarTema($id);
    ?>
    <link rel="stylesheet" href="../styles/style_CLOUDE.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="../images/logoCoter.png" type="image/x-icon">
</head>

<body data-theme='<?php echo $tema ?>'>
    <!-- 1. OBRIGATÓRIO: O controle do menu fica no topo do body para o CSS funcionar -->
    <input type="checkbox" id="menu-toggle" style="display: none;">
    
    <header>
        <!-- 2. O label aponta para o ID do input acima -->
        <h1>Manual do Sistema</h1>
        <label for="menu-toggle" class="hamburger">&#9776;</label>
    </header>
    <?php include "../source/imprimirSidebar.php";
    echo imprimirSidebar(); ?>
<div class="main-wrapper">
    <div class="card">
            <div class="card-body">
                <label>
                    <a href="manualPopup.php" onclick="window.open(this.href, 'Manual', 'width=400,height=500,scrollbars=yes,resizable=no'); return false;">
                        <button>Visualização em Janela (Computador)</button>
                    </a>
                </label>
            </div>
        </div>
		<hr>
    
        <details>
            <summary>Painel Lateral</summary>
            <h4>À esquerda da tela está o Painel Lateral, onde ficam organizadas as seções do sistema.</h4>
            <p>Serve para facilitar a navegação e separar as funcionalidades do sistema.</p>
            <fieldset class="radio-group">
            <div class="imagem" style="text-align: center; padding: 10px;">
                <img src="../images/setaPainelLateral_pageAjuda.png" style="border-radius: 10px" width="70%" height="70%">
            </div>
            </fieldset>
        </details>

        <hr>

        <details>
            <summary> <i class="fa-solid fa-user-group"></i> Alunos </summary>
            <h4>Essa seção é dedicada ao gerenciamento das informações dos Alunos.</h4>
            
            <details>
            	<summary>Como cadastrar um Aluno?</summary>
                <p>No topo da tela, há o botão 
                    <button type="button" id="abrirCadastro"><i class="fa-solid fa-id-card"></i>Cadastrar Aluno</button>
                    . Nele, informe as informações solicitadas e clique em <button type="button" id="abrirCadastro">Cadastrar</button>.</p>
			</details>
            <details>
            	<summary>Como excluir um Aluno?</summary>
                <p>Na tabela de Alunos, localize o registro que deseja excluir e clique em 
                    <button class="botaoTable_excluir botaoAbrir"> Arquivar <i class="fa-solid fa-box-archive"></i></button>
                    .</p>
                <p>O Aluno não será excluído permanentemente; ele será alocado à Lixeira como medida de segurança contra exclusões acidentais.</p>
			</details>
            <details>
            	<summary>Como editar um Aluno?</summary>
                <p>Na tabela de Alunos, utilize o botão <button> Editar <i class="fa-solid fa-pen-to-square"></i></button>. Altere os dados desejados e clique em <button type="button" id="abrirCadastro">Alterar informações</button>.</p>
			</details>
            <details>
            	<summary>Como definir um Responsável para o Aluno?</summary>
                <p>Para associar um Responsável ao aluno escolhido, existem duas formas:</p>
                <ul>
                    <li><b>Responsável já cadastrado</b>: vá até a seção Responsáveis, localize o registro desejado e clique em <button> Editar <i class="fa-solid fa-pen-to-square"></i></button>. Em seguida, selecione o aluno correspondente no campo "Aluno subordinado".</li>
                    <br>
                    <li><b>Responsável ainda não cadastrado</b>: vá para a seção Responsáveis e utilize o botão de cadastro no topo da tela. Informe os dados solicitados e selecione o aluno correspondente.</li>
                </ul>
			</details>
            <details>
            	<summary>Como usar a Pesquisa de Alunos?</summary>
                <p>Acima da lista, utilize o campo de pesquisa digitando o nome, o nome de guerra ou o número do aluno. Não é necessário informar o nome completo, utilizar letras maiúsculas ou iniciar pelas letras iniciais.</p>
			</details>
            <details>
            	<summary>Possíveis problemas</summary>
                <br>
                <details><summary>O nome do Responsável está em laranja</summary>
                    <p>Isso indica que o Responsável associado está atualmente na Lixeira. A cor serve como um alerta visual de que o vínculo aponta para um registro arquivado.</p>
				</details>
            </details>
        </details>

        <hr>
        <details>
            <summary> <i class="fa-solid fa-user-tie"></i> Responsáveis </summary>
            <h4>Essa seção é dedicada ao gerenciamento das informações dos Responsáveis.</h4>
            
            <details>
            	<summary>Como cadastrar um Responsável?</summary>
                <p>No topo da tela, utilize o botão <button type="button" id="abrirCadastro"><i class="fa-solid fa-id-card"></i>Cadastrar Responsável</button>. Preencha os campos solicitados e clique em <button type="button" id="abrirCadastro">Cadastrar</button>.</p>
			</details>
            <details>
            	<summary>Como excluir um Responsável?</summary>
                <p>Na tabela de Responsáveis, localize o registro desejado e clique em <button class="botaoTable_excluir botaoAbrir"> Arquivar <i class="fa-solid fa-box-archive"></i></button>.</p>
                <p>O registro será movido para a Lixeira, permitindo sua posterior restauração caso necessário.</p>
			</details>
            <details>
            	<summary>Como editar um Responsável?</summary>
                <p>Na tabela de Responsáveis, utilize o botão <button> Editar <i class="fa-solid fa-pen-to-square"></i></button>. Altere as informações necessárias e confirme clicando em <button type="button" id="abrirCadastro">Alterar informações</button>.</p>
			</details>
            <details>
            	<summary>Como usar a Pesquisa de Responsáveis?</summary>
                <p>Acima da lista, utilize a barra de pesquisa para digitar o nome ou o número do Responsável, sem a necessidade de nome completo ou letras maiúsculas.</p>
			</details>
            <details>
            	<summary>Possíveis problemas</summary>
                <br>
                <details><summary>O nome do Aluno está em laranja</summary>
                    <p>Isso acontece porque o Aluno associado encontra-se na Lixeira, alertando que o vínculo aponta para um registro arquivado.</p>
				</details>
			</details>
        </details>

        <hr>
        <details>
            <summary> <i class="fa-solid fa-user-shield"></i> Usuários & Autenticação</summary>
            <h4>Essa seção é dedicada ao gerenciamento dos Usuários administradores do sistema.</h4>
            <details>
            	<summary>Como cadastrar um Usuário?</summary>
                <p>No topo da tela, abra o formulário de cadastro, preencha as credenciais solicitadas e confirme. Oriente cada usuário a manter sua senha segura e confidencial.</p>
			</details>
            <details>
            	<summary>Como excluir um Usuário?</summary>
                <p>Atenção: a exclusão de usuários é permanente e não passa pela Lixeira. Clique em "Excluir" e confirme a operação.</p>
			</details>
            <details>
            	<summary>É possível consultar a senha de outro Usuário?</summary>
                <p>Por motivos de segurança e criptografia, não é possível recuperar ou consultar a senha original de outros usuários pelo sistema.</p>
			</details>
            <details>
            	<summary>Há limite de contas de Usuário?</summary>
                <p>O sistema suporta múltiplos cadastros. É recomendável criar contas individuais para cada operador autorizado.</p>
			</details>                
        </details>

        <hr>
        <details>
            <summary> <i class="fa-solid fa-piggy-bank"></i> Mensalidades </summary>
            <h4>Essa seção é dedicada ao gerenciamento dos pagamentos mensais.</h4>
            
            <details>
            	<summary>Como cadastrar um Pagamento?</summary>
                <p>Preencha os campos do formulário (Aluno, data, valor e forma de pagamento) e confirme o registro. Revise os dados antes de salvar.</p>
			</details>
            <details>
            	<summary>Como excluir ou editar um Pagamento?</summary>
                <p>Localize o pagamento na listagem e utilize os botões de ação correspondentes para editar as informações ou realizar o arquivamento.</p>
			</details>
            <details>
            	<summary>Como verificar a lista de inadimplentes?</summary>
                <p>Clique no botão <b>Lista de devedores</b> para visualizar os alunos ativos que possuem pendências no período atual. Utilize a opção de exportação em PDF para salvar ou imprimir o relatório.</p>
			</details>
            <details>
            	<summary>Como utilizar os filtros de pesquisa?</summary>
                <p>Utilize os filtros por data, situação ou forma de pagamento para localizar rapidamente os registros desejados.</p>
			</details>
        </details>

        <hr>
        <details>
            <summary> <i class="fa-solid fa-trash-can"></i> Lixeira </summary>
            <h4>Essa seção gerencia os registros arquivados do sistema.</h4>
            
            <details>
            	<summary>Para que serve?</summary>
                <p>Atua como uma camada de segurança preventiva contra exclusões acidentais de dados importantes.</p>
			</details>
            <details>
            	<summary>Como restaurar ou excluir permanentemente?</summary>
                <p>Na seção Lixeira, localize o registro desejado e escolha entre restaurá-lo (retornando-o à sua seção de origem) ou realizar a exclusão definitiva.</p>
			</details>
        </details>

        <hr>
        <details>
            <summary> <i class="fa-solid fa-gear"></i> Preferências</summary>
            <h4>Configurações gerais do sistema.</h4>
            
            <details>
            	<summary>Mudar tema do sistema</summary>
                <p>Permite alternar entre os temas visuais disponíveis para personalizar a interface conforme a preferência do usuário.</p>
			</details>
            <details>
            	<summary>Definir valor da Mensalidade</summary>
                <p>Configura o valor padrão sugerido ao registrar novas mensalidades no sistema.</p>
			</details>
        </details>

        <hr>
        <details>
            <summary><i class="fa-solid fa-arrows-rotate"></i> Atualizações </summary>
            <h4>Histórico de melhorias, adições e manutenções evolutivas do sistema.</h4>
            <p>Registro oficial das etapas de desenvolvimento e versionamento do software aplicadas no escopo do Trabalho de Conclusão de Curso.</p>
        </details>

        <hr>
        <details>
            <summary> <i class="fa-solid fa-right-from-bracket"></i> Sair</summary>
            <h4>Encerra a sessão ativa de usuário.</h4>
            <p>Ao clicar em sair, a sessão do sistema é finalizada com segurança, impedindo o acesso não autorizado caso a página seja reaberta no navegador.</p>
        </details>

        <hr>
        <details>
            <summary>Documentação de Desenvolvimento do Sistema - Luiz Felipe Leges 2026</summary>
            <div style="text-align: center;">
                <iframe src="../images/documentoTcc.pdf" width="100%" height="600px"></iframe>
            </div>
        </details>
    </div>

</body>

</html>