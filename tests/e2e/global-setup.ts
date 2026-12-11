/**
 * External dependencies
 */
import { execFileSync } from 'child_process';
import path from 'path';

const root = path.resolve( __dirname, '../..' );

/**
 * Restore the governing site's theme and permalinks, which `npm run test:php` resets since it shares the database.
 */
export default function globalSetup() {
	for ( const command of [
		[ 'theme', 'activate', 'twentytwentyfive' ],
		[ 'rewrite', 'structure', '/%postname%/' ],
	] ) {
		execFileSync(
			'npm',
			[ 'run', 'wp-env:test', '--', 'run', 'cli', 'wp', ...command ],
			{ cwd: root, stdio: 'inherit' }
		);
	}
}
