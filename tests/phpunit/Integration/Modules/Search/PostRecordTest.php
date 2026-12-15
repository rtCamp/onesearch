<?php
/**
 * Post record unit tests.
 *
 * @package OneSearch\Tests\Integration\Modules\Search
 */

declare(strict_types = 1);

namespace OneSearch\Tests\Integration\Modules\Search;

use OneSearch\Modules\Search\Post_Record;
use OneSearch\Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use function imagecreatetruecolor;
use function imagejpeg;

/**
 * Class PostRecordTest
 */
#[CoversClass( \OneSearch\Modules\Search\Post_Record::class )]
final class PostRecordTest extends TestCase {
	/**
	 * Ensures get_index_settings returns expected keys.
	 */
	public function test_get_index_settings_returns_expected_keys(): void {
		$settings = Post_Record::get_index_settings();

		$this->assertArrayHasKey( 'distinct', $settings );
		$this->assertArrayHasKey( 'attributeForDistinct', $settings );
		$this->assertArrayHasKey( 'attributesForFaceting', $settings );
		$this->assertArrayHasKey( 'searchableAttributes', $settings );
		$this->assertArrayHasKey( 'customRanking', $settings );
	}

	/**
	 * Ensures get_index_settings is filterable.
	 */
	public function test_get_index_settings_is_filterable(): void {
		$callback = static function ( array $settings ): array {
			$settings['custom-test-setting'] = true;

			return $settings;
		};

		add_filter( 'onesearch_algolia_index_settings', $callback );

		$this->assertTrue( Post_Record::get_index_settings()['custom-test-setting'] );
	}

	/**
	 * The `site_post_id` written to records must come from get_site_post_id().
	 */
	public function test_records_are_written_with_get_site_post_id(): void {
		$post        = self::factory()->post->create_and_get( [ 'post_content' => 'Some indexable content.' ] );
		$post_record = new Post_Record();
		$records     = $post_record->to_records( $post );

		$this->assertNotEmpty( $records );

		foreach ( $records as $record ) {
			$this->assertSame( $post_record->get_site_post_id( $post->ID ), $record['site_post_id'] );
		}
	}

	/**
	 * Ensures get_allowed_statuses returns publish by default.
	 */
	public function test_get_allowed_statuses_returns_publish_by_default(): void {
		$this->assertSame( [ 'publish' ], Post_Record::get_allowed_statuses( [ 'post' ] ) );
	}

	/**
	 * Ensures get_allowed_statuses adds inherit for attachments.
	 */
	public function test_get_allowed_statuses_adds_inherit_for_attachments(): void {
		$statuses = Post_Record::get_allowed_statuses( [ 'attachment' ] );

		$this->assertContains( 'publish', $statuses );
		$this->assertContains( 'inherit', $statuses );
	}

	/**
	 * Ensures get_allowed_statuses is filterable.
	 */
	public function test_get_allowed_statuses_is_filterable(): void {
		$callback = static function (): array {
			return [ 'private' ];
		};

		add_filter( 'onesearch_indexable_post_statuses', $callback );

		$this->assertSame( [ 'private' ], Post_Record::get_allowed_statuses( [ 'post' ] ) );
	}

	/**
	 * Media follows the status of its parent, but not its post type, since a post type without front-end pages can still show its media on the site.
	 */
	public function test_is_protected_checks_the_status_of_a_media_parent(): void {
		register_post_type( 'onesearch_hidden', [ 'public' => false ] );

		$hidden  = self::factory()->post->create( [ 'post_type' => 'onesearch_hidden' ] );
		$trashed = self::factory()->post->create();
		wp_trash_post( $trashed );

		$hidden_media  = get_post( self::factory()->attachment->create( [ 'post_parent' => $hidden ] ) );
		$trashed_media = get_post( self::factory()->attachment->create( [ 'post_parent' => $trashed ] ) );

		unregister_post_type( 'onesearch_hidden' );

		$this->assertInstanceOf( \WP_Post::class, $hidden_media );
		$this->assertInstanceOf( \WP_Post::class, $trashed_media );
		$this->assertFalse( Post_Record::is_protected( $hidden_media ) );
		$this->assertTrue( Post_Record::is_protected( $trashed_media ) );
	}

