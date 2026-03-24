<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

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
define( 'AUTH_KEY',          'Z}58LFgUTZ[*p@B),x>DF)+8q-^0(}/.jx^uq2!nFjxv9ME&)HZC31*G!ZIz6`Sf' );
define( 'SECURE_AUTH_KEY',   'DT1MqwC[#t=?dW.=|X xAe^I#jI}=Yzd&O$-.I}?>6XfIMZ@4d2~d5<606,x}lTb' );
define( 'LOGGED_IN_KEY',     '.x%L`<M#{;qjGOpm^n_t? /i@CqX&v5C]%+bv*GjH1~3z4d0%>hhmJq@xyqL)TaJ' );
define( 'NONCE_KEY',         '+m&{|K-JBnj>ZmE|VIr#]^GSDT^}H_U-LgjSgaT<{YxjB51Aq=Um(qaoZ!m>m_IP' );
define( 'AUTH_SALT',         'jxj=$2QPeNe6sIs!Is+V+=<$MpdMl&J!9dAyF^|{5m}{:7cy,%,+V4LX@&LRQZsL' );
define( 'SECURE_AUTH_SALT',  '~ NfFIf91%5oFi&7!UUBdLzbN&cacw$jG.56[k^PWwnoeCnRS3i&@cscI;}?[t&d' );
define( 'LOGGED_IN_SALT',    '4ZRqv}ZUhgem_Meg{g:np.?,>wjM@@C`_FGfmDJ]UuF2Z7kz4Tk/AU/(3YP$+i|G' );
define( 'NONCE_SALT',        'X$}$2;&s][#)vuxDBehk)I:O]]38%<JNZZ.k|kGNd=(Av*x#Mr (;wUY>mNjM%=l' );
define( 'WP_CACHE_KEY_SALT', '1iyea~e&f|$q9_,)jku/R[Lx NH3+Xd,|om_s9C/-+$T*ts=Ialx5u9&`S-s@E]u' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
