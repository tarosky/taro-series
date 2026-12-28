<?php
/**
 * Tests for blocks.
 *
 * @package taro-series
 */

/**
 * Test blocks.
 */
class TestBlocks extends SeriesTestCase {

	/**
	 * A block with API version 2 or lower can disable the iframe editor for the whole post.
	 */
	public function test_block_api_version() {
		$block = WP_Block_Type_Registry::get_instance()->get_registered( 'taro-series/toc' );
		$this->assertNotNull( $block );
		$this->assertSame( 3, $block->api_version );
	}

	/**
	 * Saved TOC block is rendered.
	 */
	public function test_toc_block_render() {
		$series = $this->create_series( [ 'post_title' => 'My Series' ] );
		$this->create_article( $series->ID, [ 'post_title' => 'My Article' ] );
		$html = do_blocks( sprintf( '<!-- wp:taro-series/toc {"series_id":%d,"title":"Index: %%s"} /-->', $series->ID ) );
		$this->assertStringContainsString( '<nav class="taro-series-toc">', $html );
		$this->assertStringContainsString( 'Index: My Series', $html );
		$this->assertStringContainsString( 'My Article', $html );
	}
}
