<?php
declare(strict_types=1);
namespace Kashida\BranchLocator\Admin;

if ( ! defined( 'ABSPATH' ) ) exit;

class Header {
    public static function render(): void {
        ?>
        <div class="bl-kashida-header" role="banner">
            <div class="bl-kashida-header-plugin">
                <img class="bl-kashida-header-icon" src="<?php echo esc_url( KASHIDA_BRANCH_LOCATOR_ASSETS_URL . 'images/branch-locator-icon.png' ); ?>" width="48" height="48" alt="">
                <div class="bl-kashida-header-copy">
                    <strong><?php esc_html_e( 'Kashida Branch Locator', 'kashida-branch-locator' ); ?></strong>
                    <span><?php esc_html_e( 'Manage branches, groups, maps, and responsive location directories.', 'kashida-branch-locator' ); ?></span>
                </div>
            </div>
            <a class="bl-kashida-header-brand" href="https://kashida.ly/" target="_blank" rel="noopener noreferrer" aria-label="Kashida Media Services">
                <img src="<?php echo esc_url( KASHIDA_BRANCH_LOCATOR_ASSETS_URL . 'images/kashida-logo.svg' ); ?>" width="170" height="34" alt="Kashida Media Services">
            </a>
        </div>
        <?php
    }
}
