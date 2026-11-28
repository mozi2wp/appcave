#!/usr/bin/env node
/**
 * Builds the release zips for WordPress.org.
 *
 *   npm run zip                       theme and plugin, into dist\
 *   node tools/build-zip.js <folder>  one folder (theme or plugin)
 *
 * Each folder's .distignore lists what stays out (one pattern per line:
 * a name, a path, or *.ext). The script also refuses files the theme review
 * does not allow (hidden files, zips, OS junk), warns about mixed line endings,
 * checks that every .min file is up to date with its source, and leaves
 * embedded <metadata> blocks out of SVG files.
 *
 * No dependencies: the zip is written with Node's zlib.
 */
'use strict';

const fs = require( 'fs' );
const path = require( 'path' );
const zlib = require( 'zlib' );

const themeDir = path.resolve( __dirname, '..' );
const pluginDir = path.resolve( themeDir, '..', '..', 'plugins', 'appcave-kit' );
const distDir = path.join( themeDir, 'dist' );

const FORBIDDEN = /(^|\/)(thumbs\.db|desktop\.ini|project\.properties|project\.xml|php\.ini|dwsync\.xml|error_log|web\.config|favicon\.ico|__MACOSX)$|\.(kpf|sql|lubith|wie|dat|sh|zip|log)$/i;
const ALLOWED_XML = /(^|\/)(wpml-config|loco|phpcs)\.xml$/;

/**
 * SVG files can pick up an embedded provenance record (C2PA, about 8 KB) when
 * they are written by some tools. It is not needed in the release, so the zip
 * gets the drawing only. The files on disk are left as they are.
 */
function stripSvgMetadata( svg ) {
	return svg.replace( /<metadata>[\s\S]*?<\/metadata>/g, '' ).replace( / xmlns:c2pa="[^"]*"/g, '' );
}

function readIgnore( dir ) {
	const file = path.join( dir, '.distignore' );
	if ( ! fs.existsSync( file ) ) {
		return [];
	}
	return fs.readFileSync( file, 'utf8' ).split( /\r?\n/ ).map( ( l ) => l.trim() ).filter( ( l ) => l && ! l.startsWith( '#' ) );
}

function ignored( rel, patterns ) {
	const parts = rel.split( '/' );
	return patterns.some( ( p ) => {
		const clean = p.replace( /\/$/, '' );
		if ( clean.startsWith( '*.' ) ) {
			return rel.endsWith( clean.slice( 1 ) );
		}
		if ( clean.includes( '/' ) ) {
			return rel === clean || rel.startsWith( clean + '/' );
		}
		return parts.includes( clean );
	} );
}

function walk( dir, base, patterns, out ) {
	for ( const entry of fs.readdirSync( dir, { withFileTypes: true } ) ) {
		const abs = path.join( dir, entry.name );
		const rel = path.relative( base, abs ).split( path.sep ).join( '/' );
		if ( ignored( rel, patterns ) ) {
			continue;
		}
		if ( entry.isDirectory() ) {
			walk( abs, base, patterns, out );
		} else if ( entry.isFile() ) {
			out.push( rel );
		}
	}
	return out;
}

const CRC_TABLE = ( () => {
	const t = new Uint32Array( 256 );
	for ( let n = 0; n < 256; n++ ) {
		let c = n;
		for ( let k = 0; k < 8; k++ ) {
			c = c & 1 ? 0xedb88320 ^ ( c >>> 1 ) : c >>> 1;
		}
		t[ n ] = c >>> 0;
	}
	return t;
} )();

function crc32( buf ) {
	let c = 0xffffffff;
	for ( let i = 0; i < buf.length; i++ ) {
		c = CRC_TABLE[ ( c ^ buf[ i ] ) & 0xff ] ^ ( c >>> 8 );
	}
	return ( c ^ 0xffffffff ) >>> 0;
}

function dosTime( date ) {
	return {
		time: ( date.getHours() << 11 ) | ( date.getMinutes() << 5 ) | ( date.getSeconds() >> 1 ),
		date: ( ( date.getFullYear() - 1980 ) << 9 ) | ( ( date.getMonth() + 1 ) << 5 ) | date.getDate(),
	};
}

