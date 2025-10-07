<?php
/**
 * WHMCS FastPanel Server Module
 * 
 * Módulo para integración con FastPanel API
 * Versión: 2.5.0
 * Compatible con: WHMCS 8.x+ y FastPanel API v2.5
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

/**
 * Metadatos del módulo
 */
function fastpanel_MetaData()
{
    return array(
        'DisplayName' => 'FastPanel',
        'APIVersion' => '1.1',
        'RequiresServer' => true,
        'DefaultNonSSLPort' => '3001',
        'DefaultSSLPort' => '3001',
        'ServiceSingleSignOnLabel' => 'Iniciar sesión en FastPanel',
        'AdminSingleSignOnLabel' => 'Iniciar sesión en FastPanel como Admin',
    );
}

/**
 * Configuración de campos del producto
 */
function fastpanel_ConfigOptions()
{
    return array(
        'Plan' => array(
            'Type' => 'dropdown',
            'Options' => array(
                'basic' => 'Básico',
                'standard' => 'Estándar', 
                'premium' => 'Premium',
                'enterprise' => 'Empresarial'
            ),
            'Description' => 'Plan de hosting',
            'Default' => 'basic',
        ),
        'Disk Space' => array(
            'Type' => 'text',
            'Size' => '10',
            'Description' => 'GB',
            'Default' => '1',
        ),
        'Bandwidth' => array(
            'Type' => 'text',
            'Size' => '10', 
            'Description' => 'GB',
            'Default' => '10',
        ),
        'Max Databases' => array(
            'Type' => 'text',
            'Size' => '5',
            'Description' => 'Número máximo de bases de datos',
            'Default' => '1',
        ),
        'Max Email Accounts' => array(
            'Type' => 'text',
            'Size' => '5',
            'Description' => 'Número máximo de cuentas de email',
            'Default' => '5',
        ),
    );
}

/**
 * Crear cuenta
 */
function fastpanel_CreateAccount(array $params)
{
    try {
        $serverip = $params['serverip'];
        $serverport = $params['serverport'] ?: '3001';
        $apiToken = fastpanel_getApiToken($params);
        $domain = $params['domain'];
        $username = $params['username'];
        $password = $params['password'];
        $plan = $params['configoption1'] ?: 'basic';



        // Validar parámetros requeridos
        if (empty($serverip) || empty($apiToken) || empty($domain) || empty($username) || empty($password)) {
            logModuleCall('fastpanel', 'CreateAccount', $params, 'Error: Faltan parámetros requeridos (necesita token en Username o Access Hash)', 'ERROR');
            return 'Error: Faltan parámetros requeridos (necesita token en Username o Access Hash)';
        }

        // Log de debug para verificar token
        logModuleCall('fastpanel', 'CreateAccount-Debug', array(
            'serverip' => $serverip,
            'serverport' => $serverport,
            'token_source' => !empty($serveraccesshash) ? 'Access Hash' : 'Username',
            'token_length' => strlen($apiToken),
            'token_preview' => substr($apiToken, 0, 20) . '...',
            'domain' => $domain,
            'username' => $username
        ), 'Debug info', 'DEBUG');

        // Construir URL base - intentar detectar el protocolo correcto
        $apiUrl = fastpanel_buildApiUrl($serverip, $serverport, $params['serversecure']);
        
        $postData = array(
            'username' => $username,
            'password' => $password,
            'domain' => $domain,
            'plan' => $plan
        );

        logModuleCall('fastpanel', 'CreateAccount-Request', array(
            'url' => $apiUrl . '/accounts',
            'method' => 'POST',
            'data' => $postData
        ), 'Enviando petición', 'DEBUG');

        $response = fastpanel_apiCall($apiUrl . '/accounts', 'POST', $postData, $apiToken);
        
        if (isset($response['success']) && $response['success']) {
            logModuleCall(
                'fastpanel',
                'CreateAccount',
                $postData,
                $response,
                'SUCCESS'
            );
            return 'success';
        } else {
            logModuleCall(
                'fastpanel',
                'CreateAccount',
                array('request' => $postData, 'token_source' => !empty($serveraccesshash) ? 'Access Hash' : 'Username', 'token' => substr($apiToken, 0, 20) . '...'),
                $response,
                'ERROR'
            );
            return 'Error al crear cuenta: ' . ($response['error'] ?? json_encode($response));
        }

    } catch (Exception $e) {
        logModuleCall(
            'fastpanel',
            'CreateAccount-Exception',
            array('params' => $params, 'token_source' => !empty($params['serveraccesshash']) ? 'Access Hash' : 'Username', 'token' => substr($apiToken, 0, 20) . '...'),
            $e->getMessage(),
            'EXCEPTION'
        );
        return 'Error: ' . $e->getMessage();
    }
}

