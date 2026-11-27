<?php
// Realizar Inscrição. [recriado]
// Etapa 1: CPF e senha (Figura 12). Etapa 2: ficha de inscrição online (Figura 7).
require __DIR__ . '/inc/bootstrap.php';

if (!edital_aberto()) {
    topo('Inscrição');
    echo '<h1>Inscrição</h1><p class="aviso aviso-erro">Não há processo classificatório com inscrições abertas.</p>';
    echo '<p><a href="' . h(url('editais.php')) . '">Ver editais</a></p>';
    rodape();
    exit;
}

$erros = [];
$etapa = isset($_SESSION['insc_cpf']) ? 2 : 1;
$d = $_POST;

// ---------- Etapa 1 ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['etapa'] ?? '') === '1') {
    csrf_verificar();
    $cpf = so_digitos($_POST['cpf'] ?? '');
    $senha = (string) ($_POST['senha'] ?? '');
    if (!cpf_valido($cpf)) {
        $erros[] = 'CPF inválido.';
    }
    if (strlen($senha) < 6) {
        $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    }
    if (!$erros) {
        $st = db()->prepare('SELECT id FROM candidatos WHERE cpf = ?');
        $st->execute([$cpf]);
        if ($st->fetch()) {
            $erros[] = 'Já existe inscrição para este CPF. Use a Área do Candidato para imprimir a 2ª via.';
        } else {
            $_SESSION['insc_cpf'] = $cpf;
            $_SESSION['insc_senha'] = password_hash($senha, PASSWORD_DEFAULT);
            redirecionar('inscricao.php');
        }
    }
    $etapa = 1;
}

if (isset($_GET['recomecar'])) {
    unset($_SESSION['insc_cpf'], $_SESSION['insc_senha']);
    redirecionar('inscricao.php');
}

