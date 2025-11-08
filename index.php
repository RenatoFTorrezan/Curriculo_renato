<?php
?> 
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Gerador de Currículo</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="bg-gray-50 font-inter">
<nav class="bg-blue-600 p-4 text-white shadow">
  <div class="container mx-auto">
    <h1 class="text-xl font-bold">Gerador de Currículo Profissional</h1>
  </div>
</nav>
<div class="container mx-auto mt-6">
  <form id="cvForm" action="gerar.php" method="post" target="_blank" class="bg-white p-6 rounded shadow">

    <h2 class="text-lg font-semibold mb-4">Dados Pessoais</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
      <input required name="nome" type="text" placeholder="Nome completo" class="border rounded px-3 py-2 w-full">
      <input required id="data_nasc" name="data_nasc" type="date" class="border rounded px-3 py-2 w-full">
      <input id="idade" readonly placeholder="Idade" class="border rounded px-3 py-2 w-full">
      <input name="email" type="email" placeholder="Email" class="border rounded px-3 py-2 w-full md:col-span-2">
    </div>

    <div class="mb-4">
      <textarea name="resumo" placeholder="Resumo profissional" class="border rounded w-full px-3 py-2 h-24"></textarea>
    </div>

    <div class="mb-4">
      <h2 class="text-lg font-semibold mb-2">Experiências Profissionais</h2>
      <div id="experienciasList"></div>
      <button id="addExp" type="button" class="bg-blue-600 text-white px-4 py-1 rounded mt-2">+ Adicionar</button>
    </div>

    <div class="mb-4">
      <h2 class="text-lg font-semibold mb-2">Formação</h2>
      <div id="formacoesList"></div>
      <button id="addForm" type="button" class="bg-blue-600 text-white px-4 py-1 rounded mt-2">+ Adicionar</button>
    </div>

    <div class="mb-4">
      <h2 class="text-lg font-semibold mb-2">Referências</h2>
      <div id="referenciasList"></div>
      <button id="addRef" type="button" class="bg-blue-600 text-white px-4 py-1 rounded mt-2">+ Adicionar</button>
    </div>

    <div class="flex gap-2">
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Gerar Currículo</button>
      <button type="button" id="limpar" class="bg-gray-300 px-4 py-2 rounded">Limpar</button>
    </div>

  </form>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>