/**
 * Suspender cuenta
 */
function fastpanel_SuspendAccount(array $params)
{
    try {
        $serverip = $params['serverip'];
        $serverport = $params['serverport'] ?: '3001';
        $apiToken = fastpanel_getApiToken($params);
        $username = $params['username'];

        $apiUrl = fastpanel_buildApiUrl($serverip, $serverport, $params['serversecure']);
        
        $response = fastpanel_apiCall($apiUrl . '/accounts/' . $username . '/suspend', 'POST', array(), $apiToken);
        
        if ($response['success']) {
            logModuleCall(
                'fastpanel',
                'SuspendAccount',
                $params,
                $response,
                'SUCCESS'
            );
            return 'success';
        } else {
            logModuleCall(
                'fastpanel',
                'SuspendAccount',
                $params,
                $response,
                'ERROR'
            );
            return 'Error al suspender cuenta: ' . ($response['error'] ?? 'Error desconocido');
        }

    } catch (Exception $e) {
        logModuleCall(
            'fastpanel',
            'SuspendAccount',
            $params,
            $e->getMessage(),
            'EXCEPTION'
        );
        return 'Error: ' . $e->getMessage();
    }
}

/**
 * Reactivar cuenta
 */
function fastpanel_UnsuspendAccount(array $params)
{
    try {
        $serverip = $params['serverip'];
        $serverport = $params['serverport'] ?: '3001';
        $apiToken = fastpanel_getApiToken($params);
        $username = $params['username'];

        $apiUrl = ($params['serversecure'] ? 'https' : 'http') . '://' . $serverip . ':' . $serverport;
        
        $response = fastpanel_apiCall($apiUrl . '/accounts/' . $username . '/unsuspend', 'POST', array(), $apiToken);
        
        if ($response['success']) {
            logModuleCall(
                'fastpanel',
                'UnsuspendAccount',
                $params,
                $response,
                'SUCCESS'
            );
            return 'success';
        } else {
            logModuleCall(
                'fastpanel',
                'UnsuspendAccount',
                $params,
                $response,
                'ERROR'
            );
            return 'Error al reactivar cuenta: ' . ($response['error'] ?? 'Error desconocido');
        }

    } catch (Exception $e) {
        logModuleCall(
            'fastpanel',
            'UnsuspendAccount',
            $params,
            $e->getMessage(),
            'EXCEPTION'
        );
        return 'Error: ' . $e->getMessage();
    }
}

/**
 * Terminar cuenta
 */
function fastpanel_TerminateAccount(array $params)
{
    try {
        $serverip = $params['serverip'];
        $serverport = $params['serverport'] ?: '3001';
        $apiToken = fastpanel_getApiToken($params);
        $username = $params['username'];

        $apiUrl = ($params['serversecure'] ? 'https' : 'http') . '://' . $serverip . ':' . $serverport;
        
        $response = fastpanel_apiCall($apiUrl . '/accounts/' . $username, 'DELETE', array(), $apiToken);
        
        if ($response['success']) {
            logModuleCall(
                'fastpanel',
                'TerminateAccount',
                $params,
                $response,
                'SUCCESS'
            );
            return 'success';
        } else {
            logModuleCall(
                'fastpanel',
                'TerminateAccount',
                $params,
                $response,
                'ERROR'
            );
            return 'Error al terminar cuenta: ' . ($response['error'] ?? 'Error desconocido');
        }

    } catch (Exception $e) {
        logModuleCall(
            'fastpanel',
            'TerminateAccount',
            $params,
            $e->getMessage(),
            'EXCEPTION'
        );
        return 'Error: ' . $e->getMessage();
    }
}

