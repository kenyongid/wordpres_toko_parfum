<?php


/**
 * @wp-staging
 * Site         : http://rayasah.test/rayasah
 * Parent       : http://rayasah.test
 * Created at   : 04.07.2025 07:55:59
 * Updated at   : 04.07.2025 07:55:59
 * Read more    : https://wp-staging.com/docs/create-a-staging-site-clone-wordpress/
 */



define('WP_CACHE', false);



/**

 * The base configuration for WordPress

 *

 * The wp-config.php creation script uses this file during the installation.

 * You don't have to use the website, you can copy this file to "wp-config.php"

 * and fill in the values.

 *

 * This file contains the following configurations:

 *

 * * Database settings

 * * Secret keys

 * * Database table prefix

 * * ABSPATH

 *

 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/

 *

 * @package WordPress

 */



// ** Database settings - You can get this info from your web host ** //

/** The name of the database for WordPress */

define( 'DB_NAME', 'rayasah' );



/** Database username */

define( 'DB_USER', 'root' );



/** Database password */

define( 'DB_PASSWORD', '' );



/** Database hostname */

define( 'DB_HOST', 'localhost' );



/** Database charset to use in creating database tables. */

define( 'DB_CHARSET', 'utf8' );



/** The database collate type. Don't change this if in doubt. */

define( 'DB_COLLATE', '' );



// if ( !defined('WP_CLI') ) {

//     define('WP_SITEURL', 'http://rayasah.test/rayasah');

//     define('WP_HOME', 'http://rayasah.test/rayasah');

// }







/**#@+

 * Authentication unique keys and salts.

 *

 * Change these to different unique phrases! You can generate these using

 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.

 *

 * You can change these at any point in time to invalidate all existing cookies.

 * This will force all users to have to log in again.

 *

 * @since 2.6.0

 */

define( 'AUTH_KEY',         '6FUiM15i4Ub0VDVOrIG8Q3XXf3DcWYa1JMHObgtTIpdzO4clzolpTSstztnUdyOt' );

define( 'SECURE_AUTH_KEY',  'MuwMeeBAQIZbigDEgnWxq525tQRAw83S8f8LHsWlpnuOeUTxiGZZrjcCyeZNmOQv' );

define( 'LOGGED_IN_KEY',    'a1HzGZIM8XRfXHZfAZFgxnbC2iibzfeunRvyhguA4Mzkv8QxDt9PT94d5GoMDQ2g' );

define( 'NONCE_KEY',        'RVayEDdxlLNpDlD3fHklumVvVRuDaoPLcpYx8AiLTCb9BVCon8hPNMR3L9EeInMv' );

define( 'AUTH_SALT',        'VHSSTCRmMsjAfB0mtfdcPT3S0j6YbYIkxIQFo46EBSIe3YP2lAH8izSrG6HB6js5' );

define( 'SECURE_AUTH_SALT', 'QkRR9nj8XRRN1KtAsLldq4dZy6NpWyghPzHeGPUXimDtnbF4CPT3fyr5nTE23Dcv' );

define( 'LOGGED_IN_SALT',   'h4F3096s3p68RDMp6cSvw5pDMbLHoA0y8H2zHz1i2UqpOoo9Qu62GHHIf38SEfvC' );

define( 'NONCE_SALT',       'JMtcaTRO8YjrIv6dJDpOC6Bh1hJZRB3OqPkUIj7ELscmeB8c5ai28PYm8bBIgQOJ' );



/**#@-*/



/**

 * WordPress database table prefix.

 *

 * You can have multiple installations in one database if you give each

 * a unique prefix. Only numbers, letters, and underscores please!

 *

 * At the installation time, database tables are created with the specified prefix.

 * Changing this value after WordPress is installed will make your site think

 * it has not been installed.

 *

 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix

 */
$table_prefix = 'wpstg0_'; // Changed by WP STAGING



/**

 * For developers: WordPress debugging mode.

 *

 * Change this to true to enable the display of notices during development.

 * It is strongly recommended that plugin and theme developers use WP_DEBUG

 * in their development environments.

 *

 * For information on other constants that can be used for debugging,

 * visit the documentation.

 *

 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/

 */

define('WP_DEBUG', false);



/* Add any custom values between this line and the "stop editing" line. */







/* That's all, stop editing! Happy publishing. */



/** Absolute path to the WordPress directory. */

define('WP_LANG_DIR', __DIR__ . '/wp-content/languages');
define('DISABLE_WP_CRON', false);
if ( ! defined( 'WP_ENVIRONMENT_TYPE' ) ) {
    define('WP_ENVIRONMENT_TYPE', 'staging');
}
define('WP_DEVELOPMENT_MODE', 'all');
if ( ! defined( 'WPSTAGING_DEV_SITE' ) ) {
    define('WPSTAGING_DEV_SITE', true);
}
define('UPLOADS', 'wp-content/uploads');
define('WP_PLUGIN_DIR', __DIR__ . "/wp-content/plugins");
define('WP_PLUGIN_URL', 'http://rayasah.test/rayasah/wp-content/plugins');
define('WP_DEBUG_LOG', false);
define('WP_DEBUG_DISPLAY', false);
define('JETPACK_STAGING_MODE', true);
if ( ! defined( 'ABSPATH' ) ) {

	define( 'ABSPATH', __DIR__ . '/' );

}



/** Sets up WordPress vars and included files. */

require_once ABSPATH . 'wp-settings.php';

