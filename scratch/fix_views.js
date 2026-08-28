const fs = require('fs');
const path = require('path');

function walkDir(dir, callback) {
    fs.readdirSync(dir).forEach(f => {
        let dirPath = path.join(dir, f);
        let isDirectory = fs.statSync(dirPath).isDirectory();
        isDirectory ? walkDir(dirPath, callback) : callback(path.join(dir, f));
    });
}

function fixView(filePath) {
    if (!filePath.endsWith('.php')) return;
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    if (!content.includes('require VIEWS_PATH . \'/admin/layouts/sidebar.php\';')) {
        return;
    }

    console.log("Fixing:", filePath);

    // 1. Remove sidebar require
    content = content.replace("require VIEWS_PATH . '/admin/layouts/sidebar.php';\n", "");
    content = content.replace("require VIEWS_PATH . '/admin/layouts/sidebar.php';", "");

    // 2. Remove the old header/main/admin-content wrappers
    const topRegex = /<main class="admin-main">[\s\S]*?<header class="admin-topbar">[\s\S]*?<\/header>\s*<div class="admin-content">/m;
    content = content.replace(topRegex, "");

    // 3. Remove flash messages
    const flashRegex = /<\?php if \(!empty\(\$flash\['success'\]\)\): \?>[\s\S]*?<\?php endif; \?>\s*<\?php if \(!empty\(\$flash\['error'\]\)\): \?>[\s\S]*?<\?php endif; \?>/m;
    content = content.replace(flashRegex, "");

    // alternative flash message order
    const flashRegex2 = /<\?php if \(!empty\(\$flash\['error'\]\)\): \?>[\s\S]*?<\?php endif; \?>\s*<\?php if \(!empty\(\$flash\['success'\]\)\): \?>[\s\S]*?<\?php endif; \?>/m;
    content = content.replace(flashRegex2, "");

    // 4. Remove closing tags
    const bottomRegex = /<\/div>\s*<\/main>\s*<\?php require VIEWS_PATH \. '\/admin\/layouts\/footer\.php'; \?>/m;
    content = content.replace(bottomRegex, "<?php require VIEWS_PATH . '/admin/layouts/footer.php'; ?>");
    
    // Some files might have slightly different closing tags
    const bottomRegex2 = /<\/div>\s*<\/main>\s*<\?php/m;
    content = content.replace(bottomRegex2, "<?php");

    fs.writeFileSync(filePath, content, 'utf8');
}

walkDir(path.join(__dirname, '../views/admin'), fixView);
console.log("Done.");
