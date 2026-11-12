<?php
// Gera a collection do Postman (v2.1) e os environments da API v2 do WMS.
// uso: php gera_postman.php <pasta-de-saida>
$dir = rtrim($argv[1], '/\\');
$J = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;

function corpo(array $b): array {
    // idEmp vai como número: "{{idEmp}}" -> {{idEmp}}
    $raw = str_replace('"{{idEmp}}"', '{{idEmp}}', json_encode($b, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    return ['mode' => 'raw', 'raw' => $raw,
            'options' => ['raw' => ['language' => 'json']]];
}
function url(string $rota): array {
    return ['raw' => '{{baseUrl}}/' . $rota, 'host' => ['{{baseUrl}}'], 'path' => [$rota]];
}
function exemplo(string $nome, array $req, int $code, $body): array {
    return ['name' => $nome, 'originalRequest' => $req, 'status' => $code === 200 ? 'OK' : 'Bad Request', 'code' => $code,
            '_postman_previewlanguage' => 'json', 'header' => [['key' => 'Content-Type', 'value' => 'application/json; charset=utf-8']],
            'body' => json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)];
}
function req(string $nome, string $metodo, string $rota, array $body, string $desc, array $opt = []): array {
    $r = ['method' => $metodo, 'header' => [['key' => 'Content-Type', 'value' => 'application/json'], ['key' => 'Accept', 'value' => 'application/json']],
          'body' => corpo($body), 'url' => url($rota), 'description' => $desc];
    // sem isto o Postman descarta o corpo dos GET na importação (a API v2 lê os filtros do corpo)
    $it = ['name' => $nome, 'protocolProfileBehavior' => ['disableBodyPruning' => true], 'request' => $r];
    $ev = [];
    if (!empty($opt['pre']))  $ev[] = ['listen' => 'prerequest', 'script' => ['type' => 'text/javascript', 'exec' => explode("\n", $opt['pre'])]];
    if (!empty($opt['test'])) $ev[] = ['listen' => 'test', 'script' => ['type' => 'text/javascript', 'exec' => explode("\n", $opt['test'])]];
    if ($ev) $it['event'] = $ev;
    if (!empty($opt['ex'])) {
        $it['response'] = [];
        foreach ($opt['ex'] as [$n, $c, $b]) $it['response'][] = exemplo($n, $r, $c, $b);
    }
    return $it;
}
$A = '{{ambiente}}';
$E = '{{idEmp}}'; // vira string no JSON; a API converte (int)

$testOk = "pm.test('HTTP 200', () => pm.response.to.have.status(200));\npm.test('statusCode 200 no corpo', () => pm.expect(pm.response.json().statusCode).to.eql(200));";

// ---------------- exemplos de resposta ----------------
$exSaldo = ['data' => '2026-11-12 10:15:00', 'statusCode' => 200, 'msg' => ['pagina' => 1, 'porPagina' => 100, 'totalRegistros' => 1, 'totalPaginas' => 1, 'saldos' => [[
    'idEmp' => 1, 'codItem' => 'PRD00001', 'descricao' => 'PRODUTO EXEMPLO 10MG', 'codDep' => 'ARM', 'lote' => 'L2401', 'serie' => '',
    'idCcusto' => 'PROJETO-A', 'descCcusto' => 'Projeto A', 'validade' => '2027-01-31', 'fabricacao' => '2025-02-01', 'diasValidade' => 80,
    'vencido' => false, 'loteBloqueado' => false, 'qtdEstoque' => 15, 'qtdAlocada' => 2, 'qtdPedidosAbertos' => 3, 'qtdDisponivel' => 10,
    'primeiraEntrada' => '2026-01-10', 'ultimaEntrada' => '2026-02-01',
    'pallets' => [['pallet' => 40196, 'posicao' => 'A01-01-A', 'barcode' => '7890000000017', 'qtdEstoque' => 10, 'qtdAlocada' => 2, 'qtdDisponivel' => 8, 'ultimaEntrada' => '2026-01-10'],
                  ['pallet' => 40197, 'posicao' => 'A01-02-A', 'barcode' => '7890000000017', 'qtdEstoque' => 5, 'qtdAlocada' => 0, 'qtdDisponivel' => 5, 'ultimaEntrada' => '2026-02-01']]]]]];
$exSaldoSemAcesso = ['data' => '2026-11-12 10:15:00', 'statusCode' => 400, 'msg' => [['cod' => 52, 'seq' => 0, 'msg' => 'Usuário da integração sem acesso à empresa 3.']]];
$exPedidoOk = ['data' => '2026-11-12 10:20:00', 'statusCode' => 200, 'msg' => 'Gravado com Sucesso'];
$exPedidoSemSaldo = ['data' => '2026-11-12 10:20:00', 'statusCode' => 400, 'msg' => 'Seq 1 Cod. PRD00001 Lote L2401 C.Custo PROJETO-A: saldo disponível 3 no depósito ARM insuficiente para atender 4'];
$exSituacao = ['data' => '2026-11-12 15:02:11', 'statusCode' => 200, 'msg' => [[
    'seq' => 0, 'busca' => ['idEmp' => 1, 'idPedido' => 'PTL-000123', 'nrPedidoErp' => '', 'nrPedidoEcom' => ''], 'encontrado' => true, 'msg' => '',
    'pedidos' => [['idEmp' => 1, 'idPedido' => 'PTL-000123', 'nrPedidoErp' => '45871', 'nrPedidoEcom' => 'PTL-000123', 'idCli' => '1050',
        'docCliente' => '12345678000190', 'canal' => null, 'codDep' => 'ARM', 'dataPedido' => '2026-11-12', 'dataInclusao' => '2026-11-12 10:20',
        'dataEntrega' => '2026-11-14', 'cancelado' => false, 'dataCancelamento' => null,
        'situacao' => 'CONFERENCIA', 'situacaoDetalhe' => 'EM_CONFERENCIA', 'situacaoDesc' => 'Em conferência',
        'etapas' => ['separacao' => ['status' => 'CONCLUIDA', 'qtdLiberada' => 14, 'qtdSeparada' => 14, 'osAbertas' => 0, 'osFinalizadas' => 2, 'itensSemSaldoLiberado' => 0, 'inicio' => '2026-11-12 11:02:00', 'fim' => '2026-11-12 11:40:00'],
                     'conferencia' => ['status' => 'EM_ANDAMENTO', 'qtdConferida' => 4, 'volumes' => 1, 'ultimaConferencia' => '2026-11-12 14:58:10'],
                     'expedicao' => ['status' => 'PENDENTE']],
        'totais' => ['itens' => 2, 'qtdSolicitada' => 14, 'qtdSeparada' => 14, 'qtdConferida' => 4, 'volumes' => 1],
        'notasFiscais' => [],
        'itens' => [['seq' => 1, 'codItem' => 'PRD00001', 'lote' => 'L2401', 'serie' => '', 'idCcusto' => 'PROJETO-A', 'codDep' => 'ARM', 'qtdSolicitada' => 4, 'qtdSeparada' => 4, 'qtdConferida' => 4, 'cancelado' => false, 'incluidoManualmente' => false]]]]]]];
$exNfs = ['data' => '2026-11-12 17:10:00', 'statusCode' => 200, 'msg' => [[
    'seq' => 0, 'busca' => ['idEmp' => 1, 'idPedido' => 'PTL-000123', 'nrPedidoErp' => '', 'nrPedidoEcom' => '', 'nrNota' => '', 'serie' => '', 'chaveNfe' => ''],
    'encontrado' => true, 'msg' => '', 'notas' => [[
        'idEmp' => 1, 'nrNota' => '000456', 'serie' => '1', 'idCliente' => 1050, 'chaveNfe' => '35261112345678000190550010000004561000004561',
        'naturOperacao' => '5102', 'dataEmissao' => '2026-11-12', 'dataAutorizacao' => '2026-11-12', 'cancelada' => false, 'valorTotal' => 520.4,
        'nrPedido' => 'PTL-000123', 'pedidosWms' => ['PTL-000123'], 'origemItens' => 'xml',
        'itens' => [['seq' => 1, 'codItem' => 'PRD00001', 'descricao' => 'PRODUTO EXEMPLO 10MG', 'ean' => '7890000000017', 'ncm' => '30049099', 'cfop' => '5102',
                     'unMedida' => 'UN', 'quantidade' => 4, 'vlUnit' => 130.1, 'vlTotal' => 520.4, 'vlDesconto' => null, 'vlIpi' => null, 'vlIcms' => 62.45,
                     'naturOperacao' => '5102', 'pedidoCliente' => 'PTL-000123', 'lotes' => [['lote' => 'L2401', 'quantidade' => 4, 'fabricacao' => '2025-02-01', 'validade' => '2027-01-31']],
                     'infAdicional' => null, 'centroCusto' => null, 'cancelado' => false]],
        'xml' => ['disponivel' => true, 'chaveNfe' => '35261112345678000190550010000004561000004561', 'origem' => 'integracao', 'dataIntegracao' => '2026-11-12 16:50:02',
                  'formato' => 'texto', 'conteudo' => '<?xml version="1.0" encoding="UTF-8"?><nfeProc xmlns="http://www.portalfiscal.inf.br/nfe" versao="4.00">...</nfeProc>']]]]]];

// ---------------- pasta 0: fluxo guiado ----------------
$fluxo = ['name' => '0. Fluxo: saldo → pedido → situação → NF', 'description' =>
  "Rode na ordem (ou com o Collection Runner). Cada passo grava variáveis para o seguinte:\n\n1. **Saldo** escolhe a primeira linha com `qtdDisponivel > 0` e grava `codItem`, `codDep`, `lote`, `serie`, `idCcusto`, `pallet`.\n2. **Pedido** gera um número novo (`nrPedidoPortal`) e inclui 1 unidade dessa linha.\n3. **Situação** consulta o pedido pelo número do portal.\n4. **NF** traz a nota fiscal e o XML (quando já faturado).\n\n**Atenção:** o passo 2 grava um pedido de verdade na base informada em `ambiente` (a URL de homologação usa os mesmos bancos). Use uma base/empresa de teste.",
  'item' => [
    req('1. Saldo disponível (escolhe a linha)', 'GET', 'saldo',
        ['ambiente' => $A, 'filtro' => ['idEmp' => $E, 'idCcusto' => '{{idCcusto}}', 'somenteDisponivel' => true, 'incluirVencidos' => false, 'pagina' => 1, 'porPagina' => 50]],
        "Saldo por SKU + depósito + lote + série + centro de custo. Deixe `idCcusto` vazio nas variáveis para ver todos.",
        ['test' => $testOk . "\nconst linhas = (pm.response.json().msg || {}).saldos || [];\nconst l = linhas.find(x => x.qtdDisponivel > 0 && !x.loteBloqueado);\npm.test('achou saldo disponível', () => pm.expect(l, 'nenhuma linha com qtdDisponivel > 0').to.exist);\nif (l) {\n  ['codItem','codDep','lote','serie','idCcusto'].forEach(k => pm.collectionVariables.set(k, l[k] || ''));\n  const p = (l.pallets || []).find(x => x.qtdDisponivel > 0);\n  pm.collectionVariables.set('pallet', p ? String(p.pallet) : '');\n  console.log('Linha escolhida', l);\n}",
         'ex' => [['Saldo detalhado', 200, $exSaldo], ['Usuário sem acesso à empresa', 400, $exSaldoSemAcesso]]]),
    req('2. Incluir pedido com a linha escolhida', 'POST', 'pedido',
        ['ambiente' => $A, 'pedido' => [['idEmp' => $E, 'nrPedido' => '{{nrPedidoPortal}}', 'nrPedidoEcom' => '{{nrPedidoPortal}}', 'idCli' => '{{idCli}}',
          'nomeCliente' => '{{docCliente}}', 'daEntrega' => '{{dataEntrega}}', 'codDepos' => '{{codDep}}', 'obs' => 'Pedido de teste via Postman', 'validaEstoque' => true,
          'itemPedido' => [['seq' => 1, 'codItem' => '{{codItem}}', 'lote' => '{{lote}}', 'serie' => '{{serie}}', 'idCcusto' => '{{idCcusto}}', 'codDep' => '{{codDep}}', 'pallet' => '{{pallet}}', 'qtd' => 1, 'idUn' => 'UN']]]]],
        "Pedido montado com a chave escolhida no passo 1. Com `idCcusto`/`serie`/`pallet` o WMS valida igual à tela de pedido (saldo da chave, lote vencido/bloqueado).",
        ['pre' => "pm.collectionVariables.set('nrPedidoPortal', 'PTL-' + Date.now());\n// data de entrega = hoje + 2 dias (AAAA-MM-DD)\nconst d = new Date(Date.now() + 2*86400000).toISOString().slice(0,10);\npm.collectionVariables.set('dataEntrega', d);",
         'test' => $testOk . "\npm.test('gravado', () => pm.expect(pm.response.json().msg).to.include('Gravado'));",
         'ex' => [['Gravado', 200, $exPedidoOk], ['Sem saldo', 400, $exPedidoSemSaldo]]]),
    req('3. Situação do pedido', 'GET', 'pedido',
        ['ambiente' => $A, 'consulta' => [['idEmp' => $E, 'nrPedidoEcom' => '{{nrPedidoPortal}}']]],
        "Situação: PENDENTE, SEPARACAO, CONFERENCIA, EXPEDICAO, FINALIZADO ou CANCELADO (+ `situacaoDetalhe` e `etapas`).",
        ['test' => $testOk . "\nconst p = ((pm.response.json().msg || [])[0] || {}).pedidos || [];\npm.test('pedido encontrado', () => pm.expect(p.length).to.be.above(0));\nif (p[0]) console.log('Situação:', p[0].situacao, '-', p[0].situacaoDesc);",
         'ex' => [['Em conferência', 200, $exSituacao]]]),
    req('4. NF de saída + XML do pedido', 'GET', 'nfs',
        ['ambiente' => $A, 'consulta' => [['idEmp' => $E, 'idPedido' => '{{nrPedidoPortal}}']], 'incluirXml' => true, 'formatoXml' => 'texto'],
        "Só traz nota depois que o ERP faturou e enviou a NF (POST /nfs). Antes disso `encontrado: false`.",
        ['test' => "pm.test('HTTP 200', () => pm.response.to.have.status(200));", 'ex' => [['NF com XML', 200, $exNfs]]]),
  ]];

// ---------------- demais pastas ----------------
$saldo = ['name' => 'Saldo', 'item' => [
  req('Saldo detalhado (lote, série, C.Custo, pallet, validade)', 'GET', 'saldo',
      ['ambiente' => $A, 'filtro' => ['idEmp' => $E, 'codItem' => ['PRD00001', 'PRD00002'], 'idCcusto' => 'PROJETO-A', 'somenteDisponivel' => true, 'incluirVencidos' => true, 'incluirPallets' => true, 'pagina' => 1, 'porPagina' => 100]],
      'Modo detalhado. Filtros aceitam texto ou lista: codItem, codDep, lote, serie, idCcusto, pallet.', ['test' => $testOk, 'ex' => [['Saldo detalhado', 200, $exSaldo]]]),
  req('Saldo simples (por posição)', 'GET', 'saldo',
      ['ambiente' => $A, 'saldo' => [['codItem_de' => '', 'codItem_ate' => 'ZZZZZZZZ', 'data_de' => '2026-01-01 00:00:00', 'data_ate' => '2026-12-31 23:59:59', 'listaSomenteQtd' => true, 'reg_pag' => 100, 'pag' => 1]]],
      'Modo de sempre: uma linha por posição.'),
]];
$pedido = ['name' => 'Pedido', 'item' => [
  req('Incluir pedido (lote / série / C.Custo)', 'POST', 'pedido',
      ['ambiente' => $A, 'pedido' => [['idEmp' => $E, 'nrPedido' => 'PTL-000123', 'nrPedidoEcom' => 'PTL-000123', 'nrPedidoErp' => '45871', 'idCli' => '1050', 'nomeCliente' => '12.345.678/0001-90',
        'daPedido' => '2026-11-12', 'daEntrega' => '2026-11-14', 'codDepos' => 'ARM', 'obs' => 'Entregar no recebimento', 'validaEstoque' => true,
        'cliente' => [['codigo' => '1050', 'tipo' => 'J', 'nome' => 'CLIENTE A LTDA', 'doc' => '12.345.678/0001-90', 'ie' => 'ISENTO', 'endereco' => 'Rua Exemplo', 'nrEnd' => '100', 'bairro' => 'Centro', 'cep' => '01000-000', 'cidade' => 'Sao Paulo', 'estado' => 'SP']],
        'itemPedido' => [['seq' => 1, 'codItem' => 'PRD00001', 'lote' => 'L2401', 'idCcusto' => 'PROJETO-A', 'pallet' => 40196, 'qtd' => 4, 'idUn' => 'UN'],
                         ['seq' => 2, 'codItem' => 'PRD00002', 'lote' => 'L2390', 'serie' => '', 'idCcusto' => 'PROJETO-A', 'qtd' => 10, 'idUn' => 'UN']]]]],
      'Um item por combinação de lote/série/C.Custo, cada um com seq próprio.', ['ex' => [['Gravado', 200, $exPedidoOk], ['Sem saldo', 400, $exPedidoSemSaldo]]]),
  req('Incluir pedido (formato clássico)', 'POST', 'pedido',
      ['ambiente' => $A, 'pedido' => [['idEmp' => $E, 'nrPedido' => '00074', 'idCli' => '002', 'nomeCliente' => '12345678901', 'daEntrega' => '2026-11-19', 'daPedido' => '2026-11-12',
        'qtdSku' => 1, 'qtdPc' => 5, 'obs' => 'OBS PEDIDO', 'nrColeta' => '516FP', 'validaEstoque' => true,
        'itemPedido' => [['nrEntrega' => '1', 'seq' => 10, 'seqRec' => 10, 'codItem' => 'PRD00001', 'lote' => '', 'qtd' => 5, 'idUn' => 'UN', 'obsIt' => '']],
        'volume' => [['seq' => 1, 'barcode' => 'VOL0001', 'peso' => 1.2, 'altura' => 0.2, 'largura' => 0.3, 'comprimento' => 0.4, 'obs' => '']]]]],
      'Payload de sempre (sem série/C.Custo): validação simples por SKU + lote.'),
  req('Consultar pedido por número (sem idCli)', 'GET', 'pedido',
      ['ambiente' => $A, 'pedido' => [['idEmp' => $E, 'nrPedido' => 'PTL-000123'], ['idEmp' => $E, 'nrPedidoErp' => '45871'], ['idEmp' => $E, 'nrPedidoEcom' => 'PTL-000123']]],
      'Modo 1: detalhe com picking/packing/expedição, lotes conferidos, peso e cubagem. idCli é opcional.', ['test' => $testOk]),
  req('Listar pedidos por período', 'GET', 'pedido',
      ['ambiente' => $A, 'filtro' => ['idEmp' => $E, 'dataIni' => '2026-11-01', 'dataFim' => '2026-11-12', 'tipoData' => 'inclusao', 'pagina' => 1, 'porPagina' => 50]],
      'Modo 2: tipoData = inclusao | pedido | entrega. Máximo 100 por página.', ['test' => $testOk]),
  req('Situação do pedido', 'GET', 'pedido',
      ['ambiente' => $A, 'consulta' => [['idEmp' => $E, 'idPedido' => 'PTL-000123'], ['idEmp' => $E, 'nrPedidoErp' => '45871']]],
      'Modo 3: situação, etapas e NFs ligadas.', ['test' => $testOk, 'ex' => [['Em conferência', 200, $exSituacao]]]),
  req('Cancelar pedido', 'DELETE', 'pedido',
      ['ambiente' => $A, 'pedido' => [['idEmp' => $E, 'nrPedido' => 'PTL-000123']]],
      'Mesmo efeito do botão Cancelar do WMS (gera NF de devolução DEV se já separado). Pedido expedido não cancela.'),
  req('Gerar separação (OS)', 'POST', 'separaPedido',
      ['ambiente' => $A, 'pedido' => [['idEmp' => $E, 'nrPedido' => 'PTL-000123', 'prioridade' => '1', 'deposito' => 'ARM']]],
      'Gera as OS de separação respeitando lote, série e centro de custo do item.'),
]];
$nfs = ['name' => 'Nota fiscal de saída', 'item' => [
  req('Enviar NF de saída (com XML)', 'POST', 'nfs',
      ['ambiente' => $A, 'nota' => [['idEmp' => $E, 'nrNota' => '000456', 'serie' => '1', 'idCliente' => 1050, 'nrPedido' => 'PTL-000123', 'daEmissao' => '2026-11-12',
        'naturOperacao' => '5102', 'chaveNfe' => '35261112345678000190550010000004561000004561', 'daAutNfe' => '2026-11-12', 'vlTotalNf' => 520.40, 'vlIpi' => 0, 'vlIcms' => 62.45,
        'xmlNfe' => '<?xml version="1.0" encoding="UTF-8"?><nfeProc ...>...</nfeProc>',
        'itemNota' => [['seq' => 1, 'idProduto' => 'PRD00001', 'descProduto' => 'PRODUTO EXEMPLO 10MG', 'unMedida' => 'UN', 'quantidade' => 4, 'vlUnit' => 130.10, 'vlTotal' => 520.40, 'vlIpi' => 0, 'vlIcms' => 62.45, 'naturOperacaoIt' => '5102']]]]],
      'nrPedido liga a NF ao pedido (nº do WMS ou do ERP). xmlNfe aceita XML ou base64.'),
  req('Consultar NF + XML pelo pedido', 'GET', 'nfs',
      ['ambiente' => $A, 'consulta' => [['idEmp' => $E, 'nrPedidoEcom' => 'PTL-000123']], 'incluirXml' => true, 'formatoXml' => 'texto', 'incluirItens' => true],
      'formatoXml: texto (padrão, XML puro) ou base64. Sem itens na tabela, os itens vêm do XML (origemItens = xml).', ['ex' => [['NF com XML', 200, $exNfs]]]),
  req('Consultar NF por chave (XML em base64)', 'GET', 'nfs',
      ['ambiente' => $A, 'consulta' => [['idEmp' => $E, 'chaveNfe' => '35261112345678000190550010000004561000004561']], 'formatoXml' => 'base64'],
      'base64 preserva o arquivo byte a byte (assinatura).'),
  req('Cancelar NF de saída', 'DELETE', 'nfs',
      ['ambiente' => $A, 'nota' => [['idEmp' => $E, 'nrNota' => '000456', 'serie' => '1', 'idCliente' => 1050]]], 'Marca a NF e os itens como cancelados.'),
]];
$nfe = ['name' => 'Nota fiscal de entrada', 'item' => [
  req('Enviar NF de entrada', 'POST', 'nfe',
      ['ambiente' => $A, 'nota' => [['idEmp' => $E, 'nrNota' => '000789', 'serie' => '1', 'idFornecedor' => 2001, 'daEmissao' => '2026-11-10', 'naturOperacao' => '1102',
        'chaveNfe' => '35261198765432000110550010000007891000007891', 'daAutNfe' => '2026-11-10', 'vlTotalNf' => 1250.00, 'vlIpi' => 0, 'vlIcms' => 150.00,
        'itemNota' => [['seq' => 1, 'idProduto' => 'PRD00001', 'unMedida' => 'UN', 'quantidade' => 100, 'vlUnit' => 12.50, 'vlTotal' => 1250.00, 'vlIpi' => 0, 'vlIcms' => 150.00,
                        'naturOperacaoIt' => '1102', 'lote' => 'L2501', 'ValidadeLote' => '2027-06-30', 'serie' => '']]]]],
      'Fornecedor por idFornecedor (ou docFornecedor = CNPJ). Item aceita lote, ValidadeLote e serie.'),
  req('Consultar recebimento da NF de entrada', 'GET', 'nfe',
      ['ambiente' => $A, 'nota' => [['idEmp' => $E, 'nrNota' => '000789', 'serie' => '1', 'idFornecedor' => 2001]]], 'Itens recebidos/conferidos com lote, validade, operador e datas.'),
]];
$op = ['name' => 'Ordem de produção', 'item' => [
  req('Criar e liberar OP', 'POST', 'ordemProducao',
      ['ambiente' => $A, 'ordens' => [['idEmp' => $E, 'origem' => 'ERP', 'idOrigem' => '98765', 'codigoOrigem' => 'OP-2026-0042', 'codItemProd' => 'ACAB001', 'descProd' => 'PRODUTO ACABADO 1',
        'qtdPlanejada' => 500, 'idUnid' => 'KG', 'prioridade' => 5, 'dtNecessidade' => '2026-11-13 08:00:00', 'codDepDest' => 'PRO', 'posDest' => 'MAQ_01', 'liberar' => true,
        'itens' => [['seq' => 1, 'codItem' => 'INS001', 'qtd' => 250, 'idUnid' => 'KG', 'codDepOri' => 'ARM', 'idOrigemItem' => 'e-1'],
                    ['seq' => 2, 'codItem' => 'INS002', 'qtd' => 40, 'idUnid' => 'KG', 'pci' => 'L555', 'idOrigemItem' => 'e-2'],
                    ['seq' => 3, 'codItem' => 'AGUA', 'qtd' => 200, 'idUnid' => 'L', 'controlaWms' => 0, 'idOrigemItem' => 'e-3']]]]],
      'Chave: origem + idOrigem (reenviar atualiza enquanto Aberta).'),
  req('Encerrar OP (consumo)', 'POST', 'ordemProducao',
      ['ambiente' => $A, 'ordens' => [['idEmp' => $E, 'origem' => 'ERP', 'idOrigem' => '98765', 'acao' => 'encerrar', 'qtdProduzida' => 480, 'limitarAoEntregue' => true,
        'consumos' => [['idOrigemItem' => 'e-1', 'qtd' => 242], ['idOrigemItem' => 'e-2', 'qtd' => 39.5]]]]],
      'Baixa o consumo do depósito fabril.'),
  req('Consultar OP', 'GET', 'ordemProducao', ['ambiente' => $A, 'idEmp' => $E, 'origem' => 'ERP', 'idOrigem' => '98765'], 'Também aceita idOp, ou lista por status/dataIni/dataFim/pagina.'),
  req('Cancelar OP', 'DELETE', 'ordemProducao', ['ambiente' => $A, 'ordens' => [['idEmp' => $E, 'origem' => 'ERP', 'idOrigem' => '98765', 'motivo' => 'Cancelada no ERP']]], ''),
]];
$cad = ['name' => 'Cadastros e estoque', 'item' => [
  req('Produto (incluir/atualizar)', 'POST', 'produto',
      ['ambiente' => $A, 'produtos' => [['idEmp' => $E, 'idItem' => 'PRD00001', 'barcode' => '7890000000017', 'descItem' => 'PRODUTO EXEMPLO 10MG', 'ativo' => true,
        'peso' => 0.150, 'altura' => 0.10, 'largura' => 0.05, 'comprimento' => 0.12, 'un' => 'UN', 'ncm' => '30049099', 'urlImg' => 'https://exemplo.com/produto.jpg']]], ''),
  req('Emitente (cliente/fornecedor)', 'POST', 'emitente',
      ['ambiente' => $A, 'emitentes' => [['idEmp' => $E, 'codigo' => '1050', 'nome' => 'CLIENTE A LTDA', 'doc' => '12345678000190', 'tipo' => 'J', 'ie' => 'ISENTO',
        'endereco' => 'Rua Exemplo', 'nrEnd' => '100', 'bairro' => 'Centro', 'cidade' => 'Sao Paulo', 'estado' => 'SP', 'cep' => '01000000']]], ''),
  req('Consultar emitente', 'GET', 'emitente', ['ambiente' => $A, 'emitentes' => [['idEmp' => $E, 'docFiscal' => '12345678000190']]], 'Por docFiscal ou idEmitente.'),
  req('Consultar posições', 'GET', 'posicao',
      ['ambiente' => $A, 'posicao' => ['posicao_de' => '', 'posicao_ate' => 'ZZZZZZZZ', 'somenteVazias' => false, 'somenteAtivas' => true, 'reg_pag' => 300, 'pag' => 1]], ''),
  req('Movimentação de estoque', 'POST', 'movimentacao',
      ['ambiente' => $A, 'movimentacao' => ['tipoOperacao' => 1, 'item' => 'PRD00001', 'posicao' => 'A01-01-A', 'quantidade' => 10, 'deposito' => 'ARM',
        'lote' => 'L2401', 'volume' => '', 'observacao' => 'Ajuste via API', 'centroCusto' => 'PROJETO-A']], 'Ver tipos de operação na página Movimentação.'),
  req('Ordem de serviço (armazenagem)', 'POST', 'os',
      ['ambiente' => $A, 'os' => [['idEmp' => $E, 'codItem' => 'PRD00001', 'qtd' => 10, 'idAtiv' => 'ARM', 'idUnid' => 'UN', 'posOrig' => 'REC01', 'user' => 'integracao',
        'depOrig' => 'ARM', 'lote' => 'L2401', 'pedido' => '', 'etiqueta' => '', 'nrNf' => '000789']]], ''),
]];

$colecao = [
  'info' => ['_postman_id' => '6f1d2b7a-1c3e-4d5f-9a8b-2026a11a12b1', 'name' => 'AWTP · WMS AWMaterial API v2',
             'description' => "Collection oficial da API v2 do WMS AWMaterial (AWTP).\n\n**Antes de usar:** importe também um dos ambientes (Homologação ou Produção) e preencha `ambiente`, `usuario`, `senha` e `idEmp`.\n\nTodas as chamadas usam Basic Auth (herdado da collection) e o campo `ambiente` no corpo JSON, inclusive os GET.\n\nDocumentação: https://github.com/AWTPConnect/api/wiki/WMS",
             'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json'],
  'auth' => ['type' => 'basic', 'basic' => [['key' => 'username', 'value' => '{{usuario}}', 'type' => 'string'], ['key' => 'password', 'value' => '{{senha}}', 'type' => 'string']]],
  'item' => [$fluxo, $saldo, $pedido, $nfs, $nfe, $op, $cad],
  'variable' => array_map(fn($k) => ['key' => $k[0], 'value' => $k[1], 'type' => 'string'], [
    ['baseUrl', 'https://apphom.awmaterial.com.br/api/v2'], ['idCcusto', ''], ['idCli', '1050'], ['docCliente', '12345678000190'],
    ['codItem', ''], ['codDep', ''], ['lote', ''], ['serie', ''], ['pallet', ''], ['nrPedidoPortal', ''], ['dataEntrega', ''],
  ]),
];
$ambientes = [
  'AWTP-WMS-Homologacao' => 'https://apphom.awmaterial.com.br/api/v2',
  'AWTP-WMS-Producao'    => 'https://app.awmaterial.com.br/api/v2',
];
@mkdir($dir . '/postman', 0777, true);
file_put_contents($dir . '/postman/AWTP-WMS-API-v2.postman_collection.json', json_encode($colecao, $J));
foreach ($ambientes as $nome => $base) {
  $env = ['id' => md5($nome), 'name' => str_replace('-', ' ', $nome), '_postman_variable_scope' => 'environment',
          'values' => [['key' => 'baseUrl', 'value' => $base, 'type' => 'default', 'enabled' => true],
                       ['key' => 'ambiente', 'value' => '', 'type' => 'default', 'enabled' => true],
                       ['key' => 'usuario', 'value' => '', 'type' => 'default', 'enabled' => true],
                       ['key' => 'senha', 'value' => '', 'type' => 'secret', 'enabled' => true],
                       ['key' => 'idEmp', 'value' => '1', 'type' => 'default', 'enabled' => true]]];
  file_put_contents($dir . '/postman/' . $nome . '.postman_environment.json', json_encode($env, $J));
}
echo "ok\n";
