<?php
// Iniciar sesión para mantener el estado
session_start();

// Inicializar array de comandos si no existe
if (!isset($_SESSION['allCommands'])) {
    $_SESSION['allCommands'] = array();
}

// Procesar acciones del formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'generate') {
            // Validar campos requeridos
            if (!empty($_POST['inputString']) && !empty($_POST['optionSelect'])) {
                $input = trim($_POST['inputString']);
                $option = $_POST['optionSelect'];
                
                // Generar comandos según la opción seleccionada
                $commands = array();
                switch($option) {
                    case 'option1':
                        $commands = array(
                            "bootloader.py submodule add -n $input -t jdv -p dve-application --host node-1",
                            "bootloader.py submodule add -n $input -t jdv -p dve-application --host node-2",
                            "bootloader.py submodule add -n $input -t jdv -p dve-application --host node-3"
                        );
                        break;
                    case 'option2':
                        $commands = array(
                            "bootloader.py submodule delete -n $input -p dve-application --host node-1",
                            "bootloader.py submodule delete -n $input -p dve-application --host node-2",
                            "bootloader.py submodule delete -n $input -p dve-application --host node-3"
                        );
                        break;
                    case 'option3':
                        $commands = array(
                            "bootloader.py submodule deploy --name $input --type servicemodel --parent activation-orchestration-module --host all"
                        );
                        break;
                    case 'option4':
                        $commands = array(
                            "bootloader.py submodule delete --name $input --p activation-orchestration-module -H node-1",
                            "bootloader.py submodule delete --name $input --p activation-orchestration-module -H node-2",
                            "bootloader.py submodule delete --name $input --p activation-orchestration-module -H node-3"
                        );
                        break;
                    case 'option5':
                        $commands = array(
                            "bootloader.py submodule update -n $input -t jca -p dve-application --host node-1",
                            "bootloader.py submodule update -n $input -t jca -p dve-application --host node-2",
                            "bootloader.py submodule update -n $input -t jca -p dve-application --host node-3"
                        );
                        break;
                }
                
                // Almacenar comandos en sesión
                foreach ($commands as $cmd) {
                    $_SESSION['allCommands'][] = array(
                        'command' => $cmd,
                        'option' => $option,
                        'input' => $input
                    );
                }
                
                $_SESSION['message'] = '✅ Comandos generados con éxito';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '⚠️ Por favor complete todos los campos';
                $_SESSION['message_type'] = 'warning';
            }
        }
        elseif ($action == 'clear') {
            $_SESSION['allCommands'] = array();
            $_SESSION['message'] = '🧹 Resultados limpiados';
            $_SESSION['message_type'] = 'info';
        }
        elseif ($action == 'download') {
            if (!empty($_SESSION['allCommands'])) {
                header('Content-Type: text/plain');
                header('Content-Disposition: attachment; filename="COMANDOS_EDA_'.date('Y-m-d').'.txt"');
                
                foreach ($_SESSION['allCommands'] as $item) {
                    echo $item['command']."\n\n";
                }
                exit;
            } else {
                $_SESSION['message'] = '🙈 No hay comandos para descargar';
                $_SESSION['message_type'] = 'warning';
            }
        }
    }
    
    // Redirigir para evitar reenvío del formulario
    header('Location: '.$_SERVER['PHP_SELF']);
    exit;
}

