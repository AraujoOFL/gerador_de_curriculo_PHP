<?php
// index.php
// Mostra formulário (GET) e gera currículo (POST).
function e($v) { return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8'); }

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
?>
<!doctype html>
<html lang="pt-br ">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerador de Currículos - Projeto</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body style="background-color: rgba(200, 200, 200, 1)">
  <div class="container py-4">
    <header class="mb-4">
      <h1 class="h3 text-center">Gerador de Currículos</h1>
    </header>

<?php if (!$isPost): ?>
    <!-- FORMULÁRIO -->
    <form id="cvForm" method="post" action="" enctype="multipart/form-data">
      <div class="row g-3">

        <div class="col-md-6">
          <div class="card shadow-sm p-3 mb-6">
            <label class="form-label">Nome completo</label>
            <input name="nome" required class="form-control" placeholder="Ex: João da Silva">
          </div>
        </div>

        <div class="col-md-3">
          <div class="card shadow-sm p-3">
            <label class="form-label">Data de nascimento</label>
            <input name="data_nascimento" type="date" class="form-control">
          </div>
        </div>

        <div class="col-md-3">
          <div class="card shadow-sm p-3">
            <label class="form-label">Idade</label>
            <input name="idade" type="number" min="0" class="form-control">
          </div>
        </div>

        <div class="col-md-6">
          <div class="card shadow-sm p-3">
            <label class="form-label">E-mail</label>
            <input name="email" type="email" class="form-control">
          </div>
        </div>

        <div class="col-md-6">
          <div class="card shadow-sm p-3">
            <label class="form-label">Telefone</label>
            <input name="telefone" class="form-control" placeholder="(00) 0 0000-0000" maxlength="9">
          </div>
        </div>

        <div class="col-md-6">
          <div class="card shadow-sm p-3">
            <label class="form-label">Foto</label>
            <input type="file" name="foto" accept="image/*" class="form-control">
          </div>
        </div>

        <div class="col-12">
          <div class="card shadow-sm p-3">
            <label class="form-label">Resumo profissional (breve)</label>
            <textarea name="resumo" rows="3" class="form-control" placeholder="Resumo curto sobre você"></textarea>
          </div>
        </div>

        <!-- Experiências -->
        <div class="col-12">
          <div class="card shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h5 class="mb-0">Experiência profissional</h5>
              <button id="addExp" type="button" class="btn btn-sm btn-outline-primary"> + </button>
            </div>
            <div id="experiencias">
              <div class="exp-item mb-2 border rounded p-2 shadow-sm">
                <div class="row g-2">
                  <div class="col-md-6">
                    <input name="exp_empresa[]" class="form-control" placeholder="Empresa">
                  </div>
                  <div class="col-md-4">
                    <input name="exp_cargo[]" class="form-control" placeholder="Cargo">
                  </div>
                  <div class="col-md-2">
                    <input name="exp_periodo[]" class="form-control" placeholder="Período">
                  </div>
                  <div class="col-12 mt-2">
                    <input name="exp_desc[]" class="form-control" placeholder="Descrição curta">
                  </div>
                  <div class="col-12 mt-2 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-exp">Remover</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Referências -->
        <div class="col-12">
          <div class="card shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h5 class="mb-0">Referências pessoais</h5>
              <button id="addRef" type="button" class="btn btn-sm btn-outline-primary"> + </button>
            </div>
            <div id="referencias">
              <div class="ref-item mb-2 border rounded p-2 shadow-sm">
                <div class="row g-2">
                  <div class="col-md-6">
                    <input name="ref_nome[]" class="form-control" placeholder="Nome da referência">
                  </div>
                  <div class="col-md-6">
                    <input name="ref_contato[]" class="form-control" placeholder="Contato (tel/email)">
                  </div>
                  <div class="col-12 mt-2 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-ref">Remover</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Educação -->
        <div class="col-md-8">
          <div class="card shadow-sm p-3">
            <label class="form-label">Formação / Curso</label>
            <input name="formacao" class="form-control" placeholder="Ex: Bacharel em Sistemas de Informação">
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <label class="form-label">Instituição</label>
            <input name="instituicao" class="form-control" placeholder="Nome da instituição">
          </div>
        </div>

        <div class="col-12 text-end">
          <button type="submit" class="btn btn-success">Gerar Currículo</button>
        </div>
      </div>
    </form>

<?php else:
// TRATAMENTO DO POST
$nome = e($_POST['nome'] ?? '');
$data_nasc = e($_POST['data_nascimento'] ?? '');
$idade = e($_POST['idade'] ?? '');
$email = e($_POST['email'] ?? '');
$telefone = e($_POST['telefone'] ?? '');
$resumo = nl2br(e($_POST['resumo'] ?? ''));

// Upload da foto
$foto = '';
if (!empty($_FILES['foto']['name'])) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $fotoPath = $uploadDir . basename($_FILES['foto']['name']);
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $fotoPath)) {
        $foto = $fotoPath;
    }
}

