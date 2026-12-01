<?php
require_once __DIR__ . '/atividadeFuncoes.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Atividades - Gado Gestor</title>

    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

    <link rel="stylesheet" href="styleatividade.css?v=<?php echo time(); ?>">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body data-filtro-inicial="<?php echo htmlspecialchars($filtroAtual, ENT_QUOTES, 'UTF-8'); ?>">

<?php include 'menu.php'; ?>

<main class="pagina-atividades">
    <section class="cabecalho-atividades">
        <div>
            <h1>Atividades</h1>
            <p>Organize e acompanhe as tarefas da sua propriedade.</p>
        </div>
        <button class="btn-nova-atividade" type="button" onclick="abrirModal()">
            <i class="fa-solid fa-plus"></i> Nova atividade
        </button>
    </section>

    <section class="painel-lista-atividades">
        <div class="cabecalho-lista-tarefas">
            <div>
                <h2 id="titulo-filtro-atividades">Todas as atividades</h2>
                <p>Confira datas, horários e o andamento de cada tarefa.</p>
            </div>
            <span class="contador-lista" id="contador-lista"><?php echo $totalAtividadesLista; ?> atividades</span>
        </div>

        <div class="filtros-atividades" role="tablist" aria-label="Filtrar atividades">
            <button type="button" class="filtro-atividade <?php echo $filtroAtual === 'total' ? 'ativo' : ''; ?>" data-filtro="total" aria-selected="<?php echo $filtroAtual === 'total' ? 'true' : 'false'; ?>">
                <span>Total</span>
            </button>
            <button type="button" class="filtro-atividade <?php echo $filtroAtual === 'pendente' ? 'ativo' : ''; ?>" data-filtro="pendente" aria-selected="<?php echo $filtroAtual === 'pendente' ? 'true' : 'false'; ?>">
                <span>Pendentes</span>
            </button>
            <button type="button" class="filtro-atividade <?php echo $filtroAtual === 'concluida' ? 'ativo' : ''; ?>" data-filtro="concluida" aria-selected="<?php echo $filtroAtual === 'concluida' ? 'true' : 'false'; ?>">
                <span>Concluídas</span>
            </button>
        </div>

        <div class="navegacao-mes">
            <strong><?php $nomesMeses = [1=>'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro']; echo $nomesMeses[$mes] . ' de ' . $ano; ?></strong>
            <div class="botoes-mes">
                <a href="?mes=<?php echo $mesAnterior; ?>&ano=<?php echo $anoAnterior; ?>&filtro=<?php echo urlencode($filtroAtual); ?>" aria-label="Mês anterior">&lt;</a>
                <a href="?mes=<?php echo (int) date('m'); ?>&ano=<?php echo (int) date('Y'); ?>&filtro=<?php echo urlencode($filtroAtual); ?>">calendário</a>
                <a href="?mes=<?php echo $mesProximo; ?>&ano=<?php echo $anoProximo; ?>&filtro=<?php echo urlencode($filtroAtual); ?>" aria-label="Próximo mês">&gt;</a>
            </div>
        </div>

        <div class="lista-tarefas" id="lista-tarefas">
            <?php if (empty($todasAtividades)): ?>
                <div class="estado-lista-vazia">
                    <div class="estado-lista-icone"><i class="fa-regular fa-calendar-check"></i></div>
                    <h3>Nenhuma atividade cadastrada</h3>
                    <p>Clique em “Nova atividade” para adicionar sua primeira tarefa.</p>
                </div>
            <?php else: ?>
                <?php foreach ($todasAtividades as $atividade): ?>
                    <?php
                        $statusFiltro = ($atividade['tb_status_atividade'] === 'Concluída') ? 'concluida' : 'pendente';
                        $dataLegivel = date('d/m/Y', strtotime($atividade['tb_data_atividade']));
                        $horaLegivel = !empty($atividade['tb_hora_atividade'])
                            ? date('H:i', strtotime($atividade['tb_hora_atividade']))
                            : '--:--';
                    ?>
                    <article class="tarefa-item" data-status="<?php echo $statusFiltro; ?>">
                        <div class="tarefa-horario">
                            <strong><?php echo $horaLegivel; ?></strong>
                            <span class="timeline-ponto" aria-hidden="true"></span>
                        </div>

                        <div class="tarefa-data">
                            <i class="fa-regular fa-calendar"></i>
                            <span><?php echo $dataLegivel; ?></span>
                        </div>

                        <div class="tarefa-categoria-icone <?php echo classeCategoria($atividade['tb_categoria_atividade']); ?>">
                            <i class="fa-solid <?php echo iconeCategoria($atividade['tb_categoria_atividade']); ?>"></i>
                        </div>

                        <div class="tarefa-conteudo">
                            <h3><?php echo htmlspecialchars($atividade['tb_titulo_atividade']); ?></h3>
                            <p class="tarefa-descricao">
                                <?php
                                if (!empty($atividade['tb_desc_atividade'])) {
                                    echo htmlspecialchars($atividade['tb_desc_atividade']);
                                } else {
                                    echo htmlspecialchars($atividade['tb_categoria_atividade']);
                                }
                                ?>
                            </p>
                            <div class="tarefa-detalhes">
                                <span><i class="fa-solid fa-tag"></i> <?php echo htmlspecialchars($atividade['tb_categoria_atividade']); ?></span>
                                <?php if (!empty($atividade['tb_nome_animal'])): ?>
                                    <span><i class="fa-solid fa-cow"></i> <?php echo htmlspecialchars($atividade['tb_nome_animal']); ?><?php if (!empty($atividade['tb_brinco_animal'])): ?> · Brinco <?php echo htmlspecialchars($atividade['tb_brinco_animal']); ?><?php endif; ?></span>
                                <?php else: ?>
                                    <span><i class="fa-solid fa-people-group"></i> Geral</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <span class="status <?php echo $statusFiltro; ?>">
                            <?php echo htmlspecialchars($atividade['tb_status_atividade']); ?>
                        </span>

                        <div class="atividade-acoes tarefa-acoes">
                            <form method="POST">
                                <input type="hidden" name="tb_id_atividade" value="<?php echo (int) $atividade['tb_id_atividade']; ?>">
                                <?php if ($statusFiltro === 'pendente'): ?>
                                    <button type="submit" name="concluir_atividade" title="Concluir atividade" aria-label="Concluir atividade">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="reabrir_atividade" title="Reabrir atividade" aria-label="Reabrir atividade">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </button>
                                <?php endif; ?>
                            </form>
                            <form method="POST" onsubmit="return confirm('Deseja excluir esta atividade?');">
                                <input type="hidden" name="tb_id_atividade" value="<?php echo (int) $atividade['tb_id_atividade']; ?>">
                                <button type="submit" name="excluir_atividade" title="Excluir atividade" aria-label="Excluir atividade" class="btn-excluir">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
            <?php if (!empty($todasAtividades)): ?>
                <div class="estado-filtro-vazio" id="estado-filtro-vazio" hidden>
                    <i class="fa-regular fa-circle-check"></i>
                    <h3>Nenhuma atividade nesta aba</h3>
                    <p>As atividades aparecerão aqui conforme o filtro selecionado.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>


