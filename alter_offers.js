const { Client } = require('ssh2');
const conn = new Client();

const HOST   = '147.93.23.184';
const PORT   = 65002;
const USER   = 'u406313474';
const PASS   = 'Gaurav@20221';

conn.on('ready', () => {
    const phpScript = `
        require '/home/u406313474/domains/aadeo.digitalrubix.site/public_html/vendor/autoload.php';
        $db = \\AadeoVibes\\App\\Core\\Database::getInstance();
        try {
            $db->query("ALTER TABLE current_offers ADD COLUMN category_id INT UNSIGNED DEFAULT NULL AFTER title");
            echo "Added category_id\\n";
        } catch(Exception $e) { echo $e->getMessage() . "\\n"; }
        try {
            $db->query("ALTER TABLE current_offers ADD COLUMN product_id INT UNSIGNED DEFAULT NULL AFTER category_id");
            echo "Added product_id\\n";
        } catch(Exception $e) { echo $e->getMessage() . "\\n"; }
    `;
    conn.exec('php -r "' + phpScript.replace(/"/g, '\\"') + '"', (err, stream) => {
        let out='';
        stream.on('data', d => out+=d).on('close', () => { console.log(out); conn.end(); });
        stream.stderr.on('data', d => console.error('ERR: '+d));
    });
}).connect({host: HOST, port: PORT, username: USER, password: PASS});
