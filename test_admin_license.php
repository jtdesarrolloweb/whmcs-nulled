<!DOCTYPE html>
<html>
<head>
    <title>WHMCS License Test - Admin Panel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .license-info { margin: 20px 0; }
        table { border-collapse: collapse; width: 100%; }
        td { border: 1px solid #ddd; padding: 8px; }
        .label { font-weight: bold; background-color: #f8f9fa; width: 150px; }
    </style>
</head>
<body>
    <h1>🔐 WHMCS License Information</h1>
    
    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    // Simular ambiente WHMCS
    define('WHMCS', true);
    $_SERVER['REQUEST_URI'] = '/admin/systemlicense.php';
    
    try {
        // Mock básico de Carbon
        if (!class_exists('Carbon')) {
            class Carbon {
                public static function now() { return new self(); }
                public function toDateString() { return date('Y-m-d'); }
                public function startOfDay() { return $this; }
                public function addDays($days) { return $this; }
                public function subDays($days) { return $this; }
                public function gt($other) { return false; }
                public function lt($other) { return false; }
            }
        }
        
        require_once 'vendor/whmcs/whmcs-foundation/lib/License.php';
        
        $license = new \WHMCS\License();
        
        echo '<div class="license-info">';
        echo '<h2>📊 License Data (Simulando Admin)</h2>';
        echo '<table>';
        
        // Simular datos típicos del admin
        echo '<tr><td class="label">License Status</td><td>Active</td></tr>';
        echo '<tr><td class="label">Registered Name</td><td>BACAN HOST</td></tr>';
        echo '<tr><td class="label">License Key</td><td>TEST-1234-ABCD-EFGH</td></tr>';
        
        // Esta es la línea importante - License Type
        echo '<tr id="license-type-row"><td class="label">License Type</td><td id="license-type-cell">' . $license->getLicenseType() . '</td></tr>';
        
        echo '<tr><td class="label">Valid Until</td><td>' . date('Y-m-d', strtotime('+365 days')) . '</td></tr>';
        echo '<tr><td class="label">Last Check</td><td>' . date('Y-m-d H:i:s') . '</td></tr>';
        
        echo '</table>';
        echo '</div>';
        
        // Mostrar también los métodos directos
        echo '<div class="license-info">';
        echo '<h2>🧪 Test Directo de Métodos</h2>';
        echo '<ul>';
        echo '<li><strong>getLicenseType():</strong> <span style="color: #007bff; font-weight: bold;">' . $license->getLicenseType() . '</span></li>';
        echo '<li><strong>getKeyData("licensetype"):</strong> <span style="color: #007bff; font-weight: bold;">' . $license->getKeyData('licensetype') . '</span></li>';
        echo '</ul>';
        echo '</div>';
        
    } catch (Exception $e) {
        echo '<div style="color: red;">';
        echo '<h2>❌ Error</h2>';
        echo '<p>' . $e->getMessage() . '</p>';
        echo '</div>';
    }
    ?>
    
    <script>
        console.log("🔍 Verificando License Type en la página...");
        console.log("License Type Cell:", document.getElementById('license-type-cell'));
        console.log("License Type Value:", document.getElementById('license-type-cell').textContent);
        
        // Resaltar el License Type para que sea visible
        document.getElementById('license-type-cell').style.backgroundColor = '#e8f5e8';
        document.getElementById('license-type-cell').style.color = '#007bff';
        document.getElementById('license-type-cell').style.fontWeight = 'bold';
        document.getElementById('license-type-cell').style.fontSize = '16px';
    </script>
</body>
</html>
