<?php
use modelo\Ato;
use modelo\Contato;
use modelo\Usuario;

include '../../def.php';
try {
    Aut::filtraPerfil(Usuario::PERFIL_MASTER, Usuario::PERFIL_ADMIN, Usuario::PERFIL_FUNCIONARIO);
    $grupos = include '../proposicoes2/atualizacoes/grupos.php';
    $codigo = intval($_POST['codigo'] ?? null);
    $notifica = $_POST['notifica'] == '1';
    $ato = new Ato($codigo);
    if ($codigo) {
        Aut::filtraConta($ato->codConta);
    } else {
        $ato->codConta = Aut::$codConta;
    }
    $ato->uf = $_POST['uf'];
    $ato->municipio = $_POST['municipio'];
    $ato->sigla = $_POST['sigla'];
    $ato->tipo = $_POST['tipo'];
    $ato->numero = $_POST['numero'];
    $ato->ano = $_POST['ano'];
    $ato->ementa = $_POST['ementa'];
    $ato->data = $_POST['data'];
    $ato->dataDiario = $_POST['data-diario'];
    $ato->integra = $_POST['integra'];
    $ato->explicacao = $_POST['explicacao'];
    $ato->link = $_POST['link'];
    $ato->salva($_POST['setor'] ?? [], $_POST['segmento'] ?? [], $_POST['assunto'] ?? [], $notifica);
    if ($notifica) {
        $clientes = $ato->clientes();
        foreach ($clientes as $cliente) {
            if ($cliente['associado'] && $cliente['tempo_real']) {
                $usuarioAto = Ato::atualizacoesAtosExecutivo($cliente['codigo'], $codigo);
                foreach ($usuarioAto as $usuario) {
                    ob_start();
                    include 'atualizacoes/update-no-seu-ato-foco.html.php';
                    $body = ob_get_clean();
                    $arrEmails = Contato::emailsAtivos($usuario['codigo']);
                    $emails = implode(',', $arrEmails);
                    $identificacao = array_values($usuario['atos'])[0][0]['identificacao'] ?? null;
                    if (SERVIDOR != 'localhost') {
                        gmail(
                            Aut::usuario()->getNome() ?? 'anônimo',
                            $emails,
                            'Update no seu Ato Foco: ' . $identificacao . ' (' . $usuario['usuario'] . ')',
                            $body,
                            false
                        );
                    }
                }
            }
        }
    }
    $ret = ['id' => $ato->codigo];
} catch (Throwable $e) {
    error_log($e);
    $ret = ['erro' => true, 'mensagem' => $e->getMessage()];
}
printJson($ret);