function writeZip( target, entries ) {
	const chunks = [];
	const central = [];
	let offset = 0;
	const now = dosTime( new Date() );

	for ( const { name, data } of entries ) {
		const nameBuf = Buffer.from( name, 'utf8' );
		const deflated = zlib.deflateRawSync( data, { level: 9 } );
		const useDeflate = deflated.length < data.length;
		const body = useDeflate ? deflated : data;
		const crc = crc32( data );

		const local = Buffer.alloc( 30 );
		local.writeUInt32LE( 0x04034b50, 0 );
		local.writeUInt16LE( 20, 4 );
		local.writeUInt16LE( 0x0800, 6 ); // UTF-8 names.
		local.writeUInt16LE( useDeflate ? 8 : 0, 8 );
		local.writeUInt16LE( now.time, 10 );
		local.writeUInt16LE( now.date, 12 );
		local.writeUInt32LE( crc, 14 );
		local.writeUInt32LE( body.length, 18 );
		local.writeUInt32LE( data.length, 22 );
		local.writeUInt16LE( nameBuf.length, 26 );
		local.writeUInt16LE( 0, 28 );
		chunks.push( local, nameBuf, body );

		const cen = Buffer.alloc( 46 );
		cen.writeUInt32LE( 0x02014b50, 0 );
		cen.writeUInt16LE( 20, 4 );
		cen.writeUInt16LE( 20, 6 );
		cen.writeUInt16LE( 0x0800, 8 );
		cen.writeUInt16LE( useDeflate ? 8 : 0, 10 );
		cen.writeUInt16LE( now.time, 12 );
		cen.writeUInt16LE( now.date, 14 );
		cen.writeUInt32LE( crc, 16 );
		cen.writeUInt32LE( body.length, 20 );
		cen.writeUInt32LE( data.length, 24 );
		cen.writeUInt16LE( nameBuf.length, 28 );
		cen.writeUInt32LE( name.endsWith( '/' ) ? 0x10 : 0, 38 );
		cen.writeUInt32LE( offset, 42 );
		central.push( cen, nameBuf );

		offset += local.length + nameBuf.length + body.length;
	}

	const cenSize = central.reduce( ( s, b ) => s + b.length, 0 );
	const end = Buffer.alloc( 22 );
	end.writeUInt32LE( 0x06054b50, 0 );
	end.writeUInt16LE( entries.length, 8 );
	end.writeUInt16LE( entries.length, 10 );
	end.writeUInt32LE( cenSize, 12 );
	end.writeUInt32LE( offset, 16 );
	fs.writeFileSync( target, Buffer.concat( [ ...chunks, ...central, end ] ) );
}

