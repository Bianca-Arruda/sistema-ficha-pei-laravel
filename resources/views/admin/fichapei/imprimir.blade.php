<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha PEI - {{ $ficha->nome_crianca }}</title>
    <style> @page {
            size: A4;
            margin: 18mm 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff;
            color: #212529;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.45;
        }

        .document {
            width: 100%;
        }

        .header {
            border-bottom: 2px solid #212529;
            padding-bottom: 12px;
            margin-bottom: 18px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 12px;
        }

        .section {
            margin-bottom: 16px;
            page-break-inside: avoid;
        }

        .section-title {
            background: #f0f0f0;
            border: 1px solid #bdbdbd;
            padding: 7px 9px;
            margin-bottom: 9px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 8px;
        }

        .col-12 {
            grid-column: span 12;
        }

        .col-8 {
            grid-column: span 8;
        }

        .col-6 {
            grid-column: span 6;
        }

        .col-4 {
            grid-column: span 4;
        }

        .col-3 {
            grid-column: span 3;
        }

        .field {
            border-bottom: 1px solid #ddd;
            padding: 3px 0 6px;
            min-height: 34px;
        }

        .label {
            display: block;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .value {
            white-space: pre-line;
        }

        .status {
            display: inline-block;
            border: 1px solid #555;
            padding: 3px 8px;
            font-weight: bold;
            font-size: 10px;
        }

        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #999;
            font-size: 9px;
            text-align: center;
        }

        .signature-area {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-top: 45px;
            page-break-inside: avoid;
        }

        .signature {
            text-align: center;
            padding-top: 35px;
            border-top: 1px solid #333;
        }

        .print-button {
            position: fixed;
            top: 15px;
            right: 15px;
            padding: 10px 16px;
            border: 0;
            background: #343a40;
            color: #fff;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }

        @media print {
            .print-button {
                display: none;
            }

            .section {
                page-break-inside: avoid;
            }

            .section-title {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

        @media screen {
            body {
                max-width: 900px;
                margin: 30px auto;
                padding: 0 25px;
            }
        } </style>
</head>
<body>
<button class="print-button" onclick="window.print()"> Imprimir</button>
<div class="document">
    <div class="header"><h1>Plano Educacional Individualizado</h1>
        <p>Ficha PEI</p>
        <p><span class="status"> {{ $ficha->finalizado ? 'FICHA FINALIZADA' : 'FICHA PENDENTE' }} </span></p></div>
    <section class="section">
        <div class="section-title">1. Identificação</div>
        <div class="grid">
            <div class="col-6 field"><span class="label">Nome da criança</span> <span
                    class="value">{{ $ficha->nome_crianca ?: 'Não informado' }}</span></div>
            <div class="col-3 field"><span class="label">Data de nascimento</span> <span
                    class="value">{{ $ficha->data_nascimento?->format('d/m/Y') ?? 'Não informado' }}</span></div>
            <div class="col-3 field"><span class="label">Sexo</span> <span
                    class="value">{{ $ficha->sexo ?: 'Não informado' }}</span></div>
            <div class="col-6 field"><span class="label">Turma</span> <span
                    class="value">{{ $ficha->turma ?: 'Não informada' }}</span></div>
            <div class="col-3 field"><span class="label">Turno</span> <span
                    class="value">{{ $ficha->turno ?: 'Não informado' }}</span></div>
            <div class="col-3 field"><span class="label">Data do preenchimento</span> <span
                    class="value">{{ $ficha->updated_at?->format('d/m/Y H:i') }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">2. Responsáveis</div>
        <div class="grid">
            <div class="col-6 field"><span class="label">Responsável principal</span> <span
                    class="value">{{ $ficha->responsavel ?: 'Não informado' }}</span></div>
            <div class="col-3 field"><span class="label">Grau de parentesco</span> <span
                    class="value">{{ $ficha->grau_parentesco ?: 'Não informado' }}</span></div>
            <div class="col-3 field"><span class="label">Telefone</span> <span
                    class="value">{{ $ficha->telefone ?: 'Não informado' }}</span></div>
            <div class="col-6 field"><span class="label">E-mail</span> <span
                    class="value">{{ $ficha->email ?: 'Não informado' }}</span></div>
            <div class="col-6 field"><span class="label">Endereço</span> <span
                    class="value">{{ $ficha->endereco ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Outros responsáveis</span> <span
                    class="value">{{ $ficha->outros_responsaveis ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">3. Gestação e nascimento</div>
        <div class="grid">
            <div class="col-4 field"><span class="label">Gestação planejada</span> <span
                    class="value">{{ $ficha->gestacao_planejada ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Pré-natal</span> <span
                    class="value">{{ $ficha->pre_natal ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Tipo de parto</span> <span
                    class="value">{{ $ficha->tipo_parto ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Prematuro</span> <span
                    class="value">{{ $ficha->prematuro ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">UTI neonatal</span> <span
                    class="value">{{ $ficha->uti_neonatal ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Intercorrências durante a gestação</span> <span
                    class="value">{{ $ficha->intercorrencias_gestacao ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Observações</span> <span
                    class="value">{{ $ficha->intercorrencias_gestacao_obs ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">4. Informações médicas e saúde</div>
        <div class="grid">
            <div class="col-4 field"><span class="label">Laudo médico</span> <span
                    class="value">{{ $ficha->laudo_medico ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Medicação contínua</span> <span
                    class="value">{{ $ficha->medicacao_continua ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">CID</span> <span
                    class="value">{{ $ficha->cid ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Diagnósticos</span> <span
                    class="value">{{ $ficha->diagnosticos ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Medicamentos</span> <span
                    class="value">{{ $ficha->medicamentos ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Alergias</span> <span
                    class="value">{{ $ficha->alergias ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Crises ou intercorrências</span> <span
                    class="value">{{ $ficha->crises ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">5. Aspectos sensoriais</div>
        <div class="grid">
            <div class="col-4 field"><span class="label">Sensibilidade a sons</span> <span
                    class="value">{{ $ficha->sens_sons ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Sensibilidade à luz</span> <span
                    class="value">{{ $ficha->sens_luz ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Sensibilidade ao toque</span> <span
                    class="value">{{ $ficha->sens_toque ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">6. Comportamento</div>
        <div class="grid">
            <div class="col-4 field"><span class="label">Agitação</span> <span
                    class="value">{{ $ficha->comport_agitacao ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Isolamento</span> <span
                    class="value">{{ $ficha->comport_isolamento ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Choro</span> <span
                    class="value">{{ $ficha->comport_choro ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Agressividade</span> <span
                    class="value">{{ $ficha->comport_agressividade ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Estereotipias</span> <span
                    class="value">{{ $ficha->comport_estereotipias ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Dificuldades</span> <span
                    class="value">{{ $ficha->dificuldades ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Expectativas</span> <span
                    class="value">{{ $ficha->expectativas ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Orientações</span> <span
                    class="value">{{ $ficha->orientacoes ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">7. Comunicação</div>
        <div class="grid">
            <div class="col-4 field"><span class="label">Comunicação</span> <span
                    class="value">{{ $ficha->comunicacao ?: 'Não informado' }}</span></div>
            <div class="col-8 field"><span class="label">Observações</span> <span
                    class="value">{{ $ficha->obs_comunicacao ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">8. Aprendizagem e desenvolvimento</div>
        <div class="grid">
            <div class="col-12 field"><span class="label">Aprendizagem</span> <span
                    class="value">{{ $ficha->aprendizado ?: 'Não informado' }}</span></div>
            <div class="col-6 field"><span class="label">Medos específicos</span> <span
                    class="value">{{ $ficha->medos_especificos ?: 'Não informado' }}</span></div>
            <div class="col-6 field"><span class="label">Estratégias para acalmar</span> <span
                    class="value">{{ $ficha->estrategias_acalmar ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Atenção</span> <span
                    class="value">{{ $ficha->atencao ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Foco</span> <span
                    class="value">{{ $ficha->foco ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Facilidade de aprendizagem</span> <span
                    class="value">{{ $ficha->facilidade_aprendizado ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">9. Interação social e rotina</div>
        <div class="grid">
            <div class="col-4 field"><span class="label">Interação</span> <span
                    class="value">{{ $ficha->interacao ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Reação à rotina</span> <span
                    class="value">{{ $ficha->reacao_rotina ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Frustração</span> <span
                    class="value">{{ $ficha->frustracao ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">10. Autonomia e cuidados pessoais</div>
        <div class="grid">
            <div class="col-3 field"><span class="label">Alimenta-se sozinho</span> <span
                    class="value">{{ $ficha->alimentacao_sozinho ?: 'Não informado' }}</span></div>
            <div class="col-3 field"><span class="label">Utiliza talheres</span> <span
                    class="value">{{ $ficha->talheres ?: 'Não informado' }}</span></div>
            <div class="col-3 field"><span class="label">Utiliza fralda</span> <span
                    class="value">{{ $ficha->fralda ?: 'Não informado' }}</span></div>
            <div class="col-3 field"><span class="label">Higiene</span> <span
                    class="value">{{ $ficha->higiene ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Rotina</span> <span
                    class="value">{{ $ficha->rotina ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">11. Experiência escolar</div>
        <div class="grid">
            <div class="col-4 field"><span class="label">Outra escola</span> <span
                    class="value">{{ $ficha->outra_escola ?: 'Não informado' }}</span></div>
            <div class="col-8 field"><span class="label">Adaptação</span> <span
                    class="value">{{ $ficha->adaptacao ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">12. Acompanhamentos e terapias</div>
        <div class="grid">
            <div class="col-4 field"><span class="label">Psicólogo</span> <span
                    class="value">{{ $ficha->psicologo ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Fonoaudiólogo</span> <span
                    class="value">{{ $ficha->fono ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Terapeuta ocupacional</span> <span
                    class="value">{{ $ficha->to ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Fisioterapeuta</span> <span
                    class="value">{{ $ficha->fisio ?: 'Não informado' }}</span></div>
            <div class="col-4 field"><span class="label">Psicopedagogo</span> <span
                    class="value">{{ $ficha->psicopedagogo ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Outras terapias</span> <span
                    class="value">{{ $ficha->terapias ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <section class="section">
        <div class="section-title">13. Potencialidades e pontos fortes</div>
        <div class="grid">
            <div class="col-12 field"><span class="label">Pontos fortes</span> <span
                    class="value">{{ $ficha->pontos_fortes ?: 'Não informado' }}</span></div>
            <div class="col-12 field"><span class="label">Potencialidades e descrição</span> <span
                    class="value">{{ $ficha->potencialidades_desc ?: 'Não informado' }}</span></div>
        </div>
    </section>
    <div class="signature-area">
        <div class="signature"> Responsável</div>
        <div class="signature"> Profissional responsável</div>
    </div>
    <div class="footer"> Ficha PEI — Documento gerado pelo sistema</div>
</div>
</body>
</html>