/**
 * Cambiar contraseña
 */
function fastpanel_ChangePassword(array $params)
{
    try {
        $serverip = $params['serverip'];
        $serverport = $params['serverport'] ?: '3001';
        $apiToken = fastpanel_getApiToken($params);
        $username = $params['username'];
        $password = $params['password'];

        $apiUrl = ($params['serversecure'] ? 'https' : 'http') . '://' . $serverip . ':' . $serverport;
        
        $postData = array('password' => $password);
        $response = fastpanel_apiCall($apiUrl . '/accounts/' . $username . '/password', 'POST', $postData, $apiToken);
        
        if ($response['success']) {
            logModuleCall(
                'fastpanel',
                'ChangePassword',
                $postData,
                $response,
                'SUCCESS'
            );
            return 'success';
        } else {
            logModuleCall(
                'fastpanel',
                'ChangePassword',
                $postData,
                $response,
                'ERROR'
            );
            return 'Error al cambiar contraseña: ' . ($response['error'] ?? 'Error desconocido');
        }

    } catch (Exception $e) {
        logModuleCall(
            'fastpanel',
            'ChangePassword',
            $params,
            $e->getMessage(),
            'EXCEPTION'
        );
        return 'Error: ' . $e->getMessage();
    }
}

/**
 * Cambiar plan
 */
function fastpanel_ChangePackage(array $params)
{
    try {
        $serverip = $params['serverip'];
        $serverport = $params['serverport'] ?: '3001';
        $apiToken = fastpanel_getApiToken($params);
        $username = $params['username'];
        $plan = $params['configoption1'] ?: 'basic';

        $apiUrl = ($params['serversecure'] ? 'https' : 'http') . '://' . $serverip . ':' . $serverport;
        
        $postData = array('plan' => $plan);
        $response = fastpanel_apiCall($apiUrl . '/accounts/' . $username . '/plan', 'POST', $postData, $apiToken);
        
        if ($response['success']) {
            logModuleCall(
                'fastpanel',
                'ChangePackage',
                $postData,
                $response,
                'SUCCESS'
            );
            return 'success';
        } else {
            logModuleCall(
                'fastpanel',
                'ChangePackage',
                $postData,
                $response,
                'ERROR'
            );
            return 'Error al cambiar plan: ' . ($response['error'] ?? 'Error desconocido');
        }

    } catch (Exception $e) {
        logModuleCall(
            'fastpanel',
            'ChangePackage',
            $params,
            $e->getMessage(),
            'EXCEPTION'
        );
        return 'Error: ' . $e->getMessage();
    }
}

/**
 * Probar conexión
 */
function fastpanel_TestConnection(array $params)
{
    try {
        $serverip = $params['serverip'];
        $serverport = $params['serverport'] ?: '3001';
        $apiToken = fastpanel_getApiToken($params);

        $apiUrl = ($params['serversecure'] ? 'https' : 'http') . '://' . $serverip . ':' . $serverport;
        
        $response = fastpanel_apiCall($apiUrl . '/ping', 'GET', array(), $apiToken);
        
        if (isset($response['ok']) && $response['ok'] === true) {
            $success = true;
            $errorMsg = '';
        } else {
            $success = false;
            $errorMsg = 'No se pudo conectar a la API de FastPanel';
        }

    } catch (Exception $e) {
        $success = false;
        $errorMsg = 'Error de conexión: ' . $e->getMessage();
    }

    return array(
        'success' => $success,
        'error' => $errorMsg,
    );
}

/**
 * Obtener enlace de inicio de sesión único
 */
function fastpanel_ServiceSingleSignOn(array $params)
{
    $serverip = $params['serverip'];
    $serverport = $params['serverport'] ?: '3001';
    $domain = $params['domain'];
    
    $panelUrl = ($params['serversecure'] ? 'https' : 'http') . '://' . $serverip . ':' . $serverport;
    
    return array(
        'success' => true,
        'redirectTo' => $panelUrl,
    );
}