	/**
	 * The indexable posts leave out drafts, password-protected posts, and media attached to a post that isn't public, like is_indexable() does.
	 */
	public function test_query_indexable_posts_leaves_out_protected_posts_and_their_media(): void {
		$public    = self::factory()->post->create();
		$protected = self::factory()->post->create( [ 'post_password' => 'secret' ] );
		$draft     = self::factory()->post->create( [ 'post_status' => 'draft' ] );

		$public_media    = self::factory()->attachment->create( [ 'post_parent' => $public ] );
		$unattached      = self::factory()->attachment->create( [ 'post_parent' => 0 ] );
		$protected_media = self::factory()->attachment->create( [ 'post_parent' => $protected ] );
		$draft_media     = self::factory()->attachment->create( [ 'post_parent' => $draft ] );

		$post_types = [ 'post', 'attachment' ];
		$post_ids   = Post_Record::query_indexable_posts(
			$post_types,
			[
				'fields'         => 'ids',
				'posts_per_page' => -1, // phpcs:ignore WordPressVIPMinimum.Performance.NoPaging.posts_per_page_posts_per_page
			]
		)->posts;

		$this->assertEqualsCanonicalizing( [ $public, $public_media, $unattached ], $post_ids );

		foreach ( [ $public, $protected, $draft, $public_media, $unattached, $protected_media, $draft_media ] as $post_id ) {
			$this->assertSame( in_array( $post_id, $post_ids, true ), Post_Record::is_indexable( get_post( $post_id ), $post_types ), (string) $post_id );
		}
	}

	/**
	 * The records of an indexing batch still have the posts' terms, read from the term cache the query primes.
	 */
	public function test_records_of_indexable_posts_keep_their_terms(): void {
		$category = self::factory()->category->create_and_get( [ 'name' => 'News' ] );
		$this->assertInstanceOf( \WP_Term::class, $category );

		self::factory()->post->create(
			[
				'post_category' => [ $category->term_id ],
				'tags_input'    => [ 'breaking' ],
			]
		);

		$posts   = Post_Record::query_indexable_posts( [ 'post' ] )->posts;
		$records = ( new Post_Record() )->to_records( $posts[0] );

		$this->assertSame( $category->term_id, $records[0]['taxonomies']['category'][0]['term_id'] );
		$this->assertSame( 'breaking', $records[0]['taxonomies']['post_tag'][0]['slug'] );
	}

	/**
	 * Ensures to_records returns an array.
	 */
	public function test_to_records_returns_array(): void {
		$post = self::factory()->post->create_and_get(
			[
				'post_title'   => 'Indexed Post',
				'post_content' => 'This is searchable content.',
				'post_status'  => 'publish',
			]
		);

		$records = ( new Post_Record() )->to_records( $post );

		$this->assertIsArray( $records );
		$this->assertNotEmpty( $records );
	}

	/**
	 * Ensures to_records contains expected keys.
	 */
	public function test_to_records_contains_expected_keys(): void {
		$post = self::factory()->post->create_and_get(
			[
				'post_title'   => 'Record Keys',
				'post_content' => 'Content for generated Algolia records.',
				'post_status'  => 'publish',
			]
		);

		$records = ( new Post_Record() )->to_records( $post );

		foreach ( $records as $record ) {
			$this->assertArrayHasKey( 'objectID', $record );
			$this->assertArrayHasKey( 'content', $record );
			$this->assertArrayHasKey( 'chunk_index', $record );
			$this->assertArrayHasKey( 'total_chunks', $record );
			$this->assertArrayHasKey( 'site_post_id', $record );
			$this->assertArrayHasKey( 'post_id', $record );
			$this->assertArrayHasKey( 'post_title', $record );
			$this->assertArrayHasKey( 'post_type', $record );
			$this->assertArrayHasKey( 'site_url', $record );
		}
	}