// ---------- Etapa 2 ----------
$cursos = cursos(true);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['etapa'] ?? '') === '2' && $etapa === 2) {
    csrf_verificar();
    $t = fn(string $k, int $max = 255) => mb_substr(trim((string) ($d[$k] ?? '')), 0, $max);

    $nome = $t('nome');
    $nasc = data_iso($t('data_nasc', 10));
    $curso = (int) ($d['curso_id'] ?? 0);
    $idsCursos = array_column($cursos, 'id');

    if ($nome === '') $erros[] = 'Informe o nome.';
    if (!$nasc) $erros[] = 'Data de nascimento inválida (use dd/mm/aaaa).';
    if ($t('identidade', 20) === '') $erros[] = 'Informe a identidade.';
    if (!in_array($t('cidade_prova'), cfg('cidades_prova'), true)) $erros[] = 'Escolha a cidade da prova.';
    if (!in_array($t('serie_aconcluir'), cfg('series'), true)) $erros[] = 'Escolha a situação em relação ao ensino.';
    if (!in_array($curso, $idsCursos, true)) $erros[] = 'Escolha o curso.';
    if ($t('estado', 2) !== '' && !in_array($t('estado', 2), cfg('ufs'), true)) $erros[] = 'UF inválida.';
    if ($t('email', 150) !== '' && !filter_var($t('email', 150), FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
    $condEsp = ($d['condicao_especial'] ?? '0') === '1';
    if ($condEsp && $t('descricao_cond_esp') === '') $erros[] = 'Descreva a condição especial necessária.';
    if ($t('pai_nome', 250) === '' && $t('mae_nome', 250) === '') $erros[] = 'Informe ao menos um responsável.';

    // Foto 3x4 opcional (sugestão do orientador, 4ª-6ª semana do relatório)
    $foto = null;
    if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        $mime = $_FILES['foto']['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['foto']['tmp_name']) : '';
        if (!isset($tipos[$mime])) {
            $erros[] = 'A foto deve ser JPG ou PNG.';
        } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $erros[] = 'A foto deve ter no máximo 2 MB.';
        } else {
            $foto = 'uploads/fotos/' . bin2hex(random_bytes(12)) . '.' . $tipos[$mime];
        }
    }

    if (!$erros) {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'INSERT INTO candidatos (nome, senha_hash, identidade, cpf, data_nasc, endereco, numero, bairro, cidade, estado, cep,
                    ddd_telefone, telefone, ddd_celular, celular, email, serie_aconcluir, cidade_prova, curso_id,
                    condicao_especial, descricao_cond_esp, internato, foto)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            )->execute([
                $nome, $_SESSION['insc_senha'], $t('identidade', 20), $_SESSION['insc_cpf'], $nasc,
                $t('endereco'), $t('numero', 10), $t('bairro', 150), $t('cidade', 150), $t('estado', 2) ?: null,
                substr(so_digitos($t('cep', 9)), 0, 8) ?: null,
                substr(so_digitos($t('ddd_telefone', 2)), 0, 2) ?: null, $t('telefone', 10) ?: null,
                substr(so_digitos($t('ddd_celular', 2)), 0, 2) ?: null, $t('celular', 10) ?: null,
                $t('email', 150) ?: null, $t('serie_aconcluir', 30), $t('cidade_prova', 150), $curso,
                $condEsp ? 1 : 0, $condEsp ? $t('descricao_cond_esp') : null,
                ($d['internato'] ?? '0') === '1' ? 1 : 0, $foto,
            ]);
            $id = (int) $pdo->lastInsertId();

            $insResp = $pdo->prepare(
                'INSERT INTO responsaveis (candidato_id, tipo, nome, instrucao, idade, profissao, ddd_telefone, telefone, ddd_celular, celular, email)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)'
            );
            foreach (['pai', 'mae'] as $p) {
                if ($t("{$p}_nome", 250) === '') continue;
                $idade = (int) ($d["{$p}_idade"] ?? 0);
                $instr = in_array($t("{$p}_instrucao"), cfg('instrucao'), true) ? $t("{$p}_instrucao") : null;
                $insResp->execute([
                    $id, $p, $t("{$p}_nome", 250), $instr, ($idade > 0 && $idade < 120) ? $idade : null,
                    $t("{$p}_profissao", 200) ?: null,
                    substr(so_digitos($t("{$p}_ddd_telefone", 2)), 0, 2) ?: null, $t("{$p}_telefone", 10) ?: null,
                    substr(so_digitos($t("{$p}_ddd_celular", 2)), 0, 2) ?: null, $t("{$p}_celular", 10) ?: null,
                    filter_var($t("{$p}_email", 150), FILTER_VALIDATE_EMAIL) ?: null,
                ]);
            }
            if ($foto) {
                move_uploaded_file($_FILES['foto']['tmp_name'], APP_ROOT . '/' . $foto);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        unset($_SESSION['insc_cpf'], $_SESSION['insc_senha']);
        session_regenerate_id(true);
        $_SESSION['candidato_id'] = $id;
        flash('Inscrição nº ' . numero_inscricao($id) . ' realizada. Imprima a ficha e a guia de pagamento.');
        redirecionar('area.php');
    }
}

// ---------- Telas ----------
$sel = function (string $nome, array $opcoes, ?string $atual, bool $vazio = true): string {
    $html = '<select name="' . h($nome) . '" id="' . h($nome) . '">' . ($vazio ? '<option value=""></option>' : '');
    foreach ($opcoes as $v => $rot) {
        $v = is_int($v) ? $rot : $v;
        $html .= '<option value="' . h((string) $v) . '"' . ((string) $v === (string) $atual ? ' selected' : '') . '>' . h($rot) . '</option>';
    }
    return $html . '</select>';
};
$v = fn(string $k) => h((string) ($d[$k] ?? ''));

topo('Inscrição');
if ($erros): ?>
  <div class="erros"><?= implode('<br>', array_map('h', $erros)) ?></div>
<?php endif;