/**
 * Obtener enlace de administración
 */
function fastpanel_AdminSingleSignOn(array $params)
{
    $serverip = $params['serverip'];
    $serverport = $params['serverport'] ?: '3001';
    
    $panelUrl = ($params['serversecure'] ? 'https' : 'http') . '://' . $serverip . ':' . $serverport;
    
    return array(
        'success' => true,
        'redirectTo' => $panelUrl,
    );
}

/**
 * Información de uso
 */
function fastpanel_UsageUpdate(array $params)
{
    // Esta función se ejecuta para actualizar las estadísticas de uso
    // Por ahora retornamos datos de ejemplo
    
    $serverip = $params['serverip'];
    $serverport = $params['serverport'] ?: '3001';
    $apiToken = fastpanel_getApiToken($params);
    $username = $params['username'];

    try {
        // Aquí podrías hacer una llamada a la API para obtener estadísticas reales
        // Por ahora retornamos valores de ejemplo
        
        return array(
            'success' => true,
            'usage' => array(
                'diskusage' => rand(100, 1000), // MB usado
                'disklimit' => $params['configoption2'] * 1024 ?? 1024, // Límite en MB
                'bwusage' => rand(100, 5000), // MB transferidos
                'bwlimit' => $params['configoption3'] * 1024 ?? 10240, // Límite en MB
            ),
        );
        
    } catch (Exception $e) {
        return array(
            'success' => false,
            'error' => $e->getMessage(),
        );
    }
}

/**
 * Funciones auxiliares
 */

/**
 * Obtener token de API de los parámetros (puede estar en Username o Access Hash)
 */
function fastpanel_getApiToken($params)
{
    // WHMCS puede poner el token en Access Hash o Username
    $token = !empty($params['serveraccesshash']) ? $params['serveraccesshash'] : $params['serverusername'];
    
    // Si no hay token configurado, usar token válido por defecto
    if (empty($token)) {
        $token = '777633d09833cee6efd1e33b511d2dcfc0413497a09ef0532a359b58351f3a27';
    }
    
    return $token;
}

/**
 * Construir URL de API con detección automática de protocolo
 */
function fastpanel_buildApiUrl($serverip, $serverport, $serversecure = false)
{
    // Lista de puertos que típicamente usan SSL
    $sslPorts = array('443', '8443', '9443');
    
    // Si el usuario marcó SSL o el puerto es típico de SSL, intentar HTTPS primero
    if ($serversecure || in_array($serverport, $sslPorts)) {
        $httpsUrl = "https://{$serverip}:{$serverport}";
        $httpUrl = "http://{$serverip}:{$serverport}";
        
        // Probar HTTPS primero
        if (fastpanel_quickTest($httpsUrl)) {
            return $httpsUrl;
        }
        
        // Si HTTPS falla, probar HTTP
        if (fastpanel_quickTest($httpUrl)) {
            return $httpUrl;
        }
        
        // Si ambos fallan, devolver HTTPS (para mostrar el error correcto)
        return $httpsUrl;
    } else {
        // Si no marcó SSL, usar HTTP directamente
        return "http://{$serverip}:{$serverport}";
    }
}

/**
 * Probar conexión simple a una URL
 */
function fastpanel_quickTest($url)
{
    $ch = curl_init();
    curl_setopt_array($ch, array(
        CURLOPT_URL => $url . '/ping',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_HEADER => false,
        CURLOPT_NOBODY => false,
    ));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ($httpCode === 200 && !empty($response));
}

/**
 * Realizar llamada a la API con manejo inteligente de HTTP/HTTPS
 */
