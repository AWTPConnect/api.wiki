<?php
// Gera img/wms-fluxo.svg (fluxo animado do WMS com os endpoints de cada etapa)
$W = 1320; $H = 600;
$col = fn($i) => 60 + 180 * $i;
$rows = ['e1' => 80, 'e2' => 165, 'w1' => 268, 'w2' => 360, 't' => 475];
$bw = 150; $bh = 50;
$box = [
  'pc'   => [0, 'e1', 'Pedido de compra',      'planejamento',          'in'],
  'rf'   => [1, 'e1', 'Recebimento fiscal',    'POST /nfe',             'in'],
  'sal'  => [2, 'e1', 'Saldo disponível',      'GET /saldo',            'in'],
  'fat'  => [5, 'e1', 'Faturamento (NF-e)',    'POST /nfs + xmlNfe',    'out'],
  'bo'   => [6, 'e1', 'Acompanhamento',        'GET /pedido · /nfs',    'out'],
  'pv'   => [2, 'e2', 'Pedido de venda',       'POST /pedido',          'out'],
  'op'   => [3, 'e2', 'Ordem de produção',     'POST /ordemProducao',   'op'],
  'enc'  => [4, 'e2', 'Apontamento/consumo',   'acao: encerrar',        'op'],
  'rfi'  => [0, 'w1', 'Recebimento físico',    'coletor',               'in'],
  'arm'  => [1, 'w1', 'Armazenagem',           'POST /os',              'in'],
  'maq'  => [4, 'w1', 'Entrega na máquina',    'OS OP-<id>',            'op'],
  'sep'  => [2, 'w2', 'Separação (OS)',        'POST /separaPedido',    'out'],
  'pic'  => [3, 'w2', 'Picking',               'coletor',               'out'],
  'conf' => [5, 'w2', 'Conferência/packing',   'coletor',               'out'],
  'exp'  => [6, 'w2', 'Expedição',             'GET /pedido situação',  'out'],
  'oco'  => [4, 't',  'Ocorrências',           'OCOREN',                'tr'],
  'cnb'  => [5, 't',  'Conhecimento',          'CONEMB / CT-e',         'tr'],
  'con'  => [6, 't',  'Conciliação de frete',  'TMS',                   'tr'],
];
$conn = [
  ['in',  'M210 105 H234'], ['in', 'M390 105 H414'], ['in', 'M135 130 V262'], ['in', 'M210 293 H234'],
  ['in',  'M390 293 H405 V122 H414'],
  ['out', 'M495 130 V159'], ['out', 'M495 215 V354'], ['out', 'M570 385 H594'], ['out', 'M750 385 H819'],
  ['out', 'M885 385 H954'], ['out', 'M1035 360 V136'], ['out', 'M1110 105 H1134'], ['out', 'M1110 385 H1134'],
  ['tr',  'M1215 410 V455 H855 V469'], ['tr', 'M930 500 H954'], ['tr', 'M1110 500 H1134'], ['tr', 'M1290 500 H1305 V112 H1296'],
  ['op',  'M675 215 V232 H530 V354'], ['op', 'M855 355 V324'], ['op', 'M855 268 V221'],
];
$tokens = [
  ['in',  'M135 105 H495', 5, 0], ['in', 'M135 130 V293 H405 V122 H495', 7, 1.5],
  ['out', 'M495 130 V385 H1035 V105 H1215', 9, 0.5], ['out', 'M1110 385 H1215 V455 H855 V500 H1305 V105 H1215', 9, 4],
  ['op',  'M675 215 V232 H530 V385 H855 V190', 8, 2],
];
$e = fn($s) => htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
$o = [];
$o[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$W.' '.$H.'" width="'.$W.'" height="'.$H.'" role="img" aria-labelledby="t d" font-family="Segoe UI, Helvetica, Arial, sans-serif">';
$o[] = '<title id="t">Fluxo do WMS AWMaterial e endpoints da API</title>';
$o[] = '<desc id="d">Entrada: pedido de compra, recebimento fiscal (POST /nfe), recebimento físico, armazenagem (POST /os), saldo (GET /saldo). Saída: pedido de venda (POST /pedido), separação (POST /separaPedido), picking, conferência, faturamento (POST /nfs), expedição e acompanhamento (GET /pedido, GET /nfs). Produção: ordem de produção (POST /ordemProducao), separação, entrega na máquina, apontamento. Transporte: ocorrências, conhecimento e conciliação de frete.</desc>';
$o[] = '<style>
:root{--bg:#ffffff;--lane:#f6f8fa;--lane2:#eef1f5;--line:#d0d7de;--box:#ffffff;--txt:#1f2328;--sub:#59636e;--chip:#eaeef2;--in:#16a34a;--out:#2563eb;--op:#ea580c;--tr:#7c3aed}
@media (prefers-color-scheme: dark){:root{--bg:#0d1117;--lane:#161b22;--lane2:#11161d;--line:#30363d;--box:#1c2128;--txt:#e6edf3;--sub:#9198a1;--chip:#262c36}}
.bg{fill:var(--bg)} .lane{fill:var(--lane)} .lane2{fill:var(--lane2)} .sep{stroke:var(--line)}
.lbl{fill:var(--sub);font-size:13px;font-weight:600;letter-spacing:.5px}
.box{fill:var(--box);stroke-width:1.6} .tt{fill:var(--txt);font-size:12.5px;font-weight:600}
.chip{fill:var(--chip)} .ct{fill:var(--sub);font-size:10px;font-family:Consolas,Menlo,monospace}
.c{fill:none;stroke-width:2;stroke-dasharray:6 5;animation:flui 1.2s linear infinite}
@keyframes flui{to{stroke-dashoffset:-11}}
.in{stroke:var(--in)} .out{stroke:var(--out)} .op{stroke:var(--op)} .tr{stroke:var(--tr)}
.fin{fill:var(--in)} .fout{fill:var(--out)} .fop{fill:var(--op)} .ftr{fill:var(--tr)}
.h1{fill:var(--txt);font-size:17px;font-weight:700} .lg{fill:var(--sub);font-size:12px}
@media (prefers-reduced-motion: reduce){.c{animation:none}}
</style>';
$o[] = '<defs>';
foreach (['in','out','op','tr'] as $t) {
  $o[] = '<marker id="a-'.$t.'" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0 0L10 5L0 10z" class="f'.$t.'"/></marker>';
}
$o[] = '</defs>';
$o[] = '<rect class="bg" width="'.$W.'" height="'.$H.'" rx="12"/>';
$o[] = '<text x="24" y="32" class="h1">WMS AWMaterial — fluxo e endpoints da API</text>';
foreach ([['in','Entrada'],['out','Saída (pedido)'],['op','Produção'],['tr','Transporte']] as $i => [$t,$n]) {
  $x = 640 + $i*150;
  $o[] = '<circle cx="'.$x.'" cy="27" r="6" class="f'.$t.'"/><text x="'.($x+12).'" y="31" class="lg">'.$e($n).'</text>';
}
$o[] = '<rect class="lane" x="10" y="50" width="'.($W-20).'" height="190"/>';
$o[] = '<rect class="lane2" x="10" y="240" width="'.($W-20).'" height="200"/>';
$o[] = '<rect class="lane" x="10" y="440" width="'.($W-20).'" height="150"/>';
$o[] = '<line class="sep" x1="10" x2="'.($W-10).'" y1="240" y2="240"/><line class="sep" x1="10" x2="'.($W-10).'" y1="440" y2="440"/><line class="sep" x1="44" x2="44" y1="50" y2="590"/>';
$o[] = '<text class="lbl" transform="translate(32 145) rotate(-90)" text-anchor="middle">ERP / PORTAL</text>';
$o[] = '<text class="lbl" transform="translate(32 340) rotate(-90)" text-anchor="middle">WMS</text>';
$o[] = '<text class="lbl" transform="translate(32 515) rotate(-90)" text-anchor="middle">TRANSPORTE</text>';
foreach ($conn as [$t, $d]) {
  $o[] = '<path d="'.$d.'" class="c '.$t.'" marker-end="url(#a-'.$t.')"/>';
}
foreach ($box as $id => [$c, $r, $tit, $chip, $t]) {
  $x = $col($c); $y = $rows[$r]; $cx = $x + $bw/2; $cw = min($bw - 16, mb_strlen($chip) * 6.2 + 14);
  $o[] = '<g id="'.$id.'"><rect class="box '.$t.'" x="'.$x.'" y="'.$y.'" width="'.$bw.'" height="'.$bh.'" rx="9"/>'
       . '<text class="tt" x="'.$cx.'" y="'.($y+20).'" text-anchor="middle">'.$e($tit).'</text>'
       . '<rect class="chip" x="'.($cx-$cw/2).'" y="'.($y+28).'" width="'.$cw.'" height="16" rx="8"/>'
       . '<text class="ct" x="'.$cx.'" y="'.($y+40).'" text-anchor="middle">'.$e($chip).'</text></g>';
}
$o[] = '<g id="decisao"><path d="M855 355 L885 385 L855 415 L825 385 Z" class="box out"/><text class="tt" x="855" y="389" text-anchor="middle" font-size="11">OP?</text></g>';
$o[] = '<text class="ct" x="896" y="377">pedido</text><text class="ct" x="862" y="347">OP</text>';
foreach ($tokens as [$t, $d, $dur, $b]) {
  $o[] = '<circle r="6" class="f'.$t.'" opacity=".95"><animateMotion dur="'.$dur.'s" begin="'.$b.'s" repeatCount="indefinite" path="'.$d.'"/></circle>';
}
$o[] = '<text x="'.($W-24).'" y="'.($H-12).'" class="lg" text-anchor="end">AWTP · cada etapa com o endpoint da API</text>';
$o[] = '</svg>';
file_put_contents($argv[1], implode("\n", $o) . "\n");
echo "ok\n";
