<?php
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$nome = h($_POST['nome'] ?? '');
$data_nasc = h($_POST['data_nasc'] ?? '');
$idade = h($_POST['idade'] ?? '');
$email = h($_POST['email'] ?? '');
$resumo = nl2br(h($_POST['resumo'] ?? ''));
$exp_titulo = $_POST['exp_titulo'] ?? [];
$exp_empresa = $_POST['exp_empresa'] ?? [];
$exp_periodo = $_POST['exp_periodo'] ?? [];
$exp_descr = $_POST['exp_descr'] ?? [];
$forc_curso = $_POST['forc_curso'] ?? [];
$forc_instituicao = $_POST['forc_instituicao'] ?? [];
$forc_periodo = $_POST['forc_periodo'] ?? [];
$ref_nome = $_POST['ref_nome'] ?? [];
$ref_contato = $_POST['ref_contato'] ?? [];
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Currículo - <?= $nome ?></title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-inter">
<div class="max-w-3xl mx-auto bg-white p-6 mt-6 rounded shadow">
  <div class="flex justify-between items-center mb-4">
    <div>
      <h1 class="text-2xl font-bold"><?= $nome ?></h1>
      <p class="text-gray-600"><?= $email ?> | <?= $data_nasc ?> | <?= $idade ?> anos</p>
    </div>
    <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-1 rounded">Imprimir / PDF</button>
  </div>

  <?php if($resumo): ?><h2 class="text-lg font-semibold mt-4">Resumo</h2><p class="mt-1 text-gray-700"><?= $resumo ?></p><?php endif; ?>

  <?php if(count($exp_titulo)): ?><h2 class="text-lg font-semibold mt-4">Experiência Profissional</h2><?php for($i=0;$i<count($exp_titulo);$i++): ?><?php if(trim($exp_titulo[$i])||trim($exp_empresa[$i])): ?><div class="mt-2">
  <p class="font-semibold"><?= h($exp_titulo[$i]) ?> — <?= h($exp_empresa[$i]) ?></p>
  <p class="text-gray-500 text-sm"><?= h($exp_periodo[$i]??'') ?></p>
  <p class="text-gray-700 mt-1"><?= nl2br(h($exp_descr[$i]??'')) ?></p>
</div><?php endif; ?><?php endfor; ?><?php endif; ?>

  <?php if(count($forc_curso)): ?><h2 class="text-lg font-semibold mt-4">Formação</h2><?php for($i=0;$i<count($forc_curso);$i++): ?><?php if(trim($forc_curso[$i])): ?><div class="mt-2">
<p class="font-semibold"><?= h($forc_curso[$i]) ?></p>
<p class="text-gray-500 text-sm"><?= h($forc_instituicao[$i]) ?> — <?= h($forc_periodo[$i]??'') ?></p>
</div><?php endif; ?><?php endfor; ?><?php endif; ?>

  <?php if(count($ref_nome)): ?><h2 class="text-lg font-semibold mt-4">Referências</h2><ul class="list-disc pl-5 text-gray-700"><?php for($i=0;$i<count($ref_nome);$i++): ?><?php if(trim($ref_nome[$i])): ?><li><?= h($ref_nome[$i]) ?> — <?= h($ref_contato[$i]??'') ?></li><?php endif; ?><?php endfor; ?></ul><?php endif; ?>
</div>
</body>
</html>