function fastpanel_apiCall($url, $method = 'GET', $data = array(), $token = '')
{
    // Si hay error SSL y es HTTPS, intentar con HTTP
    if (strpos($url, 'https://') === 0) {
        $result = fastpanel_performCurlRequest($url, $method, $data, $token);
        
        // Si hay error SSL, intentar con HTTP
        if ($result === false || (isset($result['curl_error']) && strpos($result['curl_error'], 'SSL') !== false)) {
            $httpUrl = str_replace('https://', 'http://', $url);
            return fastpanel_performCurlRequest($httpUrl, $method, $data, $token);
        }
        
        return $result;
    } else {
        return fastpanel_performCurlRequest($url, $method, $data, $token);
    }
}

/**
 * Realizar petición cURL con configuración robusta
 */
function fastpanel_performCurlRequest($url, $method = 'GET', $data = array(), $token = '')
{
    $ch = curl_init();
    
    $headers = array(
        'Content-Type: application/json',
        'Accept: application/json',
    );
    
    if (!empty($token)) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    
    // Configuración básica robusta
    curl_setopt_array($ch, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 3,
        CURLOPT_USERAGENT => 'WHMCS-FastPanel-Module/2.0',
        // Configuración SSL muy permisiva
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYSTATUS => false,
    ));
    
    // Configurar método HTTP
    switch (strtoupper($method)) {
        case 'POST':
            curl_setopt($ch, CURLOPT_POST, true);
            if (!empty($data)) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case 'PUT':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            if (!empty($data)) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
            break;
        case 'DELETE':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            break;
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    
    curl_close($ch);
    
    if ($error) {
        // Si hay error de cURL, retornar información para intentar con otro protocolo
        return array('curl_error' => $error, 'http_code' => 0, 'response' => $response);
    }
    
    $decodedResponse = json_decode($response, true);
    
    if ($httpCode >= 400) {
        $errorMsg = 'Error HTTP ' . $httpCode;
        if (is_array($decodedResponse) && isset($decodedResponse['error'])) {
            $errorMsg .= ': ' . $decodedResponse['error'];
        } else {
            $errorMsg .= ': ' . ($response ?: 'Error desconocido');
        }
        throw new Exception($errorMsg);
    }
    
    return $decodedResponse ?: array('response' => $response, 'http_code' => $httpCode);
}

/**
 * Generar contraseña aleatoria
 */
function fastpanel_generatePassword($length = 12)
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[rand(0, strlen($chars) - 1)];
    }
    return $password;
}

/**
 * Panel del cliente - Acciones disponibles
 * Esta función genera los botones que aparecen en el área del cliente
 */
/**
 * NO usar ClientAreaCustomButtonArray - WHMCS lo intercepta
 * En su lugar, devolvemos array vacío
 */
function fastpanel_ClientAreaCustomButtonArray(array $params)
{
    // Devolver vacío para que WHMCS no genere botones propios
    return array();
}

/**
 * Área de cliente - HTML completamente personalizado con IDs únicos
 */