// Función para obtener el texto de la opción
function getOptionText($option) {
    switch($option) {
        case 'option1': return 'INSTALAR JDV';
        case 'option2': return 'DESINSTALAR JDV';
        case 'option3': return 'INSTALAR SERVICE MODEL';
        case 'option4': return 'DESINSTALAR SERVICE MODEL';
        case 'option5': return 'INSTALAR JCA';
        default: return '';
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COMANDOS EDA - Generador Profesional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        :root{
            --bg1:#0f1220;
            --bg2:#11162a;
            --card:#171c34;
            --muted:#aab3cf;
            --txt:#e8ecff;
            --primary:#6c8bff;
            --primary-2:#4e73df;
            --success:#1cc88a;
            --danger:#e74a3b;
            --warning:#f6c23e;
            --glow: 0 8px 32px rgba(108,139,255,.25);
        }

        /* Fondo con gradiente animado + “stars” */
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--txt);
            background: radial-gradient(1200px 800px at 80% -10%, rgba(108,139,255,.18), transparent 60%),
                        radial-gradient(900px 700px at -10% 110%, rgba(28,200,138,.12), transparent 60%),
                        linear-gradient(180deg, var(--bg1), var(--bg2));
            min-height: 100vh;
            overflow-x: hidden;
            padding-bottom: 60px;
        }
        .stars:before,.stars:after{
            content:"";
            position:fixed;
            left:0;top:0;right:0;bottom:0;
            pointer-events:none;
            background-image:
              radial-gradient(2px 2px at 20% 30%, rgba(255,255,255,.12) 50%, transparent 52%),
              radial-gradient(2px 2px at 70% 10%, rgba(255,255,255,.1) 50%, transparent 52%),
              radial-gradient(2px 2px at 40% 80%, rgba(255,255,255,.08) 50%, transparent 52%);
            background-repeat:no-repeat;
            animation: twinkle 6s linear infinite;
        }
        .stars:after{ animation-delay:3s; opacity:.8; }
        @keyframes twinkle{
            0%,100%{opacity:.6; transform:scale(1)}
            50%{opacity:1; transform:scale(1.01)}
        }

        /* Header glam */
        .header {
            background: linear-gradient(120deg, rgba(108,139,255,.25), rgba(28,200,138,.20));
            border-bottom: 1px solid rgba(255,255,255,.08);
            padding: 28px 0;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--glow);
        }
        .header:after{
            content:"";
            position:absolute; inset:-60px -40px auto auto;
            width:260px; height:260px; border-radius:50%;
            background: radial-gradient(circle at 30% 30%, rgba(108,139,255,.45), transparent 60%);
            filter: blur(20px);
            animation: float 9s ease-in-out infinite;
        }
        @keyframes float {
            0%,100%{ transform: translateY(0) translateX(0) }
            50%{ transform: translateY(-10px) translateX(8px) }
        }
        .header h1{
            font-weight:700; letter-spacing:.5px;
            text-shadow:0 2px 12px rgba(0,0,0,.35);
        }
        .lead { color: var(--muted); }

        /* Cards glass */
        .card {
            background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.08);
            box-shadow: var(--glow);
            margin-bottom: 22px;
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .card:hover { transform: translateY(-3px); box-shadow: 0 10px 40px rgba(108,139,255,.28); }
        .card-header {
            background: linear-gradient(135deg, rgba(108,139,255,.25), rgba(78,115,223,.22));
            color:#fff; font-weight:600; padding:16px 18px; border-radius:16px 16px 0 0;
            border-bottom:1px solid rgba(255,255,255,.08);
        }
        .card-body{ padding:18px; }

        /* Inputs/selects */
        .form-control {
            background: rgba(255,255,255,.06);
            border:1px solid rgba(255,255,255,.14);
            color: var(--txt);
            height:42px;
            border-radius:10px;
            transition: border-color .25s, box-shadow .25s;
        }
        .form-control:focus{
            border-color: rgba(108,139,255,.6);
            box-shadow: 0 0 0 3px rgba(108,139,255,.18);
            background: rgba(255,255,255,.08);
        }
        label{ color:#d9def7; font-weight:600; }

        /* Botones */
        .btn { border-radius:10px; border:none; transition: transform .12s ease, box-shadow .25s; }
        .btn:active { transform: translateY(1px) scale(.98); }
        .btn-primary{
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            box-shadow: 0 6px 18px rgba(108,139,255,.35);
        }
        .btn-primary:hover{ box-shadow: 0 10px 24px rgba(108,139,255,.45); }
        .btn-success{ background: linear-gradient(135deg, #19d99e, var(--success)); box-shadow: 0 6px 18px rgba(28,200,138,.35); }
        .btn-danger{ background: linear-gradient(135deg, #ff6b6b, var(--danger)); box-shadow: 0 6px 18px rgba(231,74,59,.35); }

        /* Command box / terminal */
        .command-box {
            background: #0b0f1e;
            border: 1px solid rgba(108,139,255,.25);
            border-radius: 12px;
            padding: 12px 12px 10px;
            margin-bottom: 10px;
            font-family: "Courier New", Courier, monospace;
            color: #e3e9ff;
            position: relative;
            overflow: hidden;
        }
        .command-box:before{
            content:"";
            position:absolute; inset:0 auto auto -40%;
            width:60%; height:160%;
            background: radial-gradient(closest-side, rgba(108,139,255,.17), transparent 70%);
            transform: rotate(12deg);
            filter: blur(18px);
            pointer-events:none;
        }
        .command-highlight { color:#7dffb3; font-weight:700; }
        .node-indicator{
            display:inline-block; width:22px; height:22px; line-height:22px; text-align:center;
            background: #6c8bff; color:#fff; border-radius:50%; margin-right:6px; font-size:12px; font-weight:700;
            box-shadow: 0 0 0 2px rgba(108,139,255,.25);
        }

        /* Toasts */
        .toast-container{
            position: fixed; right: 20px; top: 20px; z-index: 9999;
        }
        .toast-box{
            min-width: 260px;
            background: rgba(20,24,45,.92);
            color: #e9edff;
            border: 1px solid rgba(255,255,255,.08);
            border-left: 4px solid var(--primary);
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 10px;
            box-shadow: 0 12px 36px rgba(0,0,0,.35);
            display: none;
        }
        .toast-success{ border-left-color: var(--success); }
        .toast-danger{ border-left-color: var(--danger); }
        .toast-warning{ border-left-color: var(--warning); }
        .toast-info{ border-left-color: var(--primary); }

        /* Grow-in animation helpers */
        .fade-in-up { animation: fadeInUp .5s ease both; }
        @keyframes fadeInUp {
            from { opacity:0; transform: translate3d(0,12px,0); }
            to { opacity:1; transform: translate3d(0,0,0); }
        }

        /* Loader overlay al enviar */
        .loader-overlay{
            position: fixed; inset:0; background: rgba(10,12,24,.72);
            display:none; align-items:center; justify-content:center; z-index: 9990;
            backdrop-filter: blur(2px);
        }
        .spinner {
            width: 54px; height: 54px;
            border: 5px solid rgba(255,255,255,.15);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin .9s linear infinite;
            box-shadow: 0 0 28px rgba(108,139,255,.35);
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Alert bootstrap override (para notificación inicial) */
        .alert{
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,.08);
            background: rgba(20,24,45,.9);
            color:#e9edff;
            box-shadow: 0 10px 30px rgba(0,0,0,.35);
        }

        /* Footer sutil */
        .mini-footer{
            position: fixed; left:0; right:0; bottom:0;
            text-align:center; color: #9aa3c7; font-size:12px; padding: 8px 0;
            background: linear-gradient(180deg, transparent, rgba(0,0,0,.28));
        }
		/* Ajuste especial para selects en tema oscuro */
select.form-control {
    background-color: rgba(255,255,255,0.06);
    color: var(--txt);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 10px;
    padding-right: 28px;
    appearance: none; /* Oculta flecha nativa */
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url('data:image/svg+xml;utf8,<svg fill="%23e8ecff" height="20" viewBox="0 0 20 20" width="20" xmlns="http://www.w3.org/2000/svg"><polygon points="0,0 20,0 10,10"/></svg>');
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 12px;
}
select.form-control:focus {
    border-color: rgba(108,139,255,0.6);
    box-shadow: 0 0 0 3px rgba(108,139,255,0.18);
}
option {
    background-color: var(--bg2);
    color: var(--txt);
}

    </style>
</head>
<body class="stars">
    <div class="loader-overlay" id="loaderOverlay">
        <div class="spinner"></div>
    </div>

    <div class="toast-container" id="toastContainer"></div>

    <div class="container">
        <div class="header text-center">
            <h1 class="animate__animated animate__fadeInDown"><i class="fa fa-terminal"></i> Generador de Comandos EDA</h1>
            <p class="lead animate__animated animate__fadeInUp">Genere comandos para INSTALAR/DESINSTALAR JDV, SERVICE MODEL y JCA</p>
        </div>

        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="card animate__animated animate__fadeIn">
                    <div class="card-header">
                        <h3 class="panel-title"><i class="fa fa-cogs"></i> Configuración del Comando</h3>
                    </div>
                    <div class="card-body">
                        <form method="post" id="formMain">
                            <div class="form-group">
                                <label for="inputString"><i class="fa fa-pencil"></i> INGRESAR SERVICE MODEL / JDV / JCA</label>
                                <input type="text" class="form-control" id="inputString" name="inputString" placeholder="Ej: mi-aplicacion-jdv" required value="<?php echo isset($_POST['inputString']) ? htmlspecialchars($_POST['inputString']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="optionSelect"><i class="fa fa-tasks"></i> SELECCIONE UNA OPCIÓN:</label>
                                <select class="form-control" id="optionSelect" name="optionSelect" required>
                                    <option value="" disabled <?php echo (!isset($_POST['optionSelect']) ? 'selected' : ''); ?>>Seleccione una opción...</option>
                                    <option value="option1" <?php echo (isset($_POST['optionSelect']) && $_POST['optionSelect'] == 'option1') ? 'selected' : ''; ?>>INSTALAR JDV</option>
                                    <option value="option2" <?php echo (isset($_POST['optionSelect']) && $_POST['optionSelect'] == 'option2') ? 'selected' : ''; ?>>DESINSTALAR JDV</option>
                                    <option value="option3" <?php echo (isset($_POST['optionSelect']) && $_POST['optionSelect'] == 'option3') ? 'selected' : ''; ?>>INSTALAR SERVICE MODEL</option>
                                    <option value="option4" <?php echo (isset($_POST['optionSelect']) && $_POST['optionSelect'] == 'option4') ? 'selected' : ''; ?>>DESINSTALAR SERVICE MODEL</option>
                                    <option value="option5" <?php echo (isset($_POST['optionSelect']) && $_POST['optionSelect'] == 'option5') ? 'selected' : ''; ?>>INSTALAR JCA</option>
                                </select>
                            </div>

                            <div class="text-right">
                                <button type="submit" class="btn btn-primary" name="action" value="generate" id="btnGenerate">
                                    <i class="fa fa-magic"></i> Generar Comando
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if (!empty($_SESSION['allCommands'])): ?>
                <div class="card animate__animated animate__fadeInUp">
                    <div class="card-header">
                        <h3 class="panel-title"><i class="fa fa-code"></i> Resultado</h3>
                    </div>
                    <div class="card-body">
                        <?php 
                        $currentGroup = null;
                        foreach ($_SESSION['allCommands'] as $item): 
                            if ($currentGroup !== $item['option'].$item['input']) {
                                $currentGroup = $item['option'].$item['input'];
                                echo '<div class="alert alert-info fade-in-up"><strong>'.getOptionText($item['option']).' - '.htmlspecialchars($item['input']).'</strong></div>';
                            }
                            
                            $nodeNumber = preg_match('/node-1| -H node-1/', $item['command']) ? 1 : 
                                         (preg_match('/node-2| -H node-2/', $item['command']) ? 2 : 
                                         (preg_match('/node-3| -H node-3/', $item['command']) ? 3 : ''));
                        ?>
                        <div class="command-box fade-in-up">
                            <div class="pull-left">
                                <?php if ($nodeNumber): ?>
                                <span class="node-indicator"><?php echo $nodeNumber; ?></span>
                                <?php endif; ?>
                                <span class="command-highlight">bootloader.py</span> <?php echo htmlspecialchars(substr($item['command'], strpos($item['command'], 'bootloader.py') + 12)); ?>
                            </div>
                            <div class="pull-right">
                                <button class="btn btn-xs btn-success" onclick="copyToClipboard('<?php echo htmlspecialchars($item['command'], ENT_QUOTES); ?>')">
                                    <i class="fa fa-copy"></i> Copiar
                                </button>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="text-right" style="margin-top: 20px;">
                            <form method="post" style="display: inline-block;">
                                <button type="submit" class="btn btn-danger" name="action" value="clear">
                                    <i class="fa fa-trash"></i> Limpiar resultados
                                </button>
                            </form>
                            <form method="post" style="display: inline-block;">
                                <button type="submit" class="btn btn-primary" name="action" value="download">
                                    <i class="fa fa-download"></i> Descargar todos
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message_type']; ?> animate__animated animate__fadeInDown" id="notification" style="position:fixed; top:20px; right:20px; z-index:1000; display:block; max-width:340px;">
        <button type="button" class="close" onclick="document.getElementById('notification').style.display='none'">&times;</button>
        <?php echo $_SESSION['message']; ?>
    </div>
    <?php 
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
    endif; 
    ?>

    <div class="mini-footer">
        <span><i class="fa fa-bolt"></i> UI mejorada con animaciones, glassmorphism y toasts — sin cambiar tu backend</span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@1.12.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
    <script>
        // Mostrar notificación Bootstrap inicial por unos segundos (si existe)
        $(function() {
            var $notif = $('#notification');
            if ($notif.length) {
                setTimeout(function(){ $notif.fadeOut(400); }, 4800);
            }
        });

        // Loader al enviar el form (solo para "generate")
        (function(){
            var form = document.getElementById('formMain');
            var overlay = document.getElementById('loaderOverlay');
            if(form){
                form.addEventListener('submit', function(e){
                    var target = e.target;
                    // Mostrar loader solo si se presionó el botón "generate"
                    if (document.activeElement && document.activeElement.name === 'action' && document.activeElement.value === 'generate') {
                        overlay.style.display = 'flex';
                    }
                }, false);
            }
        })();

        // Toasts bonitos
        function showToast(message, type){
            var $container = $('#toastContainer');
            var $box = $('<div class="toast-box toast-'+(type||'info')+' animate__animated animate__fadeInRight"></div>');
            $box.html('<strong style="margin-right:6px;">'+iconFor(type)+'</strong> '+message);
            $container.append($box);
            $box.fadeIn(200);
            setTimeout(function(){
                $box.addClass('animate__fadeOutRight');
                setTimeout(function(){ $box.remove(); }, 450);
            }, 2800);
        }
        function iconFor(type){
            switch(type){
                case 'success': return '✅';
                case 'danger':  return '❌';
                case 'warning': return '⚠️';
                default:        return 'ℹ️';
            }
        }

        // Copiar al portapapeles con feedback
        function copyToClipboard(text) {
            var textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();

            var ok = false, errMsg = '';
            try {
                ok = document.execCommand('copy');
            } catch (err) {
                ok = false; errMsg = String(err || 'Error desconocido');
            }
            document.body.removeChild(textarea);

            if(ok){
                showToast('Comando copiado al portapapeles', 'success');
            }else{
                showToast('No se pudo copiar ' + (errMsg ? '('+errMsg+')' : ''), 'danger');
            }
        }
        window.copyToClipboard = copyToClipboard;
    </script>
</body>
</html>
