<?php

use app\AnaliseCombinatoria;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análise Combinatória</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

    <div class="container py-5">

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error']; ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-semibold mb-1">Análise Combinatória</h3>
                        <p class="text-muted mb-4">
                            Selecione o tipo de cálculo e informe os valores necessários.
                        </p>
                    </div>

                    <button class="btn btn-outline-secondary btn-sm"
                        data-bs-toggle="collapse"
                        data-bs-target="#formulas">
                        Ver fórmulas
                    </button>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="collapse mb-4" id="formulas">
                            <table class="table table-sm mb-0 table-bordered table-hover rounded">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Fórmula</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (AnaliseCombinatoria::verFormula() as $nome => $formula): ?>
                                        <tr>
                                            <td><em><?= $nome ?></em></td>
                                            <td><?= $formula ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <form method="get">

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Tipo de análise</label>
                                <div class="list-group">
                                    <?php
                                    $opcoes = [
                                        'simples' => 'Simples',
                                        'permutacao' => 'Permutação',
                                        'permutacaoCircular' => 'Permutação Circular',
                                        'arranjo' => 'Arranjo',
                                        'combinacao' => 'Combinação',
                                        'anagrama' => 'Anagrama',
                                        'permutacaoMultipla' => 'Permutação Múltipla',
                                        'pfc' => 'Princípio Fundamental da Contagem'
                                    ];
                                    foreach ($opcoes as $value => $label):
                                    ?>
                                        <label class="list-group-item d-flex align-items-center gap-2">
                                            <input class="form-check-input"
                                                type="radio"
                                                name="tipo"
                                                value="<?= $value ?>"
                                                required>
                                            <?= $label ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mb-3" id="value_section">
                                <label class="form-label fw-semibold">Valores</label>
                                <input class="form-control"
                                    name="valor"
                                    type="number"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Número de combinações
                                </label>
                                <input class="form-control"
                                    name="combinacoes"
                                    id="combinacoes"
                                    type="number">
                            </div>

                            <button class="btn btn-primary w-100">
                                Calcular
                            </button>
                        </form>
                    </div>

                    <div class="col-md-6">
                        <?php if (isset($resultado)): ?>
                            <div class="card border bg-light h-100 d-flex justify-content-center align-items-center">
                                <div class="card-body text-center">
                                    <p class="text-muted mb-1">Resultado</p>
                                    <h1 class="fw-bold text-primary">
                                        <?= number_format($resultado, 2, ',', '.') ?>
                                    </h1>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        const valueTemplate = `
        <label class="form-label fw-semibold">Valores</label>
        <input class="form-control" name="valor" type="number" required>
    `;

        function resetValueSection() {
            const section = document.querySelector('#value_section');
            section.innerHTML = valueTemplate;

            const btn = document.querySelector('#add_input_btn');
            if (btn) btn.remove();
        }

        function addMultipleInputs() {
            const section = document.querySelector('#value_section');

            if (document.querySelector('#add_input_btn')) return;

            const baseInput = section.querySelector('input');
            baseInput.name = 'valor[]';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.id = 'add_input_btn';
            btn.className = 'btn btn-outline-secondary btn-sm mt-2';
            btn.textContent = 'Adicionar campo';

            btn.addEventListener('click', () => {
                const input = document.createElement('input');
                input.type = 'number';
                input.name = 'valor[]';
                input.className = 'form-control mt-2';
                section.appendChild(input);
            });

            section.appendChild(btn);
        }

        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', e => {
                resetValueSection();

                if (e.target.value === 'anagrama') {
                    document.querySelector('#value_section input').type = 'text';
                }

                if (e.target.value === 'permutacaoMultipla' || e.target.value === 'pfc') {
                    addMultipleInputs();
                }
            });
        });

        document.querySelector('form').addEventListener('submit', e => {
            const tipo = e.target.querySelector('input[type="radio"]:checked').value;
            const combinacoes = e.target.querySelector('#combinacoes');

            if ((tipo === 'arranjo' || tipo === 'combinacao') && !combinacoes.value) {
                e.preventDefault();
                alert('Informe o número de combinações.');
            }
        });
    </script>

</body>

</html>