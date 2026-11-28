<?php
/**
 * Writes a translation template (.pot) without WP-CLI.
 *
 * Usage: php tools\make-pot.php <folder> <text-domain> <output.pot> [Project name]
 *
 * Collects:
 * - PHP gettext calls (__, _e, _x, _ex, _n, _nx, esc_html__, esc_html_e,
 *   esc_html_x, esc_attr__, esc_attr_e, esc_attr_x) with "translators:" comments;
 * - JS calls to __, _x, _n, _nx from wp.i18n;
 * - pattern file headers (Title, Description), with WordPress's contexts;
 * - theme.json template part and custom template titles, style variation titles;
 * - block.json title, description and keywords.
 *
 * With WP-CLI installed, `wp i18n make-pot` gives the same result and is the
 * reference tool; this script exists so the template can be built here too.
 *
 * @package AppCave
 */

// phpcs:disable -- Development tool, not shipped (tools/ is in .distignore).

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

if ( $argc < 4 ) {
	fwrite( STDERR, "Usage: php make-pot.php <folder> <text-domain> <output.pot> [Project name]\n" );
	exit( 1 );
}

$root    = rtrim( str_replace( '\\', '/', realpath( $argv[1] ) ), '/' );
$domain  = $argv[2];
$output  = $argv[3];
$project = isset( $argv[4] ) ? $argv[4] : $domain;
$skip    = '#/(vendor|node_modules|tests|tools|test-results|playwright-report|design|\.git)/#';

$entries = array();

/**
 * Add one string.
 */
function pot_add( &$entries, $msgid, $file, $line, $context = null, $plural = null, $comment = null ) {
	if ( '' === $msgid ) {
		return;
	}
	$key = ( null === $context ? '' : $context . "\x04" ) . $msgid;
	if ( ! isset( $entries[ $key ] ) ) {
		$entries[ $key ] = array(
			'msgid'    => $msgid,
			'context'  => $context,
			'plural'   => $plural,
			'refs'     => array(),
			'comments' => array(),
		);
	}
	$entries[ $key ]['refs'][] = $file . ( $line ? ':' . $line : '' );
	if ( $comment && ! in_array( $comment, $entries[ $key ]['comments'], true ) ) {
		$entries[ $key ]['comments'][] = $comment;
	}
}

$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) );
$list  = array();
foreach ( $files as $file ) {
	$path = str_replace( '\\', '/', $file->getPathname() );
	if ( preg_match( $skip, $path . '/' ) || preg_match( '/\.min\.js$/', $path ) ) {
		continue;
	}
	$list[] = $path;
}
sort( $list );

// Function name => argument positions: [ msgid, plural, context, domain ].
$php_functions = array(
	'__'         => array( 0, null, null, 1 ),
	'_e'         => array( 0, null, null, 1 ),
	'esc_html__' => array( 0, null, null, 1 ),
	'esc_html_e' => array( 0, null, null, 1 ),
	'esc_attr__' => array( 0, null, null, 1 ),
	'esc_attr_e' => array( 0, null, null, 1 ),
	'_x'         => array( 0, null, 1, 2 ),
	'_ex'        => array( 0, null, 1, 2 ),
	'esc_html_x' => array( 0, null, 1, 2 ),
	'esc_attr_x' => array( 0, null, 1, 2 ),
	'_n'         => array( 0, 1, null, 3 ),
	'_nx'        => array( 0, 1, 3, 4 ),
);