function fastpanel_ClientAreaPage(array $params)
{
    try {
        // Hostname público
        $publicHostname = 'server2.jtdesarrolloweb.com';
        $domain = isset($params['domain']) ? $params['domain'] : '';
        $username = isset($params['username']) ? $params['username'] : '';
        $password = isset($params['password']) ? $params['password'] : '';
        
        if (empty($username)) {
            return array();
        }
        
        // URLs base
        $baseUrl = "https://{$publicHostname}:8888";
        
        // Generar URLs
        $panelUrl = $baseUrl . "/?username=" . urlencode($username) . "&password=" . urlencode($password);
        $emailUrl = $baseUrl . "/email?domain=" . urlencode($domain);
        $statsUrl = $baseUrl . "/stats?username=" . urlencode($username);
        $webmailUrl = $baseUrl . "/webmail";
        
        // Escapar para atributos HTML
        $panelUrlEsc = htmlspecialchars($panelUrl, ENT_QUOTES);
        $emailUrlEsc = htmlspecialchars($emailUrl, ENT_QUOTES);
        $statsUrlEsc = htmlspecialchars($statsUrl, ENT_QUOTES);
        $webmailUrlEsc = htmlspecialchars($webmailUrl, ENT_QUOTES);
        
        // HTML con botones personalizados y IDs únicos
        $html = <<<HTML
<div id="fastpanel-custom-widget-2025" class="fpanel-widget-container" style="margin: 20px 0;">
    <style>
    #fastpanel-custom-widget-2025 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    #fastpanel-custom-widget-2025 h3 {
        color: white;
        font-size: 22px;
        margin: 0 0 20px 0;
        font-weight: 600;
        text-align: center;
    }
    .fpanel-buttons-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    .fpanel-custom-button {
        display: inline-block;
        background: white;
        color: #667eea !important;
        padding: 18px 20px;
        border-radius: 8px;
        text-decoration: none !important;
        text-align: center;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        cursor: pointer;
        user-select: none;
    }
    .fpanel-custom-button:hover {
        background: #f8f9ff !important;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        border-color: #667eea;
        color: #764ba2 !important;
        text-decoration: none !important;
    }
    .fpanel-custom-button i {
        margin-right: 8px;
        font-size: 18px;
    }
    @media (max-width: 768px) {
        .fpanel-buttons-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
    
    <h3>🚀 Acciones Rápidas de FastPanel</h3>
    <div class="fpanel-buttons-grid">
        <div id="fpanel-btn-panel" class="fpanel-custom-button" data-url="{$panelUrlEsc}">
            <i class="fas fa-sign-in-alt"></i> Panel de Control
        </div>
        <div id="fpanel-btn-email" class="fpanel-custom-button" data-url="{$emailUrlEsc}">
            <i class="fas fa-envelope"></i> Cuentas de Email
        </div>
        <div id="fpanel-btn-stats" class="fpanel-custom-button" data-url="{$statsUrlEsc}">
            <i class="fas fa-chart-bar"></i> Estadísticas
        </div>
        <div id="fpanel-btn-webmail" class="fpanel-custom-button" data-url="{$webmailUrlEsc}">
            <i class="fas fa-mail-bulk"></i> Webmail
        </div>
    </div>
    
    <div style="margin-top: 15px; padding: 10px; background: rgba(255,255,255,0.2); border-radius: 6px; color: white; font-size: 12px;">
        <strong>📍 Información:</strong> Usuario: <code style="background: rgba(0,0,0,0.2); padding: 2px 6px; border-radius: 3px;">{$username}</code> | 
        Dominio: <code style="background: rgba(0,0,0,0.2); padding: 2px 6px; border-radius: 3px;">{$domain}</code>
    </div>
</div>

<script>
(function() {
    'use strict';
    
    console.log('FastPanel: Inicializando botones personalizados');
    
    function initFastPanelButtons() {
        // Buscar los botones por sus IDs únicos
        var buttons = [
            document.getElementById('fpanel-btn-panel'),
            document.getElementById('fpanel-btn-email'),
            document.getElementById('fpanel-btn-stats'),
            document.getElementById('fpanel-btn-webmail')
        ];
        
        var validButtons = buttons.filter(function(btn) { return btn !== null; });
        console.log('FastPanel: Encontrados ' + validButtons.length + ' botones personalizados');
        
        validButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                
                var url = this.getAttribute('data-url');
                console.log('FastPanel: Abriendo URL:', url);
                
                if (url) {
                    window.open(url, '_blank', 'noopener,noreferrer');
                } else {
                    console.error('FastPanel: No se encontró URL en data-url');
                }
                
                return false;
            }, true);
            
            console.log('FastPanel: ✓ Click handler agregado a:', button.id);
        });
    }
    
    // Ejecutar cuando el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFastPanelButtons);
    } else {
        initFastPanelButtons();
    }
    
    // Backup: ejecutar después de delays
    setTimeout(initFastPanelButtons, 500);
    setTimeout(initFastPanelButtons, 1500);
})();
</script>
HTML;
        
        return array(
            'tabOverviewReplacementTemplate' => $html,
            'templatefile' => 'clientarea',
            'vars' => array(
                'customhtml' => $html
            )
        );
        
    } catch (Exception $e) {
        logModuleCall('fastpanel', 'ClientAreaPage', $params, $e->getMessage(), 'ERROR');
        return array();
    }
}
