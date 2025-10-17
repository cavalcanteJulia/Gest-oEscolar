<?php
// Inicia a sessão
session_start();

// Constantes de login - PASSO 1
define('USUARIO_ADMIN', 'admin');
define('SENHA_ADMIN', 'admin123');

// Base de dados de alunos
$baseDadosAlunos = [
    'maria.silva' => [
        'senha' => 'aluno123',
        'nome' => 'Maria Silva',
        'notas' => [8.5, 7.0, 9.0],
        'frequencia' => 85
    ],
    'joao.santos' => [
        'senha' => 'aluno123',
        'nome' => 'João Santos',
        'notas' => [6.0, 5.5, 7.0],
        'frequencia' => 70
    ],
    'ana.costa' => [
        'senha' => 'aluno123',
        'nome' => 'Ana Costa',
        'notas' => [9.0, 9.5, 10.0],
        'frequencia' => 95
    ]
];

// PASSO 3 - Funções de análise de dados
function calcularMedia($notas) {
    if (empty($notas)) return 0;
    return array_sum($notas) / count($notas);
}

function verificarFrequencia($percentual) {
    return $percentual >= 75 ? 'Aprovado por Frequência' : 'Reprovado por Frequência';
}

function verificarStatus($media, $frequencia) {
    if ($frequencia < 75) {
        return 'Reprovado';
    }
    return $media >= 7.0 ? 'Aprovado' : 'Reprovado';
}

// Variáveis de controle
$erro = '';
$sucesso = '';

// Processar LOGOUT
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    session_start();
    header('Location: index.php');
    exit();
}

// PASSO 1 e 2 - Processar LOGIN com validações
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    
    // Validação: campos vazios
    if (empty($_POST['usuario']) || empty($_POST['senha'])) {
        $erro = 'Erro: Todos os campos são obrigatórios!';
    } else {
        $usuario = trim($_POST['usuario']);
        $senha = trim($_POST['senha']);
        
        // Validação: verificar se é admin
        if ($usuario === USUARIO_ADMIN && $senha === SENHA_ADMIN) {
            $_SESSION['logado'] = true;
            $_SESSION['tipo'] = 'admin';
            $_SESSION['nome_usuario'] = 'Administrador';
            $sucesso = 'Login realizado com sucesso!';
        } 
        // Validação: verificar se é aluno
        elseif (isset($baseDadosAlunos[$usuario]) && $baseDadosAlunos[$usuario]['senha'] === $senha) {
            $_SESSION['logado'] = true;
            $_SESSION['tipo'] = 'aluno';
            $_SESSION['usuario_login'] = $usuario;
            $_SESSION['dados_aluno'] = $baseDadosAlunos[$usuario];
            $sucesso = 'Login realizado com sucesso!';
        } 
        // Validação: usuário ou senha incorretos
        else {
            $erro = 'Erro: Usuário ou senha incorretos! Verifique suas credenciais.';
        }
    }
}

// PASSO 2 - Processar cadastro da escola
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cadastrar_escola') {
    if (!empty($_POST['nome_escola'])) {
        $_SESSION['nome_escola'] = trim($_POST['nome_escola']);
        $_SESSION['escola_cadastrada'] = true;
        $sucesso = 'Escola cadastrada com sucesso!';
    }
}

