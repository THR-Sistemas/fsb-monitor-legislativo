<?php
use modelo\Contato;
use modelo\Proposicao;
use modelo\Tramitacao;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil (Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $grupos = include 'atualizacoes/grupos.php';
    $codigo = intval($_POST['codigo']);
    $tramitacao = new Tramitacao($codigo);
    if ($codigo) {
        $proposicao = $tramitacao->getProposicao();
    } else {
        $proposicao = new Proposicao($_POST['cod-proposicao']);
        $tramitacao->setCodProposicao($_POST['cod-proposicao']);
    }
    Aut::filtraConta($proposicao->getCodConta());
    $tramitacao->setCodTipoMovimento(intval($_POST['cod-tipo-movimento']));
    $tramitacao->setCodComissao($_POST['cod-comissao'] ?: null);
    $tramitacao->setCodRelator(intval($_POST['cod-relator']));
    $tramitacao->setDataTramitacao($_POST['data-tramitacao']);
    $tramitacao->setDataMovimento($_POST['data-movimento']);
    $tramitacao->setDescricao($_POST['descricao']);
    $tramitacao->setIntegra($_POST['integra']);
    $notifica = $_POST['notifica'] == '1';
    $tramitacao->salva($notifica);
    if ($notifica) {
        $clientes = $proposicao->clientes();
        foreach ($clientes as $cliente) {
            if ($cliente['associado'] && $cliente['tempo_real']) {
                $usuarioProposicao = Proposicao::atualizacoesProjetosLei($cliente['codigo'], $_POST['cod-proposicao']);
                foreach ($usuarioProposicao as $usuario) {
                    ob_start();
                    include 'atualizacoes/update-no-seu-projeto-foco.html.php';
                    $body = ob_get_clean();
                    $arrEmails = Contato::emailsAtivos($usuario['codigo']);
                    $emails = implode(',', $arrEmails);
                    $identificacao = array_values($usuario['proposicoes'])[0][0]['identificacao'] ?? null;
                    if (SERVIDOR != 'localhost') {
                        gmail(
                            Aut::usuario()->getNome() ?? 'anônimo',
                            $emails,
                            'Update no seu Projeto Foco: ' . $identificacao . ' (' . $usuario['usuario'] . ')',
                            $body,
                            false,
                        );
                    }
                }
            }
        }
    }
    $ret = ['id' => $tramitacao->getCodigo()];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);