	/**
	 * Ensures to_records handles empty content.
	 */
	public function test_to_records_with_empty_content(): void {
		$post = self::factory()->post->create_and_get(
			[
				'post_title'   => 'Empty Content',
				'post_content' => '',
				'post_status'  => 'publish',
			]
		);

		$records = ( new Post_Record() )->to_records( $post );

		$this->assertCount( 1, $records );
		$this->assertSame( '', $records[0]['content'] );
	}

	/**
	 * Tests that split_content_into_chunks splits oversized content.
	 */
	public function test_split_content_into_chunks_splits_oversized_content_into_multiple_chunks(): void {
		$record = new Post_Record();
		$method = new \ReflectionMethod( Post_Record::class, 'split_content_into_chunks' );

		$chunks = $method->invoke( $record, str_repeat( 'Chunked content for Algolia records. ', 80 ), 120 );

		$this->assertIsArray( $chunks );
		$this->assertGreaterThan( 1, count( $chunks ) );
		$this->assertFalse( str_starts_with( $chunks[0], '… ' ) );
		$this->assertStringStartsWith( '… ', $chunks[1] );
	}

	/**
	 * Chunks are measured in bytes, so multibyte content stays under Algolia's 10KB record limit and still joins back together.
	 */
	public function test_to_records_chunks_multibyte_content_by_bytes(): void {
		$content = trim( str_repeat( '日本語のテキストです。検索のために分割されます。 ', 800 ) );
		$post    = self::factory()->post->create_and_get( [ 'post_content' => $content ] );

		$records = ( new Post_Record() )->to_records( $post );

		$this->assertGreaterThan( 1, count( $records ) );
		foreach ( $records as $record ) {
			$this->assertLessThan( 10000, strlen( (string) wp_json_encode( $record, JSON_UNESCAPED_UNICODE ) ) );
		}

		// `the_content` wraps it in a paragraph.
		$this->assertSame( "<p>{$content}</p>", Post_Record::join_content( $records ) );
	}

	/**
	 * Markup that grows when escaped still chunks into records under the limit.
	 */
	public function test_to_records_chunks_markup_by_encoded_size(): void {
		$content = trim( str_repeat( '<a href="https://example.org/a/b/c/" class="link">Read the "guide"</a> ', 400 ) );
		$post    = self::factory()->post->create_and_get( [ 'post_content' => $content ] );

		$records = ( new Post_Record() )->to_records( $post );

		$this->assertGreaterThan( 1, count( $records ) );
		foreach ( $records as $record ) {
			$this->assertLessThanOrEqual( 9000, strlen( (string) wp_json_encode( $record, JSON_UNESCAPED_UNICODE ) ) );
		}

		// Compare to the saved content, since kses may reorder the attributes on save (WP 7.2+).
		$this->assertSame( "<p>{$post->post_content}</p>", Post_Record::join_content( $records ) );
	}

	/**
	 * Retrying stops when filtered metadata alone cannot fit in a record.
	 */
	public function test_to_records_rejects_oversized_filtered_metadata(): void {
		$post = self::factory()->post->create_and_get( [ 'post_content' => 'Small content.' ] );
		$grow = static fn ( array $record ): array => $record + [ 'extra' => str_repeat( 'x', 9000 ) ];
		add_filter( 'onesearch_algolia_record_data', $grow );

		try {
			$this->assertSame( [], ( new Post_Record() )->to_records( $post ) );
		} finally {
			remove_filter( 'onesearch_algolia_record_data', $grow );
		}
	}

