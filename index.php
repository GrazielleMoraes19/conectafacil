<?php
// Conexão com o banco de dados
require 'backend/config.php';

// Buscar dispositivos disponíveis
try {
    $stmt = $pdo->query("SELECT * FROM dispositivos WHERE status = 'disponivel' ORDER BY id DESC");
    $dispositivos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $dispositivos = [];
}

// REMOVA O session_start() daqui - já está no config.php!

$mensagem_sucesso = '';
$mensagem_erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contato'])) {
    // ... resto do código
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ConectaFácil - Locação de smartphones e tablets para empresas, eventos e uso temporário. Tecnologia sob demanda.">
    <title>ConectaFácil | Locação de Dispositivos Tecnológicos</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header id="navbar">
        <div class="container nav-wrapper">
            <a href="#" class="logo">
                <div class="logo-icon"></div>
                <span>Conecta<span class="highlight">Fácil</span></span>
            </a>
            <nav class="nav-links">
                <a href="#servicos">Serviços</a>
                <a href="#dispositivos">Dispositivos</a>
                <a href="#como-funciona">Como Funciona</a>
                <a href="#contato">Contato</a>
            </nav>
            <div class="nav-actions">
                <a href="login.php" class="btn btn-outline">Área do Cliente</a>
                <button class="mobile-toggle" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- MOBILE MENU -->
    <div class="mobile-menu">
        <a href="#servicos">Serviços</a>
        <a href="#dispositivos">Dispositivos</a>
        <a href="#como-funciona">Como Funciona</a>
        <a href="#contato">Contato</a>
        <a href="login.php" class="btn btn-primary btn-full">Acessar Sistema</a>
    </div>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="container hero-content">
            <div class="fade-in">
                <span class="badge-hero">Tecnologia sob demanda</span>
                <h1>Alugue dispositivos <span class="gradient-text">sem burocracia</span></h1>
                <p>Smartphones e tablets de última geração para eventos, substitutos temporários ou demanda corporativa. Controle total, entrega ágil e suporte dedicado.</p>
                <div class="hero-cta">
                    <a href="#contato" class="btn btn-primary">Solicitar Orçamento</a>
                    <a href="#como-funciona" class="btn btn-glass">Como funciona?</a>
                </div>
            </div>
            <div class="hero-visual fade-in-delay">
                <div class="floating-card card-1">
                    <i class="fas fa-mobile-screen"></i>
                    <span>iPhone 15 Pro</span>
                </div>
                <div class="floating-card card-2">
                    <i class="fas fa-tablet-screen-button"></i>
                    <span>Galaxy Tab S9</span>
                </div>
                <div class="device-mockup"></div>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="stats">
        <div class="container stats-grid">
            <div class="stat-item fade-up">
                <h3 class="counter" data-target="<?= count($dispositivos) ?>">0</h3>
                <p>Dispositivos disponíveis</p>
            </div>
            <div class="stat-item fade-up">
                <h3 class="counter" data-target="340">0</h3>
                <p>Empresas atendidas</p>
            </div>
            <div class="stat-item fade-up">
                <h3 class="counter" data-target="98">0</h3>
                <p>% de satisfação</p>
            </div>
            <div class="stat-item fade-up">
                <h3 class="counter" data-target="24">0</h3>
                <p>Horas de suporte</p>
            </div>
        </div>
    </section>

    <!-- SERVIÇOS -->
    <section id="servicos" class="section">
        <div class="container">
            <div class="section-header fade-up">
                <h2>Soluções para cada <span class="gradient-text">necessidade</span></h2>
                <p>Locação flexível, sem vínculo longo e com manutenção inclusa.</p>
            </div>
            <div class="services-grid">
                <div class="service-card fade-up">
                    <div class="icon-box"><i class="fas fa-building"></i></div>
                    <h3>Corporativo</h3>
                    <p>Equipamentos para equipes temporárias, projetos sazonais ou substituição de frota em manutenção.</p>
                </div>
                <div class="service-card fade-up">
                    <div class="icon-box"><i class="fas fa-calendar-check"></i></div>
                    <h3>Eventos & Feiras</h3>
                    <p>Dispositivos pré-configurados para check-in, demonstrações, credenciamento e ações promocionais.</p>
                </div>
                <div class="service-card fade-up">
                    <div class="icon-box"><i class="fas fa-wrench"></i></div>
                    <h3>Backup Temporário</h3>
                    <p>Seu aparelho está na assistência? Receba um substituto em até 24h sem interrupção nas suas atividades.</p>
                </div>
                <div class="service-card fade-up">
                    <div class="icon-box"><i class="fas fa-shield-halved"></i></div>
                    <h3>Seguro & Suporte</h3>
                    <p>Todos os aparelhos possuem seguro contra danos acidentais e suporte técnico remoto incluído.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DISPOSITIVOS -->
    <section id="dispositivos" class="section bg-alt">
        <div class="container">
            <div class="section-header fade-up">
                <h2>Catálogo de <span class="gradient-text">Dispositivos</span></h2>
                <p>Modelos atualizados, prontos para uso imediato.</p>
            </div>
            
            <?php if (empty($dispositivos)): ?>
                <div class="empty-state fade-up" style="text-align: center; padding: 60px 20px; color: #94a3b8;">
                    <i class="fas fa-mobile-screen" style="font-size: 4rem; margin-bottom: 16px; opacity: 0.5;"></i>
                    <h3>Nenhum dispositivo disponível no momento</h3>
                    <p>Entre em contato para verificar disponibilidade de outros modelos.</p>
                </div>
            <?php else: ?>
                <div class="devices-grid">
                    <?php foreach ($dispositivos as $disp): ?>
                        <div class="device-card fade-up">
                            <div class="device-img">
                                <i class="fas fa-<?= strpos(strtolower($disp['modelo']), 'tablet') !== false || strpos(strtolower($disp['marca']), 'ipad') !== false ? 'tablet-screen-button' : 'mobile-screen-button' ?>"></i>
                            </div>
                            <div class="device-info">
                                <h3><?= htmlspecialchars($disp['marca'] . ' ' . $disp['modelo']) ?></h3>
                                <span class="device-tag"><?= htmlspecialchars($disp['marca']) ?></span>
                                <p class="price">R$ <?= number_format($disp['valor_diaria'], 2, ',', '.') ?>/dia</p>
                                <ul class="specs">
                                    <li><i class="fas fa-check" style="color: #10b981; margin-right: 6px;"></i>Pronto para uso</li>
                                    <li><i class="fas fa-check" style="color: #10b981; margin-right: 6px;"></i>Suporte incluso</li>
                                    <li><i class="fas fa-check" style="color: #10b981; margin-right: 6px;"></i>Seguro incluso</li>
                                </ul>
                                <a href="#contato" class="btn btn-sm btn-primary" onclick="preencherInteresse('<?= htmlspecialchars($disp['marca'] . ' ' . $disp['modelo']) ?>')">Reservar</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <p class="text-center mt-30 fade-up">
                <a href="#contato" class="link-underline">Solicitar orçamento personalizado <i class="fas fa-arrow-right"></i></a>
            </p>
        </div>
    </section>

    <!-- COMO FUNCIONA -->
    <section id="como-funciona" class="section">
        <div class="container">
            <div class="section-header fade-up">
                <h2>Processo <span class="gradient-text">simples e rápido</span></h2>
                <p>Em 3 passos você está com o dispositivo em mãos.</p>
            </div>
            <div class="steps-grid">
                <div class="step fade-up">
                    <div class="step-number">01</div>
                    <h3>Escolha & Solicite</h3>
                    <p>Selecione o modelo, período e quantidade. Preencha o formulário ou fale conosco.</p>
                </div>
                <div class="step fade-up">
                    <div class="step-number">02</div>
                    <h3>Aprovação & Entrega</h3>
                    <p>Validação rápida. Os aparelhos são entregues configurados e prontos para uso.</p>
                </div>
                <div class="step fade-up">
                    <div class="step-number">03</div>
                    <h3>Uso & Devolução</h3>
                    <p>Utilize sem preocupações. Ao final, devolva no local combinado. Fim do contrato.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTATO -->
    <section id="contato" class="section bg-alt">
        <div class="container contact-wrapper">
            <div class="contact-info fade-up">
                <h2>Fale com um <span class="gradient-text">especialista</span></h2>
                <p>Solicite um orçamento personalizado ou tire suas dúvidas. Respondemos em até 2h úteis.</p>
                <div class="contact-list">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>(11) 99999-8888</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>contato@conectafacil.com.br</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-location-dot"></i>
                        <span>São Paulo - SP | Atendimento Nacional</span>
                    </div>
                </div>
            </div>
            <div class="contact-form-card fade-up">
                <?php if ($mensagem_sucesso): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($mensagem_sucesso) ?></div>
                <?php endif; ?>
                <?php if ($mensagem_erro): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($mensagem_erro) ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" class="form-contact">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nome">Nome completo</label>
                            <input type="text" id="nome" name="nome" required>
                        </div>
                        <div class="form-group">
                            <label for="email">E-mail corporativo</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telefone">Telefone / WhatsApp</label>
                            <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" required>
                        </div>
                        <div class="form-group">
                            <label for="interesse">Interesse principal</label>
                            <select id="interesse" name="interesse">
                                <option value="smartphones">Smartphones</option>
                                <option value="tablets">Tablets</option>
                                <option value="eventos">Eventos & Feiras</option>
                                <option value="backup">Backup Temporário</option>
                                <option value="outro">Outro</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="mensagem">Detalhes da solicitação</label>
                        <textarea id="mensagem" name="mensagem" rows="4" placeholder="Quantidade, período, modelo preferido..."></textarea>
                    </div>
                    <button type="submit" name="contato" class="btn btn-primary btn-full">Enviar Solicitação</button>
                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="#" class="logo">
                    <div class="logo-icon"></div>
                    <span>Conecta<span class="highlight">Fácil</span></span>
                </a>
                <p>Locação tecnológica com segurança, agilidade e transparência. Seu parceiro em dispositivos móveis sob demanda.</p>
                <div class="socials">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Navegação</h4>
                <a href="#servicos">Serviços</a>
                <a href="#dispositivos">Catálogo</a>
                <a href="#como-funciona">Processo</a>
                <a href="#contato">Contato</a>
            </div>
            <div class="footer-links">
                <h4>Sistema</h4>
                <a href="login.php">Login</a>
                <a href="#">Termos de Uso</a>
                <a href="#">Política de Privacidade</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> ConectaFácil Locações Tecnológicas. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script>
        function preencherInteresse(modelo) {
            document.getElementById('interesse').value = 'smartphones';
            document.getElementById('mensagem').placeholder = `Tenho interesse no ${modelo}. Quantidade, período...`;
            document.getElementById('mensagem').focus();
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Navbar scroll effect
            const header = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                header.classList.toggle('scrolled', window.scrollY > 50);
            });

            // Mobile menu
            const toggle = document.querySelector('.mobile-toggle');
            const menu = document.querySelector('.mobile-menu');
            toggle.addEventListener('click', () => {
                menu.classList.toggle('open');
                toggle.querySelector('i').classList.toggle('fa-bars');
                toggle.querySelector('i').classList.toggle('fa-xmark');
            });

            // Close menu on link click
            menu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => menu.classList.remove('open'));
            });

            // Intersection Observer for animations
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        if (entry.target.querySelector('.counter')) animateCounters();
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-up, .stat-item').forEach(el => observer.observe(el));

            // Counter animation
            let counted = false;
            function animateCounters() {
                if (counted) return;
                counted = true;
                document.querySelectorAll('.counter').forEach(counter => {
                    const target = +counter.getAttribute('data-target');
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;
                    const update = () => {
                        current += step;
                        if (current < target) {
                            counter.textContent = Math.floor(current);
                            requestAnimationFrame(update);
                        } else {
                            counter.textContent = target.toLocaleString('pt-BR');
                        }
                    };
                    update();
                });
            }

            // Phone mask
            const phoneInput = document.getElementById('telefone');
            if (phoneInput) {
                phoneInput.addEventListener('input', (e) => {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 11) value = value.slice(0, 11);
                    if (value.length > 6) {
                        value = `(${value.slice(0,2)}) ${value.slice(2,7)}-${value.slice(7)}`;
                    } else if (value.length > 2) {
                        value = `(${value.slice(0,2)}) ${value.slice(2)}`;
                    }
                    e.target.value = value;
                });
            }

            // Smooth scroll for anchors
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        window.scrollTo({
                            top: target.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>