foreach ( $list as $path ) {
	$rel = substr( $path, strlen( $root ) + 1 );
	$ext = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
	$src = file_get_contents( $path );

	if ( 'php' === $ext ) {
		// Pattern headers.
		if ( 0 === strpos( $rel, 'patterns/' ) && preg_match( '#^\s*<\?php\s*/\*\*(.*?)\*/#s', $src, $doc ) ) {
			foreach ( array( 'Title' => 'Pattern title', 'Description' => 'Pattern description' ) as $field => $ctx ) {
				if ( preg_match( '/^\s*\*\s*' . $field . ':\s*(.+)$/m', $doc[1], $m ) ) {
					pot_add( $entries, trim( $m[1] ), $rel, 0, $ctx );
				}
			}
		}

		$tokens  = token_get_all( $src );
		$count   = count( $tokens );
		$comment = null;
		$comment_line = 0;
		for ( $i = 0; $i < $count; $i++ ) {
			$t = $tokens[ $i ];
			if ( is_array( $t ) && ( T_COMMENT === $t[0] || T_DOC_COMMENT === $t[0] ) ) {
				if ( preg_match( '/translators:(.*?)(\*\/)?$/s', $t[1], $m ) ) {
					$text         = preg_replace( '#^\s*(//|/\*+|\*)\s?#m', '', 'translators:' . $m[1] );
					$comment      = trim( preg_replace( '/\s+/', ' ', $text ) );
					$comment_line = $t[2];
				}
				continue;
			}
			if ( ! is_array( $t ) || T_STRING !== $t[0] || ! isset( $php_functions[ $t[1] ] ) ) {
				continue;
			}
			// Skip method calls and definitions.
			$p = $i - 1;
			while ( $p >= 0 && is_array( $tokens[ $p ] ) && T_WHITESPACE === $tokens[ $p ][0] ) {
				$p--;
			}
			if ( $p >= 0 && is_array( $tokens[ $p ] ) && in_array( $tokens[ $p ][0], array( T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION ), true ) ) {
				continue;
			}
			$j = $i + 1;
			while ( $j < $count && is_array( $tokens[ $j ] ) && T_WHITESPACE === $tokens[ $j ][0] ) {
				$j++;
			}
			if ( $j >= $count || '(' !== $tokens[ $j ] ) {
				continue;
			}
			// Read the arguments: string literals only; anything else marks the argument as dynamic.
			$args  = array();
			$cur   = null;
			$depth = 0;
			for ( $k = $j + 1; $k < $count; $k++ ) {
				$a = $tokens[ $k ];
				if ( '(' === $a || '[' === $a ) {
					$depth++;
					$cur = false;
					continue;
				}
				if ( ')' === $a || ']' === $a ) {
					if ( 0 === $depth ) {
						$args[] = $cur;
						break;
					}
					$depth--;
					continue;
				}
				if ( ',' === $a && 0 === $depth ) {
					$args[] = $cur;
					$cur    = null;
					continue;
				}
				if ( is_array( $a ) && in_array( $a[0], array( T_WHITESPACE, T_COMMENT ), true ) ) {
					continue;
				}
				if ( 0 === $depth && is_array( $a ) && T_CONSTANT_ENCAPSED_STRING === $a[0] && null === $cur ) {
					$cur = stripcslashes( substr( $a[1], 1, -1 ) );
					if ( "'" === $a[1][0] ) {
						$cur = str_replace( array( "\\'", '\\\\' ), array( "'", '\\' ), substr( $a[1], 1, -1 ) );
					}
					continue;
				}
				$cur = false;
			}
			list( $pi, $pp, $pc, $pd ) = $php_functions[ $t[1] ];
			$arg_domain = isset( $args[ $pd ] ) ? $args[ $pd ] : null;
			if ( $arg_domain !== $domain || ! isset( $args[ $pi ] ) || ! is_string( $args[ $pi ] ) ) {
				continue;
			}
			$use_comment = ( $comment && $t[2] - $comment_line <= 3 ) ? $comment : null;
			pot_add(
				$entries,
				$args[ $pi ],
				$rel,
				$t[2],
				null !== $pc && isset( $args[ $pc ] ) && is_string( $args[ $pc ] ) ? $args[ $pc ] : null,
				null !== $pp && isset( $args[ $pp ] ) && is_string( $args[ $pp ] ) ? $args[ $pp ] : null,
				$use_comment
			);
			$comment = null;
		}
	} elseif ( 'js' === $ext ) {
		$q = "('(?:[^'\\\\]|\\\\.)*'|\"(?:[^\"\\\\]|\\\\.)*\")";
		if ( preg_match_all( '/\b__\(\s*' . $q . '\s*,\s*[\'"]' . preg_quote( $domain, '/' ) . '[\'"]\s*\)/', $src, $ms, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $ms[1] as $m ) {
				$line = substr_count( substr( $src, 0, $m[1] ), "\n" ) + 1;
				pot_add( $entries, stripcslashes( substr( $m[0], 1, -1 ) ), $rel, $line );
			}
		}
		if ( preg_match_all( '/\b_x\(\s*' . $q . '\s*,\s*' . $q . '\s*,\s*[\'"]' . preg_quote( $domain, '/' ) . '[\'"]\s*\)/', $src, $ms, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $ms[1] as $n => $m ) {
				$line = substr_count( substr( $src, 0, $m[1] ), "\n" ) + 1;
				pot_add( $entries, stripcslashes( substr( $m[0], 1, -1 ) ), $rel, $line, stripcslashes( substr( $ms[2][ $n ][0], 1, -1 ) ) );
			}
		}
	} elseif ( 'json' === $ext ) {
		$data = json_decode( $src, true );
		if ( ! is_array( $data ) ) {
			continue;
		}
		if ( 'theme.json' === $rel ) {
			foreach ( isset( $data['templateParts'] ) ? $data['templateParts'] : array() as $part ) {
				if ( ! empty( $part['title'] ) ) {
					pot_add( $entries, $part['title'], $rel, 0, 'Template part name' );
				}
			}
			foreach ( isset( $data['customTemplates'] ) ? $data['customTemplates'] : array() as $tpl ) {
				if ( ! empty( $tpl['title'] ) ) {
					pot_add( $entries, $tpl['title'], $rel, 0, 'Custom template name' );
				}
			}
		} elseif ( 0 === strpos( $rel, 'styles/' ) && ! empty( $data['title'] ) ) {
			pot_add( $entries, $data['title'], $rel, 0, 'Style variation name' );
		} elseif ( 'block.json' === basename( $rel ) && isset( $data['textdomain'] ) && $data['textdomain'] === $domain ) {
			if ( ! empty( $data['title'] ) ) {
				pot_add( $entries, $data['title'], $rel, 0, 'block title' );
			}
			if ( ! empty( $data['description'] ) ) {
				pot_add( $entries, $data['description'], $rel, 0, 'block description' );
			}
			foreach ( isset( $data['keywords'] ) ? $data['keywords'] : array() as $kw ) {
				pot_add( $entries, $kw, $rel, 0, 'block keyword' );
			}
		}
	}
}