<!-- modal -->

<div id="modal-atividade" class="modal-atividade">

    <div class="modal-atividade-conteudo">

        <div class="modal-cabecalho">

            <div>

                <h2>Nova atividade</h2>

                
            </div>

            <button type="button" onclick="fecharModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>


        <form method="POST">

            <div class="campo-form">

                <label for="tb_titulo_atividade">
                    Título *
                </label>

                <input
                    type="text"
                    id="tb_titulo_atividade"
                    name="tb_titulo_atividade"
                    placeholder="Ex.: Secagem da vaca"
                    required>

            </div>


            <div class="linha-form">

                <div class="campo-form">

                    <label for="tb_categoria_atividade">
                        Categoria *
                    </label>

                    <select
                        id="tb_categoria_atividade"
                        name="tb_categoria_atividade"
                        required>

                        <option value="">Selecione</option>

                        <option value="Secagem da vaca">
                            Secagem da vaca
                        </option>

                        <option value="Pulverização">
                            Pulverização
                        </option>

                        <option value="Vacina Antirrábica">
                            Vacina Antirrábica
                        </option>

                        <option value="Vacina Reprodução">
                            Vacina Reprodutiva
                        </option>

                        <option value="Alimentação">
                            Alimentação
                        </option>

                        <option value="Limpeza">
                            Limpeza
                        </option>

                        <option value="Outro">
                            Outro
                        </option>

                    </select>

                </div>


                <div class="campo-form campo-pesquisa-animal">

                    <label for="pesquisa-animal">Animal</label>

                    <input
                        type="text"
                        id="pesquisa-animal"
                        placeholder="Pesquise pelo nome ou brinco..."
                        autocomplete="off"
                        aria-label="Pesquisar animal cadastrado">

                    <input
                        type="hidden"
                        id="fk_tb_animal_tb_id_animal"
                        name="fk_tb_animal_tb_id_animal"
                        value="">

                    <div id="resultados-animais" class="resultados-animais" > 
                                              <?php if (count($animais) > 0): ?>
                            <?php foreach ($animais as $animal): ?>

    <button
        type="button"
        class="opcao-animal"
        data-id="<?php echo (int) $animal['tb_id_animal']; ?>"
        data-text="<?php echo htmlspecialchars(
            $animal['tb_nome_animal'] . ' - Brinco ' . $animal['tb_brinco_animal'],
            ENT_QUOTES,
            'UTF-8'
        ); ?>">

        <strong>
            <?php echo htmlspecialchars($animal['tb_nome_animal']); ?>
        </strong>

        <span>
            Brinco <?php echo htmlspecialchars($animal['tb_brinco_animal']); ?>
        </span>

    </button>

<?php endforeach; ?>
                        <?php else: ?>
                            <div class="sem-animal">Nenhum animal cadastrado.</div>
                        <?php endif; ?>
                    </div>

                    <small class="ajuda-animal">Digite o nome ou o número do brinco e selecione o animal.</small>
                </div>

            </div>


            <div class="linha-form">

                <div class="campo-form">

                    <label for="tb_data_atividade">
                        Data *
                    </label>

                    <input
                        type="date"
                        id="tb_data_atividade"
                        name="tb_data_atividade"
                        value="<?php echo date('Y-m-d'); ?>"
                        required>

                </div>


                <div class="campo-form">

                    <label for="tb_hora_atividade">
                        Horário
                    </label>

                    <input
                        type="time"
                        id="tb_hora_atividade"
                        name="tb_hora_atividade">

                </div>

            </div>


            <div class="campo-form">

                <label for="tb_desc_atividade">
                    Descrição
                </label>

                <textarea
                    id="tb_desc_atividade"
                    name="tb_desc_atividade"
                    placeholder="Observações sobre a atividade..."></textarea>

            </div>


            <div class="modal-botoes">

                <button
                    type="button"
                    class="btn-cancelar"
                    onclick="fecharModal()">

                    Cancelar

                </button>

                <button
                    type="submit"
                    name="nova_atividade"
                    class="btn-salvar">

                    <i class="fa-solid fa-check"></i>

                    Cadastrar atividade

                </button>

            </div>

        </form>

    </div>

</div>


    <script src="atividade.js?v=<?php echo time(); ?>"></script>

</body>
</html>