// PASSO 2 - Processar cadastro de aluno (Array associativo)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cadastrar_aluno') {
    
    // Inicializa o array turma se não existir
    if (!isset($_SESSION['turma'])) {
        $_SESSION['turma'] = [];
    }
    
    $nomeAluno = trim($_POST['nome_aluno']);
    $nota1 = floatval($_POST['nota1']);
    $nota2 = floatval($_POST['nota2']);
    $nota3 = floatval($_POST['nota3']);
    $frequencia = floatval($_POST['frequencia']);
    
    if (!empty($nomeAluno)) {
        // Array associativo com dados do aluno
        $_SESSION['turma'][] = [
            'nome' => $nomeAluno,
            'notas' => [$nota1, $nota2, $nota3],
            'frequencia' => $frequencia
        ];
        $sucesso = 'Aluno cadastrado com sucesso!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Escolar - Gestão de Alunos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            animation: slideIn 0.5s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }
        
        .header h1 {
            color: #667eea;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 1.1em;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            animation: shake 0.5s;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        .user-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-bar strong {
            font-size: 16px;
        }
        
        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 20px;
            border: 2px solid white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background: white;
            color: #667eea;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .section-title {
            color: #667eea;
            font-size: 1.8em;
            margin: 30px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .aluno-card {
            background: #f8f9fa;
            border-left: 5px solid #667eea;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .aluno-card:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .aluno-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.3em;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .info-box {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        
        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 24px;
            color: #333;
            font-weight: 700;
        }
        
        .status-aprovado {
            color: #28a745;
        }
        
        .status-reprovado {
            color: #dc3545;
        }
        
        .notas-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 15px 0;
        }
        
        .credentials-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
        }
        
        .credentials-box p {
            color: #1565c0;
            line-height: 1.8;
            margin: 5px 0;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            background: #fff3cd;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .empty-state p {
            color: #856404;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true): ?>
            <!-- ================================ -->
            <!-- TELA DE LOGIN - PASSO 1 -->
            <!-- ================================ -->
            <div class="header">
                <h1>📚 Sistema Escolar</h1>
                <p>Gestão Completa de Alunos e Notas</p>
            </div>
            
            <?php if (!empty($erro)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($sucesso)): ?>
                <div class="alert alert-success">
                    ✓ <?php echo htmlspecialchars($sucesso); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="usuario">👤 Usuário</label>
                    <input type="text" id="usuario" name="usuario" required 
                           placeholder="Digite seu usuário" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label for="senha">🔒 Senha</label>
                    <input type="password" id="senha" name="senha" required 
                           placeholder="Digite sua senha" autocomplete="off">
                </div>
                
                <button type="submit" class="btn">Entrar no Sistema</button>
            </form>
            
            <div class="credentials-box">
                <p><strong>🔑 Credenciais para Teste:</strong></p>
                <p><strong>Administrador:</strong></p>
                <p>Usuário: <strong>admin</strong> | Senha: <strong>admin123</strong></p>
                <br>
                <p><strong>Alunos (Passo 6):</strong></p>
                <p>maria.silva / aluno123</p>
                <p>joao.santos / aluno123</p>
                <p>ana.costa / aluno123</p>
            </div>
            
        <?php elseif ($_SESSION['tipo'] === 'aluno'): ?>
            <!-- ================================ -->
            <!-- ÁREA DO ALUNO - PASSO 6 -->
            <!-- ================================ -->
            <?php
            $dadosAluno = $_SESSION['dados_aluno'];
            $media = calcularMedia($dadosAluno['notas']);
            $statusFreq = verificarFrequencia($dadosAluno['frequencia']);
            $statusFinal = verificarStatus($media, $dadosAluno['frequencia']);
            ?>
            
            <div class="user-bar">
                <div>
                    <strong>👤 Aluno:</strong> <?php echo htmlspecialchars($dadosAluno['nome']); ?>
                </div>
                <a href="?action=logout" class="btn-logout">Sair</a>
            </div>
            
            <div class="header">
                <h1>Meus Dados Acadêmicos</h1>
                <p>Consulte suas notas, frequência e status</p>
            </div>
            
            <div class="aluno-card">
                <h3>📋 Dados Cadastrais</h3>
                
                <div class="info-grid">
                    <div class="info-box">
                        <div class="info-label">Nome</div>
                        <div class="info-value" style="font-size: 18px;"><?php echo htmlspecialchars($dadosAluno['nome']); ?></div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">Usuário</div>
                        <div class="info-value" style="font-size: 18px;"><?php echo htmlspecialchars($_SESSION['usuario_login']); ?></div>
                    </div>
                </div>
                
                <h3 style="margin-top: 30px; color: #667eea;">📝 Minhas Notas</h3>
                <div class="notas-row">
                    <div class="info-box">
                        <div class="info-label">1ª Nota</div>
                        <div class="info-value"><?php echo number_format($dadosAluno['notas'][0], 1); ?></div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">2ª Nota</div>
                        <div class="info-value"><?php echo number_format($dadosAluno['notas'][1], 1); ?></div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">3ª Nota</div>
                        <div class="info-value"><?php echo number_format($dadosAluno['notas'][2], 1); ?></div>
                    </div>
                </div>
                
                <h3 style="margin-top: 30px; color: #667eea;">📊 Resultado Final</h3>
                <div class="info-grid">
                    <div class="info-box">
                        <div class="info-label">Média Final</div>
                        <div class="info-value"><?php echo number_format($media, 2); ?></div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">Frequência</div>
                        <div class="info-value"><?php echo number_format($dadosAluno['frequencia'], 0); ?>%</div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">Status</div>
                        <div class="info-value <?php echo $statusFinal === 'Aprovado' ? 'status-aprovado' : 'status-reprovado'; ?>">
                            <?php echo $statusFinal; ?>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 20px; padding: 15px; background: <?php echo $statusFinal === 'Aprovado' ? '#d4edda' : '#f8d7da'; ?>; border-radius: 10px;">
                    <strong>📈 Situação de Frequência:</strong> <?php echo $statusFreq; ?>
                </div>
            </div>
            
        <?php else: ?>
            <!-- ================================ -->
            <!-- ÁREA DO ADMINISTRADOR - PASSOS 2, 3 e 4 -->
            <!-- ================================ -->
            
            <div class="user-bar">
                <div>
                    <strong>👨‍💼 Administrador</strong>
                </div>
                <a href="?action=logout" class="btn-logout">Sair do Sistema</a>
            </div>
            
            <?php if (!empty($erro)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($sucesso)): ?>
                <div class="alert alert-success">
                    ✓ <?php echo htmlspecialchars($sucesso); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!isset($_SESSION['escola_cadastrada'])): ?>
                <!-- PASSO 2: Formulário nome da escola -->
                <div class="header">
                    <h1>🏫 Configuração Inicial</h1>
                    <p>Cadastre o nome da instituição de ensino</p>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="cadastrar_escola">
                    
                    <div class="form-group">
                        <label for="nome_escola">Nome da Escola</label>
                        <input type="text" id="nome_escola" name="nome_escola" required 
                               placeholder="Ex: Colégio Estadual Dom Pedro II">
                    </div>
                    
                    <button type="submit" class="btn">Cadastrar Escola</button>
                </form>
                
            <?php else: ?>
                <!-- Sistema completo após cadastro da escola -->
                
                <div class="header">
                    <h1><?php echo htmlspecialchars($_SESSION['nome_escola']); ?></h1>
                    <p>Sistema de Gestão Escolar</p>
                </div>
                
                <!-- PASSO 2: Formulário de cadastro de aluno -->
                <h2 class="section-title">➕ Cadastrar Novo Aluno</h2>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="cadastrar_aluno">
                    
                    <div class="form-group">
                        <label for="nome_aluno">Nome Completo do Aluno</label>
                        <input type="text" id="nome_aluno" name="nome_aluno" required 
                               placeholder="Digite o nome completo">
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nota1">1ª Nota (0-10)</label>
                            <input type="number" id="nota1" name="nota1" step="0.1" 
                                   min="0" max="10" required value="0">
                        </div>
                        
                        <div class="form-group">
                            <label for="nota2">2ª Nota (0-10)</label>
                            <input type="number" id="nota2" name="nota2" step="0.1" 
                                   min="0" max="10" required value="0">
                        </div>
                        
                        <div class="form-group">
                            <label for="nota3">3ª Nota (0-10)</label>
                            <input type="number" id="nota3" name="nota3" step="0.1" 
                                   min="0" max="10" required value="0">
                        </div>
                        
                        <div class="form-group">
                            <label for="frequencia">Frequência (%)</label>
                            <input type="number" id="frequencia" name="frequencia" 
                                   min="0" max="100" required value="0">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">Cadastrar Aluno</button>
                </form>
                
                <!-- PASSO 4: Geração de relatórios -->
                <?php if (isset($_SESSION['turma']) && count($_SESSION['turma']) > 0): ?>
                    <h2 class="section-title">
                        📊 Relatório da Turma - <?php echo count($_SESSION['turma']); ?> Aluno(s)
                    </h2>
                    
                    <?php 
                    // Laço de repetição para iterar pelos alunos
                    foreach ($_SESSION['turma'] as $index => $aluno): 
                        // PASSO 3: Análise de dados
                        $media = calcularMedia($aluno['notas']);
                        $statusFreq = verificarFrequencia($aluno['frequencia']);
                        $statusFinal = verificarStatus($media, $aluno['frequencia']);
                    ?>
                        <div class="aluno-card">
                            <h3><?php echo ($index + 1) . '. ' . htmlspecialchars($aluno['nome']); ?></h3>
                            
                            <div class="notas-row">
                                <div class="info-box">
                                    <div class="info-label">1ª Nota</div>
                                    <div class="info-value"><?php echo number_format($aluno['notas'][0], 1); ?></div>
                                </div>
                                <div class="info-box">
                                    <div class="info-label">2ª Nota</div>
                                    <div class="info-value"><?php echo number_format($aluno['notas'][1], 1); ?></div>
                                </div>
                                <div class="info-box">
                                    <div class="info-label">3ª Nota</div>
                                    <div class="info-value"><?php echo number_format($aluno['notas'][2], 1); ?></div>
                                </div>
                            </div>
                            
                            <div class="info-grid">
                                <div class="info-box">
                                    <div class="info-label">Média</div>
                                    <div class="info-value"><?php echo number_format($media, 2); ?></div>
                                </div>
                                <div class="info-box">
                                    <div class="info-label">Frequência</div>
                                    <div class="info-value"><?php echo number_format($aluno['frequencia'], 0); ?>%</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-label">Status Final</div>
                                    <div class="info-value <?php echo $statusFinal === 'Aprovado' ? 'status-aprovado' : 'status-reprovado'; ?>">
                                        <?php echo $statusFinal; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div style="margin-top: 15px; padding: 10px; background: #e9ecef; border-radius: 8px;">
                                <strong>📋 Situação:</strong> <?php echo $statusFreq; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                <?php else: ?>
                    <div class="empty-state">
                        <p>ℹ️ Nenhum aluno cadastrado. Use o formulário acima para adicionar alunos à turma.</p>
                    </div>
                <?php endif; ?>
                
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <script>
        // Validação em tempo real
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('input', function() {
                const value = parseFloat(this.value);
                const min = parseFloat(this.min);
                const max = parseFloat(this.max);
                
                if (value < min) this.value = min;
                if (value > max) this.value = max;
            });
        });
        
        // Auto-focus
        window.addEventListener('load', function() {
            const firstInput = document.querySelector('input:not([type="hidden"])');
            if (firstInput) {
                firstInput.focus();
            }
        });
        
        // Feedback ao submeter
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const btn = this.querySelector('.btn');
                if (btn) {
                    const originalText = btn.textContent;
                    btn.textContent = '⏳ Processando...';
                    btn.disabled = true;
                }
            });
        });
    </script>
</body>
</html>