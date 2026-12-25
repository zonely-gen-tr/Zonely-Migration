<?php

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('zend.exception_ignore_args', '1');
umask(0077);
define('ZM_ROOT', dirname(__DIR__));
const ZM_SOURCES = [
    'tebex' => 'Tebex',
    'paynow' => 'PayNow',
    'craftingstore' => 'CraftingStore',
    'minestorecms' => 'MineStoreCMS',
    'azuriom' => 'Azuriom',
    'namelessmc' => 'NamelessMC',
    'leaderos' => 'LeaderOS',
    'minexon' => 'Minexon',
    'blysis' => 'Blysis',
    'crafter' => 'Crafter',
    'custom' => 'JSON',
];
const ZM_LIMIT = 67108864;

function check(bool $ok, string $message): void
{
    if (!$ok) {
        throw new DomainException($message);
    }
}
const ZM_TEXT = [
    'ar' => [
        'verify' => 'تحقّق من الوصول',
        'instruction' => 'افتح المجلد الخاص بجوار مجلد الموقع في مدير الملفات. انسخ رمز الاستخدام الواحد من',
        'code' => 'رمز الوصول',
        'choose' => 'اختر المصدر',
        'platform' => 'المنصة',
        'address' => 'عنوان الموقع السابق',
        'file' => 'ملف التصدير',
        'example' => 'تنزيل مثال',
        'optional' => 'اختياري',
        'fromFile' => 'استيراد من ملف',
        'destination' => 'إعدادات الموقع الوجهة',
        'game' => 'اللعبة',
        'editor' => 'اسم مستخدم المحرر',
        'first' => 'أول حساب تم إنشاؤه',
        'review' => 'راجع عملية النقل',
        'pricing' => 'حدّد الأسعار بأرصدة الموقع. اضبط أوامر التسليم والأدوار من لوحة التحكم بعد الاستيراد.',
        'manual' => 'راجعت الأسعار وسأضبط التسليم والأدوار.',
        'backup' => 'أنشأت نسخة احتياطية من قاعدة البيانات والصور. أوافق على استيراد البيانات وحذف الأداة بعد نجاح التحقق.',
        'verified' => 'تم التحقق من النقل',
        'close' => 'إغلاق',
        'back' => 'السابق',
        'next' => 'التالي',
        'preview' => 'معاينة',
        'check' => 'التحقق من النقل',
        'visit' => 'فتح الموقع',
        'crafter' => 'رمز Crafter Apps (اختياري)',
        'api' => 'مفتاح API',
        'scope' => 'بدون رمز يُستورد المحتوى العام فقط. يتطلب استيراد الحسابات والطلبات صلاحية الوصول.',
        'json' => 'تحقّق من ملف JSON وعنوان المصدر.',
        'domain' => 'أدخل اسم النطاق السابق فقط.',
        'size' => 'اختر ملف JSON بحجم لا يتجاوز 12 MiB.',
        'reading' => 'جارٍ قراءة المصدر…',
        'members' => 'الأعضاء',
        'categories' => 'الفئات',
        'products' => 'المنتجات',
        'orders' => 'الطلبات',
        'images' => 'الصور',
        'reviewWarnings' => 'مراجعة التحذيرات',
        'importing' => 'جارٍ الاستيراد…',
        'checking' => 'جارٍ التحقق…',
        'records' => 'السجلات التي تم التحقق منها',
        'warnings' => 'التحذيرات',
        'removed' => 'حُذف مجلد migrate. افحص الموقع قبل إعادة فتح المتجر.',
        'kept' => 'حُذفت الأداة وبقي مجلد migrate والملفات الأخرى في مكانها.',
        'locked' => 'اكتمل الاستيراد وأُقفلت الأداة. احذف migrate/setup.php من مدير الملفات.',
        'import' => 'بدء الاستيراد',
        'install' => 'ثبّت Zonely وضع مجلد migrate بجوار index.php.',
        'https' => 'افتح الصفحة عبر HTTPS.',
        'completed' => 'اكتمل النقل. احذف migrate/setup.php.',
        'reload' => 'أعد تحميل الصفحة.',
        'invalid' => 'الرمز غير صحيح أو منتهي الصلاحية.',
        'auth' => 'تحقّق من صلاحية الوصول أولًا.',
        'failure' => 'تحقّق من التثبيت وبيانات المصدر والاتصال بقاعدة البيانات.',
        'license' => 'افتح موقعك لتحديث الترخيص ثم عد إلى هنا.',
        'request' => 'تعذّر إكمال الطلب. تحقّق من حدود PHP وأعد تحميل الصفحة.',
        'other' => 'أخرى',
        'headless' => 'رمز Headless',
        'storeId' => 'معرّف المتجر',
        'sourceError' => 'تحقّق من عنوان المصدر ومفتاح API وصلاحيات الوصول.',
        'permission' => 'تحقّق من أذونات الملفات والمجلدات.',
        'price' => 'أدخل أسعار المنتجات بأعداد صحيحة من أرصدة الموقع.',
        'conflict' => 'تحقّق من تعارض السجلات.',
        'confirm' => 'راجع البيانات وأكّد النسخة الاحتياطية.',
        'mapping' => 'تحقّق من مطابقة السجلات.',
        'image' => 'الصورة مفقودة أو غير صالحة.',
        'access' => 'تحقّق من صلاحية الوصول إلى المحتوى.',
        'skipped' => 'بعض بيانات المصدر غير متاحة أو ناقصة.',
        'delivery' => 'تحقّق من إعدادات التسليم والأدوار.',
        'reset' => 'يجب إعادة تعيين كلمة المرور.',
        'balance' => 'تحقّق من الرصيد وتحويله إلى أرصدة الموقع.',
        'owner' => 'تحقّق من اسم مستخدم المحرر.',
        'changed' => 'تغيّر المصدر. أنشئ معاينة جديدة.',
        'restart' => 'أعد بدء النقل.',
        'limits' => 'بلغت حد النقل. تحقّق من حجم الملف.',
        'language' => 'تُستخدم اللغة الافتراضية.',
    ],
    'cs' => [
        'verify' => 'Ověřte přístup',
        'instruction' => 'Ve správci souborů otevřete soukromou složku vedle adresáře webu. Zkopírujte jednorázový kód ze souboru',
        'code' => 'Přístupový kód',
        'choose' => 'Vyberte zdroj',
        'platform' => 'Platforma',
        'address' => 'Adresa původního webu',
        'file' => 'Soubor exportu',
        'example' => 'Stáhnout ukázku',
        'optional' => 'volitelné',
        'fromFile' => 'Importovat ze souboru',
        'destination' => 'Nastavení cílového webu',
        'game' => 'Hra',
        'editor' => 'Uživatelské jméno redaktora',
        'first' => 'První účet',
        'review' => 'Zkontrolujte přenos',
        'pricing' => 'Zadejte ceny v kreditech webu. Po importu nastavte v panelu příkazy pro doručení a role.',
        'manual' => 'Ceny jsou zkontrolované. Nastavím doručení a role.',
        'backup' => 'Mám zálohu databáze a obrázků. Importovat data a po úspěšném ověření nástroj odstranit.',
        'verified' => 'Přenos ověřen',
        'close' => 'Zavřít',
        'back' => 'Zpět',
        'next' => 'Další',
        'preview' => 'Náhled',
        'check' => 'Ověřit přenos',
        'visit' => 'Přejít na web',
        'crafter' => 'Token Crafter Apps (volitelné)',
        'api' => 'Klíč API',
        'scope' => 'Bez tokenu se importuje pouze veřejný obsah. Účty a objednávky vyžadují oprávnění.',
        'json' => 'Zkontrolujte soubor JSON a adresu zdroje.',
        'domain' => 'Zadejte pouze původní doménu.',
        'size' => 'Vyberte soubor JSON do 12 MiB.',
        'reading' => 'Načítání zdroje…',
        'members' => 'Členové',
        'categories' => 'Kategorie',
        'products' => 'Produkty',
        'orders' => 'Objednávky',
        'images' => 'Obrázky',
        'reviewWarnings' => 'Zobrazit upozornění',
        'importing' => 'Importování…',
        'checking' => 'Kontrola…',
        'records' => 'Ověřené záznamy',
        'warnings' => 'Upozornění',
        'removed' => 'Složka migrate byla odstraněna. Před otevřením obchodu zkontrolujte web.',
        'kept' => 'Nástroj byl odstraněn. Složka migrate a ostatní soubory zůstaly zachovány.',
        'locked' => 'Import dokončen. Nástroj je uzamčen. Ve správci souborů odstraňte migrate/setup.php.',
        'import' => 'Importovat',
        'install' => 'Nainstalujte Zonely a umístěte složku migrate vedle index.php.',
        'https' => 'Otevřete stránku přes HTTPS.',
        'completed' => 'Přenos dokončen. Odstraňte migrate/setup.php.',
        'reload' => 'Obnovte stránku.',
        'invalid' => 'Neplatný kód nebo kód po vypršení platnosti.',
        'auth' => 'Nejprve ověřte přístup.',
        'failure' => 'Zkontrolujte instalaci, zdrojová data a připojení k databázi.',
        'license' => 'Otevřete web pro obnovení licence a pak se sem vraťte.',
        'request' => 'Požadavek selhal. Zkontrolujte limity PHP a obnovte stránku.',
        'other' => 'Jiná',
        'headless' => 'Token Headless',
        'storeId' => 'ID obchodu',
        'sourceError' => 'Zkontrolujte zdrojovou adresu, klíč API a oprávnění.',
        'permission' => 'Zkontrolujte oprávnění souborů a složek.',
        'price' => 'Ceny zadejte v celých kreditech.',
        'conflict' => 'Zkontrolujte konflikty záznamů.',
        'confirm' => 'Zkontrolujte data a potvrďte zálohu.',
        'mapping' => 'Zkontrolujte přiřazení záznamů.',
        'image' => 'Obrázek chybí nebo je neplatný.',
        'access' => 'Zkontrolujte přístup k obsahu.',
        'skipped' => 'Některá zdrojová data chybí nebo jsou neúplná.',
        'delivery' => 'Zkontrolujte doručení a role.',
        'reset' => 'Heslo je nutné obnovit.',
        'balance' => 'Zkontrolujte zůstatek a převod na kredity.',
        'owner' => 'Zkontrolujte uživatelské jméno redaktora.',
        'changed' => 'Zdroj se změnil. Obnovte náhled.',
        'restart' => 'Spusťte přenos znovu.',
        'limits' => 'Dosažen limit přenosu. Zkontrolujte velikost souboru.',
        'language' => 'Používá se výchozí jazyk.',
    ],
    'de' => [
        'verify' => 'Zugriff bestätigen',
        'instruction' => 'Öffne im Dateimanager den privaten Ordner neben dem Webverzeichnis. Kopiere den Einmalcode aus',
        'code' => 'Zugangscode',
        'choose' => 'Quelle auswählen',
        'platform' => 'Plattform',
        'address' => 'Bisherige Website',
        'file' => 'Exportdatei',
        'example' => 'Beispiel herunterladen',
        'optional' => 'optional',
        'fromFile' => 'Datei importieren',
        'destination' => 'Einstellungen der Zielseite',
        'game' => 'Spiel',
        'editor' => 'Benutzername der Redaktion',
        'first' => 'Erstes Konto',
        'review' => 'Übertragung prüfen',
        'pricing' => 'Gib die Preise in Credits an. Richte Lieferbefehle und Rollen nach dem Import im Dashboard ein.',
        'manual' => 'Ich habe die Preise geprüft und werde Lieferung und Rollen einrichten.',
        'backup' => 'Datenbank und Bilder sind gesichert. Daten importieren und das Werkzeug nach erfolgreicher Prüfung entfernen.',
        'verified' => 'Übertragung bestätigt',
        'close' => 'Schließen',
        'back' => 'Zurück',
        'next' => 'Weiter',
        'preview' => 'Vorschau',
        'check' => 'Übertragung prüfen',
        'visit' => 'Zur Website',
        'crafter' => 'Crafter Apps-Token (optional)',
        'api' => 'API-Schlüssel',
        'scope' => 'Ohne Token werden nur öffentliche Inhalte importiert. Konten und Bestellungen erfordern eine Freigabe.',
        'json' => 'Prüfe die JSON-Datei und die Quelladresse.',
        'domain' => 'Gib nur die alte Domain ein.',
        'size' => 'Wähle eine JSON-Datei bis 12 MiB.',
        'reading' => 'Quelle wird gelesen…',
        'members' => 'Mitglieder',
        'categories' => 'Kategorien',
        'products' => 'Produkte',
        'orders' => 'Bestellungen',
        'images' => 'Bilder',
        'reviewWarnings' => 'Warnungen prüfen',
        'importing' => 'Import läuft…',
        'checking' => 'Prüfung läuft…',
        'records' => 'Geprüfte Einträge',
        'warnings' => 'Warnungen',
        'removed' => 'Der Ordner migrate wurde gelöscht. Prüfe die Website vor dem Öffnen des Shops.',
        'kept' => 'Das Werkzeug wurde entfernt. Der Ordner migrate und die übrigen Dateien bleiben erhalten.',
        'locked' => 'Import abgeschlossen. Das Werkzeug ist gesperrt. Lösche migrate/setup.php im Dateimanager.',
        'import' => 'Importieren',
        'install' => 'Installiere Zonely und lege den Ordner migrate neben index.php ab.',
        'https' => 'Öffne die Seite über HTTPS.',
        'completed' => 'Übertragung abgeschlossen. Lösche migrate/setup.php.',
        'reload' => 'Lade die Seite neu.',
        'invalid' => 'Der Code ist falsch oder abgelaufen.',
        'auth' => 'Bestätige zuerst den Zugriff.',
        'failure' => 'Prüfe Installation, Quelldaten und Datenbankverbindung.',
        'license' => 'Öffne deine Website zum Aktualisieren der Lizenz und kehre dann hierher zurück.',
        'request' => 'Anfrage fehlgeschlagen. Prüfe die PHP-Limits und lade die Seite neu.',
        'other' => 'Sonstige',
        'headless' => 'Headless-Token',
        'storeId' => 'Shop-ID',
        'sourceError' => 'Prüfe Quelladresse, API-Schlüssel und Zugriffsrechte.',
        'permission' => 'Prüfe die Datei- und Ordnerrechte.',
        'price' => 'Gib die Preise in ganzen Credits an.',
        'conflict' => 'Prüfe die Einträge auf Konflikte.',
        'confirm' => 'Prüfe die Daten und bestätige die Sicherung.',
        'mapping' => 'Prüfe die Zuordnung der Einträge.',
        'image' => 'Bild fehlt oder ist ungültig.',
        'access' => 'Prüfe den Zugriff auf diesen Inhalt.',
        'skipped' => 'Einige Quelldaten fehlen oder sind unvollständig.',
        'delivery' => 'Prüfe Liefer- und Rolleneinstellungen.',
        'reset' => 'Das Passwort muss zurückgesetzt werden.',
        'balance' => 'Prüfe Guthaben und Umrechnung in Credits.',
        'owner' => 'Prüfe den Benutzernamen der Redaktion.',
        'changed' => 'Die Quelle wurde geändert. Erstelle eine neue Vorschau.',
        'restart' => 'Starte die Übertragung neu.',
        'limits' => 'Übertragungslimit erreicht. Prüfe die Dateigröße.',
        'language' => 'Die Standardsprache wird verwendet.',
    ],
    'en' => [
        'verify' => 'Verify access',
        'instruction' => 'In File Manager, open the private folder beside the web root. Copy the one-time code from',
        'code' => 'Access code',
        'choose' => 'Choose your source',
        'platform' => 'Platform',
        'address' => 'Previous site address',
        'file' => 'Site export',
        'example' => 'Download an example',
        'optional' => 'optional',
        'fromFile' => 'Use a file export',
        'destination' => 'Destination settings',
        'game' => 'Game',
        'editor' => 'Editor username',
        'first' => 'First installed account',
        'review' => 'Review the transfer',
        'pricing' => 'Set prices in site credits. Configure delivery commands and roles in the dashboard after import.',
        'manual' => 'I reviewed the prices and will configure delivery and roles.',
        'backup' => 'I backed up the database and images. Import the data and remove the tool on success.',
        'verified' => 'Transfer verified',
        'close' => 'Close',
        'back' => 'Back',
        'next' => 'Next',
        'preview' => 'Preview',
        'check' => 'Check transfer',
        'visit' => 'Go to site',
        'crafter' => 'Crafter Apps token (optional)',
        'api' => 'API key',
        'scope' => 'Without a token, only public content is imported. Accounts and orders require authorization.',
        'json' => 'Check the JSON file and source address.',
        'domain' => 'Enter only the old domain.',
        'size' => 'Select a JSON file up to 12 MiB.',
        'reading' => 'Reading source…',
        'members' => 'Members',
        'categories' => 'Categories',
        'products' => 'Products',
        'orders' => 'Orders',
        'images' => 'Images',
        'reviewWarnings' => 'Review warnings',
        'importing' => 'Importing…',
        'checking' => 'Checking…',
        'records' => 'Verified records',
        'warnings' => 'Warnings',
        'removed' => 'The migrate folder was removed. Check your site before reopening the store.',
        'kept' => 'The tool was removed. The migrate folder and its other files were kept.',
        'locked' => 'Import complete. The tool is locked. Delete migrate/setup.php in File Manager.',
        'import' => 'Import',
        'install' => 'Install Zonely and place the migrate folder next to index.php.',
        'https' => 'Open this page over HTTPS.',
        'completed' => 'Transfer complete. Remove migrate/setup.php.',
        'reload' => 'Reload the page.',
        'invalid' => 'Incorrect or expired code.',
        'auth' => 'Verify your access first.',
        'failure' => 'Check the installation, source data and database connection.',
        'license' => 'Open your site to refresh its license, then return here.',
        'request' => 'Request failed. Check the PHP limits and reload.',
        'other' => 'Other',
        'headless' => 'Headless token',
        'storeId' => 'Store ID',
        'sourceError' => 'Check the source address, API key and access permissions.',
        'permission' => 'Check file and folder permissions.',
        'price' => 'Review the product prices in whole credits.',
        'conflict' => 'Check for conflicting records.',
        'confirm' => 'Review the data and confirm your backup.',
        'mapping' => 'Check the record mapping.',
        'image' => 'Image missing or invalid.',
        'access' => 'Check access to this content.',
        'skipped' => 'Some source data is unavailable or incomplete.',
        'delivery' => 'Check delivery and role settings.',
        'reset' => 'A password reset is required.',
        'balance' => 'Review the balance and credit conversion.',
        'owner' => 'Check the editor username.',
        'changed' => 'The source changed. Generate a new preview.',
        'restart' => 'Start the transfer again.',
        'limits' => 'Transfer limit reached. Check the file size.',
        'language' => 'Using the default language.',
    ],
    'es' => [
        'verify' => 'Verifica tu acceso',
        'instruction' => 'En el gestor de archivos, abre la carpeta privada junto al directorio web. Copia el código de un solo uso de',
        'code' => 'Código de acceso',
        'choose' => 'Elige el origen',
        'platform' => 'Plataforma',
        'address' => 'Dirección del sitio anterior',
        'file' => 'Archivo exportado',
        'example' => 'Descargar ejemplo',
        'optional' => 'opcional',
        'fromFile' => 'Importar desde un archivo',
        'destination' => 'Ajustes del sitio de destino',
        'game' => 'Juego',
        'editor' => 'Usuario del editor',
        'first' => 'Primera cuenta creada',
        'review' => 'Revisa la transferencia',
        'pricing' => 'Indica los precios en créditos del sitio. Configura los comandos de entrega y los roles en el panel tras la importación.',
        'manual' => 'He revisado los precios y configuraré la entrega y los roles.',
        'backup' => 'He guardado una copia de la base de datos y las imágenes. Importar y eliminar la herramienta si la operación tiene éxito.',
        'verified' => 'Transferencia verificada',
        'close' => 'Cerrar',
        'back' => 'Atrás',
        'next' => 'Siguiente',
        'preview' => 'Vista previa',
        'check' => 'Verificar transferencia',
        'visit' => 'Ir al sitio',
        'crafter' => 'Token de Crafter Apps (opcional)',
        'api' => 'Clave API',
        'scope' => 'Sin token solo se importa el contenido público. Las cuentas y los pedidos requieren autorización.',
        'json' => 'Revisa el archivo JSON y la dirección de origen.',
        'domain' => 'Introduce solo el dominio anterior.',
        'size' => 'Selecciona un archivo JSON de hasta 12 MiB.',
        'reading' => 'Leyendo el origen…',
        'members' => 'Miembros',
        'categories' => 'Categorías',
        'products' => 'Productos',
        'orders' => 'Pedidos',
        'images' => 'Imágenes',
        'reviewWarnings' => 'Revisar avisos',
        'importing' => 'Importando…',
        'checking' => 'Verificando…',
        'records' => 'Registros verificados',
        'warnings' => 'Avisos',
        'removed' => 'Se eliminó la carpeta migrate. Revisa el sitio antes de reabrir la tienda.',
        'kept' => 'Se eliminó la herramienta. Se conservaron la carpeta migrate y los demás archivos.',
        'locked' => 'Importación completa. La herramienta está bloqueada. Elimina migrate/setup.php desde el gestor de archivos.',
        'import' => 'Importar',
        'install' => 'Instala Zonely y coloca la carpeta migrate junto a index.php.',
        'https' => 'Abre la página con HTTPS.',
        'completed' => 'Transferencia completa. Elimina migrate/setup.php.',
        'reload' => 'Recarga la página.',
        'invalid' => 'Código incorrecto o caducado.',
        'auth' => 'Verifica primero tu acceso.',
        'failure' => 'Revisa la instalación, los datos de origen y la conexión a la base de datos.',
        'license' => 'Abre tu sitio para actualizar la licencia y vuelve aquí.',
        'request' => 'Error de solicitud. Revisa los límites de PHP y recarga la página.',
        'other' => 'Otro',
        'headless' => 'Token de Headless',
        'storeId' => 'ID de tienda',
        'sourceError' => 'Revisa la dirección de origen, la clave API y los permisos de acceso.',
        'permission' => 'Revisa los permisos de archivos y carpetas.',
        'price' => 'Usa números enteros para los precios en créditos.',
        'conflict' => 'Comprueba si hay registros en conflicto.',
        'confirm' => 'Revisa los datos y confirma la copia de seguridad.',
        'mapping' => 'Revisa la asignación de registros.',
        'image' => 'La imagen falta o no es válida.',
        'access' => 'Revisa el acceso a este contenido.',
        'skipped' => 'Faltan datos de origen o están incompletos.',
        'delivery' => 'Revisa la entrega y los roles.',
        'reset' => 'Hay que restablecer la contraseña.',
        'balance' => 'Revisa el saldo y la conversión a créditos.',
        'owner' => 'Comprueba el usuario del editor.',
        'changed' => 'El origen ha cambiado. Genera otra vista previa.',
        'restart' => 'Reinicia la transferencia.',
        'limits' => 'Se alcanzó el límite de transferencia. Revisa el tamaño del archivo.',
        'language' => 'Se usa el idioma predeterminado.',
    ],
    'fr' => [
        'verify' => 'Vérifiez votre accès',
        'instruction' => 'Dans le gestionnaire de fichiers, ouvrez le dossier privé à côté du répertoire web. Copiez le code à usage unique depuis',
        'code' => 'Code d’accès',
        'choose' => 'Choisissez la source',
        'platform' => 'Plateforme',
        'address' => 'Adresse de l’ancien site',
        'file' => 'Fichier exporté',
        'example' => 'Télécharger un exemple',
        'optional' => 'facultatif',
        'fromFile' => 'Importer un fichier',
        'destination' => 'Paramètres du site cible',
        'game' => 'Jeu',
        'editor' => 'Identifiant du rédacteur',
        'first' => 'Premier compte créé',
        'review' => 'Vérifiez le transfert',
        'pricing' => 'Indiquez les prix en crédits du site. Après l’importation, configurez les commandes de livraison et les rôles dans le tableau de bord.',
        'manual' => 'J’ai vérifié les prix et je configurerai la livraison et les rôles.',
        'backup' => 'J’ai sauvegardé la base de données et les images. Importer les données et supprimer l’outil si l’opération réussit.',
        'verified' => 'Transfert vérifié',
        'close' => 'Fermer',
        'back' => 'Retour',
        'next' => 'Suivant',
        'preview' => 'Aperçu',
        'check' => 'Vérifier le transfert',
        'visit' => 'Voir le site',
        'crafter' => 'Jeton Crafter Apps (facultatif)',
        'api' => 'Clé API',
        'scope' => 'Sans jeton, seuls les contenus publics sont importés. Les comptes et commandes nécessitent une autorisation.',
        'json' => 'Vérifiez le fichier JSON et l’adresse source.',
        'domain' => 'Saisissez uniquement l’ancien domaine.',
        'size' => 'Choisissez un fichier JSON de 12 Mio maximum.',
        'reading' => 'Lecture de la source…',
        'members' => 'Membres',
        'categories' => 'Catégories',
        'products' => 'Produits',
        'orders' => 'Commandes',
        'images' => 'Images',
        'reviewWarnings' => 'Voir les avertissements',
        'importing' => 'Importation…',
        'checking' => 'Vérification…',
        'records' => 'Éléments vérifiés',
        'warnings' => 'Avertissements',
        'removed' => 'Le dossier migrate a été supprimé. Vérifiez votre site avant de rouvrir la boutique.',
        'kept' => 'L’outil a été supprimé. Le dossier migrate et les autres fichiers ont été conservés.',
        'locked' => 'Importation terminée. L’outil est verrouillé. Supprimez migrate/setup.php dans le gestionnaire de fichiers.',
        'import' => 'Importer',
        'install' => 'Installez Zonely et placez le dossier migrate à côté de index.php.',
        'https' => 'Ouvrez cette page en HTTPS.',
        'completed' => 'Transfert terminé. Supprimez migrate/setup.php.',
        'reload' => 'Rechargez la page.',
        'invalid' => 'Code incorrect ou expiré.',
        'auth' => 'Vérifiez d’abord votre accès.',
        'failure' => 'Vérifiez l’installation, les données sources et la connexion à la base de données.',
        'license' => 'Ouvrez votre site pour actualiser la licence, puis revenez ici.',
        'request' => 'Échec de la requête. Vérifiez les limites PHP et rechargez la page.',
        'other' => 'Autre',
        'headless' => 'Jeton Headless',
        'storeId' => 'ID de boutique',
        'sourceError' => 'Vérifiez l’adresse source, la clé API et les autorisations.',
        'permission' => 'Vérifiez les droits des fichiers et dossiers.',
        'price' => 'Exprimez les prix en crédits entiers.',
        'conflict' => 'Vérifiez les conflits entre les enregistrements.',
        'confirm' => 'Vérifiez les données et confirmez la sauvegarde.',
        'mapping' => 'Vérifiez la correspondance des enregistrements.',
        'image' => 'Image absente ou incorrecte.',
        'access' => 'Vérifiez les droits d’accès à ce contenu.',
        'skipped' => 'Certaines données sources sont indisponibles ou incomplètes.',
        'delivery' => 'Vérifiez les paramètres de livraison et les rôles.',
        'reset' => 'Le mot de passe doit être réinitialisé.',
        'balance' => 'Vérifiez le solde et la conversion en crédits.',
        'owner' => 'Vérifiez l’identifiant du rédacteur.',
        'changed' => 'La source a changé. Générez un nouvel aperçu.',
        'restart' => 'Relancez le transfert.',
        'limits' => 'Limite de transfert atteinte. Vérifiez la taille du fichier.',
        'language' => 'La langue par défaut est utilisée.',
    ],
    'hi' => [
        'verify' => 'पहुँच की पुष्टि करें',
        'instruction' => 'फ़ाइल मैनेजर में साइट की मूल डायरेक्टरी के पास मौजूद निजी फ़ोल्डर खोलें। इस फ़ाइल से एक बार इस्तेमाल होने वाला कोड कॉपी करें',
        'code' => 'एक्सेस कोड',
        'choose' => 'स्रोत चुनें',
        'platform' => 'प्लैटफ़ॉर्म',
        'address' => 'पुरानी साइट का पता',
        'file' => 'निर्यात की गई फ़ाइल',
        'example' => 'नमूना डाउनलोड करें',
        'optional' => 'वैकल्पिक',
        'fromFile' => 'फ़ाइल से आयात करें',
        'destination' => 'नई साइट की सेटिंग',
        'game' => 'गेम',
        'editor' => 'संपादक का उपयोगकर्ता नाम',
        'first' => 'पहला खाता',
        'review' => 'डेटा की समीक्षा करें',
        'pricing' => 'साइट के क्रेडिट में कीमतें दर्ज करें। आयात के बाद डैशबोर्ड में डिलीवरी कमांड और भूमिकाएँ तय करें।',
        'manual' => 'मैंने कीमतें जाँच ली हैं। डिलीवरी और भूमिकाएँ बाद में तय करूँगा।',
        'backup' => 'मैंने डेटाबेस और चित्रों का बैकअप ले लिया है। डेटा आयात करें और सफल सत्यापन के बाद टूल हटा दें।',
        'verified' => 'डेटा का सत्यापन पूरा हुआ',
        'close' => 'बंद करें',
        'back' => 'पीछे',
        'next' => 'आगे',
        'preview' => 'पूर्वावलोकन',
        'check' => 'डेटा जाँचें',
        'visit' => 'साइट खोलें',
        'crafter' => 'Crafter Apps टोकन (वैकल्पिक)',
        'api' => 'API कुंजी',
        'scope' => 'टोकन के बिना सिर्फ़ सार्वजनिक सामग्री आयात होगी। खातों और ऑर्डर के लिए अनुमति चाहिए।',
        'json' => 'JSON फ़ाइल और स्रोत का पता जाँचें।',
        'domain' => 'सिर्फ़ पुराना डोमेन दर्ज करें।',
        'size' => 'अधिकतम 12 MiB की JSON फ़ाइल चुनें।',
        'reading' => 'स्रोत पढ़ा जा रहा है…',
        'members' => 'सदस्य',
        'categories' => 'श्रेणियाँ',
        'products' => 'उत्पाद',
        'orders' => 'ऑर्डर',
        'images' => 'चित्र',
        'reviewWarnings' => 'चेतावनियाँ देखें',
        'importing' => 'आयात जारी है…',
        'checking' => 'जाँच जारी है…',
        'records' => 'सत्यापित रिकॉर्ड',
        'warnings' => 'चेतावनियाँ',
        'removed' => 'migrate फ़ोल्डर हटा दिया गया है। स्टोर दोबारा खोलने से पहले साइट जाँचें।',
        'kept' => 'टूल हटा दिया गया है। migrate फ़ोल्डर और बाकी फ़ाइलें सुरक्षित हैं।',
        'locked' => 'आयात पूरा हुआ और टूल लॉक है। फ़ाइल मैनेजर से migrate/setup.php हटाएँ।',
        'import' => 'आयात करें',
        'install' => 'Zonely इंस्टॉल करें और migrate फ़ोल्डर को index.php के साथ रखें।',
        'https' => 'यह पेज HTTPS से खोलें।',
        'completed' => 'स्थानांतरण पूरा हुआ। migrate/setup.php हटाएँ।',
        'reload' => 'पेज फिर से लोड करें।',
        'invalid' => 'कोड ग़लत है या उसकी अवधि समाप्त हो गई है।',
        'auth' => 'पहले अपनी पहुँच की पुष्टि करें।',
        'failure' => 'इंस्टॉलेशन, स्रोत डेटा और डेटाबेस कनेक्शन जाँचें।',
        'license' => 'लाइसेंस अपडेट करने के लिए अपनी साइट खोलें और यहाँ लौटें।',
        'request' => 'अनुरोध विफल रहा। PHP की सीमाएँ जाँचें और पेज फिर लोड करें।',
        'other' => 'अन्य',
        'headless' => 'Headless टोकन',
        'storeId' => 'स्टोर आईडी',
        'sourceError' => 'स्रोत का पता, API कुंजी और अनुमतियाँ जाँचें।',
        'permission' => 'फ़ाइल और फ़ोल्डर की अनुमतियाँ जाँचें।',
        'price' => 'उत्पादों की कीमतें पूर्ण क्रेडिट में दर्ज करें।',
        'conflict' => 'रिकॉर्ड में टकराव की जाँच करें।',
        'confirm' => 'डेटा जाँचें और बैकअप की पुष्टि करें।',
        'mapping' => 'रिकॉर्ड का मिलान जाँचें।',
        'image' => 'चित्र मौजूद नहीं है या अमान्य है।',
        'access' => 'इस सामग्री की पहुँच जाँचें।',
        'skipped' => 'कुछ स्रोत डेटा मौजूद नहीं है या अधूरा है।',
        'delivery' => 'डिलीवरी और भूमिकाओं की सेटिंग जाँचें।',
        'reset' => 'पासवर्ड रीसेट करना होगा।',
        'balance' => 'बैलेंस और क्रेडिट में रूपांतरण जाँचें।',
        'owner' => 'संपादक का उपयोगकर्ता नाम जाँचें।',
        'changed' => 'स्रोत बदल गया है। नया पूर्वावलोकन देखें।',
        'restart' => 'फिर से स्थानांतरण शुरू करें।',
        'limits' => 'स्थानांतरण सीमा पूरी हो गई है। फ़ाइल का आकार जाँचें।',
        'language' => 'डिफ़ॉल्ट भाषा इस्तेमाल हो रही है।',
    ],
    'hu' => [
        'verify' => 'Hozzáférés igazolása',
        'instruction' => 'A fájlkezelőben nyisd meg a webhely gyökérmappája melletti privát mappát. Másold ki az egyszeri kódot ebből a fájlból',
        'code' => 'Hozzáférési kód',
        'choose' => 'Válassz forrást',
        'platform' => 'Platform',
        'address' => 'Régi webhely címe',
        'file' => 'Exportfájl',
        'example' => 'Minta letöltése',
        'optional' => 'nem kötelező',
        'fromFile' => 'Importálás fájlból',
        'destination' => 'Célwebhely beállításai',
        'game' => 'Játék',
        'editor' => 'A szerkesztő felhasználóneve',
        'first' => 'Első fiók',
        'review' => 'Átvitel áttekintése',
        'pricing' => 'Az árakat kreditben add meg. Az importálás után állítsd be a kézbesítési parancsokat és a szerepköröket a vezérlőpulton.',
        'manual' => 'Ellenőriztem az árakat. Beállítom a kézbesítést és a szerepköröket.',
        'backup' => 'Mentettem az adatbázist és a képeket. Az importálás sikeres ellenőrzése után törölhető az eszköz.',
        'verified' => 'Átvitel ellenőrizve',
        'close' => 'Bezárás',
        'back' => 'Vissza',
        'next' => 'Tovább',
        'preview' => 'Előnézet',
        'check' => 'Átvitel ellenőrzése',
        'visit' => 'Webhely megnyitása',
        'crafter' => 'Crafter Apps-token (nem kötelező)',
        'api' => 'API-kulcs',
        'scope' => 'Token nélkül csak nyilvános tartalom importálható. A fiókokhoz és a rendelésekhez engedély szükséges.',
        'json' => 'Ellenőrizd a JSON-fájlt és a forrás címét.',
        'domain' => 'Csak a régi domainnevet add meg.',
        'size' => 'Legfeljebb 12 MiB méretű JSON-fájlt válassz.',
        'reading' => 'Forrás beolvasása…',
        'members' => 'Tagok',
        'categories' => 'Kategóriák',
        'products' => 'Termékek',
        'orders' => 'Rendelések',
        'images' => 'Képek',
        'reviewWarnings' => 'Figyelmeztetések áttekintése',
        'importing' => 'Importálás…',
        'checking' => 'Ellenőrzés…',
        'records' => 'Ellenőrzött rekordok',
        'warnings' => 'Figyelmeztetések',
        'removed' => 'A migrate mappa törölve. Az áruház újbóli megnyitása előtt ellenőrizd az oldalt.',
        'kept' => 'Az eszközt eltávolítottuk. A migrate mappa és a többi fájl megmaradt.',
        'locked' => 'Az importálás befejeződött. Az eszköz zárolva. Töröld a migrate/setup.php fájlt a fájlkezelőben.',
        'import' => 'Importálás',
        'install' => 'Telepítsd a Zonelyt, majd helyezd a migrate mappát az index.php mellé.',
        'https' => 'Az oldalt HTTPS-en keresztül nyisd meg.',
        'completed' => 'Átvitel kész. Töröld a migrate/setup.php fájlt.',
        'reload' => 'Töltsd újra az oldalt.',
        'invalid' => 'Hibás vagy lejárt kód.',
        'auth' => 'Előbb igazold a hozzáférést.',
        'failure' => 'Ellenőrizd a telepítést, a forrásadatokat és az adatbázis-kapcsolatot.',
        'license' => 'Nyisd meg a webhelyet a licenc frissítéséhez, majd térj vissza ide.',
        'request' => 'A kérés sikertelen. Ellenőrizd a PHP korlátait és töltsd újra az oldalt.',
        'other' => 'Egyéb',
        'headless' => 'Headless-token',
        'storeId' => 'Áruházazonosító',
        'sourceError' => 'Ellenőrizd a forrás címét, az API-kulcsot és a hozzáférést.',
        'permission' => 'Ellenőrizd a fájlok és mappák jogosultságait.',
        'price' => 'Az árakat egész kreditekben add meg.',
        'conflict' => 'Ellenőrizd az ütköző rekordokat.',
        'confirm' => 'Ellenőrizd az adatokat és igazold a mentést.',
        'mapping' => 'Ellenőrizd a rekordok párosítását.',
        'image' => 'A kép hiányzik vagy hibás.',
        'access' => 'Ellenőrizd a tartalom elérhetőségét.',
        'skipped' => 'Egyes forrásadatok hiányosak vagy nem érhetők el.',
        'delivery' => 'Ellenőrizd a kézbesítést és a szerepköröket.',
        'reset' => 'Új jelszót kell beállítani.',
        'balance' => 'Ellenőrizd az egyenleget és a kreditre váltást.',
        'owner' => 'Ellenőrizd a szerkesztő felhasználónevét.',
        'changed' => 'A forrás megváltozott. Készíts új előnézetet.',
        'restart' => 'Indítsd újra az átvitelt.',
        'limits' => 'Elérted az átviteli korlátot. Ellenőrizd a fájl méretét.',
        'language' => 'Az alapértelmezett nyelv van használatban.',
    ],
    'it' => [
        'verify' => 'Verifica l’accesso',
        'instruction' => 'Nel gestore dei file, apri la cartella privata accanto alla directory del sito. Copia il codice monouso da',
        'code' => 'Codice di accesso',
        'choose' => 'Scegli l’origine',
        'platform' => 'Piattaforma',
        'address' => 'Indirizzo del vecchio sito',
        'file' => 'File esportato',
        'example' => 'Scarica un esempio',
        'optional' => 'facoltativo',
        'fromFile' => 'Importa da file',
        'destination' => 'Impostazioni del sito di destinazione',
        'game' => 'Gioco',
        'editor' => 'Nome utente dell’editor',
        'first' => 'Primo account creato',
        'review' => 'Controlla il trasferimento',
        'pricing' => 'Imposta i prezzi in crediti del sito. Dopo l’importazione, configura i comandi di consegna e i ruoli nel pannello.',
        'manual' => 'Ho controllato i prezzi e configurerò la consegna e i ruoli.',
        'backup' => 'Ho salvato una copia del database e delle immagini. Importa i dati e rimuovi lo strumento se l’operazione riesce.',
        'verified' => 'Trasferimento verificato',
        'close' => 'Chiudi',
        'back' => 'Indietro',
        'next' => 'Avanti',
        'preview' => 'Anteprima',
        'check' => 'Verifica trasferimento',
        'visit' => 'Vai al sito',
        'crafter' => 'Token Crafter Apps (facoltativo)',
        'api' => 'Chiave API',
        'scope' => 'Senza token vengono importati solo contenuti pubblici. Account e ordini richiedono l’autorizzazione.',
        'json' => 'Controlla il file JSON e l’indirizzo di origine.',
        'domain' => 'Inserisci solo il vecchio dominio.',
        'size' => 'Scegli un file JSON fino a 12 MiB.',
        'reading' => 'Lettura dell’origine…',
        'members' => 'Membri',
        'categories' => 'Categorie',
        'products' => 'Prodotti',
        'orders' => 'Ordini',
        'images' => 'Immagini',
        'reviewWarnings' => 'Controlla gli avvisi',
        'importing' => 'Importazione…',
        'checking' => 'Verifica…',
        'records' => 'Record verificati',
        'warnings' => 'Avvisi',
        'removed' => 'La cartella migrate è stata eliminata. Controlla il sito prima di riaprire il negozio.',
        'kept' => 'Lo strumento è stato rimosso. La cartella migrate e gli altri file sono stati conservati.',
        'locked' => 'Importazione completata. Lo strumento è bloccato. Elimina migrate/setup.php dal gestore dei file.',
        'import' => 'Importa',
        'install' => 'Installa Zonely e posiziona la cartella migrate accanto a index.php.',
        'https' => 'Apri la pagina tramite HTTPS.',
        'completed' => 'Trasferimento completato. Elimina migrate/setup.php.',
        'reload' => 'Ricarica la pagina.',
        'invalid' => 'Codice errato o scaduto.',
        'auth' => 'Verifica prima l’accesso.',
        'failure' => 'Controlla l’installazione, i dati di origine e la connessione al database.',
        'license' => 'Apri il sito per aggiornare la licenza e poi torna qui.',
        'request' => 'Richiesta non riuscita. Controlla i limiti di PHP e ricarica.',
        'other' => 'Altro',
        'headless' => 'Token Headless',
        'storeId' => 'ID negozio',
        'sourceError' => 'Controlla l’indirizzo di origine, la chiave API e i permessi di accesso.',
        'permission' => 'Controlla i permessi dei file e delle cartelle.',
        'price' => 'Indica i prezzi in crediti interi.',
        'conflict' => 'Controlla i record in conflitto.',
        'confirm' => 'Verifica i dati e conferma il backup.',
        'mapping' => 'Controlla la corrispondenza dei record.',
        'image' => 'Immagine mancante o non valida.',
        'access' => 'Controlla l’accesso a questo contenuto.',
        'skipped' => 'Alcuni dati di origine sono incompleti o non disponibili.',
        'delivery' => 'Verifica le impostazioni di consegna e i ruoli.',
        'reset' => 'È necessario reimpostare la password.',
        'balance' => 'Verifica il saldo e la conversione in crediti.',
        'owner' => 'Verifica il nome utente dell’editor.',
        'changed' => 'L’origine è cambiata. Genera una nuova anteprima.',
        'restart' => 'Riavvia il trasferimento.',
        'limits' => 'Limite di trasferimento raggiunto. Controlla la dimensione del file.',
        'language' => 'È in uso la lingua predefinita.',
    ],
    'ja' => [
        'verify' => 'アクセスを確認',
        'instruction' => 'ファイルマネージャーでサイトのルートディレクトリと同じ階層にある非公開フォルダーを開き、次のファイルからワンタイムコードをコピーしてください。',
        'code' => 'アクセスコード',
        'choose' => '移行元を選択',
        'platform' => 'プラットフォーム',
        'address' => '移行元のサイトアドレス',
        'file' => 'エクスポートファイル',
        'example' => 'サンプルをダウンロード',
        'optional' => '任意',
        'fromFile' => 'ファイルからインポート',
        'destination' => '移行先の設定',
        'game' => 'ゲーム',
        'editor' => '編集者のユーザー名',
        'first' => '最初に作成したアカウント',
        'review' => '移行内容の確認',
        'pricing' => '価格はサイトのクレジット単位で入力してください。インポート後に管理画面で配布コマンドとロールを設定してください。',
        'manual' => '価格を確認しました。配布とロールは後で設定します。',
        'backup' => 'データベースと画像をバックアップしました。データを取り込み、検証に成功したらツールを削除します。',
        'verified' => '移行の検証が完了しました',
        'close' => '閉じる',
        'back' => '戻る',
        'next' => '次へ',
        'preview' => 'プレビュー',
        'check' => '移行内容を確認',
        'visit' => 'サイトを開く',
        'crafter' => 'Crafter Apps トークン（任意）',
        'api' => 'API キー',
        'scope' => 'トークンがない場合は公開コンテンツのみを取り込みます。アカウントと注文の移行には権限が必要です。',
        'json' => 'JSON ファイルと移行元のアドレスを確認してください。',
        'domain' => '移行元のドメインのみを入力してください。',
        'size' => '12 MiB 以下の JSON ファイルを選択してください。',
        'reading' => '移行元を読み込み中…',
        'members' => 'メンバー',
        'categories' => 'カテゴリー',
        'products' => '商品',
        'orders' => '注文',
        'images' => '画像',
        'reviewWarnings' => '警告を確認',
        'importing' => 'インポート中…',
        'checking' => '確認中…',
        'records' => '検証済みのレコード',
        'warnings' => '警告',
        'removed' => 'migrate フォルダーを削除しました。ストアを再開する前にサイトを確認してください。',
        'kept' => 'ツールを削除しました。migrate フォルダーとほかのファイルは残っています。',
        'locked' => 'インポートが完了し、ツールがロックされました。ファイルマネージャーで migrate/setup.php を削除してください。',
        'import' => 'インポート',
        'install' => 'Zonely をインストールし、migrate フォルダーを index.php と同じ階層に配置してください。',
        'https' => 'HTTPS で開いてください。',
        'completed' => '移行は完了しました。migrate/setup.php を削除してください。',
        'reload' => 'ページを再読み込みしてください。',
        'invalid' => 'コードが正しくないか、有効期限が切れています。',
        'auth' => '先にアクセス権を確認してください。',
        'failure' => 'インストール設定、移行元データ、データベース接続を確認してください。',
        'license' => 'サイトを開いてライセンスを更新し、ここに戻ってください。',
        'request' => 'リクエストが失敗しました。PHP の制限を確認し、ページを再読み込みしてください。',
        'other' => 'その他',
        'headless' => 'Headless トークン',
        'storeId' => 'ストア ID',
        'sourceError' => '移行元のアドレス、API キー、アクセス権を確認してください。',
        'permission' => 'ファイルとフォルダーの権限を確認してください。',
        'price' => '商品の価格は整数のクレジットで入力してください。',
        'conflict' => 'レコードの競合を確認してください。',
        'confirm' => 'データを確認し、バックアップ済みであることを確認してください。',
        'mapping' => 'レコードの対応関係を確認してください。',
        'image' => '画像がないか無効です。',
        'access' => 'このコンテンツのアクセス権を確認してください。',
        'skipped' => '一部の移行元データが取得できないか不完全です。',
        'delivery' => '配布とロールの設定を確認してください。',
        'reset' => 'パスワードのリセットが必要です。',
        'balance' => '残高とクレジット換算を確認してください。',
        'owner' => '編集者のユーザー名を確認してください。',
        'changed' => '移行元が変更されました。もう一度プレビューしてください。',
        'restart' => '移行をやり直してください。',
        'limits' => '転送上限に達しました。ファイルサイズを確認してください。',
        'language' => '既定の言語を使用しています。',
    ],
    'nb' => [
        'verify' => 'Bekreft tilgang',
        'instruction' => 'Åpne den private mappen ved siden av nettstedets rotmappe i filbehandleren. Kopier engangskoden fra',
        'code' => 'Tilgangskode',
        'choose' => 'Velg kilde',
        'platform' => 'Plattform',
        'address' => 'Gammel nettadresse',
        'file' => 'Eksportfil',
        'example' => 'Last ned eksempel',
        'optional' => 'valgfritt',
        'fromFile' => 'Importer fra fil',
        'destination' => 'Innstillinger for målnettstedet',
        'game' => 'Spill',
        'editor' => 'Redaktørens brukernavn',
        'first' => 'Første konto',
        'review' => 'Se gjennom overføringen',
        'pricing' => 'Oppgi priser i nettstedets kreditter. Sett opp leveringskommandoer og roller i kontrollpanelet etter importen.',
        'manual' => 'Jeg har sjekket prisene og vil sette opp levering og roller.',
        'backup' => 'Jeg har sikkerhetskopiert databasen og bildene. Importer dataene og fjern verktøyet etter vellykket kontroll.',
        'verified' => 'Overføringen er bekreftet',
        'close' => 'Lukk',
        'back' => 'Tilbake',
        'next' => 'Neste',
        'preview' => 'Forhåndsvis',
        'check' => 'Sjekk overføring',
        'visit' => 'Gå til nettstedet',
        'crafter' => 'Crafter Apps-token (valgfritt)',
        'api' => 'API-nøkkel',
        'scope' => 'Uten token importeres bare offentlig innhold. Kontoer og bestillinger krever tilgang.',
        'json' => 'Sjekk JSON-filen og kildeadressen.',
        'domain' => 'Oppgi bare det gamle domenet.',
        'size' => 'Velg en JSON-fil på opptil 12 MiB.',
        'reading' => 'Leser kilden…',
        'members' => 'Medlemmer',
        'categories' => 'Kategorier',
        'products' => 'Produkter',
        'orders' => 'Bestillinger',
        'images' => 'Bilder',
        'reviewWarnings' => 'Se varsler',
        'importing' => 'Importerer…',
        'checking' => 'Kontrollerer…',
        'records' => 'Bekreftede oppføringer',
        'warnings' => 'Varsler',
        'removed' => 'Mappen migrate er slettet. Sjekk nettstedet før du åpner butikken igjen.',
        'kept' => 'Verktøyet er fjernet. Mappen migrate og de øvrige filene er beholdt.',
        'locked' => 'Importen er fullført. Verktøyet er låst. Slett migrate/setup.php i filbehandleren.',
        'import' => 'Importer',
        'install' => 'Installer Zonely og legg mappen migrate ved siden av index.php.',
        'https' => 'Åpne siden via HTTPS.',
        'completed' => 'Overføringen er fullført. Slett migrate/setup.php.',
        'reload' => 'Last inn siden på nytt.',
        'invalid' => 'Koden er feil eller utløpt.',
        'auth' => 'Bekreft tilgangen først.',
        'failure' => 'Sjekk installasjonen, kildedata og databasetilkoblingen.',
        'license' => 'Åpne nettstedet for å oppdatere lisensen og gå deretter tilbake hit.',
        'request' => 'Forespørselen mislyktes. Sjekk PHP-grensene og last inn på nytt.',
        'other' => 'Annet',
        'headless' => 'Headless-token',
        'storeId' => 'Butikk-ID',
        'sourceError' => 'Sjekk kildeadressen, API-nøkkelen og tilgangsrettighetene.',
        'permission' => 'Sjekk rettighetene for filer og mapper.',
        'price' => 'Oppgi priser i hele kreditter.',
        'conflict' => 'Sjekk om oppføringene er i konflikt.',
        'confirm' => 'Sjekk dataene og bekreft sikkerhetskopien.',
        'mapping' => 'Sjekk koblingene mellom oppføringene.',
        'image' => 'Bildet mangler eller er ugyldig.',
        'access' => 'Sjekk tilgangen til innholdet.',
        'skipped' => 'Enkelte kildedata mangler eller er ufullstendige.',
        'delivery' => 'Sjekk levering og roller.',
        'reset' => 'Passordet må tilbakestilles.',
        'balance' => 'Sjekk saldo og omregning til kreditter.',
        'owner' => 'Sjekk redaktørens brukernavn.',
        'changed' => 'Kilden er endret. Forhåndsvis på nytt.',
        'restart' => 'Start overføringen på nytt.',
        'limits' => 'Overføringsgrensen er nådd. Sjekk filstørrelsen.',
        'language' => 'Standardspråket brukes.',
    ],
    'nl' => [
        'verify' => 'Toegang controleren',
        'instruction' => 'Open in bestandsbeheer de privémap naast de webmap. Kopieer de eenmalige code uit',
        'code' => 'Toegangscode',
        'choose' => 'Kies je bron',
        'platform' => 'Platform',
        'address' => 'Adres van de oude site',
        'file' => 'Exportbestand',
        'example' => 'Voorbeeld downloaden',
        'optional' => 'optioneel',
        'fromFile' => 'Uit bestand importeren',
        'destination' => 'Instellingen van de doelsite',
        'game' => 'Spel',
        'editor' => 'Gebruikersnaam van de redacteur',
        'first' => 'Eerste account',
        'review' => 'Overdracht controleren',
        'pricing' => 'Geef prijzen op in sitecredits. Stel na het importeren de leveringsopdrachten en rollen in via het dashboard.',
        'manual' => 'Ik heb de prijzen gecontroleerd en stel de levering en rollen zelf in.',
        'backup' => 'Ik heb een back-up van de database en afbeeldingen gemaakt. Importeer de gegevens en verwijder het hulpmiddel na succes.',
        'verified' => 'Overdracht gecontroleerd',
        'close' => 'Sluiten',
        'back' => 'Terug',
        'next' => 'Volgende',
        'preview' => 'Voorbeeld',
        'check' => 'Overdracht controleren',
        'visit' => 'Naar de site',
        'crafter' => 'Crafter Apps-token (optioneel)',
        'api' => 'API-sleutel',
        'scope' => 'Zonder token wordt alleen openbare inhoud geïmporteerd. Voor accounts en bestellingen is toestemming nodig.',
        'json' => 'Controleer het JSON-bestand en het bronadres.',
        'domain' => 'Voer alleen het oude domein in.',
        'size' => 'Kies een JSON-bestand van maximaal 12 MiB.',
        'reading' => 'Bron lezen…',
        'members' => 'Leden',
        'categories' => 'Categorieën',
        'products' => 'Producten',
        'orders' => 'Bestellingen',
        'images' => 'Afbeeldingen',
        'reviewWarnings' => 'Waarschuwingen bekijken',
        'importing' => 'Importeren…',
        'checking' => 'Controleren…',
        'records' => 'Gecontroleerde records',
        'warnings' => 'Waarschuwingen',
        'removed' => 'De map migrate is verwijderd. Controleer je site voor je de winkel heropent.',
        'kept' => 'Het hulpmiddel is verwijderd. De map migrate en de overige bestanden zijn behouden.',
        'locked' => 'Import voltooid. Het hulpmiddel is vergrendeld. Verwijder migrate/setup.php via bestandsbeheer.',
        'import' => 'Importeren',
        'install' => 'Installeer Zonely en plaats de map migrate naast index.php.',
        'https' => 'Open deze pagina via HTTPS.',
        'completed' => 'Overdracht klaar. Verwijder migrate/setup.php.',
        'reload' => 'Laad de pagina opnieuw.',
        'invalid' => 'Code onjuist of verlopen.',
        'auth' => 'Bevestig eerst je toegang.',
        'failure' => 'Controleer de installatie, de brongegevens en de databaseverbinding.',
        'license' => 'Open je site om de licentie te vernieuwen en kom dan terug.',
        'request' => 'Aanvraag mislukt. Controleer de PHP-limieten en laad opnieuw.',
        'other' => 'Anders',
        'headless' => 'Headless-token',
        'storeId' => 'Winkel-ID',
        'sourceError' => 'Controleer het bronadres, de API-sleutel en toegangsrechten.',
        'permission' => 'Controleer de rechten van bestanden en mappen.',
        'price' => 'Gebruik hele credits voor productprijzen.',
        'conflict' => 'Controleer op conflicterende records.',
        'confirm' => 'Controleer de gegevens en bevestig de back-up.',
        'mapping' => 'Controleer de koppeling van de records.',
        'image' => 'Afbeelding ontbreekt of is ongeldig.',
        'access' => 'Controleer de toegang tot deze inhoud.',
        'skipped' => 'Sommige brongegevens ontbreken of zijn onvolledig.',
        'delivery' => 'Controleer de levering en rollen.',
        'reset' => 'Het wachtwoord moet opnieuw worden ingesteld.',
        'balance' => 'Controleer het saldo en de omrekening naar credits.',
        'owner' => 'Controleer de gebruikersnaam van de redacteur.',
        'changed' => 'De bron is gewijzigd. Maak een nieuw voorbeeld.',
        'restart' => 'Start de overdracht opnieuw.',
        'limits' => 'Overdrachtslimiet bereikt. Controleer de bestandsgrootte.',
        'language' => 'De standaardtaal wordt gebruikt.',
    ],
    'pl' => [
        'verify' => 'Potwierdź dostęp',
        'instruction' => 'W menedżerze plików otwórz folder prywatny obok katalogu witryny. Skopiuj kod jednorazowy z pliku',
        'code' => 'Kod dostępu',
        'choose' => 'Wybierz źródło',
        'platform' => 'Platforma',
        'address' => 'Adres poprzedniej witryny',
        'file' => 'Plik eksportu',
        'example' => 'Pobierz przykład',
        'optional' => 'opcjonalnie',
        'fromFile' => 'Importuj z pliku',
        'destination' => 'Ustawienia witryny docelowej',
        'game' => 'Gra',
        'editor' => 'Nazwa użytkownika redaktora',
        'first' => 'Pierwsze konto',
        'review' => 'Sprawdź przenoszone dane',
        'pricing' => 'Podaj ceny w kredytach witryny. Po imporcie ustaw polecenia dostawy i role w panelu.',
        'manual' => 'Potwierdzam ceny. Skonfiguruję dostawę i role.',
        'backup' => 'Mam kopię bazy danych i obrazów. Zaimportuj dane i usuń narzędzie po udanej weryfikacji.',
        'verified' => 'Transfer zweryfikowany',
        'close' => 'Zamknij',
        'back' => 'Wstecz',
        'next' => 'Dalej',
        'preview' => 'Podgląd',
        'check' => 'Sprawdź transfer',
        'visit' => 'Otwórz witrynę',
        'crafter' => 'Token Crafter Apps (opcjonalnie)',
        'api' => 'Klucz API',
        'scope' => 'Bez tokenu importowane są tylko treści publiczne. Konta i zamówienia wymagają uprawnień.',
        'json' => 'Sprawdź plik JSON i adres źródła.',
        'domain' => 'Podaj tylko poprzednią domenę.',
        'size' => 'Wybierz plik JSON do 12 MiB.',
        'reading' => 'Odczytywanie źródła…',
        'members' => 'Członkowie',
        'categories' => 'Kategorie',
        'products' => 'Produkty',
        'orders' => 'Zamówienia',
        'images' => 'Obrazy',
        'reviewWarnings' => 'Sprawdź ostrzeżenia',
        'importing' => 'Importowanie…',
        'checking' => 'Sprawdzanie…',
        'records' => 'Zweryfikowane wpisy',
        'warnings' => 'Ostrzeżenia',
        'removed' => 'Usunięto folder migrate. Sprawdź witrynę przed otwarciem sklepu.',
        'kept' => 'Usunięto narzędzie. Folder migrate i pozostałe pliki zachowano.',
        'locked' => 'Import zakończony. Narzędzie jest zablokowane. Usuń migrate/setup.php w menedżerze plików.',
        'import' => 'Importuj',
        'install' => 'Zainstaluj Zonely i umieść folder migrate obok index.php.',
        'https' => 'Otwórz stronę przez HTTPS.',
        'completed' => 'Transfer zakończony. Usuń migrate/setup.php.',
        'reload' => 'Odśwież stronę.',
        'invalid' => 'Kod jest błędny lub wygasł.',
        'auth' => 'Najpierw potwierdź dostęp.',
        'failure' => 'Sprawdź instalację, dane źródłowe i połączenie z bazą danych.',
        'license' => 'Otwórz witrynę, aby odświeżyć licencję, a następnie wróć tutaj.',
        'request' => 'Żądanie nie powiodło się. Sprawdź limity PHP i odśwież stronę.',
        'other' => 'Inne',
        'headless' => 'Token Headless',
        'storeId' => 'ID sklepu',
        'sourceError' => 'Sprawdź adres źródła, klucz API i uprawnienia.',
        'permission' => 'Sprawdź uprawnienia plików i folderów.',
        'price' => 'Podaj ceny w pełnych kredytach.',
        'conflict' => 'Sprawdź konflikty między wpisami.',
        'confirm' => 'Sprawdź dane i potwierdź wykonanie kopii zapasowej.',
        'mapping' => 'Sprawdź powiązania wpisów.',
        'image' => 'Brak obrazu lub nieprawidłowy format.',
        'access' => 'Sprawdź dostęp do treści.',
        'skipped' => 'Niektóre dane źródłowe są niedostępne lub niepełne.',
        'delivery' => 'Sprawdź dostawę i role.',
        'reset' => 'Wymagane jest zresetowanie hasła.',
        'balance' => 'Sprawdź saldo i przeliczenie na kredyty.',
        'owner' => 'Sprawdź nazwę użytkownika redaktora.',
        'changed' => 'Źródło się zmieniło. Odśwież podgląd.',
        'restart' => 'Uruchom transfer ponownie.',
        'limits' => 'Osiągnięto limit transferu. Sprawdź rozmiar pliku.',
        'language' => 'Używany jest język domyślny.',
    ],
    'pt-BR' => [
        'verify' => 'Verifique seu acesso',
        'instruction' => 'No gerenciador de arquivos, abra a pasta privada ao lado do diretório do site. Copie o código de uso único de',
        'code' => 'Código de acesso',
        'choose' => 'Escolha a origem',
        'platform' => 'Plataforma',
        'address' => 'Endereço do site antigo',
        'file' => 'Arquivo exportado',
        'example' => 'Baixar exemplo',
        'optional' => 'opcional',
        'fromFile' => 'Importar de um arquivo',
        'destination' => 'Configurações do site de destino',
        'game' => 'Jogo',
        'editor' => 'Usuário do editor',
        'first' => 'Primeira conta criada',
        'review' => 'Revise a transferência',
        'pricing' => 'Defina os preços em créditos do site. Após a importação, configure os comandos de entrega e as funções no painel.',
        'manual' => 'Revisei os preços e configurarei a entrega e as funções.',
        'backup' => 'Fiz backup do banco de dados e das imagens. Importar e excluir a ferramenta se a operação for bem-sucedida.',
        'verified' => 'Transferência verificada',
        'close' => 'Fechar',
        'back' => 'Voltar',
        'next' => 'Avançar',
        'preview' => 'Prévia',
        'check' => 'Verificar transferência',
        'visit' => 'Ir para o site',
        'crafter' => 'Token do Crafter Apps (opcional)',
        'api' => 'Chave da API',
        'scope' => 'Sem token, só o conteúdo público será importado. Contas e pedidos exigem autorização.',
        'json' => 'Verifique o arquivo JSON e o endereço de origem.',
        'domain' => 'Digite apenas o domínio antigo.',
        'size' => 'Selecione um arquivo JSON de até 12 MiB.',
        'reading' => 'Lendo a origem…',
        'members' => 'Membros',
        'categories' => 'Categorias',
        'products' => 'Produtos',
        'orders' => 'Pedidos',
        'images' => 'Imagens',
        'reviewWarnings' => 'Revisar avisos',
        'importing' => 'Importando…',
        'checking' => 'Verificando…',
        'records' => 'Registros verificados',
        'warnings' => 'Avisos',
        'removed' => 'A pasta migrate foi excluída. Confira o site antes de reabrir a loja.',
        'kept' => 'A ferramenta foi removida. A pasta migrate e os demais arquivos foram mantidos.',
        'locked' => 'Importação concluída. A ferramenta está bloqueada. Exclua migrate/setup.php no gerenciador de arquivos.',
        'import' => 'Importar',
        'install' => 'Instale o Zonely e coloque a pasta migrate ao lado de index.php.',
        'https' => 'Abra a página via HTTPS.',
        'completed' => 'Transferência concluída. Exclua migrate/setup.php.',
        'reload' => 'Recarregue a página.',
        'invalid' => 'Código incorreto ou expirado.',
        'auth' => 'Verifique seu acesso primeiro.',
        'failure' => 'Confira a instalação, os dados de origem e a conexão com o banco de dados.',
        'license' => 'Abra o site para atualizar a licença e volte aqui.',
        'request' => 'Falha na solicitação. Verifique os limites do PHP e recarregue a página.',
        'other' => 'Outro',
        'headless' => 'Token Headless',
        'storeId' => 'ID da loja',
        'sourceError' => 'Verifique o endereço de origem, a chave da API e as permissões de acesso.',
        'permission' => 'Verifique as permissões dos arquivos e pastas.',
        'price' => 'Use valores inteiros nos preços em créditos.',
        'conflict' => 'Verifique se há conflitos entre os registros.',
        'confirm' => 'Revise os dados e confirme o backup.',
        'mapping' => 'Confira a associação dos registros.',
        'image' => 'Imagem ausente ou inválida.',
        'access' => 'Verifique o acesso ao conteúdo.',
        'skipped' => 'Alguns dados da origem estão indisponíveis ou incompletos.',
        'delivery' => 'Confira a entrega e as funções.',
        'reset' => 'É preciso redefinir a senha.',
        'balance' => 'Confira o saldo e a conversão em créditos.',
        'owner' => 'Confira o usuário do editor.',
        'changed' => 'A origem mudou. Gere uma nova prévia.',
        'restart' => 'Reinicie a transferência.',
        'limits' => 'Limite de transferência atingido. Confira o tamanho do arquivo.',
        'language' => 'O idioma padrão está em uso.',
    ],
    'ro' => [
        'verify' => 'Verifică accesul',
        'instruction' => 'În managerul de fișiere, deschide dosarul privat de lângă directorul site-ului. Copiază codul de unică folosință din',
        'code' => 'Cod de acces',
        'choose' => 'Alege sursa',
        'platform' => 'Platformă',
        'address' => 'Adresa site-ului vechi',
        'file' => 'Fișier exportat',
        'example' => 'Descarcă un exemplu',
        'optional' => 'opțional',
        'fromFile' => 'Importă din fișier',
        'destination' => 'Setările site-ului de destinație',
        'game' => 'Joc',
        'editor' => 'Numele de utilizator al editorului',
        'first' => 'Primul cont creat',
        'review' => 'Verifică transferul',
        'pricing' => 'Introdu prețurile în creditele site-ului. După import, configurează comenzile de livrare și rolurile în panou.',
        'manual' => 'Am verificat prețurile și voi configura livrarea și rolurile.',
        'backup' => 'Am salvat baza de date și imaginile. Importă datele și șterge instrumentul după verificarea reușită.',
        'verified' => 'Transfer verificat',
        'close' => 'Închide',
        'back' => 'Înapoi',
        'next' => 'Înainte',
        'preview' => 'Previzualizare',
        'check' => 'Verifică transferul',
        'visit' => 'Deschide site-ul',
        'crafter' => 'Token Crafter Apps (opțional)',
        'api' => 'Cheie API',
        'scope' => 'Fără token se importă doar conținutul public. Conturile și comenzile necesită autorizare.',
        'json' => 'Verifică fișierul JSON și adresa sursei.',
        'domain' => 'Introdu doar domeniul vechi.',
        'size' => 'Alege un fișier JSON de cel mult 12 MiB.',
        'reading' => 'Se citește sursa…',
        'members' => 'Membri',
        'categories' => 'Categorii',
        'products' => 'Produse',
        'orders' => 'Comenzi',
        'images' => 'Imagini',
        'reviewWarnings' => 'Vezi avertismentele',
        'importing' => 'Se importă…',
        'checking' => 'Se verifică…',
        'records' => 'Înregistrări verificate',
        'warnings' => 'Avertismente',
        'removed' => 'Dosarul migrate a fost șters. Verifică site-ul înainte de a redeschide magazinul.',
        'kept' => 'Instrumentul a fost șters. Dosarul migrate și celelalte fișiere au fost păstrate.',
        'locked' => 'Import finalizat. Instrumentul este blocat. Șterge migrate/setup.php din managerul de fișiere.',
        'import' => 'Importă',
        'install' => 'Instalează Zonely și pune dosarul migrate lângă index.php.',
        'https' => 'Deschide pagina prin HTTPS.',
        'completed' => 'Transfer finalizat. Șterge migrate/setup.php.',
        'reload' => 'Reîncarcă pagina.',
        'invalid' => 'Cod incorect sau expirat.',
        'auth' => 'Verifică mai întâi accesul.',
        'failure' => 'Verifică instalarea, datele sursă și conexiunea la baza de date.',
        'license' => 'Deschide site-ul pentru a actualiza licența, apoi revino aici.',
        'request' => 'Cererea a eșuat. Verifică limitele PHP și reîncarcă pagina.',
        'other' => 'Altul',
        'headless' => 'Token Headless',
        'storeId' => 'ID magazin',
        'sourceError' => 'Verifică adresa sursei, cheia API și permisiunile de acces.',
        'permission' => 'Verifică permisiunile fișierelor și dosarelor.',
        'price' => 'Introdu prețurile în credite întregi.',
        'conflict' => 'Verifică eventualele conflicte între înregistrări.',
        'confirm' => 'Verifică datele și confirmă copia de siguranță.',
        'mapping' => 'Verifică asocierea înregistrărilor.',
        'image' => 'Imagine lipsă sau nevalidă.',
        'access' => 'Verifică accesul la acest conținut.',
        'skipped' => 'Unele date sursă sunt indisponibile sau incomplete.',
        'delivery' => 'Verifică livrarea și rolurile.',
        'reset' => 'Parola trebuie resetată.',
        'balance' => 'Verifică soldul și conversia în credite.',
        'owner' => 'Verifică numele de utilizator al editorului.',
        'changed' => 'Sursa s-a modificat. Generează o nouă previzualizare.',
        'restart' => 'Reia transferul.',
        'limits' => 'Ai atins limita de transfer. Verifică dimensiunea fișierului.',
        'language' => 'Se folosește limba implicită.',
    ],
    'ru' => [
        'verify' => 'Подтвердите доступ',
        'instruction' => 'В файловом менеджере откройте закрытую папку рядом с корневым каталогом сайта. Скопируйте одноразовый код из файла',
        'code' => 'Код доступа',
        'choose' => 'Выберите источник',
        'platform' => 'Платформа',
        'address' => 'Адрес прежнего сайта',
        'file' => 'Файл экспорта',
        'example' => 'Скачать пример',
        'optional' => 'необязательно',
        'fromFile' => 'Импорт из файла',
        'destination' => 'Настройки целевого сайта',
        'game' => 'Игра',
        'editor' => 'Имя пользователя редактора',
        'first' => 'Первая учётная запись',
        'review' => 'Проверьте данные',
        'pricing' => 'Укажите цены в кредитах сайта. После импорта настройте команды выдачи и роли в панели управления.',
        'manual' => 'Цены проверены. Я настрою выдачу и роли.',
        'backup' => 'Резервная копия базы данных и изображений готова. Импортировать данные и удалить инструмент после успешной проверки.',
        'verified' => 'Перенос подтверждён',
        'close' => 'Закрыть',
        'back' => 'Назад',
        'next' => 'Далее',
        'preview' => 'Просмотр',
        'check' => 'Проверить перенос',
        'visit' => 'На сайт',
        'crafter' => 'Токен Crafter Apps (необязательно)',
        'api' => 'Ключ API',
        'scope' => 'Без токена импортируются только общедоступные данные. Для переноса аккаунтов и заказов нужны права доступа.',
        'json' => 'Проверьте файл JSON и адрес источника.',
        'domain' => 'Введите только прежний домен.',
        'size' => 'Выберите файл JSON размером до 12 МиБ.',
        'reading' => 'Чтение источника…',
        'members' => 'Участники',
        'categories' => 'Категории',
        'products' => 'Товары',
        'orders' => 'Заказы',
        'images' => 'Изображения',
        'reviewWarnings' => 'Просмотреть предупреждения',
        'importing' => 'Импорт…',
        'checking' => 'Проверка…',
        'records' => 'Проверенные записи',
        'warnings' => 'Предупреждения',
        'removed' => 'Папка migrate удалена. Проверьте сайт перед открытием магазина.',
        'kept' => 'Инструмент удалён. Папка migrate и остальные файлы сохранены.',
        'locked' => 'Импорт завершён. Инструмент заблокирован. Удалите migrate/setup.php в файловом менеджере.',
        'import' => 'Импортировать',
        'install' => 'Установите Zonely и поместите папку migrate рядом с index.php.',
        'https' => 'Откройте страницу по HTTPS.',
        'completed' => 'Перенос завершён. Удалите migrate/setup.php.',
        'reload' => 'Обновите страницу.',
        'invalid' => 'Код неверен или истёк.',
        'auth' => 'Сначала подтвердите доступ.',
        'failure' => 'Проверьте установку, исходные данные и подключение к базе данных.',
        'license' => 'Откройте сайт для обновления лицензии и вернитесь сюда.',
        'request' => 'Не удалось выполнить запрос. Проверьте ограничения PHP и обновите страницу.',
        'other' => 'Другая',
        'headless' => 'Токен Headless',
        'storeId' => 'ID магазина',
        'sourceError' => 'Проверьте адрес источника, ключ API и права доступа.',
        'permission' => 'Проверьте права на файлы и папки.',
        'price' => 'Введите цены в целых кредитах.',
        'conflict' => 'Проверьте конфликты записей.',
        'confirm' => 'Проверьте данные и подтвердите наличие резервной копии.',
        'mapping' => 'Проверьте сопоставление записей.',
        'image' => 'Изображение отсутствует или повреждено.',
        'access' => 'Проверьте доступ к содержимому.',
        'skipped' => 'Часть исходных данных недоступна или неполна.',
        'delivery' => 'Проверьте настройки выдачи и ролей.',
        'reset' => 'Требуется сброс пароля.',
        'balance' => 'Проверьте баланс и перевод в кредиты.',
        'owner' => 'Проверьте имя пользователя редактора.',
        'changed' => 'Источник изменился. Повторите предпросмотр.',
        'restart' => 'Начните перенос заново.',
        'limits' => 'Достигнут лимит переноса. Проверьте размер файла.',
        'language' => 'Используется язык по умолчанию.',
    ],
    'sv' => [
        'verify' => 'Bekräfta åtkomst',
        'instruction' => 'Öppna den privata mappen bredvid webbplatsens rotmapp i filhanteraren. Kopiera engångskoden från',
        'code' => 'Åtkomstkod',
        'choose' => 'Välj källa',
        'platform' => 'Plattform',
        'address' => 'Tidigare webbadress',
        'file' => 'Exportfil',
        'example' => 'Hämta exempel',
        'optional' => 'valfritt',
        'fromFile' => 'Importera från fil',
        'destination' => 'Inställningar för målwebbplatsen',
        'game' => 'Spel',
        'editor' => 'Redaktörens användarnamn',
        'first' => 'Första kontot',
        'review' => 'Granska överföringen',
        'pricing' => 'Ange priser i webbplatsens krediter. Ställ in leveranskommandon och roller i kontrollpanelen efter importen.',
        'manual' => 'Jag har granskat priserna och kommer att ställa in leverans och roller.',
        'backup' => 'Jag har säkerhetskopierat databasen och bilderna. Importera och ta bort verktyget när allt har verifierats.',
        'verified' => 'Överföringen har verifierats',
        'close' => 'Stäng',
        'back' => 'Tillbaka',
        'next' => 'Nästa',
        'preview' => 'Förhandsvisa',
        'check' => 'Kontrollera överföring',
        'visit' => 'Till webbplatsen',
        'crafter' => 'Crafter Apps-token (valfritt)',
        'api' => 'API-nyckel',
        'scope' => 'Utan token importeras bara offentligt innehåll. Konton och beställningar kräver behörighet.',
        'json' => 'Kontrollera JSON-filen och källadressen.',
        'domain' => 'Ange bara den gamla domänen.',
        'size' => 'Välj en JSON-fil på högst 12 MiB.',
        'reading' => 'Läser källan…',
        'members' => 'Medlemmar',
        'categories' => 'Kategorier',
        'products' => 'Produkter',
        'orders' => 'Beställningar',
        'images' => 'Bilder',
        'reviewWarnings' => 'Granska varningar',
        'importing' => 'Importerar…',
        'checking' => 'Kontrollerar…',
        'records' => 'Verifierade poster',
        'warnings' => 'Varningar',
        'removed' => 'Mappen migrate togs bort. Kontrollera webbplatsen innan du öppnar butiken igen.',
        'kept' => 'Verktyget togs bort. Mappen migrate och övriga filer finns kvar.',
        'locked' => 'Importen är klar. Verktyget är låst. Ta bort migrate/setup.php i filhanteraren.',
        'import' => 'Importera',
        'install' => 'Installera Zonely och lägg mappen migrate bredvid index.php.',
        'https' => 'Öppna sidan via HTTPS.',
        'completed' => 'Överföringen är klar. Ta bort migrate/setup.php.',
        'reload' => 'Ladda om sidan.',
        'invalid' => 'Koden är felaktig eller har gått ut.',
        'auth' => 'Bekräfta din åtkomst först.',
        'failure' => 'Kontrollera installationen, källdata och databasanslutningen.',
        'license' => 'Öppna webbplatsen för att uppdatera licensen och gå sedan tillbaka hit.',
        'request' => 'Begäran misslyckades. Kontrollera PHP-gränserna och ladda om.',
        'other' => 'Annat',
        'headless' => 'Headless-token',
        'storeId' => 'Butiks-ID',
        'sourceError' => 'Kontrollera källadressen, API-nyckeln och behörigheterna.',
        'permission' => 'Kontrollera fil- och mappbehörigheter.',
        'price' => 'Ange priser i hela krediter.',
        'conflict' => 'Kontrollera om poster krockar.',
        'confirm' => 'Granska uppgifterna och bekräfta säkerhetskopian.',
        'mapping' => 'Kontrollera hur posterna har kopplats.',
        'image' => 'Bilden saknas eller är ogiltig.',
        'access' => 'Kontrollera åtkomsten till innehållet.',
        'skipped' => 'Vissa källdata saknas eller är ofullständiga.',
        'delivery' => 'Kontrollera leverans och roller.',
        'reset' => 'Lösenordet måste återställas.',
        'balance' => 'Kontrollera saldot och omräkningen till krediter.',
        'owner' => 'Kontrollera redaktörens användarnamn.',
        'changed' => 'Källan har ändrats. Förhandsvisa igen.',
        'restart' => 'Starta om överföringen.',
        'limits' => 'Överföringsgränsen nådd. Kontrollera filstorleken.',
        'language' => 'Standardspråket används.',
    ],
    'tr' => [
        'verify' => 'Erişimi doğrulayın',
        'instruction' => 'Dosya yöneticisinde sitenizin ana dizininin yanındaki özel klasörü açın. Tek kullanımlık kodu şu dosyadan kopyalayın',
        'code' => 'Erişim kodu',
        'choose' => 'Kaynağınızı seçin',
        'platform' => 'Yazılım',
        'address' => 'Eski site adresi',
        'file' => 'Dışa aktarılan dosya',
        'example' => 'Örnek indir',
        'optional' => 'isteğe bağlı',
        'fromFile' => 'Dosyadan aktar',
        'destination' => 'Hedef site ayarları',
        'game' => 'Oyun',
        'editor' => 'Yayıncının kullanıcı adı',
        'first' => 'İlk kurulan hesap',
        'review' => 'Aktarımı inceleyin',
        'pricing' => 'Fiyatları site kredisi olarak belirleyin. Aktarımdan sonra teslimat komutlarını ve rolleri panelden ayarlayın.',
        'manual' => 'Fiyatları kontrol ettim. Teslimatı ve rolleri ayarlayacağım.',
        'backup' => 'Veritabanını ve görselleri yedekledim. Aktarımı onaylıyorum. Başarıyla tamamlandığında araç silinsin.',
        'verified' => 'Aktarım doğrulandı',
        'close' => 'Kapat',
        'back' => 'Geri',
        'next' => 'İleri',
        'preview' => 'Önizle',
        'check' => 'Aktarımı kontrol et',
        'visit' => 'Siteye git',
        'crafter' => 'Crafter Apps anahtarı (isteğe bağlı)',
        'api' => 'API anahtarı',
        'scope' => 'Anahtarsız yalnızca herkese açık içerikler aktarılır. Üyeler ve siparişler için yetki gerekir.',
        'json' => 'JSON dosyasını ve kaynak adresini kontrol edin.',
        'domain' => 'Yalnızca eski sitenin alan adını girin.',
        'size' => 'En fazla 12 MiB boyutunda bir JSON dosyası seçin.',
        'reading' => 'Kaynak okunuyor…',
        'members' => 'Üye',
        'categories' => 'Kategori',
        'products' => 'Ürün',
        'orders' => 'Sipariş',
        'images' => 'Görsel',
        'reviewWarnings' => 'İncelenecek uyarılar',
        'importing' => 'Aktarılıyor…',
        'checking' => 'Kontrol ediliyor…',
        'records' => 'Doğrulanan kayıtlar',
        'warnings' => 'Uyarılar',
        'removed' => 'migrate klasörü silindi. Mağazayı açmadan önce sitenizi kontrol edin.',
        'kept' => 'Araç silindi. migrate klasörü ve içindeki diğer dosyalar korundu.',
        'locked' => 'Aktarım tamamlandı. Araç kilitlendi. Dosya yöneticisinden migrate/setup.php dosyasını silin.',
        'import' => 'Aktarımı başlat',
        'install' => 'Zonely’yi kurun ve migrate klasörünü index.php ile aynı dizine yerleştirin.',
        'https' => 'Sayfayı HTTPS üzerinden açın.',
        'completed' => 'Aktarım tamamlandı. migrate/setup.php dosyasını silin.',
        'reload' => 'Sayfayı yenileyin.',
        'invalid' => 'Kod hatalı veya süresi dolmuş.',
        'auth' => 'Önce erişimi doğrulayın.',
        'failure' => 'Kurulumu, kaynak verilerini ve veritabanı bağlantısını kontrol edin.',
        'license' => 'Lisansı yenilemek için sitenizi açıp buraya dönün.',
        'request' => 'İstek tamamlanamadı. PHP sınırlarını kontrol edip sayfayı yenileyin.',
        'other' => 'Diğer',
        'headless' => 'Headless anahtarı',
        'storeId' => 'Mağaza kimliği',
        'sourceError' => 'Kaynak adresini, API anahtarını ve erişim izinlerini kontrol edin.',
        'permission' => 'Dosya ve klasör izinlerini kontrol edin.',
        'price' => 'Ürün fiyatlarını tam sayı olarak kredi cinsinden girin.',
        'conflict' => 'Çakışan kayıtları kontrol edin.',
        'confirm' => 'Verileri inceleyip yedeğinizi onaylayın.',
        'mapping' => 'Kayıt eşleştirmesini kontrol edin.',
        'image' => 'Görsel eksik veya geçersiz.',
        'access' => 'İçeriğe erişim iznini kontrol edin.',
        'skipped' => 'Bazı kaynak verileri eksik veya kullanılamıyor.',
        'delivery' => 'Teslimat ve rol ayarlarını kontrol edin.',
        'reset' => 'Parola sıfırlanmalı.',
        'balance' => 'Bakiyeyi ve kredi dönüşümünü kontrol edin.',
        'owner' => 'Yayıncının kullanıcı adını kontrol edin.',
        'changed' => 'Kaynak değişti. Yeniden önizleyin.',
        'restart' => 'Aktarımı yeniden başlatın.',
        'limits' => 'Aktarım sınırına ulaşıldı. Dosya boyutunu kontrol edin.',
        'language' => 'Varsayılan dil kullanılıyor.',
    ],
    'vi' => [
        'verify' => 'Xác minh quyền truy cập',
        'instruction' => 'Trong trình quản lý tệp, mở thư mục riêng bên cạnh thư mục gốc của trang web. Sao chép mã dùng một lần từ',
        'code' => 'Mã truy cập',
        'choose' => 'Chọn nguồn',
        'platform' => 'Nền tảng',
        'address' => 'Địa chỉ trang web cũ',
        'file' => 'Tệp xuất',
        'example' => 'Tải tệp mẫu',
        'optional' => 'không bắt buộc',
        'fromFile' => 'Nhập từ tệp',
        'destination' => 'Cài đặt trang đích',
        'game' => 'Trò chơi',
        'editor' => 'Tên đăng nhập của biên tập viên',
        'first' => 'Tài khoản đầu tiên',
        'review' => 'Xem lại dữ liệu',
        'pricing' => 'Nhập giá theo tín dụng của trang web. Sau khi nhập dữ liệu, hãy thiết lập lệnh giao hàng và vai trò trong bảng quản trị.',
        'manual' => 'Tôi đã kiểm tra giá và sẽ thiết lập giao hàng và vai trò.',
        'backup' => 'Tôi đã sao lưu cơ sở dữ liệu và hình ảnh. Nhập dữ liệu và xóa công cụ sau khi xác minh thành công.',
        'verified' => 'Đã xác minh dữ liệu',
        'close' => 'Đóng',
        'back' => 'Quay lại',
        'next' => 'Tiếp theo',
        'preview' => 'Xem trước',
        'check' => 'Kiểm tra dữ liệu',
        'visit' => 'Mở trang web',
        'crafter' => 'Mã Crafter Apps (không bắt buộc)',
        'api' => 'Khóa API',
        'scope' => 'Nếu không có mã, chỉ nội dung công khai được nhập. Tài khoản và đơn hàng cần được cấp quyền.',
        'json' => 'Kiểm tra tệp JSON và địa chỉ nguồn.',
        'domain' => 'Chỉ nhập tên miền cũ.',
        'size' => 'Chọn tệp JSON tối đa 12 MiB.',
        'reading' => 'Đang đọc nguồn…',
        'members' => 'Thành viên',
        'categories' => 'Danh mục',
        'products' => 'Sản phẩm',
        'orders' => 'Đơn hàng',
        'images' => 'Hình ảnh',
        'reviewWarnings' => 'Xem cảnh báo',
        'importing' => 'Đang nhập…',
        'checking' => 'Đang kiểm tra…',
        'records' => 'Bản ghi đã xác minh',
        'warnings' => 'Cảnh báo',
        'removed' => 'Đã xóa thư mục migrate. Kiểm tra trang web trước khi mở lại cửa hàng.',
        'kept' => 'Đã xóa công cụ. Thư mục migrate và các tệp khác vẫn được giữ lại.',
        'locked' => 'Đã nhập xong. Công cụ bị khóa. Xóa migrate/setup.php trong trình quản lý tệp.',
        'import' => 'Nhập dữ liệu',
        'install' => 'Cài đặt Zonely và đặt thư mục migrate bên cạnh index.php.',
        'https' => 'Mở trang này qua HTTPS.',
        'completed' => 'Đã chuyển xong. Xóa migrate/setup.php.',
        'reload' => 'Tải lại trang.',
        'invalid' => 'Mã không đúng hoặc đã hết hạn.',
        'auth' => 'Hãy xác minh quyền truy cập trước.',
        'failure' => 'Kiểm tra cài đặt, dữ liệu nguồn và kết nối cơ sở dữ liệu.',
        'license' => 'Mở trang web để cập nhật giấy phép rồi quay lại đây.',
        'request' => 'Yêu cầu không thành công. Kiểm tra giới hạn PHP và tải lại.',
        'other' => 'Khác',
        'headless' => 'Mã Headless',
        'storeId' => 'ID cửa hàng',
        'sourceError' => 'Kiểm tra địa chỉ nguồn, khóa API và quyền truy cập.',
        'permission' => 'Kiểm tra quyền của tệp và thư mục.',
        'price' => 'Nhập giá theo số tín dụng nguyên.',
        'conflict' => 'Kiểm tra các bản ghi xung đột.',
        'confirm' => 'Kiểm tra dữ liệu và xác nhận bản sao lưu.',
        'mapping' => 'Kiểm tra liên kết giữa các bản ghi.',
        'image' => 'Ảnh bị thiếu hoặc không hợp lệ.',
        'access' => 'Kiểm tra quyền truy cập nội dung này.',
        'skipped' => 'Một số dữ liệu nguồn bị thiếu hoặc không có sẵn.',
        'delivery' => 'Kiểm tra thiết lập giao hàng và vai trò.',
        'reset' => 'Cần đặt lại mật khẩu.',
        'balance' => 'Kiểm tra số dư và quy đổi tín dụng.',
        'owner' => 'Kiểm tra tên đăng nhập của biên tập viên.',
        'changed' => 'Nguồn đã thay đổi. Hãy xem trước lại.',
        'restart' => 'Bắt đầu chuyển lại.',
        'limits' => 'Đã đạt giới hạn chuyển dữ liệu. Kiểm tra kích thước tệp.',
        'language' => 'Đang dùng ngôn ngữ mặc định.',
    ],
    'zh-CN' => [
        'verify' => '验证访问权限',
        'instruction' => '在文件管理器中打开与网站根目录同级的私有文件夹，从以下文件复制一次性验证码',
        'code' => '验证码',
        'choose' => '选择数据源',
        'platform' => '平台',
        'address' => '原网站地址',
        'file' => '网站导出文件',
        'example' => '下载示例',
        'optional' => '可选',
        'fromFile' => '从文件导入',
        'destination' => '目标网站设置',
        'game' => '游戏',
        'editor' => '编辑用户名',
        'first' => '首个创建的账号',
        'review' => '核对迁移数据',
        'pricing' => '请用网站积分设置价格。导入后，请在管理面板中配置发货命令和角色。',
        'manual' => '我已核对价格，稍后将配置发货和角色。',
        'backup' => '我已备份数据库和图片。同意导入数据并在验证成功后删除工具。',
        'verified' => '迁移验证通过',
        'close' => '关闭',
        'back' => '上一步',
        'next' => '下一步',
        'preview' => '预览',
        'check' => '检查迁移数据',
        'visit' => '访问网站',
        'crafter' => 'Crafter Apps 令牌（可选）',
        'api' => 'API 密钥',
        'scope' => '未提供令牌时仅导入公开内容。导入账号和订单需要授权。',
        'json' => '请检查 JSON 文件和源网站地址。',
        'domain' => '请仅输入原网站域名。',
        'size' => '请选择不超过 12 MiB 的 JSON 文件。',
        'reading' => '正在读取数据源…',
        'members' => '成员',
        'categories' => '分类',
        'products' => '商品',
        'orders' => '订单',
        'images' => '图片',
        'reviewWarnings' => '查看警告',
        'importing' => '正在导入…',
        'checking' => '正在检查…',
        'records' => '已验证的记录',
        'warnings' => '警告',
        'removed' => '已删除 migrate 文件夹。重新开放商店前请检查网站。',
        'kept' => '已移除工具，保留了 migrate 文件夹和其他文件。',
        'locked' => '导入已完成，工具已锁定。请在文件管理器中删除 migrate/setup.php。',
        'import' => '开始导入',
        'install' => '安装 Zonely 后，将 migrate 文件夹放在 index.php 所在目录。',
        'https' => '请通过 HTTPS 打开此页面。',
        'completed' => '迁移已完成，请删除 migrate/setup.php。',
        'reload' => '请刷新页面。',
        'invalid' => '验证码不正确或已过期。',
        'auth' => '请先验证访问权限。',
        'failure' => '请检查安装配置、源数据和数据库连接。',
        'license' => '请打开网站刷新许可状态，然后返回此页面。',
        'request' => '请求失败。请检查 PHP 限制并刷新页面。',
        'other' => '其他',
        'headless' => 'Headless 令牌',
        'storeId' => '商店 ID',
        'sourceError' => '请检查数据源地址、API 密钥和访问权限。',
        'permission' => '请检查文件和文件夹权限。',
        'price' => '请使用整数积分设置商品价格。',
        'conflict' => '请检查冲突的记录。',
        'confirm' => '请核对数据并确认已备份。',
        'mapping' => '请检查记录的对应关系。',
        'image' => '图片缺失或无效。',
        'access' => '请检查此内容的访问权限。',
        'skipped' => '部分源数据不可用或不完整。',
        'delivery' => '请检查发货和角色设置。',
        'reset' => '需要重置密码。',
        'balance' => '请核对余额和积分换算。',
        'owner' => '请检查编辑用户名。',
        'changed' => '数据源已更改，请重新预览。',
        'restart' => '请重新开始迁移。',
        'limits' => '已达到传输上限，请检查文件大小。',
        'language' => '正在使用默认语言。',
    ],
];

function zmLocale(): string
{
    static $choice = null;
    if ($choice !== null) {
        return $choice;
    }
    $supported = ['pt' => 'pt-BR', 'zh' => 'zh-CN', 'no' => 'nb', 'nn' => 'nb'];
    foreach (array_keys(ZM_TEXT) as $locale) {
        $supported[strtolower($locale)] = $locale;
    }
    $ranked = [];
    foreach (explode(',', substr((string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 0, 4096)) as $entry) {
        if (!preg_match('/^\s*([a-z]{2,8}(?:[-_][a-z0-9]{1,8})*|\*)\s*(?:;\s*q\s*=\s*(0(?:\.\d{0,3})?|1(?:\.0{0,3})?|\.\d{1,3}))?\s*$/iD', $entry, $match)) {
            continue;
        }
        $tag = strtolower(str_replace('_', '-', $match[1]));
        $locale = $supported[$tag] ?? $supported[explode('-', $tag)[0]] ?? null;
        if ($locale === null) {
            continue;
        }
        $weight = (float)($match[2] ?? 1);
        $ranked[$locale] = max($weight, $ranked[$locale] ?? 0);
    }
    $choice = 'en';
    $best = 0;
    foreach ($ranked as $locale => $weight) {
        if ($weight > $best) {
            $choice = $locale;
            $best = $weight;
        }
    }
    return $choice;
}

function tr(string $key): string
{
    return ZM_TEXT[zmLocale()][$key] ?? ZM_TEXT['en'][$key] ?? ZM_TEXT['en']['failure'];
}

function labelFor(string $key): string
{
    return htmlspecialchars(tr($key), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function userMessage(Throwable $error): string
{
    if (!($error instanceof DomainException)) {
        return tr('failure');
    }
    $raw = $error->getMessage();
    if (in_array($raw, ZM_TEXT[zmLocale()], true)) {
        return $raw;
    }
    $key = match (true) {
        preg_match('/signed|certificate|license/i', $raw) === 1 => 'license',
        preg_match('/already completed/i', $raw) === 1 => 'completed',
        preg_match('/access required|session expired/i', $raw) === 1 => 'auth',
        preg_match('/changed|digest|verification failed|manifest/i', $raw) === 1 => 'changed',
        preg_match('/too large|size|limit|oversize/i', $raw) === 1 => 'limits',
        preg_match('/writ|permissions|save|directory|private|file system/i', $raw) === 1 => 'permission',
        preg_match('/image|media/i', $raw) === 1 => 'image',
        preg_match('/owner|editor/i', $raw) === 1 => 'owner',
        preg_match('/price|credits/i', $raw) === 1 => 'price',
        preg_match('/backup/i', $raw) === 1 => 'confirm',
        preg_match('/role|delivery/i', $raw) === 1 => 'delivery',
        preg_match('/duplicate|conflict|already exists|collision/i', $raw) === 1 => 'conflict',
        preg_match('/restart|expired|step/i', $raw) === 1 => 'restart',
        preg_match('/source|address|domain|https|dns|host|url|store|provider|remote|request|headers/i', $raw) === 1 => 'sourceError',
        default => 'failure',
    };
    return tr($key);
}

function reply(array $data, int $status = 200): never
{
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($status);
    echo json_encode($data, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE);
    exit;
}
function body(int $limit): string
{
    $raw = file_get_contents('php://input', false, null, 0, $limit + 1);
    check(is_string($raw) && strlen($raw) <= $limit && $raw !== '', 'Missing or oversized request.');
    return $raw;
}
function requestData(): array
{
    $data = json_decode(body(1048576), true, 15, JSON_THROW_ON_ERROR);
    check(is_array($data), 'Invalid request.');
    return $data;
}
function writeNew(string $path, string $body): void
{
    $fp = fopen($path, 'xb');
    check($fp !== false, 'Cannot create a private migration file.');
    try {
        check(fwrite($fp, $body) === strlen($body), 'The private directory is full.');
    } finally {
        fclose($fp);
    }
}
function eraseDraft(string $folder): void
{
    if (!is_dir($folder) || is_link($folder)) {
        return;
    }
    $media = $folder.'/media';
    if (is_dir($media) && !is_link($media)) {
        foreach (scandir($media) as $name) {
            if (preg_match('~^[a-f0-9]{64}\.(?:jpg|png|gif|ico|webp)$~D', $name)) {
                unlink($media.'/'.$name);
            }
        }
        rmdir($media);
    }
    foreach (['manifest.json','upload.part'] as $name) {
        if (is_file($folder.'/'.$name)) {
            unlink($folder.'/'.$name);
        }
    }
    rmdir($folder);
}
function privateRoot(): string
{
    $private = realpath(getenv('PREMIUM2_PRIVATE_DIR') ?: dirname(ZM_ROOT).'/.premium2');
    $doc = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    check(
        $doc && $private && is_dir($private) && is_writable($private) && is_file($private.'/local.json') && is_file($private.'/license.json') &&
        is_file(ZM_ROOT.'/Files/Src/Install/issuer.pub') && is_dir(ZM_ROOT.'/Files/Assets/img'),
        tr('install')
    );
    foreach ([$doc,ZM_ROOT] as $root) {
        check(!str_starts_with(strtolower($private.DIRECTORY_SEPARATOR), strtolower($root.DIRECTORY_SEPARATOR)), 'The private directory must be outside the document root.');
    }
    return $private;
}
function migrationSession(string $private, string $action): void
{
    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
    $host = preg_replace('/:\d+$/D', '', $host);
    check(filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false, 'Use the installed domain.');
    $https = in_array(strtolower($_SERVER['HTTPS'] ?? ''), ['1','on'], true);
    check($https, tr('https'));
    $path = $_SERVER['SCRIPT_NAME'] ?? '';
    check(str_ends_with($path, '/migrate/setup.php'), 'Open migrate/setup.php.');
    check(preg_match('~^/[A-Za-z0-9_./-]+\.php$~D', $path) === 1, 'Invalid script path.');
    check(!file_exists($private.'/migration-complete.lock'), tr('completed'));
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('ZONELYMIGRATION');
    session_set_cookie_params(['path' => $path,'secure' => true,'httponly' => true,'samesite' => 'Strict']);
    check(session_start(), 'Cannot start a private session.');
    $now = time();
    $key = $private.'/migration-key.txt';
    if (($_SESSION['until'] ?? 0) <= $now || ($_SESSION['domain'] ?? '') !== $host) {
        $_SESSION = ['domain' => $host,'until' => $now + 1800,'csrf' => bin2hex(random_bytes(24))];
    }
    if ($action !== '') {
        if (!hash_equals($_SESSION['csrf'], (string)($_SERVER['HTTP_X_MIGRATION_TOKEN'] ?? '')) ||
            !in_array($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin', ['same-origin','none'], true)) {
            reply(['error' => tr('reload')], 403);
        }
    }
    if ($action === 'unlock') {
        $value = requestData()['code'] ?? null;
        check(is_string($value) && is_file($key) && !is_link($key) && filemtime($key) > $now - 1800 &&
            preg_match('/^[a-f0-9]{32}$/D', $value) && hash_equals(trim(siteRead($key, 100)), $value), tr('invalid'));
        check(unlink($key), 'Unable to consume the access code.');
        session_regenerate_id(true);
        $_SESSION['owner'] = bin2hex(random_bytes(16));
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
        $_SESSION['until'] = $now + 1800;
        reply(['ok' => true]);
    }
    if (empty($_SESSION['owner'])) {
        if ($action !== '') {
            reply(['error' => tr('auth')], 403);
        }
        if (is_file($key) && filemtime($key) <= $now - 1800) {
            unlink($key);
        }
        if (!file_exists($key)) {
            writeNew($key, bin2hex(random_bytes(16))."\n");
        }
        return;
    }
    $_SESSION['until'] = $now + 1800;
    foreach (glob($private.'/zm-*', GLOB_ONLYDIR) ?: [] as $old) {
        if (preg_match('/^zm-[a-f0-9]{32}$/D', basename($old)) && filemtime($old) < $now - 7200) {
            eraseDraft($old);
        }
    }
}
function serve(): void
{
    if (basename(__DIR__) !== 'migrate' || basename(__FILE__) !== 'setup.php' || is_link(__DIR__) || is_link(__FILE__)) {
        http_response_code(404);
        exit;
    }
    $nonce = base64_encode(random_bytes(24));
    header('Cache-Control: no-store, private');
    header('Content-Language: '.zmLocale());
    header('Vary: Accept-Language', false);
    header('Referrer-Policy: no-referrer');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('X-Robots-Tag: noindex, nofollow');
    header("Content-Security-Policy: default-src 'none'; script-src 'nonce-$nonce'; style-src 'self' 'nonce-$nonce'; font-src 'self' data:; img-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
    $get = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET';
    if (!$get && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        reply(['error' => tr('request')], 405);
    }
    try {
        $private = privateRoot();
        $lock = fopen($private.'/migration.lock', 'c');
        check($lock !== false && flock($lock, LOCK_EX), 'Migration is busy.');
        check(!file_exists($private.'/migration-complete.lock'), tr('completed'));
        $action = $get ? '' : ($_SERVER['HTTP_X_MIGRATION_ACTION'] ?? 'invalid');
        check($get || $action !== '', 'Missing action.');
        migrationSession($private, $action);
        if ($get) {
            if (isset($_SESSION['owner'])) {
                installedSite($private);
            }
            renderWizard($nonce);
            return;
        }
        check(isset($_SESSION['owner']), 'Access required.');
        $folder = $private.'/zm-'.$_SESSION['owner'];
        if ($action === 'cancel' || $action === 'logout') {
            eraseDraft($folder);
            unset($_SESSION['job']);
            if ($action === 'logout') {
                $_SESSION = [];
                session_destroy();
            }
            reply(['ok' => true]);
        }
        if ($action === 'begin') {
            $data = requestData();
            $provider = $data['provider'] ?? '';
            $host = strtolower($data['host'] ?? '');
            check(is_string($provider) && isset(ZM_SOURCES[$provider]) && domainAllowed($host), 'Check your source and domain.');
            installedSite($private);
            eraseDraft($folder);
            check(mkdir($folder.'/media', 0700, true), 'Private directory is not writable.');
            $_SESSION['job'] = ['id' => bin2hex(random_bytes(16)),'provider' => $provider,'host' => $host,'count' => 0,'bytes' => 0,'upload' => 0];
            reply(['id' => $_SESSION['job']['id']]);
        }
        check(isset($_SESSION['job']) && hash_equals($_SESSION['job']['id'], $_SERVER['HTTP_X_MIGRATION_JOB'] ?? ''), 'Restart this transfer.');
        $job = &$_SESSION['job'];
        if ($action === 'fetch' && !isset($job['digest'])) {
            sourceRead($job, requestData());
        }
        if ($action === 'upload' && !isset($job['digest'])) {
            acceptPart($folder, $job);
        }
        if (in_array($action, ['review','apply'], true) && isset($job['digest'])) {
            runImport($private, $folder, $job, requestData(), $action === 'apply');
        }
        reply(['error' => tr('restart')], 409);
    } catch (Throwable $e) {
        $message = userMessage($e);
        if (!$get) {
            reply(['error' => $message], 422);
        }
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo $message;
    }
}


function domainAllowed(string $host): bool
{
    return filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false &&
        preg_match('/\.[a-z][a-z0-9-]{1,62}$/D', $host) === 1 &&
        !preg_match('/\.(localhost|internal|local|lan|home|arpa|onion)$/D', $host);
}
function publicAddress(string $host): string
{
    $addresses = gethostbynamel($host);
    check(!empty($addresses), 'Source DNS is unavailable.');
    foreach ($addresses as $ip) {
        $flags = FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;
        check(filter_var($ip, FILTER_VALIDATE_IP, $flags) &&
            !preg_match('/^(?:0\.|100\.(?:6[4-9]|[7-9][0-9]|1[01][0-9]|12[0-7])\.|192\.0\.|192\.88\.99\.|198\.(?:18|19)\.|198\.51\.100\.|203\.0\.113\.|(?:22[4-9]|23[0-9]|24[0-9]|25[0-5])\.)/D', $ip), 'Use a public source domain.');
    }
    return $addresses[0];
}
function sourceRead(array &$job, array $request): never
{
    check(extension_loaded('curl'), 'Enable PHP cURL to use a remote store.');
    check(++$job['count'] <= 2000 && $job['bytes'] < 268435456, 'Source transfer limit reached.');
    $url = $request['url'] ?? '';
    check(is_string($url) && strlen($url) < 4096 && !preg_match('/[\x00-\x20\x7f\\\\]/', $url), 'Invalid URL.');
    $parts = parse_url($url);
    $host = $parts['host'] ?? '';
    $path = $parts['path'] ?? '/';
    check(domainAllowed($host) && str_starts_with($url, 'https://'.$host.'/') &&
        !array_intersect(['user','pass','port','fragment'], array_keys($parts)), 'Use a public HTTPS site.');
    $provider = $job['provider'];
    $api = match($provider) {
        'crafter' => 'api.crafterpayments.com',
        'tebex' => 'headless.tebex.io',
        'paynow' => 'api.paynow.gg',
        'craftingstore' => 'api.craftingstore.net',
        default => $job['host']
    };
    $method = $request['method'] ?? 'GET';
    check($method === 'GET' || ($method === 'POST' && $provider === 'minestorecms' && $host === $api &&
       preg_match('~^/api/(?:categories/get|items/get/guest)/[a-zA-Z0-9_%.-]+$~D', $path)), 'Unsupported source method.');
    $allowed = match($provider) {
        'leaderos' => ['X-LeaderOS-Key'],
        'crafter' => ['Authorization','Crafter-Version'],
        'craftingstore' => ['token'],
        'paynow','minestorecms' => ['Authorization'],
        default => []
    };
    $headers = [];
    foreach ($request['headers'] ?? [] as $name => $value) {
        check(
            $host === $api && in_array($name, $allowed, true) && is_string($value) && preg_match('/^[ -~]{1,550}$/D', $value),
            'Invalid source authorization.'
        );
        $headers[] = $name.': '.$value;
    }
    $main = $host === $api || ($provider === 'crafter' && ($host === $job['host'] || $host === 'api.crafter.net.tr'));
    if (!isset($job['pins'][$host])) {
        check(count($job['pins'] ?? []) < 18, 'Too many media domains.');
        $job['pins'][$host] = publicAddress($host);
    }
    $ip = $job['pins'][$host];
    $stream = curl_init($url);
    $body = '';
    curl_setopt_array($stream, [
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 5,CURLOPT_TIMEOUT => 14,CURLOPT_MAXREDIRS => 0,
        CURLOPT_FOLLOWLOCATION => false,CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_PROXY => '',CURLOPT_RESOLVE => [$host.':443:'.$ip],
        CURLOPT_SSL_VERIFYPEER => true,CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_USERAGENT => 'Zonely Migration/2.0',CURLOPT_ENCODING => '',
        CURLOPT_WRITEFUNCTION => static function ($ch, $bytes) use (&$body) {
            if (strlen($body) + strlen($bytes) > 8388608) {
                return 0;
            }
            $body .= $bytes;
            return strlen($bytes);
        }
    ]);
    if ($method === 'POST') {
        curl_setopt($stream, CURLOPT_POSTFIELDS, '');
    }
    $ok = curl_exec($stream);
    $status = (int)curl_getinfo($stream, CURLINFO_RESPONSE_CODE);
    check($ok !== false && $status > 0 && curl_getinfo($stream, CURLINFO_PRIMARY_IP) === $ip, 'Cannot read the HTTPS source. Check its address and certificate.');
    $job['bytes'] += strlen($body);
    if ($status < 200 || $status > 299) {
        $body = '';
    }
    if (!$main && $body !== '') {
        check(@getimagesizefromstring($body) !== false, 'Only images may come from other domains.');
    }
    header('Content-Type: application/octet-stream');
    header('X-Source-Status: '.$status);
    echo $body;
    exit;
}

function acceptPart(string $folder, array &$job): never
{
    $path = $_SERVER['HTTP_X_MIGRATION_FILE'] ?? '';
    $manifest = $path === 'manifest.json';
    check($manifest || preg_match('~^media/([0-9a-f]{64})\.(png|jpg|gif|webp|ico)$~D', $path, $match), 'Invalid media path.');
    $chunk = body(393216);
    $job['upload'] += strlen($chunk);
    check($job['upload'] <= 335544320, 'Transfer is too large.');
    $tmp = $folder.'/upload.part';
    if (!isset($job['part'])) {
        $job['part'] = ['name' => $path,'offset' => 0];
    }
    $part = &$job['part'];
    check($part['name'] === $path && (string)$part['offset'] === ($_SERVER['HTTP_X_MIGRATION_OFFSET'] ?? '') &&
        $part['offset'] + strlen($chunk) <= ($manifest ? ZM_LIMIT : 8388608), 'Unexpected upload size or position.');
    check(file_put_contents($tmp, $chunk, FILE_APPEND | LOCK_EX) === strlen($chunk), 'Cannot save upload.');
    $part['offset'] += strlen($chunk);
    if (($_SERVER['HTTP_X_MIGRATION_FINAL'] ?? '') === '1') {
        $hash = hash_file('sha256', $tmp);
        check(hash_equals($hash, $_SERVER['HTTP_X_MIGRATION_DIGEST'] ?? ''), 'Upload verification failed.');
        if (!$manifest) {
            $info = @getimagesize($tmp);
            $mime = ['jpg' => 'image/jpeg','gif' => 'image/gif','png' => 'image/png','webp' => 'image/webp','ico' => 'image/vnd.microsoft.icon'];
            check($hash === $match[1] && $info && $info[0] * $info[1] <= 40000000 &&
                ($info['mime'] === $mime[$match[2]] || $match[2] === 'ico' && $info['mime'] === 'image/x-icon'), 'Unexpected image type or dimensions.');
        }
        check(!file_exists($folder.'/'.$path) && rename($tmp, $folder.'/'.$path), 'Cannot finalize upload.');
        if ($manifest) {
            $job['digest'] = $hash;
        }
        unset($job['part']);
    }
    reply(['ok' => true]);
}


function signedData(string $path): array
{
    $envelope = json_decode(siteRead($path, 16384), true, 8, JSON_THROW_ON_ERROR);
    $payload = base64_decode($envelope['payload'] ?? '', true);
    $sig = base64_decode($envelope['signature'] ?? '', true);
    $key = base64_decode(trim(siteRead(ZM_ROOT.'/Files/Src/Install/issuer.pub', 200)), true);
    check($payload && $sig && $key && strlen($sig) === SODIUM_CRYPTO_SIGN_BYTES && strlen($key) === SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
        && sodium_crypto_sign_verify_detached($sig, $payload, $key), 'Invalid license signature.');
    return [json_decode($payload, true, 10, JSON_THROW_ON_ERROR),hash('sha256', $payload)];
}

function installedSite(string $private): array
{
    check(PHP_INT_SIZE === 8 && extension_loaded('sodium') && extension_loaded('mbstring') &&
      extension_loaded('pdo_mysql') && class_exists('DOMDocument'), 'Enable Sodium, mbstring, DOM and PDO MySQL in PHP 8.1+ (64-bit).');
    check(!is_file($private.'/update-pending.json'), 'Complete the pending update first.');
    $config = json_decode(siteRead($private.'/local.json'), true, 16, JSON_THROW_ON_ERROR);
    check(isset($config['db']) && empty($config['setup_hash']) && is_writable(ZM_ROOT.'/Files/Assets/img'), 'Finish installation and check image permissions.');
    [$license,$hash] = signedData($private.'/license.json');
    $domain = preg_replace('/^www\./', '', $_SESSION['domain']);
    check(($license['domainAdress'] ?? null) === $domain && ($license['product'] ?? null) === 'premium2' &&
        is_numeric($license['expiry'] ?? null) && $license['expiry'] > time() && empty($license['suspendStatus']), 'Check the license and domain.');
    $id = (string)($license['id'] ?? '');
    if (str_starts_with($id, 'start-') || ($license['plan'] ?? '') === 'start') {
        check(($license['kind'] ?? null) === 'start.license' && ($license['plan'] ?? '') === 'start' && str_starts_with($id, 'start-'), 'Invalid license.');
        $id = substr($id, 6);
        $msg = tr('license');
        check(is_file($private.'/start-status.json'), $msg);
        [$status] = signedData($private.'/start-status.json');
        check(($status['kind'] ?? '') === 'start.status' && ($status['certificate'] ?? '') === $hash && !empty($status['active']) &&
         ($status['issued'] ?? PHP_INT_MAX) <= time() + 300 && ($status['until'] ?? 0) > time() && $status['until'] <= $status['issued'] + 86400, $msg);
    }
    check(ctype_digit($id) && (int)$id > 0 && (string)(int)$id === $id, 'Invalid license ID.');
    return [$config['db'],(int)$id,$hash];
}

function runImport(string $private, string $folder, array &$job, array $input, bool $apply): never
{
    [$d,$license,$fingerprint] = installedSite($private);
    $game = $input['game'] ?? 'minecraft';
    ZonelyMigrationImport::setupPackage($game);
    $db = connectSite(['host' => $d['host'],'port' => (int)$d['port'],'database' => $d['dbname'],'user' => $d['username'],'password' => $d['password']]);
    checkTarget($db);
    check($db->query('SELECT DATABASE()')->fetchColumn() === $d['dbname'], 'Invalid destination.');
    $editor = $db->query('SELECT id,nick FROM userslist ORDER BY id LIMIT 1')->fetch();
    check($editor && (int)$editor['id'] > 0, 'No installed site owner found.');
    if (!empty($input['editor'])) {
        $query = $db->prepare('SELECT id,nick FROM userslist WHERE nick=?');
        $query->execute([$input['editor']]);
        $editor = $query->fetch();
        check($editor && (int)$editor['id'] > 0, 'Check the editor name.');
    }
    $schema = $db->query("SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()")->fetchAll(PDO::FETCH_KEY_PAIR);
    foreach (['products','productcategories','orders','orderproducts'] as $table) {
        check(($schema[$table] ?? '') === 'InnoDB', 'Check the store tables before continuing.');
    }
    $file = $folder.'/manifest.json';
    $raw = siteRead($file, ZM_LIMIT);
    check(hash_equals($job['digest'], hash('sha256', $raw)), 'The source data changed.');
    $m = json_decode($raw, true, 128, JSON_THROW_ON_ERROR);
    unset($raw);
    $provider = $job['provider'];
    check(($m['source'] ?? '') === 'https://'.$job['host'] && ($m['mode'] ?? '') === 'local-staging' &&
        ($m['provider'] ?? 'leaderos') === $provider && is_array($m['rows']['products'] ?? null) &&
        is_array($m['rows']['productcategories'] ?? null) && is_array($m['mediaFiles'] ?? null) &&
        !isset($m['crafterRetry']) && !isset($m['crafterPrices']), 'Incorrect source or manifest.');
    foreach ($m['mediaFiles'] as $path) {
        check(preg_match('~^media/([0-9a-f]{64})\.(jpg|png|gif|ico|webp)$~D', $path, $match) &&
          is_file($folder.'/'.$path) && !is_link($folder.'/'.$path) &&
          hash_equals($match[1], hash_file('sha256', $folder.'/'.$path)), 'Missing or changed image.');
    }
    $identity = match($provider) {
        'leaderos' => $m['source'],'tebex' => 'tebex:'.$m['tebexStoreId'],
        'paynow' => 'paynow:'.$m['externalHistory']['storeId'],default => $provider.':'.$m['source']
    };
    $key = hash('sha256', $identity);
    $maps = [];
    $mapped = in_array($provider, ['tebex','paynow','minestorecms','craftingstore','crafter','azuriom'], true)
        || ($provider === 'namelessmc' && isset($m['azuriomReview']['storeWallets']));
    if ($mapped) {
        foreach ($m['rows']['products'] as $row) {
            $id = $row['sourceId'];
            $price = $input['prices'][$id] ?? 0;
            check(is_int($price) && $price > 0 && $price <= 4294967295, 'Review the credit price of each product.');
            $maps[$id] = ['credits' => $price,'servers' => [],'serverOwner' => (int)$editor['id'],
                'confirmedUnsupportedRules' => ($input['manual'] ?? false) === true];
        }
    }
    check(!$maps || ($input['manual'] ?? false) === true, 'Confirm manual delivery setup.');
    $site = ['owner_id' => (int)$editor['id'],'products' => $maps,'authors' => []];
    siteReview($db, $m, $site, $key, $schema);
    $stamp = hash('sha256', json_encode([$fingerprint,$d['host'],$d['port'],$d['dbname'],$game,$site,$job['digest']], JSON_THROW_ON_ERROR));
    if (!$apply) {
        $job['review'] = $stamp;
        reply(['editor' => $editor['nick'],'domain' => $_SESSION['domain'],'verified' => true]);
    }
    check(($input['backup'] ?? false) === true && hash_equals($job['review'] ?? '', $stamp), 'Review your settings and confirm your backup.');
    unset($job['review']);
    $checkpoint = ['phase' => 'import','provider' => $provider,'domain' => $job['host'],'game' => $game,'license' => $license,
        'receipts' => ['install' => $stamp,'snapshot' => $job['digest'],'provision' => $d['dbname']]];
    unset($m);
    $result = ZonelyMigrationImport::applyBundle(
        $db,
        $checkpoint,
        $file,
        ZM_ROOT,
        $site['owner_id'],
        [],
        null,
        [],
        [],
        $maps,
        $maps,
        $maps
    );
    check($result['verified'] && $result['mediaVerified'], 'Cannot verify the transfer.');
    writeNew($private.'/migration-complete.lock', $result['receipt']."\n");
    $counts = $db->prepare('SELECT target_table,COUNT(*) FROM zonely_migration_ids WHERE source=? GROUP BY target_table');
    $counts->execute([$key]);
    eraseDraft($folder);
    if (is_file($private.'/migration-key.txt')) {
        unlink($private.'/migration-key.txt');
    }
    $_SESSION = [];
    session_destroy();
    $removed = false;
    $toolRemoved = false;
    if (basename(__DIR__) === 'migrate' && basename(__FILE__) === 'setup.php' &&
        realpath(ZM_ROOT.'/migrate/setup.php') === __FILE__ && !is_link(ZM_ROOT.'/migrate') && !is_link(__FILE__)) {
        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate(__FILE__, true);
        }
        if (function_exists('unlink') && @unlink(__FILE__)) {
            $toolRemoved = true;
            $removed = function_exists('rmdir') && @rmdir(__DIR__);
            @unlink($private.'/migration-complete.lock');
        }
    }
    reply(['ok' => true,'removed' => $removed,'toolRemoved' => $toolRemoved,'counts' => $counts->fetchAll(PDO::FETCH_KEY_PAIR),'warnings' => $result['warnings']]);
}


function connectSite(array $config): PDO
{
    $name = $config['database'] ?? '';
    $host = $config['host'] ?? '';
    $port = $config['port'] ?? 3306;
    check(is_string($name) && preg_match('/^[\w$-]+$/D', $name) && is_string($host)
        && preg_match('~^[a-zA-Z0-9._:\[\]-]+$~D', $host) && is_int($port) && $port > 0 && $port <= 65535
        && !empty($config['user']), 'Check your database connection settings in config.php.');
    return new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $config['user'], $config['password'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false, PDO::MYSQL_ATTR_MULTI_STATEMENTS => false, PDO::ATTR_TIMEOUT => 8
    ]);
}
function checkTarget(PDO $db): void
{
    $engine = $db->query("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='userslist'")->fetchColumn();
    check(
        $engine === 'InnoDB' && (int)$db->query('SELECT installStatus FROM settings WHERE id=1')->fetchColumn() === 1,
        'Complete Zonely installation and verify that the userslist table uses InnoDB.'
    );
}
function siteRead(string $path, int $limit = 1048576): string
{
    check(is_file($path) && is_readable($path) && filesize($path) <= $limit, 'Missing, unreadable or oversized file: '.basename($path));
    $bytes = file_get_contents($path);
    check($bytes !== false && strlen($bytes) <= $limit, 'Cannot read '.basename($path));
    return $bytes;
}


function siteReview(PDO $db, array $manifest, array $site, string $sourceKey, array $schema): void
{
    $provider = $manifest['provider'] ?? 'leaderos';
    $rows = $manifest['rows'];
    $history = $manifest['privateHistory'] ?? $manifest['crafterPrivateHistory'] ?? [];
    $accounts = $history['accounts'] ?? [];
    if (isset($schema['zonely_migration_ids'])) {
        $previous = $db->prepare('SELECT 1 FROM zonely_migration_ids WHERE source=? LIMIT 1');
        $previous->execute([$sourceKey]);
        check(!$previous->fetchColumn(), 'This source has already been imported. Review existing migration records.');
    }
    $exists = $db->prepare('SELECT 1 FROM userslist WHERE nick=? OR subname=? OR email=? LIMIT 1');
    $names = $emails = [];
    foreach ($accounts as $row) {
        $id = $row['id'];
        check(!isset($row['passwordHash']), 'Rebuild the bundle without password hashes.');
        if (isset($site['authors'][$id])) {
            check(in_array($provider, ['custom','azuriom','blysis','namelessmc','minexon'], true), 'This provider cannot remap a new account.');
            continue;
        }
        $name = mb_strtolower($row['username']);
        $email = strtolower($row['email']);
        $exists->execute([$name,$name,$email]);
        check(!isset($names[$name]) && !isset($emails[$email]) && !$exists->fetchColumn(), 'Account conflict at source ID '.(int)$id);
        $names[$name] = $emails[$email] = true;
    }
    $rules = array_column($manifest['azuriomReview']['packageRules'] ?? [], null, 'id');
    $missing = [];

    foreach ($rows['products'] as $row) {
        $id = $row['sourceId'];
        $mapping = $site['products'][$id] ?? null;
        $rule = $rules[$id] ?? [];
        $roles = !empty($rule['roleId']) || !in_array($rule['requiredRoles'] ?? null, [null,'','[]',[]], true);
        $nameless = $provider === 'namelessmc' && isset($manifest['azuriomReview']['storeWallets']);
        $restricted = $nameless && (!empty($rule['restricted']) || !empty($rule['commands']) || ($rule['paymentType'] ?? null) !== 1);
        $needs = $provider === 'azuriom' && (empty($rule['sourceUsesSiteMoney']) || $roles ||
            !in_array($rule['commands'] ?? null, [null,'','[]',[]], true) || (float)$row['price'] !== (float)(int)$row['price']);
        if ($nameless && ($restricted || !is_int($rule['targetCredits'] ?? null))) {
            $needs = true;
        }
        if ($mapping === null) {
            if ($needs || in_array($provider, ['tebex','paynow','minestorecms','craftingstore','crafter'], true)) {
                $missing[] = $id;
            }
            continue;
        }
        check(!in_array($provider, ['custom','leaderos'], true), 'This source uses the prices in its export.');
        check(is_int($mapping['credits'] ?? null) && $mapping['credits'] > 0 && $mapping['credits'] <= 4294967295 &&
            is_array($mapping['servers'] ?? null), 'Invalid product mapping for ID '.$id);
        if ($roles || $restricted) {
            check(($mapping['confirmedUnsupportedRules'] ?? false) === true, 'Review unsupported rules for product '.$id);
        }
        check($mapping['servers'] === [], 'Configure delivery in the dashboard.');
    }
    check(!$missing, 'Review product prices.');
}


require_once ZM_ROOT . '/Files/Src/Install/ZonelySiteInstall.php';

final class ZonelyMigrationImport
{
    public static function setupPackage(string $game): string
    {
        $package = ZonelySiteInstall::package(1, $game);
        if (($package === 'install-other.sql' && $game !== 'other') || !is_file(ZM_ROOT . '/Files/Src/Install/' . $package)) {
            throw new RuntimeException('The selected Zonely game installation package is unavailable.');
        }
        return $package;
    }

    public static function afterInstall(PDO $target, array $job, array $manifest, Closure $write): array
    {
        check(!empty($_SESSION['owner']) && ($_SESSION['until'] ?? 0) > time(), 'Owner session expired.');
        $source = $manifest['source'] ?? null;
        $domain = $job['domain'] ?? null;
        if (!is_string($domain) || !is_string($source) || parse_url($source, PHP_URL_HOST) !== $domain
            || ($job['phase'] ?? '') !== 'import' || !isset($job['receipts']['install'], $job['receipts']['snapshot'])
            || !is_int($job['license'] ?? null) || $job['license'] < 1 || !is_string($job['game'] ?? null)) {
            throw new RuntimeException('Source, target license, or installation checkpoint is invalid.');
        }
        self::setupPackage($job['game']);
        $settings = $target->query('SELECT installStatus FROM settings WHERE id = 1')->fetchColumn();
        if ((int)$settings !== 1) {
            throw new RuntimeException('The normal Zonely installation is not complete.');
        }
        $result = $write($target, $manifest, $job);
        if (!is_array($result) || ($result['dataVerified'] ?? false) !== true || ($result['mediaVerified'] ?? false) !== true
            || !is_string($result['receipt'] ?? null) || $result['receipt'] === '') {
            throw new RuntimeException('Database and media readback are required.');
        }
        return ['status' => 'complete', 'verified' => true, 'mediaVerified' => true, 'receipt' => $result['receipt'],
            'warnings' => max(0, (int)($result['warnings'] ?? 0))];
    }

    public static function applyBundle(
        PDO $target,
        array $job,
        string $manifestPath,
        string $siteRoot,
        int $ownerId,
        array $authors,
        ?array $history = null,
        array $licenseProducts = [],
        array $roleGroups = [],
        array $tebexProducts = [],
        array $azuriomProducts = [],
        array $externalProducts = [],
        array $externalCustomers = [],
    ): array {
        $expectedDatabase = $job['receipts']['provision'] ?? null;
        if (!is_string($expectedDatabase) || $expectedDatabase === ''
            || $target->query('SELECT DATABASE()')->fetchColumn() !== $expectedDatabase) {
            throw new RuntimeException('Hedef veritabanı lisansın kurulum alındısıyla eşleşmiyor.');
        }
        $data = is_file($manifestPath) ? file_get_contents($manifestPath) : false;
        if ($data === false || !hash_equals(hash('sha256', $data), (string)($job['receipts']['snapshot'] ?? ''))) {
            throw new RuntimeException('Kaynak paketinin alındısı doğrulanamadı.');
        }
        $assets = realpath($siteRoot . '/Files/Assets/img');
        if ($assets === false || !is_dir($assets)) {
            throw new RuntimeException('Zonely medya dizini bulunamadı.');
        }
        $manifest = json_decode($data, true, 128, JSON_THROW_ON_ERROR);
        if (($manifest['provider'] ?? 'leaderos') !== ($job['provider'] ?? 'leaderos')) {
            throw new RuntimeException('Kaynak sağlayıcı işle eşleşmiyor.');
        }
        $retry = ($job['provider'] ?? '') === 'crafter' && isset($job['crafterRetryPrices']);
        $schedule = $retry ? $job['crafterRetryPrices'] : ($manifest['crafterPrices'] ?? null);
        if (($job['provider'] ?? '') === 'crafter' && $schedule !== null) {
            if (($schedule['source'] ?? null) !== $manifest['source'] || !is_array($schedule['creditPrices'] ?? null)) {
                throw new RuntimeException('Crafter fiyatları bu kaynak paketiyle eşleşmiyor.');
            }
            if ($retry) {
                if (empty($job['receipts']['verify'])) {
                    throw new RuntimeException('Crafter kurulumu henüz doğrulanmadı.');
                }
                $manifest['crafterRetry'] = true;
                $externalProducts = [];
            }
            $servers = $schedule['serverMap'] ?? [];
            if (!is_array($servers)) {
                throw new RuntimeException('Crafter sunucu eşlemesi geçersiz.');
            }
            $lookup = $servers ? $target->prepare('SELECT 1 FROM plugin_servers WHERE id = ? AND userid = ?') : null;
            foreach ($manifest['externalHistory']['productRules'] ?? [] as $index => $rule) {
                $id = $rule['sourceId'];
                $price = $schedule['creditPrices'][$id] ?? null;
                if (isset($externalProducts[$id]) || !is_int($price) || $price < 1 || $price > 4294967295) {
                    continue;
                }
                $delivery = self::crafterDelivery($rule, $servers, $lookup, $ownerId);
                if ($delivery === null) {
                    $manifest['externalHistory']['productRules'][$index]['mappingStatus'] = 'delivery-review';
                    continue;
                }
                $externalProducts[$id] = ['credits' => $price, 'servers' => $delivery, 'serverOwner' => $ownerId];
            }
        }
        if (($job['provider'] ?? 'leaderos') === 'leaderos' && isset($manifest['privateHistory'])) {
            if ($history !== null || !is_array($manifest['privateHistory'])) {
                throw new RuntimeException('LeaderOS için birden fazla özel geçmiş paketi kullanılamaz.');
            }
            $history = $manifest['privateHistory'];
            $pendingRoles = [];
            $history['roleMemberships'] = array_values(array_filter(
                $history['roleMemberships'] ?? [],
                static function (array $membership) use ($authors, $roleGroups, &$pendingRoles): bool {
                    if (isset($authors[$membership['accountId'] ?? 0], $roleGroups[$membership['roleId'] ?? 0])) {
                        return true;
                    }
                    $pendingRoles[] = $membership;
                    return false;
                }
            ));
            $manifest['review']['pendingRoleMemberships'] = $pendingRoles;
        }
        if (!$retry && ($job['provider'] ?? '') === 'crafter' && isset($manifest['crafterPrivateHistory'])) {
            if ($history !== null || !is_array($manifest['crafterPrivateHistory'])) {
                throw new RuntimeException('Crafter özel geçmiş paketi geçersiz.');
            }
            $history = $manifest['crafterPrivateHistory'] + [
                'supportCategories' => [], 'supportTickets' => [], 'supportMessages' => [],
            ];
        }
        if (in_array($manifest['provider'] ?? '', ['azuriom', 'namelessmc', 'custom', 'minexon', 'blysis'], true)) {
            if (!is_array($manifest['privateHistory'] ?? null) || !is_array($manifest['azuriomReview'] ?? null)) {
                throw new RuntimeException('Azuriom özel veri paketi eksik.');
            }
            $history = $manifest['privateHistory'];
            $history['accounts'] = array_values(array_filter($history['accounts'], static fn (array $row): bool => !isset($authors[$row['id']])));
            $history['roleMemberships'] = array_values(array_filter(
                $manifest['azuriomReview']['roleMemberships'] ?? [],
                static fn (array $row): bool => isset($roleGroups[$row['roleId']]) && isset($authors[$row['accountId']]),
            ));
        }
        $result = self::afterInstall($target, $job, $manifest, static function (PDO $db, array $manifest) use (
            $manifestPath,
            $assets,
            $ownerId,
            $authors,
            $history,
            $licenseProducts,
            $roleGroups,
            $job,
            $tebexProducts,
            $azuriomProducts,
            $externalProducts,
            $externalCustomers,
        ): array {

            $report = [];
            $counts = zonelyMigrationWrite(
                $db,
                $manifest,
                dirname($manifestPath),
                $assets,
                $authors,
                $ownerId,
                $history,
                $licenseProducts,
                $roleGroups,
                $tebexProducts,
                $azuriomProducts,
                $externalProducts,
                $externalCustomers,
                $report
            );
            return [
                'dataVerified' => true,
                'mediaVerified' => true,
                'receipt' => hash('sha256', json_encode([$job['receipts']['snapshot'], $job['receipts']['install'], $counts], JSON_THROW_ON_ERROR)),
                'warnings' => $report['warnings'],
            ];
        });
        if ($retry) {
            $result['retryVerified'] = true;
        }
        return $result;
    }

    private static function crafterDelivery(array $rule, array $servers, ?PDOStatement $lookup, int $owner): ?array
    {
        if (!empty($rule['subscription']) || !empty($rule['roleId']) || !empty($rule['hasDownload'])
            || !in_array($rule['type'] ?? null, [null, 'in_game'], true)) {
            return null;
        }
        if (($rule['requiresDelivery'] ?? true) === false) {
            return [];
        }
        if ($lookup === null) {
            return null;
        }
        $deliveries = $rule['deliveries'] ?? [];
        if (!is_array($deliveries)) {
            return null;
        }
        if (!empty($rule['commands'])) {
            $legacyServer = $rule['sourceServerId'] ?? null;
            $serversListed = $rule['sourceServerIds'] ?? [];
            if ($deliveries || !is_string($legacyServer) || $legacyServer === ''
                || !is_array($serversListed)
                || array_filter($serversListed, static fn ($id): bool => $id !== $legacyServer)) {
                return null;
            }
            $deliveries = [['serverId' => $legacyServer, 'commands' => $rule['commands']]];
        }
        $result = [];
        foreach ($deliveries as $entry) {
            $source = $entry['serverId'] ?? null;
            $commands = $entry['commands'] ?? null;
            $target = is_string($source) ? ($servers[$source] ?? null) : null;
            if (!is_int($target) || $target < 1 || !is_array($commands) || !$commands) {
                return null;
            }
            $lookup->execute([$target, $owner]);
            if (!$lookup->fetchColumn()) {
                return null;
            }
            foreach ($commands as $command) {
                if (!is_string($command) || trim($command) === '' || strlen($command) > 500
                    || preg_match('/[\x00-\x1f\x7f{}]/', str_replace('{username}', '%player%', $command))) {
                    return null;
                }
                $result[$target][] = $command;
            }
        }
        return $result ?: null;
    }
}

function zonelyMigrationPrepareStorage(PDO $db, bool $history): void
{
    $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_ids (
        source CHAR(64) NOT NULL, target_table VARCHAR(80) NOT NULL,
        source_key VARCHAR(200) NOT NULL, target_id INT NOT NULL,
        PRIMARY KEY (source, target_table, source_key)
    ) ENGINE=InnoDB');
    if (!$history) {
        return;
    }
    $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_order_history (
        id INT PRIMARY KEY AUTO_INCREMENT, userid INT NOT NULL, order_id INT NULL,
        state VARCHAR(20) NOT NULL, currency CHAR(3) NOT NULL, disposition VARCHAR(32) NOT NULL,
        payload LONGTEXT NOT NULL, created_at DATETIME NOT NULL
    ) ENGINE=InnoDB');
    $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_entitlement_history (
        id INT PRIMARY KEY AUTO_INCREMENT, userid INT NOT NULL, source_product_id BIGINT NOT NULL,
        product_id INT NULL, license_id INT NULL, state VARCHAR(20) NOT NULL,
        disposition VARCHAR(24) NOT NULL, starts_at DATETIME NOT NULL, expires_at DATETIME NULL
    ) ENGINE=InnoDB');
}

function zonelyMigrationTimestamp(?string $value): ?string
{
    return $value === null ? null : (new DateTimeImmutable($value))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
}

function zonelyMigrationLink(?string $value): ?string
{
    if ($value === null || preg_match('/[\x00-\x20\\\\]/', $value)) {
        return null;
    }
    return preg_match('~^(?:https?://[^/]+|/(?!/)|#)~i', $value) ? $value : null;
}

function zonelyLeaderOsSourcePath(string $url, string $origin): ?string
{
    if ($url === $origin) {
        return '/';
    }
    if (strpos($url, $origin . '/') === 0) {
        $url = substr($url, strlen($origin));
    }
    if (!preg_match('~^/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]*$~D', $url)) {
        return null;
    }
    return rtrim($url, '/') ?: '/';
}

function zonelyLeaderOsLink(?string $url, string $origin, array $routes): ?string
{
    $url = zonelyMigrationLink($url);
    if ($url === null) {
        return null;
    }
    $base = substr($url, 0, strcspn($url, '?#'));
    $path = zonelyLeaderOsSourcePath($base, $origin);
    $target = $routes[$path] ?? null;
    return $target !== null && zonelyLeaderOsSourcePath($target, $origin) !== null
        ? $target . substr($url, strlen($base))
        : $url;
}

function zonelyLeaderOsPunishmentTime($value): ?int
{
    if (!is_string($value) || !preg_match('~^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$~D', $value)) {
        return null;
    }
    try {
        $date = new DateTimeImmutable($value);
        $errors = DateTimeImmutable::getLastErrors();
        return empty($errors['warning_count']) && empty($errors['error_count']) ? (int)$date->format('Uv') : null;
    } catch (Exception $error) {
        return null;
    }
}

function zonelyLeaderOsCampaignReview(PDO $db, array $gamingNight, array $catalog, array $productIds): array
{
    $listed = array_column($gamingNight['event']['products'] ?? [], null, 'id');
    foreach ($gamingNight['products'] ?? [] as $product) {
        $id = $product['id'] ?? null;
        if (is_int($id) && $id > 0) {
            $listed[$id] = array_replace($listed[$id] ?? [], $product);
        }
    }
    $originalPrices = array_column($catalog, 'price', 'sourceId');
    $price = $db->prepare('SELECT price FROM products WHERE id = ?');
    $offers = [];
    $nativeItems = [];
    foreach ($listed as $id => $product) {
        $targetId = $productIds[$id] ?? null;
        $sourcePrice = $product['price'] ?? $originalPrices[$id] ?? null;
        $sale = $product['discountedPrice'] ?? null;
        $stock = $product['stock'] ?? null;
        $offer = [
            'sourceProductId' => $id, 'productId' => $targetId, 'sourcePrice' => $sourcePrice,
            'discountedPrice' => $sale, 'stock' => $stock, 'targetPrice' => null, 'discountRate' => null,
        ];
        if ($targetId === null) {
            $offers[] = $offer + ['status' => 'unmatched-product'];
            continue;
        }
        $price->execute([$targetId]);
        $offer['targetPrice'] = (float)$price->fetchColumn();
        if (!is_numeric($sourcePrice) || !is_numeric($sale) || (float)$sale <= 0
            || (float)$sale >= (float)$sourcePrice || !is_int($stock) || $stock < -1) {
            $offers[] = $offer + ['status' => 'incomplete-offer'];
            continue;
        }
        if ((float)$sourcePrice !== $offer['targetPrice']) {
            $offers[] = $offer + ['status' => 'different-target-price'];
            continue;
        }
        $rate = round(100 * (1 - (float)$sale / $offer['targetPrice']), 2);
        $offer['discountRate'] = $rate;
        if ($rate <= 0 || round($offer['targetPrice'] * (100 - $rate) / 100, 2) !== (float)$sale) {
            $offers[] = $offer + ['status' => 'different-discount-rounding'];
            continue;
        }
        $offers[] = $offer + ['status' => 'mapped'];
        $nativeItems[] = [
            'product_id' => $targetId, 'sort_order' => count($nativeItems), 'display_rate' => 100,
            'discount_rate' => $rate, 'stock' => $stock,
        ];
    }
    return ['offers' => $offers, 'normal' => $nativeItems];
}

function zonelyLeaderOsImportCampaign(PDO $db, array $gamingNight, array $review, int $editor, callable $save): string
{
    if (($gamingNight['event']['active'] ?? false) !== true || !$review['normal']) {
        return 'archive-only';
    }
    if (count($review['normal']) !== count($review['offers'])) {
        return 'partial-offers';
    }

    $schedule = $gamingNight['schedule'] ?? [];
    $day = $schedule['day'] ?? null;
    $clock = static function ($value): ?int {
        if (!is_string($value) && !is_int($value)) {
            return null;
        }
        $value = str_pad((string)$value, 4, '0', STR_PAD_LEFT);
        if (!preg_match('/^([01][0-9]|2[0-3])([0-5][0-9])$/D', $value, $parts)) {
            return null;
        }
        return (int)$parts[1] * 60 + (int)$parts[2];
    };
    $start = $clock($schedule['start'] ?? null);
    $end = $clock($schedule['end'] ?? null);
    if (!in_array($day, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], true)
        || !in_array($schedule['timezone'] ?? null, ['Europe/Istanbul', 'Turkey'], true)
        || $start === null || $end === null || $end < $start) {
        return 'incompatible-schedule';
    }

    $table = $db->query("SELECT ENGINE FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'campaings'")->fetchColumn();
    if ($table !== 'InnoDB') {
        return 'unavailable-target';
    }
    if ($db->query('SELECT id FROM campaings ORDER BY id LIMIT 1 FOR UPDATE')->fetchColumn() !== false) {
        return 'existing-campaign';
    }
    $format = static fn (int $minute): string => sprintf('%02d:%02d', intdiv($minute % 1440, 60), $minute % 60);
    $configuration = [
        'settings' => ['selection_mode' => 'normal', 'random_display_count' => 5],
        'normal' => $review['normal'], 'plugin_data' => [], 'skin_data' => [], 'cosmetic_data' => [],
    ];
    $save('campaings', 'gaming-night', [
        'userid' => $editor, 'week' => $day, 'start_date' => $format($start),
        'end_date' => $format($end + 1), 'dataJson' => json_encode($configuration, JSON_THROW_ON_ERROR),
    ]);
    return 'native-campaign';
}

function zonelyLeaderOsImportLiteBans(PDO $db, array $history, callable $save): void
{
    if (!$history) {
        return;
    }
    $addons = json_decode((string)$db->query('SELECT addons FROM settings WHERE id = 1')->fetchColumn(), true);
    if ((int)($addons['punishment_litebans'] ?? 0) !== 1 || (int)($addons['punishment_advancedban'] ?? 0) === 1) {
        return;
    }

    $tables = ['bans' => 'litebans_bans', 'mutes' => 'litebans_mutes', 'warnings' => 'litebans_warnings'];
    $schema = $db->prepare("SELECT c.COLUMN_NAME AS name, c.COLUMN_DEFAULT AS column_default,
            c.IS_NULLABLE AS nullable, c.EXTRA AS extra, c.DATA_TYPE AS type
        FROM information_schema.COLUMNS c JOIN information_schema.TABLES t
          ON t.TABLE_SCHEMA = c.TABLE_SCHEMA AND t.TABLE_NAME = c.TABLE_NAME
        WHERE c.TABLE_SCHEMA = DATABASE() AND c.TABLE_NAME = ? AND t.ENGINE = 'InnoDB'");
    $schema->execute(['zonely_perms_players']);
    $players = array_column($schema->fetchAll(PDO::FETCH_ASSOC), null, 'name');
    if (!isset($players['uuid'], $players['username'])) {
        return;
    }
    $lookup = $db->prepare('SELECT uuid, username FROM zonely_perms_players WHERE username = ? LIMIT 2');
    $values = [
        'uuid' => '', 'ip' => null, 'reason' => '', 'banned_by_uuid' => '', 'banned_by_name' => '',
        'time' => 0, 'until' => 0, 'template' => 255, 'server_scope' => '*', 'server_origin' => 'website',
        'silent' => 1, 'ipban' => 0, 'ipban_wildcard' => 0, 'active' => 0,
    ];
    $now = (int)floor(microtime(true) * 1000);
    foreach ($tables as $kind => $table) {
        if (empty($history[$kind])) {
            continue;
        }
        $columns = $values;
        if ($kind === 'warnings') {
            $columns['warned'] = 1;
        }
        $schema->execute([$table]);
        $target = array_column($schema->fetchAll(PDO::FETCH_ASSOC), null, 'name');
        if (array_diff_key($columns, $target) || ($target['ip']['nullable'] ?? '') !== 'YES'
            || !in_array($target['active']['type'] ?? '', ['bit', 'tinyint'], true)
            || ($target['id']['extra'] ?? '') !== 'auto_increment') {
            continue;
        }
        foreach (array_diff_key($target, $columns, ['id' => true]) as $unused) {
            if ($unused['nullable'] === 'NO' && $unused['column_default'] === null && $unused['extra'] === '') {
                continue 2;
            }
        }
        $bitColumns = array_filter($target, static fn ($column) => $column['type'] === 'bit');
        $check = $db->prepare("SELECT CAST(active AS UNSIGNED) FROM `{$table}` WHERE id = ?");
        $seen = [];
        foreach ($history[$kind] as $entry) {
            $key = $entry['id'] ?? null;
            $player = $entry['player'] ?? null;
            $issued = zonelyLeaderOsPunishmentTime($entry['issuedAt'] ?? null);
            $expires = zonelyLeaderOsPunishmentTime($entry['expiresAt'] ?? null);
            $removed = is_string($entry['removedBy'] ?? null) && trim($entry['removedBy']) !== '';
            $expired = $expires === null ? ($entry['expired'] ?? false) === true : $expires < $now;
            if (!is_int($key) || $key < 1 || isset($seen[$key]) || !is_string($player)
                || !preg_match('~^\.?[A-Za-z0-9_]{1,32}$~D', $player) || $issued === null || $issued <= 0 || $issued >= $now
                || (!$removed && !$expired)) {
                continue;
            }

            $lookup->execute([$player]);
            $matches = $lookup->fetchAll(PDO::FETCH_ASSOC);
            if (count($matches) !== 1 || strcasecmp($matches[0]['username'], $player) !== 0) {
                continue;
            }
            $hex = strtolower(str_replace('-', '', $matches[0]['uuid']));
            if (!preg_match('~^[0-9a-f]{32}$~D', $hex) || $hex === str_repeat('0', 32)) {
                continue;
            }

            $record = $columns;
            $record['uuid'] = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split($hex, 4));
            $record['reason'] = '[LeaderOS geçmişi] ' . mb_substr(strip_tags((string)($entry['reason'] ?? '')), 0, 500);
            $record['banned_by_name'] = mb_substr(strip_tags((string)($entry['staff'] ?? '')), 0, 64);
            $record['time'] = $issued;
            $record['until'] = $expires !== null && $expires >= $issued && $expires < $now ? $expires : $issued;
            $id = $save($table, $key, $record, true, $bitColumns);
            $check->execute([$id]);
            if ((string)$check->fetchColumn() !== '0') {
                throw new RuntimeException('LiteBans geçmiş kaydının pasif durumu doğrulanamadı.');
            }
            $seen[$key] = true;
        }
    }
}

function zonelyMigrationHtml(string $html, array $media, array $files, ?callable $mapLink = null): string
{
    $paths = [];
    foreach ($media as $asset) {
        if (isset($files[$asset['file']])) {
            $paths[$asset['source']] = '/Files/Assets/img/buyuk-goc/' . basename($asset['file']);
            $paths[str_replace('&amp;', '&', $asset['source'])] = $paths[$asset['source']];
        }
    }
    $document = new DOMDocument();
    $document->loadHTML('<?xml encoding="UTF-8"><html><body>' . $html . '</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    $body = $document->getElementsByTagName('body')->item(0);
    $allowed = array_fill_keys(explode(' ', 'a img p br strong b em i u h1 h2 h3 h4 h5 h6 ul ol li blockquote pre code hr div span table thead tbody tr td th'), true);
    $visit = static function (DOMNode $parent) use (&$visit, $allowed, $paths, $mapLink): void {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof DOMText) {
                continue;
            }
            if (!$node instanceof DOMElement || !isset($allowed[$node->tagName])) {
                $parent->removeChild($node);
                continue;
            }
            $href = $node->tagName === 'a' ? zonelyMigrationLink($node->getAttribute('href')) : null;
            $src = $node->tagName === 'img' ? $paths[$node->getAttribute('src')] ?? null : null;
            $alt = $node->getAttribute('alt');
            foreach (iterator_to_array($node->attributes) as $attribute) {
                $node->removeAttributeNode($attribute);
            }
            if ($node->tagName === 'img') {
                if ($src === null) {
                    $parent->removeChild($node);
                    continue;
                }
                $node->setAttribute('src', $src);
                $node->setAttribute('alt', $alt);
            } elseif ($href !== null) {
                $node->setAttribute('href', $mapLink === null ? $href : $mapLink($href));
            }
            $visit($node);
        }
    };
    $visit($body);
    $output = '';
    foreach ($body->childNodes as $node) {
        $output .= $document->saveHTML($node);
    }
    return $output;
}

function zonelyCrafterContentRoutes(array $rows, array $ids, array $sitemap, string $origin): array
{
    $routes = ['/store' => '/shop', '/forum' => '/consultations', '/helpcenter' => '/help'];
    $references = [];
    $direct = [];
    $category = array_column($rows['productcategories'], 'slug', 'sourceId');
    $forum = array_column($rows['consultationssections'], 'slug', 'sourceId');
    foreach (['specialpages', 'broadcasts', 'consultations', 'helptopics', 'helpcenter', 'products', 'productcategories', 'consultationssections'] as $table) {
        foreach ($rows[$table] ?? [] as $row) {
            $source = $row['sourceId'];
            $target = $ids[$table][$source] ?? null;
            if ($target === null) {
                continue;
            }
            $slug = $row['slug'] ?? $row['tag'] ?? '';
            switch ($table) {
                case 'specialpages':
                    if (strpos((string)$source, 'legal:') === 0) {
                        continue 2;
                    }
                    $destination = "/pages/{$target}/{$slug}";
                    $aliases = ["/page/{$slug}"];
                    break;
                case 'broadcasts':
                    $destination = "/broadcast/{$target}/{$slug}";
                    $aliases = ["/post/{$slug}", "/posts/{$slug}"];
                    break;
                case 'consultations':
                    $section = $forum[$row['categorySourceId']] ?? null;
                    if ($section === null) {
                        continue 2;
                    }
                    $destination = "/consultations/{$section}/{$target}/{$slug}";
                    $aliases = ["/forum/topic/{$source}", "/forum/topic/{$source}/{$slug}"];
                    break;
                case 'consultationssections':
                    $destination = "/consultations/categories/{$slug}";
                    $aliases = ["/forum/category/{$source}"];
                    break;
                case 'helptopics':
                    $destination = "/help/category/{$slug}";
                    $aliases = ["/helpcenter/category/{$source}"];
                    break;
                case 'helpcenter':
                    $destination = "/help/issue/{$target}/{$slug}";
                    $aliases = ["/helpcenter/item/{$source}"];
                    break;
                case 'productcategories':
                    $destination = "/shop/{$slug}";
                    $aliases = ["/store/category/{$slug}"];
                    break;
                case 'products':
                    $group = $category[$row['categorySourceId']] ?? null;
                    if ($group === null) {
                        continue 2;
                    }
                    $destination = "/shop/{$group}/{$target}/crafter-urun-{$source}";
                    $aliases = ["/product/{$source}"];
                    break;
            }
            foreach ($aliases as $alias) {
                $direct[$alias][$destination] = true;
            }
            foreach (array_unique([$row['sourceSlug'] ?? $slug, (string)$source]) as $key) {
                if ($key !== '') {
                    $references[$table][$key][$destination] = true;
                }
            }
        }
    }
    foreach ($direct as $alias => $matches) {
        if (count($matches) === 1) {
            $routes[$alias] = key($matches);
        }
    }
    $prefixes = [
        'page' => 'specialpages', 'pages' => 'specialpages',
        'post' => 'broadcasts', 'posts' => 'broadcasts', 'blog' => 'broadcasts', 'news' => 'broadcasts',
        'product' => 'products', 'products' => 'products',
        'category' => 'productcategories', 'categories' => 'productcategories',
    ];
    foreach ($sitemap as $url) {
        if (!is_string($url)) {
            continue;
        }
        $path = zonelyLeaderOsSourcePath($url, $origin);
        if ($path === null || isset($routes[$path])) {
            continue;
        }
        $parts = explode('/', trim($path, '/'));
        $namespace = $parts[0] === 'store' ? ($parts[1] ?? '') : $parts[0];
        $type = $prefixes[$namespace] ?? null;
        $matches = $references[$type][end($parts)] ?? [];
        if ($type !== null && count($parts) > 1 && count($matches) === 1) {
            $routes[$path] = key($matches);
        }
    }
    return $routes;
}

function zonelyMigrationWholeCredit($value): int
{
    if (!is_int($value) && !is_string($value)) {
        throw new RuntimeException('Bakiye tam sayı veya ondalık metin olarak verilmelidir.');
    }
    $text = (string)$value;
    if (!preg_match('/^(?:0|[1-9][0-9]*)(?:\.0{1,2})?$/D', $text) || (float)$text > 4294967295) {
        throw new RuntimeException('Bakiye Zonely tam sayı kredi alanına kayıpsız sığmıyor.');
    }
    return (int)$text;
}

function zonelyMigrationMoney($value): string
{
    if ((!is_string($value) && !is_int($value)) || !preg_match('/^(?:0|[1-9][0-9]{0,14})(?:\.[0-9]{1,8})?$/D', (string)$value)) {
        throw new RuntimeException('Sipariş tutarı geçersiz.');
    }
    return (string)$value;
}

function zonelyMigrationOrderInteger(string $amount): ?int
{
    if (!preg_match('/^\d+(?:\.0+)?$/D', $amount) || (float)$amount > 2147483647) {
        return null;
    }
    return (int)$amount;
}

function zonelyMigrationSourceId($value): int
{
    if (!is_int($value) || $value <= 0) {
        throw new RuntimeException('Özel veri kaydında geçersiz kaynak kimliği.');
    }
    return $value;
}

function zonelyMigrationWrite(PDO $db, array $manifest, string $directory, string $assetRoot, array $authors, int $editor, ?array $history, array $licenseProducts, array $roleGroups, array $tebexProducts = [], array $azuriomProducts = [], array $externalProducts = [], array $externalCustomers = [], ?array &$report = null): array
{
    if (($manifest['mode'] ?? '') !== 'local-staging' || !filter_var($manifest['source'] ?? '', FILTER_VALIDATE_URL)) {
        throw new RuntimeException('Headless manifesti geçersiz.');
    }
    $tebex = ($manifest['provider'] ?? '') === 'tebex';
    $azuriom = ($manifest['provider'] ?? '') === 'azuriom';
    $provider = $manifest['provider'] ?? 'leaderos';
    $namelessStore = $provider === 'namelessmc' && isset($manifest['azuriomReview']['storeWallets']);
    $external = in_array($provider, ['paynow', 'minestorecms', 'craftingstore', 'crafter', 'minexon', 'blysis'], true);
    $minexon = $provider === 'minexon';
    $payNowCustomers = $provider === 'paynow' ? ($manifest['externalHistory']['customers'] ?? []) : [];
    $payNowSubscriptions = $provider === 'paynow' ? ($manifest['externalHistory']['subscriptions'] ?? []) : [];
    $craftingStorePayments = $provider === 'craftingstore' ? ($manifest['externalHistory']['paymentFeed'] ?? null) : null;
    $crafter = $provider === 'crafter';
    $crafterRetry = $crafter && ($manifest['crafterRetry'] ?? false) === true;
    if ($tebex && (!is_int($manifest['tebexStoreId'] ?? null) || $manifest['tebexStoreId'] < 1)) {
        throw new InvalidArgumentException('Tebex mağaza kimliği geçersiz.');
    }
    $identity = $provider === 'leaderos' ? $manifest['source'] : $provider . ':' . $manifest['source'];
    if ($tebex) {
        $identity = 'tebex:' . $manifest['tebexStoreId'];
    }
    if ($provider === 'paynow') {
        $identity = 'paynow:' . $manifest['externalHistory']['storeId'];
    }
    $source = hash('sha256', $identity);
    $historyId = static function ($value) use ($crafter) {
        if ($crafter) {
            if (is_string($value) && preg_match('/^[A-Za-z0-9_-]{1,80}$/D', $value)) {
                return $value;
            }
            throw new RuntimeException('Crafter geçmişindeki kaynak kimliği geçersiz.');
        }
        return zonelyMigrationSourceId($value);
    };
    if ($history !== null && (($history['version'] ?? null) !== 1 || ($history['source'] ?? null) !== $manifest['source'])) {
        throw new RuntimeException('Özel veri paketinin sürümü veya kaynak alanı uyuşmuyor.');
    }
    foreach (['accounts', 'supportCategories', 'supportTickets', 'supportMessages'] as $key) {
        if ($history !== null && (!isset($history[$key]) || !is_array($history[$key]) || array_values($history[$key]) !== $history[$key])) {
            throw new RuntimeException('Özel veri paketinde liste eksik: ' . $key);
        }
    }
    foreach (['orders', 'entitlements', 'roleMemberships', 'creditHistory'] as $key) {
        if (isset($history[$key]) && (!is_array($history[$key]) || array_values($history[$key]) !== $history[$key])) {
            throw new RuntimeException('Özel veri paketinde geçersiz liste: ' . $key);
        }
    }
    $creditHistoryTable = $crafter ? 'zonely_crafter_credit_history'
        : ($azuriom ? 'zonely_azuriom_credit_history'
            : (in_array($provider, ['custom', 'minexon', 'blysis'], true) ? 'zonely_migration_credit_history' : 'zonely_leaderos_credit_history'));
    $creditHistory = $azuriom ? ($manifest['azuriomReview']['creditHistory'] ?? []) : ($tebex ? [] : ($history['creditHistory'] ?? []));
    if (!is_array($creditHistory) || array_values($creditHistory) !== $creditHistory) {
        throw new RuntimeException('Kredi geçmişi listesi geçersiz.');
    }
    $rows = $manifest['rows'];
    $leaderosArchive = $provider === 'leaderos' ? array_filter([
        'review' => $manifest['review'] ?? null,
        'siteAnnouncements' => $manifest['siteAnnouncements'] ?? null,
        'forumThreadFlags' => $manifest['forum']['threadFlags'] ?? null,
        'turnstile' => $manifest['turnstile'] ?? null,
        'publicAuthors' => $manifest['publicAuthors'] ?? null,
        'publicRoles' => $manifest['publicRoles'] ?? null,
    ], static fn ($value) => $value !== null) : [];
    if ($provider === 'leaderos') {
        $leaderosArchive['editorFallbacks'] = [];
    }
    $forumFlags = [];
    $banner = null;
    if ($provider === 'leaderos') {
        foreach ($manifest['forum']['threadFlags'] ?? [] as $flags) {
            $forumFlags[$flags['sourceId']] = [
                'is_pinned' => (int) !empty($flags['isPinned']),
                'is_locked' => (int) !empty($flags['isLocked']),
            ];
        }
        foreach ($manifest['siteAnnouncements'] ?? [] as $announcement) {
            $title = $announcement['title'] ?? '';
            if (is_string($title) && trim(strip_tags($title)) !== '') {
                $banner = $title;
                break;
            }
        }
    }
    $importForumFlags = $provider === 'leaderos' && isset($manifest['forum']['threadFlags']) && !empty($rows['consultations']);
    ZonelySiteInstall::ensureImportColumns($db);
    zonelyMigrationPrepareStorage($db, $history !== null);
    if ($importForumFlags) {
        ZonelySiteInstall::ensureLeaderOsForumColumns($db);
    }
    if ($banner !== null) {
        ZonelySiteInstall::ensureAnnouncementColumns($db);
    }
    if ($leaderosArchive) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_leaderos_public_archive (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($external) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_external_orders (
            source CHAR(64) NOT NULL, source_order_id VARCHAR(80) NOT NULL, userid INT NULL,
            payload LONGTEXT NOT NULL, PRIMARY KEY (source, source_order_id)
        ) ENGINE=InnoDB');
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_external_catalog (
            source CHAR(64) NOT NULL, source_product_id VARCHAR(80) NOT NULL, target_product_id INT NOT NULL,
            payload LONGTEXT NOT NULL, PRIMARY KEY (source, source_product_id)
        ) ENGINE=InnoDB');
    }
    if ($payNowCustomers) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_external_customers (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY, userid INT NULL, payload LONGTEXT NOT NULL,
            KEY (userid)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($payNowSubscriptions) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_migration_external_subscriptions (
            source CHAR(64) NOT NULL, source_subscription_id VARCHAR(80) NOT NULL, userid INT NULL,
            payload LONGTEXT NOT NULL, PRIMARY KEY (source, source_subscription_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($craftingStorePayments !== null) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_craftingstore_payment_feed (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($crafter) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_crafter_catalog_review (
            source CHAR(64) NOT NULL, source_product_id VARCHAR(80) NOT NULL,
            payload LONGTEXT NOT NULL, PRIMARY KEY (source, source_product_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_crafter_public_archive (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    if ($azuriom) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_azuriom_review (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB');
    }
    if ($namelessStore) {
        $db->exec('CREATE TABLE IF NOT EXISTS zonely_nameless_store_history (
            source CHAR(64) NOT NULL PRIMARY KEY, payload LONGTEXT NOT NULL
        ) ENGINE=InnoDB');
    }
    if ($creditHistory || ($crafter && !empty($history['accounts']))) {
        $accountColumn = $crafter ? 'VARCHAR(80)' : 'BIGINT UNSIGNED';
        $eventLength = $crafter ? 96 : 80;
        $db->exec("CREATE TABLE IF NOT EXISTS `{$creditHistoryTable}` (
                source CHAR(64) NOT NULL, event_key VARCHAR({$eventLength}) NOT NULL,
                kind VARCHAR(24) NOT NULL, source_account_id {$accountColumn} NOT NULL,
                userid INT NULL, related_userid INT NULL, occurred_at DATETIME NULL, payload LONGTEXT NOT NULL,
                PRIMARY KEY (source, event_key), KEY (userid, occurred_at)
            ) ENGINE=InnoDB");
    }
    if (!empty($rows['vote_sites'])) {
        ZonelySiteInstall::ensureVoteSites($db);
    }
    $files = [];
    $assets = [];
    $writtenAssets = [];
    foreach ($manifest['mediaFiles'] as $file) {
        if (!preg_match('~^media/([a-f0-9]{64})\.(png|jpg|webp|gif|ico)$~D', $file, $parts)
            || !is_file($directory . '/' . $file) || !hash_equals($parts[1], hash_file('sha256', $directory . '/' . $file))) {
            throw new RuntimeException('Deneme görseli eksik veya doğrulanamadı.');
        }
        $files[$file] = true;
        if (!$crafterRetry) {
            $assets['buyuk-goc/' . basename($file)] = $file;
        }
    }
    $userExists = $db->prepare('SELECT 1 FROM userslist WHERE id = ?');
    $requireUser = static function (int $id) use ($userExists): int {
        $userExists->execute([$id]);
        if (!$userExists->fetchColumn()) {
            throw new RuntimeException('Deneme yazarı hedef kullanıcı tablosunda bulunamadı.');
        }
        return $id;
    };
    $requireUser($editor);
    $author = static function (array $row) use (&$authors, $editor, $requireUser): int {
        $sourceId = $row['authorSourceId'] ?? null;
        if ($sourceId === null) {
            return $editor;
        }
        if (!isset($authors[$sourceId])) {
            throw new RuntimeException('Kaynak yazar için hedef eşlemesi eksik: ' . (int)$sourceId);
        }
        return $requireUser((int)$authors[$sourceId]);
    };
    $find = $db->prepare('SELECT target_id FROM zonely_migration_ids WHERE source = ? AND target_table = ? AND source_key = ?');
    $remember = $db->prepare('INSERT INTO zonely_migration_ids (source, target_table, source_key, target_id) VALUES (?, ?, ?, ?)');
    $recordedAuthors = [];
    $publicAuthor = static function (string $table, array $row) use (
        $provider,
        &$authors,
        &$leaderosArchive,
        &$recordedAuthors,
        $editor,
        $author,
        $find,
        $source,
        $userExists
    ): int {
        $key = $row['authorSourceId'] ?? null;
        if ($provider !== 'leaderos' || $key === null || isset($authors[$key])) {
            return $author($row);
        }
        if (!is_int($key) || $key < 1) {
            throw new RuntimeException('Kaynak içerik yazarı geçersiz.');
        }

        if (!array_key_exists($key, $recordedAuthors)) {
            $find->execute([$source, 'userslist', (string)$key]);
            $target = $find->fetchColumn();
            $find->closeCursor();
            $userExists->execute([$target === false ? 0 : $target]);
            $recordedAuthors[$key] = $userExists->fetchColumn() ? (int)$target : null;
            $userExists->closeCursor();
        }
        if ($recordedAuthors[$key] !== null) {
            return $recordedAuthors[$key];
        }

        $leaderosArchive['editorFallbacks'][] = [
            'table' => $table, 'sourceId' => $row['sourceId'], 'authorSourceId' => $key,
        ];
        return $editor;
    };
    $ids = [];
    $counts = [];
    $reference = static function (string $table, $key) use (&$ids): ?int {
        if ($key === null || $key === 0) {
            return null;
        }
        if (!isset($ids[$table][$key])) {
            throw new RuntimeException("Eksik aktarım ilişkisi: {$table}.");
        }
        return $ids[$table][$key];
    };
    $save = static function (string $table, $key, array $values, bool $keepExisting = false, array $bitColumns = []) use ($db, $source, $find, $remember, &$ids, &$counts): int {
        if (!is_int($key) && !is_string($key) || $key === '' || isset($ids[$table][$key])) {
            throw new RuntimeException("Geçersiz veya tekrarlı kaynak kimliği: {$table}.");
        }
        $find->execute([$source, $table, (string)$key]);
        $id = $find->fetchColumn();
        $fields = array_keys($values);
        $parameters = array_values($values);
        if ($id === false) {
            $columns = implode(', ', array_map(static fn ($field) => "`{$field}`", $fields));
            $placeholders = implode(', ', array_map(static fn ($field) => isset($bitColumns[$field]) ? 'CAST(? AS UNSIGNED)' : '?', $fields));
            $db->prepare("INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})")->execute($parameters);
            $id = (int)$db->lastInsertId();
            $remember->execute([$source, $table, (string)$key, $id]);
        } elseif (!$keepExisting) {
            $assignments = implode(', ', array_map(static fn ($field) => "`{$field}` = ?", $fields));
            $db->prepare("UPDATE `{$table}` SET {$assignments} WHERE id = ?")->execute([...$parameters, $id]);
        }
        $check = $db->prepare("SELECT 1 FROM `{$table}` WHERE id = ?");
        $check->execute([$id]);
        if (!$check->fetchColumn()) {
            throw new RuntimeException("Hedef kayıt doğrulanamadı: {$table}.");
        }
        $ids[$table][$key] = (int)$id;
        $counts[$table] = ($counts[$table] ?? 0) + 1;
        return (int)$id;
    };
    $mediaId = static function (?string $id, ?string $extension, string $subdirectory) use ($files, &$assets): ?string {
        if ($id === null || $id === '') {
            return null;
        }
        $file = "media/{$id}.{$extension}";
        if (!isset($files[$file])) {
            throw new RuntimeException('Görsel referansı manifestte bulunamadı.');
        }
        $targetId = substr($id, 0, 32);
        $targetFile = "{$subdirectory}/{$targetId}.{$extension}";
        if (isset($assets[$targetFile]) && $assets[$targetFile] !== $file) {
            throw new RuntimeException('Zonely görsel kimliği çakışıyor.');
        }
        $assets[$targetFile] = $file;
        return $targetId;
    };
    $image = static function (array $row, string $subdirectory, bool $required = false) use ($mediaId): array {
        return [
            'image_id' => $mediaId($row['image_id'] ?? null, $row['image_type'] ?? null, $subdirectory) ?? ($required ? '' : null),
            'image_type' => $row['image_type'] ?? 'jpg',
        ];
    };
    $body = static fn (array $row, string $field): string => zonelyMigrationHtml($row[$field] ?? '', $row['inlineMedia'] ?? [], $files);
    $tree = static function (array $items, string $key, string $parent, callable $write): void {
        $pending = $items;
        $ready = [];
        while ($pending) {
            $started = count($pending);
            foreach ($pending as $index => $row) {
                $parentKey = $row[$parent] ?? null;
                if ($parentKey !== null && $parentKey !== 0 && !isset($ready[$parentKey])) {
                    continue;
                }
                $write($row);
                $ready[$row[$key]] = true;
                unset($pending[$index]);
            }
            if (count($pending) === $started) {
                throw new RuntimeException('Alt bölümün üst bölümü eksik veya döngü var.');
            }
        }
    };

    $lock = $db->query("SELECT GET_LOCK(CONCAT(DATABASE(), ':headless'), 5)")->fetchColumn();
    if ((int)$lock !== 1) {
        throw new RuntimeException('Hedef veritabanında başka bir aktarım çalışıyor.');
    }
    $db->beginTransaction();
    try {
        if ($crafterRetry) {
            $originalCrafterRows = $rows;
            $pending = $db->prepare('SELECT source_product_id FROM zonely_crafter_catalog_review WHERE source = ? FOR UPDATE');
            $pending->execute([$source]);
            $pendingIds = array_fill_keys($pending->fetchAll(PDO::FETCH_COLUMN), true);
            $saved = $db->prepare("SELECT target_table, source_key, target_id FROM zonely_migration_ids WHERE source = ?");
            $saved->execute([$source]);
            $routeIds = [];
            foreach ($saved as $mapping) {
                $routeIds[$mapping['target_table']][$mapping['source_key']] = (int)$mapping['target_id'];
            }
            $ids['productcategories'] = $routeIds['productcategories'] ?? [];
            $eligible = array_diff_key(array_intersect_key($pendingIds, $externalProducts), $routeIds['products'] ?? []);
            $rows = array_fill_keys(array_keys($rows), []);
            $rows['products'] = array_values(array_filter(
                $originalCrafterRows['products'],
                static fn (array $row): bool => isset($eligible[$row['sourceId']])
            ));
        }
        if ($banner !== null) {
            $db->prepare("UPDATE settings SET announcement = '1', announcement_message = ?
                WHERE id = 1 AND COALESCE(announcement, '0') <> '1' AND COALESCE(TRIM(announcement_message), '') = ''")
                ->execute([$banner]);
        }
        if ($azuriom) {
            $db->prepare('INSERT INTO zonely_azuriom_review VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                ->execute([$source, json_encode(
                    array_diff_key($manifest['azuriomReview'], ['creditHistory' => true]),
                    JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
                )]);
        }
        if ($history !== null) {
            $collision = $db->prepare('SELECT id FROM userslist WHERE nick = ? OR subname = ? OR email = ? LIMIT 1');
            foreach ($history['accounts'] as $account) {
                $key = $historyId($account['id'] ?? null);
                $username = $account['username'] ?? null;
                $email = $account['email'] ?? null;
                if (!is_string($username) || trim($username) !== $username
                    || $username === '' || mb_strlen($username) > 255 || !is_string($email)
                    || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new RuntimeException('Özel pakette geçersiz hesap kaydı var.');
                }
                if (isset($authors[$key])) {
                    throw new RuntimeException('Aynı kaynak hesap için hem yeni kayıt hem mevcut kullanıcı eşlemesi var.');
                }
                if ($crafter) {
                    $sourceCredit = $account['credit'] ?? null;
                    $credit = $sourceCredit !== null && preg_match('/^(?:0|[1-9][0-9]*)(?:\.0+)?$/D', (string)$sourceCredit)
                        && (float)$sourceCredit <= 4294967295 ? (int)$sourceCredit : 0;
                    $creditHistory[] = [
                        'key' => 'balance:' . $key, 'kind' => 'balance-snapshot', 'accountId' => $key,
                        'amount' => $sourceCredit, 'occurredAt' => null,
                    ];
                } else {
                    $credit = zonelyMigrationWholeCredit($account['credit'] ?? '');
                }
                $find->execute([$source, 'userslist', (string)$key]);
                $existing = $find->fetchColumn();
                if ($existing === false) {
                    $collision->execute([$username, $username, $email]);
                    if ($collision->fetchColumn() !== false) {
                        throw new RuntimeException('Kullanıcı adı veya e-posta hedefte zaten var. Mevcut hesap eşlemesi gerekli.');
                    }
                    $importedHash = in_array($provider, ['custom', 'minexon'], true) ? ($account['passwordHash'] ?? '') : '';
                    $password = is_string($importedHash) && preg_match('/^\$(?:2[aby]\$(?:0[4-9]|1[0-2])\$[A-Za-z0-9.\/]{53}|SHA\$[A-Za-z0-9]{1,64}\$[a-f0-9]{64})$/D', $importedHash)
                        ? $importedHash : password_hash(bin2hex(random_bytes(32)), PASSWORD_BCRYPT);
                } else {
                    $requireUser((int)$existing);
                    $password = '';
                }
                $authors[$key] = $save('userslist', $key, [
                    'nick' => $username, 'subname' => $username, 'email' => $email, 'credit' => $credit,
                    'password' => $password, 'created_at' => zonelyMigrationTimestamp($account['createdAt'] ?? null) ?? '1000-01-01 00:00:00',
                ], true);
            }
            if (!empty($history['roleMemberships'])) {
                $groupExists = $db->prepare('SELECT name FROM zonely_perms_groups WHERE name = ? FOR UPDATE');
                $playerForUser = $db->prepare('SELECT uuid FROM zonely_perms_players WHERE userid = ? LIMIT 2 FOR UPDATE');
                $sameGrant = $db->prepare("SELECT id FROM zonely_perms_user_permissions WHERE uuid = ? AND permission = ? AND server = 'global' AND world = 'global' FOR UPDATE");
                foreach ($history['roleMemberships'] as $membership) {
                    $key = zonelyMigrationSourceId($membership['id'] ?? null);
                    $sourceRole = zonelyMigrationSourceId($membership['roleId'] ?? null);
                    $userId = $author(['authorSourceId' => zonelyMigrationSourceId($membership['accountId'] ?? null)]);
                    $group = $roleGroups[$sourceRole] ?? '';
                    if (!is_string($group) || !preg_match('/^[A-Za-z0-9_-]{1,36}$/D', $group)) {
                        throw new RuntimeException('Kaynak rol için açık Zonely rol eşlemesi gerekli.');
                    }
                    $groupExists->execute([$group]);
                    $groups = $groupExists->fetchAll(PDO::FETCH_COLUMN);
                    if (count($groups) !== 1) {
                        throw new RuntimeException('Tekil bir Zonely rolü bulunamadı.');
                    }
                    $group = $groups[0];
                    $playerForUser->execute([$userId]);
                    $players = $playerForUser->fetchAll(PDO::FETCH_COLUMN);
                    if (count($players) !== 1) {
                        throw new RuntimeException('Rol aktarımı için tekil bir Zonely oyuncu bağı gerekli.');
                    }
                    $uuid = $players[0];
                    $permission = 'group.' . $group;
                    $expiry = zonelyMigrationTimestamp($membership['expiresAt'] ?? null);
                    $expiryUnix = $expiry === null ? 0 : strtotime($expiry . ' UTC');
                    if ($expiry !== null && ($expiryUnix === false || $expiryUnix < 1)) {
                        throw new RuntimeException('Rolün bitiş tarihi geçersiz.');
                    }
                    $find->execute([$source, 'zonely_perms_user_permissions', (string)$key]);
                    $existing = $find->fetchColumn();
                    $sameGrant->execute([$uuid, $permission]);
                    $grants = array_map('intval', $sameGrant->fetchAll(PDO::FETCH_COLUMN));
                    if ($existing === false ? $grants !== [] : $grants !== [(int)$existing]) {
                        throw new RuntimeException('Mevcut Zonely rol kaydı otomatik olarak üzerine yazılamaz.');
                    }
                    $save('zonely_perms_user_permissions', $key, [
                        'uuid' => $uuid, 'permission' => $permission, 'value' => 1,
                        'server' => 'global', 'world' => 'global', 'expiry' => $expiryUnix, 'contexts' => '{}',
                    ]);
                }
            }
            foreach ($history['supportCategories'] as $row) {
                $save('supportcategories', $row['id'], ['name' => $row['name'], 'userid' => $editor]);
            }
            foreach ($history['supportTickets'] as $row) {
                if (!isset($authors[$row['accountId']]) || !in_array($row['state'], ['open', 'closed'], true)) {
                    throw new RuntimeException('Destek talebinde yazar veya durum eşlemesi eksik.');
                }
                $save('supports', $row['id'], [
                    'userid' => $author(['authorSourceId' => $row['accountId']]),
                    'categoryID' => $reference('supportcategories', $row['categoryId']),
                    'title' => $row['title'], 'message' => $body($row, 'message'),
                    'statusID' => $row['state'] === 'closed' ? '4' : '1',
                    'created_at' => zonelyMigrationTimestamp($row['createdAt']),
                    'updated_at' => zonelyMigrationTimestamp($row['updatedAt'] ?? $row['createdAt']),
                ]);
            }
            foreach ($history['supportMessages'] as $row) {
                if (!isset($authors[$row['accountId']]) || !in_array($row['side'], ['customer', 'staff'], true)) {
                    throw new RuntimeException('Destek yanıtında yazar veya taraf eşlemesi eksik.');
                }
                $save('supportmsgs', $row['id'], [
                    'userid' => $author(['authorSourceId' => $row['accountId']]),
                    'support_id' => $reference('supports', $row['ticketId']),
                    'message' => $body($row, 'message'),
                    'location' => $row['side'] === 'staff' ? '1' : '2',
                    'created_at' => zonelyMigrationTimestamp($row['createdAt']),
                ]);
            }
        }
        $settings = $rows['settings'];
        if (!$crafterRetry) {
            $db->prepare('UPDATE settings SET team = ?, slogan = ?, `desc` = ?, logo = ?, logoType = ?, favicon = ?, faviconType = ? WHERE id = 1')->execute([
            mb_substr($settings['team'], 0, 255), mb_substr($settings['slogan'], 0, 32), mb_substr($settings['desc'], 0, 155),
            $mediaId($settings['logo'], $settings['logoType'], 'logo'), $settings['logoType'],
            $mediaId($settings['favicon'], $settings['faviconType'], 'favicon'), $settings['faviconType'],
            ]);
        }
        if ($provider === 'leaderos' || ($crafter && !$crafterRetry)) {
            if (is_string($settings['tags'] ?? null) && trim($settings['tags']) !== '') {
                $placeholder = $crafter ? '[{&quot;value&quot;:&quot;zonely e-ticaret&quot;},{&quot;value&quot;:&quot;zonely yazılım&quot;}]' : '';
                $db->prepare("UPDATE settings SET tags = ? WHERE id = 1 AND COALESCE(TRIM(tags), '') IN ('', '0', ?)")
                    ->execute([mb_substr(trim(strip_tags($settings['tags'])), 0, 4096), $placeholder]);
            }
            foreach (['facebook', 'twitter', 'instagram', 'youtube', 'discord', 'whatsapp'] as $field) {
                foreach ($settings['socialLinks'][$field] ?? [] as $url) {
                    if (!is_string($url) || strlen($url) > 255 || !preg_match('~^https://[^\x00-\x20\x7f"<>`\\\\]+$~iD', $url)
                        || strpos($url, "'") !== false || !filter_var($url, FILTER_VALIDATE_URL)) {
                        continue;
                    }
                    $parts = parse_url($url);
                    if (!isset($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
                        continue;
                    }
                    $db->prepare("UPDATE settings SET `{$field}` = ? WHERE id = 1 AND COALESCE(TRIM(`{$field}`), '') IN ('', '0')")
                        ->execute([$url]);
                    break;
                }
            }
        }
        foreach (['productcategories', 'consultationssections'] as $table) {
            $tree($rows[$table], 'sourceId', 'parentSourceId', static function ($row) use ($table, $save, $reference, $image, $editor, $crafter, $body) {
                $save($table, $row['sourceId'], [
                    'name' => $row['name'], 'slug' => $row['slug'],
                    'content' => $crafter && $table === 'consultationssections' ? $body($row, 'content') : ($row['content'] ?? ''),
                    'parentID' => $reference($table, $row['parentSourceId']) ?? 0, 'userid' => $editor,
                ] + ($table === 'productcategories'
                    ? $image($row, 'store/categories', true)
                    : $image($row, 'consultations/sections')));
            });
        }
        $rules = $azuriom || $namelessStore ? array_column($manifest['azuriomReview']['packageRules'], null, 'id') : [];
        $pendingNamelessProducts = [];
        if ($external) {
            $externalRules = array_column($manifest['externalHistory']['productRules'], null, 'sourceId');
            $catalogArchive = $db->prepare('INSERT INTO zonely_migration_external_catalog VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE target_product_id = VALUES(target_product_id), payload = VALUES(payload)');
            if ($provider === 'blysis') {
                foreach ($externalRules as $key => $record) {
                    $catalogArchive->execute([$source, zonelyMigrationSourceId($key), 0,
                        json_encode($record, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
                }
            }
        }
        $pendingCrafterProducts = 0;
        if ($crafter) {
            $reviewProduct = $db->prepare('INSERT INTO zonely_crafter_catalog_review VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE payload = VALUES(payload)');
            $removeReviewProduct = $db->prepare('DELETE FROM zonely_crafter_catalog_review WHERE source = ? AND source_product_id = ?');
        }
        foreach ($rows['products'] as $row) {
            if ($namelessStore) {
                $rule = $rules[$row['sourceId']] ?? [];
                $requiresReview = !empty($rule['restricted']) || !empty($rule['commands']) || ($rule['paymentType'] ?? null) !== 1;
                if (!isset($externalProducts[$row['sourceId']]) && !$requiresReview && is_int($rule['targetCredits'] ?? null)) {
                    $externalProducts[$row['sourceId']] = ['credits' => $rule['targetCredits'], 'servers' => []];
                }
                if (!isset($externalProducts[$row['sourceId']]) || ($requiresReview
                    && ($externalProducts[$row['sourceId']]['confirmedUnsupportedRules'] ?? false) !== true)) {
                    $pendingNamelessProducts[] = $row;
                    continue;
                }
            }
            if ($crafter && !isset($externalProducts[$row['sourceId']])) {
                $reviewProduct->execute([$source, $row['sourceId'], json_encode([
                    'product' => $row, 'rules' => $externalRules[$row['sourceId']] ?? [],
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
                $pendingCrafterProducts++;
                continue;
            }
            $productImage = $image($row, 'store/products');
            $product = [
                'categoryID' => $reference('productcategories', $row['categorySourceId']), 'name' => $row['name'],
                'developerID' => $editor,
                'slug' => $provider . '-urun-' . $row['sourceId'],
                'details' => $body($row, 'details'), 'price' => $row['price'],
                'discountedPrice' => $row['discountedPrice'] ?? 0, 'duration' => $row['duration'], 'stock' => $row['stock'],
                'stock_type' => $row['stock'] < 0 ? 'unlimited' : 'limited',
                'grant_role_ids' => '[]',
            ] + $productImage;
            if ($azuriom && !isset($azuriomProducts[$row['sourceId']])) {
                $rule = $rules[$row['sourceId']] ?? [];
                $rawCommands = $rule['commands'] ?? null;
                if (($rule['sourceUsesSiteMoney'] ?? false) !== true || (float)(int)$row['price'] !== (float)$row['price']
                    || ($rawCommands !== null && $rawCommands !== '' && $rawCommands !== '[]' && $rawCommands !== [])
                    || !empty($rule['roleId']) || !in_array($rule['requiredRoles'] ?? null, [null, '', '[]', []], true)) {
                    throw new InvalidArgumentException('Azuriom ürünü için kredi, komut veya rol eşlemesi gerekli: ' . $row['sourceId']);
                }
            } elseif ($tebex || $azuriom || $external || $namelessStore) {
                $configuration = ($external || $namelessStore ? $externalProducts : ($azuriom ? $azuriomProducts : $tebexProducts))[$row['sourceId']] ?? [];
                if ($azuriom && (!empty($rules[$row['sourceId']]['roleId'])
                    || !in_array($rules[$row['sourceId']]['requiredRoles'] ?? null, [null, '', '[]', []], true))
                    && ($configuration['confirmedUnsupportedRules'] ?? false) !== true) {
                    throw new InvalidArgumentException('Azuriom ürününün rol koşulları açıkça onaylanmalı: ' . $row['sourceId']);
                }
                $price = $configuration['credits'] ?? null;
                if (!is_int($price) || $price < 1 || $price > 4294967295 || !is_array($configuration['servers'] ?? null)) {
                    throw new InvalidArgumentException('Ürün için Zonely kredi fiyatı ve teslimat eşlemesi gerekli: ' . $row['sourceId']);
                }
                $servers = [];
                $serverOwner = $crafter ? ($configuration['serverOwner'] ?? null) : null;
                $targets = $db->prepare($serverOwner === null
                    ? 'SELECT 1 FROM plugin_servers WHERE id = ?'
                    : 'SELECT 1 FROM plugin_servers WHERE id = ? AND userid = ? FOR UPDATE');
                foreach ($configuration['servers'] as $serverId => $commands) {
                    if (!is_int($serverId) || $serverId < 1 || !is_array($commands) || !$commands) {
                        throw new InvalidArgumentException('Ürün komut sunucusu eşlemesi geçersiz.');
                    }
                    $targets->execute($serverOwner === null ? [$serverId] : [$serverId, $serverOwner]);
                    if (!$targets->fetchColumn()) {
                        throw new InvalidArgumentException('Ürün komutu için hedef Zonely sunucusu bulunamadı.');
                    }
                    $delivery = [];
                    foreach ($commands as $command) {
                        if (!is_string($command) || trim($command) === '' || strlen($command) > 500
                            || preg_match('/[\x00-\x1f\x7f]/', $command)) {
                            throw new InvalidArgumentException('Ürün teslimat komutu geçersiz.');
                        }
                        $command = str_replace('{username}', '%player%', trim($command));
                        if (preg_match('/\{[^}]+\}/', $command)) {
                            throw new InvalidArgumentException('Ürün teslimat komutunda eşlenmemiş değişken var.');
                        }
                        $delivery[] = ['cmd' => $command];
                    }
                    $servers[] = ['server_id' => $serverId, 'order' => count($servers), 'commands' => $delivery];
                }
                $product['price'] = $price;
                $product['productType'] = 'minecraft';
                $product['plugin_data'] = json_encode([[
                    'order' => 0, 'name' => $product['name'], 'price' => $price, 'details' => $product['details'],
                    'stock_type' => $crafter ? $product['stock_type'] : 'unlimited', 'stock' => $crafter ? $product['stock'] : -1,
                    'sale_duration' => 0, 'discount_type' => 'none',
                    'image' => $product['image_id'] === null ? null : '/Files/Assets/img/store/products/' . $product['image_id'] . '.' . $product['image_type'],
                    'servers' => $servers,
                ]], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            }
            $productId = $save('products', $row['sourceId'], $product);
            if ($crafter) {
                foreach ($row['gallery'] ?? [] as $galleryImage) {
                    $type = $galleryImage['image_type'];
                    $filename = $mediaId($galleryImage['image_id'], $type, 'slider') . '.' . $type;
                    $save('image', $row['sourceId'] . ':' . $galleryImage['image_id'], [
                        'productid' => $productId, 'imageName' => $filename, 'image_type' => $type,
                    ], true);
                }
                $removeReviewProduct->execute([$source, $row['sourceId']]);
            }
            if ($external) {
                $catalogArchive->execute([$source, $row['sourceId'], $productId,
                    json_encode($externalRules[$row['sourceId']] ?? [], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
            }
        }
        if ($namelessStore) {
            $review = $manifest['azuriomReview'];
            $review['pendingProducts'] = $pendingNamelessProducts;
            foreach ($review['storeWallets'] as &$wallet) {
                $wallet['userid'] = $authors[$wallet['accountId'] ?? 0] ?? null;
            }
            unset($wallet);
            foreach (['archivedPayments', 'storeCreditTransactions', 'storeOrders'] as $collection) {
                $review[$collection] ??= [];
                foreach ($review[$collection] as &$record) {
                    $record['userid'] = $authors[$record['accountId'] ?? 0] ?? null;
                }
                unset($record);
            }
            $payload = json_encode($review, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $db->prepare('INSERT INTO zonely_nameless_store_history VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                ->execute([$source, $payload]);
            $stored = $db->prepare('SELECT payload FROM zonely_nameless_store_history WHERE source = ?');
            $stored->execute([$source]);
            if ($stored->fetchColumn() !== $payload) {
                throw new RuntimeException('Nameless Store geçmişi doğrulanamadı.');
            }
            $counts['zonely_nameless_store_history'] = count($review['archivedPayments']) + count($review['storeCreditTransactions']) + count($review['storeOrders']);
        }
        if ($external && !$crafterRetry) {
            if ($craftingStorePayments !== null) {
                $payload = json_encode($craftingStorePayments, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
                $db->prepare('INSERT INTO zonely_craftingstore_payment_feed VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                    ->execute([$source, $payload]);
                $read = $db->prepare('SELECT payload FROM zonely_craftingstore_payment_feed WHERE source = ?');
                $read->execute([$source]);
                if ($read->fetchColumn() !== $payload) {
                    throw new RuntimeException('CraftingStore ödeme akışı doğrulanamadı.');
                }
                $counts['zonely_craftingstore_payment_feed'] = count($craftingStorePayments);
            }
            $previousCustomer = $payNowCustomers
                ? $db->prepare('SELECT userid FROM zonely_migration_external_customers WHERE id = ?') : null;
            foreach ($payNowCustomers as $customer) {
                $customerId = $customer['id'];
                $targetUser = isset($externalCustomers[$customerId]) ? $requireUser((int)$externalCustomers[$customerId]) : null;
                if ($targetUser === null) {
                    $find->execute([$source, 'zonely_migration_external_customers', $customerId]);
                    $previousId = $find->fetchColumn();
                    if ($previousId !== false) {
                        $previousCustomer->execute([$previousId]);
                        $previousUser = $previousCustomer->fetchColumn();
                        if ($previousUser) {
                            $targetUser = $requireUser((int)$previousUser);
                        }
                    }
                }
                $save('zonely_migration_external_customers', $customerId, [
                    'userid' => $targetUser, 'payload' => json_encode($customer, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                ]);
                if ($targetUser !== null) {
                    $externalCustomers[$customerId] = $targetUser;
                }
            }
            $orderArchive = $db->prepare('INSERT INTO zonely_migration_external_orders VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE userid = COALESCE(VALUES(userid), userid), payload = VALUES(payload)');
            foreach ($manifest['externalHistory']['orders'] as $order) {
                $customer = $order['customerId'] ?? '';
                $mappedUser = $externalCustomers[$customer] ?? (($minexon || $crafter) ? ($authors[$customer] ?? null) : null);
                $userId = $mappedUser === null ? null : $requireUser((int)$mappedUser);
                foreach ($order['items'] as &$item) {
                    $item['zonelyProductId'] = isset($item['productId']) ? ($ids['products'][$item['productId']] ?? null) : null;
                }
                unset($item);
                $orderArchive->execute([$source, $order['id'], $userId, json_encode($order, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
                $counts['zonely_migration_external_orders'] = ($counts['zonely_migration_external_orders'] ?? 0) + 1;
            }
            if ($payNowSubscriptions) {
                $archiveSubscription = $db->prepare('INSERT INTO zonely_migration_external_subscriptions VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE userid = COALESCE(VALUES(userid), userid), payload = VALUES(payload)');
                $readSubscription = $db->prepare('SELECT payload FROM zonely_migration_external_subscriptions WHERE source = ? AND source_subscription_id = ?');
                foreach ($payNowSubscriptions as $subscription) {
                    $customer = $subscription['customerId'];
                    $user = isset($externalCustomers[$customer]) ? $requireUser((int)$externalCustomers[$customer]) : null;
                    foreach ($subscription['items'] as &$item) {
                        $item['zonelyProductId'] = $ids['products'][$item['productId']] ?? null;
                    }
                    unset($item);
                    $payload = json_encode($subscription, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
                    $archiveSubscription->execute([$source, $subscription['id'], $user, $payload]);
                    $readSubscription->execute([$source, $subscription['id']]);
                    if ($readSubscription->fetchColumn() !== $payload) {
                        throw new RuntimeException('PayNow abonelik kaydı doğrulanamadı.');
                    }
                }
                $counts['zonely_migration_external_subscriptions'] = count($payNowSubscriptions);
            }
        }
        if (!empty($history['orders'])) {
            $defaultCurrency = $db->query('SELECT code FROM currencies WHERE is_default = 1 AND is_active = 1 ORDER BY id LIMIT 1')->fetchColumn();
            $replaceItems = $db->prepare('DELETE FROM orderproducts WHERE orderID = ?');
            $insertItem = $db->prepare('INSERT INTO orderproducts (orderID, productid, quantity) VALUES (?, ?, ?)');
            foreach ($history['orders'] as $order) {
                $key = $historyId($order['id'] ?? null);
                $accountId = $historyId($order['accountId'] ?? null);
                $userId = $author(['authorSourceId' => $accountId]);
                $state = $order['state'] ?? '';
                $currency = $order['currency'] ?? '';
                $created = zonelyMigrationTimestamp($order['createdAt'] ?? null);
                if (!in_array($state, ['completed', 'pending', 'failed', 'cancelled', 'refunded'], true)
                    || !is_string($currency) || !preg_match('/^[A-Z]{3}$/D', $currency) || $created === null
                    || !isset($order['items']) || !is_array($order['items']) || !$order['items']) {
                    throw new RuntimeException('Sipariş durumu, para birimi, tarihi veya kalemleri geçersiz.');
                }
                $amounts = [];
                foreach (['total', 'discount', 'subtotal'] as $field) {
                    $amounts[$field] = $crafter && $field !== 'total' && !isset($order[$field])
                        ? null : zonelyMigrationMoney($order[$field] ?? null);
                }
                $items = [];
                $quantities = [];
                $skippedProduct = false;
                foreach ($order['items'] as $line) {
                    $sourceProduct = $historyId($line['productId'] ?? null);
                    $quantity = zonelyMigrationSourceId($line['quantity'] ?? null);
                    $items[] = ['productId' => $sourceProduct, 'quantity' => $quantity, 'unitPrice' => zonelyMigrationMoney($line['unitPrice'] ?? null)];
                    if (is_string($line['name'] ?? null) && trim($line['name']) !== '') {
                        $items[count($items) - 1]['name'] = mb_substr(trim($line['name']), 0, 255);
                    }
                    $targetProduct = $ids['products'][$sourceProduct] ?? null;
                    if ($targetProduct === null) {
                        $skippedProduct = true;
                        continue;
                    }
                    $quantities[$targetProduct] = ($quantities[$targetProduct] ?? 0) + $quantity;
                    if ($quantities[$targetProduct] > 2147483647) {
                        throw new RuntimeException('Sipariş ürün adedi hedefe sığmıyor.');
                    }
                }
                $coupon = $order['coupon'] ?? null;
                if ($coupon !== null && (!is_string($coupon) || mb_strlen($coupon) > 255)) {
                    throw new RuntimeException('Sipariş kuponu geçersiz.');
                }
                $nativeAmounts = array_map(static fn ($amount) => $amount === null ? null : zonelyMigrationOrderInteger($amount), $amounts);
                $disposition = 'imported';
                if ($state !== 'completed') {
                    $disposition = 'historical-status';
                } elseif ($currency !== $defaultCurrency) {
                    $disposition = 'currency-mismatch';
                } elseif ($skippedProduct) {
                    $disposition = 'unmapped-product';
                } elseif (in_array(null, $nativeAmounts, true)) {
                    $disposition = 'amount-not-representable';
                }
                $native = $disposition === 'imported';
                $find->execute([$source, 'orders', (string)$key]);
                $previousOrderId = $find->fetchColumn();
                if (!$native && $previousOrderId !== false) {
                    throw new RuntimeException('Daha önce işlenmiş sipariş artık yerel sipariş modeline uymuyor.');
                }
                $orderId = null;
                if ($native) {
                    $orderId = $save('orders', $key, [
                        'userid' => $userId, 'coupon' => $coupon, 'created_at' => $created,
                    ] + $nativeAmounts);
                    $replaceItems->execute([$orderId]);
                    foreach ($quantities as $productId => $quantity) {
                        $insertItem->execute([$orderId, $productId, $quantity]);
                    }
                }
                $save('zonely_migration_order_history', $key, [
                    'userid' => $userId, 'order_id' => $orderId, 'state' => $state, 'currency' => $currency, 'disposition' => $disposition,
                    'payload' => json_encode($amounts + ['coupon' => $coupon, 'items' => $items], JSON_THROW_ON_ERROR),
                    'created_at' => $created,
                ]);
            }
        }
        if ($creditHistory) {
            $archive = $db->prepare("INSERT INTO `{$creditHistoryTable}`
                (source, event_key, kind, source_account_id, userid, related_userid, occurred_at, payload)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE kind=VALUES(kind),
                userid=VALUES(userid), related_userid=VALUES(related_userid), occurred_at=VALUES(occurred_at), payload=VALUES(payload)");
            $check = $db->prepare("SELECT 1 FROM `{$creditHistoryTable}` WHERE source = ? AND event_key = ?");
            $seen = [];
            $validKey = $crafter ? '/^(?:top-up|balance):[A-Za-z0-9_-]{1,80}$/D' : '/^[a-z-]+:[1-9][0-9]*$/D';
            foreach ($creditHistory as $event) {
                $key = $event['key'] ?? ($crafter ? 'top-up:' . $historyId($event['id'] ?? null) : '');
                $kind = $event['kind'] ?? ($crafter ? 'credit-top-up' : '');
                $balanceSnapshot = ($crafter || $minexon || $provider === 'blysis') && $kind === 'balance-snapshot';
                if (!is_array($event) || !is_string($key) || strlen($key) > ($crafter ? 96 : 80) || !preg_match($validKey, $key) || isset($seen[$key])
                    || (!$balanceSnapshot && !in_array($kind, ['payment', 'credit-spend', 'credit-top-up', 'transfer-out', 'transfer-in', 'manual-adjustment'], true))) {
                    throw new RuntimeException('Kredi hareketi geçersiz veya tekrarlı.');
                }
                if (!$azuriom) {
                    $event = array_intersect_key($event + ['key' => $key, 'kind' => $kind], array_flip(['key', 'kind', 'accountId', 'otherAccountId',
                        'orderSourceId', 'state', 'amount', 'currency', 'transactionId', 'gateway', 'occurredAt',
                        'previousBalance', 'newBalance', 'items']));
                    foreach (['amount', 'previousBalance', 'newBalance'] as $field) {
                        if (isset($event[$field]) && (!is_int($event[$field]) && !is_string($event[$field])
                            || !preg_match('/^-?[0-9]{1,15}(?:\.[0-9]{1,8})?$/D', (string)$event[$field]))) {
                            throw new RuntimeException('Kredi geçmişi tutarı geçersiz: ' . $field);
                        }
                    }
                    if ((!$balanceSnapshot && (!is_string($event['occurredAt'] ?? null) || !preg_match('/^\d{4}-\d{2}-\d{2}T.*(?:Z|[+-]\d{2}:\d{2})$/D', $event['occurredAt'])))
                        || (isset($event['currency']) && (!is_string($event['currency']) || !preg_match('/^[A-Z]{3}$/D', $event['currency'])))
                        || (isset($event['items']) && (!is_array($event['items']) || array_values($event['items']) !== $event['items']))) {
                        throw new RuntimeException('Kredi geçmişi tarihi, para birimi veya kalemi geçersiz.');
                    }
                    foreach (['state', 'transactionId', 'gateway'] as $field) {
                        if (isset($event[$field]) && (!is_string($event[$field]) || strlen($event[$field]) > 255)) {
                            throw new RuntimeException('Kredi geçmişi işlem alanı geçersiz: ' . $field);
                        }
                    }
                }
                $seen[$key] = true;
                $account = $historyId($event['accountId'] ?? null);
                $target = isset($authors[$account]) ? $requireUser((int)$authors[$account]) : null;
                $other = isset($event['otherAccountId']) ? zonelyMigrationSourceId($event['otherAccountId']) : null;
                $related = $other !== null && isset($authors[$other]) ? $requireUser((int)$authors[$other]) : null;
                $sourceOrder = $azuriom ? ($event['id'] ?? 0) : (isset($event['orderSourceId']) ? zonelyMigrationSourceId($event['orderSourceId']) : 0);
                $event['orderId'] = $ids['orders'][$sourceOrder] ?? null;
                foreach ($event['items'] ?? [] as $index => $item) {
                    if (!$azuriom) {
                        if (!is_array($item) || !in_array($item['kind'] ?? null, ['package', 'offer', 'other'], true)) {
                            throw new RuntimeException('Kredi geçmişi ürün kalemi geçersiz.');
                        }
                        if (isset($item['sourceId'])) {
                            zonelyMigrationSourceId($item['sourceId']);
                        }
                        if (isset($item['quantity'])) {
                            zonelyMigrationSourceId($item['quantity']);
                        }
                        if (isset($item['price'])) {
                            zonelyMigrationMoney($item['price']);
                        }
                        if (isset($item['name']) && (!is_string($item['name']) || strlen($item['name']) > 255)) {
                            throw new RuntimeException('Kredi geçmişi ürün adı geçersiz.');
                        }
                        $event['items'][$index] = array_intersect_key($item, array_flip(['kind', 'sourceId', 'name', 'quantity', 'price']));
                    }
                    $event['items'][$index]['zonelyProductId'] = ($item['kind'] ?? '') === 'package'
                        ? ($ids['products'][$item['sourceId'] ?? 0] ?? null) : null;
                }
                $archive->execute([$source, $key, $kind, $account, $target, $related,
                    zonelyMigrationTimestamp($event['occurredAt'] ?? null), json_encode($event, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
                $check->execute([$source, $key]);
                if (!$check->fetchColumn()) {
                    throw new RuntimeException('Kredi hareketi doğrulanamadı.');
                }
            }
            $counts[$creditHistoryTable] = count($seen);
        }
        $entitlements = $history['entitlements'] ?? [];
        if ($entitlements) {
            if ($licenseProducts) {
                $hasProvider = $db->query("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()
                    AND TABLE_NAME = 'products' AND COLUMN_NAME = 'provider_id'")->fetchColumn();
                $licenseProduct = $db->prepare('SELECT id FROM products WHERE id = ? AND productType = ? AND gametype IS NULL'
                    . ($hasProvider ? ' AND COALESCE(provider_id, 0) = 0' : ''));
            }
            $aidatEnabled = (int)$db->query('SELECT aidatStatus FROM settings WHERE id = 1')->fetchColumn() === 1;
            $utcNow = $db->query('SELECT UTC_TIMESTAMP()')->fetchColumn();
            $mappedLicense = $db->prepare('SELECT userid, productid, suspendStatus FROM licenses WHERE id = ?');
            $activePair = [];
        }
        foreach ($entitlements as $right) {
            $key = zonelyMigrationSourceId($right['id'] ?? null);
            $accountId = zonelyMigrationSourceId($right['accountId'] ?? null);
            $sourceProductId = zonelyMigrationSourceId($right['productId'] ?? null);
            $started = zonelyMigrationTimestamp($right['startsAt'] ?? null);
            $expires = zonelyMigrationTimestamp($right['expiresAt'] ?? null);
            $state = $right['state'] ?? '';
            if (!in_array($state, ['active', 'expired', 'revoked', 'pending', 'used', 'redeemed', 'consumed'], true) || $started === null
                || ($expires !== null && $expires < $started) || ($state === 'expired' && $expires === null)) {
                throw new RuntimeException('Satın alma hakkının durumu veya süresi geçersiz.');
            }
            $userId = $author(['authorSourceId' => $accountId]);
            $productId = $ids['products'][$sourceProductId] ?? null;
            $target = $licenseProducts[$sourceProductId] ?? null;
            if ($target !== null) {
                $target = zonelyMigrationSourceId($target);
                $licenseProduct->execute([$target, 'software']);
                if (!$licenseProduct->fetchColumn()) {
                    throw new RuntimeException('Lisans eşlemesi geçerli bir sağlayıcısız Zonely yazılım ürününü göstermiyor.');
                }
                $productId = $target;
            }
            $find->execute([$source, 'licenses', (string)$key]);
            $priorLicenseId = $find->fetchColumn();
            $grant = $target !== null && $state === 'active' && $expires === null && $started <= $utcNow && !$aidatEnabled;
            $licenseId = null;
            $disposition = 'history-only';
            if ($priorLicenseId !== false) {
                $mappedLicense->execute([$priorLicenseId]);
                $prior = $mappedLicense->fetch(PDO::FETCH_ASSOC);
                if (!$prior || (int)$prior['userid'] !== $userId || ($target !== null && (int)$prior['productid'] !== $target)) {
                    throw new RuntimeException('Aktarılan lisansın mevcut sahibi veya ürünü eşleşmiyor.');
                }
                $licenseId = (int)$priorLicenseId;
                $productId = (int)$prior['productid'];
            }
            if ($grant) {
                $disposition = $licenseId !== null && (int)$prior['suspendStatus'] !== 0 ? 'target-suspended' : 'native-license';
                $pair = $userId . ':' . $productId;
                if (isset($activePair[$pair])) {
                    throw new RuntimeException('Aynı hesap ve ürün için birden fazla aktif lisans hakkı var.');
                }
                $activePair[$pair] = true;
                if ($licenseId === null) {
                    $existingLicense = $db->prepare('SELECT 1 FROM licenses WHERE userid = ? AND productid = ? AND suspendStatus = 0 LIMIT 1');
                    $existingLicense->execute([$userId, $productId]);
                    if ($existingLicense->fetchColumn()) {
                        throw new RuntimeException('Hedef hesap için mevcut aktif lisans var. Lisanslar otomatik birleştirilemez.');
                    }
                    $productLicenseId = $save('productlicenses', $key, [
                        'userid' => $userId, 'productid' => $productId, 'status' => '0', 'created_at' => $started,
                    ]);
                    $licenseId = $save('licenses', $key, [
                        'userid' => $userId, 'productid' => $productId, 'productlicenses_id' => $productLicenseId,
                        'licenseIP' => null, 'domainAdress' => null, 'suspendStatus' => 0, 'created_at' => $started,
                    ]);
                }
            } elseif ($licenseId !== null) {
                $db->prepare('UPDATE licenses SET suspendStatus = 1 WHERE id = ?')->execute([$licenseId]);
                $disposition = 'target-suspended';
            }
            $save('zonely_migration_entitlement_history', $key, [
                'userid' => $userId, 'source_product_id' => $sourceProductId, 'product_id' => $productId, 'license_id' => $licenseId,
                'state' => $state, 'disposition' => $disposition, 'starts_at' => $started, 'expires_at' => $expires,
            ]);
        }
        foreach (['broadcastscategories', 'suggestionscategories'] as $table) {
            foreach ($rows[$table] as $row) {
                $save($table, $row['sourceId'], ['name' => $row['name'], 'slug' => $row['slug'], 'userid' => $editor]);
            }
        }
        foreach ($rows['helptopics'] ?? [] as $row) {
            $save('helptopics', $row['sourceId'], [
                'name' => $row['name'], 'slug' => $row['slug'], 'description' => strip_tags($row['description']),
                'color' => '#6c757d',
            ] + $image($row, 'help', true));
        }
        foreach ($rows['helpcenter'] ?? [] as $row) {
            $values = [
                'userid' => $editor, 'issue' => $reference('helptopics', $row['topicSourceId']),
                'title' => $row['title'], 'slug' => $row['slug'], 'content' => $body($row, 'content'),
                'views' => $row['views'], 'likes' => $row['likes'], 'dislikes' => $row['dislikes'],
            ];
            foreach (['created_at', 'updated_at'] as $column) {
                if (isset($row[$column])) {
                    $values[$column] = zonelyMigrationTimestamp($row[$column]);
                }
            }
            $save('helpcenter', $row['sourceId'], $values);
        }
        foreach ($rows['vote_sites'] ?? [] as $row) {
            $link = zonelyMigrationLink($row['url_template']);
            if ($link !== null) {
                $save('vote_sites', $row['sourceId'], ['name' => $row['name'], 'url_template' => $link, 'is_enabled' => 0], $crafter);
            }
        }
        foreach ($rows['games'] ?? [] as $row) {
            $values = [
                'userid' => $editor, 'name' => $row['name'], 'content' => $body($row, 'content'),
                'image' => $mediaId($row['image_id'], $row['image_type'], 'games'),
                'image_type' => $row['image_type'],
            ];
            if (isset($row['created_at'])) {
                $values['created_at'] = substr(zonelyMigrationTimestamp($row['created_at']), 0, 10);
            }
            $save('games', $row['sourceId'], $values);
        }
        $origin = rtrim($manifest['source'], '/');
        $routes = [];
        $categorySlugs = [];
        if ($provider === 'leaderos') {
            $routes = [
                '/' => '/', '/store' => '/shop', '/blog' => '/broadcasts', '/forum' => '/consultations',
                '/help' => '/help', '/suggestions' => '/suggestions', '/vote' => '/vote',
            ];
            foreach (['productcategories', 'consultationssections', 'suggestionscategories'] as $table) {
                $categorySlugs[$table] = array_column($rows[$table], 'slug', 'sourceId');
            }
            foreach ($categorySlugs['productcategories'] as $slug) {
                $routes['/store/' . $slug] = '/shop/' . $slug;
            }
            foreach ($categorySlugs['consultationssections'] as $id => $slug) {
                $routes["/forum/categories/{$id}/{$slug}"] = '/consultations/categories/' . $slug;
            }
            foreach ($categorySlugs['suggestionscategories'] as $slug) {
                $routes['/suggestions/categories/' . $slug] = '/suggestions/categories/' . $slug;
            }
            foreach ($rows['broadcastscategories'] as $row) {
                if (is_int($row['sourceId'])) {
                    $routes['/blog/categories/' . $row['slug']] = '/category/' . $row['slug'];
                }
            }
            foreach ($rows['broadcaststags'] ?? [] as $row) {
                if (is_int($row['broadcastSourceId'])) {
                    $routes['/blog/tags/' . $row['slug']] = '/tag/' . $row['slug'];
                }
            }
            foreach ($rows['products'] as $row) {
                $slug = $categorySlugs['productcategories'][$row['categorySourceId']] ?? null;
                if ($slug !== null) {
                    $id = $row['sourceId'];
                    $routes['/store/products/' . $id] = '/shop/' . $slug . '/' . $ids['products'][$id] . '/leaderos-urun-' . $id;
                }
            }
            foreach ($rows['helptopics'] ?? [] as $row) {
                $routes['/help/topics/' . $row['sourceId']] = '/help/category/' . $row['slug'];
            }
            foreach ($rows['helpcenter'] ?? [] as $row) {
                $id = $row['sourceId'];
                $slug = $row['slug'];
                $routes["/help/articles/{$id}/{$slug}"] = '/help/issue/' . $ids['helpcenter'][$id] . '/' . $slug;
            }
        }
        $announcementLinks = [];
        foreach (['specialpages', 'broadcasts', 'suggestions', 'consultations'] as $table) {
            foreach ($rows[$table] as $row) {
                $values = ['userid' => $publicAuthor($table, $row), 'content' => $body($row, 'content')];
                $created = zonelyMigrationTimestamp($row['created_at'] ?? null);
                if ($created !== null) {
                    $values['created_at'] = $created;
                }
                switch ($table) {
                    case 'specialpages':
                        $values += ['name' => $row['name'], 'tag' => $row['tag']];
                        $link = zonelyMigrationLink($row['downloadUrl'] ?? null);
                        if ($link !== null) {
                            $values['content'] .= '<p><a href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '">İndir</a></p>';
                        }
                        break;
                    case 'broadcasts':
                        $values += [
                            'title' => $row['title'], 'slug' => $row['slug'], 'views' => $row['views'],
                            'category' => $reference('broadcastscategories', $row['categorySourceId']),
                        ] + $image($row, 'broadcasts', true);
                        if ($provider === 'leaderos' && isset($row['announcementLink'])) {
                            $announcementLinks[$row['sourceId']] = [$row['announcementLink'], $values['content']];
                        }
                        break;
                    case 'suggestions':
                        $values += [
                            'name' => $row['name'], 'slug' => $row['slug'], 'views' => $row['views'],
                            'categoryid' => $reference('suggestionscategories', $row['categorySourceId']),
                            'likes' => $row['likes'], 'dislikes' => $row['dislikes'],
                        ];
                        break;
                    case 'consultations':
                        $values += [
                            'name' => $row['name'], 'slug' => $row['slug'], 'views' => $row['views'],
                            'categoryid' => $reference('consultationssections', $row['categorySourceId']),
                        ];
                        if ($importForumFlags) {
                            $values += $forumFlags[$row['sourceId']] ?? ['is_pinned' => 0, 'is_locked' => 0];
                        }
                        break;
                }
                if ($table !== 'specialpages' && isset($row['updated_at'])) {
                    $values['updated_at'] = zonelyMigrationTimestamp($row['updated_at']);
                }
                $targetId = $save($table, $row['sourceId'], $values);
                if ($provider !== 'leaderos') {
                    continue;
                }
                $key = $row['sourceId'];
                switch ($table) {
                    case 'specialpages':
                        if (is_int($key)) {
                            $tag = $row['tag'];
                            $target = "/pages/{$targetId}/{$tag}";
                            $routes['/pages/' . $tag] = $target;
                            $routes['/' . $tag] = $routes['/' . $tag] ?? $target;
                        }
                        break;
                    case 'broadcasts':
                        $target = "/broadcast/{$targetId}/" . $row['slug'];
                        if (is_int($key)) {
                            $routes['/blog/posts/' . $row['slug']] = $target;
                        } elseif (strpos($key, 'changelog:') === 0) {
                            $routes['/changelog/' . substr($key, strlen('changelog:'))] = $target;
                            $routes['/changelog'] = '/category/leaderos-surum-notlari';
                        }
                        break;
                    case 'suggestions':
                    case 'consultations':
                        $categories = $table === 'suggestions' ? 'suggestionscategories' : 'consultationssections';
                        $category = $categorySlugs[$categories][$row['categorySourceId']] ?? null;
                        if ($category !== null) {
                            $slug = $row['slug'];
                            $from = $table === 'suggestions' ? 'suggestions' : 'forum/threads';
                            $routes["/{$from}/{$key}/{$slug}"] = "/{$table}/{$category}/{$targetId}/{$slug}";
                        }
                        break;
                }
            }
        }
        foreach ($announcementLinks as $key => [$link, $content]) {
            $destination = zonelyLeaderOsLink($link, $origin, $routes);
            if ($destination === null) {
                continue;
            }
            if ($destination === $link && $link[0] === '/' && zonelyLeaderOsSourcePath($link, $origin) !== null) {
                $destination = $origin . $link;
            }
            $content .= '<p><a href="' . htmlspecialchars($destination, ENT_QUOTES, 'UTF-8') . '">Duyuru bağlantısı</a></p>';
            $db->prepare('UPDATE broadcasts SET content = ? WHERE id = ?')->execute([$content, $ids['broadcasts'][$key]]);
        }
        if ($leaderosArchive) {
            zonelyLeaderOsImportLiteBans($db, $leaderosArchive['review']['punishments']['history'] ?? [], $save);
            $gamingNight = $leaderosArchive['review']['gamingNight'] ?? null;
            if (is_array($gamingNight)) {
                $review = zonelyLeaderOsCampaignReview($db, $gamingNight, $rows['products'], $ids['products'] ?? []);
                $review['status'] = zonelyLeaderOsImportCampaign($db, $gamingNight, $review, $editor, $save);
                $leaderosArchive['gamingNightZonely'] = $review;
            }
        }
        foreach ($rows['broadcaststags'] ?? [] as $row) {
            $save('broadcaststags', $row['sourceId'], [
                'broadcastsID' => $reference('broadcasts', $row['broadcastSourceId']),
                'name' => $row['name'], 'slug' => $row['slug'],
            ]);
        }
        foreach ($rows['broadcastscomments'] ?? [] as $row) {
            $values = [
                'broadcastsID' => $reference('broadcasts', $row['broadcastSourceId']),
                'userid' => $publicAuthor('broadcastscomments', $row), 'message' => $body($row, 'message'), 'status' => '1',
            ];
            if (isset($row['created_at'])) {
                $values['created_at'] = zonelyMigrationTimestamp($row['created_at']);
            }
            $save('broadcastscomments', $row['sourceId'], $values);
        }
        foreach ([
            'consultationsmessages' => ['consultationsid', 'consultations', 'consultationSourceId', 'updated_at'],
            'suggessionsmessages' => ['suggestionsid', 'suggestions', 'suggestionSourceId', 'updates_at'],
        ] as $table => [$column, $topicTable, $sourceColumn, $updatedColumn]) {
            foreach ($rows[$table] as $row) {
                $save($table, $row['sourceId'], [
                    'userid' => $publicAuthor($table, $row), $column => $reference($topicTable, $row[$sourceColumn]),
                    'message' => $body($row, 'message'), 'created_at' => zonelyMigrationTimestamp($row['created_at']),
                    $updatedColumn => zonelyMigrationTimestamp($row[$updatedColumn]),
                ]);
            }
        }
        if ($leaderosArchive) {
            $payload = json_encode($leaderosArchive, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $db->prepare('INSERT INTO zonely_leaderos_public_archive VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                ->execute([$source, $payload]);
            $stored = $db->prepare('SELECT payload FROM zonely_leaderos_public_archive WHERE source = ?');
            $stored->execute([$source]);
            if ($stored->fetchColumn() !== $payload) {
                throw new RuntimeException('LeaderOS açık veri arşivi doğrulanamadı.');
            }
        }
        if ($crafter) {
            if ($crafterRetry) {
                $routeIds['products'] = ($ids['products'] ?? []) + ($routeIds['products'] ?? []);
            }
            $routes = zonelyCrafterContentRoutes(
                $crafterRetry ? $originalCrafterRows : $rows,
                $crafterRetry ? $routeIds : $ids,
                $manifest['crafterReview']['sitemapPaths'] ?? [],
                $origin
            );
            $mapLink = static fn (string $href): string => zonelyLeaderOsLink($href, $origin, $routes) ?? $href;
            $bodyColumns = [
                'products' => 'details', 'specialpages' => 'content', 'broadcasts' => 'content',
                'consultationssections' => 'content', 'consultations' => 'content', 'consultationsmessages' => 'message',
                'helpcenter' => 'content',
            ];
            foreach ($bodyColumns as $table => $column) {
                $extra = $table === 'products' ? ", plugin_data = JSON_SET(plugin_data, '$[0].details', ?)" : '';
                $update = $db->prepare("UPDATE `{$table}` SET `{$column}` = ?{$extra} WHERE id = ?");
                foreach ($rows[$table] ?? [] as $row) {
                    $target = $ids[$table][$row['sourceId']] ?? null;
                    $raw = $row[$column] ?? '';
                    if ($target === null || stripos($raw, 'href') === false) {
                        continue;
                    }
                    $html = zonelyMigrationHtml($raw, $row['inlineMedia'] ?? [], $files, $mapLink);
                    $update->execute($extra === '' ? [$html, $target] : [$html, $html, $target]);
                }
            }
        }
        foreach ($rows['sliders'] ?? [] as $row) {
            $content = $body($row, 'content');
            $link = zonelyLeaderOsLink($row['url'], $origin, $routes);
            if ($link !== null) {
                $label = htmlspecialchars($row['linkLabel'] ?? 'Ayrıntılar', ENT_QUOTES, 'UTF-8');
                $content .= '<p><a href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '">' . $label . '</a></p>';
            }
            $save('sliders', $row['sourceId'], [
                'name' => htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'), 'content' => $content,
                'row_order' => $row['row_order'], 'userid' => $editor,
                'image' => $mediaId($row['image_id'], $row['image_type'], 'home/sliders'),
                'image_type' => $row['image_type'],
            ]);
        }
        if ($crafter && !$crafterRetry && is_array($manifest['crafterReview'] ?? null)) {
            $payload = json_encode($manifest['crafterReview'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $db->prepare('INSERT INTO zonely_crafter_public_archive VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)')
                ->execute([$source, $payload]);
            $read = $db->prepare('SELECT payload FROM zonely_crafter_public_archive WHERE source = ?');
            $read->execute([$source]);
            if ($read->fetchColumn() !== $payload) {
                throw new RuntimeException('Crafter açık veri arşivi doğrulanamadı.');
            }
        }
        foreach (['menus', 'footermenus'] as $table) {
            $tree($rows[$table], 'sourcePath', 'parentSourcePath', static function ($row) use ($table, $save, $reference, $provider, $origin, $routes) {
                $link = $provider === 'leaderos' ? zonelyLeaderOsLink($row['link'], $origin, $routes) : zonelyMigrationLink($row['link']);
                $save($table, $row['sourcePath'], [
                    'title' => $row['title'], 'icon' => $row['icon'], 'link' => $link,
                    'target' => $row['target'], 'row_order' => $row['row_order'],
                    'parent_id' => $reference($table, $row['parentSourcePath']),
                ]);
            });
        }
        foreach ($assets as $target => $file) {
            $path = "{$assetRoot}/{$target}";
            $input = "{$directory}/{$file}";
            if (is_file($path)) {
                if (!hash_equals(hash_file('sha256', $input), hash_file('sha256', $path))) {
                    throw new RuntimeException('Önceki deneme görseli beklenen içerikle uyuşmuyor.');
                }
                continue;
            }
            if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0700, true)) {
                throw new RuntimeException('Deneme görsel dizini oluşturulamadı.');
            }
            $writtenAssets[] = $path;
            if (!copy($input, $path) || !hash_equals(hash_file('sha256', $input), hash_file('sha256', $path))) {
                throw new RuntimeException('Deneme görseli kopyalanamadı.');
            }
        }
        if ($crafterRetry) {
            $pendingCount = $db->prepare('SELECT COUNT(*) FROM zonely_crafter_catalog_review WHERE source = ?');
            $pendingCount->execute([$source]);
            $pendingCrafterProducts = (int)$pendingCount->fetchColumn();
        }
        $db->commit();
        if ($report !== null) {
            $report['warnings'] = count($leaderosArchive['editorFallbacks'] ?? [])
                + count($leaderosArchive['review']['pendingRoleMemberships'] ?? []) + $pendingCrafterProducts + count($pendingNamelessProducts);
        }
        return $counts;
    } catch (Throwable $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        foreach ($writtenAssets as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
        throw $error;
    } finally {
        $db->query("SELECT RELEASE_LOCK(CONCAT(DATABASE(), ':headless'))");
    }
}


function renderWizard(string $nonce): void
{
    $open = isset($_SESSION['owner']);
    $language = zmLocale();
    $token = $_SESSION['csrf'];
    header('Content-Type: text/html; charset=utf-8');
    ?>
<!doctype html>
<html lang="<?= $language ?>" dir="<?= $language === 'ar' ? 'rtl' : 'ltr' ?>" data-sq-mode="dark" data-bs-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= $token ?>">
<title>Zonely Migration</title>

<link href="/Files/Assets/admin-panel/bootstrap-panel.css?v=51" rel="stylesheet">
<link href="/Files/Assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
<link href="/Files/Assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
<style nonce="<?= $nonce ?>">
  .content {
    padding: 0 !important;
  }

  #zonely_info,
  #mainheader2,
  #mainheader,
  #zonely_header,
  #productInfo,
  .dmca,
  #footer,
  #pre-menu,
  #support-btn,
  #supportsAddForm,
  #themeForm,
  #breadcrumbsLoad,
  .engage-toolbar {
    display: none !important;
  }

  html,
  body {
    height: 100%;
    margin: 0;
    padding: 0;
  }
</style>
<style nonce="<?= $nonce ?>">
  .card-game-button {
    width: 140px;
    height: 260px;
    border: 2px solid transparent;
    position: relative;
  }

  .card-game-bg {
    width: 100%;
    height: 100%;
    background-size: 140%;
    background-position: center bottom;
    background-repeat: no-repeat;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    transition: background-position .8s ease, box-shadow .3s ease, border .3s ease, transform .15s ease;
    border-radius: .65rem;
    overflow: hidden;
  }

  .card-game-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, .35);
    transition: background .3s ease;
    z-index: 1;
  }

  .card-game-button:hover .card-game-overlay {
    background: rgba(0, 0, 0, .5);
  }

  .game-title {
    z-index: 2;
    color: #fff;
    font-weight: 700;
    text-shadow: 0 0 8px rgba(0, 0, 0, .7);
    text-transform: uppercase;
    font-size: 1.4rem;
    text-align: center;
    padding: 0 .5rem;
    pointer-events: none;
  }

  .btn-check:checked+.card-game-bg {
    background-position: center top;
    border: 2px solid #000;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(0, 0, 0, .25);
  }

  @media(max-width:576px) {
    .card-game-button {
      width: 90px;
      height: 140px;
    }

    .game-title {
      font-size: .9rem;
    }
  }
</style>

<style nonce="<?= $nonce ?>" id="sq-install-clean-ui">
  @font-face {
    font-family: "Polysans neutral";
    src: url("/Files/Assets/fonts/645d6259d1b022739d680961_PolySans-Neutral.woff2") format("woff2");
    font-weight: 400;
    font-style: normal;
    font-display: swap;
  }

  @font-face {
    font-family: "Polysans median";
    src: url("/Files/Assets/fonts/645d62593dc7c811ebfa8313_PolySans-Median.woff2") format("woff2");
    font-weight: 600;
    font-style: normal;
    font-display: swap;
  }


  html[data-bs-theme="dark"] {
    --za-accent: #a3a3a3;
    --za-bg: #0a0a0b;
    --za-top: #0d0d0f;
    --za-surface: #141416;
    --za-soft: #1b1b1e;
    --za-well: color-mix(in srgb, #1b1b1e 88%, white);
    --za-row: color-mix(in srgb, #1b1b1e 94%, white);
  }
  :root {
    --sq-primary: var(--za-accent);
    --sq-primary-hover: color-mix(in srgb, var(--sq-primary) 84%, var(--za-bg));
    --bs-active-info: var(--sq-primary-hover);
    --sq-primary-contrast: var(--za-bg);
    --sq-bg-body: var(--za-bg);
    --sq-bg-soft: var(--za-surface);
    --sq-input-bg: var(--za-well);
    --sq-hover-bg: var(--za-row);
    --sq-border: var(--za-border);
    --sq-text-main: var(--za-text);
    --sq-text-muted: var(--za-muted);
    --sq-text-soft: var(--za-muted);
    --sq-font: "Polysans neutral", "Inter", Arial, sans-serif;
    --bs-primary: var(--sq-primary);
    --bs-primary-active: var(--sq-primary-hover);
    --bs-primary-inverse: var(--sq-primary-contrast);
    --bs-info: var(--sq-primary);
    --bs-light-info: color-mix(in srgb, var(--sq-primary) 12%, transparent);
    --bs-light-primary: color-mix(in srgb, var(--sq-primary) 12%, transparent);
    --bs-primary-light: color-mix(in srgb, var(--sq-primary) 12%, transparent);
    --bs-black: var(--sq-text-main);
    --variant-bg: var(--sq-bg-soft);
    --variant-body-bg: var(--sq-bg-body);
    --variant-header-search-input: var(--sq-input-bg);
  }

  html[data-sq-mode="dark"] {
    color-scheme: dark;
  }

  html[data-sq-mode="light"] {
    color-scheme: light;
  }

  html,
  body {
    min-height: 100%;
    background: var(--sq-bg-body) !important;
    color: var(--sq-text-main) !important;
    font-family: var(--sq-font) !important;
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  body.dark-theme,
  .content {
    background: var(--sq-bg-body) !important;
  }

  body,
  button,
  input,
  select,
  textarea,
  .form-control,
  .btn,
  .stepper-title,
  .stepper-desc,
  .form-label,
  h1,
  h2,
  h3,
  h4,
  h5,
  h6 {
    font-family: var(--sq-font) !important;
    text-shadow: none !important;
    -webkit-text-stroke: 0 !important;
    letter-spacing: -0.015em;
  }

  .sq-install-page {
    width: 100%;
    min-height: 100vh;
    margin: 0 !important;
    padding: 0 !important;
    background: var(--sq-bg-body) !important;
    color: var(--sq-text-main);
  }

  .sq-install-shell {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 !important;
    display: block !important;
  }

  .sq-install-main {
    width: 100%;
    min-height: 100vh;
  }

  .sq-install-head {
    width: 100%;
    min-height: 132px;
    padding: 28px 42px 26px;
    border-bottom: 1px solid var(--sq-border);
    display: flex;
    align-items: center;
  }

  .sq-install-head .d-flex,
  .sq-install-head .flex-column-fluid,
  .sq-install-head > div,
  .sq-install-head > div > div {
    width: 100%;
  }

  .sq-install-head h3 {
    margin: 0 0 10px !important;
    color: var(--sq-text-main) !important;
    font-family: "Polysans median", var(--sq-font) !important;
    font-size: clamp(34px, 4vw, 50px) !important;
    line-height: 1.05 !important;
    font-weight: 600 !important;
  }

  .sq-install-head .text-muted {
    margin: 0 !important;
    color: var(--sq-text-muted) !important;
    font-size: 15px !important;
    line-height: 1.5 !important;
    font-weight: 400 !important;
  }

  .sq-install-head a {
    color: var(--sq-primary) !important;
    font-weight: 600 !important;
    text-decoration: none !important;
  }

  #zonely_stepper {
    width: 100% !important;
    min-height: calc(100vh - 132px);
    display: block !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
  }

  #zonely_stepper > .d-flex.justify-content-center.justify-content-xl-start.flex-row-auto,
  #zonely_stepper .stepper-nav {
    display: none !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    width: 100% !important;
    min-height: calc(100vh - 132px);
    display: flex !important;
    justify-content: center !important;
    align-items: flex-start !important;
    padding: 58px 24px 42px !important;
  }

  #zonely_stepper_form {
    width: min(100%, 980px) !important;
    max-width: 980px !important;
    padding: 0 !important;
    margin: 0 auto !important;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] {
    width: 100%;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    width: 100% !important;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 > .pb-10.pb-lg-15 > h3 {
    display: none !important;
  }

  #zonely_stepper_form .pb-10.pb-lg-15 {
    margin-bottom: 28px !important;
    padding-bottom: 28px !important;
    border-bottom: 1px solid var(--sq-border);
  }

  #zonely_stepper_form .pb-10.pb-lg-15 .text-muted {
    color: var(--sq-text-muted) !important;
    font-size: 18px !important;
    line-height: 1.55 !important;
    font-weight: 400 !important;
  }

  #zonely_stepper_form .pb-10.pb-lg-15 a {
    color: var(--sq-primary) !important;
    font-weight: 600 !important;
    text-decoration: none !important;
  }

  .text-dark,
  .text-gray-900,
  .text-gray-800 {
    color: var(--sq-text-main) !important;
  }

  .text-muted,
  .text-gray-600 {
    color: var(--sq-text-muted) !important;
  }

  .fw-bolder,
  .fw-bold,
  .fw-semibold {
    font-weight: 500 !important;
  }

  label,
  .form-label {
    color: var(--sq-text-main) !important;
    font-size: 13px !important;
    line-height: 1.4 !important;
    font-weight: 500 !important;
    margin-bottom: 8px !important;
  }

  .form-control,
  .form-select,
  .form-control.form-control-solid {
    min-height: 48px !important;
    border: 1px solid var(--sq-border) !important;
    border-radius: 12px !important;
    background: var(--sq-input-bg) !important;
    color: var(--sq-text-main) !important;
    box-shadow: none !important;
    font-size: 14px !important;
    font-weight: 400 !important;
  }

  .form-control:focus,
  .form-select:focus,
  .form-control.form-control-solid:focus {
    border-color: color-mix(in srgb, var(--sq-primary) 55%, var(--sq-border)) !important;
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--sq-primary) 8%, transparent) !important;
    background: var(--sq-input-bg) !important;
    color: var(--sq-text-main) !important;
  }

  .form-control::placeholder {
    color: var(--sq-text-soft) !important;
  }

  .sq-lang-select-wrap {
    width: min(100%, 440px);
  }

  #lang_setup_select {
    appearance: auto !important;
    color-scheme: dark;
    padding-left: 16px !important;
  }

  .btn,
  .btn.btn-light-info,
  .btn.btn-outline-secondary,
  .btn.btn-active-dark {
    border-radius: 12px !important;
    font-weight: 500 !important;
    text-shadow: none !important;
  }

  .btn.btn-light-info,
  [data-zonely-stepper-action="submit"],
  [data-zonely-stepper-action="next"] {
    border-color: transparent !important;
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
  }

  [data-zonely-stepper-action="previous"] {
    background: var(--sq-bg-soft) !important;
    color: var(--sq-text-main) !important;
    border: 1px solid var(--sq-border) !important;
  }

  .btn.btn-outline-secondary {
    border: 1px solid var(--sq-border) !important;
    background: var(--sq-bg-soft) !important;
    color: var(--sq-text-muted) !important;
  }

  .btn-check:checked + .btn,
  .btn.btn-outline-secondary.active,
  .btn.btn-outline-secondary:hover {
    border-color: var(--sq-primary) !important;
    background: color-mix(in srgb, var(--sq-primary) 10%, transparent) !important;
    color: var(--sq-text-main) !important;
  }

  .card,
  #authPreview {
    background: var(--sq-bg-soft) !important;
    border: 1px solid var(--sq-border) !important;
    border-radius: 16px !important;
    box-shadow: none !important;
    color: var(--sq-text-main) !important;
  }

  .card-game-button {
    border-radius: 16px !important;
  }

  .card-game-bg {
    border-radius: 16px !important;
    border: 1px solid var(--sq-border) !important;
  }

  .btn-check:checked + .card-game-bg {
    border-color: var(--sq-primary) !important;
    box-shadow: 0 0 0 1px color-mix(in srgb, var(--sq-primary) 15%, transparent), 0 12px 34px rgba(0, 0, 0, .28) !important;
  }

  #game-selector .d-flex.flex-wrap {
    gap: 14px !important;
  }

  .justify-content-lg-start.justify-content-center.align-items-center.fs-5.fw-bolder {
    display: none !important;
  }

  @media (max-width: 768px) {
    .sq-install-head {
      padding: 24px 22px;
      min-height: 118px;
    }

    #zonely_stepper > .d-flex.flex-row-fluid {
      min-height: calc(100vh - 118px);
      padding: 32px 18px 32px !important;
    }

    .sq-install-head h3 {
      font-size: 32px !important;
    }
  }

  .sq-install-title-row {
    display: inline-flex !important;
    align-items: center !important;
    gap: 12px !important;
  }

  .sq-install-title-icon {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    color: var(--sq-primary);
    background: color-mix(in srgb, var(--sq-primary) 8%, transparent);
    border: 1px solid color-mix(in srgb, var(--sq-primary) 18%, transparent);
    flex: 0 0 auto;
  }

  .sq-install-title-icon svg {
    width: 19px;
    height: 19px;
    stroke-width: 2.2;
    vertical-align: middle;
  }

  #lang_setup_select {
    display: block !important;
    width: 100% !important;
    max-width: 440px !important;
    opacity: 1 !important;
    visibility: visible !important;
    background-color: var(--sq-input-bg) !important;
    color: var(--sq-text-main) !important;
    border: 1px solid var(--sq-border) !important;
  }

  #lang_setup_select option {
    background: var(--sq-bg-soft) !important;
    color: var(--sq-text-main) !important;
  }

  .sq-install-head a:hover,
  #zonely_stepper_form .pb-10.pb-lg-15 a:hover {
    color: var(--sq-primary) !important;
    opacity: .78 !important;
  }

  [data-zonely-stepper-action="next"]:hover,
  [data-zonely-stepper-action="submit"]:hover,
  .btn.btn-light-info:hover {
    background: var(--sq-primary-hover) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
  }

  [data-zonely-stepper-action="previous"]:hover,
  [data-zonely-stepper-action="previous"]:focus,
  [data-zonely-stepper-action="previous"]:active,
  [data-zonely-stepper-action="previous"].active {
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
    opacity: 1 !important;
  }

  [data-zonely-stepper-action="next"],
  [data-zonely-stepper-action="submit"],
  [data-zonely-stepper-action="previous"] {
    min-height: 56px !important;
    padding: 0 30px !important;
    font-size: 16px !important;
    line-height: 1 !important;
    outline: none !important;
    box-shadow: none !important;
  }

  [data-zonely-stepper-action="next"]:hover,
  [data-zonely-stepper-action="next"]:focus,
  [data-zonely-stepper-action="next"]:active,
  [data-zonely-stepper-action="submit"]:hover,
  [data-zonely-stepper-action="submit"]:focus,
  [data-zonely-stepper-action="submit"]:active,
  .btn.btn-light-info:hover,
  .btn.btn-light-info:focus,
  .btn.btn-light-info:active {
    background: var(--sq-primary-hover) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
    opacity: 1 !important;
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--sq-primary) 10%, transparent) !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    padding: 72px 30px 56px !important;
  }

  #zonely_stepper_form {
    width: min(100%, 1120px) !important;
    max-width: 1120px !important;
  }

  #zonely_stepper_form .pb-10.pb-lg-15 {
    display: none !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    max-width: 1120px !important;
    margin: 0 auto !important;
  }

  #zonely_stepper_form .fv-row,
  #zonely_stepper_form .mb-10,
  #zonely_stepper_form .mb-6,
  #zonely_stepper_form .mb-5 {
    margin-bottom: 26px !important;
  }

  label,
  .form-label {
    font-size: 16px !important;
    font-weight: 500 !important;
    margin-bottom: 12px !important;
  }

  .form-control,
  .form-select,
  .form-control.form-control-solid {
    min-height: 58px !important;
    padding: 0 18px !important;
    font-size: 17px !important;
    border-radius: 14px !important;
  }

  .sq-install-head {
    min-height: 170px !important;
    padding: 42px 56px 36px !important;
  }

  .sq-install-head h3 {
    font-size: clamp(44px, 5vw, 70px) !important;
    line-height: .98 !important;
    margin-bottom: 14px !important;
    letter-spacing: -.04em !important;
  }

  .sq-install-head .text-muted {
    font-size: 19px !important;
    line-height: 1.55 !important;
    max-width: 860px !important;
  }

  .sq-install-title-row {
    gap: 0 !important;
  }

  .sq-install-title-icon {
    display: none !important;
  }

  .d-flex.justify-content-between.pt-10 {
    padding-top: 44px !important;
    align-items: center !important;
  }

  .sq-complete-icon {
    width: 96px;
    height: 96px;
    border-radius: 28px;
    display: none;
    align-items: center;
    justify-content: center;
    margin: 0 auto 34px;
    background: color-mix(in srgb, var(--sq-primary) 10%, transparent);
    border: 1px solid color-mix(in srgb, var(--sq-primary) 22%, transparent);
    color: var(--sq-primary);
  }

  .current[data-zonely-stepper-element="content"] .sq-complete-icon {
    display: flex;
  }

  .sq-complete-icon svg {
    width: 44px;
    height: 44px;
    stroke-width: 1.9;
  }

  #lang_setup_select {
    max-width: 560px !important;
    min-height: 60px !important;
  }

  .sq-lang-select-wrap {
    width: min(100%, 560px) !important;
  }

  @media (max-width: 768px) {
    .sq-install-head {
      min-height: 138px !important;
      padding: 30px 22px 26px !important;
    }

    .sq-install-head h3 {
      font-size: 40px !important;
    }

    .sq-install-head .text-muted {
      font-size: 16px !important;
    }

    #zonely_stepper > .d-flex.flex-row-fluid {
      padding: 38px 18px 36px !important;
    }

    .d-flex.justify-content-between.pt-10 {
      gap: 14px !important;
      flex-direction: column !important;
      align-items: stretch !important;
    }

    .d-flex.justify-content-between.pt-10 > div,
    .d-flex.justify-content-between.pt-10 button {
      width: 100% !important;
      margin-right: 0 !important;
    }
  }


  .sq-welcome-screen {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: grid;
    place-items: center;
    background: var(--sq-bg-body);
    pointer-events: none;
    animation: sqWelcomeScreenOut 1.2s var(--af-ease, cubic-bezier(.22,1,.36,1)) forwards;
  }

  .sq-welcome-copy {
    color: var(--sq-text-main);
    font-family: "Polysans median", var(--sq-font) !important;
    font-size: clamp(42px, 7vw, 96px);
    line-height: .92;
    font-weight: 600;
    letter-spacing: -.065em;
    transform-origin: center;
    animation: sqWelcomeZoom 1.2s var(--af-ease, cubic-bezier(.22,1,.36,1)) forwards;
    will-change: transform, opacity, filter;
  }

  @keyframes sqWelcomeZoom {
    0% {
      opacity: 0;
      transform: scale(.72) translateY(20px);
      filter: blur(8px);
    }
    24% {
      opacity: 1;
      transform: scale(1) translateY(0);
      filter: blur(0);
    }
    68% {
      opacity: 1;
      transform: scale(1.075) translateY(0);
      filter: blur(0);
    }
    100% {
      opacity: 0;
      transform: scale(1.22) translateY(-8px);
      filter: blur(10px);
    }
  }

  @keyframes sqWelcomeScreenOut {
    0%, 70% {
      opacity: 1;
      visibility: visible;
    }
    100% {
      opacity: 0;
      visibility: hidden;
    }
  }

  body.sq-welcome-lock {
    overflow: hidden !important;
  }

  .sq-install-main {
    opacity: 0;
    transform: translateY(14px);
    animation: sqMainAfterWelcome .58s var(--af-ease, cubic-bezier(.22,1,.36,1)) .9s forwards;
  }

  @keyframes sqMainAfterWelcome {
    to {
      opacity: 1;
      transform: none;
    }
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"].current {
    animation: sqStepSlideIn .42s var(--af-ease, cubic-bezier(.22,1,.36,1)) both;
  }

  @keyframes sqStepSlideIn {
    from {
      opacity: 0;
      transform: translateX(34px) scale(.985);
    }
    to {
      opacity: 1;
      transform: translateX(0) scale(1);
    }
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    justify-content: flex-start !important;
    align-items: flex-start !important;
    padding: 72px 340px 72px clamp(42px, 8vw, 138px) !important;
  }

  #zonely_stepper_form {
    width: min(100%, 1040px) !important;
    max-width: 1040px !important;
    margin: 0 !important;
  }

  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    max-width: 1040px !important;
    margin: 0 !important;
  }

  [data-zonely-stepper-action="next"],
  [data-zonely-stepper-action="submit"],
  [data-zonely-stepper-action="previous"],
  [data-zonely-stepper-action="next"]:visited,
  [data-zonely-stepper-action="submit"]:visited,
  [data-zonely-stepper-action="previous"]:visited {
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
    opacity: 1 !important;
    transition: transform .18s ease, background .18s ease, box-shadow .18s ease !important;
  }

  [data-zonely-stepper-action="next"]:hover,
  [data-zonely-stepper-action="next"]:focus,
  [data-zonely-stepper-action="next"]:active,
  [data-zonely-stepper-action="submit"]:hover,
  [data-zonely-stepper-action="submit"]:focus,
  [data-zonely-stepper-action="submit"]:active,
  [data-zonely-stepper-action="previous"]:hover,
  [data-zonely-stepper-action="previous"]:focus,
  [data-zonely-stepper-action="previous"]:active {
    background: var(--sq-primary-hover) !important;
    color: var(--sq-primary-contrast) !important;
    border-color: transparent !important;
    opacity: 1 !important;
    transform: translateY(-1px);
    box-shadow: 0 16px 38px color-mix(in srgb, var(--sq-primary) 14%, transparent) !important;
  }

  .sq-install-head {
    position: relative !important;
    top: auto !important;
    z-index: 2 !important;
    background: var(--sq-bg-body) !important;
    justify-content: space-between !important;
    gap: 24px !important;
  }

  .sq-install-head > .d-flex.flex-column-fluid {
    width: auto !important;
    flex: 1 1 auto !important;
    min-width: 0 !important;
  }

  .sq-install-head h3 {
    max-width: 1100px;
  }

  #sqInstallDynamicTitle {
    display: block;
  }

  @media (max-width: 992px) {
    #zonely_stepper > .d-flex.flex-row-fluid {
      padding: 42px 18px 150px !important;
    }

    .d-flex.justify-content-between.pt-10 {
      top: auto !important;
      left: 0 !important;
      right: 0 !important;
      bottom: 0 !important;
      width: 100% !important;
      height: auto !important;
      min-height: 92px !important;
      border-left: 0 !important;
      border-top: 1px solid var(--sq-border) !important;
      padding: 16px 18px !important;
      background: rgba(10, 10, 10, .94) !important;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
    }

    .d-flex.justify-content-between.pt-10 > .mr-2,
    .d-flex.justify-content-between.pt-10 > div:last-child {
      position: static !important;
      display: inline-flex !important;
      width: auto !important;
    }

    .d-flex.justify-content-between.pt-10 {
      display: flex !important;
      justify-content: space-between !important;
      align-items: center !important;
      gap: 12px !important;
    }

    .d-flex.justify-content-between.pt-10 button {
      min-width: 0 !important;
      width: auto !important;
    }
  }

  @media (max-width: 576px) {
    .sq-welcome-copy {
      font-size: 42px;
      text-align: center;
      padding: 0 20px;
    }

    .d-flex.justify-content-between.pt-10 button {
      padding: 0 18px !important;
      font-size: 14px !important;
    }
  }



  .d-flex.justify-content-between.pt-10 {
    position: fixed !important;
    right: 34px !important;
    bottom: 34px !important;
    top: auto !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    min-height: auto !important;
    padding: 0 0 0 22px !important;
    margin: 0 !important;
    border-left: 1px solid var(--sq-border) !important;
    border-top: 0 !important;
    background: transparent !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 14px !important;
    z-index: 95 !important;
  }

  .d-flex.justify-content-between.pt-10::before {
    display: none !important;
    content: none !important;
  }

  .d-flex.justify-content-between.pt-10 > .mr-2,
  .d-flex.justify-content-between.pt-10 > div:last-child {
    position: static !important;
    inset: auto !important;
    margin: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 12px !important;
    width: auto !important;
  }

  .d-flex.justify-content-between.pt-10 button {
    min-width: 170px !important;
    margin: 0 !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    padding-right: 42px !important;
  }

  @media (max-width: 992px) {
    .sq-install-head {
      align-items: flex-start !important;
    }

    .d-flex.justify-content-between.pt-10 {
      left: 0 !important;
      right: 0 !important;
      bottom: 0 !important;
      width: 100% !important;
      padding: 14px 18px !important;
      border-left: 0 !important;
      border-top: 1px solid var(--sq-border) !important;
      background: rgba(10, 10, 10, .94) !important;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      justify-content: space-between !important;
    }

    html[data-sq-mode="light"] .d-flex.justify-content-between.pt-10 {
      background: rgba(247, 247, 242, .94) !important;
    }

    #zonely_stepper > .d-flex.flex-row-fluid {
      padding-right: 18px !important;
      padding-bottom: 150px !important;
    }
  }



  :root {
    --sq-page-x: clamp(28px, 4.2vw, 76px);
    --sq-content-max: 1320px;
  }

  .sq-install-head {
    min-height: 178px !important;
    padding: 44px var(--sq-page-x) 38px !important;
    align-items: center !important;
  }

  .sq-install-head h3 {
    font-size: clamp(58px, 5.4vw, 86px) !important;
    line-height: .92 !important;
    letter-spacing: -.055em !important;
    margin-bottom: 18px !important;
  }

  .sq-install-head .text-muted {
    font-size: clamp(19px, 1.35vw, 24px) !important;
    line-height: 1.5 !important;
    max-width: 980px !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    justify-content: flex-start !important;
    align-items: flex-start !important;
    padding: 82px 260px 170px var(--sq-page-x) !important;
  }

  #zonely_stepper_form,
  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    width: min(100%, var(--sq-content-max)) !important;
    max-width: var(--sq-content-max) !important;
    margin-left: 0 !important;
    margin-right: auto !important;
  }

  .sq-lang-select-wrap,
  #lang_setup_select {
    width: min(100%, 720px) !important;
    max-width: 720px !important;
  }

  label,
  .form-label,
  .fs-6.form-label {
    font-size: 18px !important;
    line-height: 1.4 !important;
    margin-bottom: 14px !important;
  }

  .form-control,
  .form-select,
  .form-control.form-control-solid,
  .form-control.form-control-lg.form-control-solid {
    min-height: 68px !important;
    padding: 0 22px !important;
    font-size: 19px !important;
    border-radius: 16px !important;
  }

  .form-check.form-switch .form-check-input,
  .form-switch .form-check-input {
    width: 64px !important;
    height: 36px !important;
  }

  .btn-group .btn,
  .btn.btn-outline-secondary {
    min-height: 58px !important;
    font-size: 17px !important;
    padding: 0 20px !important;
  }

  .card-game-button {
    width: 160px !important;
    height: 288px !important;
  }

  .game-title {
    font-size: 1.55rem !important;
  }

  .d-flex.justify-content-between.pt-10 {
    position: fixed !important;
    right: max(20px, env(safe-area-inset-right)) !important;
    bottom: max(20px, env(safe-area-inset-bottom)) !important;
    top: auto !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    min-height: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    background: transparent !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 12px !important;
    z-index: 3000 !important;
    pointer-events: auto !important;
  }

  .d-flex.justify-content-between.pt-10 > .mr-2,
  .d-flex.justify-content-between.pt-10 > div:last-child {
    position: static !important;
    inset: auto !important;
    width: auto !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 12px !important;
  }

  .d-flex.justify-content-between.pt-10 button {
    min-width: clamp(132px, 10vw, 184px) !important;
    min-height: 60px !important;
    padding: 0 clamp(18px, 2vw, 30px) !important;
    margin: 0 !important;
    font-size: clamp(15px, 1.1vw, 18px) !important;
    border-radius: 16px !important;
    box-shadow: 0 18px 48px rgba(0, 0, 0, .22) !important;
  }

  @media (max-width: 992px) {
    :root {
      --sq-page-x: clamp(20px, 5vw, 36px);
    }

    .sq-install-head {
      min-height: 150px !important;
      padding: 32px var(--sq-page-x) 28px !important;
      gap: 14px !important;
    }

    .sq-install-head h3 {
      font-size: clamp(46px, 10vw, 68px) !important;
    }

    #zonely_stepper > .d-flex.flex-row-fluid {
      padding: 50px var(--sq-page-x) 132px var(--sq-page-x) !important;
    }

    .d-flex.justify-content-between.pt-10 {
      left: auto !important;
      right: 14px !important;
      bottom: 14px !important;
      width: auto !important;
      min-height: 0 !important;
      padding: 0 !important;
      border: 0 !important;
      background: transparent !important;
      justify-content: flex-end !important;
      gap: 10px !important;
    }

    .d-flex.justify-content-between.pt-10 button {
      min-width: 124px !important;
      min-height: 54px !important;
      padding: 0 16px !important;
      font-size: 14px !important;
    }
  }

  @media (max-width: 560px) {
    .sq-install-head {
      align-items: flex-start !important;
    }

    .d-flex.justify-content-between.pt-10 {
      right: 10px !important;
      bottom: 10px !important;
      gap: 8px !important;
    }

    .d-flex.justify-content-between.pt-10 button {
      min-width: 108px !important;
      min-height: 50px !important;
      padding: 0 12px !important;
      font-size: 13px !important;
      border-radius: 14px !important;
    }
  }

</style>


<style nonce="<?= $nonce ?>" id="sq-final-sticky-font-fix">
  :root {
    --sq-page-x: clamp(34px, 4.4vw, 82px);
    --sq-content-max: 1280px;
    --sq-font: "Polysans neutral", "Inter", Arial, sans-serif;
    --sq-heading-font: "Polysans median", "Polysans neutral", "Inter", Arial, sans-serif;
  }

  html,
  body,
  .sq-install-page,
  #zonely_stepper_form,
  #zonely_stepper_form *,
  .sq-install-head,
  .sq-install-head *,
  .swal2-popup,
  .swal2-popup * {
    font-family: var(--sq-font) !important;
    text-shadow: none !important;
    -webkit-text-stroke: 0 !important;
  }

  .sq-install-head {
    min-height: 190px !important;
    padding: 46px var(--sq-page-x) 40px !important;
    border-bottom: 1px solid rgba(255,255,255,.08) !important;
  }

  .sq-install-head h3,
  #sqInstallDynamicTitle {
    font-family: var(--sq-heading-font) !important;
    color: var(--sq-text-main) !important;
    font-size: clamp(58px, 5.2vw, 88px) !important;
    line-height: .92 !important;
    font-weight: 600 !important;
    letter-spacing: -.055em !important;
    opacity: 1 !important;
  }

  #zonely_stepper > .d-flex.flex-row-fluid {
    justify-content: flex-start !important;
    align-items: flex-start !important;
    padding: 74px var(--sq-page-x) 150px var(--sq-page-x) !important;
  }

  #zonely_stepper_form,
  #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 {
    width: min(100%, var(--sq-content-max)) !important;
    max-width: var(--sq-content-max) !important;
    margin: 0 !important;
  }

  #zonely_stepper_form .fv-row,
  #zonely_stepper_form .mb-10,
  #zonely_stepper_form .mb-6,
  #zonely_stepper_form .mb-5 {
    margin-bottom: 34px !important;
  }

  label,
  .form-label,
  .fs-6.form-label,
  #zonely_stepper_form label,
  #zonely_stepper_form .form-label,
  #zonely_stepper_form .fs-6,
  #zonely_stepper_form .fw-bold,
  #zonely_stepper_form .fw-bolder,
  #zonely_stepper_form .fw-semibold {
    color: var(--sq-text-main) !important;
    font-family: var(--sq-font) !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    line-height: 1.35 !important;
    letter-spacing: -.012em !important;
  }

  #zonely_stepper_form .text-muted,
  #zonely_stepper_form .text-gray-600,
  #zonely_stepper_form .small {
    color: var(--sq-text-muted) !important;
    font-size: 16px !important;
    font-weight: 400 !important;
  }

  .form-control,
  .form-select,
  .form-control.form-control-solid,
  .form-control.form-control-lg.form-control-solid,
  #lang_setup_select {
    width: min(100%, 1040px) !important;
    min-height: 72px !important;
    padding: 0 24px !important;
    border-radius: 18px !important;
    border: 1px solid var(--sq-border) !important;
    background: var(--sq-input-bg) !important;
    color: var(--sq-text-main) !important;
    font-family: var(--sq-font) !important;
    font-size: 20px !important;
    font-weight: 400 !important;
    letter-spacing: -.01em !important;
    box-shadow: none !important;
  }

  .form-control::placeholder {
    color: var(--sq-text-soft) !important;
    opacity: 1 !important;
  }

  .form-control:focus,
  .form-select:focus,
  #lang_setup_select:focus {
    border-color: color-mix(in srgb, var(--sq-primary) 56%, transparent) !important;
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--sq-primary) 8%, transparent) !important;
  }

  .sq-lang-select-wrap,
  #lang_setup_select {
    width: min(100%, 720px) !important;
    max-width: 720px !important;
  }

  .form-check.form-switch .form-check-input,
  .form-switch .form-check-input {
    width: 72px !important;
    height: 40px !important;
    cursor: pointer !important;
  }

  .btn-group .btn,
  .btn.btn-outline-secondary {
    min-height: 64px !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    border-radius: 16px !important;
  }

  .card-game-button {
    width: 170px !important;
    height: 304px !important;
  }

  .game-title {
    font-family: var(--sq-heading-font) !important;
    font-size: 1.58rem !important;
    font-weight: 600 !important;
  }

  body > .sq-action-dock,
  .sq-action-dock {
    position: fixed !important;
    right: max(30px, env(safe-area-inset-right)) !important;
    bottom: max(30px, env(safe-area-inset-bottom)) !important;
    top: auto !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    min-height: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    background: transparent !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 14px !important;
    z-index: 2147482000 !important;
    pointer-events: auto !important;
  }

  body > .sq-action-dock > .mr-2,
  body > .sq-action-dock > div:last-child,
  .sq-action-dock > .mr-2,
  .sq-action-dock > div:last-child {
    position: static !important;
    inset: auto !important;
    width: auto !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 14px !important;
  }

  body > .sq-action-dock button,
  .sq-action-dock button {
    min-width: 174px !important;
    min-height: 64px !important;
    padding: 0 30px !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 18px !important;
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
    font-family: var(--sq-font) !important;
    font-size: 18px !important;
    font-weight: 500 !important;
    letter-spacing: -.012em !important;
    box-shadow: 0 18px 44px rgba(0,0,0,.28) !important;
    opacity: 1 !important;
  }

  body > .sq-action-dock button:hover,
  body > .sq-action-dock button:focus,
  body > .sq-action-dock button:active,
  .sq-action-dock button:hover,
  .sq-action-dock button:focus,
  .sq-action-dock button:active {
    background: var(--sq-primary-hover) !important;
    color: var(--sq-primary-contrast) !important;
    border: 0 !important;
    opacity: 1 !important;
    transform: translateY(-1px) !important;
    outline: none !important;
  }

  body > .sq-action-dock [data-zonely-stepper-action="submit"] {
    display: none;
  }

  body > .sq-action-dock.is-final-step [data-zonely-stepper-action="submit"] {
    display: inline-flex;
  }

  body > .sq-action-dock.is-final-step [data-zonely-stepper-action="next"] {
    display: none !important;
  }

  .sq-install-final-status {
    margin-top: 22px;
    padding: 16px 18px;
    border-radius: 16px;
    border: 1px solid var(--sq-border);
    background: color-mix(in srgb, var(--sq-primary) 8%, transparent);
    color: var(--sq-text-main);
    font-size: 16px;
    line-height: 1.45;
  }

  .sq-install-final-status.is-error {
    background: rgba(239, 68, 68, .10);
    border-color: rgba(239, 68, 68, .35);
  }

  .sq-install-final-status.is-success {
    background: rgba(34, 197, 94, .10);
    border-color: rgba(34, 197, 94, .35);
  }

  .sq-install-progress {
    margin-top: 22px;
    display: none;
  }

  .sq-install-progress.is-active {
    display: block;
    position: fixed;
    right: max(30px, env(safe-area-inset-right));
    bottom: calc(max(30px, env(safe-area-inset-bottom)) + 86px);
    width: min(560px, calc(100vw - 60px));
    margin: 0;
    padding: 18px 20px;
    border: 1px solid var(--sq-border);
    border-radius: 18px;
    background: var(--sq-bg-soft);
    box-shadow: 0 22px 70px rgba(0,0,0,.38);
    z-index: 2147482100;
  }

  .sq-install-progress-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 10px;
    color: var(--sq-text-muted);
    font-size: 14px;
    line-height: 1.35;
  }

  .sq-install-progress-track {
    width: 100%;
    height: 12px;
    overflow: hidden;
    border-radius: 999px;
    border: 1px solid var(--sq-border);
    background: var(--sq-bg-soft);
  }

  .sq-install-progress-bar {
    width: 0%;
    height: 100%;
    border-radius: inherit;
    background: var(--sq-primary);
    transition: width .28s ease;
  }

  .swal2-popup {
    background: var(--sq-bg-soft) !important;
    color: var(--sq-text-main) !important;
    border: 1px solid var(--sq-border) !important;
    border-radius: 22px !important;
    box-shadow: 0 24px 80px rgba(0,0,0,.45) !important;
  }

  .swal2-html-container,
  .swal2-title {
    color: var(--sq-text-main) !important;
    font-family: var(--sq-font) !important;
    font-size: 17px !important;
    font-weight: 400 !important;
  }

  .swal2-confirm {
    background: var(--sq-primary) !important;
    color: var(--sq-primary-contrast) !important;
    border: 0 !important;
    border-radius: 14px !important;
    min-height: 48px !important;
    padding: 0 22px !important;
    font-family: var(--sq-font) !important;
    font-weight: 500 !important;
  }

  .sq-db-selector {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 26px;
  }

  .sq-db-option {
    position: relative;
    display: block;
    margin: 0;
    cursor: pointer;
  }

  .sq-db-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  .sq-db-option-body {
    min-height: 148px;
    padding: 22px;
    display: flex;
    gap: 16px;
    align-items: flex-start;
    border: 1px solid var(--sq-border);
    border-radius: 16px;
    background: var(--sq-bg-soft);
    color: var(--sq-text-main);
    transition: border-color .18s ease, background .18s ease, box-shadow .18s ease, transform .18s ease;
  }

  .sq-db-option:hover .sq-db-option-body,
  .sq-db-option input:checked + .sq-db-option-body {
    border-color: var(--sq-primary);
    background: color-mix(in srgb, var(--sq-primary) 8%, transparent);
    box-shadow: 0 0 0 1px color-mix(in srgb, var(--sq-primary) 12%, transparent);
  }

  .sq-db-option input:checked + .sq-db-option-body {
    transform: translateY(-1px);
  }

  .sq-db-option-icon {
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: color-mix(in srgb, var(--sq-primary) 10%, transparent);
    color: var(--sq-primary);
    font-size: 18px;
  }

  .sq-db-option-title {
    display: block;
    margin-bottom: 7px;
    font-size: 18px;
    line-height: 1.25;
    font-weight: 600;
    color: var(--sq-text-main);
  }

  .sq-db-option-desc {
    display: block;
    font-size: 14px;
    line-height: 1.5;
    color: var(--sq-text-muted);
  }

  .sq-db-fields {
    padding-top: 8px;
  }

  .sq-db-fields.d-none {
    display: none !important;
  }

  .sq-db-test-panel {
    margin-top: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
  }

  .sq-db-test-help {
    margin: 0;
    color: var(--sq-text-muted);
    font-size: 14px;
    line-height: 1.45;
    min-width: 0;
  }

  .sq-db-test-result {
    margin-top: 14px;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    line-height: 1.45;
  }

  .sq-db-file-box {
    margin-top: 30px;
    padding: 20px;
    border: 1px solid var(--sq-border);
    border-radius: 16px;
    background: var(--sq-bg-soft);
  }

  .sq-db-file-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 16px;
  }

  .sq-db-file-title {
    margin: 0 0 6px;
    color: var(--sq-text-main);
    font-size: 17px;
    font-weight: 600;
  }

  .sq-db-file-text {
    margin: 0;
    color: var(--sq-text-muted);
    font-size: 14px;
    line-height: 1.45;
  }

  .sq-db-code {
    min-height: 118px !important;
    padding: 16px !important;
    font-family: Consolas, "Courier New", monospace !important;
    font-size: 13px !important;
    line-height: 1.45 !important;
    resize: vertical;
  }

  .sq-db-modal .modal-content {
    background: var(--sq-bg-soft);
    color: var(--sq-text-main);
    border: 1px solid var(--sq-border);
    border-radius: 18px;
  }

  .sq-db-modal .modal-header,
  .sq-db-modal .modal-footer {
    border-color: var(--sq-border);
  }

  .sq-db-modal .btn-close {
    filter: invert(1);
    opacity: .75;
  }

  .sq-xampp-list {
    margin: 0;
    padding-left: 20px;
    color: var(--sq-text-muted);
    font-size: 15px;
    line-height: 1.65;
  }

  .sq-xampp-list strong,
  .sq-db-modal code {
    color: var(--sq-text-main);
  }

  .sq-db-warning {
    margin-top: 18px;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid rgba(245, 158, 11, .38);
    background: rgba(245, 158, 11, .09);
    color: var(--sq-text-main);
    font-size: 14px;
    line-height: 1.5;
  }

  @media (max-width: 992px) {
    :root { --sq-page-x: clamp(20px, 5vw, 38px); }
    .sq-install-head {
      min-height: 160px !important;
      padding: 34px var(--sq-page-x) 30px !important;
    }
    #zonely_stepper > .d-flex.flex-row-fluid {
      padding: 48px var(--sq-page-x) 140px var(--sq-page-x) !important;
    }
    body > .sq-action-dock,
    .sq-action-dock {
      right: 14px !important;
      bottom: 14px !important;
      gap: 10px !important;
    }
    body > .sq-action-dock button,
    .sq-action-dock button {
      min-width: 128px !important;
      min-height: 56px !important;
      padding: 0 16px !important;
      font-size: 14px !important;
      border-radius: 15px !important;
    }
    .sq-install-progress.is-active {
      right: 14px;
      bottom: 84px;
      width: calc(100vw - 28px);
      padding: 15px 16px;
      border-radius: 16px;
    }

    .sq-db-selector {
      grid-template-columns: 1fr;
    }

    .sq-db-file-head {
      display: block;
    }

    .sq-db-file-head .btn {
      width: 100%;
      margin-top: 14px;
    }
  }


  .sq-method-selector {
    width: 100% !important;
    display: grid !important;
    grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
    gap: 12px !important;
    margin-bottom: 24px !important;
  }

  .sq-method-selector > label.btn {
    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;
    min-height: 60px !important;
    height: 60px !important;
    margin: 0 !important;
    padding: 0 18px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    white-space: nowrap !important;
    line-height: 1.15 !important;
  }

  .sq-method-selector > label.btn .btn-check {
    position: absolute !important;
    pointer-events: none !important;
  }

  @media (max-width: 1200px) {
    .sq-method-selector {
      grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }
  }

  @media (max-width: 768px) {
    .sq-method-selector {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
  }

  @media (max-width: 480px) {
    .sq-method-selector {
      grid-template-columns: 1fr !important;
    }
  }

  .sq-complete-icon {
    font-size: 44px !important;
    line-height: 1 !important;
    font-weight: 600 !important;
  }


  #zonely_stepper_form .form-switch .form-check-input {background-color:var(--za-well);border-color:var(--za-border)}
  #zonely_stepper_form .form-switch .form-check-input:checked {background-color:var(--za-accent);border-color:var(--za-accent)}
  #zonely_stepper_form .form-switch .form-check-input:focus {box-shadow:0 0 0 4px color-mix(in srgb,var(--za-accent) 18%,transparent)}
  .sq-db-box {width:100%;max-width:720px;margin:0;text-align:left}
  #licenseDetails[hidden] {display:none!important}
  #licenseDetails {color:var(--sq-text-muted,#a5a8b1);font-size:14px;line-height:1.45}
  #licenseSummary {list-style:none;cursor:pointer;padding:8px 4px;max-width:38vw}
  #licenseSummary::-webkit-details-marker {display:none}
  #licenseSummary:hover, #licenseSummary:focus-visible {color:inherit;text-decoration:underline}
  #licenseNotice {position:absolute;bottom:100%;right:0;box-sizing:border-box;width:min(380px,calc(100vw - 48px));margin:0 0 10px;padding:16px;border-radius:12px;background:var(--za-row,#252629);color:var(--za-text,#eee);line-height:1.55;overflow-wrap:anywhere;box-shadow:0 4px 30px #0003}
  #wizardAlert[data-tone="success"] {
    background:color-mix(in srgb, var(--za-positive) 19%, var(--za-surface));
    color:color-mix(in srgb, var(--za-positive) 52%, var(--za-text));
  }
  #wizardAlert[data-tone="error"] {
    background:color-mix(in srgb, #db5369 14%, var(--za-surface));
    color:color-mix(in srgb, #db5369 55%, var(--za-text));
  }
  #wizardAlert {font:500 15px/1.5 var(--sq-font);overflow-wrap:anywhere}
  #wizardAlert button {padding:8px 12px;color:inherit;font:inherit}
  #zonely_stepper_form .sq-setup-test {
    display:inline-flex;align-items:center;justify-content:center;min-height:48px;
    padding:12px 18px;border:0;border-radius:12px;font:500 15px/1.5 var(--sq-font);
    background:color-mix(in srgb,var(--sq-primary) 28%,var(--za-surface));
    color:var(--sq-text-main);cursor:pointer;transition:background .18s;
  }
  #zonely_stepper_form .sq-setup-test:hover {background:color-mix(in srgb,var(--sq-primary) 38%,var(--za-surface))}
  #zonely_stepper_form .sq-setup-test:disabled {opacity:.65;cursor:wait}
  body > .sq-action-dock button[data-zonely-stepper-action="previous"] {
    background:var(--za-well)!important;color:var(--za-text)!important;
  }
  body > .sq-action-dock button[data-zonely-stepper-action="previous"]:hover {background:var(--za-row)!important}
  body > .sq-action-dock button:disabled {
    background:var(--za-soft)!important;color:var(--za-muted)!important;box-shadow:none!important;
    opacity:1!important;cursor:not-allowed;pointer-events:none;
  }
  body > .sq-action-dock button:focus-visible, #zonely_stepper_form .sq-setup-test:focus-visible {
    outline:2px solid var(--za-text)!important;outline-offset:3px;
  }

  .sq-db-grid { display:grid; grid-template-columns:minmax(0,1fr) minmax(100px, .48fr); gap:16px; font-size:15px; font-weight:500; line-height:1.5 }
  .sq-db-grid label {display:grid;gap:6px;min-width:0}
  #zonely_stepper_form .sq-db-grid input {min-width:0;max-width:100%!important;width:100%!important}
  body:has(> .sq-action-dock) .sq-install-main {padding-bottom:0!important}
  body > .sq-action-dock {left:0!important;right:0!important;bottom:0!important;box-sizing:border-box!important;width:100%!important;justify-content:flex-end!important;padding:12px clamp(12px,3.6vw,56px) max(12px,env(safe-area-inset-bottom))!important;background:var(--za-top)!important;border-top:1px solid var(--sq-border)!important;border-radius:0!important}
  html:has(.sq-install-page) {scroll-padding-bottom:112px}
  .sq-install-page #zonely_stepper_form {padding-bottom:105px!important}
  @media(max-width:530px){
    body > .sq-action-dock {gap:8px!important}
    body > .sq-action-dock button {font-size:14px!important;padding-inline:12px!important;min-width:0!important}
  }

  .sq-db-grid .sq-wide {grid-column:1/-1}
  body #zonely_stepper_form [data-zonely-stepper-element="content"][hidden],body .sq-action-dock button[hidden] {display:none!important}
  @media(max-width:520px){.sq-db-grid {grid-template-columns:1fr}}
        #zonely_stepper_form [data-zonely-stepper-element="content"] > .w-100 > .pb-10.pb-lg-15{display:none!important}
        #zonely_stepper_form [hidden]{display:none!important}
        #zonely_stepper_form [data-zonely-stepper-element="content"].current{display:block!important}
        fieldset.sq-db-grid{margin:0;min-width:0;padding:0;border:0}
        .sq-db-tools {display:flex;flex-wrap:wrap;align-items:center;gap:12px 18px;margin-top:20px;font-size:14px;font-weight:500;line-height:1.5}
        #zonely_stepper_form .card-game-button:has(input:checked){outline:2px solid var(--sq-primary);outline-offset:2px}
        @media(max-width:520px){.sq-db-grid{gap:12px}.sq-db-tools .sq-setup-test{width:100%}}

</style>

<style nonce="<?= $nonce ?>">
.sq-install-page .sq-install-main{animation:none!important;opacity:1!important;transform:none!important}
#zonely_stepper_form .zm-step{max-width:720px;line-height:1.5;font-size:16px;font-weight:500;letter-spacing:-.02em}
#zonely_stepper_form h1{display:none}
#zonely_stepper_form form{margin:0}
#zonely_stepper_form .zm-step p{max-width:620px;color:#b6b6be;overflow-wrap:anywhere;font-size:17px;line-height:1.6}
#zonely_stepper_form .zm-step b{color:#eee}
#zonely_stepper_form label{display:block;margin:24px 0 7px;font-size:16px;font-weight:500}
#zonely_stepper_form .zm-step .form-control{box-sizing:border-box;max-width:100%!important;width:100%!important}
#zonely_stepper_form label.choice{display:flex;align-items:center;gap:12px}
#zonely_stepper_form .zm-step label.choice input[type=checkbox]{appearance:auto!important;width:19px!important;height:19px!important;min-height:0!important;min-width:19px!important;padding:0!important;margin:0!important;flex:0 0 19px;accent-color:#fff;cursor:pointer}
#zonely_stepper_form .zm-step .choice{cursor:pointer;line-height:1.5;scroll-margin-bottom:135px}
#zonely_stepper_form [hidden]{display:none!important}
#zonely_stepper_form select{appearance:auto!important;cursor:pointer;color-scheme:dark}
#zonely_stepper_form small{display:block;font-size:14px;color:#adadb6;margin-top:9px}
#zonely_stepper_form details{margin-top:24px}
#zonely_stepper_form summary{cursor:pointer;font-size:16px;font-weight:500}
#zonely_stepper_form #counts{display:grid;grid-template-columns:repeat(auto-fit,minmax(100px,1fr));gap:10px;margin-top:20px}
#counts div{background:var(--za-surface);border-radius:15px;padding:13px;font-size:14px;color:#bbb}
#counts strong{display:block;font-size:23px;color:#fff}
#zonely_stepper_form #prices label{display:grid;grid-template-columns:minmax(0,1fr) 125px;gap:12px;align-items:center;overflow-wrap:anywhere}
#prices,#warnings{max-height:32vh;overflow:auto;padding-inline-end:10px}
#warnings{color:#e4c9a8;font-size:14px;overflow-wrap:anywhere}
#zonely_stepper_form .zm-step a{text-decoration:underline;color:#ddd}
#note{font-size:16px;line-height:1.4;margin-top:20px;color:#bbb;overflow-wrap:anywhere;scroll-margin-block:170px;max-width:720px}
#note.error{color:#ffaaa2}
#note:empty{display:none}
#confirmation{scroll-margin-bottom:125px;margin-top:24px}
.sq-action-dock #prev[hidden]{display:none!important}
@media(max-width:560px){#sqInstallDynamicTitle{font-size:clamp(27px,8vw,42px);letter-spacing:-.045em;overflow-wrap:anywhere}#zonely_stepper_form .zm-step p{font-size:15px}}
#counts div{overflow-wrap:anywhere}
#zonely_stepper_form .choice,#zonely_stepper_form label,#zonely_stepper_form .zm-step p{overflow-wrap:anywhere}
html[dir="rtl"] .sq-install-head,html[dir="rtl"] .zm-step{text-align:right!important}
html[dir="rtl"] :is(.zm-step,.sq-action-dock,.sq-install-head) *{letter-spacing:normal!important}
html[dir="rtl"] .zm-step [dir="ltr"]{text-align:left!important;unicode-bidi:isolate}
html:is([lang="ar"],[lang="hi"],[lang="zh-CN"],[lang="ja"]) #sqInstallDynamicTitle{letter-spacing:normal!important;line-height:1.25!important}
#sqInstallDynamicTitle{overflow-wrap:anywhere}
@media(max-width:720px){
.sq-action-dock>div{min-width:0!important}
.sq-action-dock #prev,.sq-action-dock #next{white-space:normal!important;line-height:1.25!important;height:auto!important;min-height:52px!important;padding:10px 13px!important;overflow-wrap:anywhere}
#zonely_stepper_form .zm-step{max-width:100%!important;padding-bottom:32px}
#zonely_stepper_form #counts{grid-template-columns:repeat(auto-fit,minmax(104px,1fr))}
#sqInstallDynamicTitle{font-size:clamp(26px,7.6vw,42px)!important;line-height:1.12!important}
}
</style>
</head>
<body class="dark-theme">
<div class="sq-install-page">
<div class="sq-install-shell">
<div class="sq-install-main">
<div class="sq-install-head"><div class="d-flex flex-column-fluid">
<div><h3 class="fw-bolder text-dark display-6 sq-install-title-row">
<span id="sqInstallDynamicTitle">Zonely Migration</span></h3></div></div></div>
<div class="stepper stepper-1 d-flex flex-column flex-xl-row flex-row-fluid display-6" id="zonely_stepper" data-zonely-stepper="true">
<div class="d-flex flex-row-fluid justify-content-start align-items-start">
<div class="pt-10 w-100 w-md-400px w-xl-600px fv-plugins-bootstrap5 fv-plugins-framework" id="zonely_stepper_form">
<div class="zm-step sq-db-box">
<?php if (!$open): ?>
<form id="login">
<h1><?= labelFor('verify') ?></h1>
<p><?= labelFor('instruction') ?> <b dir="ltr">.premium2/migration-key.txt</b></p>
<label for="code"><?= labelFor('code') ?></label>
<input class="form-control form-control-solid" dir="ltr" id="code" autocomplete="one-time-code" type="password" required maxlength="64" autofocus>
<button type="submit" hidden></button>
</form>
<?php else: ?>
<form id="setup">
<h1><?= labelFor('choose') ?></h1>
<label for="provider"><?= labelFor('platform') ?></label>
<select class="form-control form-control-solid" id="provider">
<?php foreach (ZM_SOURCES as $slug => $name):?>
<option value="<?= $slug ?>"><?= $name ?></option>
<?php endforeach; ?>
</select>
<div id="online">
<label for="host"><?= labelFor('address') ?></label>
<input class="form-control form-control-solid" dir="ltr" id="host" placeholder="example.com" autocapitalize="off" autocomplete="off" spellcheck="false">
<label for="key" id="keylabel">API</label>
<input class="form-control form-control-solid" dir="ltr" id="key" type="password" maxlength="533" autocomplete="off">
<small id="help"></small>
</div>
<div id="offline" hidden>
<label for="legacy"><?= labelFor('file') ?> · JSON</label>
<input class="form-control form-control-solid" type="file" id="legacy" accept=".json">
<small id="sample" hidden><a href="data:application/json;base64,ewogICJmb3JtYXQiOiAiem9uZWx5LmN1c3RvbS52MSIsCiAgInNvdXJjZSI6ICJodHRwczovL3NvdXJjZS5leGFtcGxlIiwKICAic2V0dGluZ3MiOiB7CiAgICAibmFtZSI6ICJFeGFtcGxlIFN0b3JlIiwKICAgICJzbG9nYW4iOiAiU3RvcmUgYW5kIGNvbW11bml0eSIsCiAgICAiZGVzY3JpcHRpb24iOiAiRXhhbXBsZSBzaXRlIiwKICAgICJsb2NhbGUiOiAiZW5fVVMiLAogICAgImxvZ28iOiAiYnJhbmQvbG9nby5wbmciLAogICAgImljb24iOiAiYnJhbmQvbG9nby5wbmciLAogICAgInVzZXNTaXRlTW9uZXkiOiB0cnVlCiAgfSwKICAidGFibGVzIjogewogICAgInVzZXJzIjogWwogICAgICB7CiAgICAgICAgImlkIjogMSwKICAgICAgICAibmFtZSI6ICJFeGFtcGxlUGxheWVyIiwKICAgICAgICAiZW1haWwiOiAicGxheWVyQGV4YW1wbGUuaW52YWxpZCIsCiAgICAgICAgIm1vbmV5IjogNDAsCiAgICAgICAgImNyZWF0ZWRfYXQiOiAiMjAyNS0xMS0yOVQxMjowMDowMFoiCiAgICAgIH0KICAgIF0sCiAgICAic2hvcF9jYXRlZ29yaWVzIjogWwogICAgICB7CiAgICAgICAgImlkIjogMSwKICAgICAgICAibmFtZSI6ICJQYWNrYWdlcyIsCiAgICAgICAgInNsdWciOiAicGFja2FnZXMiLAogICAgICAgICJpc19lbmFibGVkIjogdHJ1ZQogICAgICB9CiAgICBdLAogICAgInNob3BfcGFja2FnZXMiOiBbCiAgICAgIHsKICAgICAgICAiaWQiOiAxLAogICAgICAgICJjYXRlZ29yeV9pZCI6IDEsCiAgICAgICAgIm5hbWUiOiAiVklQIiwKICAgICAgICAicHJpY2UiOiAyNSwKICAgICAgICAiaW1hZ2UiOiAidmlwLnBuZyIsCiAgICAgICAgImRlc2NyaXB0aW9uIjogIjxwPlZJUCBtZW1iZXJzaGlwPC9wPiIsCiAgICAgICAgImlzX2VuYWJsZWQiOiB0cnVlCiAgICAgIH0KICAgIF0sCiAgICAic2hvcF9wYXltZW50cyI6IFsKICAgICAgewogICAgICAgICJpZCI6IDEsCiAgICAgICAgInVzZXJfaWQiOiAxLAogICAgICAgICJzdGF0dXMiOiAiY29tcGxldGVkIiwKICAgICAgICAiY3VycmVuY3kiOiAiVFJZIiwKICAgICAgICAicHJpY2UiOiAiMjUuMDAiLAogICAgICAgICJjcmVhdGVkX2F0IjogIjIwMjUtMTEtMjlUMTM6MDA6MDBaIgogICAgICB9CiAgICBdLAogICAgInNob3BfcGF5bWVudF9pdGVtcyI6IFsKICAgICAgewogICAgICAgICJpZCI6IDEsCiAgICAgICAgInBheW1lbnRfaWQiOiAxLAogICAgICAgICJidXlhYmxlX2lkIjogMSwKICAgICAgICAiYnV5YWJsZV90eXBlIjogInNob3AucGFja2FnZXMiLAogICAgICAgICJuYW1lIjogIlZJUCIsCiAgICAgICAgInF1YW50aXR5IjogMSwKICAgICAgICAicHJpY2UiOiAiMjUuMDAiCiAgICAgIH0KICAgIF0KICB9LAogICJtZWRpYSI6IHsKICAgICJicmFuZC9sb2dvLnBuZyI6ICJpVkJPUncwS0dnb0FBQUFOU1VoRVVnQUFBQUVBQUFBQkNBUUFBQUMxSEF3Q0FBQUFDMGxFUVZSNDJtUDgveDhBQXdNQ0FPK2pCdjhBQUFBQVNVVk9SSzVDWUlJPSIsCiAgICAicG9zdHMva2FwYWsucG5nIjogImlWQk9SdzBLR2dvQUFBQU5TVWhFVWdBQUFBRUFBQUFCQ0FRQUFBQzFIQXdDQUFBQUMwbEVRVlI0Mm1QOC94OEFBd01DQU8rakJ2OEFBQUFBU1VWT1JLNUNZSUk9IiwKICAgICJwYWNrYWdlcy92aXAucG5nIjogImlWQk9SdzBLR2dvQUFBQU5TVWhFVWdBQUFBRUFBQUFCQ0FRQUFBQzFIQXdDQUFBQUMwbEVRVlI0Mm1QOC94OEFBd01DQU8rakJ2OEFBQUFBU1VWT1JLNUNZSUk9IgogIH0KfQo=" download="example-site.json"><?= labelFor('example') ?></a></small>
</div>
<div id="historyBox" hidden><label for="history">LeaderOS · history.json (<?= labelFor('optional') ?>)</label><input class="form-control form-control-solid" id="history" type="file" accept=".json"></div>
<label id="fileChoice" class="choice" hidden><input type="checkbox" id="fromFile"><?= labelFor('fromFile') ?></label>
<details><summary><?= labelFor('destination') ?></summary>
<label for="game"><?= labelFor('game') ?></label><select class="form-control form-control-solid" id="game">
<?php foreach (['minecraft','fivem','gtavi','hytale','roblox','csgo','rust','arksurvival','garrysmod','unturned','other'] as $game): ?>
<option value="<?= $game ?>"><?= $game === 'other' ? labelFor('other') : ucfirst($game) ?></option>
<?php endforeach; ?></select>
<label for="editor"><?= labelFor('editor') ?></label><input class="form-control form-control-solid" id="editor" autocomplete="off" placeholder="<?= labelFor('first') ?>">
</details>
<button type="submit" hidden></button>
</form>
<form id="review" hidden>
<h1><?= labelFor('review') ?></h1>
<p dir="ltr" id="from"></p>
<div id="counts"></div>
<details id="warningBox"><summary id="warningCount"></summary><ol id="warnings"></ol></details>
<div id="mapping" hidden>
<p><?= labelFor('pricing') ?></p>
<div id="prices"></div>
<label class="choice"><input id="manual" type="checkbox"><?= labelFor('manual') ?></label>
</div>
<div id="confirmation" hidden>
<p dir="auto" id="destination"></p>
<label class="choice"><input type="checkbox" id="backup"><?= labelFor('backup') ?></label>
</div>
<button type="submit" hidden></button>
</form>
<section id="done" hidden><h1><?= labelFor('verified') ?></h1>
<p id="result"></p>
<p id="finished"></p>
</section>
<?php endif; ?>
<div role="status" aria-live="polite" id="note"></div>
</div></div></div></div></div></div></div>
<div class="sq-action-dock">
<div><button type="button" class="btn btn-lg btn-light-info" data-zonely-stepper-action="previous" id="prev" hidden></button></div>
<div><button type="button" class="btn btn-lg btn-light-info" data-zonely-stepper-action="next" id="next"></button></div>
</div>
<script nonce="<?= $nonce ?>" type="module">
<?php
    echo 'const ZM_I18N = ', json_encode(ZM_TEXT[$language], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), ";\n";
    echo <<<'ZONELY_JS'
var csrf = document.querySelector('meta[name="csrf"]').content;
var $ = (id3) => document.getElementById(id3);
var t = (key) => ZM_I18N[key] ?? ZM_I18N.failure;
var note = (text2) => {
  $("note").textContent = text2;
};
var id = "";
var requests = 0;
var currentManifest;
var encoder = new TextEncoder();
var decoder = new TextDecoder();
async function api(action, data = {}, headers = {}, signal) {
  const response = await fetch(location.pathname, {
    method: "POST",
    cache: "no-store",
    credentials: "same-origin",
    redirect: "error",
    signal,
    headers: {
      "Content-Type": "application/octet-stream",
      "X-Migration-Token": csrf,
      "X-Migration-Action": action,
      "X-Migration-Job": id,
      ...headers
    },
    body: data instanceof Uint8Array ? data : JSON.stringify(data)
  });
  if (response.headers.has("X-Source-Status")) {
    const status = Number(response.headers.get("X-Source-Status"));
    return { status, ok: status >= 200 && status < 300, body: response.body };
  }
  const result = await response.json().catch(() => null);
  if (!result || !response.ok || result.error) throw new Error(result?.error || t("request"));
  return result;
}
async function start(provider, host) {
  requests = 0;
  currentManifest = null;
  id = (await api("begin", { provider, host })).id;
}
async function source(url, options = {}) {
  const headers = options.headers || {};
  if (url.protocol !== "https:" || url.port || url.username || url.password)
    throw new Error(t("domain"));
  url.hash = "";
  note(t("reading") + " · " + ++requests);
  return api("fetch", { url: url.href, method: options.method || "GET", headers }, {}, options.signal);
}
var Buffer = class _Buffer extends Uint8Array {
  static byteLength(s) {
    return encoder.encode(s).length;
  }
  static from(data, format) {
    if (format === "hex") return new _Buffer(data.match(/../g).map((x) => parseInt(x, 16)));
    if (format === "base64") return new _Buffer(Uint8Array.from(atob(data), (c) => c.charCodeAt(0)));
    return new _Buffer(typeof data === "string" ? encoder.encode(data) : data);
  }
  static concat(parts, size) {
    const buf = new _Buffer(size);
    let pos = 0;
    for (const part of parts) {
      buf.set(part, pos);
      pos += part.length;
    }
    return buf;
  }
  equals(other) {
    return this.length === other.length && this.every((n, i) => other[i] === n);
  }
  toString(format) {
    if (format === "base64") {
      let out = "";
      for (let i = 0; i < this.length; i += 16384) out += String.fromCharCode(...this.subarray(i, i + 16384));
      return btoa(out);
    }
    return decoder.decode(this);
  }
};
async function sha(data) {
  const raw = typeof data === "string" ? encoder.encode(data) : data;
  return Array.from(new Uint8Array(await crypto.subtle.digest("SHA-256", raw)), (b) => b.toString(16).padStart(2, "0")).join("");
}
var join = (...parts) => parts.filter(Boolean).join("/");
var resolve = (dir) => dir;
var mkdtemp = async () => "bundle";
var mkdir = async () => {
};
var manifest = () => currentManifest;
async function writeFile(path, data) {
  if (path === "bundle/manifest.json") {
    currentManifest = JSON.parse(data);
    return;
  }
  if (!/^bundle\/media\/[a-f0-9]{64}\.(png|jpg|gif|webp|ico)$/.test(path)) throw new Error(t("image"));
  await upload(path.slice(7), data);
}
async function upload(name, data) {
  const buf = typeof data === "string" ? encoder.encode(data) : data;
  const digest = await sha(buf);
  const part = 384 * 1024;
  for (let off = 0; off < buf.length; off += part) {
    await api("upload", buf.subarray(off, off + part), {
      "X-Migration-File": name,
      "X-Migration-Offset": String(off),
      "X-Migration-Digest": digest,
      "X-Migration-Final": off + part >= buf.length ? "1" : "0"
    });
  }
}

var maxBytes = 8 * 1024 * 1024;
var maxRequests = 2e3;
function escapeHtml(value) {
  return value.replace(/[&<>"']/g, (character) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;"
  })[character]);
}
function imageExtension(bytes) {
  if (bytes.subarray(0, 8).equals(Buffer.from("89504e470d0a1a0a", "hex"))) return "png";
  if (bytes.subarray(0, 3).equals(Buffer.from("ffd8ff", "hex"))) return "jpg";
  if (/^GIF8[79]a$/.test(bytes.subarray(0, 6).toString())) return "gif";
  if (bytes.subarray(0, 4).toString() === "RIFF" && bytes.subarray(8, 12).toString() === "WEBP") return "webp";
  if (bytes.subarray(0, 4).equals(Buffer.from("00000100", "hex"))) return "ico";
  throw new Error("Unsupported image format.");
}
async function readBounded(response) {
  if (!response.body) throw new Error("Missing response body.");
  const reader = response.body.getReader();
  const chunks = [];
  let size = 0;
  try {
    for (; ; ) {
      const { done, value } = await reader.read();
      if (done) return Buffer.concat(chunks, size);
      size += value.byteLength;
      if (size > maxBytes) throw new Error("Response exceeds 8 MiB.");
      chunks.push(value);
    }
  } finally {
    await reader.cancel().catch(() => {
    });
    reader.releaseLock();
  }
}
async function stageLeaderOsHeadless(siteUrl, outputRoot, {
  apiKey,
  fetcher = fetch,
  signal,
  maxTotalBytes = Infinity,
  allowExternalImages = false
} = {}) {
  const origin = new URL(siteUrl);
  if (!["http:", "https:"].includes(origin.protocol) || origin.username || origin.password || origin.pathname !== "/" || origin.search || origin.hash) {
    throw new Error("Enter the LeaderOS site URL.");
  }
  const output = await mkdtemp(join(resolve(outputRoot), "leaderos-headless-"));
  const mediaDir = join(output, "media");
  await mkdir(mediaDir);
  const mediaCache = new Map();
  const storedFiles = new Set();
  const warnings = [];
  let requestCount = 0;
  let totalBytes = 0;
  let overBudget = false;
  async function request(url, headers) {
    if (++requestCount > maxRequests) throw new Error("Request limit exceeded.");
    const timeout = AbortSignal.timeout(12e3);
    const response = await fetcher(url, { headers, redirect: "error", signal: signal ? AbortSignal.any([timeout, signal]) : timeout });
    if (!response.ok) {
      await response.body?.cancel();
      throw Object.assign(new Error(`HTTP ${response.status}`), { status: response.status });
    }
    const bytes = await readBounded(response);
    totalBytes += bytes.length;
    overBudget = totalBytes > maxTotalBytes;
    if (overBudget) throw new Error("Source package too large.");
    return bytes;
  }
  async function api2(path) {
    const headers = apiKey ? { "X-LeaderOS-Key": apiKey } : void 0;
    const body = JSON.parse((await request(new URL(`/headless/v1${path}`, origin), headers)).toString("utf8"));
    if (body?.success !== true || body.data == null) throw new Error(`Unexpected Headless response at ${path}`);
    return body;
  }
  async function optionalApi(path, record) {
    try {
      return await api2(path);
    } catch (error) {
      if (![401, 403, 404].includes(error.status)) throw error;
      warnings.push({ record, reason: error.message });
      return null;
    }
  }
  async function* pages(path, record) {
    for (let page = 1, lastPage = 1; page <= lastPage; page++) {
      const result = record ? await optionalApi(`${path}?page=${page}`, record) : await api2(`${path}?page=${page}`);
      if (!result) return;
      lastPage = result.meta?.pagination?.lastPage ?? 1;
      if (!Number.isSafeInteger(lastPage) || lastPage < 1 || lastPage > maxRequests) {
        throw new Error(`Invalid Headless page count at ${path}`);
      }
      yield result.data;
    }
  }
  async function image(reference, label) {
    if (!reference) return null;
    try {
      const url = new URL(reference, origin);
      const external2 = url.origin !== origin.origin;
      if (url.username || url.password || external2 && (!allowExternalImages || url.protocol !== "https:" || url.port)) {
        throw new Error("Image is on another domain.");
      }
      url.hash = "";
      if (!mediaCache.has(url.href)) {
        mediaCache.set(url.href, (async () => {
          const bytes = await request(url);
          const extension = imageExtension(bytes);
          const name = await sha(bytes);
          const filename = `${name}.${extension}`;
          const relativePath = `media/${filename}`;
          if (!storedFiles.has(relativePath)) {
            await writeFile(join(mediaDir, filename), bytes, { flag: "wx" });
            storedFiles.add(relativePath);
          }
          return { name, extension };
        })());
      }
      return await mediaCache.get(url.href);
    } catch (error) {
      warnings.push({ record: label, reason: error.message });
      return null;
    }
  }
  function imageColumns(asset) {
    return { image_id: asset?.name ?? null, image_type: asset?.extension ?? null };
  }
  async function inlineImages(html, record) {
    const sources = new Set();
    for (const match of (html ?? "").matchAll(/<img\b[^>]*?\ssrc\s*=\s*(?:"([^"]*)"|'([^']*)')/gi)) {
      sources.add(match[1] ?? match[2]);
    }
    const files = [];
    for (const source2 of sources) {
      const asset = await image(source2.replaceAll("&amp;", "&"), record);
      if (asset) files.push({ source: source2, file: `media/${asset.name}.${asset.extension}` });
    }
    return files;
  }
  function navigation(items) {
    const entries = [];
    function visit(nodes, parentSourcePath = null) {
      nodes.forEach((item, index) => {
        const sourcePath = parentSourcePath ? `${parentSourcePath}.${index}` : String(index);
        entries.push({
          sourcePath,
          parentSourcePath,
          title: item.title,
          link: item.url ?? null,
          sourceRoute: item.route ?? null,
          icon: item.icon ?? null,
          target: Number(item.tab) === 1 ? "_blank" : "_self",
          row_order: index
        });
        visit(item.children ?? [], sourcePath);
      });
    }
    visit(items ?? []);
    return entries;
  }
  const { data: bootstrap } = await api2("/site/bootstrap");
  const config = bootstrap.config;
  if (!config?.name) throw new Error("Missing Headless site title.");
  const logo = await image(config.logo, "site:logo");
  const favicon = await image(config.favicon, "site:favicon");
  const sourceSettings = config.settings ?? {};
  const publicLinks = {
    facebook: [sourceSettings.facebookUrl, sourceSettings.footerFacebook],
    twitter: [sourceSettings.xUrl, sourceSettings.footerTwitter],
    instagram: [sourceSettings.instagramUrl, sourceSettings.footerInstagram],
    youtube: [sourceSettings.youtubeUrl, sourceSettings.footerYoutube],
    discord: [sourceSettings.discordUrl, sourceSettings.footerDiscord],
    whatsapp: [sourceSettings.footerWhatsapp]
  };
  const rows = {
    settings: {
      team: config.name,
      slogan: config.slogan ?? "",
      desc: config.description ?? "",
      logo: logo?.name ?? null,
      logoType: logo?.extension ?? null,
      favicon: favicon?.name ?? null,
      faviconType: favicon?.extension ?? null,
      tags: typeof sourceSettings.siteTags === "string" ? sourceSettings.siteTags : null,
      socialLinks: Object.fromEntries(Object.entries(publicLinks).map(([field, candidates]) => [field, candidates.filter((value) => typeof value === "string")]))
    },
    productcategories: [],
    products: [],
    broadcastscategories: [],
    broadcasts: [],
    menus: navigation(bootstrap.header),
    footermenus: navigation(bootstrap.footer),
    specialpages: [],
    suggestionscategories: [],
    suggestions: [],
    suggessionsmessages: [],
    consultationssections: [],
    consultations: [],
    consultationsmessages: [],
    broadcastscomments: [],
    broadcaststags: [],
    helptopics: [],
    helpcenter: [],
    vote_sites: [],
    games: [],
    sliders: []
  };
  const turnstile = config.captcha?.provider === "turnstile" ? {
    target: "settings",
    requestedStatus: config.captcha.enabled ? 1 : 0,
    turnstilesitekey: config.captcha.siteKey ?? null,
    sourcePages: config.captcha.pages ?? {},
    requiresTargetSecret: Boolean(config.captcha.enabled)
  } : null;
  const siteAnnouncements = (bootstrap.announcements ?? []).map(({ id: id3, title, url }) => ({
    sourceId: id3,
    title: title ?? null,
    url: url ?? null
  }));
  const { data: store } = await api2("/store");
  const categories = new Map();
  const products = new Map();
  async function category(summary) {
    if (categories.has(summary.id)) return;
    const { data } = await api2(`/store/categories/${encodeURIComponent(summary.slug)}`);
    const source2 = data.category;
    if (source2?.id !== summary.id) throw new Error("Headless category ID mismatch.");
    categories.set(source2.id, source2);
    rows.productcategories.push({
      sourceId: source2.id,
      parentSourceId: source2.parentId ?? null,
      name: source2.name,
      slug: source2.slug,
      ...imageColumns(await image(source2.image, `category:${source2.id}`))
    });
    for (const product of [...data.products, ...data.tierList?.tiers ?? []]) {
      if (products.has(product.id)) continue;
      const { data: detail } = await api2(`/store/products/${encodeURIComponent(product.id)}`);
      if (detail.id !== product.id) {
        throw new Error("Headless product ID mismatch.");
      }
      products.set(detail.id, detail);
      rows.products.push({
        sourceId: detail.id,
        categorySourceId: detail.categoryId,
        name: detail.name,
        details: detail.details,
        price: detail.price,
        discountedPrice: detail.discountedPrice,
        stock: detail.stock,
        duration: detail.duration,
        inlineMedia: await inlineImages(detail.details, `product:${detail.id}`),
        ...imageColumns(await image(detail.image, `product:${detail.id}`))
      });
    }
    for (const child of data.subcategories) await category(child);
  }
  for (const summary of store.categories) await category(summary);
  for (const product of rows.products) {
    if (!categories.has(product.categorySourceId)) {
      warnings.push({ record: `product:${product.sourceId}`, reason: "Product category unavailable through Headless." });
    }
  }
  const posts = new Set();
  const blogCategories = new Set();
  const blogTags = new Set();
  function rememberBlogCategory(group) {
    if (group && !blogCategories.has(group.id)) {
      blogCategories.add(group.id);
      rows.broadcastscategories.push({ sourceId: group.id, name: group.name, slug: group.slug });
    }
  }
  async function importPosts(list, fallbackCategory) {
    for (const summary of list) {
      if (posts.has(summary.id)) continue;
      posts.add(summary.id);
      const result = await optionalApi(`/blog/posts/${encodeURIComponent(summary.slug)}`, `blog:post:${summary.id}`);
      if (!result) continue;
      const { data } = result;
      if (data.id !== summary.id || typeof data.content !== "string") {
        throw new Error("Headless news ID or content mismatch.");
      }
      const group = data.category ?? summary.category ?? fallbackCategory;
      rememberBlogCategory(group);
      rows.broadcasts.push({
        sourceId: data.id,
        categorySourceId: group?.id ?? null,
        authorSourceId: data.author?.id ?? null,
        title: data.title,
        slug: data.slug,
        content: data.content,
        views: data.views ?? 0,
        created_at: data.createdAt ?? null,
        updated_at: data.updatedAt ?? null,
        inlineMedia: await inlineImages(data.content, `blog:${data.id}`),
        ...imageColumns(await image(data.image, `blog:${data.id}`))
      });
      for (const comment of data.comments ?? []) {
        rows.broadcastscomments.push({
          sourceId: comment.id,
          broadcastSourceId: data.id,
          authorSourceId: comment.author?.id ?? null,
          message: comment.message,
          created_at: comment.createdAt ?? null,
          inlineMedia: await inlineImages(comment.message, `blog-comment:${comment.id}`)
        });
      }
      for (const tag of data.tags ?? []) {
        blogTags.add(tag.slug);
        rows.broadcaststags.push({ sourceId: `${data.id}:${tag.slug}`, broadcastSourceId: data.id, name: tag.name, slug: tag.slug });
      }
    }
  }
  for await (const list of pages("/blog/posts", "blog")) await importPosts(list);
  const home = await optionalApi("/home", "home");
  await importPosts(home?.data.posts ?? []);
  for (const [index, slide] of (home?.data.slider ?? []).entries()) {
    const cover = await image(slide.image, `home:slide:${slide.id}`);
    if (!cover) continue;
    rows.sliders.push({
      sourceId: slide.id,
      row_order: index + 1,
      name: slide.title,
      content: slide.content ?? "",
      url: slide.url ?? null,
      inlineMedia: await inlineImages(slide.content, `home:slide:${slide.id}`),
      ...imageColumns(cover)
    });
  }
  const sitemap = await optionalApi("/sitemap", "pages:sitemap");
  function sitemapSlugs(route) {
    return new Set((sitemap?.data ?? []).filter((entry) => entry.route === route && typeof entry.params?.slug === "string").map((entry) => entry.params.slug));
  }
  for (const slug of sitemapSlugs("blog.categories.show")) {
    for await (const list of pages(`/blog/categories/${encodeURIComponent(slug)}`, `blog:category:${slug}`)) {
      if (list.category?.slug !== slug) throw new Error("Headless news category mismatch.");
      rememberBlogCategory(list.category);
      await importPosts(list.posts, list.category);
    }
  }
  for (const slug of blogTags) {
    for await (const list of pages(`/blog/tags/${encodeURIComponent(slug)}`, `blog:tag:${slug}`)) {
      if (list.tag?.slug !== slug) throw new Error("Headless news tag mismatch.");
      await importPosts(list.posts);
    }
  }
  for (const slug of sitemapSlugs("pages.show")) {
    const result = await optionalApi(`/pages/${encodeURIComponent(slug)}`, `page:${slug}`);
    if (!result) continue;
    const data = result.data;
    rows.specialpages.push({
      sourceId: data.id,
      name: data.title,
      tag: data.slug,
      content: data.content,
      created_at: data.createdAt ?? null,
      inlineMedia: await inlineImages(data.content, `page:${slug}`)
    });
  }
  const help = await optionalApi("/help", "help");
  const helpSlugs = new Set();
  const articleIds = new Set();
  for (const topic of help?.data.topics ?? []) {
    if (helpSlugs.has(topic.slug)) continue;
    helpSlugs.add(topic.slug);
    const result = await optionalApi(`/help/topics/${encodeURIComponent(topic.slug)}`, `help-topic:${topic.slug}`);
    if (!result) continue;
    const data = result.data;
    rows.helptopics.push({
      sourceId: topic.slug,
      name: data.name,
      slug: data.slug,
      description: data.description ?? "",
      ...imageColumns(await image(data.image, `help-topic:${topic.slug}`))
    });
    for (const summary of data.articles) {
      if (articleIds.has(summary.id)) continue;
      const detail = await optionalApi(`/help/articles/${encodeURIComponent(summary.id)}`, `help-article:${summary.id}`);
      if (!detail) continue;
      const article = detail.data;
      if (article.id !== summary.id || article.topic?.slug !== topic.slug) {
        throw new Error("Headless help article or section ID mismatch.");
      }
      articleIds.add(article.id);
      rows.helpcenter.push({
        sourceId: article.id,
        topicSourceId: topic.slug,
        title: article.title,
        slug: article.slug,
        content: article.content,
        views: article.views ?? 0,
        likes: article.likesCount ?? 0,
        dislikes: article.dislikesCount ?? 0,
        created_at: article.createdAt ?? null,
        updated_at: article.updatedAt ?? null,
        inlineMedia: await inlineImages(article.content, `help-article:${article.id}`)
      });
    }
  }
  const downloads = await optionalApi("/downloads", "downloads");
  for (const summary of downloads?.data ?? []) {
    const result = await optionalApi(`/downloads/${encodeURIComponent(summary.id)}`, `download:${summary.id}`);
    if (!result) continue;
    const data = result.data;
    if (data.id !== summary.id) throw new Error("Headless download ID mismatch.");
    rows.specialpages.push({
      sourceId: `download:${data.id}`,
      name: data.name,
      tag: `download-${data.slug}`,
      content: data.content ?? "",
      downloadUrl: data.downloadUrl ?? null,
      inlineMedia: await inlineImages(data.content, `download:${data.id}`)
    });
  }
  const vote = await optionalApi("/vote", "vote");
  for (const entry of vote?.data.links ?? []) {
    rows.vote_sites.push({ sourceId: entry.id, name: entry.name, url_template: entry.link });
  }
  const redirects = await optionalApi("/site/redirects", "site:redirects");
  const changelog = await optionalApi("/changelog", "changelog");
  const changelogs = [];
  const changelogTags = new Map((changelog?.data.tags ?? []).map((tag) => [tag.id, tag]));
  for (const summary of changelog?.data.changelogs ?? []) {
    const result = await optionalApi(`/changelog/${encodeURIComponent(summary.id)}`, `changelog:${summary.id}`);
    const entry = result ? result.data.changelog : summary;
    if (entry?.id !== summary.id) throw new Error("Headless release ID mismatch.");
    for (const tag of result?.data.tags ?? []) changelogTags.set(tag.id, tag);
    changelogs.push(entry);
  }
  if (changelogs.length) {
    const categorySourceId = "leaderos:changelog";
    rows.broadcastscategories.push({ sourceId: categorySourceId, name: "Release notes", slug: "leaderos-surum-notlari" });
    for (const entry of changelogs) {
      const sourceId = `changelog:${entry.id}`;
      const items = entry.items ?? [];
      const content = items.map((item) => {
        const heading = item.tag ? `<h3>${escapeHtml(item.tag)}</h3>` : "";
        return heading + (item.content ?? "");
      }).join("");
      rows.broadcasts.push({
        sourceId,
        categorySourceId,
        title: entry.title,
        slug: `leaderos-surum-${entry.id}`,
        content,
        views: 0,
        created_at: entry.createdAt ?? null,
        inlineMedia: await inlineImages(content, sourceId),
        ...imageColumns(null)
      });
      const tags = new Map(items.filter((item) => item.tag).map((item) => [item.tagId, item.tag]));
      for (const [id3, name] of tags) {
        rows.broadcaststags.push({ sourceId: `${sourceId}:${id3}`, broadcastSourceId: sourceId, name, slug: `leaderos-surum-etiket-${id3}` });
      }
    }
  }
  const announcements = siteAnnouncements.filter((entry) => typeof entry.title === "string" && entry.title.trim());
  if (announcements.length) {
    const categorySourceId = "leaderos:site-announcements";
    rows.broadcastscategories.push({ sourceId: categorySourceId, name: "Site announcements", slug: "leaderos-site-duyurulari" });
    for (const entry of announcements) {
      rows.broadcasts.push({
        sourceId: `site-announcement:${entry.sourceId}`,
        categorySourceId,
        title: entry.title,
        slug: `leaderos-site-duyuru-${entry.sourceId}`,
        views: 0,
        content: `<p>${escapeHtml(entry.title)}</p>`,
        announcementLink: entry.url,
        ...imageColumns(null)
      });
    }
  }
  const applications = await optionalApi("/applications/forms", "applications:forms");
  const staff = await optionalApi("/staff", "staff");
  const play = await optionalApi("/play", "play");
  const leaderboardIndex = await optionalApi("/leaderboards", "leaderboards");
  const leaderboardDetails = [];
  for (const server of leaderboardIndex?.data.servers ?? []) {
    const detail = await optionalApi(`/leaderboards/${encodeURIComponent(server.slug)}`, `leaderboard:${server.slug}`);
    if (detail) leaderboardDetails.push({ slug: server.slug, ...detail.data });
  }
  const gamingNight = await optionalApi("/gaming-night", "gaming-night");
  const gamingNightSettings = config.modules?.gaming_night?.settings;
  const gamingNightSchedule = config.modules?.gaming_night?.active && gamingNightSettings ? {
    day: typeof gamingNightSettings.day === "string" ? gamingNightSettings.day : null,
    start: gamingNightSettings.start ?? null,
    end: gamingNightSettings.end ?? null,
    timezone: typeof config.settings?.timezone === "string" ? config.settings.timezone : null
  } : null;
  const gamingNightDetails = [];
  for (const product of gamingNight?.data.products ?? []) {
    const detail = await optionalApi(`/gaming-night/products/${encodeURIComponent(product.id)}`, `gaming-night:product:${product.id}`);
    if (detail) gamingNightDetails.push(detail.data);
  }
  const punishments = await optionalApi("/punishments", "punishments");
  const punishmentHistory = {};
  if (punishments?.data.available) {
    for (const type of new Set(punishments.data.types ?? [])) {
      if (!["bans", "mutes", "kicks", "warnings"].includes(type)) continue;
      punishmentHistory[type] = [];
      for await (const list of pages(`/punishments/${type}`, `punishments:${type}`)) {
        for (const punishment of list) punishmentHistory[type].push(punishment);
      }
    }
  }
  const games = await optionalApi("/games", "games");
  for (const summary of games?.data ?? []) {
    const result = await optionalApi(`/games/${encodeURIComponent(summary.slug)}`, `game:${summary.slug}`);
    if (!result) continue;
    const data = result.data.game;
    if (data?.id !== summary.id) throw new Error("Headless game ID mismatch.");
    rows.games.push({
      sourceId: data.id,
      name: data.title,
      content: data.content ?? "",
      created_at: data.createdAt ?? null,
      inlineMedia: await inlineImages(data.content, `game:${data.id}`),
      ...imageColumns(await image(data.image, `game:${data.id}`))
    });
  }
  const publicAuthors = new Map();
  const publicRoles = new Map();
  function rememberRole(role) {
    if (!Number.isSafeInteger(role?.id) || role.id < 1 || typeof role.name !== "string") return null;
    publicRoles.set(role.id, { sourceId: role.id, name: role.name, slug: role.slug ?? null });
    return role.id;
  }
  for (const role of bootstrap.roles ?? []) rememberRole(role);
  for await (const list of pages("/members", "members")) {
    for (const member of list) {
      publicAuthors.set(member.id, {
        sourceId: member.id,
        username: member.username,
        displayName: member.displayName ?? null,
        primaryRoleSourceId: rememberRole(member.primaryRole),
        avatar: await image(member.avatar, `member:${member.id}`)
      });
    }
  }
  const review2 = {
    redirects: redirects?.data ?? [],
    changelogs,
    changelogTags: [...changelogTags.values()],
    voteDescription: vote?.data.description ?? null,
    applications: applications?.data ?? null,
    staff: staff?.data ?? null,
    play: play?.data ?? null,
    leaderboards: leaderboardIndex ? { index: leaderboardIndex.data, details: leaderboardDetails } : null,
    gamingNight: gamingNight ? { event: gamingNight.data, products: gamingNightDetails, schedule: gamingNightSchedule } : null,
    punishments: punishments ? { index: punishments.data, history: punishmentHistory } : null
  };
  const suggestionIds = new Set();
  const suggestionCategoryIds = new Set();
  async function importSuggestions(list, fallbackCategory) {
    for (const group of [...list.categories ?? [], ...fallbackCategory ? [fallbackCategory] : []]) {
      if (suggestionCategoryIds.has(group.id)) continue;
      suggestionCategoryIds.add(group.id);
      rows.suggestionscategories.push({ sourceId: group.id, name: group.name, slug: group.slug });
    }
    for (const summary of list.suggestions) {
      if (suggestionIds.has(summary.id)) continue;
      suggestionIds.add(summary.id);
      const result = await optionalApi(`/suggestions/${summary.id}`, `suggestion:${summary.id}`);
      if (!result) continue;
      const data = result.data;
      if (data.id !== summary.id) throw new Error("Headless suggestion ID mismatch.");
      const categorySourceId = data.category?.id ?? data.categoryId ?? fallbackCategory?.id ?? null;
      rows.suggestions.push({
        sourceId: data.id,
        categorySourceId,
        authorSourceId: data.author?.id ?? null,
        name: data.title,
        slug: data.slug,
        content: data.content,
        views: data.views,
        likes: data.likes,
        dislikes: data.dislikes,
        created_at: data.createdAt ?? null,
        updated_at: data.updatedAt ?? null,
        inlineMedia: await inlineImages(data.content, `suggestion:${data.id}`)
      });
      for (const reply of data.replies) {
        rows.suggessionsmessages.push({
          sourceId: reply.id,
          suggestionSourceId: data.id,
          authorSourceId: reply.author?.id ?? null,
          message: reply.message,
          created_at: reply.createdAt ?? null,
          updates_at: reply.updatedAt ?? null,
          inlineMedia: await inlineImages(reply.message, `suggestion-reply:${reply.id}`)
        });
      }
    }
  }
  for await (const list of pages("/suggestions", "suggestions")) await importSuggestions(list);
  for (const slug of sitemapSlugs("suggestions.categories.show")) {
    for await (const list of pages(`/suggestions/categories/${encodeURIComponent(slug)}`, `suggestion:category:${slug}`)) {
      if (list.category?.slug !== slug) throw new Error("Headless suggestion category mismatch.");
      await importSuggestions(list, list.category);
    }
  }
  const forum = { target: "consultations", threadFlags: [] };
  const forumIndex = await optionalApi("/forum", "forum");
  const forumCategoryIds = new Set();
  const threadIds = new Set();
  const replyIds = new Set();
  async function forumThread(summary, categoryId) {
    if (threadIds.has(summary.id)) return;
    if (summary.categoryId !== categoryId) return;
    threadIds.add(summary.id);
    let first = true;
    for await (const thread of pages(`/forum/threads/${summary.id}`, `forum-thread:${summary.id}`)) {
      if (thread.id !== summary.id || thread.categoryId !== categoryId) {
        throw new Error("Headless thread or section ID mismatch.");
      }
      if (first) {
        rows.consultations.push({
          sourceId: thread.id,
          categorySourceId: thread.categoryId,
          authorSourceId: thread.author?.id ?? null,
          name: thread.title,
          slug: thread.slug,
          content: thread.content,
          views: thread.views ?? 0,
          created_at: thread.createdAt ?? null,
          updated_at: thread.updatedAt ?? null,
          inlineMedia: await inlineImages(thread.content, `forum-thread:${thread.id}`)
        });
        if (thread.isPinned || thread.isLocked) {
          forum.threadFlags.push({ sourceId: thread.id, isPinned: Boolean(thread.isPinned), isLocked: Boolean(thread.isLocked) });
        }
        first = false;
      }
      for (const reply of thread.replies) {
        if (replyIds.has(reply.id)) continue;
        replyIds.add(reply.id);
        rows.consultationsmessages.push({
          sourceId: reply.id,
          consultationSourceId: thread.id,
          authorSourceId: reply.author?.id ?? null,
          message: reply.message,
          created_at: reply.createdAt ?? null,
          updated_at: reply.updatedAt ?? null,
          inlineMedia: await inlineImages(reply.message, `forum-reply:${reply.id}`)
        });
      }
    }
  }
  async function forumCategory(summary) {
    if (forumCategoryIds.has(summary.id)) return;
    forumCategoryIds.add(summary.id);
    let first = true;
    for await (const data of pages(`/forum/categories/${summary.id}`, `forum-category:${summary.id}`)) {
      const section = data.category;
      if (section.id !== summary.id) throw new Error("Headless forum section ID mismatch.");
      if (first) {
        rows.consultationssections.push({
          sourceId: section.id,
          parentSourceId: section.parentId ?? null,
          name: section.name,
          slug: section.slug,
          content: section.description ?? null,
          ...imageColumns(await image(section.image, `forum-category:${section.id}`))
        });
        first = false;
      }
      for (const thread of [...data.pinnedThreads, ...data.threads]) await forumThread(thread, section.id);
      for (const child of data.category.subcategories ?? []) await forumCategory(child);
    }
    if (!first) {
      for (const child of summary.subcategories ?? []) await forumCategory(child);
    }
  }
  for (const summary of forumIndex?.data.categories ?? []) await forumCategory(summary);
  const authorIds = new Set();
  for (const table of ["broadcasts", "broadcastscomments", "suggestions", "suggessionsmessages", "consultations", "consultationsmessages"]) {
    for (const row of rows[table]) {
      if (Number.isSafeInteger(row.authorSourceId) && row.authorSourceId > 0) authorIds.add(row.authorSourceId);
    }
  }
  for (const role of staff?.data ?? []) {
    for (const member of role.members ?? []) {
      if (Number.isSafeInteger(member.id) && member.id > 0) authorIds.add(member.id);
    }
  }
  let inspectedAuthors = 0;
  for (const id3 of authorIds) {
    if (requestCount + 2 > maxRequests) break;
    const result = await optionalApi(`/members/${id3}`, `member:roles:${id3}`);
    inspectedAuthors++;
    if (!result) continue;
    const member = result.data;
    if (member.id !== id3 || typeof member.username !== "string") throw new Error("Headless author ID mismatch.");
    const previous = publicAuthors.get(id3);
    const primaryRoleSourceId = rememberRole(member.primaryRole) ?? previous?.primaryRoleSourceId ?? null;
    const roleSourceIds = new Set((member.roles ?? []).map(rememberRole).filter((role) => role !== null));
    if (primaryRoleSourceId !== null) roleSourceIds.add(primaryRoleSourceId);
    publicAuthors.set(id3, {
      sourceId: id3,
      username: member.username,
      displayName: member.displayName ?? previous?.displayName ?? null,
      avatar: previous?.avatar ?? await image(member.avatar, `member:${id3}`),
      primaryRoleSourceId,
      roleSourceIds: [...roleSourceIds]
    });
  }
  if (inspectedAuthors < authorIds.size) {
    warnings.push({ record: "members:roles", reason: `Request limit reached for ${authorIds.size - inspectedAuthors} accounts.` });
  }
  const serverIP = [config.game?.serverIP, play?.data.serverIP].find((value) => typeof value === "string" && value.trim()) ?? "";
  const manifest2 = {
    source: origin.origin,
    mode: "local-staging",
    rows,
    turnstile,
    siteAnnouncements,
    forum,
    review: review2,
    bootstrap: {
      locale: typeof bootstrap.locale === "string" ? bootstrap.locale : null,
      config: {
        name: config.name,
        game: { serverIP }
      }
    },
    publicAuthors: [...publicAuthors.values()],
    publicRoles: [...publicRoles.values()],
    accountHistory: {
      status: "requires-authorized-export",
      datasets: ["accounts", "balances", "creditHistory", "orders", "purchasedProducts", "subscriptions", "supportTickets", "roleMemberships"]
    },
    mediaFiles: [...storedFiles].sort(),
    warnings
  };
  signal?.throwIfAborted();
  if (overBudget) throw new Error("Source package too large.");
  await writeFile(join(output, "manifest.json"), JSON.stringify(manifest2, null, 2) + "\n", { flag: "wx" });
  return { output, manifest: manifest2 };
}

var azuriomPackageLimit = 12 * 1024 * 1024 + 2;
var emptyRows = [
  "productcategories",
  "products",
  "broadcastscategories",
  "broadcasts",
  "menus",
  "footermenus",
  "specialpages",
  "suggestionscategories",
  "suggestions",
  "suggessionsmessages",
  "consultationssections",
  "consultations",
  "consultationsmessages",
  "broadcastscomments",
  "broadcaststags",
  "helptopics",
  "helpcenter",
  "vote_sites",
  "games"
];
var disabled = (value) => [false, 0, "0", "false"].includes(value);
var enabled = (value) => [true, 1, "1", "true"].includes(value);
var id2 = (value) => {
  const result = Number(value);
  if (!Number.isSafeInteger(result) || result < 1) throw new Error("Invalid record ID.");
  return result;
};
var date = (value) => {
  if (!value) return null;
  const text2 = String(value);
  const result = new Date(/^\d{4}-\d\d-\d\d \d\d:\d\d:\d\d$/.test(text2) ? text2.replace(" ", "T") + "Z" : text2);
  if (!Number.isFinite(result.valueOf())) throw new Error("Invalid date.");
  return result.toISOString();
};
var text = (value) => typeof value === "string" ? value : "";
var compatibleHash = /^\$(?:2[aby]\$(?:0[4-9]|1[0-2])\$[A-Za-z0-9./]{53}|SHA\$[A-Za-z0-9]{1,64}\$[a-f0-9]{64})$/;
var archiveAmount = (value) => /^(?:0|[1-9][0-9]{0,14})(?:\.[0-9]{1,8})?$/.test(text(value)) ? value : null;
function minexonOrders(records) {
  if (!Array.isArray(records)) throw new Error("Invalid Minexon order list.");
  const seen = new Set();
  return records.map((row) => {
    const key = text(row.id);
    if (!/^(?:order|store)-[1-9][0-9]{0,10}$/.test(key) || seen.has(key) || !Array.isArray(row.items)) {
      throw new Error("Invalid Minexon order ID or items.");
    }
    seen.add(key);
    const legacy = key.startsWith("store-");
    const sourceStatus = /^-?[0-9]{1,10}$/.test(text(row.sourceStatus)) ? row.sourceStatus : null;
    return {
      id: key,
      customerId: row.customerId == null ? null : String(id2(row.customerId)),
      kind: legacy ? "store-delivery" : row.method === "0" ? "credit-top-up" : row.method === "1" ? "checkout" : "unknown",
      status: legacy || sourceStatus === "1" ? "completed" : sourceStatus === "0" ? "pending" : "unknown",
      sourceStatus,
      paymentType: text(row.paymentType).slice(0, 255) || null,
      sourceUsername: legacy ? text(row.sourceUsername).slice(0, 255) || null : null,
      sourceServerId: legacy && row.sourceServerId != null ? String(id2(row.sourceServerId)) : null,
      amount: archiveAmount(row.amount),
      paidAmount: archiveAmount(row.paidAmount),
      credit: archiveAmount(row.credit),
      discount: archiveAmount(row.discount),
      coupon: text(row.coupon).slice(0, 255) || null,
      createdAt: date(row.createdAt),
      items: row.items.map((line) => ({
        productId: line.productId == null ? null : String(id2(line.productId)),
        type: line.type === "credit" ? "credit" : "product",
        name: text(line.name).slice(0, 255) || null,
        quantity: id2(line.quantity),
        amount: archiveAmount(line.amount),
        originalAmount: archiveAmount(line.originalAmount)
      }))
    };
  });
}
var plainTextHtml = (value) => text(value).replaceAll("&", "&amp;").replaceAll("<", "&lt;").replaceAll(">", "&gt;").replaceAll("\n", "<br>");
var locales = {
  cs: "cs_CZ",
  de: "de_DE",
  en: "en_US",
  es: "es_ES",
  fr: "fr_FR",
  hi: "hi_IN",
  hu: "hu_HU",
  it: "it_IT",
  ja: "ja_JP",
  nb: "nb_NO",
  nl: "nl_NL",
  pl: "pl_PL",
  pt: "pt_BR",
  ro: "ro_RO",
  ru: "ru_RU",
  sv: "sv_SE",
  tr: "tr_TR",
  vi: "vi_VN",
  zh: "zh_CN"
};
async function stageAzuriomPackage(origin, root, input, provider = "azuriom", fetcher) {
  if (Buffer.byteLength(input) > azuriomPackageLimit) throw new Error("Source package too large.");
  const pack = JSON.parse(input.replace(/^\uFEFF/, ""));
  const source2 = new URL(pack.source);
  if (pack.format !== `zonely.${provider}.v1` || !["https:", "http:"].includes(source2.protocol) || source2.hostname !== origin.hostname || source2.username || source2.password || source2.port || !pack.settings || typeof pack.settings.name !== "string" || !pack.settings.name.trim() || !pack.tables || typeof pack.tables !== "object" || !pack.media || typeof pack.media !== "object") {
    throw new Error("Invalid source format or domain.");
  }
  const tables = pack.tables;
  const blysis = provider === "blysis";
  const custom = provider === "custom" || blysis;
  const minexon = provider === "minexon";
  if (minexon && Object.keys(tables).some((name) => !["users", "posts"].includes(name))) {
    throw new Error("Unsupported Minexon table.");
  }
  const table = (name) => {
    const records = tables[name] ?? [];
    if (!Array.isArray(records)) throw new Error("Invalid table: " + name);
    return records;
  };
  const output = await mkdtemp(join(root, "azuriom-package-"));
  await mkdir(join(output, "media"));
  const published = new Set();
  const warnings = [];
  const rows = Object.fromEntries(emptyRows.map((name) => [name, []]));
  const history = { version: 1, source: origin.origin, accounts: [], supportCategories: [], supportTickets: [], supportMessages: [], orders: [] };
  const review2 = { roles: [], roleMemberships: [], packageRules: [], archivedPayments: [], accountLinks: [], creditHistory: [] };
  const publicImages = new Map();
  const publicSignal = AbortSignal.timeout(3e4);
  let publicBytes = 0;
  async function publicImage(path) {
    if (!fetcher || pack.fetchPublicMedia !== true || typeof path !== "string" || typeof fileLocations[provider] !== "function") return null;
    let name = path;
    if (minexon || blysis) {
      try {
        const url = new URL(path, origin);
        if (url.origin !== origin.origin || url.username || url.password) return null;
        name = url.pathname;
      } catch {
        return null;
      }
    }
    const pathname = fileLocations[provider](name);
    if (!pathname || !/^\/(?:[\w-]+\/)*[\w.-]+\.(?:png|jpe?g|gif|webp|ico)$/i.test(pathname)) return null;
    if (!publicImages.has(pathname)) {
      if (publicImages.size >= 150 || publicBytes >= 32 * 1024 * 1024 || publicSignal.aborted) return null;
      let value = null;
      try {
        const response = await fetcher(new URL(pathname, origin), {
          signal: AbortSignal.any([publicSignal, AbortSignal.timeout(3e3)])
        });
        if (!response.ok) {
          await response.body?.cancel();
        } else {
          const data = await readBounded(response);
          publicBytes += data.length;
          if (data.length <= 2 * 1024 * 1024) value = data.toString("base64");
        }
      } catch {
      }
      publicImages.set(pathname, value);
    }
    return publicImages.get(pathname);
  }
  async function image(path, record) {
    if (!path) return {};
    const data = Object.hasOwn(pack.media, path) ? pack.media[path] : await publicImage(path);
    if (typeof data !== "string" || data.length > 2796204 || !/^[A-Za-z0-9+/]+={0,2}$/.test(data)) {
      warnings.push({ record, reason: "Source image missing or invalid." });
      return {};
    }
    const bytes = Buffer.from(data, "base64");
    if ((custom || minexon) && (bytes.length > 2 * 1024 * 1024 || bytes.toString("base64") !== data)) {
      warnings.push({ record, reason: "Invalid image size or Base64 data." });
      return {};
    }
    let extension;
    try {
      extension = imageExtension(bytes);
    } catch {
      warnings.push({ record, reason: "Unsupported image type." });
      return {};
    }
    const digest = await sha(bytes);
    const file = `media/${digest}.${extension}`;
    if (!published.has(file)) {
      await writeFile(join(output, file), bytes, { flag: "wx" });
      published.add(file);
    }
    return { image_id: digest, image_type: extension, file };
  }
  async function inlineMedia(html, record) {
    const result = [];
    for (const match of html.matchAll(/<img\b[^>]*?\ssrc\s*=\s*(?:"([^"]*)"|'([^']*)')/gi)) {
      const reference = match[1] ?? match[2];
      let path = (custom || minexon) && Object.hasOwn(pack.media, reference) ? reference : void 0;
      try {
        const url = new URL(reference.replaceAll("&amp;", "&"), source2);
        if (!path && url.hostname === source2.hostname && url.pathname.startsWith("/storage/")) path = decodeURIComponent(url.pathname.slice(9));
        if (!path && (provider === "namelessmc" || minexon) && url.origin === origin.origin && url.pathname.startsWith(minexon ? "/assets/uploads/images/" : "/uploads/")) {
          path = decodeURIComponent(minexon ? url.pathname : url.pathname.slice(1));
        }
      } catch {
      }
      const asset = await image(path, record);
      if (asset.file && !result.some((item) => item.source === reference)) result.push({ source: reference, file: asset.file });
    }
    return result;
  }
  const knownUsers = new Set();
  const roleIndex = new Map((custom ? [] : table("roles")).map((row) => [id2(row.id), row]));
  review2.roles = [...roleIndex].map(([sourceId, row]) => ({ sourceId, name: text(row.name), administrator: enabled(row.is_admin) }));
  for (const user of table("users")) {
    const key = id2(user.id);
    if (user.deleted_at || enabled(user.is_banned) || typeof user.email !== "string" || !user.email.includes("@")) {
      warnings.push({ record: `account:${key}`, reason: "Account needs identity mapping." });
      continue;
    }
    const balance = String(user.money ?? "0");
    const wholeCredit = (minexon ? /^\d+(?:\.0+)?$/ : /^\d+(?:\.0{1,2})?$/).test(balance) && Number(balance) <= 4294967295;
    if (!wholeCredit && !minexon && !blysis) {
      throw new Error("Balance cannot be represented as whole credits.");
    }
    const account = {
      id: key,
      username: text(user.name).trim(),
      email: user.email,
      credit: minexon || blysis ? String(wholeCredit ? Number(balance) : 0) : balance,
      createdAt: date(user.created_at)
    };
    if ((minexon || blysis) && !wholeCredit) {
      review2.creditHistory.push({ key: "balance:" + key, kind: "balance-snapshot", accountId: key, amount: archiveAmount(balance), occurredAt: null });
      warnings.push({ record: `account:${key}`, reason: "Original balance saved for review." });
    }
    if (custom && !blysis || minexon) {
      if (knownUsers.has(key) || !account.username) throw new Error("Invalid user record.");
      const hash = text(user.password_hash);
      if (compatibleHash.test(hash) && hash.trim() === hash) account.passwordHash = hash;
      else warnings.push({ record: `account:${key}`, reason: "Account requires a password reset." });
    }
    knownUsers.add(key);
    history.accounts.push(account);
    if (user.game_id) review2.accountLinks.push({ accountId: key, gameId: String(user.game_id) });
    if (roleIndex.has(Number(user.role_id))) review2.roleMemberships.push({ id: key, accountId: key, roleId: Number(user.role_id), expiresAt: null });
  }
  const author = (value) => knownUsers.has(Number(value)) ? Number(value) : null;
  if (provider === "namelessmc") {
    for (const row of table("nameless_memberships")) {
      if (author(row.accountId) && roleIndex.has(id2(row.roleId))) {
        review2.roleMemberships.push({ id: id2(row.id), accountId: id2(row.accountId), roleId: id2(row.roleId), expiresAt: date(row.expiresAt) });
      }
    }
  }
  const logo = await image(pack.settings.logo, "site:logo");
  const icon = await image(pack.settings.icon, "site:favicon");
  rows.settings = {
    team: pack.settings.name,
    slogan: custom ? text(pack.settings.slogan) : "",
    desc: text(pack.settings.description).replace(/<[^>]*>/g, ""),
    logo: logo.image_id ?? null,
    logoType: logo.image_type ?? null,
    favicon: icon.image_id ?? null,
    faviconType: icon.image_type ?? null
  };
  if (custom) {
    rows.sliders = [];
    for (const row of table("sliders")) {
      const key = id2(row.id);
      const asset = await image(row.image, `slider:${key}`);
      if (!asset.file) continue;
      const content = text(row.content);
      rows.sliders.push({
        sourceId: key,
        name: text(row.title),
        content,
        row_order: rows.sliders.length + 1,
        url: text(row.url),
        linkLabel: text(row.link_label) || "Details",
        image_id: asset.image_id,
        image_type: asset.image_type,
        inlineMedia: await inlineMedia(content, `slider:${key}`)
      });
    }
  }
  const categories = new Map(table("shop_categories").map((row) => [id2(row.id), row]));
  const liveCategories = new Set();
  for (const [key, row] of categories) {
    let parent = row;
    const visited = new Set();
    while (parent && !disabled(parent.is_enabled) && !visited.has(id2(parent.id))) {
      visited.add(id2(parent.id));
      if (!parent.parent_id) {
        liveCategories.add(key);
        break;
      }
      parent = categories.get(Number(parent.parent_id));
    }
  }
  rows.productcategories = [...liveCategories].map((key) => {
    const row = categories.get(key);
    return {
      sourceId: id2(row.id),
      parentSourceId: row.parent_id ? id2(row.parent_id) : null,
      name: text(row.name),
      slug: text(row.slug),
      content: text(row.description)
    };
  });
  const blysisCatalog = [];
  for (const row of table("shop_packages")) {
    const key = id2(row.id);
    if (blysis) {
      blysisCatalog.push({
        sourceId: key,
        originalId: row.source_id,
        categoryId: row.category_id,
        name: text(row.name),
        price: row.price,
        description: text(row.description),
        stock: row.stock,
        type: row.type,
        image: row.image,
        active: !disabled(row.is_enabled)
      });
      warnings.push({ record: `product:${key}`, reason: "Blysis product archived pending credit and delivery mapping." });
      continue;
    }
    if (disabled(row.is_enabled) || !liveCategories.has(Number(row.category_id))) continue;
    if (custom && (pack.settings.usesSiteMoney !== true || !Number.isInteger(row.price) || row.price < 1 || row.price > 4294967295 || row.commands != null || row.role_id != null || row.required_roles != null)) {
      warnings.push({ record: `product:${key}`, reason: "Review the credit price and delivery conditions." });
      continue;
    }
    if (row.price === null || row.price === "" || !Number.isFinite(Number(row.price)) || Number(row.price) < 0) {
      throw new Error("Invalid product price.");
    }
    const details = text(row.description);
    const asset = await image(row.image && "packages/" + row.image, `product:${key}`);
    rows.products.push({
      sourceId: key,
      categorySourceId: id2(row.category_id),
      name: text(row.name),
      details,
      price: Number(row.price),
      discountedPrice: null,
      stock: -1,
      duration: null,
      image_id: asset.image_id ?? null,
      image_type: asset.image_type ?? null,
      inlineMedia: await inlineMedia(details, `product:${key}`)
    });
    review2.packageRules.push({
      id: key,
      commands: row.commands ?? null,
      roleId: row.role_id ?? null,
      requiredRoles: row.required_roles ?? null,
      sourceUsesSiteMoney: pack.settings.usesSiteMoney === true
    });
  }
  const posts = new Set();
  const publicPosts = table("posts").filter((row) => row.published_at && new Date(date(row.published_at)) <= new Date() && (!custom || !enabled(row.is_private)));
  const postCategory = (row) => minexon && row.kind === "broadcast" ? 2 : 1;
  if (publicPosts.some((row) => postCategory(row) === 1)) {
    rows.broadcastscategories.push({ sourceId: 1, name: "Announcements", slug: custom ? "duyurular" : "azuriom-duyurular" });
  }
  if (minexon) {
    if (rows.broadcastscategories.length) Object.assign(rows.broadcastscategories[0], { name: "Haberler", slug: "minexon-haberler" });
    if (publicPosts.some((row) => postCategory(row) === 2)) {
      rows.broadcastscategories.push({ sourceId: 2, name: "Announcements", slug: "minexon-duyurular" });
    }
  }
  for (const row of publicPosts) {
    const key = id2(row.id);
    posts.add(key);
    const asset = await image(row.image && (minexon ? row.image : "posts/" + row.image), `post:${key}`);
    rows.broadcasts.push({
      sourceId: key,
      categorySourceId: postCategory(row),
      authorSourceId: author(row.author_id),
      title: text(row.title),
      slug: text(row.slug),
      content: text(row.content),
      views: minexon ? Math.min(4294967295, Math.max(0, Number(row.views) || 0)) : 0,
      created_at: date(row.created_at),
      updated_at: date(row.updated_at),
      image_id: asset.image_id ?? null,
      image_type: asset.image_type ?? null,
      inlineMedia: await inlineMedia(text(row.content), `post:${key}`)
    });
  }
  for (const row of table("comments")) {
    if (!posts.has(Number(row.post_id))) continue;
    rows.broadcastscomments.push({
      sourceId: id2(row.id),
      broadcastSourceId: id2(row.post_id),
      authorSourceId: author(row.author_id),
      message: text(row.content),
      created_at: date(row.created_at),
      inlineMedia: await inlineMedia(text(row.content), `comment:${row.id}`)
    });
  }
  const restrictedPages = new Set(table("page_role").map((row) => id2(row.page_id)));
  for (const row of table("pages")) {
    if (disabled(row.is_enabled)) continue;
    if (restrictedPages.has(id2(row.id)) || custom && enabled(row.is_private)) {
      warnings.push({ record: `page:${row.id}`, reason: "Restricted page needs permission mapping." });
      continue;
    }
    rows.specialpages.push({
      sourceId: id2(row.id),
      name: text(row.title),
      tag: text(row.slug),
      content: text(row.content),
      created_at: date(row.created_at),
      inlineMedia: await inlineMedia(text(row.content), `page:${row.id}`)
    });
  }
  const allForums = new Map(table("forum_forums").map((forum) => [id2(forum.id), forum]));
  const publicForums = new Set();
  for (const [key, forum] of allForums) {
    const visited = new Set();
    let parent = forum;
    while (parent && !visited.has(id2(parent.id)) && !enabled(parent.is_private) && (parent.roles == null || parent.roles === "null")) {
      visited.add(id2(parent.id));
      if (!parent.parent_id) {
        publicForums.add(key);
        break;
      }
      parent = allForums.get(Number(parent.parent_id));
    }
  }
  for (const row of table("forum_categories")) {
    if (![...publicForums].some((key) => Number(allForums.get(key).category_id) === Number(row.id))) continue;
    rows.consultationssections.push({
      sourceId: "category:" + id2(row.id),
      parentSourceId: null,
      name: text(row.name),
      slug: (custom ? "forum-" : "azuriom-forum-") + row.id,
      content: text(row.description)
    });
  }
  for (const key of publicForums) {
    const row = allForums.get(key);
    rows.consultationssections.push({
      sourceId: key,
      parentSourceId: row.parent_id ? id2(row.parent_id) : "category:" + id2(row.category_id),
      name: text(row.name),
      slug: text(row.slug),
      content: text(row.description)
    });
  }
  const groupBy = (items, field) => {
    const groups = new Map();
    for (const record of items) {
      const key = Number(record[field]);
      if (!groups.has(key)) groups.set(key, []);
      groups.get(key).push(record);
    }
    return groups;
  };
  if (provider === "namelessmc" && Object.keys(tables).some((key) => key.startsWith("store_"))) {
    const prices = pack.storeCreditPrices ?? {};
    if (typeof prices !== "object" || Array.isArray(prices) || Object.entries(prices).some(([key, price]) => !/^[1-9][0-9]*$/.test(key) || !Number.isSafeInteger(price) || price < 1 || price > 4294967295)) {
      throw new Error("Invalid Nameless Store credit mapping.");
    }
    const datetime = (value) => Number.isSafeInteger(Number(value)) && Number(value) > 0 ? new Date(Number(value) * 1e3).toISOString() : null;
    const cents = (value) => {
      if (!/^-?\d{1,16}$/.test(String(value))) throw new Error("Invalid Nameless Store amount in cents.");
      const amount = BigInt(value);
      const absolute = amount < 0n ? -amount : amount;
      return (amount < 0n ? "-" : "") + absolute / 100n + "." + String(absolute % 100n).padStart(2, "0");
    };
    const localImage = (raw) => {
      if (!raw) return null;
      try {
        const url = new URL(raw, origin);
        if (url.origin === origin.origin && url.pathname.startsWith("/uploads/")) return decodeURIComponent(url.pathname.slice(1));
      } catch {
      }
      return raw;
    };
    const visible = (row) => !enabled(row.hidden) && !enabled(row.disabled) && !enabled(row.deleted);
    const storeCategories = new Map(table("store_categories").map((row) => [id2(row.id), row]));
    const knownCategories = new Set();
    for (const [key, row] of storeCategories) {
      let current = row;
      const visited = new Set();
      while (current && visible(current) && !visited.has(id2(current.id))) {
        visited.add(id2(current.id));
        if (!Number(current.parent_category)) {
          knownCategories.add(key);
          break;
        }
        current = storeCategories.get(id2(current.parent_category));
      }
    }
    for (const key of knownCategories) {
      const row = storeCategories.get(key);
      const asset = await image(localImage(row.image), `category:${key}`);
      rows.productcategories.push({
        sourceId: key,
        parentSourceId: Number(row.parent_category) || null,
        name: text(row.name),
        slug: "nameless-store-" + key,
        content: text(row.description),
        image_id: asset.image_id ?? null,
        image_type: asset.image_type ?? null
      });
    }
    const actions = groupBy(table("store_products_actions"), "product_id");
    for (const row of table("store_products")) {
      const key = id2(row.id);
      const price = cents(row.price_cents);
      const rules = [...actions.get(0) ?? [], ...actions.get(key) ?? []].map((action) => ({
        id: id2(action.id),
        serviceId: Number(action.service_id),
        type: Number(action.type),
        command: text(action.command),
        onlineOnly: enabled(action.require_online),
        ownConnections: enabled(action.own_connections),
        eachQuantity: enabled(action.each_quantity),
        eachProduct: enabled(action.each_product)
      }));
      review2.packageRules.push({
        id: key,
        commands: rules,
        sourcePrice: price,
        paymentType: Number(row.payment_type),
        restricted: [row.required_groups, row.required_products, row.required_integrations].some((value) => value && value !== "[]"),
        targetCredits: Object.hasOwn(prices, key) ? prices[key] : null,
        visible: visible(row) && knownCategories.has(Number(row.category_id))
      });
      if (!visible(row) || !knownCategories.has(Number(row.category_id))) continue;
      const details = text(row.description);
      const asset = await image(localImage(row.image), `product:${key}`);
      rows.products.push({
        sourceId: key,
        categorySourceId: id2(row.category_id),
        name: text(row.name),
        details,
        price,
        discountedPrice: null,
        stock: -1,
        duration: null,
        image_id: asset.image_id ?? null,
        image_type: asset.image_type ?? null,
        inlineMedia: await inlineMedia(details, `product:${key}`)
      });
    }
    const customers = new Map(table("store_customers").map((row) => [id2(row.id), row]));
    const accounts = new Map(history.accounts.map((account) => [account.id, account]));
    const wallets = groupBy([...customers.values()], "user_id");
    review2.storeWallets = [];
    for (const [key, wallet] of customers) {
      const balance = cents(wallet.cents);
      const accountId = Number(wallet.user_id) || null;
      review2.storeWallets.push({ id: key, accountId, integrationId: Number(wallet.integration_id), balance });
      if (accounts.has(accountId) && wallets.get(accountId)?.length === 1 && /^\d+\.00$/.test(balance) && Number(balance) <= 4294967295) {
        accounts.get(accountId).credit = balance;
      } else if (Number(balance) !== 0) {
        warnings.push({ record: `store-wallet:${key}`, reason: "Review the Nameless Store balance or account mapping." });
      }
    }
    const storeOrders = new Map(table("store_orders").map((row) => [id2(row.id), row]));
    const orderItems = groupBy(table("store_orders_products"), "order_id");
    const payments = table("store_payments");
    const paymentsByOrder = groupBy(payments, "order_id");
    const itemsFor = (orderId) => (orderItems.get(orderId) ?? []).map((item) => ({
      productId: id2(item.product_id),
      quantity: id2(item.quantity),
      unitPrice: cents(item.amount_cents)
    }));
    const buyerFor = (order) => Number(order?.user_id ?? customers.get(Number(order?.from_customer_id))?.user_id) || null;
    review2.storeOrders = [...storeOrders].map(([key, order]) => ({
      id: key,
      accountId: buyerFor(order),
      buyerId: Number(order.from_customer_id) || null,
      receiverId: Number(order.to_customer_id) || null,
      createdAt: datetime(order.created),
      items: itemsFor(key),
      paymentIds: (paymentsByOrder.get(key) ?? []).map((row) => id2(row.id))
    }));
    const states2 = ["pending", "completed", "refunded", "reversed", "denied"];
    for (const row of payments) {
      const key = id2(row.id);
      const orderId = id2(row.order_id);
      const order = storeOrders.get(orderId);
      const accountId = buyerFor(order);
      const items = itemsFor(orderId);
      const state = states2[Number(row.status_id)] ?? "unknown";
      const payment = {
        id: key,
        orderId,
        accountId,
        state,
        statusId: Number(row.status_id),
        amount: row.amount_cents == null ? null : cents(row.amount_cents),
        currency: text(row.currency).toUpperCase() || null,
        fee: row.fee_cents == null ? null : cents(row.fee_cents),
        gatewayId: Number(row.gateway_id),
        subscriptionId: Number(row.subscription_id) || null,
        occurredAt: datetime(row.created),
        updatedAt: datetime(row.last_updated),
        receiverId: Number(order?.to_customer_id) || null,
        items
      };
      review2.archivedPayments.push(payment);
      const normalState = state === "reversed" ? "refunded" : state === "denied" ? "failed" : state;
      const lineTotal = (orderItems.get(orderId) ?? []).reduce((sum, item) => sum + BigInt(item.amount_cents) * BigInt(item.quantity), 0n);
      if (author(accountId) && paymentsByOrder.get(orderId)?.length === 1 && items.length && state !== "unknown" && payment.amount != null && !payment.amount.startsWith("-") && payment.occurredAt && /^[A-Z]{3}$/.test(payment.currency ?? "") && lineTotal === BigInt(row.amount_cents) && items.every((item) => !item.unitPrice.startsWith("-")) && Number(order?.from_customer_id) === Number(order?.to_customer_id)) {
        history.orders.push({
          id: key,
          accountId,
          state: normalState,
          currency: payment.currency,
          createdAt: payment.occurredAt,
          total: payment.amount,
          subtotal: payment.amount,
          discount: "0",
          items
        });
      }
    }
    review2.storeCreditTransactions = table("store_transactions").map((row) => ({
      id: id2(row.id),
      customerId: id2(row.customer_id),
      accountId: Number(customers.get(Number(row.customer_id))?.user_id) || null,
      action: text(row.action),
      amount: cents(row.cents),
      occurredAt: datetime(row.time)
    }));
  }
  const forumPosts = groupBy(table("forum_posts"), "discussion_id");
  for (const row of table("forum_discussions")) {
    const key = id2(row.id);
    if (!publicForums.has(Number(row.forum_id))) continue;
    const [first, ...replies] = (forumPosts.get(key) ?? []).sort((left, right) => (blysis ? Number(right.is_opening === true) - Number(left.is_opening === true) : 0) || id2(left.id) - id2(right.id));
    if (!first) continue;
    const body = first.content_format === "html" ? text(first.content) : plainTextHtml(first.content);
    rows.consultations.push({
      sourceId: key,
      categorySourceId: id2(row.forum_id),
      authorSourceId: author(row.author_id),
      name: text(row.title),
      slug: (custom ? "konu-" : "azuriom-konu-") + key,
      content: body,
      views: Number(row.views ?? 0),
      created_at: date(row.created_at),
      updated_at: date(row.updated_at),
      inlineMedia: await inlineMedia(body, `forum:${key}`)
    });
    if (enabled(row.is_locked) || enabled(row.is_pinned)) warnings.push({ record: `forum:${key}`, reason: "Pinned or locked state needs review." });
    for (const reply of replies) {
      const message = reply.content_format === "html" ? text(reply.content) : plainTextHtml(reply.content);
      rows.consultationsmessages.push({
        sourceId: id2(reply.id),
        consultationSourceId: key,
        authorSourceId: author(reply.author_id),
        message,
        created_at: date(reply.created_at),
        updated_at: date(reply.updated_at),
        inlineMedia: await inlineMedia(message, `forum-reply:${reply.id}`)
      });
    }
  }
  if (allForums.size !== publicForums.size) warnings.push({ record: "forum", reason: "Restricted forums need permission mapping." });
  history.supportCategories = table("support_categories").map((row) => ({ id: id2(row.id), name: text(row.name) }));
  const supportComments = groupBy(table("support_comments"), "ticket_id");
  for (const row of table("support_tickets")) {
    const key = id2(row.id);
    const [first, ...comments] = (supportComments.get(key) ?? []).sort((left, right) => id2(left.id) - id2(right.id));
    if (!first || !author(row.author_id) || !author(first.author_id) || comments.some((reply) => !author(reply.author_id))) {
      warnings.push({ record: `support:${key}`, reason: "Support ticket needs account mapping." });
      continue;
    }
    history.supportTickets.push({
      id: key,
      accountId: id2(row.author_id),
      categoryId: id2(row.category_id),
      title: text(row.subject),
      message: text(first.content),
      state: row.closed_at ? "closed" : "open",
      createdAt: date(row.created_at),
      updatedAt: date(row.updated_at),
      ...custom ? { inlineMedia: await inlineMedia(text(first.content), `support:${key}`) } : {}
    });
    for (const reply of comments) {
      history.supportMessages.push({
        id: id2(reply.id),
        ticketId: key,
        accountId: id2(reply.author_id),
        side: Number(reply.author_id) === Number(row.author_id) ? "customer" : "staff",
        message: text(reply.content),
        createdAt: date(reply.created_at),
        ...custom ? { inlineMedia: await inlineMedia(text(reply.content), `support-reply:${reply.id}`) } : {}
      });
    }
  }
  const paymentItems = groupBy(table("shop_payment_items"), "payment_id");
  const statuses = { completed: "completed", pending: "pending", expired: "cancelled", error: "failed", chargeback: "refunded", refunded: "refunded" };
  for (const row of table("shop_payments")) {
    const key = id2(row.id);
    const items = paymentItems.get(key) ?? [];
    const state = statuses[row.status];
    const isPackage = (item) => item.buyable_type === "shop.packages" || /(?:^|\\)package$/i.test(item.buyable_type ?? "");
    const isOffer = (item) => item.buyable_type === "shop.offers" || /(?:^|\\)offer$/i.test(item.buyable_type ?? "");
    const isSpend = row.gateway_type === "azuriom" && row.currency === "XXX";
    const isTopUp = items.some(isOffer);
    const payment = {
      id: key,
      accountId: id2(row.user_id),
      state: row.status,
      amount: String(row.price),
      currency: row.currency,
      transactionId: row.transaction_id ?? null,
      gateway: row.gateway_type ?? null,
      occurredAt: date(row.created_at),
      items: items.map((item) => ({
        name: text(item.name),
        sourceId: Number(item.buyable_id) || null,
        kind: isPackage(item) ? "package" : isOffer(item) ? "offer" : "other",
        quantity: Number(item.quantity),
        price: String(item.price)
      }))
    };
    review2.creditHistory.push({
      ...payment,
      key: "payment:" + key,
      kind: isSpend ? "credit-spend" : isTopUp ? "credit-top-up" : "payment",
      ...custom ? { orderSourceId: key } : {}
    });
    if (!author(row.user_id) || !state || !items.length || items.some((item) => !isPackage(item) || !item.buyable_id)) {
      if (!isTopUp || !author(row.user_id)) {
        review2.archivedPayments.push(payment);
        warnings.push({ record: `payment:${key}`, reason: "Payment needs a product or customer mapping." });
      }
      continue;
    }
    history.orders.push({
      id: key,
      accountId: id2(row.user_id),
      state,
      currency: text(row.currency).toUpperCase(),
      createdAt: date(row.created_at),
      total: String(row.price),
      subtotal: String(row.price),
      discount: "0",
      items: items.map((item) => ({ productId: id2(item.buyable_id), quantity: id2(item.quantity), unitPrice: String(item.price) }))
    });
  }
  const sourceAmount2 = (value) => /^(?:0|[1-9][0-9]*)(?:\.[0-9]+)?$/.test(String(value)) ? String(value) : null;
  for (const row of table("credit_transfers")) {
    const key = id2(row.id);
    const fields2 = { amount: sourceAmount2(row.amount), occurredAt: date(row.created_at) };
    review2.creditHistory.push(
      { ...fields2, key: "transfer-out:" + key, kind: "transfer-out", accountId: id2(row.user_id), otherAccountId: id2(row.target_id) },
      { ...fields2, key: "transfer-in:" + key, kind: "transfer-in", accountId: id2(row.target_id), otherAccountId: id2(row.user_id) }
    );
  }
  for (const row of table("credit_adjustments")) {
    if (!row.target_id) continue;
    review2.creditHistory.push({
      key: "adjustment:" + id2(row.id),
      kind: "manual-adjustment",
      accountId: id2(row.target_id),
      otherAccountId: row.user_id ? id2(row.user_id) : null,
      previousBalance: sourceAmount2(row.old_value),
      newBalance: sourceAmount2(row.new_value),
      occurredAt: date(row.created_at)
    });
  }
  const sourceLocale = text(pack.settings.locale).replace("-", "_");
  const locale = locales[sourceLocale] ?? (/^[a-z]{2}_[A-Z]{2}$/.test(sourceLocale) ? sourceLocale : null);
  if (sourceLocale && !locale) warnings.push({ record: "site:locale", reason: "Using the default Zonely locale." });
  if (custom || minexon) history.creditHistory = review2.creditHistory;
  const manifest2 = {
    source: origin.origin,
    provider,
    mode: "local-staging",
    rows,
    bootstrap: { locale, config: { name: pack.settings.name } },
    privateHistory: history,
    azuriomReview: review2,
    mediaFiles: [...published].sort(),
    warnings
  };
  if (minexon) manifest2.externalHistory = { productRules: [], orders: minexonOrders(pack.orders) };
  if (blysis) manifest2.externalHistory = { productRules: blysisCatalog, orders: [] };
  await writeFile(join(output, "manifest.json"), JSON.stringify(manifest2) + "\n", { flag: "wx" });
  return { output, manifest: manifest2 };
}
var fileLocations = {
  azuriom: (path) => "/storage/" + path,
  namelessmc: (path) => path.startsWith("uploads/") ? "/" + path : null,
  minexon: (path) => {
    const prefix = "/assets/uploads/images/";
    const relative = path.startsWith("/") ? path : "/" + path;
    return relative.startsWith(prefix) ? relative : null;
  },
  blysis: (path) => path.startsWith("/uploads/") ? path : null
};

var escapeHtml2 = (value) => String(value ?? "").replace(/[&<>"']/g, (character) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[character]);
function crafterHtml(content) {
  if (typeof content === "string") return content;
  function render(node, depth) {
    if (!node || depth > 48) return "";
    const children = Array.isArray(node.children) ? node.children.map((child) => render(child, depth + 1)).join("") : "";
    if (node.type === "text") {
      let text2 = escapeHtml2(node.text);
      for (const [flag, tag2] of [[1, "strong"], [2, "em"], [8, "u"], [16, "code"]]) {
        if (node.format & flag) text2 = `<${tag2}>${text2}</${tag2}>`;
      }
      return text2;
    }
    if (node.type === "linebreak") return "<br>";
    if (["image", "inline-image"].includes(node.type) && typeof node.src === "string") {
      return `<img src="${escapeHtml2(node.src)}" alt="${escapeHtml2(node.altText)}">`;
    }
    if (["link", "autolink"].includes(node.type) && typeof node.url === "string") {
      return `<a href="${escapeHtml2(node.url)}">${children}</a>`;
    }
    const tags = {
      paragraph: "p",
      quote: "blockquote",
      list: node.listType === "number" ? "ol" : "ul",
      listitem: "li",
      code: "pre",
      table: "table",
      tablerow: "tr",
      tablecell: "td"
    };
    const tag = node.type === "heading" ? /^h[1-6]$/.test(node.tag) ? node.tag : "h2" : Object.hasOwn(tags, node.type) ? tags[node.type] : null;
    return tag ? `<${tag}>${children}</${tag}>` : children;
  }
  return render(content?.root, 0);
}
var isCrafterPublic = (row) => row?.isPrivate !== true && row?.isPublic !== false && row?.visibility !== "private" && row?.isPublished !== false;
async function readCrafter(fetchJson, warnings) {
  async function optional(path, unavailable = [401, 403, 404]) {
    try {
      return await fetchJson(path);
    } catch (error) {
      if (!unavailable.includes(error.status)) throw error;
      warnings.push({ record: path, reason: "Crafter section unavailable." });
      return null;
    }
  }
  function rows(value, name) {
    const list = Array.isArray(value) ? value : value?.[name] ?? value?.data;
    if (value?.success === false || !Array.isArray(list)) throw new Error("Crafter " + name + " list is invalid.");
    return list;
  }
  const api2 = "/api/storefront";
  let site;
  try {
    site = await fetchJson(api2);
  } catch (error) {
    if (![301, 302, 307, 308, 404].includes(error.status)) throw error;
    site = await fetchJson(api2 + "/");
  }
  if (typeof site?.id !== "string" || typeof site.name !== "string" || !site.name.trim()) {
    throw new Error("Missing Crafter store ID.");
  }
  const categories = rows(await fetchJson(api2 + "/categories"), "categories");
  const products = rows(await fetchJson(api2 + "/products"), "products");
  const pages = await optional(api2 + "/v2/pages/public") ?? [];
  if (!Array.isArray(pages)) throw new Error("Invalid Crafter page list.");
  const published = [];
  for (const page of pages) {
    if (page.isPublished === false || typeof page.slug !== "string" || !page.slug) continue;
    const detail = await optional(api2 + "/v2/pages/slug/" + encodeURIComponent(page.slug));
    if (detail?.id === page.id && detail.isPublished !== false) published.push(detail);
  }
  const posts = new Map();
  for (let page = 1, last = 1; page <= last; page++) {
    const list = await optional(api2 + "/v2/posts?page=" + page + "&limit=50");
    if (list === null) break;
    if (!Array.isArray(list.data) || !Number.isSafeInteger(list.pagination?.pages) || list.pagination.pages < 0 || list.pagination.pages > 2e3) throw new Error("Invalid Crafter news pagination.");
    last = list.pagination.pages;
    for (const post of list.data) {
      if (posts.has(post.id) || post.isPublished === false || post.isDeleted === true || typeof post.status === "string" && post.status !== "published") continue;
      const response = await optional(api2 + "/v2/posts/" + encodeURIComponent(post.slug || post.id));
      const detail = response?.data ?? response;
      if (detail?.id === post.id && detail.isPublished !== false && detail.isDeleted !== true && (typeof detail.status !== "string" || detail.status === "published")) posts.set(post.id, detail);
    }
  }
  const sections = new Map();
  const topics = new Map();
  async function fetchSection(category, parentId) {
    if (!isCrafterPublic(category) || typeof category?.id !== "string" || sections.has(category.id)) return;
    sections.set(category.id, { ...category, parentId });
    const items = await optional(api2 + "/forum/category/" + encodeURIComponent(category.id) + "/topics");
    for (const summary of items ?? []) {
      if (!isCrafterPublic(summary) || typeof summary.id !== "string" || topics.has(summary.id)) continue;
      const topic = await optional(api2 + "/forum/topic/" + encodeURIComponent(summary.id));
      if (topic?.id === summary.id && isCrafterPublic(topic) && (topic.categoryId == null || topic.categoryId === category.id)) topics.set(topic.id, { ...topic, categoryId: category.id });
    }
    for (const child of category.subCategories ?? []) await fetchSection(child, category.id);
  }
  const forum = await optional(api2 + "/forum/categories");
  for (const category of forum ?? []) await fetchSection(category, null);
  const help = await optional(api2 + "/helpcenter");
  const helpCategories = help?.categories ?? [];
  const helpArticles = new Map();
  for (const category of helpCategories) {
    if (!isCrafterPublic(category) || typeof category.id !== "string") continue;
    const collection = await optional(api2 + "/helpcenter/category/" + encodeURIComponent(category.id));
    if (collection?.id !== category.id || !isCrafterPublic(collection)) continue;
    for (const summary of collection.items ?? []) {
      if (!isCrafterPublic(summary) || typeof summary.id !== "string" || helpArticles.has(summary.id)) continue;
      const detail = await optional(api2 + "/helpcenter/item/" + encodeURIComponent(summary.id));
      if (detail?.id === summary.id && detail.categoryId === category.id && isCrafterPublic(detail)) helpArticles.set(detail.id, detail);
    }
  }
  const votes = rows(await optional(api2 + "/config/vote-providers") ?? [], "providers").map(({ id: id3, name, type, url, cooldownHours, isActive }) => ({ id: id3, name, type, url, cooldownHours, isActive }));
  const documents = await optional(api2 + "/config/legal");
  const legal = documents ? { rules: documents.rules, privacy_policy: documents.privacy_policy, terms_of_service: documents.terms_of_service } : null;
  const servers = rows(await optional(api2 + "/config/servers") ?? [], "servers").filter((server) => server.isListed !== false).map(({ id: id3, name, ip, port, image, slug }) => ({ id: id3, name, ip, port, image, slug }));
  const sitemap = await optional(api2 + "/v2/seo/sitemap-data") ?? [];
  if (!Array.isArray(sitemap)) throw new Error("Invalid Crafter sitemap.");
  const punishments = new Map();
  for (let page = 1, last = 1; page <= last; page++) {
    const list = await optional(api2 + "/v2/punishments?page=" + page + "&limit=50", [400, 401, 403, 404]);
    if (list === null) break;
    if (!Array.isArray(list.punishments) || !Number.isSafeInteger(list.pagination?.totalPages) || list.pagination.totalPages < 0 || list.pagination.totalPages > 2e3) throw new Error("Invalid Crafter punishment pagination.");
    last = list.pagination.totalPages;
    for (const row of list.punishments) {
      if (!["string", "number"].includes(typeof row.id)) continue;
      const { id: id3, name, reason, operator, punishmentType, start: start2, end, active } = row;
      punishments.set(punishmentType + ":" + id3, { id: id3, name, reason, operator, punishmentType, start: start2, end, active });
    }
  }
  return {
    storeId: site.id,
    name: site.name,
    logo: site.logo ?? site.image,
    favicon: site.favicon,
    description: site.description,
    currency: site.currency,
    keywords: site.keywords,
    socialLinks: site.social_media,
    categories,
    pages: published,
    posts: [...posts.values()],
    sections: [...sections.values()],
    topics: [...topics.values()],
    helpCategories: helpCategories.filter(isCrafterPublic),
    helpArticles: [...helpArticles.values()],
    faqs: (help?.faqs ?? []).filter(isCrafterPublic),
    votes,
    legal,
    servers,
    punishments: [...punishments.values()],
    sitemapPaths: sitemap.map((entry) => entry.path).filter((path) => typeof path === "string"),
    products: products.map((product) => ({
      ...product,
      categoryId: product.category_id ?? product.category,
      description: crafterHtml(product.description),
      images: Array.isArray(product.images) && product.images.length ? product.images : [product.image],
      currency: site.currency,
      commands: product.server_commands
    }))
  };
}

var crafterAppOrigin = new URL("https://api.crafterpayments.com/");
var states = { paid: "completed", pending: "pending", failed: "failed", canceled: "cancelled", refunded: "refunded" };
var validId = (value) => typeof value === "string" && /^[A-Za-z0-9_-]{1,80}$/.test(value);
var emailKey = (value) => typeof value === "string" && /^[^\s@]+@[^\s@.]+(?:\.[^\s@.]+)+$/.test(value) && value.length <= 255 ? value.toLowerCase() : null;
var money = (value) => (typeof value === "string" || typeof value === "number") && /^(?:0|[1-9][0-9]{0,14})(?:\.[0-9]{1,8})?$/.test(String(value)) ? String(value) : null;
var isoDate = (value) => typeof value === "string" && /^\d{4}-\d{2}-\d{2}T/.test(value) && Number.isFinite(Date.parse(value)) ? new Date(value).toISOString() : null;
async function readCrafterApp(merchant, get, warnings) {
  const store = await get("/v1/store");
  if (store?.object !== "store" || store.id !== merchant.storeId || store.currency !== merchant.currency) {
    throw new Error("Crafter Apps token belongs to another store.");
  }
  async function pages(resource, extra = {}) {
    const rows = [];
    const seen = new Set();
    const query = new URLSearchParams({ limit: "100", ...extra });
    for (; ; ) {
      const response = await get("/v1/" + resource + "?" + query);
      if (response?.object !== "list" || !Array.isArray(response.data) || response.data.length > 100 || typeof response.hasMore !== "boolean") {
        throw new Error("Invalid Crafter Apps list.");
      }
      for (const item of response.data) {
        if (!validId(item?.id) || seen.has(item.id.toLowerCase())) {
          throw new Error("Duplicate Crafter Apps record.");
        }
        seen.add(item.id.toLowerCase());
        rows.push(item);
      }
      if (rows.length > 1e5) throw new Error("Crafter Apps data limit exceeded.");
      if (!response.hasMore) return rows;
      if (!response.data.length) throw new Error("Crafter Apps pagination stalled.");
      query.set("starting_after", response.data.at(-1).id);
    }
  }
  let players = [];
  try {
    players = await pages("players");
  } catch (error) {
    if (![403, 404].includes(error.status)) throw error;
    warnings.push({ record: "players", reason: "Player list unavailable. Reading customers from orders." });
  }
  const orderRows = await pages("orders", { livemode: "true" });
  const history = { websiteId: merchant.storeId, accounts: [], orders: [], creditHistory: [] };
  const archivedOrders = [];
  const accountsById = new Map();
  const accountEmails = new Map();
  const accountNames = new Set();
  const blockedIds = new Set();
  const blockedEmails = new Set();
  let skipped = 0;
  function addAccount(row) {
    const email = emailKey(row.email);
    if (!validId(row.id) || !email || typeof row.username !== "string" || !/^[^\s\x00-\x20\x7f]{1,64}$/u.test(row.username)) return null;
    const id3 = row.id.toLowerCase();
    const existing = accountsById.get(id3);
    if (existing) return emailKey(existing.email) === email ? existing.id : null;
    const name = row.username.toLowerCase();
    if (accountEmails.has(email) || accountNames.has(name)) return null;
    if (history.accounts.length >= 2e4) throw new Error("Crafter Apps limit is 20000 accounts.");
    const record = { id: row.id, username: row.username, email: row.email };
    const amount = money(row.balance);
    if (amount !== null) record.credit = amount;
    const createdAt = isoDate(row.createdAt);
    if (createdAt) record.createdAt = createdAt;
    accountsById.set(id3, record);
    accountEmails.set(email, id3);
    accountNames.add(name);
    history.accounts.push(record);
    return record.id;
  }
  for (const player of players) {
    if (player.livemode === false) continue;
    if (player.banned === true) {
      blockedIds.add(player.id.toLowerCase());
      const email = emailKey(player.email);
      if (email) blockedEmails.add(email);
      continue;
    }
    if (!addAccount(player)) skipped++;
  }
  const buyers = new Map();
  for (const order of orderRows) {
    if (order.livemode !== true) continue;
    const customerId = order.customer?.id;
    const email = emailKey(order.customer?.email);
    const createdAt = isoDate(order.createdAt);
    const total = money(order.amount);
    const state = Object.hasOwn(states, order.status) ? states[order.status] : null;
    if (!createdAt || total === null || !state || !/^[A-Z]{3}$/.test(order.currency)) {
      skipped++;
      continue;
    }
    const canLink = validId(customerId) && email && !blockedIds.has(customerId.toLowerCase()) && !blockedEmails.has(email);
    if (canLink && !buyers.has(customerId)) {
      let account = accountsById.get(customerId.toLowerCase());
      if (!account) {
        const existing = accountEmails.get(email);
        if (existing) account = accountsById.get(existing);
      }
      if (!account) {
        try {
          const profile = await get("/v1/customers/" + encodeURIComponent(customerId));
          if (profile?.id === customerId && emailKey(profile.email) === email && profile.livemode !== false) {
            const key = addAccount(profile);
            if (key) account = accountsById.get(key.toLowerCase());
          }
        } catch (error) {
          if (![403, 404].includes(error.status)) throw error;
        }
      }
      buyers.set(customerId, account ?? null);
    }
    const buyer = canLink ? buyers.get(customerId) : null;
    const accountId = buyer && emailKey(buyer.email) === email ? buyer.id : null;
    const items = Array.isArray(order.lineItems) ? order.lineItems.map((line) => ({
      productId: validId(line?.productId) ? line.productId : null,
      name: typeof line?.name === "string" ? line.name.slice(0, 255) : null,
      quantity: Number.isInteger(line?.quantity) && line.quantity > 0 && line.quantity <= 2147483647 ? line.quantity : null,
      unitPrice: money(line?.unitAmount)
    })) : [];
    const event = { id: order.id, accountId, state, currency: order.currency };
    if (accountId && order.type === "balance") {
      history.creditHistory.push({ ...event, amount: total, occurredAt: createdAt });
    } else if (accountId && order.type === "cart" && items.length && items.every((line) => line.productId && line.quantity !== null && line.unitPrice !== null)) {
      history.orders.push({ ...event, createdAt, total, items });
    } else {
      archivedOrders.push({
        id: order.id,
        customerId: accountId,
        status: state,
        currency: order.currency,
        kind: order.type === "balance" ? "credit-top-up" : "checkout",
        amount: total,
        createdAt,
        items: items.map(({ productId, name, quantity, unitPrice }) => ({ productId, name, quantity, amount: unitPrice }))
      });
    }
  }
  if (archivedOrders.length) warnings.push({
    record: "crafter-app-archived-orders",
    reason: archivedOrders.length + " orders archived due to missing account or product data."
  });
  if (skipped) warnings.push({
    record: "crafter-app-history",
    reason: skipped + " records skipped due to invalid email, account or item."
  });
  return { history, archivedOrders };
}

var payNowOrigin = new URL("https://api.paynow.gg/");
var craftingStoreOrigin = new URL("https://api.craftingstore.net/");
var identifier = (value) => {
  if (Number.isSafeInteger(value) && value > 0) return String(value);
  if (typeof value === "string" && /^[A-Za-z0-9_-]{1,80}$/.test(value)) return value;
  throw new Error("Invalid source record ID.");
};
var sourceAmount = (value) => {
  if (value == null) return null;
  if (typeof value === "object" && Number.isSafeInteger(value.minorUnits) && value.minorUnits >= 0) {
    return { minorUnits: value.minorUnits };
  }
  if ((typeof value === "number" || typeof value === "string") && /^\d{1,15}(?:\.\d{1,8})?$/.test(String(value))) return String(value);
  throw new Error("Invalid payment amount.");
};
var emptyRows2 = [
  "productcategories",
  "products",
  "broadcastscategories",
  "broadcasts",
  "menus",
  "footermenus",
  "specialpages",
  "suggestionscategories",
  "suggestions",
  "suggessionsmessages",
  "consultationssections",
  "consultations",
  "consultationsmessages",
  "broadcastscomments",
  "broadcaststags",
  "helptopics",
  "helpcenter",
  "vote_sites",
  "games"
];
async function stageExternalCatalog(origin, root, input, provider, { fetcher, signal }) {
  const sourceApi = provider === "paynow" ? payNowOrigin : origin;
  const fetchJson = async (path, auth, method = "GET") => JSON.parse((await bytes(
    new URL(path, sourceApi),
    { method, headers: auth ? { Authorization: auth } : void 0 }
  )).toString("utf8"));
  const warnings = [];
  let requests2 = 0;
  let totalBytes = 0;
  async function bytes(url, options = {}) {
    if (++requests2 > 2e3) throw new Error("Store request limit exceeded.");
    const signals = [signal, AbortSignal.timeout(12e3)];
    if (options.signal) signals.push(options.signal);
    const response = await fetcher(url, { ...options, redirect: "error", signal: AbortSignal.any(signals) });
    if (!response.ok) {
      await response.body?.cancel();
      throw Object.assign(new Error("Store HTTP " + response.status), { status: response.status });
    }
    const body = await readBounded(response);
    totalBytes += body.length;
    if (totalBytes > 256 * 1024 * 1024) throw new Error("Store package too large.");
    return body;
  }
  let catalog;
  let crafterHistory;
  let crafterSliders;
  let crafterArchivedOrders = [];
  if (provider === "paynow") {
    const [, store, key] = /^([1-9][0-9]{0,19}):([!-~]{8,512})$/.exec(input) ?? [];
    if (!store) throw new Error("Invalid PayNow store ID or key.");
    catalog = await readPayNow(store, (path) => fetchJson(path, "APIKey " + key), warnings);
  } else if (provider === "minestorecms") {
    catalog = await readMineStore((path, method) => fetchJson(path, path !== "/api/settings/get" ? "Bearer " + input : null, method), warnings);
  } else if (provider === "craftingstore") {
    if (input.startsWith("token:")) {
      const token = input.slice(6);
      if (!/^[!-~]{8,512}$/.test(token)) throw new Error("Invalid CraftingStore server key.");
      catalog = await readCraftingStore(async (path) => JSON.parse((await bytes(
        new URL(path, craftingStoreOrigin),
        { method: "GET", headers: { token } }
      )).toString("utf8")), warnings);
    } else {
      catalog = documentMatchesOrigin(input, origin);
    }
  } else if (provider === "crafter") {
    catalog = await readCrafter(fetchJson, warnings);
    const pack = input === "crafter-storefront" ? null : JSON.parse(input);
    if (pack !== null && (pack.source !== origin.origin || pack.sliders != null && !Array.isArray(pack.sliders) || pack.history != null && (!Array.isArray(pack.history.accounts) || pack.history.websiteId != null && pack.history.websiteId !== catalog.storeId))) {
      throw new Error("Crafter package belongs to another store.");
    }
    crafterSliders = pack?.sliders;
    crafterHistory = pack?.history;
    if (pack?.appToken != null) {
      if (crafterHistory || typeof pack.appToken !== "string" || !/^crft_aat_[A-Za-z0-9._~-]{12,502}$/.test(pack.appToken)) {
        throw new Error("Invalid Crafter Apps credentials.");
      }
      const appGet = async (path) => JSON.parse((await bytes(new URL(path, crafterAppOrigin), {
        headers: { Authorization: "Bearer " + pack.appToken, "Crafter-Version": "2026-12" }
      })).toString("utf8"));
      ({ history: crafterHistory, archivedOrders: crafterArchivedOrders } = await readCrafterApp(catalog, appGet, warnings));
    }
    if (!crafterHistory) {
      warnings.push({ record: "history", reason: "An authorized export is needed for Crafter accounts and history." });
    } else {
      const budget = AbortSignal.timeout(3e4);
      const prefix = "https://api.crafter.net.tr/website/v2/" + encodeURIComponent(identifier(catalog.storeId));
      let lookups = 0;
      for (const account of crafterHistory.accounts) {
        if (account.credit == null && !budget.aborted && requests2 < 1800 && lookups < 200) {
          lookups++;
          try {
            const url = new URL(prefix + "/users/" + encodeURIComponent(identifier(account.id)) + "/balance");
            const { success, data } = JSON.parse((await bytes(url, { signal: budget })).toString("utf8"));
            const amount = String(data?.balance);
            if (success === true && data.userId === account.id && data.username === account.username && data.currency === catalog.currency && /^(?:0|[1-9][0-9]{0,14})(?:\.[0-9]{1,8})?$/.test(amount)) {
              account.credit = amount;
            }
          } catch {
            signal.throwIfAborted();
          }
        }
        if (account.credit == null || !/^(?:0|[1-9][0-9]*)(?:\.0+)?$/.test(String(account.credit)) || Number(account.credit) > 4294967295) {
          warnings.push({ record: "balance:" + account.id, reason: "Crafter balance unavailable or incompatible with whole credits." });
        }
      }
    }
  } else {
    throw new Error("Unsupported store.");
  }
  if (!Array.isArray(catalog.categories) || !Array.isArray(catalog.products) || !Array.isArray(catalog.orders ?? [])) {
    throw new Error("Invalid store lists.");
  }
  const output = await mkdtemp(join(root, provider + "-"));
  await mkdir(join(output, "media"));
  const files = new Set();
  const images = new Map();
  async function image(reference, record, reportFailure = true) {
    if (typeof reference !== "string" || !reference) return {};
    try {
      if (!images.has(reference)) {
        const supplied = Object.hasOwn(catalog.media ?? {}, reference) ? catalog.media[reference] : null;
        let data;
        if (supplied !== null) {
          if (typeof supplied !== "string" || supplied.length > 2796204 || !/^[A-Za-z0-9+/]+={0,2}$/.test(supplied)) {
            throw new Error("Invalid image package.");
          }
          data = Buffer.from(supplied, "base64");
        } else {
          const url = new URL(reference, origin);
          if (url.protocol !== "https:" || url.port || url.username || url.password) throw new Error("Invalid image URL.");
          data = await bytes(url);
        }
        const digest = await sha(data);
        const type = imageExtension(data);
        const path = `media/${digest}.${type}`;
        if (!files.has(path)) {
          await writeFile(join(output, path), data, { flag: "wx" });
          files.add(path);
        }
        images.set(reference, { image_id: digest, image_type: type });
      }
      return images.get(reference);
    } catch {
      if (reportFailure) warnings.push({ record, reason: "Image unavailable." });
      return {};
    }
  }
  const rows = Object.fromEntries(emptyRows2.map((key) => [key, []]));
  const crafterReview = provider === "crafter" ? {
    forumAuthors: [],
    votes: catalog.votes,
    legal: catalog.legal,
    servers: catalog.servers,
    punishments: catalog.punishments,
    sitemapPaths: catalog.sitemapPaths
  } : null;
  const name = typeof catalog.name === "string" && catalog.name.trim() ? catalog.name : origin.hostname;
  const logo = await image(catalog.logo, "site:logo");
  let favicon = {};
  if (provider === "crafter") {
    const reference = catalog.favicon || "/favicon.ico";
    favicon = await image(reference, "site:favicon", reference === "/favicon.ico" && Boolean(catalog.favicon));
    if (!favicon.image_id && reference !== "/favicon.ico") favicon = await image("/favicon.ico", "site:favicon");
  }
  rows.settings = {
    team: name,
    slogan: "",
    desc: typeof catalog.description === "string" ? catalog.description.replace(/<[^>]*>/g, "") : "",
    logo: logo.image_id ?? null,
    logoType: logo.image_type ?? null,
    favicon: favicon.image_id ?? null,
    faviconType: favicon.image_type ?? null
  };
  async function inlineMedia(content, record) {
    const sources = new Set([...content.matchAll(/<img\b[^>]*?\ssrc\s*=\s*(?:"([^"]*)"|'([^']*)')/gi)].map((match) => match[1] ?? match[2]));
    const media = [];
    for (const source2 of sources) {
      const stored = await image(source2.replaceAll("&amp;", "&"), record);
      if (stored.image_id) media.push({ source: source2, file: `media/${stored.image_id}.${stored.image_type}` });
    }
    return media;
  }
  const categories = new Set();
  for (const category of catalog.categories) {
    const id3 = identifier(category.id);
    if (categories.has(id3) || typeof category.name !== "string") throw new Error("Invalid or duplicate category.");
    categories.add(id3);
    rows.productcategories.push({
      sourceId: id3,
      parentSourceId: category.parentId == null ? null : identifier(category.parentId),
      name: category.name,
      slug: typeof category.slug === "string" ? category.slug : provider + "-" + id3,
      content: typeof category.description === "string" ? category.description : "",
      ...await image(category.image, "category:" + id3)
    });
  }
  const productIds = new Set();
  const productRules = [];
  for (const product of catalog.products) {
    const id3 = identifier(product.id);
    const categoryId = identifier(product.categoryId);
    if (productIds.has(id3) || !categories.has(categoryId) || typeof product.name !== "string" || !/^(?:0|[1-9][0-9]{0,14})(?:\.[0-9]{1,8})?$/.test(String(product.price))) {
      throw new Error("Invalid or duplicate product.");
    }
    productIds.add(id3);
    const details = typeof product.description === "string" ? product.description : "";
    const stock = provider === "crafter" && Number.isSafeInteger(product.stock) && product.stock >= -1 ? product.stock : -1;
    rows.products.push({
      sourceId: id3,
      categorySourceId: categoryId,
      name: product.name,
      details,
      price: String(product.price),
      discountedPrice: null,
      stock,
      duration: null,
      inlineMedia: provider === "crafter" ? await inlineMedia(details, "product:" + id3) : [],
      ...provider === "crafter" ? {} : await image(product.image, "product:" + id3)
    });
    productRules.push({
      sourceId: id3,
      sourcePrice: String(product.price),
      currency: product.currency ?? null,
      commands: Array.isArray(product.commands) ? product.commands : [],
      subscription: product.subscription === true
    });
    if (provider === "crafter") {
      const row = rows.products.at(-1);
      row.sourceSlug = typeof product.slug === "string" ? product.slug : null;
      row.gallery = [];
      const galleryIds = new Set();
      for (const url of new Set(Array.isArray(product.images) ? product.images : [])) {
        const stored = await image(url, "product:" + id3 + ":gallery");
        if (stored.image_id && !galleryIds.has(stored.image_id)) {
          galleryIds.add(stored.image_id);
          row.gallery.push(stored);
        }
      }
      if (row.gallery.length) Object.assign(row, row.gallery[0]);
      Object.assign(productRules.at(-1), {
        stock,
        type: product.type ?? null,
        discountPrice: product.discountPrice ?? null,
        discountType: product.discountType ?? null,
        discountValue: product.discountValue ?? null,
        sourceServerId: product.server_id ?? null,
        sourceServerIds: product.serverIds ?? [],
        deliveries: product.deliveries ?? [],
        roleId: product.give_role_id ?? null,
        hasDownload: Boolean(product.fileUrl),
        requiresDelivery: Boolean(product.type && product.type !== "in_game" || product.fileUrl || product.give_role_id || product.deliveries?.length || product.server_commands?.length)
      });
    }
  }
  if (provider === "crafter") {
    const keywords = catalog.keywords;
    rows.settings.tags = Array.isArray(keywords) ? keywords.filter((value) => typeof value === "string").join(", ") : typeof keywords === "string" ? keywords : null;
    rows.settings.socialLinks = Object.fromEntries(["facebook", "twitter", "instagram", "youtube", "discord", "whatsapp"].map((field) => [field, [catalog.socialLinks?.[field]].filter((value) => typeof value === "string")]));
    rows.sliders = [];
    for (const [index, slide] of (crafterSliders ?? []).entries()) {
      const cover = await image(slide.image, "home:slide:" + (index + 1));
      if (!cover.image_id) continue;
      const content = [slide.badge, slide.description].filter(Boolean).map((text2) => "<p>" + escapeHtml2(text2) + "</p>").join("");
      rows.sliders.push({
        sourceId: "theme-slide-" + (index + 1),
        row_order: index + 1,
        name: slide.title || name,
        content,
        url: slide.button_url || null,
        linkLabel: slide.button_text || null,
        ...cover
      });
    }
    const timestamp = (value) => typeof value === "string" && Number.isFinite(Date.parse(value)) ? new Date(value).toISOString() : null;
    for (const page of catalog.pages) {
      const id3 = identifier(page.id);
      const content = crafterHtml(page.content);
      rows.specialpages.push({
        sourceId: id3,
        name: page.title,
        tag: page.slug,
        content,
        inlineMedia: await inlineMedia(content, "page:" + id3)
      });
    }
    if (catalog.posts.length) {
      rows.broadcastscategories.push({ sourceId: "crafter-news", name: "Haberler", slug: "crafter-haberler" });
    }
    for (const post of catalog.posts) {
      const id3 = identifier(post.id);
      const content = crafterHtml(post.content);
      rows.broadcasts.push({
        sourceId: id3,
        title: post.title,
        slug: post.slug,
        categorySourceId: "crafter-news",
        content,
        views: post.viewCount ?? 0,
        created_at: timestamp(post.createdAt),
        inlineMedia: await inlineMedia(content, "post:" + id3),
        ...await image(post.featuredImage ?? post.coverImage, "post:" + id3)
      });
    }
    for (const section of catalog.sections) {
      const id3 = identifier(section.id);
      const content = crafterHtml(section.description);
      rows.consultationssections.push({
        sourceId: id3,
        parentSourceId: section.parentId,
        name: section.name,
        slug: section.slug || "crafter-" + id3,
        content,
        inlineMedia: await inlineMedia(content, "forum-section:" + id3),
        ...await image(section.image, "forum-section:" + id3)
      });
    }
    for (const topic of catalog.topics) {
      const id3 = identifier(topic.id);
      const messages = Array.isArray(topic.messages) ? topic.messages : [];
      const firstMessage = isCrafterPublic(messages[0]) ? messages[0] : null;
      const content = crafterHtml(topic.content ?? firstMessage?.content);
      rows.consultations.push({
        sourceId: id3,
        categorySourceId: topic.categoryId,
        name: topic.title,
        slug: topic.slug || "crafter-" + id3,
        content,
        views: 0,
        created_at: timestamp(topic.createdAt ?? firstMessage?.createdAt),
        inlineMedia: await inlineMedia(content, "forum-topic:" + id3)
      });
      crafterReview.forumAuthors.push({ topicId: id3, authorId: topic.authorId, authorName: topic.authorName });
      const seenReplies = new Set();
      async function addReply(reply, parentSourceId = null) {
        if (!isCrafterPublic(reply) || typeof reply?.id !== "string" || seenReplies.has(reply.id)) return;
        const key = identifier(reply.id);
        seenReplies.add(key);
        const message = crafterHtml(reply.content);
        rows.consultationsmessages.push({
          sourceId: id3 + ":" + key,
          consultationSourceId: id3,
          message,
          created_at: timestamp(reply.createdAt),
          updated_at: null,
          inlineMedia: await inlineMedia(message, "forum-reply:" + key)
        });
        crafterReview.forumAuthors.push({
          topicId: id3,
          messageId: key,
          parentSourceId,
          authorId: reply.authorId,
          authorName: reply.authorName
        });
        for (const child of reply.replies ?? []) await addReply(child, key);
      }
      if (topic.content == null && firstMessage) {
        for (const reply of firstMessage.replies ?? []) await addReply(reply, firstMessage.id);
      }
      for (const reply of topic.content == null ? messages.slice(1) : messages) await addReply(reply);
    }
    for (const category of catalog.helpCategories) {
      const id3 = identifier(category.id);
      rows.helptopics.push({
        sourceId: id3,
        name: category.name,
        slug: "crafter-help-" + id3,
        description: crafterHtml(category.description),
        ...await image(category.image, "help-category:" + id3)
      });
    }
    for (const article of catalog.helpArticles) {
      const id3 = identifier(article.id);
      const content = crafterHtml(article.content);
      rows.helpcenter.push({
        sourceId: id3,
        topicSourceId: identifier(article.categoryId),
        title: article.title,
        slug: "crafter-help-" + id3,
        content,
        views: 0,
        likes: 0,
        dislikes: 0,
        sourceSlug: typeof article.slug === "string" ? article.slug : null,
        inlineMedia: await inlineMedia(content, "help-article:" + id3)
      });
    }
    if (catalog.faqs.length) {
      const topicSourceId = "crafter:faq";
      rows.helptopics.push({ sourceId: topicSourceId, name: "Frequently asked questions", slug: "crafter-sss", description: "" });
      for (const faq of catalog.faqs) {
        const id3 = identifier(faq.id);
        const content = crafterHtml(faq.answer);
        rows.helpcenter.push({
          sourceId: "faq:" + id3,
          topicSourceId,
          title: faq.question,
          slug: "crafter-sss-" + id3,
          content,
          views: 0,
          likes: 0,
          dislikes: 0,
          inlineMedia: await inlineMedia(content, "help-faq:" + id3)
        });
      }
    }
    for (const vote of catalog.votes) {
      if (vote.isActive === true && typeof vote.url === "string" && /^https:\/\//i.test(vote.url)) {
        rows.vote_sites.push({ sourceId: identifier(vote.id), name: vote.name, url_template: vote.url });
      }
    }
    for (const [field, title] of Object.entries({ rules: "Rules", privacy_policy: "Privacy policy", terms_of_service: "Terms of service" })) {
      const content = crafterHtml(catalog.legal?.[field]);
      if (!content.trim()) continue;
      const tag = "crafter-" + field.replaceAll("_", "-");
      rows.specialpages.push({
        sourceId: "legal:" + field,
        name: title,
        tag,
        content,
        inlineMedia: await inlineMedia(content, tag)
      });
    }
  }
  const orderIds = new Set();
  const orders = (catalog.orders ?? []).map((order) => {
    const id3 = identifier(order.id);
    if (orderIds.has(id3)) throw new Error("Duplicate order ID.");
    orderIds.add(id3);
    const currency = String(order.currency ?? "").toUpperCase();
    if (!/^[A-Z]{3}$/.test(currency) || typeof order.status !== "string" || order.status.length > 64 || typeof order.createdAt !== "string" || !Number.isFinite(Date.parse(order.createdAt)) || !Array.isArray(order.items ?? [])) {
      throw new Error("Invalid order.");
    }
    return {
      id: id3,
      customerId: order.customerId == null ? null : identifier(order.customerId),
      status: order.status,
      currency,
      amount: sourceAmount(order.amount),
      createdAt: order.createdAt,
      ...order.subscriptionId == null ? {} : { subscriptionId: identifier(order.subscriptionId) },
      items: (order.items ?? []).map((item) => {
        if (!Number.isSafeInteger(item.quantity) || item.quantity < 1) throw new Error("Invalid item quantity.");
        return { productId: identifier(item.productId), quantity: item.quantity, amount: sourceAmount(item.amount) };
      })
    };
  });
  if (totalBytes > 256 * 1024 * 1024) throw new Error("Store package too large.");
  signal.throwIfAborted();
  const manifest2 = {
    source: origin.origin,
    provider,
    mode: "local-staging",
    rows,
    bootstrap: { locale: null, config: { name } },
    externalHistory: { storeId: catalog.storeId ?? null, orders: [...orders, ...crafterArchivedOrders], productRules },
    mediaFiles: [...files].sort(),
    warnings
  };
  if (provider === "paynow") {
    manifest2.externalHistory.customers = catalog.customers;
    manifest2.externalHistory.subscriptions = catalog.subscriptions;
  }
  if (provider === "craftingstore" && input.startsWith("token:") && catalog.paymentFeed !== void 0) {
    manifest2.externalHistory.paymentFeed = catalog.paymentFeed;
  }
  if (crafterReview) manifest2.crafterReview = crafterReview;
  if (crafterHistory) {
    manifest2.crafterPrivateHistory = { ...crafterHistory, version: 1, source: origin.origin };
  }
  if (crafterHistory || crafterSliders) manifest2.crafterSourceDigest = await sha(input);
  await writeFile(join(output, "manifest.json"), JSON.stringify(manifest2) + "\n", { flag: "wx", mode: 384 });
  return { output, manifest: manifest2 };
}
function documentMatchesOrigin(input, origin) {
  const pack = JSON.parse(input.replace(/^\uFEFF/, ""));
  if (pack.format !== "zonely.craftingstore.v1" || new URL(pack.source).origin !== origin.origin) {
    throw new Error("Invalid CraftingStore JSON format or source domain.");
  }
  return pack;
}
async function readCraftingStore(get, warnings) {
  const list = async (resource) => {
    const result = await get("/v7/" + resource);
    if (result.success === false || !Array.isArray(result.data)) throw new Error("Invalid CraftingStore list: " + resource);
    return result.data;
  };
  const sourceCategories = await list("categories");
  const sourceProducts = await list("packages");
  const allCategories = new Map(sourceCategories.map((row) => [identifier(row.id), row]));
  const categories = [];
  for (const [id3, row] of allCategories) {
    const visited = new Set();
    for (let parent = row; parent && parent.enabled !== false && !visited.has(identifier(parent.id)); parent = allCategories.get(String(parent.parentId))) {
      visited.add(identifier(parent.id));
      if (!parent.parentId || parent.parentId === "0") {
        categories.push({
          id: id3,
          parentId: row.parentId && row.parentId !== "0" ? identifier(row.parentId) : null,
          name: row.name,
          description: row.description,
          image: row.image
        });
        break;
      }
    }
  }
  const available = new Set(categories.map((row) => row.id));
  const products = sourceProducts.filter((row) => row.enabled === true && available.has(String(row.categoryId))).map((row) => ({
    id: row.id,
    categoryId: row.categoryId,
    name: row.name,
    description: row.description,
    price: row.price,
    image: row.image
  }));
  let paymentFeed;
  try {
    paymentFeed = (await list("payments")).map((row) => {
      const epoch = row.timestamp;
      const createdAt = (typeof epoch === "string" || Number.isSafeInteger(epoch)) && /^\d{1,10}$/.test(String(epoch)) ? new Date(Number(epoch) * 1e3).toISOString() : typeof epoch === "string" && Number.isFinite(Date.parse(epoch)) ? epoch : null;
      return {
        name: typeof row.inGameName === "string" ? row.inGameName.slice(0, 255) : null,
        playerId: typeof row.uuid === "string" ? row.uuid.slice(0, 80) : null,
        productName: typeof row.packageName === "string" ? row.packageName.slice(0, 255) : null,
        amount: sourceAmount(row.price),
        createdAt
      };
    });
  } catch (error) {
    if (![401, 403, 404].includes(error.status)) throw error;
    warnings.push({ record: "payments", reason: "This key cannot read the CraftingStore payment feed." });
  }
  warnings.push({ record: "orders", reason: "CraftingStore payments lack transaction IDs and states for full order history." });
  return { categories, products, paymentFeed };
}
async function readPayNow(store, get, warnings) {
  const prefix = "/v1/stores/" + store;
  let storeInfo;
  try {
    storeInfo = await get(prefix);
    if (storeInfo?.id !== store || typeof storeInfo.name !== "string") {
      throw new Error("Invalid PayNow store ID or name.");
    }
  } catch (error) {
    if (![401, 403, 404].includes(error.status)) throw error;
    warnings.push({ record: "store", reason: "This key cannot read PayNow store settings." });
  }
  const packages = await get(prefix + "/products");
  if (!Array.isArray(packages)) throw new Error("Invalid PayNow product response.");
  const categories = new Map([["uncategorized", { id: "uncategorized", name: "PayNow products" }]]);
  const products = [];
  for (const product of packages) {
    if (product.store_id !== store) throw new Error("PayNow product belongs to another store.");
    if (product.is_hidden || product.allow_one_time_purchase === false) continue;
    if (!Number.isSafeInteger(product.price) || product.price < 0) throw new Error("Invalid PayNow price.");
    const tag = product.tags?.[0];
    const categoryId = tag ? identifier(tag.id) : "uncategorized";
    if (tag) categories.set(categoryId, { id: categoryId, name: tag.name, slug: tag.slug });
    products.push({
      id: identifier(product.id),
      categoryId,
      name: product.name,
      description: product.description,
      image: product.image_url || product.images?.[0]?.url,
      price: String(product.price),
      currency: null,
      commands: (product.commands ?? []).map((command) => ({
        content: command.content,
        stage: command.stage,
        onlineOnly: command.online_only,
        servers: command.override_execute_on_gameserver_ids ?? []
      })),
      subscription: product.allow_subscription === true
    });
  }
  const orders = await readPayNowPages("orders", 1e3, (order) => {
    if (order.store_id != null && order.store_id !== store || !Array.isArray(order.lines)) {
      throw new Error("Invalid PayNow order scope.");
    }
    return {
      id: order.id,
      customerId: order.customer_id,
      status: order.status,
      currency: order.currency,
      amount: { minorUnits: order.total_amount },
      createdAt: order.created_at,
      subscriptionId: order.subscription_id,
      items: order.lines.map((line) => ({ productId: line.product_id, quantity: line.quantity, amount: { minorUnits: line.price } }))
    };
  });
  let customers = [];
  try {
    customers = await readPayNowPages("customers", 900, (customer) => {
      if (customer.store_id !== store || typeof customer.created_at !== "string" || !Number.isFinite(Date.parse(customer.created_at))) throw new Error("Invalid PayNow customer scope or date.");
      const text2 = (value, limit = 255) => typeof value === "string" && value.length <= limit ? value : null;
      const platformProfile = customer.profile ?? customer.minecraft ?? customer.steam;
      const inferredPlatform = customer.profile ? null : customer.minecraft ? "minecraft" : customer.steam ? "steam" : null;
      return {
        id: customer.id,
        name: text2(customer.name ?? platformProfile?.name),
        createdAt: customer.created_at,
        platform: text2(platformProfile?.platform, 40) ?? inferredPlatform,
        playerId: text2(platformProfile?.id, 80),
        minecraftUuid: text2(customer.minecraft_uuid, 36),
        steamId: text2(customer.steam_id, 20),
        xboxXuid: text2(customer.xbox_xuid, 20)
      };
    });
  } catch (error) {
    if (![401, 403, 404].includes(error.status)) throw error;
    warnings.push({ record: "customers", reason: "This key cannot read PayNow customers." });
  }
  let subscriptions = [];
  try {
    subscriptions = await readPayNowPages("subscriptions", 900, (subscription) => {
      const customerId = identifier(subscription.customer_id ?? subscription.customer?.id);
      const currency = String(subscription.currency ?? "").toUpperCase();
      const timestamp = (value) => {
        if (value == null) return null;
        if (typeof value !== "string" || !Number.isFinite(Date.parse(value))) throw new Error("Invalid PayNow subscription date.");
        return value;
      };
      if (subscription.store_id !== store || !Array.isArray(subscription.lines) || !/^[A-Z]{3}$/.test(currency) || !["invalid", "created", "active", "canceled"].includes(subscription.status) || !Number.isSafeInteger(subscription.interval_value) || subscription.interval_value < 1 || typeof subscription.interval_scale !== "string" || !/^[a-z_]{1,20}$/.test(subscription.interval_scale)) {
        throw new Error("Invalid PayNow subscription scope or format.");
      }
      return {
        id: subscription.id,
        customerId,
        status: subscription.status,
        currency,
        createdAt: timestamp(subscription.created_at),
        periodStart: timestamp(subscription.current_period_start),
        periodEnd: timestamp(subscription.current_period_end),
        canceledAt: timestamp(subscription.canceled_at),
        interval: { unit: subscription.interval_scale, count: subscription.interval_value },
        cancelAtPeriodEnd: subscription.cancel_at_period_end === true,
        pastDue: subscription.past_due === true,
        nextBilling: subscription.next_billing_amount?.total == null ? null : sourceAmount({ minorUnits: subscription.next_billing_amount.total }),
        items: subscription.lines.map((line) => {
          if (line.store_id != null && line.store_id !== store) throw new Error("PayNow subscription product belongs to another store.");
          return {
            productId: identifier(line.product_id),
            quantity: Number.isSafeInteger(line.quantity) && line.quantity > 0 ? line.quantity : null,
            unitPrice: sourceAmount({ minorUnits: line.price }),
            productName: typeof line.product_name === "string" ? line.product_name.slice(0, 255) : null
          };
        })
      };
    });
  } catch (error) {
    if (![401, 403, 404].includes(error.status)) throw error;
    warnings.push({ record: "subscriptions", reason: "This key cannot read PayNow subscriptions." });
  }
  return {
    storeId: store,
    name: storeInfo?.name,
    description: storeInfo?.description,
    logo: storeInfo?.logo_url || storeInfo?.logo_square_url,
    categories: [...categories.values()],
    products,
    orders,
    customers,
    subscriptions
  };
  async function readPayNowPages(resource, pageLimit, map) {
    const rows = [];
    let after = null;
    for (let page = 0; page < pageLimit; page++) {
      const query = new URLSearchParams({ limit: "100", asc: "true" });
      if (after !== null) query.set("after", after);
      const entries = await get(prefix + "/" + resource + "?" + query);
      if (!Array.isArray(entries) || entries.length > 100) throw new Error("Invalid PayNow page: " + resource);
      for (const row of entries) {
        if (typeof row?.id !== "string" || !/^[1-9][0-9]{0,19}$/.test(row.id) || after !== null && BigInt(row.id) <= BigInt(after)) {
          throw new Error("Invalid PayNow page order or record ID: " + resource);
        }
        after = row.id;
        rows.push(map(row));
      }
      if (entries.length < 100) return rows;
    }
    throw new Error("PayNow history exceeds the job size limit: " + resource);
  }
}
async function readMineStore(get, warnings) {
  const settings = await get("/api/settings/get");
  const tree = await get("/api/categories/get");
  if (!Array.isArray(tree) || typeof settings.website_name !== "string") throw new Error("Invalid MineStoreCMS response.");
  const categories = new Map();
  const products = new Map();
  async function visit(list, parentId = null) {
    for (const node of list) {
      const id3 = identifier(node.idx);
      if (node.active === false || categories.has(id3)) continue;
      const slug = String(node.url ?? "").split("/").filter(Boolean).at(-1);
      if (!slug || !/^[A-Za-z0-9_-]{1,160}$/.test(slug)) throw new Error("Invalid MineStoreCMS category URL.");
      categories.set(id3, { id: id3, parentId, name: node.name, slug, description: node.description, image: node.img });
      const detail = await get("/api/categories/get/" + encodeURIComponent(slug), "POST");
      if (detail.category && String(detail.category.id) !== id3) throw new Error("MineStoreCMS category ID mismatch.");
      const items = detail.items ?? detail.category?.items ?? [];
      if (!Array.isArray(items)) throw new Error("Invalid MineStoreCMS product list.");
      for (const item of items) {
        if (item.active === false || item.is_unavailable === true) continue;
        const packageId = identifier(item.id);
        if (products.has(packageId)) continue;
        const details = typeof item.description === "string" ? item : await get("/api/items/get/guest/" + encodeURIComponent(packageId), "POST");
        if (details.success === false || details.id != null && identifier(details.id) !== packageId) {
          throw new Error("MineStoreCMS product details mismatch.");
        }
        products.set(packageId, {
          id: packageId,
          categoryId: id3,
          name: item.name,
          price: item.price,
          description: details.description,
          image: item.image || details.image,
          currency: settings.server?.currency ?? null,
          subscription: item.is_subs === true
        });
      }
      await visit(node.subcategories ?? [], id3);
    }
  }
  await visit(tree);
  warnings.push({ record: "orders", reason: "The MineStoreCMS storefront API does not include order history." });
  return { name: settings.website_name, description: settings.website_description, categories: [...categories.values()], products: [...products.values()] };
}

var tebexOrigin = new URL("https://headless.tebex.io/");
async function stageTebexHeadless(siteUrl, root, { apiKey, fetcher, signal, maxTotalBytes }) {
  if (!/^[A-Za-z0-9_-]{8,128}$/.test(apiKey)) throw new Error("Invalid Tebex token.");
  const output = await mkdtemp(join(root, "tebex-headless-"));
  await mkdir(join(output, "media"));
  const warnings = [];
  const files = new Set();
  const images = new Map();
  let requests2 = 0;
  let bytesRead = 0;
  const apiPath = "/api/accounts/" + encodeURIComponent(apiKey);
  async function download(url) {
    if (++requests2 > 2e3 || bytesRead > maxTotalBytes) throw new Error("Tebex package limit exceeded.");
    const response = await fetcher(url, { redirect: "error", signal: AbortSignal.any([signal, AbortSignal.timeout(12e3)]) });
    if (!response.ok) {
      await response.body?.cancel();
      throw Object.assign(new Error("Tebex HTTP " + response.status), { status: response.status });
    }
    const bytes = await readBounded(response);
    bytesRead += bytes.length;
    if (bytesRead > maxTotalBytes) throw new Error("Tebex package limit exceeded.");
    return bytes;
  }
  async function api2(path = "") {
    const result = JSON.parse((await download(new URL(apiPath + path, tebexOrigin))).toString("utf8"));
    if (!result || typeof result.data !== "object" || !result.data) throw new Error("Invalid Tebex response.");
    return result.data;
  }
  async function image(reference, record) {
    if (!reference) return null;
    try {
      const url = new URL(typeof reference === "string" ? reference : reference.url);
      if (url.protocol !== "https:" || url.port || url.username || url.password || url.origin === tebexOrigin.origin) {
        throw new Error("Invalid image URL.");
      }
      url.hash = "";
      if (!images.has(url.href)) images.set(url.href, (async () => {
        const bytes = await download(url);
        const extension = imageExtension(bytes);
        const name = await sha(bytes);
        const path = `media/${name}.${extension}`;
        if (!files.has(path)) {
          await writeFile(join(output, path), bytes, { flag: "wx" });
          files.add(path);
        }
        return { image_id: name, image_type: extension, path };
      })());
      return await images.get(url.href);
    } catch {
      warnings.push({ record, reason: "Tebex image unavailable." });
      return null;
    }
  }
  async function inlineImages(html, record) {
    const result = [];
    const sources = new Set([...html.matchAll(/<img\b[^>]*?\ssrc\s*=\s*(?:"([^"]*)"|'([^']*)')/gi)].map((match) => match[1] ?? match[2]));
    for (const source2 of sources) {
      const asset = await image(source2.replaceAll("&amp;", "&"), record);
      if (asset) result.push({ source: source2, file: asset.path });
    }
    return result;
  }
  const store = await api2();
  const categories = await api2("/categories?includePackages=1");
  if (!Number.isSafeInteger(store.id) || store.id < 1 || typeof store.name !== "string" || !store.name.trim() || !Array.isArray(categories)) {
    throw new Error("Invalid Tebex catalog.");
  }
  const rows = Object.fromEntries([
    "productcategories",
    "products",
    "broadcastscategories",
    "broadcasts",
    "menus",
    "footermenus",
    "specialpages",
    "suggestionscategories",
    "suggestions",
    "suggessionsmessages",
    "consultationssections",
    "consultations",
    "consultationsmessages",
    "broadcastscomments",
    "broadcaststags",
    "helptopics",
    "helpcenter",
    "vote_sites",
    "games"
  ].map((key) => [key, []]));
  const logo = await image(store.logo, "store:logo");
  rows.settings = {
    team: store.name,
    slogan: "",
    desc: typeof store.description === "string" ? store.description.replace(/<[^>]*>/g, "") : "",
    logo: logo?.image_id ?? null,
    logoType: logo?.image_type ?? null,
    favicon: null,
    faviconType: null
  };
  const seen = new Set();
  for (const category of categories) {
    if (!Number.isSafeInteger(category.id) || category.id < 1 || typeof category.name !== "string") {
      throw new Error("Invalid Tebex category.");
    }
    const categoryImage = await image(category.image, `category:${category.id}`);
    rows.productcategories.push({
      sourceId: category.id,
      parentSourceId: category.parent?.id ?? null,
      name: category.name,
      slug: category.slug || "tebex-kategori-" + category.id,
      content: "",
      image_id: categoryImage?.image_id ?? null,
      image_type: categoryImage?.image_type ?? null
    });
    for (const pkg of category.packages ?? []) {
      if (!Number.isSafeInteger(pkg.id) || pkg.id < 1 || typeof pkg.name !== "string" || typeof pkg.base_price !== "number" || !Number.isFinite(pkg.base_price) || pkg.base_price < 0 || !/^[A-Z]{3}$/.test(pkg.currency ?? "")) throw new Error("Invalid Tebex product.");
      if (seen.has(pkg.id)) throw new Error("Multiple categories for a Tebex product.");
      seen.add(pkg.id);
      const details = typeof pkg.description === "string" ? pkg.description : "";
      const record = `product:${pkg.id}`;
      const asset = await image(pkg.image || pkg.media?.find((item) => item.type === "image")?.url, record);
      rows.products.push({
        sourceId: pkg.id,
        categorySourceId: category.id,
        name: pkg.name,
        details,
        price: pkg.base_price,
        currency: pkg.currency,
        discountedPrice: null,
        stock: -1,
        duration: null,
        image_id: asset?.image_id ?? null,
        image_type: asset?.image_type ?? null,
        inlineMedia: await inlineImages(details, record)
      });
      if (pkg.type !== "single") warnings.push({ record, reason: "Tebex recurring sale or delivery settings need mapping." });
    }
  }
  const pages = await api2("/pages");
  if (!Array.isArray(pages)) throw new Error("Invalid Tebex page list.");
  for (const page of pages) {
    if (page.private || page.hidden || page.disabled) continue;
    const slug = page.slug;
    if (typeof slug !== "string" || typeof page.title !== "string" || typeof page.content !== "string") {
      warnings.push({ record: "pages", reason: "Incomplete Tebex page skipped." });
      continue;
    }
    rows.specialpages.push({
      sourceId: "page:" + slug,
      name: page.title,
      tag: slug,
      content: page.content,
      inlineMedia: await inlineImages(page.content, "page:" + slug)
    });
  }
  signal.throwIfAborted();
  if (bytesRead > maxTotalBytes) throw new Error("Tebex package limit exceeded.");
  const manifest2 = {
    source: new URL(siteUrl).origin,
    provider: "tebex",
    mode: "local-staging",
    rows,
    tebexStoreId: store.id,
    bootstrap: { locale: null, config: { name: store.name } },
    mediaFiles: [...files].sort(),
    warnings,
    commandHistory: { status: "requires-authorized-export" }
  };
  await writeFile(join(output, "manifest.json"), JSON.stringify(manifest2, null, 2) + "\n", { flag: "wx" });
  return { output, manifest: manifest2 };
}

var number = new Intl.NumberFormat(document.documentElement.lang);
var local = ["custom", "azuriom", "namelessmc", "minexon", "blysis"];
var maps = ["azuriom", "tebex", "paynow", "minestorecms", "craftingstore", "crafter"];
var external = ["crafter", "paynow", "minestorecms", "craftingstore"];
var step = $("login") ? "login" : "setup";
var busy = false;
function explain(error) {
  const msg = String(error?.message || "");
  if (Object.values(ZM_I18N).includes(msg)) return msg;
  if (error instanceof SyntaxError || /json|export|history|schema|file format|manifest/i.test(msg)) return t("json");
  if (/invalid url|domain|public HTTPS/i.test(msg)) return t("domain");
  if (/large|limit|size|exceed/i.test(msg)) return t("limits");
  if (/image|media|base64/i.test(msg)) return t("image");
  if (/credential|token|api|key|http|network|fetch|request|source|store|timeout|connect|authori[sz]/i.test(msg)) return t("sourceError");
  if (/price|credit/i.test(msg)) return t("price");
  if (/duplicate|conflict|collision/i.test(msg)) return t("conflict");
  return t("failure");
}
function warningText(row) {
  const reason = String(row.reason || "");
  const cat = String(row.record || "");
  const code = [
    [/reset|password/, "reset"],
    [/image|picture|base64/, "image"],
    [/balance|wallet/, "balance"],
    [/permission|restricted|cannot read|authorized|unauthori[sz]ed|forbidden/, "access"],
    [/deliver|recurring|role/, "delivery"],
    [/price|credit/, "price"],
    [/mapping|identity/, "mapping"],
    [/locale|language/, "language"],
    [/limit/, "limits"]
  ].find(([pattern]) => pattern.test(reason.toLowerCase()))?.[1] || "skipped";
  const id3 = cat.replace(
    /^(?:account|members?|customers?|product|orders?|categories|image|payment|players|balance|products|history|pages?|forum|subscriptions|payments|store|support|site|store-wallet)(?=:|$)/i,
    (part) => t({ members: "members", account: "members", member: "members", customers: "members", customer: "members", players: "members", products: "products", product: "products", categories: "categories", image: "images", order: "orders", orders: "orders", payment: "orders", payments: "orders" }[part] || "other")
  );
  return [id3, t(code)].filter(Boolean).join(" · ");
}
function show(name) {
  step = name;
  for (const el of ["login", "setup", "review", "done"]) if ($(el)) $(el).hidden = el !== name;
  $("sqInstallDynamicTitle").textContent = $(name).querySelector("h1").textContent;
  $("prev").hidden = name === "login" || name === "done";
  $("prev").textContent = name === "setup" ? t("close") : t("back");
  $("next").textContent = { login: t("next"), setup: t("preview"), review: t("check"), done: t("visit") }[name];
  window.scrollTo(0, 0);
}
function fields() {
  const p = $("provider").value;
  const file = local.includes(p) || p === "craftingstore" && $("fromFile").checked;
  $("fileChoice").hidden = p !== "craftingstore";
  $("offline").hidden = !file;
  $("online").hidden = file;
  $("host").required = !file;
  $("key").required = !file && p !== "crafter";
  $("legacy").required = file;
  $("historyBox").hidden = p !== "leaderos";
  $("sample").hidden = p !== "custom";
  $("keylabel").textContent = p === "crafter" ? t("crafter") : p === "paynow" ? t("storeId") + ":" + t("api") : p === "tebex" ? t("headless") : t("api");
  $("help").textContent = p === "crafter" ? t("scope") : "";
  $("key").value = "";
}
async function task(fn) {
  if (busy) return;
  busy = true;
  $("note").classList.remove("error");
  note("");
  const controls = [...document.querySelectorAll("button,select,input")].filter((c) => !c.disabled);
  controls.forEach((c) => c.disabled = true);
  try {
    await fn();
  } catch (error) {
    $("note").classList.add("error");
    note(error instanceof SyntaxError ? t("json") : explain(error));
    $("note").scrollIntoView({ block: "nearest" });
  } finally {
    controls.forEach((c) => c.disabled = false);
    busy = false;
  }
}
function originOf(value) {
  if (typeof value !== "string" || !value.trim()) throw new Error(t("domain"));
  const url = new URL(/^https?:\/\//i.test(value) ? value : "https://" + value);
  if (url.pathname !== "/" || url.port || url.username || url.password || url.search || url.hash || !/^https?:$/.test(url.protocol))
    throw new Error(t("domain"));
  return new URL("https://" + url.hostname);
}
async function readJson(file) {
  if (!file || file.size > 12582912) throw new Error(t("size"));
  return JSON.parse((await file.text()).replace(/^\uFEFF/, ""));
}
async function prepare() {
  const provider = $("provider").value;
  const file = $("offline").hidden ? null : await readJson($("legacy").files[0]);
  const origin = originOf(file ? file.source : $("host").value.trim());
  const key = $("key").value.trim();
  const options = { fetcher: source, signal: AbortSignal.timeout(9e5), apiKey: key, maxTotalBytes: 268435456, allowExternalImages: true };
  note(t("reading"));
  await start(provider, origin.hostname);
  if (file && provider !== "craftingstore") {
    await stageAzuriomPackage(origin, "", JSON.stringify(file), provider);
  } else if (external.includes(provider)) {
    let input = key;
    if (provider === "craftingstore") input = file ? JSON.stringify(file) : "token:" + key;
    if (provider === "crafter") input = key ? JSON.stringify({ source: origin.origin, appToken: key }) : "crafter-storefront";
    if (file) options.fetcher = async () => {
      throw new Error("Offline export.");
    };
    await stageExternalCatalog(origin, "", input, provider, options);
  } else {
    const capture = provider === "tebex" ? stageTebexHeadless : stageLeaderOsHeadless;
    await capture(origin.href, "", options);
  }
  const data = manifest();
  if (!data || data.source !== origin.origin) throw new Error(t("json"));
  if (provider === "leaderos" && $("history").files[0]) {
    const history2 = await readJson($("history").files[0]);
    if (history2.source !== data.source || history2.version !== 1 || data.privateHistory) throw new Error(t("json"));
    data.privateHistory = history2;
  }
  for (const group of [data.privateHistory, data.crafterPrivateHistory]) {
    for (const user of group?.accounts || []) delete user.passwordHash;
  }
  await upload("manifest.json", JSON.stringify(data) + "\n");
  $("key").value = "";
  $("from").textContent = origin.hostname + " → " + location.hostname;
  $("counts").replaceChildren();
  const history = data.privateHistory || data.crafterPrivateHistory || {};
  const stats = [
    [t("members"), history.accounts?.length || 0],
    [t("categories"), data.rows.productcategories.length],
    [t("products"), data.rows.products.length],
    [t("orders"), (history.orders?.length || 0) + (data.externalHistory?.orders?.length || 0)],
    [t("images"), data.mediaFiles.length]
  ];
  for (const [label, count] of stats) {
    const el = document.createElement("div"), n = document.createElement("strong");
    n.textContent = number.format(count);
    el.append(n, label);
    $("counts").append(el);
  }
  const warnings = data.warnings || [];
  $("warnings").replaceChildren();
  $("warningBox").hidden = !warnings.length;
  $("warningCount").textContent = t("reviewWarnings") + " (" + number.format(warnings.length) + ")";
  for (const row of warnings.slice(0, 100)) {
    const item = document.createElement("li");
    item.textContent = warningText(row).slice(0, 400);
    $("warnings").append(item);
  }
  const needs = maps.includes(provider) || provider === "namelessmc" && !!data.azuriomReview?.storeWallets;
  $("prices").replaceChildren();
  $("mapping").hidden = !needs || !data.rows.products.length;
  $("manual").required = !$("mapping").hidden;
  $("manual").checked = false;
  if (needs) for (const product of data.rows.products) {
    const input = document.createElement("input"), label = document.createElement("label");
    input.className = "form-control form-control-solid";
    input.type = "number";
    input.min = "1";
    input.max = "4294967295";
    input.required = true;
    input.dataset.id = product.sourceId;
    if (Number(product.price) > 0 && Number.isInteger(Number(product.price))) input.value = product.price;
    label.append(String(product.name) + " · " + String(product.price), input);
    $("prices").append(label);
  }
  resetReview();
  note("");
  show("review");
}
function resetReview() {
  $("confirmation").hidden = true;
  $("backup").checked = false;
  $("backup").required = false;
  $("next").textContent = t("check");
}
async function review() {
  const applying = !$("confirmation").hidden;
  const prices = Object.fromEntries([...$("prices").querySelectorAll("input")].map((i) => [i.dataset.id, Number(i.value)]));
  note(applying ? t("importing") : t("checking"));
  const result = await api(applying ? "apply" : "review", { prices, manual: $("manual").checked, game: $("game").value, editor: $("editor").value.trim(), backup: $("backup").checked });
  if (applying) {
    $("result").textContent = t("records") + " · " + number.format(Object.values(result.counts).reduce((sum, x) => sum + Number(x), 0)) + "   /   " + t("warnings") + " · " + number.format(result.warnings);
    $("finished").textContent = result.removed ? t("removed") : result.toolRemoved ? t("kept") : t("locked");
    show("done");
  } else {
    $("destination").textContent = result.domain + " · " + result.editor;
    $("confirmation").hidden = false;
    $("backup").required = true;
    $("next").textContent = t("import");
    $("confirmation").scrollIntoView({ block: "center" });
  }
  note("");
}
for (const form of document.forms) form.addEventListener("submit", (event) => {
  event.preventDefault();
  task(async () => {
    if (step === "login") {
      await api("unlock", { code: $("code").value.trim() });
      location.reload();
    } else if (step === "setup") await prepare();
    else if (step === "review") await review();
  });
});
$("provider")?.addEventListener("change", fields);
$("fromFile")?.addEventListener("change", fields);
$("review")?.addEventListener("input", (e) => {
  if (e.target.id !== "backup") resetReview();
});
$("prev").onclick = () => task(async () => {
  if (step === "review") {
    if (!$("confirmation").hidden) {
      resetReview();
      return;
    }
    await api("cancel");
    show("setup");
  } else {
    await api("logout");
    location.replace("/");
  }
});
$("next").onclick = () => {
  if (step === "done") location.replace("/");
  else $(step).requestSubmit();
};
if ($("provider")) fields();
show(step);

ZONELY_JS;
    ?>
</script>
</body>
</html>
<?php
}


serve();
