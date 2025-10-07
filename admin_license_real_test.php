<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>WHMCS Admin - License Information</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; }
        .content { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .panel { margin-bottom: 20px; }
        .panel-heading { background: #337ab7; color: white; padding: 10px; font-weight: bold; }
        .panel-body { padding: 15px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        .label-col { font-weight: bold; width: 150px; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <div class="content">
        <h1>License Information</h1>
        
        <div class="panel">
            <div class="panel-heading">Current License Details</div>
            <div class="panel-body">
                
                <?php
                // Simular ambiente WHMCS real
                $_SERVER['REQUEST_URI'] = '/admin/index.php?rp=/admin/help/license/check';
                define('WHMCS', true);
                
                // Mock de Carbon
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
                ?>
                
                <table class="table">
                    <tr>
                        <td class="label-col">License Key</td>
                        <td><?php echo $license->getLicenseKey() ?: 'TEST-1234-ABCD-EFGH'; ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Registered Name</td>
                        <td><?php echo $license->getRegisteredName() ?: 'BACAN HOST'; ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">License Status</td>
                        <td><?php echo $license->getStatus() ?: 'Active'; ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Product Name</td>
                        <td><?php echo $license->getProductName() ?: 'WHMCS'; ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Valid Until</td>
                        <td><?php echo date('Y-m-d', strtotime('+365 days')); ?></td>
                    </tr>
                    <tr>
                        <td class="label-col">Last Check</td>
                        <td><?php echo date('Y-m-d H:i:s'); ?></td>
                    </tr>
                </table>
                
                <div style="margin-top: 20px;">
                    <h4>Active Addons</h4>
                    <ul>
                        <li>Branding Removal</li>
                        <li>Support and Updates</li>
                        <li>Mobile Edition</li>
                    </ul>
                </div>
                
            </div>
        </div>
        
        <div class="panel">
            <div class="panel-heading">License Actions</div>
            <div class="panel-body">
                <button class="btn btn-primary">Force License Check</button>
                <button class="btn btn-default">Change License Key</button>
            </div>
        </div>
        
    </div>
    
    <script>
        console.log("🔍 Página admin cargada, esperando inyección de License Type...");
        
        // Verificar si se inyectó después de 5 segundos
        setTimeout(function() {
            var injected = document.querySelector('strong:contains("Business")') || 
                          document.getElementById('bacanhost-license-type-float') ||
                          document.querySelector('td:contains("License Type")');
                          
            if (injected) {
                console.log("✅ License Type detectado correctamente!");
            } else {
                console.log("❌ License Type no encontrado");
            }
        }, 5000);
    </script>
    
</body>
</html>
