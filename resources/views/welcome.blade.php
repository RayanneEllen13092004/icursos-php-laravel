@extends('layouts.app')

@section('conteudo')

@php
    // Puramente visual:
    date_default_timezone_set('America/Sao_Paulo');
    $hora = date('H');

    if ($hora >= 5 && $hora < 12) {
        $saudacao = "Bom dia";
        $subtitulo = "Que tal começar o dia organizando as novas matrículas?";
    } elseif ($hora >= 12 && $hora < 18) {
        $saudacao = "Boa tarde";
        $subtitulo = "Produtividade em alta! Veja como estão as estatísticas hoje:";
    } else {
        $saudacao = "Boa noite";
        $subtitulo = "Finalizando o expediente? Confira o balanço final do dia:";
    }
@endphp

<div class="home-container">
    <div class="welcome-section">
        <h2>{{ $saudacao }}, <span class="user-name">{{ $nome_usuario }}</span>! <i class="fa-regular fa-hand-peace"></i></h2>
        <p class="welcome-subtitle">{{ $subtitulo }}</p>
        <div class="welcome-divider"></div>

        <div class="dashboard-grid">
            <div class="card card-green">
                <div class="card-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div class="card-content">
                    <h3>Total de Alunos</h3>
                    <span class="card-number">{{ $total_alunos }}</span>
                </div>
            </div>

            <div class="card card-blue">
                <div class="card-icon"><i class="fa-solid fa-book"></i></div>
                <div class="card-content">
                    <h3>Cursos Disponíveis</h3>
                    <span class="card-number">{{ $total_cursos }}</span>
                </div>
            </div>

            <div class="card card-teal">
                <div class="card-icon"><i class="fa-solid fa-file-signature"></i></div>
                <div class="card-content">
                    <h3>Matrículas Realizadas</h3>
                    <span class="card-number">{{ $total_matriculas }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-main">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>     

        <div class="chart-container">
            <h3>Popularidade dos Cursos</h3>
            @if(count($quantidades) > 0)
                <canvas id="graficoCursos"></canvas>
            @else
                <p style="text-align: center; color: #777; margin-top: 50px;">Nenhuma matrícula registrada ainda.</p>
            @endif
        </div>
        
        <div class="dashboard-sidebar">
            <div class="sidebar-cards-grid">
                <div class="card card-green">
                    <i class="fa-solid fa-user-plus"></i>
                    <div><h3>Novos Alunos</h3><span>+2</span></div>
                </div>
                <div class="card card-blue">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <div><h3>Alunos Ativos</h3><span>85%</span></div>
                </div>
                <div class="card card-teal">
                    <i class="fa-solid fa-bolt"></i>
                    <div><h3>Matrículas/Hoje</h3><span>{{ $matriculasHoje }}</span></div>
                </div>
                <div class="card card-purple">
                    <i class="fa-solid fa-chart-line"></i>
                    <div><h3>Média</h3><span>1.5</span></div>
                </div>
            </div>

            <div class="activity-section">
                <h3><i class="fa-solid fa-clock-rotate-left"></i> Matrículas Recentes</h3>
                <div class="timeline">
                    @forelse($matriculasRecentes as $recente)
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <strong>{{ $recente->nome_aluno }}</strong>
                                <span>matriculou-se em <small>{{ $recente->nome_cursos }}</small></span>
                            </div>
                        </div>
                    @empty
                        <p style="font-size: 12px; color: #777;">Nenhuma matrícula recente.</p>
                    @endforelse
                </div>
            </div>
        </div> 
    </div> 
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('graficoCursos')) {
            const ctx = document.getElementById('graficoCursos').getContext('2d');
            const meuGrafico = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: @json($nomes_cursos),
                    datasets: [{
                        label: 'Alunos por Curso',
                        data: @json($quantidades),
                        backgroundColor: [
                            '#2ecc71', '#3498db', '#9b59b6', '#f1c40f', '#e67e22', '#1abc9c', '#e74c3c'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    cutout: '70%',
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
    });
</script>
@endsection