/**
 * Quote a string for a .pot file.
 */
function pot_quote( $s ) {
	$s = addcslashes( $s, "\\\"\t" );
	$s = str_replace( array( "\r\n", "\n" ), '\n', $s );
	return '"' . $s . '"';
}

$out  = "# Copyright (C) 2026 Mozi2WP\n";
$out .= "# This file is distributed under the GNU General Public License v2 or later.\n";
$out .= "msgid \"\"\nmsgstr \"\"\n";
$out .= '"Project-Id-Version: ' . $project . "\\n\"\n";
$out .= "\"MIME-Version: 1.0\\n\"\n";
$out .= "\"Content-Type: text/plain; charset=UTF-8\\n\"\n";
$out .= "\"Content-Transfer-Encoding: 8bit\\n\"\n";
$out .= '"POT-Creation-Date: ' . gmdate( 'Y-m-d\TH:i:s+00:00' ) . "\\n\"\n";
$out .= "\"PO-Revision-Date: YEAR-MO-DA HO:MI+ZONE\\n\"\n";
$out .= "\"Last-Translator: FULL NAME <EMAIL@ADDRESS>\\n\"\n";
$out .= "\"Language-Team: LANGUAGE <LL@li.org>\\n\"\n";
$out .= "\"X-Generator: AppCave tools/make-pot.php\\n\"\n";
$out .= '"X-Domain: ' . $domain . "\\n\"\n";

foreach ( $entries as $e ) {
	$out .= "\n";
	foreach ( $e['comments'] as $c ) {
		$out .= '#. ' . $c . "\n";
	}
	$out .= '#: ' . implode( ' ', array_unique( $e['refs'] ) ) . "\n";
	if ( false !== strpos( $e['msgid'], '%' ) ) {
		$out .= "#, php-format\n";
	}
	if ( null !== $e['context'] ) {
		$out .= 'msgctxt ' . pot_quote( $e['context'] ) . "\n";
	}
	$out .= 'msgid ' . pot_quote( $e['msgid'] ) . "\n";
	if ( null !== $e['plural'] ) {
		$out .= 'msgid_plural ' . pot_quote( $e['plural'] ) . "\n";
		$out .= "msgstr[0] \"\"\nmsgstr[1] \"\"\n";
	} else {
		$out .= "msgstr \"\"\n";
	}
}

if ( ! is_dir( dirname( $output ) ) ) {
	mkdir( dirname( $output ), 0777, true );
}
file_put_contents( $output, $out );
fwrite( STDOUT, count( $entries ) . ' strings written to ' . $output . "\n" );