	/**
	 * Records that a filter grows past the limit are chunked again into smaller chunks.
	 */
	public function test_to_records_chunks_again_when_filtered_records_go_over_the_limit(): void {
		$content = trim( str_repeat( 'Chunked content for Algolia records. ', 800 ) );
		$post    = self::factory()->post->create_and_get( [ 'post_content' => $content ] );

		$grow    = static fn ( array $record ): array => $record + [ 'extra' => str_repeat( 'x', 500 ) ];
		add_filter( 'onesearch_algolia_record_data', $grow );
		$records = ( new Post_Record() )->to_records( $post );
		remove_filter( 'onesearch_algolia_record_data', $grow );

		$this->assertGreaterThan( 1, count( $records ) );
		foreach ( $records as $record ) {
			$this->assertLessThanOrEqual( 9000, strlen( (string) wp_json_encode( $record, JSON_UNESCAPED_UNICODE ) ) );
		}

		$this->assertSame( "<p>{$content}</p>", Post_Record::join_content( $records ) );
	}

	/**
	 * Joining the chunks restores the content they were split from, whatever order they're in.
	 */
	public function test_join_content_reverses_chunking(): void {
		$content = trim( str_repeat( 'Chunked content for Algolia records. ', 80 ) );

		$this->assertSame( $content, Post_Record::join_content( array_reverse( $this->split_into_records( $content, 120 ) ) ) );
	}

	/**
	 * Content split mid-word, where there's no whitespace to split on, is joined without adding any.
	 */
	public function test_join_content_reverses_chunking_within_words(): void {
		$content = 'Start ' . str_repeat( 'x', 300 ) . ' end';

		$records = $this->split_into_records( $content, 120 );

		$this->assertGreaterThan( 2, count( $records ) );
		$this->assertSame( $content, Post_Record::join_content( $records ) );
	}

	/**
	 * The exact whitespace where content is split is restored when it's joined.
	 */
	public function test_join_content_preserves_whitespace_at_chunk_boundaries(): void {
		$content = trim( str_repeat( "Chunked  content\tfor \nAlgolia\n records. ", 40 ) );

		// Vary the chunk size, so the content is split at every kind of whitespace.
		foreach ( range( 40, 140, 7 ) as $max_size ) {
			$this->assertSame( $content, Post_Record::join_content( $this->split_into_records( $content, $max_size ) ), "Max size: {$max_size}" );
		}
	}

	/**
	 * Content can't be joined when any of its chunks are missing.
	 */
	public function test_join_content_returns_null_when_chunks_are_missing(): void {
		$records = $this->split_into_records( trim( str_repeat( 'Chunked content for Algolia records. ', 80 ) ), 120 );

		unset( $records[1] );

		$this->assertNull( Post_Record::join_content( $records ) );
		$this->assertNull( Post_Record::join_content( [] ) );

		// A record claiming far more chunks than it came with.
		$record = [
			'chunk_index'  => 0,
			'total_chunks' => PHP_INT_MAX,
			'content'      => 'Huge',
		];
		$this->assertNull( Post_Record::join_content( [ $record ] ) );
	}

	/**
	 * Tests that to_records cleans block markup from post content.
	 */
	public function test_to_records_cleans_block_markup_from_post_content(): void {
		$post = self::factory()->post->create_and_get(
			[
				'post_title'   => 'Block Content',
				'post_content' => '<!-- wp:paragraph --><p>Hello&nbsp;world</p><!-- /wp:paragraph -->',
				'post_status'  => 'publish',
			]
		);

		$records = ( new Post_Record() )->to_records( $post );

		$this->assertStringContainsString( 'Hello world', $records[0]['content'] );
		$this->assertStringNotContainsString( '<!-- wp:', $records[0]['content'] );
	}

	/**
	 * Escaped markup in the content stays escaped, instead of becoming live markup in the index.
	 */
	public function test_to_records_keeps_entities_encoded(): void {
		$post = self::factory()->post->create_and_get( [ 'post_content' => '<pre><code>&lt;script&gt;alert(1)&lt;/script&gt;</code></pre>' ] );

		$content = ( new Post_Record() )->to_records( $post )[0]['content'];

		$this->assertStringContainsString( '&lt;script&gt;', $content );
		$this->assertStringNotContainsString( '<script', $content );
	}