// Arrays
$exp_empresa = $_POST['exp_empresa'] ?? [];
$exp_cargo = $_POST['exp_cargo'] ?? [];
$exp_periodo = $_POST['exp_periodo'] ?? [];
$exp_desc = $_POST['exp_desc'] ?? [];
$ref_nome = $_POST['ref_nome'] ?? [];
$ref_contato = $_POST['ref_contato'] ?? [];
$formacao = e($_POST['formacao'] ?? '');
$instituicao = e($_POST['instituicao'] ?? '');

// Função extra
function esc_arr($v){ return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8'); }
?>
    <!-- Visualização -->
    <div class="card shadow p-4 mb-3">
      <div class="d-flex justify-content-between">
        <h2 class="h4 mb-0"><?= e($nome) ?: 'Nome não informado' ?></h2>
        <div>
          <button class="btn btn-outline-secondary me-2" onclick="window.history.back()">Editar</button>
          <button class="btn btn-primary" onclick="window.print()">Imprimir / Baixar PDF</button>
        </div>
      </div>

      <div class="row mt-3">
        <div class="col-md-4 text-center">
          <?php if ($foto): ?>
            <img src="<?= $foto ?>" class="img-fluid rounded shadow-sm mb-2" alt="Foto" style="max-height:200px;">
          <?php else: ?>
            <div class="text-muted fst-italic">Sem foto</div>
          <?php endif; ?>
          <ul class="list-unstyled mt-3">
            <li><strong>Data de nascimento:</strong> <?= e($data_nasc) ?></li>
            <li><strong>Idade:</strong> <?= e($idade) ?></li>
            <li><strong>E-mail:</strong> <?= e($email) ?></li>
            <li><strong>Telefone:</strong> <?= e($telefone) ?></li>
          </ul>
        </div>
        <div class="col-md-8">
          <h5>Resumo</h5>
          <p><?= $resumo ?: '<span class="text-muted">Nenhum resumo fornecido.</span>' ?></p>
        </div>
      </div>

      <hr>
      <h5>Experiência profissional</h5>
      <?php
      $hasExp = false;
      for ($i=0; $i < max(count($exp_empresa), count($exp_cargo), count($exp_periodo)); $i++):
        $empresa = esc_arr($exp_empresa[$i] ?? '');
        $cargo = esc_arr($exp_cargo[$i] ?? '');
        $periodo = esc_arr($exp_periodo[$i] ?? '');
        $desc = nl2br(esc_arr($exp_desc[$i] ?? ''));
        if ($empresa || $cargo || $periodo || $desc) $hasExp = true;
      ?>
        <?php if ($empresa || $cargo || $periodo || $desc): ?>
          <div class="mb-2 p-2 border rounded shadow-sm">
            <strong><?= $cargo ?: 'Cargo não informado' ?></strong>
            <?php if ($empresa): ?><div class="text-muted small"><?= $empresa ?> — <?= $periodo ?></div><?php endif; ?>
            <?php if ($desc): ?><p class="mb-0"><?= $desc ?></p><?php endif; ?>
          </div>
        <?php endif; ?>
      <?php endfor;
      if (!$hasExp): ?>
        <p class="text-muted">Nenhuma experiência adicionada.</p>
      <?php endif; ?>

      <hr>
      <h5>Formação</h5>
      <p><?= $formacao ? "<strong>$formacao</strong><br><small class='text-muted'>$instituicao</small>" : '<span class="text-muted">Nenhuma formação informada.</span>' ?></p>

      <hr>
      <h5>Referências</h5>
      <?php
      $hasRef = false;
      for ($i=0; $i < count($ref_nome); $i++):
        $rnome = esc_arr($ref_nome[$i] ?? '');
        $rcont = esc_arr($ref_contato[$i] ?? '');
        if ($rnome || $rcont) $hasRef = true;
      ?>
        <?php if ($rnome || $rcont): ?>
          <div class="mb-1 p-2 border rounded shadow-sm">
            <strong><?= $rnome ?: 'Nome' ?></strong> — <span class="small"><?= $rcont ?: '' ?></span>
          </div>
        <?php endif; ?>
      <?php endfor;
      if (!$hasRef): ?>
        <p class="text-muted">Nenhuma referência adicionada.</p>
      <?php endif; ?>
    </div>
<?php endif; ?>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="modelos\app.js"></script>
</body>
</html>
