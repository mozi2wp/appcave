#!/usr/bin/env node
/**
 * Writes .min.css / .min.js copies next to the theme's CSS and JS files.
 *
 *   npm run minify            write the .min files
 *   npm run minify -- --check exit 1 if any .min file is missing or out of date
 *
 * No dependencies. The rules are deliberately conservative:
 * - CSS: comments removed, whitespace collapsed, spaces around { } ; dropped,
 *   the last ; in a block dropped. Strings and url() are copied untouched.
 *   Single spaces around : > + ~ , are kept, so selectors such as
 *   ".a :where(b)", calc() and custom property values keep their text.
 * - JS: comments removed and indentation stripped. Line breaks are kept, so
 *   automatic semicolon insertion works exactly as in the source. Strings,
 *   template literals and regular expressions are copied untouched.
 *
 * WordPress.org asks for the original files to ship next to minified ones;
 * functions.php loads the .min file unless SCRIPT_DEBUG is on.
 */
'use strict';

const fs = require( 'fs' );
const path = require( 'path' );

const root = path.resolve( __dirname, '..' );
const dirs = [ 'assets/css', 'assets/css/blocks', 'assets/js' ];

function minifyCss( src ) {
	let out = '';
	let i = 0;
	const n = src.length;
	let pendingSpace = false;

	const push = ( s ) => {
		if ( pendingSpace ) {
			const last = out.slice( -1 );
			const first = s[ 0 ];
			if ( out !== '' && ! '{};'.includes( last ) && ! '{};'.includes( first ) ) {
				out += ' ';
			}
			pendingSpace = false;
		}
		out += s;
	};

	while ( i < n ) {
		const c = src[ i ];
		if ( c === '/' && src[ i + 1 ] === '*' ) {
			const end = src.indexOf( '*/', i + 2 );
			i = end === -1 ? n : end + 2;
			pendingSpace = true;
			continue;
		}
		if ( c === '"' || c === "'" ) {
			let j = i + 1;
			while ( j < n && src[ j ] !== c ) {
				j += src[ j ] === '\\' ? 2 : 1;
			}
			push( src.slice( i, j + 1 ) );
			i = j + 1;
			continue;
		}
		if ( /url\(/i.test( src.slice( i, i + 4 ) ) ) {
			const end = src.indexOf( ')', i );
			push( src.slice( i, end + 1 ) );
			i = end + 1;
			continue;
		}
		if ( /\s/.test( c ) ) {
			pendingSpace = true;
			i++;
			continue;
		}
		if ( c === '}' && out.endsWith( ';' ) ) {
			out = out.slice( 0, -1 );
		}
		push( c );
		i++;
	}
	return out.trim() + '\n';
}

function minifyJs( src ) {
	let out = '';
	let i = 0;
	const n = src.length;
	// Last significant (non-space) character written, for regex detection.
	let lastSig = '';
	let lastWord = '';

	const regexCanStart = () => {
		if ( lastSig === '' ) {
			return true;
		}
		if ( '(,=:[!&|?{};+-*%<>~^'.includes( lastSig ) ) {
			return true;
		}
		return [ 'return', 'typeof', 'case', 'do', 'else', 'in', 'of', 'new', 'delete', 'void', 'throw' ].includes( lastWord );
	};

	const write = ( s ) => {
		out += s;
		const trimmed = s.replace( /\s+$/, '' );
		if ( trimmed ) {
			lastSig = trimmed.slice( -1 );
			const m = /([A-Za-z_$][\w$]*)$/.exec( trimmed );
			lastWord = m ? m[ 1 ] : '';
		}
	};

	while ( i < n ) {
		const c = src[ i ];
		const next = src[ i + 1 ];

		if ( c === '/' && next === '/' ) {
			const end = src.indexOf( '\n', i );
			i = end === -1 ? n : end;
			continue;
		}
		if ( c === '/' && next === '*' ) {
			const end = src.indexOf( '*/', i + 2 );
			i = end === -1 ? n : end + 2;
			if ( ! /\s$/.test( out ) ) {
				out += ' ';
			}
			continue;
		}
		if ( c === '"' || c === "'" || c === '`' ) {
			let j = i + 1;
			while ( j < n && src[ j ] !== c ) {
				j += src[ j ] === '\\' ? 2 : 1;
			}
			write( src.slice( i, j + 1 ) );
			i = j + 1;
			continue;
		}
		if ( c === '/' && regexCanStart() ) {
			let j = i + 1;
			let inClass = false;
			while ( j < n ) {
				const d = src[ j ];
				if ( d === '\\' ) {
					j += 2;
					continue;
				}
				if ( d === '[' ) {
					inClass = true;
				} else if ( d === ']' ) {
					inClass = false;
				} else if ( d === '/' && ! inClass ) {
					break;
				}
				j++;
			}
			j++;
			while ( j < n && /[a-z]/i.test( src[ j ] ) ) {
				j++;
			}
			write( src.slice( i, j ) );
			i = j;
			continue;
		}
		if ( /\s/.test( c ) ) {
			let j = i;
			let newline = false;
			while ( j < n && /\s/.test( src[ j ] ) ) {
				if ( src[ j ] === '\n' ) {
					newline = true;
				}
				j++;
			}
			const prev = out.slice( -1 );
			const following = src[ j ] || '';
			if ( newline ) {
				if ( out !== '' && prev !== '\n' ) {
					out += '\n';
				}
			} else if ( /[\w$]/.test( prev ) && /[\w$]/.test( following ) ) {
				out += ' ';
			} else if ( ( prev === '+' && following === '+' ) || ( prev === '-' && following === '-' ) ) {
				out += ' ';
			}
			i = j;
			continue;
		}
		write( c );
		i++;
	}
	return out.replace( /[ \t]+\n/g, '\n' ).replace( /\n+/g, '\n' ).trim() + '\n';
}

function main() {
const check = process.argv.includes( '--check' );
let stale = 0;
let before = 0;
let after = 0;

for ( const dir of dirs ) {
	const abs = path.join( root, dir );
	for ( const name of fs.readdirSync( abs ) ) {
		const ext = path.extname( name );
		if ( ! [ '.css', '.js' ].includes( ext ) || name.endsWith( '.min' + ext ) ) {
			continue;
		}
		const file = path.join( abs, name );
		const src = fs.readFileSync( file, 'utf8' );
		const min = ext === '.css' ? minifyCss( src ) : minifyJs( src );
		const target = file.slice( 0, -ext.length ) + '.min' + ext;
		before += Buffer.byteLength( src );
		after += Buffer.byteLength( min );
		if ( check ) {
			if ( ! fs.existsSync( target ) || fs.readFileSync( target, 'utf8' ) !== min ) {
				console.log( 'Out of date: ' + path.relative( root, target ) );
				stale++;
			}
		} else {
			fs.writeFileSync( target, min );
		}
	}
}

if ( check ) {
	if ( stale ) {
		console.log( stale + ' minified file(s) out of date. Run: npm run minify' );
		process.exit( 1 );
	}
	console.log( 'All minified files are up to date.' );
} else {
	console.log( 'Minified: ' + before + ' -> ' + after + ' bytes' );
}

}

if ( require.main === module ) {
	main();
}

module.exports = { minifyCss, minifyJs };