if ($etapa === 1): ?>
  <form method="post" class="caixa-login">
    <?= csrf_campo() ?><input type="hidden" name="etapa" value="1">
    <h2>Preencha os campos abaixo para iniciar seu cadastro</h2>
    <div class="linha"><label for="cpf">CPF:</label><input type="text" name="cpf" id="cpf" maxlength="14" value="<?= $v('cpf') ?>" required></div>
    <div class="linha"><label for="senha">Senha:</label><input type="password" name="senha" id="senha" minlength="6" required></div>
    <p class="dica">Guarde a senha: ela dá acesso à 2ª via da ficha e da guia.</p>
    <div class="botoes"><button type="submit">Prosseguir...</button></div>
  </form>
<?php else:
    $cursosOpc = array_column($cursos, 'nome', 'id');
    $instr = array_combine(cfg('instrucao'), cfg('instrucao')); ?>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_campo() ?><input type="hidden" name="etapa" value="2">
    <p class="bemvindo">CPF: <b><?= h(cpf_formatar($_SESSION['insc_cpf'])) ?></b> — <a href="?recomecar=1">trocar</a></p>
    <div class="grade">
      <div class="c4"><label class="rot" for="nome">Nome</label><input type="text" name="nome" id="nome" value="<?= $v('nome') ?>" required></div>
      <div class="c2"><label class="rot" for="data_nasc">Data de Nascimento</label><input type="text" name="data_nasc" id="data_nasc" placeholder="dd/mm/aaaa" value="<?= $v('data_nasc') ?>" required></div>
      <div class="c2"><label class="rot" for="cidade_prova">Cidade Onde Realizará a Prova</label><?= $sel('cidade_prova', cfg('cidades_prova'), $d['cidade_prova'] ?? null) ?></div>
      <div class="c2"><label class="rot" for="identidade">Identidade</label><input type="text" name="identidade" id="identidade" value="<?= $v('identidade') ?>" required></div>
      <div class="c2"><label class="rot" for="foto">Foto 3x4 (opcional)</label><input type="file" name="foto" id="foto" accept="image/jpeg,image/png"></div>
      <div class="c2"><label class="rot" for="serie_aconcluir">Situação em Relação ao Ensino Médio</label><?= $sel('serie_aconcluir', cfg('series'), $d['serie_aconcluir'] ?? null) ?></div>
      <div class="c4"><label class="rot" for="curso_id">Curso Escolhido</label><?= $sel('curso_id', $cursosOpc, $d['curso_id'] ?? null) ?></div>
    </div>

    <h2>Endereço Residencial</h2>
    <div class="grade">
      <div class="c4"><label class="rot" for="endereco">Rua</label><input type="text" name="endereco" id="endereco" value="<?= $v('endereco') ?>"></div>
      <div class="c2"><label class="rot" for="numero">Nº</label><input type="text" name="numero" id="numero" value="<?= $v('numero') ?>"></div>
      <div class="c2"><label class="rot" for="bairro">Bairro</label><input type="text" name="bairro" id="bairro" value="<?= $v('bairro') ?>"></div>
      <div class="c2"><label class="rot" for="cidade">Cidade</label><input type="text" name="cidade" id="cidade" value="<?= $v('cidade') ?>"></div>
      <div class="c1"><label class="rot" for="estado">UF</label><?= $sel('estado', cfg('ufs'), $d['estado'] ?? 'SC') ?></div>
      <div class="c1"><label class="rot" for="cep">CEP</label><input type="text" name="cep" id="cep" placeholder="00000-000" value="<?= $v('cep') ?>"></div>
      <div class="c1"><label class="rot" for="ddd_telefone">DDD</label><input type="text" name="ddd_telefone" id="ddd_telefone" maxlength="2" value="<?= $v('ddd_telefone') ?>"></div>
      <div class="c1"><label class="rot" for="telefone">Telefone</label><input type="text" name="telefone" id="telefone" value="<?= $v('telefone') ?>"></div>
      <div class="c1"><label class="rot" for="ddd_celular">DDD</label><input type="text" name="ddd_celular" id="ddd_celular" maxlength="2" value="<?= $v('ddd_celular') ?>"></div>
      <div class="c1"><label class="rot" for="celular">Celular</label><input type="text" name="celular" id="celular" value="<?= $v('celular') ?>"></div>
      <div class="c2"><label class="rot" for="email">E-mail</label><input type="email" name="email" id="email" value="<?= $v('email') ?>"></div>
    </div>

    <div class="grade">
      <div class="c4"><h2>Você Necessita de Condições Especiais para Realizar a Prova?</h2>
        <div class="radios">
          <label><input type="radio" name="condicao_especial" value="0" <?= ($d['condicao_especial'] ?? '0') === '0' ? 'checked' : '' ?>> Não</label>
          <label><input type="radio" name="condicao_especial" value="1" <?= ($d['condicao_especial'] ?? '') === '1' ? 'checked' : '' ?>> Sim</label>
          <input type="text" name="descricao_cond_esp" placeholder="Descreva" value="<?= $v('descricao_cond_esp') ?>" style="width:60%">
        </div></div>
      <div class="c2"><h2>Solicitação de Internato</h2>
        <div class="radios">
          <label><input type="radio" name="internato" value="0" <?= ($d['internato'] ?? '0') === '0' ? 'checked' : '' ?>> Não</label>
          <label><input type="radio" name="internato" value="1" <?= ($d['internato'] ?? '') === '1' ? 'checked' : '' ?>> Sim</label>
        </div></div>
    </div>

    <?php foreach (['pai' => 'Nome do Pai (ou Responsável)', 'mae' => 'Nome da Mãe (ou Responsável)'] as $p => $titulo): ?>
      <h2><?= h($titulo) ?></h2>
      <div class="grade">
        <div class="c4"><label class="rot" for="<?= $p ?>_nome">Nome</label><input type="text" name="<?= $p ?>_nome" id="<?= $p ?>_nome" value="<?= $v("{$p}_nome") ?>"></div>
        <div class="c2"><label class="rot" for="<?= $p ?>_idade">Idade</label><input type="number" min="0" max="119" name="<?= $p ?>_idade" id="<?= $p ?>_idade" value="<?= $v("{$p}_idade") ?>"></div>
        <div class="c3"><label class="rot" for="<?= $p ?>_instrucao">Grau de Instrução</label><?= $sel("{$p}_instrucao", $instr, $d["{$p}_instrucao"] ?? null) ?></div>
        <div class="c3"><label class="rot" for="<?= $p ?>_profissao">Profissão</label><input type="text" name="<?= $p ?>_profissao" id="<?= $p ?>_profissao" value="<?= $v("{$p}_profissao") ?>"></div>
        <div class="c1"><label class="rot">DDD</label><input type="text" name="<?= $p ?>_ddd_telefone" maxlength="2" value="<?= $v("{$p}_ddd_telefone") ?>"></div>
        <div class="c1"><label class="rot">Telefone</label><input type="text" name="<?= $p ?>_telefone" value="<?= $v("{$p}_telefone") ?>"></div>
        <div class="c1"><label class="rot">DDD</label><input type="text" name="<?= $p ?>_ddd_celular" maxlength="2" value="<?= $v("{$p}_ddd_celular") ?>"></div>
        <div class="c1"><label class="rot">Celular</label><input type="text" name="<?= $p ?>_celular" value="<?= $v("{$p}_celular") ?>"></div>
        <div class="c2"><label class="rot">E-mail</label><input type="email" name="<?= $p ?>_email" value="<?= $v("{$p}_email") ?>"></div>
      </div>
    <?php endforeach; ?>

    <div class="botoes"><button type="submit">Enviar</button></div>
  </form>
<?php endif;
rodape();
