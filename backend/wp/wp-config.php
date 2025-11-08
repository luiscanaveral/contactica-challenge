<?php
/** WordPress base configuration file */

define("DB_NAME", getenv("WORDPRESS_DB_NAME"));
define("DB_USER", getenv("WORDPRESS_DB_USER"));
define("DB_PASSWORD", getenv("WORDPRESS_DB_PASSWORD"));
define("DB_HOST", getenv("WORDPRESS_DB_HOST"));
define("DB_CHARSET", "utf8");
define("DB_COLLATE", "");

$table_prefix = "wp_";

/** Enable debugging */
define("WP_DEBUG", true);
define("WP_DEBUG_LOG", true);
define("WP_DEBUG_DISPLAY", false);
@ini_set("display_errors", 0);

/** Authentication Unique Keys and Salts */
define(
    "AUTH_KEY",
    'i/h9/Eb=-,!N59^`qrJX3`_K6*vyuf;d|5sSJv0&]SZ|pCH$O|N$1082*gA&oo~$',
);
define(
    "SECURE_AUTH_KEY",
    'AS>|f2u^#<W^ )@p|il?:sbbCj*W[LL>;_2.dg5<gmj;[E-.vXr0_ys=;{]$Jl.v',
);
define(
    "LOGGED_IN_KEY",
    'r<5-`wEN1/#g+;ik)/{]0x7M8D$sh)NM$tRZynXF3`D]+r,#<5Y`TERWop;7C.b<',
);
define(
    "NONCE_KEY",
    'Oa>%3M{CsUw$p8:,1~ JY_q|@69EPOUv8YvJ/v5g2=arNm)v`[*_!W|,;QC~f-O9',
);
define(
    "AUTH_SALT",
    "eBGU:l!3ZZHVa}/pfQ<Jw;VQ|H>H6ey)xsb-K2_Zog s-l(DG9lY0{ok*] 1~da?",
);
define(
    "SECURE_AUTH_SALT",
    'bR(3_`{Wi^^<TXn=-/-U4Z+Y|r+r+Q5@0ynsk_XJ3FD|6=qt_E%/;$RNe^++ZXSL',
);
define(
    "LOGGED_IN_SALT",
    "Qlb]..iem27l!s5--H-y1aj),-I+A/(|N+9m{GsK*!uwbp?[b{|u(ImkJ=IhrsC0",
);
define(
    "NONCE_SALT",
    ",y||`qW#Mhz#+S7Dr?vpmJ?+,l-OW-2}:&+taq##+.?9RMv|Oj-@a9A[nb/~%~##",
);

/** Absolute path to the WordPress directory. */
if (!defined("ABSPATH")) {
    define("ABSPATH", __DIR__ . "/");
}

/** Sets up WordPress vars and includes files. */
require_once ABSPATH . "wp-settings.php";
