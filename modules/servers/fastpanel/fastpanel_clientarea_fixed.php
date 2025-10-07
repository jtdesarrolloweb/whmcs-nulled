<?php
/**
 * REEMPLAZO PARA fastpanel_ClientAreaPage()
 * Área de cliente con botones que abren en nueva pestaña
 * Usa SIEMPRE el hostname público correcto
 */
function fastpanel_ClientAreaPage(array $params)
{
    try {
        // Usar la configuración del servidor en lugar de hostname hardcodeado
        $serverip = $params['serverip'];
        $serverport = $params['serverport'] ?: '3001';
        $protocol = $params['serversecure'] ? 'https' : 'http';
        
        // Obtener datos del servicio desde params
        $username = isset($params['username']) ? $params['username'] : '';
        $password = isset($params['password']) ? $params['password'] : '';
        $domain = isset($params['domain']) ? $params['domain'] : '';
        
        // Si no hay username en params, intentar obtenerlo del servicio
        if (empty($username) && isset($params['serviceid'])) {
            $service = \WHMCS\Database\Capsule::table('tblhosting')
                ->where('id', $params['serviceid'])
                ->first();
            if ($service) {
                $username = $service->username;
                $domain = $service->domain;
            }
        }
        
        // URLs base del panel FastPanel
        $baseUrl = "{$protocol}://{$serverip}:{$serverport}";
        
        // URL del panel con autologin (si tenemos credenciales)
        $panelUrl = $baseUrl;
        if (!empty($username) && !empty($password)) {
            $panelUrl .= "?username=" . urlencode($username) . "&password=" . urlencode($password);
        } elseif (!empty($username)) {
            $panelUrl .= "?username=" . urlencode($username);
        }
        
        // URLs de las otras secciones
        $emailUrl = $baseUrl . "/email";
        if (!empty($domain)) {
            $emailUrl .= "?domain=" . urlencode($domain);
        }
        
        $statsUrl = $baseUrl . "/stats";
        if (!empty($username)) {
            $statsUrl .= "?username=" . urlencode($username);
        }
        
        $webmailUrl = $baseUrl . "/webmail";
        
        // Log para debugging (opcional)
        logModuleCall('fastpanel', 'ClientAreaPage', [
            'username' => $username,
            'domain' => $domain,
            'panelUrl' => $panelUrl
        ], 'URLs generadas', 'SUCCESS');
        
        // HTML con botones onclick para nueva pestaña
        $html = <<<HTML
<div class="fastpanel-widget-actions" style="margin: 20px 0;">
    <style>
    .fastpanel-widget-actions {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .fastpanel-widget-actions h3 {
        color: white;
        font-size: 22px;
        margin: 0 0 20px 0;
        font-weight: 600;
        text-align: center;
    }
    .fastpanel-btn-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    .fastpanel-widget-btn {
        display: inline-block;
        background: white;
        color: #667eea;
        padding: 18px 20px;
        border-radius: 8px;
        text-decoration: none;
        text-align: center;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        cursor: pointer;
    }
    .fastpanel-widget-btn:hover {
        background: #f8f9ff;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        border-color: #667eea;
        color: #764ba2;
        text-decoration: none;
    }
    .fastpanel-widget-btn i {
        margin-right: 8px;
        font-size: 18px;
    }
    @media (max-width: 768px) {
        .fastpanel-btn-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
    
    <h3>🚀 Acciones Rápidas de FastPanel</h3>
    <div class="fastpanel-btn-grid">
        <a href="#" onclick="window.open('{$panelUrl}', '_blank', 'noopener,noreferrer'); return false;" class="fastpanel-widget-btn">
            <i class="fas fa-sign-in-alt"></i> Panel de Control
        </a>
        <a href="#" onclick="window.open('{$emailUrl}', '_blank', 'noopener,noreferrer'); return false;" class="fastpanel-widget-btn">
            <i class="fas fa-envelope"></i> Cuentas de Email
        </a>
        <a href="#" onclick="window.open('{$statsUrl}', '_blank', 'noopener,noreferrer'); return false;" class="fastpanel-widget-btn">
            <i class="fas fa-chart-bar"></i> Estadísticas
        </a>
        <a href="#" onclick="window.open('{$webmailUrl}', '_blank', 'noopener,noreferrer'); return false;" class="fastpanel-widget-btn">
            <i class="fas fa-mail-bulk"></i> Webmail
        </a>
    </div>
    
    <div style="margin-top: 15px; padding: 10px; background: rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 12px;">
        <strong>📍 Información:</strong> Usuario: <code style="background: rgba(0,0,0,0.2); padding: 2px 6px; border-radius: 3px;">{$username}</code> | 
        Dominio: <code style="background: rgba(0,0,0,0.2); padding: 2px 6px; border-radius: 3px;">{$domain}</code>
    </div>
</div>
HTML;
        
        return [
            'tabOverviewReplacementTemplate' => $html,
            'templatefile' => 'clientarea',
            'vars' => [
                'customhtml' => $html
            ]
        ];
        
    } catch (Exception $e) {
        logModuleCall('fastpanel', 'ClientAreaPage', $params, $e->getMessage(), 'ERROR');
        return [];
    }
}