	/**
	 * The filter that was removed is put back when rendering throws.
	 */
	public function test_to_records_restores_filters_when_rendering_fails(): void {
		add_filter(
			'the_content',
			static function (): string {
				throw new \RuntimeException( 'broken block' );
			}
		);

		$records = ( new Post_Record() )->to_records( self::factory()->post->create_and_get() );

		$this->assertSame( '', $records[0]['content'] );
		$this->assertSame( 10, has_filter( 'the_content', 'wptexturize' ) );
	}

	/**
	 * Tests that to_records includes post author data.
	 */
	public function test_to_records_includes_post_author_data(): void {
		$user_id = self::factory()->user->create(
			[
				'display_name' => 'Record Author',
			]
		);

		$post = self::factory()->post->create_and_get(
			[
				'post_author'  => $user_id,
				'post_title'   => 'Author Metadata',
				'post_content' => 'Author metadata should be indexed.',
				'post_status'  => 'publish',
			]
		);

		$records     = ( new Post_Record() )->to_records( $post );
		$author_data = $records[0]['post_author_data'];

		$this->assertSame( 'Record Author', $author_data['author_display_name'] );
		$this->assertSame( $user_id, $author_data['author_id'] );
		$this->assertSame( get_author_posts_url( $user_id ), $author_data['author_posts_url'] );
		$this->assertSame( get_avatar_url( $user_id ) ?: '', $author_data['author_avatar'] );
	}

	/**
	 * Tests that to_records includes attachment thumbnail metadata.
	 */
	public function test_to_records_includes_attachment_thumbnail_metadata(): void {
		$attachment = $this->create_test_image_attachment();

		$records = ( new Post_Record() )->to_records( $attachment );

		$this->assertNotEmpty( $records[0]['thumbnail'] );
		$this->assertStringContainsString( 'onesearch-test-image.jpg', $records[0]['thumbnail']['url'] );
		$this->assertGreaterThan( 0, $records[0]['thumbnail']['width'] );
		$this->assertGreaterThan( 0, $records[0]['thumbnail']['height'] );
	}

	/**
	 * Creates a test image attachment.
	 *
	 * @return \WP_Post The attachment post.
	 */
	private function create_test_image_attachment(): \WP_Post {
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload_dir = wp_upload_dir();
		$file_path  = trailingslashit( $upload_dir['path'] ) . 'onesearch-test-image.jpg';

		$image = imagecreatetruecolor( 120, 80 );
		imagejpeg( $image, $file_path );

		$attachment_id = wp_insert_attachment(
			[
				'post_mime_type' => 'image/jpeg',
				'post_status'    => 'inherit',
				'post_title'     => 'Attachment Metadata',
			],
			$file_path
		);

		$metadata = wp_generate_attachment_metadata( $attachment_id, $file_path );
		wp_update_attachment_metadata( $attachment_id, $metadata );

		$attachment = self::factory()->attachment->get_object_by_id( $attachment_id );

		if ( ! $attachment instanceof \WP_Post ) {
			self::fail( 'Expected factory to return a WP_Post attachment.' );
		}

		return $attachment;
	}

	/**
	 * Splits content into the chunk fields of a post's records.
	 *
	 * @param string $content  The content.
	 * @param int    $max_size The maximum size of each chunk.
	 *
	 * @return list<array{chunk_index: int, content: string, total_chunks: int}>
	 */
	private function split_into_records( string $content, int $max_size ): array {
		$method = new \ReflectionMethod( Post_Record::class, 'split_content_into_chunks' );
		$chunks = $method->invoke( new Post_Record(), $content, $max_size );

		$records = [];
		foreach ( $chunks as $index => $chunk ) {
			$records[] = [
				'chunk_index'  => $index,
				'content'      => $chunk,
				'total_chunks' => count( $chunks ),
			];
		}

		return $records;
	}
}
