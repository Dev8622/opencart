<?php
/**
 *	//MODIF@Gulger:2024-04-16 #  # setting up a global config to navigate
*/

/* ---------------------------------------------------------------------------------
* Configure the options below based on your setup
*/

$DB_DRIVER		= 'mysql'; 				# Production Database driver;
$DB_HOSTNAME	= 'localhost'; 			# Production Database hostname;
$DB_USERNAME	= 'pesltdne_ecomm'; 		# Production Database username;
$DB_PASSWORD	= 'Ec0mm@cccess'; 			# Production Database password;
$DB_DATABASE	= 'pesltdne_bruton'; 		# Production Database database;
$DB_PREFIX		= ''; 					# Production Database prefix;

$SABE_DB_PREFIX		= 'pesltdne_sabe.'; # Production SABE interconnection database name; In case of NON-SABE ONLY
$SHARED_DB_PREFIX	= 'pesltdne_shared.'; 	# Production SHARED interconnection database name;
$PASSWORD_DB_PREFIX	= 'pesltdne_Password.'; # Production PASSWORD interconnection database name;
$MSOFT_DB_PREFIX	= 'pesltdne_msoft.'; 	# Production MSOFT interconnection database name;
$REGISTER_TO_SABE	= 1; 				# Production registration to sabe required; In case of NON-SABE ONLY
$API_USER			= 'gu8td8dgy3u'; 	# Production API/webservice username
$API_PASS			= 'pg83vsodnfr'; 	# Production API/webservice password 
$PORTAL_REFER		= 'Brutons';			# Portal/ site name

$SABE				= 1;			# Incase of -- SABE ONLY ---
$PIN_COLOUR			= 'cccccc';		# Incase of -- SABE ONLY ---

$SMTP_HOST  = 'mail.pesltd.net'; 		# SMTP HOST
$SMTP_UNAME = 'no-reply@pesltd.net';	# SMTP USERNAME 
$SMTP_PWORD = 'replYNot@2024';			# SMTP PASSWORD

/* ---------------------------------------------------------------------------------
* Do Not Change anything below this is NOT for configuration purposes
* unless you know what you are doing ;)
*/

date_default_timezone_set('Europe/London'); # setting default zone to london;

// running on development environment;
if($_SERVER['HTTP_HOST'] == "localhost")
{
	$SERVER_URL = "http://localhost/php5/brutonsltd";
	$DIR_BASE 	= $_SERVER['DOCUMENT_ROOT'] . "/php5/brutonsltd";

	$DB_DRIVER		= 'mysql'; 				# Development Database driver;
	$DB_HOSTNAME	= 'localhost'; 			# Development Database hostname;
	$DB_USERNAME	= 'root'; 				# Development Database username;
	$DB_PASSWORD	= ''; 					# Development Database password;
	$DB_DATABASE	= 'camwhea1_sabe'; 		# Development Database database;
	$DB_PREFIX		= ''; 					# Development Database prefix;

	$SABE_DB_PREFIX		= 'camwhea1_sabe.'; # Development SABE interconnection database name; In case of NON-SABE ONLY
	$SHARED_DB_PREFIX	= 'camwhea1_shared.'; # Development SHARED interconnection database name;
	$PASSWORD_DB_PREFIX	= 'camwhea1_password.'; # Development PASSWORD interconnection database name;
	$MSOFT_DB_PREFIX	= 'camwhea1_msoft.';    # Development PREFIX interconnection database name;
}
else
{
	$SERVER_URL = ($_SERVER['HTTPS'] == 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST']; # main hosting origin server;
	$DIR_BASE 	= $_SERVER['DOCUMENT_ROOT']; # main base, usualy points to `public_html`
}

$WEBSERVICE_URL = "$SERVER_URL/webservice/";

// OTHER MISC VALUES
define("ASSOCIATE_COUNT", 4);
define("MIRROR_COUNT", 4); // MODIF@Veda:2025-01-22 # added mirrors
define("BRAND_COUNT", 10);
define("DEFAULT_BRAND_CODE", 'brand_01');
define("CUST_PATH_CODE", 'config_customer_uploads_path1'); # sabe == 1
define("BANK_REC_COUNT", 10);

$SITE_ASSOCIATES = array("Shop and Bakery Equipment", "Brutons", "Camwheat", "Crypto Peerless", "Stott Benham");

// MODIF@Gulger:2024-10-10 # new image root to manage in settings
$IMAGE_ROOTS = ["assets", "flags", "categories", "categories", "manufacturers", "serviceteam", "system", "internal", "pdfs", "resources", "spareparts", "materials", "misc", "models", "standards", "knowledge_base", "manuals"];
?>