function build( dir ) {
	const slug = path.basename( dir );
	if ( ! fs.existsSync( dir ) ) {
		console.log( 'Skipped ' + slug + ': folder not found (' + dir + ')' );
		return 0;
	}
	const patterns = readIgnore( dir ).concat( [ 'dist' ] );
	const files = walk( dir, dir, patterns, [] ).sort();
	let errors = 0;

	const isTheme = fs.existsSync( path.join( dir, 'style.css' ) );
	const required = isTheme ? [ 'style.css', 'readme.txt', 'theme.json', 'templates/index.html', 'screenshot.png' ] : [ slug + '.php', 'readme.txt' ];
	for ( const rel of required ) {
		if ( ! files.includes( rel ) ) {
			console.log( '  ERROR missing ' + rel );
			errors++;
		}
	}
	if ( isTheme && files.includes( 'screenshot.png' ) ) {
		const png = fs.readFileSync( path.join( dir, 'screenshot.png' ) );
		const w = png.readUInt32BE( 16 );
		const h = png.readUInt32BE( 20 );
		if ( w > 1200 || h > 900 || w * 3 !== h * 4 ) {
			console.log( '  ERROR screenshot.png is ' + w + 'x' + h + ' (needs 4:3, at most 1200x900)' );
			errors++;
		}
	}

	for ( const rel of files ) {
		const base = rel.split( '/' ).pop();
		if ( rel.split( '/' ).some( ( p ) => p.startsWith( '.' ) ) ) {
			console.log( '  ERROR hidden file or folder: ' + rel );
			errors++;
		} else if ( FORBIDDEN.test( rel ) || ( rel.endsWith( '.xml' ) && ! ALLOWED_XML.test( rel ) ) ) {
			console.log( '  ERROR not allowed in a theme or plugin zip: ' + rel );
			errors++;
		}
		if ( /\.(php|js|css|json|html|txt|md|pot|svg)$/.test( base ) ) {
			const text = fs.readFileSync( path.join( dir, rel ), 'utf8' );
			const crlf = ( text.match( /\r\n/g ) || [] ).length;
			const lf = ( text.match( /\n/g ) || [] ).length - crlf;
			if ( crlf && lf ) {
				console.log( '  ERROR mixed line endings: ' + rel );
				errors++;
			}
		}
		const min = rel.match( /^(.*)\.min\.(css|js)$/ );
		if ( min && ! files.includes( min[ 1 ] + '.' + min[ 2 ] ) ) {
			console.log( '  ERROR minified file without its source: ' + rel );
			errors++;
		}
	}

	if ( fs.existsSync( path.join( dir, 'tools', 'minify.js' ) ) ) {
		const { minifyCss, minifyJs } = require( path.join( dir, 'tools', 'minify.js' ) );
		for ( const rel of files ) {
			const m = rel.match( /^(.*)\.(css|js)$/ );
			if ( ! m || rel.includes( '.min.' ) || ! rel.startsWith( 'assets/' ) ) {
				continue;
			}
			const minRel = m[ 1 ] + '.min.' + m[ 2 ];
			const src = fs.readFileSync( path.join( dir, rel ), 'utf8' );
			const want = m[ 2 ] === 'css' ? minifyCss( src ) : minifyJs( src );
			if ( ! files.includes( minRel ) || fs.readFileSync( path.join( dir, minRel ), 'utf8' ) !== want ) {
				console.log( '  ERROR out of date: ' + minRel + ' (run npm run minify)' );
				errors++;
			}
		}
	}

	if ( errors ) {
		console.log( slug + ': ' + errors + ' problem(s), zip not written.' );
		return errors;
	}

	fs.mkdirSync( distDir, { recursive: true } );
	const version = ( () => {
		const head = fs.existsSync( path.join( dir, 'style.css' ) ) ? fs.readFileSync( path.join( dir, 'style.css' ), 'utf8' ) : fs.readFileSync( path.join( dir, slug + '.php' ), 'utf8' );
		const v = head.match( /^\s*\*?\s*Version:\s*([\d.]+)/m );
		return v ? v[ 1 ] : '0';
	} )();
	const target = path.join( distDir, slug + '.' + version + '.zip' );
	const dirs = new Set();
	const entries = [];
	for ( const rel of files ) {
		const segs = rel.split( '/' );
		for ( let i = 1; i < segs.length; i++ ) {
			const d = segs.slice( 0, i ).join( '/' ) + '/';
			if ( ! dirs.has( d ) ) {
				dirs.add( d );
				entries.push( { name: slug + '/' + d, data: Buffer.alloc( 0 ) } );
			}
		}
		let data = fs.readFileSync( path.join( dir, rel ) );
		if ( rel.endsWith( '.svg' ) ) {
			data = Buffer.from( stripSvgMetadata( data.toString( 'utf8' ) ), 'utf8' );
		}
		entries.push( { name: slug + '/' + rel, data } );
	}
	writeZip( target, [ { name: slug + '/', data: Buffer.alloc( 0 ) }, ...entries ] );
	const size = fs.statSync( target ).size;
	console.log( slug + ': ' + files.length + ' files, ' + Math.round( size / 1024 ) + ' KB -> ' + path.relative( themeDir, target ) );
	return 0;
}

const arg = process.argv[ 2 ];
const targets = arg ? [ path.resolve( arg ) ] : [ themeDir, pluginDir ];
let problems = 0;
for ( const dir of targets ) {
	problems += build( dir );
}
process.exit( problems ? 1 : 0 );
